<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Flutterwave and Pesapal (both support MTN / Airtel Mobile Money and cards in Uganda).
 * All keys come from admin Settings, never from code or .env.
 */
class PaymentGateway
{
    public static function available(): array
    {
        $out = [];
        if (Setting::flag('flutterwave_enabled') && Setting::get('flutterwave_secret_key')) {
            $out['flutterwave'] = 'Mobile Money or card (Flutterwave)';
        }
        if (Setting::flag('pesapal_enabled') && Setting::get('pesapal_consumer_key') && Setting::get('pesapal_consumer_secret')) {
            $out['pesapal'] = 'Mobile Money or card (Pesapal)';
        }
        if (Setting::get('manual_payment_enabled', '1') || ! $out) {
            $out['manual'] = 'Send Mobile Money directly, then confirm on WhatsApp';
        }

        return $out;
    }

    /** Start a hosted checkout and return the URL to redirect the customer to. */
    public function start(Order $order, string $gateway): string
    {
        return match ($gateway) {
            'flutterwave' => $this->flutterwaveStart($order),
            'pesapal' => $this->pesapalStart($order),
            default => throw new RuntimeException('Unknown gateway'),
        };
    }

    // ---------------- Flutterwave ----------------

    private function flutterwaveStart(Order $order): string
    {
        $ref = $order->number.'-'.Str::upper(Str::random(4));
        $payment = $order->payments()->create(['gateway' => 'flutterwave', 'reference' => $ref, 'amount' => $order->total, 'status' => 'pending']);

        $res = Http::withToken(Setting::get('flutterwave_secret_key'))->timeout(30)
            ->post('https://api.flutterwave.com/v3/payments', [
                'tx_ref' => $ref,
                'amount' => $order->total,
                'currency' => 'UGX',
                'redirect_url' => route('payment.callback', 'flutterwave'),
                'payment_options' => 'mobilemoneyuganda,card',
                'customer' => [
                    'email' => $order->customer_email ?: 'customer+'.$order->id.'@'.parse_url(config('app.url'), PHP_URL_HOST),
                    'phonenumber' => $order->customer_phone,
                    'name' => $order->customer_name,
                ],
                'customizations' => [
                    'title' => Setting::get('site_name', 'Tefxia Outdoors'),
                    'description' => 'Order '.$order->number,
                ],
                'meta' => ['order' => $order->number],
            ]);

        $payment->update(['payload' => $res->json()]);
        $link = $res->json('data.link');
        if (! $res->successful() || ! $link) {
            throw new RuntimeException($res->json('message') ?: 'Flutterwave did not return a checkout link.');
        }

        return $link;
    }

    /** Verify a Flutterwave transaction id. Returns the matched Payment when successful. */
    public function flutterwaveVerify(string $transactionId): ?Payment
    {
        $res = Http::withToken(Setting::get('flutterwave_secret_key'))->timeout(30)
            ->get("https://api.flutterwave.com/v3/transactions/{$transactionId}/verify");
        $data = $res->json('data') ?? [];
        $payment = Payment::where('reference', $data['tx_ref'] ?? '')->first();
        if (! $payment) {
            return null;
        }

        $ok = ($data['status'] ?? null) === 'successful'
            && ($data['currency'] ?? null) === 'UGX'
            && (float) ($data['amount'] ?? 0) >= $payment->amount;

        $payment->update([
            'status' => $ok ? 'successful' : (($data['status'] ?? 'failed') ?: 'failed'),
            'gateway_reference' => (string) $transactionId,
            'payload' => $data,
        ]);

        return $ok ? $payment : null;
    }

    // ---------------- Pesapal v3 ----------------

    private function pesapalBase(): string
    {
        return Setting::flag('pesapal_sandbox') ? 'https://cybqa.pesapal.com/pesapalv3' : 'https://pay.pesapal.com/v3';
    }

    private function pesapalToken(): string
    {
        return Cache::remember('pesapal.token.'.md5(Setting::get('pesapal_consumer_key').$this->pesapalBase()), 240, function () {
            $res = Http::acceptJson()->timeout(30)->post($this->pesapalBase().'/api/Auth/RequestToken', [
                'consumer_key' => Setting::get('pesapal_consumer_key'),
                'consumer_secret' => Setting::get('pesapal_consumer_secret'),
            ]);
            $token = $res->json('token');
            if (! $token) {
                throw new RuntimeException('Pesapal authentication failed. Check the consumer key and secret in Settings.');
            }

            return $token;
        });
    }

    private function pesapalIpnId(): string
    {
        $url = route('payment.ipn', 'pesapal');
        $cacheKey = 'pesapal_ipn_id_'.md5($url.$this->pesapalBase());
        if ($id = Setting::get($cacheKey)) {
            return $id;
        }
        $res = Http::withToken($this->pesapalToken())->acceptJson()->timeout(30)
            ->post($this->pesapalBase().'/api/URLSetup/RegisterIPN', ['url' => $url, 'ipn_notification_type' => 'GET']);
        $id = $res->json('ipn_id');
        if (! $id) {
            throw new RuntimeException('Pesapal IPN registration failed.');
        }
        Setting::put($cacheKey, $id);

        return $id;
    }

    private function pesapalStart(Order $order): string
    {
        $ref = $order->number.'-'.Str::upper(Str::random(4));
        $payment = $order->payments()->create(['gateway' => 'pesapal', 'reference' => $ref, 'amount' => $order->total, 'status' => 'pending']);

        $res = Http::withToken($this->pesapalToken())->acceptJson()->timeout(30)
            ->post($this->pesapalBase().'/api/Transactions/SubmitOrderRequest', [
                'id' => $ref,
                'currency' => 'UGX',
                'amount' => $order->total,
                'description' => 'Order '.$order->number,
                'callback_url' => route('payment.callback', 'pesapal'),
                'notification_id' => $this->pesapalIpnId(),
                'billing_address' => [
                    'email_address' => $order->customer_email,
                    'phone_number' => $order->customer_phone,
                    'first_name' => Str::before($order->customer_name, ' '),
                    'last_name' => Str::after($order->customer_name, ' '),
                    'country_code' => 'UG',
                ],
            ]);

        $payment->update(['payload' => $res->json(), 'gateway_reference' => $res->json('order_tracking_id')]);
        $url = $res->json('redirect_url');
        if (! $url) {
            throw new RuntimeException($res->json('error.message') ?: 'Pesapal did not return a checkout link.');
        }

        return $url;
    }

    public function pesapalVerify(string $trackingId): ?Payment
    {
        $payment = Payment::where('gateway_reference', $trackingId)->first();
        if (! $payment) {
            return null;
        }
        $res = Http::withToken($this->pesapalToken())->acceptJson()->timeout(30)
            ->get($this->pesapalBase().'/api/Transactions/GetTransactionStatus', ['orderTrackingId' => $trackingId]);
        $data = $res->json() ?? [];
        $ok = (int) ($data['status_code'] ?? 0) === 1 && (float) ($data['amount'] ?? 0) >= $payment->amount;

        $payment->update(['status' => $ok ? 'successful' : strtolower($data['payment_status_description'] ?? 'pending'), 'payload' => $data]);

        return $ok ? $payment : null;
    }
}
