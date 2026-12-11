<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampusBanner extends Model
{
    protected $fillable = [
        'campus_id',
        'title',
        'image_path',
        'link_url',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
