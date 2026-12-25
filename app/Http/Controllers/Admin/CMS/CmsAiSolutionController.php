<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AiSolution;
use App\Models\ActivityLog;
use Illuminate\Support\Str;

class CmsAiSolutionController extends Controller
{
    public function index(Request $request)
    {
        $query = AiSolution::query();
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        $aiSolutions = $query->orderBy('sort_order', 'asc')->paginate(15);
        return view('admin.cms.ai.index', compact('aiSolutions'));
    }

    public function create()
    {
        return view('admin.cms.ai.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:ai_solutions,slug',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'featured_image' => 'nullable|string',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }
        $validated['is_featured'] = $request->has('is_featured');

        $ai = AiSolution::create($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => "Created CMS AI Solution: {$ai->title}",
        ]);

        return redirect()->route('admin.cms.ai.index')->with('success', 'AI Solution created successfully.');
    }

    public function edit(AiSolution $ai)
    {
        return view('admin.cms.ai.edit', compact('ai'));
    }

    public function update(Request $request, AiSolution $ai)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:ai_solutions,slug,' . $ai->id,
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'featured_image' => 'nullable|string',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $validated['is_featured'] = $request->has('is_featured');
        $ai->update($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Updated CMS AI Solution: {$ai->title}",
        ]);

        return redirect()->route('admin.cms.ai.index')->with('success', 'AI Solution updated successfully.');
    }

    public function destroy(AiSolution $ai)
    {
        $title = $ai->title;
        $ai->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => "Deleted CMS AI Solution: {$title}",
        ]);

        return redirect()->route('admin.cms.ai.index')->with('success', 'AI Solution deleted successfully.');
    }
}
