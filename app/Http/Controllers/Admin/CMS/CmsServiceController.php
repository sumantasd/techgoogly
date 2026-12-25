<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\HomepageSection;
use App\Models\PortfolioProject;
use App\Models\ActivityLog;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class CmsServiceController extends Controller
{
    public function index(Request $request)
    {
        $servicesPageSection = HomepageSection::firstOrCreate(
            ['section_key' => 'services_page'],
            [
                'title' => 'Services Page Settings & Static Content',
                'sort_order' => 2,
                'is_active' => true,
                'content' => [
                    'hero_eyebrow' => 'ENGINEERING CAPABILITIES',
                    'hero_heading' => 'Software Engineering & Intelligent System Capabilities.',
                    'hero_heading_highlight' => 'Capabilities.',
                    'hero_description' => 'Architecting high-concurrency web platforms, mobile products, cloud infrastructure, SaaS systems, and autonomous AI task pipelines for global enterprise leaders.',
                    'hero_primary_cta_text' => 'Start Your Engineering Project →',
                    'hero_primary_cta_url' => '/contact',
                    'hero_secondary_cta_text' => 'Explore Tech Ecosystem',
                    'hero_secondary_cta_url' => '#tech-ecosystem',
                    
                    'excellence_eyebrow' => '01 • ENGINEERING EXCELLENCE',
                    'excellence_heading' => 'From first idea to production-grade digital systems.',
                    'excellence_heading_highlight' => 'production-grade digital systems.',
                    'excellence_description' => 'We combine modern frameworks, clean software architecture, and rigorous quality engineering to deliver software that scales effortlessly.',
                    'excellence_cta_text' => 'Schedule Technical Consultation →',
                    'excellence_cta_url' => '/contact',

                    'spectrum_eyebrow' => '02 • COMPLETE SPECTRUM',
                    'spectrum_heading' => 'Complete Engineering Capability Spectrum.',
                    'spectrum_heading_highlight' => 'Capability Spectrum.',
                    'spectrum_description' => 'Comprehensive software development capabilities tailored to meet complex business goals and technical benchmarks.',

                    'tech_eyebrow' => '03 • ENTERPRISE ECOSYSTEM',
                    'tech_heading' => 'Proven Enterprise Engineering Ecosystem.',
                    'tech_heading_highlight' => 'Engineering Ecosystem.',
                    'tech_description' => 'We leverage battle-tested technologies and modern cloud services to build resilient, maintainable software.',
                    'tech_list' => [
                        ['name' => 'Laravel 12 / PHP 8.4', 'category' => 'Backend & API', 'subtitle' => 'High-concurrency web apps, REST & GraphQL APIs'],
                        ['name' => 'React & Next.js', 'category' => 'Frontend Architecture', 'subtitle' => 'SSR, responsive UI design systems'],
                        ['name' => 'Vue.js & Nuxt', 'category' => 'Frontend Architecture', 'subtitle' => 'Reactive web applications & dashboards'],
                        ['name' => 'Flutter & React Native', 'category' => 'Mobile Platforms', 'subtitle' => 'Cross-platform iOS and Android apps'],
                        ['name' => 'MySQL & PostgreSQL', 'category' => 'Data Infrastructure', 'subtitle' => 'ACID ledgers & relational data schemas'],
                        ['name' => 'AWS & Cloudflare', 'category' => 'Cloud & DevOps', 'subtitle' => 'Serverless, CI/CD, CDN & edge security'],
                    ],

                    'cta_eyebrow' => 'START YOUR PROJECT',
                    'cta_heading' => 'Have a technology challenge? Let\'s design the right system for it.',
                    'cta_heading_highlight' => 'the right system for it.',
                    'cta_description' => 'Speak directly with Tech Googly technology architects to evaluate your software architecture or AI requirements.',
                    'cta_button_text' => 'Start Your Engineering Project →',
                    'cta_button_url' => '/contact',

                    'seo_title' => 'Engineering Services & Capabilities | Tech Googly',
                    'seo_description' => 'Custom software engineering, AI agent implementation, SaaS platforms, and enterprise cloud architecture built by Tech Googly.',
                    'canonical_url' => '',
                    'og_image' => '',
                ]
            ]
        );

        $query = Service::with(['category', 'imageMedia']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id') && $request->category_id !== 'All') {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status') && $request->status !== 'All') {
            $query->where('status', $request->status);
        }

        $services = $query->orderBy('sort_order', 'asc')->orderBy('created_at', 'desc')->get();
        $categories = ServiceCategory::orderBy('sort_order', 'asc')->get();
        $allPortfolioProjects = PortfolioProject::where('status', 'published')->orderBy('title', 'asc')->get(['id', 'title', 'category']);
        $allServicesList = Service::orderBy('title', 'asc')->get(['id', 'title', 'slug', 'category_id']);

        return view('admin.cms.services.index', compact('servicesPageSection', 'services', 'categories', 'allPortfolioProjects', 'allServicesList'));
    }

    public function updateServicesPage(Request $request)
    {
        $section = HomepageSection::firstOrCreate(
            ['section_key' => 'services_page'],
            [
                'title' => 'Services Page Settings & Static Content',
                'sort_order' => 2,
                'is_active' => true,
                'content' => [],
            ]
        );

        $validated = $request->validate([
            'content' => 'required|array',
        ]);

        $existingContent = $section->content ?? [];
        $section->content = array_merge($existingContent, $validated['content']);
        $section->save();

        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Updated Services Page CMS settings and hero content",
        ]);

        return redirect()->back()->with('success', 'Services Page CMS settings updated successfully.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug',
            'category_id' => 'nullable|exists:service_categories,id',
            'image_media_id' => 'nullable|exists:media,id',
            'eyebrow' => 'nullable|string|max:255',
            'heading_highlight' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'business_value' => 'nullable|string',
            'technical_approach' => 'nullable|string',
            'icon' => 'nullable|string',
            'featured_image' => 'nullable|string',
            'card_image' => 'nullable|string',
            'intro_image' => 'nullable|string',
            'image_alt' => 'nullable|string|max:255',
            'banner_image' => 'nullable|string',
            'service_type' => 'nullable|string',
            'features' => 'nullable',
            'capabilities' => 'nullable',
            'technologies' => 'nullable',
            'benefits' => 'nullable',
            'process' => 'nullable',
            'use_cases' => 'nullable',
            'deliverables' => 'nullable',
            'related_portfolio_ids' => 'nullable',
            'related_service_ids' => 'nullable',
            'cta_title' => 'nullable|string',
            'cta_text' => 'nullable|string',
            'cta_url' => 'nullable|string',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'nullable',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'focus_keyword' => 'nullable|string|max:255',
            'canonical_url' => 'nullable|string|max:255',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string',
            'og_image' => 'nullable|string|max:255',
            'twitter_title' => 'nullable|string|max:255',
            'twitter_description' => 'nullable|string',
            'twitter_image' => 'nullable|string|max:255',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['sort_order'] = (Service::max('sort_order') ?? 0) + 1;

        if (is_string($validated['technologies'] ?? null)) {
            $validated['technologies'] = array_values(array_filter(array_map('trim', explode(',', $validated['technologies']))));
        }

        if ($validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        $service = Service::create($validated);
        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => "Created CMS Service: {$service->title}",
        ]);

        return redirect()->route('admin.cms.services.index')->with('success', 'Service created successfully. It is now live on public /services page.');
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:services,slug,' . $service->id,
            'category_id' => 'nullable|exists:service_categories,id',
            'image_media_id' => 'nullable|exists:media,id',
            'eyebrow' => 'nullable|string|max:255',
            'heading_highlight' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'business_value' => 'nullable|string',
            'technical_approach' => 'nullable|string',
            'icon' => 'nullable|string',
            'featured_image' => 'nullable|string',
            'card_image' => 'nullable|string',
            'intro_image' => 'nullable|string',
            'image_alt' => 'nullable|string|max:255',
            'banner_image' => 'nullable|string',
            'service_type' => 'nullable|string',
            'features' => 'nullable',
            'capabilities' => 'nullable',
            'technologies' => 'nullable',
            'benefits' => 'nullable',
            'process' => 'nullable',
            'use_cases' => 'nullable',
            'deliverables' => 'nullable',
            'related_portfolio_ids' => 'nullable',
            'related_service_ids' => 'nullable',
            'cta_title' => 'nullable|string',
            'cta_text' => 'nullable|string',
            'cta_url' => 'nullable|string',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'nullable',
            'sort_order' => 'nullable|integer',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'focus_keyword' => 'nullable|string|max:255',
            'canonical_url' => 'nullable|string|max:255',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string',
            'og_image' => 'nullable|string|max:255',
            'twitter_title' => 'nullable|string|max:255',
            'twitter_description' => 'nullable|string',
            'twitter_image' => 'nullable|string|max:255',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');

        if (is_string($validated['technologies'] ?? null)) {
            $validated['technologies'] = array_values(array_filter(array_map('trim', explode(',', $validated['technologies']))));
        }

        if ($validated['status'] === 'published' && !$service->published_at) {
            $validated['published_at'] = now();
        }

        $service->update($validated);
        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Updated CMS Service: {$service->title}",
        ]);

        return redirect()->route('admin.cms.services.index')->with('success', 'Service updated successfully.');
    }

    public function duplicate(Service $service)
    {
        $newService = $service->replicate();
        $newService->title = $service->title . ' (Copy)';
        $newService->slug = Str::slug($newService->title) . '-' . time();
        $newService->status = 'draft';
        $newService->sort_order = (Service::max('sort_order') ?? 0) + 1;
        $newService->save();

        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => "Duplicated CMS Service: {$service->title}",
        ]);

        return redirect()->route('admin.cms.services.index')->with('success', "Duplicated service as '{$newService->title}'.");
    }

    public function toggleFeatured(Service $service)
    {
        $service->is_featured = !$service->is_featured;
        $service->save();
        Cache::flush();

        return redirect()->back()->with('success', "Toggled featured status for '{$service->title}'.");
    }

    public function toggleStatus(Service $service)
    {
        $service->status = ($service->status === 'published') ? 'draft' : 'published';
        if ($service->status === 'published' && !$service->published_at) {
            $service->published_at = now();
        }
        $service->save();
        Cache::flush();

        return redirect()->back()->with('success', "Updated status to {$service->status} for '{$service->title}'.");
    }

    public function reorder(Request $request)
    {
        $order = $request->input('order', []);
        foreach ($order as $index => $id) {
            Service::where('id', $id)->update(['sort_order' => $index + 1]);
        }
        Cache::flush();

        return response()->json(['success' => true]);
    }

    public function destroy(Service $service)
    {
        $title = $service->title;
        $service->delete();
        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => "Deleted CMS Service: {$title}",
        ]);

        return redirect()->route('admin.cms.services.index')->with('success', "Service '{$title}' deleted successfully.");
    }
}
