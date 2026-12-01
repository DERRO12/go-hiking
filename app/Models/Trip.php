<?php

namespace App\Models;

use App\Models\Concerns\HasMedia;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasMedia;

    protected $guarded = ['id'];

    protected $casts = [
        'gallery' => 'array',
        'itinerary' => 'array',
        'videos' => 'array',
        'faqs' => 'array',
        'booking_deadline' => 'datetime',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public const TYPES = ['hike' => 'Hike', 'day_trip' => 'Day hike', 'expedition' => 'Mountain expedition', 'camping' => 'Camping', 'gorilla' => 'Gorilla trekking', 'cycling' => 'Cycling', 'safari' => 'Safari'];

    public const DIFFICULTIES = ['easy' => 'Easy', 'moderate' => 'Moderate', 'challenging' => 'Challenging', 'extreme' => 'Extreme'];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function club()
    {
        return $this->belongsTo(Club::class);
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    public function scopeUpcoming($q)
    {
        return $q->where(fn ($w) => $w->whereNull('start_date')->orWhere('start_date', '>=', today())
            ->orWhereHas('departures', fn ($d) => $d->where('start_date', '>=', today())->where('status', 'open')));
    }

    public const TIERS = [
        'eac' => 'East African citizen',
        'fr' => 'Foreign resident',
        'fnr' => 'Foreign non-resident',
    ];

    public function departures()
    {
        return $this->hasMany(Departure::class)->orderBy('start_date');
    }

    /** Upcoming open departures; trips without any fall back to their single start date. */
    public function openDepartures()
    {
        return $this->departures->filter(fn (Departure $d) => $d->status === 'open' && $d->start_date->gte(today()))->values();
    }

    public function nextDeparture(): ?Departure
    {
        return $this->openDepartures()->first(fn ($d) => $d->isBookable()) ?? $this->openDepartures()->first();
    }

    public function nextDate(): ?\Illuminate\Support\Carbon
    {
        return $this->nextDeparture()?->start_date ?? $this->start_date;
    }

    public function hasTiers(): bool
    {
        return (bool) ($this->price_fr || $this->price_fnr);
    }

    public function packages()
    {
        return $this->hasMany(TripPackage::class)->orderBy('sort')->orderBy('price');
    }

    public function activePackages()
    {
        return $this->packages->where('is_active', true)->values();
    }

    /** Lowest price a customer can pay (for cards and listings). */
    public function fromPrice(): int
    {
        $pk = $this->activePackages();

        return $pk->count() ? (int) $pk->min('price') : $this->price;
    }

    public function priceFor(?string $tier = 'eac', ?Departure $departure = null, ?TripPackage $package = null): int
    {
        if ($package) {
            // a departure-specific price acts as a surcharge/discount relative to the trip's base price
            $delta = $departure && $departure->price !== null ? $departure->price - $this->price : 0;

            return max(0, $package->priceFor($tier) + $delta);
        }
        $base = $departure?->basePrice() ?? $this->price;

        return match ($tier) {
            'fr' => $this->price_fr ?: $base,
            'fnr' => $this->price_fnr ?: $base,
            default => $base,
        };
    }

    public function bookedSeats(): int
    {
        return (int) OrderItem::where('kind', 'trip')->where('item_id', $this->id)->whereNull('departure_id')
            ->whereHas('order', fn ($o) => $o->where('payment_status', 'paid'))
            ->sum('quantity');
    }

    public function seatsLeft(): int
    {
        return max(0, $this->capacity - $this->bookedSeats());
    }

    /** Open for booking: active, seats left, not departed, before deadline, and has a WhatsApp group link. */
    public function isBookable(): bool
    {
        if (! $this->is_active) {
            return false;
        }
        if ($this->departures->count()) {
            return $this->openDepartures()->contains(fn ($d) => $d->isBookable());
        }
        if ($this->seatsLeft() <= 0) {
            return false;
        }
        if ($this->start_date && $this->close_days_before && now()->gte($this->start_date->copy()->subDays($this->close_days_before))) {
            return false;
        }
        if ($this->start_date && $this->start_date->lt(today())) {
            return false;
        }
        if ($this->booking_deadline && $this->booking_deadline->isPast()) {
            return false;
        }

        return true;
    }

    public function groupLink(): ?string
    {
        return $this->whatsapp_group_link ?: Setting::get('community_whatsapp_link');
    }

    public function listItems(string $field): array
    {
        return collect(preg_split('/\r\n|\n|\r/', (string) $this->{$field}))
            ->map(fn ($l) => trim($l, " -*\t"))->filter()->values()->all();
    }

    public function getDifficultyLevelAttribute(): int
    {
        return ['easy' => 1, 'moderate' => 2, 'challenging' => 3, 'extreme' => 4][$this->difficulty] ?? 1;
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? ucfirst($this->type);
    }
}
