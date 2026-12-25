<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NavigationItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_location', 'label', 'url', 'route_name', 'link_type',
        'linkable_type', 'linkable_id', 'parent_id',
        'icon', 'description', 'sort_order', 'target', 'status',
    ];

    public function parent()
    {
        return $this->belongsTo(NavigationItem::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(NavigationItem::class, 'parent_id')->orderBy('sort_order', 'asc');
    }

    public function linkable()
    {
        return $this->morphTo();
    }

    /**
     * Resolve the target URL dynamically.
     */
    public function getResolvedUrlAttribute(): string
    {
        if ($this->linkable_type && $this->linkable_id) {
            $entity = $this->linkable;
            if ($entity) {
                return match ($this->linkable_type) {
                    \App\Models\Service::class => route('services.show', $entity->slug),
                    \App\Models\AiSolution::class => route('ai.show', $entity->slug),
                    \App\Models\Solution::class => route('solutions.show', $entity->slug),
                    \App\Models\Industry::class => route('industries.show', $entity->slug),
                    \App\Models\PortfolioProject::class, \App\Models\CaseStudy::class => route('work.show', $entity->slug),
                    \App\Models\BlogPost::class => route('insights.show', $entity->slug),
                    \App\Models\Page::class => route('company.index'),
                    \App\Models\Faq::class => route('contact.index'),
                    \App\Models\PricingPlan::class => route('pricing.index'),
                    default => $this->url ?? '#',
                };
            }
        }

        if ($this->route_name && \Illuminate\Support\Facades\Route::has($this->route_name)) {
            return route($this->route_name);
        }

        return $this->url ?? '#';
    }

    /**
     * Determine if item should be visible publicly.
     */
    public function isPubliclyVisible(): bool
    {
        if ($this->status !== 'published') {
            return false;
        }

        if ($this->linkable_type && $this->linkable_id) {
            $entity = $this->linkable;
            if (!$entity) {
                return false;
            }
            if (isset($entity->status) && $entity->status !== 'published') {
                return false;
            }
        }

        return true;
    }
}

