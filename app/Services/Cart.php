<?php

namespace App\Services;

use App\Models\Campsite;
use App\Models\DiscountCode;
use App\Models\Product;
use App\Models\Trip;
use Illuminate\Support\Carbon;

/**
 * Session cart holding gear purchases, gear hire, trip seats and campsite nights.
 */
class Cart
{
    private const KEY = 'gh_cart';

    public function raw(): array
    {
        return session(self::KEY, ['lines' => [], 'code' => null]);
    }

    private function save(array $cart): void
    {
        session([self::KEY => $cart]);
    }

    public function add(string $kind, int $id, int $qty = 1, array $opts = []): void
    {
        $cart = $this->raw();
        $key = $kind.':'.$id.':'.md5(json_encode($opts));
        if (isset($cart['lines'][$key])) {
            $cart['lines'][$key]['qty'] += $qty;
        } else {
            $cart['lines'][$key] = ['kind' => $kind, 'id' => $id, 'qty' => max(1, $qty), 'opts' => $opts];
        }
        $this->save($cart);
    }

    public function update(string $key, int $qty): void
    {
        $cart = $this->raw();
        if (isset($cart['lines'][$key])) {
            if ($qty <= 0) {
                unset($cart['lines'][$key]);
            } else {
                $cart['lines'][$key]['qty'] = min($qty, 50);
            }
        }
        $this->save($cart);
    }

    public function remove(string $key): void
    {
        $this->update($key, 0);
    }

    public function setCode(?string $code): void
    {
        $cart = $this->raw();
        $cart['code'] = $code;
        $this->save($cart);
    }

    public function clear(): void
    {
        session()->forget(self::KEY);
    }

    public function count(): int
    {
        return collect($this->raw()['lines'])->sum('qty');
    }

    /** Resolve lines against the database with live prices. */
    public function lines(): array
    {
        $out = [];
        foreach ($this->raw()['lines'] as $key => $l) {
            $line = $this->resolve($key, $l);
            if ($line) {
                $out[] = $line;
            }
        }

        return $out;
    }

    private function resolve(string $key, array $l): ?array
    {
        $qty = (int) $l['qty'];
        $opts = $l['opts'] ?? [];

        switch ($l['kind']) {
            case 'gear':
                $p = Product::active()->find($l['id']);
                if (! $p || ! $p->is_for_sale) {
                    return null;
                }
                $v = ! empty($opts['variant']) ? $p->variants()->where('is_active', true)->find($opts['variant']) : null;
                $price = $v ? $v->effectivePrice() : $p->price;
                $avail = $v ? $v->effectiveAvailability() : $p->availability;

                return [
                    'key' => $key, 'kind' => 'gear', 'id' => $p->id, 'model' => $p, 'name' => $p->name,
                    'variant_id' => $v?->id, 'variant_label' => $v?->label,
                    'qty' => $qty, 'unit_price' => $price, 'deposit' => 0, 'line_total' => $price * $qty,
                    'availability' => $avail,
                    'detail' => ($v ? $v->label.' · ' : '').($avail === 'in_stock' ? 'In stock' : 'Pre-order, '.$p->lead_time_days.' days'),
                    'image' => $v?->image_url ?: $p->image_url, 'opts' => $opts,
                ];

            case 'rental':
                $p = Product::active()->find($l['id']);
                if (! $p || ! $p->is_rentable) {
                    return null;
                }
                $start = Carbon::parse($opts['start'] ?? today());
                $end = Carbon::parse($opts['end'] ?? today()->addDay());
                $days = max(1, $start->diffInDays($end));
                $v = ! empty($opts['variant']) ? $p->variants()->where('is_active', true)->find($opts['variant']) : null;
                $rate = $v ? (int) $v->effectiveRentPrice() : (int) $p->rent_price_per_day;

                return [
                    'key' => $key, 'kind' => 'rental', 'id' => $p->id, 'model' => $p, 'name' => $p->name.' (hire)',
                    'variant_id' => $v?->id, 'variant_label' => $v?->label,
                    'qty' => $qty, 'unit_price' => $rate * $days, 'deposit' => ($p->rent_deposit ?? 0) * $qty,
                    'line_total' => $rate * $days * $qty, 'days' => $days,
                    'start' => $start->toDateString(), 'end' => $end->toDateString(),
                    'detail' => ($v ? $v->label.' · ' : '').$start->format('D j M').' to '.$end->format('D j M').' · '.$days.' day'.($days > 1 ? 's' : ''),
                    'image' => $v?->image_url ?: $p->image_url, 'opts' => $opts,
                ];

            case 'trip':
                $t = Trip::active()->find($l['id']);
                if (! $t) {
                    return null;
                }
                $dep = ! empty($opts['departure']) ? $t->departures()->find($opts['departure']) : null;
                $tier = $opts['tier'] ?? 'eac';
                $pkg = ! empty($opts['package']) ? $t->packages()->where('is_active', true)->find($opts['package']) : null;
                $unit = $t->priceFor($tier, $dep, $pkg);
                $start = $dep?->start_date ?? $t->start_date;
                $end = $dep?->end_date ?? $t->end_date;

                return [
                    'key' => $key, 'kind' => 'trip', 'id' => $t->id, 'model' => $t, 'name' => $t->title,
                    'qty' => $qty, 'unit_price' => $unit, 'deposit' => 0, 'line_total' => $unit * $qty,
                    'start' => $start?->toDateString(), 'end' => $end?->toDateString(),
                    'departure_id' => $dep?->id, 'tier' => ($t->hasTiers() || ($pkg && ($pkg->price_fr || $pkg->price_fnr))) ? $tier : null,
                    'package_id' => $pkg?->id, 'package_name' => $pkg?->name,
                    'detail' => ($pkg ? $pkg->name.' · ' : '').($start ? $start->format('D j M Y') : 'Flexible date').' · '.$qty.' seat'.($qty > 1 ? 's' : '')
                        .(($t->hasTiers() || ($pkg && ($pkg->price_fr || $pkg->price_fnr))) ? ' · '.Trip::TIERS[$tier] : ''),
                    'image' => $t->image_url, 'opts' => $opts,
                ];

            case 'campsite':
                $c = Campsite::active()->find($l['id']);
                if (! $c) {
                    return null;
                }
                $start = Carbon::parse($opts['start'] ?? today());
                $end = Carbon::parse($opts['end'] ?? today()->addDay());
                $nights = max(1, $start->diffInDays($end));

                return [
                    'key' => $key, 'kind' => 'campsite', 'id' => $c->id, 'model' => $c, 'name' => $c->name,
                    'qty' => $qty, 'unit_price' => $c->price_per_night * $nights, 'deposit' => 0,
                    'line_total' => $c->price_per_night * $nights * $qty, 'days' => $nights,
                    'start' => $start->toDateString(), 'end' => $end->toDateString(),
                    'detail' => $start->format('D j M').' to '.$end->format('D j M').' · '.$nights.' night'.($nights > 1 ? 's' : '').' · '.$qty.' pitch'.($qty > 1 ? 'es' : ''),
                    'image' => $c->image_url, 'opts' => $opts,
                ];
        }

        return null;
    }

    public function code(): ?DiscountCode
    {
        $code = $this->raw()['code'] ?? null;
        if (! $code) {
            return null;
        }
        $dc = DiscountCode::where('code', $code)->first();

        return $dc && $dc->isUsable() ? $dc : null;
    }

    /** Delivery fee for gear when the customer chooses delivery; free over the admin threshold. */
    public static function deliveryFee(array $lines, string $fulfilment): int
    {
        $gear = collect($lines)->where('kind', 'gear')->sum('line_total');
        if ($fulfilment !== 'delivery' || $gear === 0) {
            return 0;
        }
        $freeOver = (int) \App\Models\Setting::get('free_delivery_over', 200000);

        return $freeOver > 0 && $gear >= $freeOver ? 0 : (int) \App\Models\Setting::get('delivery_fee', 10000);
    }

    public function totals(string $fulfilment = 'pickup'): array
    {
        $lines = $this->lines();
        $subtotal = collect($lines)->sum('line_total');
        $deposit = collect($lines)->sum('deposit');
        $code = $this->code();
        $discount = $code ? $code->discountFor($lines) : 0;

        return [
            'lines' => $lines,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'deposit' => $deposit,
            'delivery_fee' => $fee = self::deliveryFee($lines, $fulfilment),
            'total' => max(0, $subtotal - $discount) + $deposit + $fee,
            'code' => $code,
        ];
    }
}
