<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HomepageSection;
use App\Models\Service;
use App\Models\AiSolution;
use App\Models\Solution;
use App\Models\Industry;
use App\Models\PortfolioProject;
use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Cache;

class CmsHomepageController extends Controller
{
    public function index()
    {
        $sections = HomepageSection::orderBy('sort_order', 'asc')->get();

        $entities = [
            'services' => Service::orderBy('title')->get(['id', 'title', 'slug', 'status']),
            'aiSolutions' => AiSolution::orderBy('title')->get(['id', 'title', 'slug', 'status']),
            'solutions' => Solution::orderBy('title')->get(['id', 'title', 'slug', 'status']),
            'industries' => Industry::orderBy('title')->get(['id', 'title', 'slug', 'status']),
            'portfolioProjects' => PortfolioProject::orderBy('title')->get(['id', 'title', 'slug', 'status']),
            'blogPosts' => BlogPost::orderBy('title')->get(['id', 'title', 'slug', 'status']),
            'faqs' => Faq::orderBy('question')->get(['id', 'question as title', 'status']),
        ];

        return view('admin.cms.homepage.index', compact('sections', 'entities'));
    }

    public function updateSection(Request $request, HomepageSection $section)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'is_active' => 'nullable',
            'content' => 'nullable|array',
            'entity_ids' => 'nullable|array',
            'entity_ids.*' => 'nullable',
        ]);

        $section->title = $validated['title'];
        $section->is_active = $request->boolean('is_active');

        if ($request->has('content')) {
            $existingContent = $section->content ?? [];
            $newContent = $request->input('content', []);
            $section->content = array_merge($existingContent, $newContent);
        }

        if ($request->has('entity_ids_submitted')) {
            $rawIds = (array)$request->input('entity_ids', []);
            $section->entity_ids = array_values(array_filter(array_map('intval', $rawIds)));
        }

        $section->save();

        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Updated Homepage Section: {$section->title} [{$section->section_key}]",
        ]);

        return redirect()->route('admin.cms.homepage.index')->with('success', "Homepage Section '{$section->title}' updated successfully.");
    }

    public function toggleSection(Request $request, HomepageSection $section)
    {
        $section->is_active = !$section->is_active;
        $section->save();

        Cache::flush();

        $statusText = $section->is_active ? 'enabled (visible)' : 'disabled (hidden)';
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Toggled Homepage Section '{$section->title}' to {$statusText}",
        ]);

        return redirect()->route('admin.cms.homepage.index')->with('success', "Homepage Section '{$section->title}' is now {$statusText}.");
    }

    public function reorderSections(Request $request)
    {
        $orders = $request->input('orders', []);
        foreach ($orders as $id => $order) {
            HomepageSection::where('id', $id)->update(['sort_order' => (int)$order]);
        }

        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'reordered',
            'description' => "Reordered Homepage Sections",
        ]);

        return redirect()->route('admin.cms.homepage.index')->with('success', 'Homepage section ordering updated successfully.');
    }
}
