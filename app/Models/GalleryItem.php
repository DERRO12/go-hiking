<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    use Concerns\HasMedia;

    protected $guarded = ['id'];

}
