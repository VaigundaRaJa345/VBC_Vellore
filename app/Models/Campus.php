<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campus extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'domain',
        'preferred_campus_value',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
