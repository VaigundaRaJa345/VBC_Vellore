<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnquiryLog extends Model
{
    protected $fillable = [
        'campus_id',
        'page_path',
        'lead_source',
        'grade',
        'utm_source',
        'utm_campaign',
        'city',
        'country',
    ];
}
