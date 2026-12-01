<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use Concerns\HasMedia;

    protected $guarded = ['id'];

    protected $casts = ["published_at" => "datetime", "is_published" => "boolean"];
    public function getRouteKeyName() { return "slug"; }
    public function scopePublished($q) { return $q->where("is_published", true)->orderByDesc("published_at"); }
}
