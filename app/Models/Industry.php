<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Industry extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'short_description', 'description', 'icon',
        'featured_image', 'banner_image', 'challenges', 'solutions',
        'services', 'case_studies', 'technologies', 'cta_title',
        'cta_text', 'cta_url', 'status', 'is_featured', 'sort_order',
        'seo_title', 'seo_description', 'seo_keywords', 'og_image', 'published_at',
    ];

    protected $casts = [
        'challenges' => 'array',
        'solutions' => 'array',
        'services' => 'array',
        'case_studies' => 'array',
        'technologies' => 'array',
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
    ];
}
