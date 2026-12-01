<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departure extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function capacityValue(): int
    {
        return $this->capacity ?? $this->trip->capacity;
    }

    public function bookedSeats(): int
    {
        return (int) OrderItem::where('kind', 'trip')->where('departure_id', $this->id)
            ->whereHas('order', fn ($o) => $o->where('payment_status', 'paid'))->sum('quantity');
    }

    public function seatsLeft(): int
    {
        return max(0, $this->capacityValue() - $this->bookedSeats());
    }

    public function closesAt(): \Illuminate\Support\Carbon
    {
        return $this->start_date->copy()->subDays($this->trip->close_days_before)->startOfDay();
    }

    public function isBookable(): bool
    {
        return $this->status === 'open'
            && $this->start_date->gte(today())
            && ($this->trip->close_days_before === 0 || now()->lt($this->closesAt()))
            && $this->seatsLeft() > 0;
    }

    public function label(): string
    {
        $end = $this->end_date && ! $this->end_date->eq($this->start_date) ? ' – '.$this->end_date->format('D j M') : '';

        return $this->start_date->format('D j M Y').$end;
    }

    public function basePrice(): int
    {
        return $this->price ?? $this->trip->price;
    }
}
