<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Setting;
use App\Services\Cart;
use App\Services\OrderService;
use App\Services\PaymentGateway;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function show(Cart $cart)
    {
        $totals = $cart->totals();
        if (! $totals['lines']) {
            return redirect()->route('cart');
        }

        return view('site.checkout', $totals + ['gateways' => PaymentGateway::available()]);
    }

    public function store(Request $request, Cart $cart, OrderService $orders, PaymentGateway $gateway, SmsService $sms)
    {
        $gateways = PaymentGateway::available();
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'required|string|min:9|max:20',
            'email' => 'nullable|email|max:160',
            'address' => 'nullable|required_if:fulfilment,delivery|string|max:255',
            'fulfilment' => 'nullable|in:pickup,delivery',
            'notes' => 'nullable|string|max:2000',
            'payment_method' => 'required|in:'.implode(',', array_keys($gateways)),
        ]);

        if (! $cart->lines()) {
            return redirect()->route('cart');
        }

        $order = $orders->createFromCart($cart, $data, $request->user()?->id);
        $cart->clear();
        session()->push('my_orders', $order->number);

        if ($order->total === 0) {
            $orders->markPaid($order, 'free');

            return redirect()->route('orders.show', [$order, 'token' => $order->access_token]);
        }

        if ($data['payment_method'] === 'manual') {
            $sms->send($order->customer_phone, Setting::get('site_name', 'Tefxia Outdoors').": order {$order->number} received. Pay UGX ".number_format($order->total).' by Mobile Money to '.Setting::get('momo_mtn_number', Setting::get('contact_phone', '')).' and share the confirmation on WhatsApp.');
            $sms->notifyAdmin("New order {$order->number} (manual payment): UGX ".number_format($order->total)." from {$order->customer_name} {$order->customer_phone}.");

            return redirect()->route('orders.show', [$order, 'token' => $order->access_token]);
        }

        try {
            return redirect()->away($gateway->start($order, $data['payment_method']));
        } catch (\Throwable $e) {
            Log::error('Payment start failed', ['order' => $order->number, 'error' => $e->getMessage()]);

            return redirect()->route('orders.show', [$order, 'token' => $order->access_token])
                ->withErrors(['payment' => 'We could not open the payment page ('.$e->getMessage().'). You can retry below or pay by Mobile Money directly.']);
        }
    }

    public function retry(Request $request, Order $order, PaymentGateway $gateway)
    {
        $this->authorizeOrder($request, $order);
        $method = $request->validate(['payment_method' => 'required|in:flutterwave,pesapal'])['payment_method'];
        abort_if($order->isPaid(), 400);

        try {
            return redirect()->away($gateway->start($order, $method));
        } catch (\Throwable $e) {
            return back()->withErrors(['payment' => $e->getMessage()]);
        }
    }

    public function callback(Request $request, string $provider, PaymentGateway $gateway, OrderService $orders)
    {
        $payment = null;
        try {
            if ($provider === 'flutterwave' && $request->get('transaction_id')) {
                $payment = $gateway->flutterwaveVerify($request->get('transaction_id'));
            } elseif ($provider === 'pesapal' && $request->get('OrderTrackingId')) {
                $payment = $gateway->pesapalVerify($request->get('OrderTrackingId'));
            }
        } catch (\Throwable $e) {
            Log::error('Payment verify failed', ['provider' => $provider, 'error' => $e->getMessage()]);
        }

        if ($payment) {
            $orders->markPaid($payment->order, $provider, $payment->gateway_reference ?? $payment->reference);
            $order = $payment->order;

            return redirect()->route('orders.show', [$order, 'token' => $order->access_token])->with('success', 'Payment received. Thank you!');
        }

        $ref = $request->get('tx_ref') ?? $request->get('OrderMerchantReference');
        $order = $ref ? Order::where('number', substr($ref, 0, strrpos($ref, '-') ?: strlen($ref)))->first() : null;
        if ($order) {
            return redirect()->route('orders.show', [$order, 'token' => $order->access_token])
                ->withErrors(['payment' => 'The payment was not completed. You can try again below.']);
        }

        return redirect()->route('home')->withErrors(['payment' => 'We could not confirm that payment.']);
    }

    /** Server-to-server notifications: Pesapal IPN (GET) and Flutterwave webhook (POST). */
    public function ipn(Request $request, string $provider, PaymentGateway $gateway, OrderService $orders)
    {
        $payment = null;
        if ($provider === 'pesapal' && ($id = $request->get('OrderTrackingId'))) {
            $payment = $gateway->pesapalVerify($id);

            if ($payment) {
                $orders->markPaid($payment->order, 'pesapal', $id);
            }

            return response()->json([
                'orderNotificationType' => $request->get('OrderNotificationType', 'IPNCHANGE'),
                'orderTrackingId' => $id,
                'orderMerchantReference' => $request->get('OrderMerchantReference'),
                'status' => 200,
            ]);
        }

        if ($provider === 'flutterwave') {
            $hash = Setting::get('flutterwave_secret_hash');
            if (! $hash || ! hash_equals($hash, (string) $request->header('verif-hash'))) {
                return response('invalid signature', 401);
            }
            if ($id = $request->input('data.id')) {
                $payment = $gateway->flutterwaveVerify((string) $id);
                if ($payment) {
                    $orders->markPaid($payment->order, 'flutterwave', (string) $id);
                }
            }

            return response('ok');
        }

        return response('unknown', 404);
    }

    public function order(Request $request, Order $order)
    {
        $this->authorizeOrder($request, $order);
        $order->load('items', 'club', 'discountCode');

        return view('site.order', [
            'order' => $order,
            'gateways' => array_diff_key(PaymentGateway::available(), ['manual' => 1]),
        ]);
    }

    private function authorizeOrder(Request $request, Order $order): void
    {
        $user = $request->user();
        $ok = ($user && ($user->isAdmin() || $order->user_id === $user->id))
            || hash_equals((string) $order->access_token, (string) $request->get('token'))
            || in_array($order->number, session('my_orders', []), true);
        abort_unless($ok, 403);
    }
}
