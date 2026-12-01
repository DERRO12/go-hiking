<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    use Concerns\HasMedia;

    protected $guarded = ['id'];

    public function trips() { return $this->hasMany(Trip::class); }
    public function campsites() { return $this->hasMany(Campsite::class); }
    public function getRouteKeyName() { return "slug"; }
}
