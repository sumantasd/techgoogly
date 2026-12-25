<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SuccessStory extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'client_name',
        'industry',
        'cover_image',
        'cover_image_alt',
        'hero_focal_position',
        'short_intro',
        'business_background',
        'initial_challenges',
        'technology_strategy',
        'solution_delivered',
        'implementation_highlights',
        'verified_results',
        'testimonial_quote',
        'testimonial_author',
        'testimonial_designation',
        'sort_order',
        'status',
        'seo_title',
        'seo_description',
        'published_at',
    ];

    protected $casts = [
        'implementation_highlights' => 'array',
        'verified_results' => 'array',
        'sort_order' => 'integer',
        'published_at' => 'datetime',
    ];

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function getCoverUrlAttribute(): ?string
    {
        if (empty($this->cover_image)) {
            return null;
        }
        return Str::startsWith($this->cover_image, ['http://', 'https://', '/'])
            ? $this->cover_image
            : asset('storage/' . ltrim($this->cover_image, '/'));
    }
}
