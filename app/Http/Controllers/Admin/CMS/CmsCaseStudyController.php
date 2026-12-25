<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CaseStudy;
use App\Models\PortfolioProject;
use App\Models\ActivityLog;
use Illuminate\Support\Str;

class CmsCaseStudyController extends Controller
{
    public function index(Request $request)
    {
        $query = CaseStudy::with('portfolioProject');
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        $caseStudies = $query->orderBy('sort_order', 'asc')->paginate(15);
        return view('admin.cms.case-studies.index', compact('caseStudies'));
    }

    public function create()
    {
        $portfolioProjects = PortfolioProject::all();
        return view('admin.cms.case-studies.create', compact('portfolioProjects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:case_studies,slug',
            'portfolio_project_id' => 'nullable|exists:portfolio_projects,id',
            'client' => 'nullable|string',
            'industry' => 'nullable|string',
            'service' => 'nullable|string',
            'challenge' => 'nullable|string',
            'approach' => 'nullable|string',
            'solution' => 'nullable|string',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }
        $validated['is_featured'] = $request->has('is_featured');

        $cs = CaseStudy::create($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => "Created Case Study: {$cs->title}",
        ]);

        return redirect()->route('admin.cms.case-studies.index')->with('success', 'Case Study created successfully.');
    }

    public function edit(CaseStudy $caseStudy)
    {
        $portfolioProjects = PortfolioProject::all();
        return view('admin.cms.case-studies.edit', compact('caseStudy', 'portfolioProjects'));
    }

    public function update(Request $request, CaseStudy $caseStudy)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:case_studies,slug,' . $caseStudy->id,
            'portfolio_project_id' => 'nullable|exists:portfolio_projects,id',
            'client' => 'nullable|string',
            'industry' => 'nullable|string',
            'service' => 'nullable|string',
            'challenge' => 'nullable|string',
            'approach' => 'nullable|string',
            'solution' => 'nullable|string',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $validated['is_featured'] = $request->has('is_featured');
        $caseStudy->update($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Updated Case Study: {$caseStudy->title}",
        ]);

        return redirect()->route('admin.cms.case-studies.index')->with('success', 'Case Study updated successfully.');
    }

    public function destroy(CaseStudy $caseStudy)
    {
        $title = $caseStudy->title;
        $caseStudy->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => "Deleted Case Study: {$title}",
        ]);

        return redirect()->route('admin.cms.case-studies.index')->with('success', 'Case Study deleted successfully.');
    }
}
