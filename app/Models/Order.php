<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'paid_at' => 'datetime',
        'expected_delivery' => 'date',
    ];

    public const STATUSES = [
        'pending' => 'Awaiting payment',
        'confirmed' => 'Confirmed',
        'ordered' => 'Ordered from supplier',
        'in_transit' => 'In transit to Kampala',
        'ready' => 'Ready for pickup / delivery',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            $order->number ??= 'GH-'.now()->format('ymd').'-'.strtoupper(Str::random(5));
            $order->access_token ??= Str::random(40);
        });
    }

    public function getRouteKeyName()
    {
        return 'number';
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function club()
    {
        return $this->belongsTo(Club::class);
    }

    public function discountCode()
    {
        return $this->belongsTo(DiscountCode::class);
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    /** WhatsApp group links unlocked by this order (trips and campsites), only once paid. */
    public function groupLinks(): array
    {
        if (! $this->isPaid()) {
            return [];
        }

        return $this->items->map(function (OrderItem $i) {
            if (! in_array($i->kind, ['trip', 'campsite'])) {
                return null;
            }
            $link = $i->item()?->whatsapp_group_link ?: Setting::get('community_whatsapp_link');

            return $link ? ['name' => $i->name, 'link' => $link] : null;
        })->filter()->unique('link')->values()->all();
    }

    /** Private trip/campsite details unlocked once paid: group link, meeting point, guide, instructions. */
    public function joiningDetails(): array
    {
        if (! $this->isPaid()) {
            return [];
        }

        return $this->items->whereIn('kind', ['trip', 'campsite'])->map(function (OrderItem $i) {
            $m = $i->item();
            if (! $m) {
                return null;
            }
            $isTrip = $m instanceof Trip;

            return array_filter([
                'name' => $i->name.($i->package_name ? ' ('.$i->package_name.')' : ''),
                'kind' => $i->kind,
                'date' => $i->start_date?->format('D j M Y'),
                'link' => $m->whatsapp_group_link ?: Setting::get('community_whatsapp_link'),
                'meeting_point' => $isTrip ? $m->meeting_point : $m->location,
                'departure_time' => $isTrip ? $m->departure_time : null,
                'return_time' => $isTrip ? $m->return_time : null,
                'map' => $isTrip ? $m->meeting_map_link : $m->map_link,
                'guide' => $isTrip ? trim(($m->guide_name ?? '').' '.($m->guide_phone ?? '')) : null,
                'info' => $m->joining_info,
                'gear_list' => $isTrip ? $m->listItems('gear_list') : [],
            ]);
        })->filter()->values()->all();
    }

    public function kinds(): array
    {
        return $this->items->pluck('kind')->unique()->values()->all();
    }
}
