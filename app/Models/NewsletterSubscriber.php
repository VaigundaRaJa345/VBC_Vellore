<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsletterSubscriber extends Model
{
    protected $fillable = [
        'campus_id',
        'email',
        'source_site',
        'synced_to_zoho',
    ];

    protected $casts = [
        'synced_to_zoho' => 'boolean',
    ];
}
