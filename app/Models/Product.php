<?php

namespace App\Models;

use App\Models\Concerns\HasMedia;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasMedia;

    protected $guarded = ['id'];

    protected $with = ['variants'];

    protected $casts = [
        'gallery' => 'array',
        'specs' => 'array',
        'options' => 'array',
        'is_for_sale' => 'boolean',
        'is_rentable' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class)->orderBy('sort')->orderBy('id')->chaperone('product');
    }

    public function hasVariants(): bool
    {
        return ! empty($this->options) && $this->variants->where('is_active', true)->count() > 0;
    }

    /** Price range across active variants, for cards ("from UGX …"). */
    public function priceRange(): array
    {
        if (! $this->hasVariants()) {
            return [$this->price, $this->price];
        }
        $prices = $this->variants->where('is_active', true)->map->effectivePrice();

        return [(int) $prices->min(), (int) $prices->max()];
    }

    /** Colour swatches to preview on product cards. */
    public function swatches(): array
    {
        foreach ((array) $this->options as $o) {
            if (($o['type'] ?? '') === 'color') {
                return array_slice($o['values'] ?? [], 0, 6);
            }
        }

        return [];
    }

    /**
     * Rebuild variants from the option definitions: every combination of option values.
     * Existing variants with the same values keep their price/stock/photo.
     */
    public function syncVariantsFromOptions(): void
    {
        $opts = collect($this->options ?? [])->filter(fn ($o) => ! empty($o['name']) && ! empty($o['values']))->values();
        if ($opts->isEmpty()) {
            $this->variants()->delete();

            return;
        }
        $combos = [[]];
        foreach ($opts as $o) {
            $next = [];
            foreach ($combos as $c) {
                foreach ($o['values'] as $v) {
                    $next[] = $c + [$o['name'] => $v['label']];
                }
            }
            $combos = $next;
        }

        $existing = $this->variants()->get()->keyBy(fn ($v) => json_encode($v->values));
        $keep = [];
        foreach ($combos as $i => $values) {
            $k = json_encode($values);
            $variant = $existing[$k] ?? $this->variants()->create(['values' => $values, 'label' => implode(' / ', $values)]);
            $variant->update(['label' => implode(' / ', $values), 'sort' => $i]);
            $keep[] = $variant->id;
        }
        $this->variants()->whereNotIn('id', $keep)->delete();
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    public function getDiscountPercentAttribute(): ?int
    {
        if ($this->compare_price && $this->compare_price > $this->price) {
            return (int) round(100 - ($this->price / $this->compare_price * 100));
        }

        return null;
    }

    public function getAvailabilityLabelAttribute(): string
    {
        return match ($this->availability) {
            'in_stock' => 'In stock in Kampala',
            'out_of_stock' => 'Sold out',
            default => 'Pre-order, in your hands in '.$this->lead_time_days.' days',
        };
    }

    public function expectedDelivery(): \Illuminate\Support\Carbon
    {
        return now()->addDays($this->availability === 'in_stock' ? 1 : $this->lead_time_days);
    }
}
