<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'image_media_id',
        'title',
        'slug',
        'eyebrow',
        'heading_highlight',
        'short_description',
        'description',
        'business_value',
        'technical_approach',
        'icon',
        'featured_image',
        'card_image',
        'intro_image',
        'image_alt',
        'banner_image',
        'service_type',
        'features',
        'capabilities',
        'service_types',
        'technologies',
        'benefits',
        'process',
        'use_cases',
        'deliverables',
        'faqs',
        'related_portfolio_ids',
        'related_service_ids',
        'cta_title',
        'cta_text',
        'cta_url',
        'status',
        'is_featured',
        'sort_order',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'focus_keyword',
        'canonical_url',
        'og_title',
        'og_description',
        'og_image',
        'twitter_title',
        'twitter_description',
        'twitter_image',
        'published_at',
    ];

    protected $casts = [
        'features' => 'array',
        'capabilities' => 'array',
        'service_types' => 'array',
        'technologies' => 'array',
        'benefits' => 'array',
        'process' => 'array',
        'use_cases' => 'array',
        'faqs' => 'array',
        'deliverables' => 'array',
        'related_portfolio_ids' => 'array',
        'related_service_ids' => 'array',
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
    ];

    protected $appends = ['effective_image_url', 'effective_image_alt'];

    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function imageMedia()
    {
        return $this->belongsTo(Media::class, 'image_media_id');
    }

    public function getEffectiveImageUrlAttribute(): ?string
    {
        if ($this->imageMedia) {
            return $this->imageMedia->url;
        }

        if ($this->featured_image) {
            if (str_starts_with($this->featured_image, 'http')) {
                return $this->featured_image;
            }
            return asset('storage/' . $this->featured_image);
        }

        if ($this->card_image) {
            if (str_starts_with($this->card_image, 'http')) {
                return $this->card_image;
            }
            return asset('storage/' . $this->card_image);
        }

        return null;
    }

    public function getEffectiveImageAltAttribute(): string
    {
        if ($this->image_alt) {
            return $this->image_alt;
        }

        if ($this->imageMedia && $this->imageMedia->alt_text) {
            return $this->imageMedia->alt_text;
        }

        return $this->title . ' by Tech Googly';
    }
}
