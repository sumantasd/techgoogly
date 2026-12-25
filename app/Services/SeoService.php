<?php

namespace App\Services;

use App\Models\SiteSetting;

class SeoService
{
    /**
     * Generate metadata array with fallback hierarchy.
     */
    public static function generate(?object $model = null, array $defaults = []): array
    {
        $siteName = SiteSetting::get('site_name', 'Tech Googly');
        $defaultTitle = SiteSetting::get('seo_default_title', 'Tech Googly — Enterprise Digital & AI Engineering');
        $defaultDesc = SiteSetting::get('seo_default_description', 'Architecting high-scale digital platforms, autonomous AI agents, and web software.');
        $defaultKeywords = SiteSetting::get('seo_default_keywords', 'software development, AI agents, web engineering, SaaS, tech googly');
        $defaultOgImage = SiteSetting::get('seo_default_og_image', asset('images/og-image.jpg'));

        $title = $model->seo_title ?? $model->title ?? $model->name ?? $defaults['title'] ?? $defaultTitle;
        $description = $model->seo_description ?? $model->short_description ?? $model->excerpt ?? $defaults['description'] ?? $defaultDesc;
        $keywords = $model->seo_keywords ?? $defaults['keywords'] ?? $defaultKeywords;
        $canonical = $model->canonical_url ?? $defaults['canonical'] ?? url()->current();
        $ogTitle = $model->og_title ?? $title;
        $ogDesc = $model->og_description ?? $description;
        $ogImage = $model->og_image ?? $model->featured_image ?? $model->banner_image ?? $defaults['og_image'] ?? $defaultOgImage;

        return [
            'site_name' => $siteName,
            'title' => $title,
            'description' => $description,
            'keywords' => $keywords,
            'canonical' => $canonical,
            'og_title' => $ogTitle,
            'og_description' => $ogDesc,
            'og_image' => $ogImage,
        ];
    }
}
