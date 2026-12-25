<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortfolioProject extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'client_name',
        'category',
        'industry',
        'short_description',
        'description',
        'featured_image',
        'image_alt',
        'hero_focal_position',
        'gallery',
        'challenge',
        'challenge_heading',
        'challenge_cards',
        'solution',
        'solution_heading',
        'technical_approach',
        'results',
        'business_value',
        'technologies',
        'services',
        'related_project_ids',
        'project_url',
        'cta_text',
        'hero_cta_text',
        'hero_cta_url',
        'status',
        'is_featured',
        'show_on_case_studies',
        'show_on_portfolio',
        'show_on_featured',
        'sort_order',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'og_image',
        'published_at',
    ];

    protected $casts = [
        'gallery' => 'array',
        'technologies' => 'array',
        'services' => 'array',
        'challenge_cards' => 'array',
        'related_project_ids' => 'array',
        'is_featured' => 'boolean',
        'show_on_case_studies' => 'boolean',
        'show_on_portfolio' => 'boolean',
        'show_on_featured' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function caseStudy()
    {
        return $this->hasOne(CaseStudy::class, 'portfolio_project_id');
    }
}
