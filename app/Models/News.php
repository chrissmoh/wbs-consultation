<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'author_name',
        'author_title',
        'category',
        'tags',
        'image_url',
        'image_alt',
        'is_featured',
        'is_published',
        'published_at',
        'view_count',
        'meta_data',
        'is_active',
    ];

    protected $casts = [
        'tags' => 'array',
        'meta_data' => 'array',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'is_active' => 'boolean',
        'published_at' => 'datetime',
    ];

    protected $attributes = [
        'tags' => '[]',
        'meta_data' => '[]',
        'view_count' => 0,
        'is_featured' => false,
        'is_published' => false,
        'is_active' => true,
    ];
}
