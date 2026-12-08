<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DisclosureItem extends Model
{
    protected $fillable = [
        'campus_id',
        'section',
        'sr_no',
        'sr_label',
        'title',
        'details',
        'extra',
        'col3',
        'col4',
        'document_path',
        'sort_order',
    ];
}
