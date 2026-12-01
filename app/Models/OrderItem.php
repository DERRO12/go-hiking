<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $guarded = ['id'];

    protected $casts = ["meta" => "array", "start_date" => "date", "end_date" => "date"];
    public function order() { return $this->belongsTo(Order::class); }
    public function item()
    {
        return match ($this->kind) {
            "gear", "rental" => Product::find($this->item_id),
            "trip" => Trip::find($this->item_id),
            "campsite" => Campsite::find($this->item_id),
            default => null,
        };
    }
}
