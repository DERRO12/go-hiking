<?php

namespace App\Models;

use App\Models\Concerns\HasMedia;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    use HasMedia;

    protected $guarded = ['id'];

    protected $casts = ['values' => 'array', 'is_active' => 'boolean'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function effectivePrice(): int
    {
        return $this->price ?? $this->product->price;
    }

    public function effectiveComparePrice(): ?int
    {
        return $this->compare_price ?? ($this->price === null ? $this->product->compare_price : null);
    }

    public function effectiveRentPrice(): ?int
    {
        return $this->rent_price_per_day ?? $this->product->rent_price_per_day;
    }

    public function effectiveAvailability(): string
    {
        return $this->availability ?: $this->product->availability;
    }

    public function isBuyable(): bool
    {
        return $this->is_active && $this->effectiveAvailability() !== 'out_of_stock';
    }

    public function toFrontend(): array
    {
        $p = $this->product;
        $avail = $this->effectiveAvailability();

        return [
            'id' => $this->id,
            'values' => $this->values,
            'label' => $this->label,
            'price' => $this->effectivePrice(),
            'compare' => $this->effectiveComparePrice(),
            'rent' => $this->effectiveRentPrice(),
            'availability' => $avail,
            'availability_label' => match ($avail) {
                'in_stock' => 'In stock in Kampala'.($this->stock ? ' · '.$this->stock.' left' : ''),
                'out_of_stock' => 'Sold out in this option',
                default => 'Pre-order, in your hands in '.$p->lead_time_days.' days',
            },
            'image' => $this->image_url,
            'sku' => $this->sku ?: $p->sku,
            'active' => $this->is_active,
        ];
    }
}
