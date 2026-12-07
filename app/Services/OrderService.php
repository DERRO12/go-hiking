<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(private SmsService $sms)
    {
    }

    public function createFromCart(Cart $cart, array $customer, ?int $userId): Order
    {
        $t = $cart->totals($customer['fulfilment'] ?? 'pickup');

        return DB::transaction(function () use ($t, $customer, $userId) {
            $code = $t['code'];
            $expected = collect($t['lines'])->where('kind', 'gear')
                ->map(fn ($l) => now()->addDays(($l['availability'] ?? $l['model']->availability) === 'in_stock' ? 1 : $l['model']->lead_time_days))->max();

            $order = Order::create([
                'user_id' => $userId,
                'customer_name' => $customer['name'],
                'customer_phone' => $customer['phone'],
                'customer_email' => $customer['email'] ?? null,
                'delivery_address' => $customer['address'] ?? null,
                'notes' => $customer['notes'] ?? null,
                'subtotal' => $t['subtotal'],
                'discount' => $t['discount'],
                'deposit' => $t['deposit'],
                'delivery_fee' => $t['delivery_fee'],
                'fulfilment' => $customer['fulfilment'] ?? 'pickup',
                'total' => $t['total'],
                'discount_code_id' => $code?->id,
                'club_id' => $code?->club_id,
                'commission_amount' => 0,
                'commission_status' => $code?->club_id ? 'pending' : 'none',
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'payment_method' => $customer['payment_method'] ?? null,
                'expected_delivery' => $expected?->toDateString(),
            ]);

            if ($order->club_id) {
                $rate = (float) ($code->club->commission_rate ?? 0);
                $order->update(['commission_amount' => (int) round(($order->subtotal - $order->discount) * $rate / 100)]);
            }

            foreach ($t['lines'] as $l) {
                $order->items()->create([
                    'kind' => $l['kind'],
                    'item_id' => $l['id'],
                    'name' => $l['name'],
                    'quantity' => $l['qty'],
                    'unit_price' => $l['unit_price'],
                    'deposit' => $l['deposit'],
                    'line_total' => $l['line_total'],
                    'start_date' => $l['start'] ?? null,
                    'end_date' => $l['end'] ?? null,
                    'days' => $l['days'] ?? null,
                    'departure_id' => $l['departure_id'] ?? null,
                    'package_id' => $l['package_id'] ?? null,
                    'package_name' => $l['package_name'] ?? null,
                    'variant_id' => $l['variant_id'] ?? null,
                    'variant_label' => $l['variant_label'] ?? null,
                    'tier' => $l['tier'] ?? null,
                    'meta' => ['detail' => $l['detail']],
                ]);
            }

            return $order->load('items');
        });
    }

    /** Called once a payment is confirmed (gateway callback, webhook or admin). Idempotent. */
    public function markPaid(Order $order, string $method, ?string $reference = null): void
    {
        if ($order->isPaid()) {
            return;
        }

        $order->update([
            'payment_status' => 'paid',
            'payment_method' => $method,
            'payment_reference' => $reference ?? $order->payment_reference,
            'paid_at' => now(),
            'status' => $order->status === 'pending' ? 'confirmed' : $order->status,
        ]);

        if ($order->discountCode) {
            $order->discountCode->increment('used_count');
        }

        $order->load('items');
        $this->sendConfirmation($order);
    }

    public function sendConfirmation(Order $order): void
    {
        $site = Setting::get('site_name', 'Tefxia Outdoors');
        $msg = "{$site}: payment received for order {$order->number} (UGX ".number_format($order->total).').';

        foreach ($order->joiningDetails() as $d) {
            $msg .= ' '.$d['name'].(isset($d['date']) ? ' ('.$d['date'].')' : '').':';
            if (isset($d['departure_time']) || isset($d['meeting_point'])) {
                $msg .= ' meet '.trim(($d['departure_time'] ?? '').' at '.($d['meeting_point'] ?? 'the meeting point'), ' ').'.';
            }
            if (isset($d['link'])) {
                $msg .= ' WhatsApp group: '.$d['link'];
            }
        }
        if (in_array('gear', $order->kinds()) && $order->expected_delivery) {
            $msg .= ' Gear expected by '.$order->expected_delivery->format('j M').'.';
        }
        $msg .= ' Track: '.route('orders.show', [$order, 'token' => $order->access_token]);

        $this->sms->send($order->customer_phone, $msg);
        $this->sms->notifyAdmin("New paid order {$order->number}: UGX ".number_format($order->total)." from {$order->customer_name} ({$order->customer_phone}).");
    }

    public function notifyStatus(Order $order): void
    {
        if (! Setting::flag('sms_on_status_change')) {
            return;
        }
        $site = Setting::get('site_name', 'Tefxia Outdoors');
        $this->sms->send($order->customer_phone, "{$site}: order {$order->number} is now \"{$order->status_label}\".");
    }
}
