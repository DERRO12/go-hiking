<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Club extends Model
{
    use Concerns\HasMedia;

    protected $guarded = ['id'];

    protected $casts = ["is_active" => "boolean"];
    public function codes() { return $this->hasMany(DiscountCode::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function trips() { return $this->hasMany(Trip::class); }
    public function members() { return $this->hasMany(User::class); }
}
