<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventPopup extends Model
{
    protected $fillable = [
        'campus_id',
        'title',
        'image_path',
        'link_url',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
