<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomePage extends Model
{
    protected $fillable = [
        'hero_title',
        'hero_subtitle',
        'hero_button_text',
        'hero_button_link',
        'about_section_title',
        'about_section_content',
        'services_title',
        'services_items',
        'testimonials_title',
        'testimonials',
        'stats_title',
        'stats_items',
        'cta_title',
        'cta_content',
        'cta_button_text',
        'cta_button_link',
        'is_active',
    ];

    protected $casts = [
        'services_items' => 'array',
        'testimonials' => 'array',
        'stats_items' => 'array',
        'is_active' => 'boolean',
    ];

    protected $attributes = [
        'services_items' => '[]',
        'testimonials' => '[]',
        'stats_items' => '[]',
        'is_active' => true,
    ];
}
