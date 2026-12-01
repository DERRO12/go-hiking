<?php

namespace App\Models;

use App\Models\Concerns\HasMedia;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasMedia;

    protected $guarded = ['id'];

    protected $casts = ['gallery' => 'array', 'is_available' => 'boolean', 'with_driver' => 'boolean'];

    public function featureList(): array
    {
        return collect(explode(',', (string) $this->features))->map(fn ($f) => trim($f))->filter()->values()->all();
    }
}
