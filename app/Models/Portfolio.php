<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'content',
        'client_name',
        'project_date',
        'technologies',
        'images',
        'project_url',
        'category',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'technologies' => 'array',
        'images' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected $attributes = [
        'technologies' => '[]',
        'images' => '[]',
        'is_featured' => false,
        'is_active' => true,
        'sort_order' => 0,
    ];
}
