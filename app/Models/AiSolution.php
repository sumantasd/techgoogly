<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiSolution extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'short_description', 'description', 'icon',
        'featured_image', 'banner_image', 'capabilities', 'use_cases',
        'technologies', 'benefits', 'workflow', 'cta_title', 'cta_text',
        'cta_url', 'status', 'is_featured', 'sort_order', 'seo_title',
        'seo_description', 'seo_keywords', 'og_image', 'published_at',
    ];

    protected $casts = [
        'capabilities' => 'array',
        'use_cases' => 'array',
        'technologies' => 'array',
        'benefits' => 'array',
        'workflow' => 'array',
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
    ];
}
