<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscountCode extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function club()
    {
        return $this->belongsTo(Club::class);
    }

    public function isUsable(): bool
    {
        if (! $this->is_active) {
            return false;
        }
        if ($this->starts_at && $this->starts_at->isFuture()) {
            return false;
        }
        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }
        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return false;
        }

        return true;
    }

    /** @param array<int, array{kind:string, line_total:int}> $lines */
    public function discountFor(array $lines): int
    {
        $eligible = collect($lines)
            ->filter(fn ($l) => $this->applies_to === 'all' || $this->applies_to === $l['kind'])
            ->sum('line_total');

        if ($eligible <= 0 || $eligible < $this->min_order) {
            return 0;
        }

        $amount = $this->type === 'fixed' ? $this->value : (int) round($eligible * $this->value / 100);

        return min($amount, $eligible);
    }

    public function label(): string
    {
        return $this->type === 'fixed' ? 'UGX '.number_format($this->value).' off' : $this->value.'% off';
    }
}
