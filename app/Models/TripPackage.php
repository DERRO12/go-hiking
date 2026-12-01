<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TripPackage extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['is_popular' => 'boolean', 'is_active' => 'boolean'];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function priceFor(?string $tier = 'eac'): int
    {
        return match ($tier) {
            'fr' => $this->price_fr ?: $this->price,
            'fnr' => $this->price_fnr ?: $this->price,
            default => $this->price,
        };
    }

    public function inclusionList(): array
    {
        return collect(preg_split('/\r\n|\n|\r/', (string) $this->inclusions))->map(fn ($l) => trim($l, " -*\t"))->filter()->values()->all();
    }

    /** Seats left in this package on a departure (null when the package has no own limit). */
    public function seatsLeftOn(?Departure $departure): ?int
    {
        if (! $this->seats_per_departure) {
            return null;
        }
        $booked = (int) OrderItem::where('kind', 'trip')->where('package_id', $this->id)
            ->when($departure, fn ($q) => $q->where('departure_id', $departure->id))
            ->whereHas('order', fn ($o) => $o->where('payment_status', 'paid'))->sum('quantity');

        return max(0, $this->seats_per_departure - $booked);
    }
}
