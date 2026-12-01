<?php

namespace App\Models;

use App\Models\Concerns\HasMedia;
use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    use HasMedia;

    protected $guarded = ['id'];

    protected $casts = ['is_active' => 'boolean'];

    public function getVideoUrlAttribute(): ?string
    {
        return static::mediaUrl($this->video);
    }
}
