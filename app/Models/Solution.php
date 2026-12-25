<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Solution extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'short_description', 'description', 'icon',
        'featured_image', 'banner_image', 'features', 'benefits',
        'use_cases', 'industries', 'technologies', 'cta_title',
        'cta_text', 'cta_url', 'status', 'is_featured', 'sort_order',
        'seo_title', 'seo_description', 'seo_keywords', 'og_image', 'published_at',
    ];

    protected $casts = [
        'features' => 'array',
        'benefits' => 'array',
        'use_cases' => 'array',
        'industries' => 'array',
        'technologies' => 'array',
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
    ];
}
