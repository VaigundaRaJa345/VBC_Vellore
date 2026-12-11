<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    protected $fillable = [
        'campus_id',
        'author_id',
        'title',
        'slug',
        'category',
        'summary',
        'body',
        'featured_image_url',
        'gallery_images',
        'video_path',
        'video_url',
        'external_links',
        'is_published',
        'status',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
        'published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'gallery_images' => 'array',
        'external_links' => 'array',
        'reviewed_at' => 'datetime',
        'published_at' => 'datetime',
    ];

    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where('status', 'approved')
            ->orderByDesc('published_at');
    }
}
