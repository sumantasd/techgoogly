<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SiteSetting;
use App\Models\NavigationItem;
use App\Models\ActivityLog;
use App\Models\Service;
use App\Models\AiSolution;
use App\Models\Solution;
use App\Models\Industry;
use App\Models\Page;
use App\Models\BlogPost;
use App\Models\PortfolioProject;
use App\Models\PricingPlan;
use App\Models\Faq;
use Illuminate\Support\Facades\Cache;

class CmsHeaderFooterController extends Controller
{
    public function index()
    {
        $settings = [
            'header_logo' => SiteSetting::get('header_logo'),
            'header_logo_alt' => SiteSetting::get('header_logo_alt', 'Tech Googly'),
            'header_cta_text' => SiteSetting::get('header_cta_text', "Let's Talk"),
            'header_cta_url' => SiteSetting::get('header_cta_url', '/contact'),
            'header_cta_enabled' => SiteSetting::get('header_cta_enabled', true),

            'footer_logo' => SiteSetting::get('footer_logo'),
            'footer_tagline' => SiteSetting::get('footer_tagline', 'Digital Technology • AI • Business Solutions'),
            'footer_about' => SiteSetting::get('footer_about', 'Tech Googly designs, engineers and scales digital products...'),
            'footer_status_text' => SiteSetting::get('footer_status_text', 'AI Enterprise Systems Operational'),
            
            'footer_cta_title' => SiteSetting::get('footer_cta_title', 'Have a business problem worth solving?'),
            'footer_cta_desc' => SiteSetting::get('footer_cta_desc', 'Let’s build the custom digital product, AI system, or business software that solves it.'),
            'footer_cta_text' => SiteSetting::get('footer_cta_text', 'Start a Project →'),
            'footer_cta_url' => SiteSetting::get('footer_cta_url', '/contact'),
            'footer_cta_enabled' => SiteSetting::get('footer_cta_enabled', true),

            'contact_email' => SiteSetting::get('contact_email', config('brand.contact.email')),
            'contact_phone' => SiteSetting::get('contact_phone', config('brand.contact.phone')),

            'social_linkedin' => SiteSetting::get('social_linkedin', config('brand.socials.linkedin.url')),
            'social_twitter' => SiteSetting::get('social_twitter', config('brand.socials.twitter.url')),
            'social_facebook' => SiteSetting::get('social_facebook', config('brand.socials.facebook.url')),
            'social_youtube' => SiteSetting::get('social_youtube', config('brand.socials.youtube.url')),
            'social_instagram' => SiteSetting::get('social_instagram', config('brand.socials.instagram.url')),
            'google_play_url' => SiteSetting::get('google_play_url', config('brand.google_play_url')),

            'footer_copyright' => SiteSetting::get('footer_copyright', '© {year} Tech Googly. All Rights Reserved.'),
        ];

        $headerNav = NavigationItem::where('menu_location', 'header')->orderBy('sort_order', 'asc')->get();
        
        // Fetch Footer Columns and items
        $footerColumns = NavigationItem::with(['children' => function($q) {
                $q->orderBy('sort_order', 'asc');
            }, 'children.linkable'])
            ->where('menu_location', 'footer')
            ->whereNull('parent_id')
            ->orderBy('sort_order', 'asc')
            ->get();

        // Fetch CMS Entity options for menu item linking
        $cmsEntities = [
            'services' => Service::orderBy('title')->get(['id', 'title', 'slug', 'status']),
            'aiSolutions' => AiSolution::orderBy('title')->get(['id', 'title', 'slug', 'status']),
            'solutions' => Solution::orderBy('title')->get(['id', 'title', 'slug', 'status']),
            'industries' => Industry::orderBy('title')->get(['id', 'title', 'slug', 'status']),
            'pages' => Page::orderBy('title')->get(['id', 'title', 'slug', 'status']),
            'blogPosts' => BlogPost::orderBy('title')->get(['id', 'title', 'slug', 'status']),
            'portfolioProjects' => PortfolioProject::orderBy('title')->get(['id', 'title', 'slug', 'status']),
            'pricingPlans' => PricingPlan::orderBy('name')->get(['id', 'name as title', 'status']),
            'faqs' => Faq::orderBy('question')->get(['id', 'question as title', 'status']),
        ];

        return view('admin.cms.header-footer.index', compact('settings', 'headerNav', 'footerColumns', 'cmsEntities'));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'header_logo' => 'nullable|string',
            'header_logo_alt' => 'nullable|string',
            'header_cta_text' => 'nullable|string',
            'header_cta_url' => 'nullable|string',
            'header_cta_enabled' => 'nullable|boolean',

            'footer_logo' => 'nullable|string',
            'footer_tagline' => 'nullable|string',
            'footer_about' => 'nullable|string',
            'footer_status_text' => 'nullable|string',

            'footer_cta_title' => 'nullable|string',
            'footer_cta_desc' => 'nullable|string',
            'footer_cta_text' => 'nullable|string',
            'footer_cta_url' => 'nullable|string',
            'footer_cta_enabled' => 'nullable|boolean',

            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string',

            'social_linkedin' => 'nullable|url',
            'social_twitter' => 'nullable|url',
            'social_facebook' => 'nullable|url',
            'social_youtube' => 'nullable|url',
            'social_instagram' => 'nullable|url',
            'google_play_url' => 'nullable|url',

            'footer_copyright' => 'nullable|string',
        ]);

        foreach ($validated as $key => $val) {
            if (in_array($key, ['header_cta_enabled', 'footer_cta_enabled'])) {
                $val = $request->has($key);
            }
            SiteSetting::set($key, $val);
        }

        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => 'Updated Header & Footer CMS Configuration & Settings',
        ]);

        return redirect()->back()->with('success', 'Header & Footer settings updated successfully.');
    }

    public function storeNavItem(Request $request)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'url' => 'nullable|string',
            'route_name' => 'nullable|string',
            'menu_location' => 'required|string',
            'sort_order' => 'integer',
            'status' => 'required|in:published,draft',
        ]);

        NavigationItem::create($validated);
        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => "Created Navigation Item: {$validated['label']}",
        ]);

        return redirect()->back()->with('success', 'Navigation item added successfully.');
    }

    public function updateNavItem(Request $request, NavigationItem $item)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'url' => 'nullable|string',
            'route_name' => 'nullable|string',
            'menu_location' => 'required|string',
            'sort_order' => 'integer',
            'status' => 'required|in:published,draft',
        ]);

        $item->update($validated);
        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Updated Navigation Item: {$item->label}",
        ]);

        return redirect()->back()->with('success', 'Navigation item updated successfully.');
    }

    public function destroyNavItem(NavigationItem $item)
    {
        $label = $item->label;
        $item->delete();
        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => "Deleted Navigation Item: {$label}",
        ]);

        return redirect()->back()->with('success', 'Navigation item deleted successfully.');
    }

    // --- FOOTER COLUMN MANAGEMENT ---

    public function storeFooterColumn(Request $request)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'sort_order' => 'required|integer',
            'status' => 'required|in:published,draft',
        ]);

        $validated['menu_location'] = 'footer';
        $validated['parent_id'] = null;

        $column = NavigationItem::create($validated);
        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => "Created Footer Column: {$column->label}",
        ]);

        return redirect()->back()->with('success', "Footer Column '{$column->label}' created successfully.");
    }

    public function updateFooterColumn(Request $request, NavigationItem $column)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'sort_order' => 'required|integer',
            'status' => 'required|in:published,draft',
        ]);

        $column->update($validated);
        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Updated Footer Column: {$column->label}",
        ]);

        return redirect()->back()->with('success', "Footer Column '{$column->label}' updated successfully.");
    }

    public function destroyFooterColumn(NavigationItem $column)
    {
        $label = $column->label;
        $column->delete(); // Cascades children in DB
        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => "Deleted Footer Column: {$label}",
        ]);

        return redirect()->back()->with('success', "Footer Column '{$label}' deleted successfully.");
    }

    // --- FOOTER MENU ITEM MANAGEMENT ---

    public function storeFooterItem(Request $request)
    {
        $validated = $request->validate([
            'parent_id' => 'required|exists:navigation_items,id',
            'label' => 'required|string|max:255',
            'link_type' => 'required|string',
            'linkable_type' => 'nullable|string',
            'linkable_id' => 'nullable|integer',
            'url' => 'nullable|string',
            'route_name' => 'nullable|string',
            'target' => 'required|in:_self,_blank',
            'sort_order' => 'required|integer',
            'status' => 'required|in:published,draft',
        ]);

        $validated['menu_location'] = 'footer';

        $item = NavigationItem::create($validated);
        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => "Created Footer Menu Item: {$item->label}",
        ]);

        return redirect()->back()->with('success', "Footer Menu Item '{$item->label}' created successfully.");
    }

    public function updateFooterItem(Request $request, NavigationItem $item)
    {
        $validated = $request->validate([
            'parent_id' => 'required|exists:navigation_items,id',
            'label' => 'required|string|max:255',
            'link_type' => 'required|string',
            'linkable_type' => 'nullable|string',
            'linkable_id' => 'nullable|integer',
            'url' => 'nullable|string',
            'route_name' => 'nullable|string',
            'target' => 'required|in:_self,_blank',
            'sort_order' => 'required|integer',
            'status' => 'required|in:published,draft',
        ]);

        if (in_array($validated['link_type'], ['internal_route', 'external_url'])) {
            $validated['linkable_type'] = null;
            $validated['linkable_id'] = null;
        }

        $item->update($validated);
        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Updated Footer Menu Item: {$item->label}",
        ]);

        return redirect()->back()->with('success', "Footer Menu Item '{$item->label}' updated successfully.");
    }

    public function destroyFooterItem(NavigationItem $item)
    {
        $label = $item->label;
        $item->delete();
        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => "Deleted Footer Menu Item: {$label}",
        ]);

        return redirect()->back()->with('success', "Footer Menu Item '{$label}' deleted successfully.");
    }

    public function reorderFooter(Request $request)
    {
        $orders = $request->input('orders', []);
        foreach ($orders as $id => $order) {
            NavigationItem::where('id', $id)->update(['sort_order' => (int)$order]);
        }
        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Reordered Footer Navigation Items",
        ]);

        return redirect()->back()->with('success', 'Footer items reordered successfully.');
    }
}
