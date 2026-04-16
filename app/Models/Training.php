<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'content',
        'duration',
        'price',
        'level',
        'modules',
        'outcomes',
        'instructor_name',
        'instructor_bio',
        'schedule',
        'location',
        'max_participants',
        'current_participants',
        'image_url',
        'is_active',
        'is_featured',
        'start_date',
        'end_date',
    ];

    protected $casts = [
        'modules' => 'array',
        'outcomes' => 'array',
        'schedule' => 'array',
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    protected $attributes = [
        'modules' => '[]',
        'outcomes' => '[]',
        'schedule' => '[]',
        'price' => 0.00,
        'is_active' => true,
        'is_featured' => false,
        'max_participants' => 0,
        'current_participants' => 0,
    ];
}
