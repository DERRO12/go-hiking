<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use Concerns\HasMedia;

    protected $guarded = ['id'];

    protected $casts = ["is_active" => "boolean"];
}
