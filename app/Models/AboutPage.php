<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutPage extends Model
{
    protected $fillable = [
        'page_title',
        'hero_title',
        'hero_content',
        'mission_title',
        'mission_content',
        'vision_title',
        'vision_content',
        'team_title',
        'team_members',
        'history_title',
        'history_content',
        'key_milestones',
        'is_active',
    ];

    protected $casts = [
        'team_members' => 'array',
        'key_milestones' => 'array',
        'is_active' => 'boolean',
    ];

    protected $attributes = [
        'team_members' => '[]',
        'key_milestones' => '[]',
        'is_active' => true,
    ];
}
