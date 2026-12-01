<?php

namespace App\Models;

use App\Models\Concerns\HasMedia;
use Illuminate\Database\Eloquent\Model;

class Campsite extends Model
{
    use HasMedia;

    protected $guarded = ['id'];

    protected $casts = [
        'gallery' => 'array',
        'videos' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    public function amenityList(): array
    {
        return collect(explode(',', (string) $this->amenities))->map(fn ($a) => trim($a))->filter()->values()->all();
    }
}
