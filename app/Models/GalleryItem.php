<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    protected $fillable = [
        'campus_id',
        'title',
        'category',
        'description',
        'image_path',
        'sort_order',
    ];
}
