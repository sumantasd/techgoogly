<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseStudy extends Model
{
    use HasFactory;

    protected $fillable = [
        'portfolio_project_id', 'title', 'slug', 'client', 'industry',
        'service', 'hero_image', 'gallery', 'challenge', 'approach',
        'solution', 'technology', 'results', 'metrics', 'testimonial',
        'project_url', 'status', 'is_featured', 'sort_order',
        'seo_title', 'seo_description', 'seo_keywords', 'og_image', 'published_at',
    ];

    protected $casts = [
        'gallery' => 'array',
        'technology' => 'array',
        'results' => 'array',
        'metrics' => 'array',
        'testimonial' => 'array',
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function portfolioProject()
    {
        return $this->belongsTo(PortfolioProject::class, 'portfolio_project_id');
    }
}
