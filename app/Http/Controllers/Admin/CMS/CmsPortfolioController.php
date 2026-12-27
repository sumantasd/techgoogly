<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PortfolioProject;
use App\Models\CaseStudy;
use App\Models\HomepageSection;
use App\Models\Industry;
use App\Models\Media;
use App\Models\ActivityLog;
use App\Services\SeoService;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class CmsPortfolioController extends Controller
{
    public function index(Request $request)
    {
        $workPageSection = HomepageSection::firstOrCreate(
            ['section_key' => 'work_page'],
            [
                'title' => 'Work / Portfolio Page Settings',
                'sort_order' => 1,
                'is_active' => true,
                'content' => [
                    'eyebrow' => 'PORTFOLIO / OUR WORK',
                    'heading' => 'Selected Engineering Case Studies.',
                    'heading_highlight' => 'Case Studies.',
                    'description' => 'Explore custom digital products, intelligent AI systems, enterprise software, and scalable platforms engineered by Tech Googly.',
                    'primary_cta_text' => 'Start Your Project',
                    'primary_cta_url' => '/contact',
                    'secondary_cta_text' => 'Explore Services',
                    'secondary_cta_url' => '/services',
                    'positioning_pills' => [
                        'WEB PLATFORMS',
                        'MOBILE APPS',
                        'AI AGENTS',
                        'ENTERPRISE CRM / ERP',
                        'CLOUD INFRASTRUCTURE'
                    ],
                    'cards' => [
                        ['title' => 'Custom Digital Products', 'subtitle' => 'Laravel & React'],
                        ['title' => 'AI & Intelligent Systems', 'subtitle' => 'Autonomous Task Agents'],
                        ['title' => 'Business Software', 'subtitle' => 'Custom CRM & ERP'],
                        ['title' => 'Cloud Infrastructure', 'subtitle' => 'Scalable DevOps'],
                    ],
                    'categories' => ['All', 'Web & Platforms', 'Mobile Apps', 'AI & Automation', 'SaaS & Enterprise'],
                    'seo_title' => 'Selected Engineering Case Studies & Portfolio | Tech Googly',
                    'seo_description' => 'Explore enterprise software, AI systems, SaaS platforms, and custom digital products engineered by Tech Googly for global enterprise leaders.',
                    'canonical_url' => '',
                    'og_image' => '',
                ]
            ]
        );

        $query = PortfolioProject::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('client_name', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category') && $request->input('category') !== 'All') {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('classification')) {
            match ($request->input('classification')) {
                'portfolio' => $query->where('show_on_portfolio', true),
                'case_study' => $query->where('show_on_case_studies', true),
                'featured' => $query->where(fn ($q) => $q->where('show_on_featured', true)->orWhere('is_featured', true)),
                default => null,
            };
        }

        $projects = $query->orderBy('sort_order', 'asc')->orderBy('created_at', 'desc')->get();

        $allProjectsList = PortfolioProject::orderBy('title', 'asc')->get(['id', 'title', 'category', 'featured_image']);
        $categories = PortfolioProject::whereNotNull('category')->pluck('category')->unique()->merge(['All', 'Web & Platforms', 'Mobile Apps', 'AI & Automation', 'SaaS & Enterprise'])->unique()->values()->toArray();
        $industries = PortfolioProject::whereNotNull('industry')->pluck('industry')->unique()->merge(Industry::orderBy('title')->pluck('title'))->unique()->values()->toArray();

        return view('admin.cms.portfolio.index', compact('workPageSection', 'projects', 'allProjectsList', 'categories', 'industries'));
    }

    public function workDashboard()
    {
        $stats = [
            'total' => PortfolioProject::count(),
            'published' => PortfolioProject::where('status', 'published')->count(),
            'draft' => PortfolioProject::where('status', 'draft')->count(),
            'portfolio' => PortfolioProject::where('show_on_portfolio', true)->count(),
            'case_studies' => PortfolioProject::where('show_on_case_studies', true)->count(),
            'featured' => PortfolioProject::where(fn ($q) => $q->where('show_on_featured', true)->orWhere('is_featured', true))->count(),
            'legacy_case_studies' => CaseStudy::count(),
        ];

        $recentProjects = PortfolioProject::orderBy('updated_at', 'desc')->take(8)->get();

        return view('admin.cms.work.dashboard', compact('stats', 'recentProjects'));
    }

    public function featured()
    {
        $featuredProjects = PortfolioProject::where(function ($q) {
                $q->where('show_on_featured', true)->orWhere('is_featured', true);
            })
            ->orderByDesc('featured_priority')
            ->orderBy('sort_order', 'asc')
            ->get();

        $otherProjects = PortfolioProject::where('show_on_featured', false)
            ->where('is_featured', false)
            ->orderBy('sort_order', 'asc')
            ->get();

        return view('admin.cms.work.featured', compact('featuredProjects', 'otherProjects'));
    }

    public function taxonomy()
    {
        $industries = Industry::orderBy('sort_order')->get();
        $projectIndustryCounts = PortfolioProject::selectRaw('industry, COUNT(*) as total')
            ->whereNotNull('industry')
            ->groupBy('industry')
            ->pluck('total', 'industry');
        $projectCategoryCounts = PortfolioProject::selectRaw('category, COUNT(*) as total')
            ->whereNotNull('category')
            ->groupBy('category')
            ->pluck('total', 'category');

        return view('admin.cms.work.taxonomy', compact('industries', 'projectIndustryCounts', 'projectCategoryCounts'));
    }

    public function preview(PortfolioProject $portfolio)
    {
        $portfolioProject = $portfolio;
        $relatedProjects = PortfolioProject::where('status', 'published')
            ->where('id', '!=', $portfolioProject->id)
            ->orderBy('sort_order', 'asc')
            ->take(3)
            ->get();
        $seo = SeoService::generate($portfolioProject, [
            'title' => $portfolioProject->seo_title ?: ($portfolioProject->title . ' (Preview) — Tech Googly'),
            'description' => $portfolioProject->seo_description ?: $portfolioProject->short_description,
        ]);

        return view('pages.work.show', compact('portfolioProject', 'relatedProjects', 'seo'));
    }

    public function bulkStatus(Request $request)
    {
        abort_unless(auth()->user()?->hasPermission('cms.manage') || auth()->user()?->isAdmin(), 403);

        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:portfolio_projects,id',
            'status' => 'required|in:draft,published,archived',
        ]);

        $projects = PortfolioProject::whereIn('id', $validated['ids'])->get();
        foreach ($projects as $p) {
            $p->status = $validated['status'];
            if ($validated['status'] === 'published' && !$p->published_at) {
                $p->published_at = now();
            }
            $p->save();
        }
        Cache::flush();

        return redirect()->back()->with('success', 'Updated publication status for ' . $projects->count() . ' project(s).');
    }

    public function updateWorkPage(Request $request)
    {
        $section = HomepageSection::firstOrCreate(
            ['section_key' => 'work_page'],
            [
                'title' => 'Work / Portfolio Page Settings',
                'sort_order' => 17,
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
            'description' => "Updated Work Page CMS settings and hero content",
        ]);

        return redirect()->back()->with('success', 'Work Page CMS content and SEO settings updated successfully.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:portfolio_projects,slug',
            'client_name' => 'nullable|string|max:255',
            'category' => 'required|string|max:255',
            'industry' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'challenge' => 'nullable|string',
            'challenge_heading' => 'nullable|string|max:255',
            'challenge_cards' => 'nullable',
            'solution' => 'nullable|string',
            'solution_heading' => 'nullable|string|max:255',
            'technical_approach' => 'nullable|string',
            'results' => 'nullable|string',
            'business_value' => 'nullable|string',
            'technologies' => 'nullable',
            'services' => 'nullable',
            'related_project_ids' => 'nullable',
            'featured_image' => 'nullable|string',
            'thumbnail_image' => 'nullable|string',
            'banner_image' => 'nullable|string',
            'client_logo' => 'nullable|string',
            'image_alt' => 'nullable|string|max:255',
            'hero_focal_position' => 'nullable|string|max:40',
            'gallery' => 'nullable',
            'project_url' => 'nullable|string|max:255',
            'app_store_url' => 'nullable|string|max:255',
            'play_store_url' => 'nullable|string|max:255',
            'completion_date' => 'nullable|date',
            'cta_text' => 'nullable|string|max:255',
            'hero_cta_text' => 'nullable|string|max:255',
            'hero_cta_url' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'nullable',
            'show_on_case_studies' => 'nullable',
            'show_on_portfolio' => 'nullable',
            'show_on_featured' => 'nullable',
            'featured_priority' => 'nullable|integer',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'og_image' => 'nullable|string|max:255',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }
        $validated['is_featured'] = $request->boolean('is_featured') || $request->boolean('show_on_featured');
        $validated['show_on_case_studies'] = $request->boolean('show_on_case_studies');
        $validated['show_on_portfolio'] = $request->boolean('show_on_portfolio');
        $validated['show_on_featured'] = $request->boolean('show_on_featured') || $request->boolean('is_featured');
        $validated['sort_order'] = (PortfolioProject::max('sort_order') ?? 0) + 1;
        $validated['created_by'] = auth()->id();
        $validated = $this->normalizeProjectArraysAndMedia($validated);

        if ($request->has('published') || $validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        $project = PortfolioProject::create($validated);
        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => "Created CMS Portfolio project: {$project->title}",
        ]);

        return redirect()->route('admin.cms.portfolio.index')->with('success', 'Portfolio project created successfully. It is now automatically live on the public Work page.');
    }

    public function update(Request $request, PortfolioProject $portfolio)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:portfolio_projects,slug,' . $portfolio->id,
            'client_name' => 'nullable|string|max:255',
            'category' => 'required|string|max:255',
            'industry' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'challenge' => 'nullable|string',
            'challenge_heading' => 'nullable|string|max:255',
            'challenge_cards' => 'nullable',
            'solution' => 'nullable|string',
            'solution_heading' => 'nullable|string|max:255',
            'technical_approach' => 'nullable|string',
            'results' => 'nullable|string',
            'business_value' => 'nullable|string',
            'technologies' => 'nullable',
            'services' => 'nullable',
            'related_project_ids' => 'nullable',
            'featured_image' => 'nullable|string',
            'thumbnail_image' => 'nullable|string',
            'banner_image' => 'nullable|string',
            'client_logo' => 'nullable|string',
            'image_alt' => 'nullable|string|max:255',
            'hero_focal_position' => 'nullable|string|max:40',
            'gallery' => 'nullable',
            'project_url' => 'nullable|string|max:255',
            'app_store_url' => 'nullable|string|max:255',
            'play_store_url' => 'nullable|string|max:255',
            'completion_date' => 'nullable|date',
            'cta_text' => 'nullable|string|max:255',
            'hero_cta_text' => 'nullable|string|max:255',
            'hero_cta_url' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'nullable',
            'show_on_case_studies' => 'nullable',
            'show_on_portfolio' => 'nullable',
            'show_on_featured' => 'nullable',
            'featured_priority' => 'nullable|integer',
            'sort_order' => 'nullable|integer',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'og_image' => 'nullable|string|max:255',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured') || $request->boolean('show_on_featured');
        $validated['show_on_case_studies'] = $request->boolean('show_on_case_studies');
        $validated['show_on_portfolio'] = $request->boolean('show_on_portfolio');
        $validated['show_on_featured'] = $request->boolean('show_on_featured') || $request->boolean('is_featured');
        $validated = $this->normalizeProjectArraysAndMedia($validated);

        if ($validated['status'] === 'published' && !$portfolio->published_at) {
            $validated['published_at'] = now();
        }

        $portfolio->update($validated);
        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Updated CMS Portfolio project: {$portfolio->title}",
        ]);

        return redirect()->route('admin.cms.portfolio.index')->with('success', 'Portfolio project updated successfully. Public Work page and Case Study detail page updated immediately.');
    }

    public function duplicate(PortfolioProject $project)
    {
        $newProject = $project->replicate();
        $newProject->title = $project->title . ' (Copy)';
        $newProject->slug = Str::slug($newProject->title) . '-' . time();
        $newProject->status = 'draft';
        $newProject->sort_order = (PortfolioProject::max('sort_order') ?? 0) + 1;
        $newProject->save();

        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => "Duplicated CMS Portfolio project: {$project->title}",
        ]);

        return redirect()->route('admin.cms.portfolio.index')->with('success', "Duplicated project as '{$newProject->title}'.");
    }

    public function toggleFeatured(PortfolioProject $project)
    {
        $next = !($project->is_featured || $project->show_on_featured);
        $project->is_featured = $next;
        $project->show_on_featured = $next;
        $project->save();
        Cache::flush();

        return redirect()->back()->with('success', "Updated featured status for '{$project->title}'.");
    }

    private function normalizeProjectArraysAndMedia(array $validated): array
    {
        foreach (['technologies', 'services'] as $listField) {
            if (is_string($validated[$listField] ?? null)) {
                $validated[$listField] = array_values(array_filter(array_map('trim', explode(',', $validated[$listField]))));
            }
        }
        if (is_string($validated['gallery'] ?? null)) {
            $lines = preg_split('/[\r\n,]+/', $validated['gallery']);
            $validated['gallery'] = array_values(array_filter(array_map('trim', $lines ?: [])));
        }

        $mediaMap = [
            'featured_image' => 'image_media_id',
            'thumbnail_image' => 'thumbnail_media_id',
            'banner_image' => 'banner_media_id',
        ];
        foreach ($mediaMap as $pathKey => $idKey) {
            if (!empty($validated[$pathKey])) {
                $validated[$idKey] = Media::where('path', ltrim($validated[$pathKey], '/'))->value('id');
            }
        }

        return $validated;
    }

    public function toggleStatus(PortfolioProject $project)
    {
        $project->status = ($project->status === 'published') ? 'draft' : 'published';
        if ($project->status === 'published' && !$project->published_at) {
            $project->published_at = now();
        }
        $project->save();
        Cache::flush();

        return redirect()->back()->with('success', "Updated status to {$project->status} for '{$project->title}'.");
    }

    public function reorder(Request $request)
    {
        $order = $request->input('order', []);
        foreach ($order as $index => $id) {
            PortfolioProject::where('id', $id)->update(['sort_order' => $index + 1]);
        }
        Cache::flush();

        return response()->json(['success' => true]);
    }

    public function destroy(PortfolioProject $portfolio)
    {
        $title = $portfolio->title;
        $portfolio->delete();
        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => "Deleted CMS Portfolio project: {$title}",
        ]);

        return redirect()->route('admin.cms.portfolio.index')->with('success', "Portfolio project '{$title}' deleted successfully.");
    }
}
