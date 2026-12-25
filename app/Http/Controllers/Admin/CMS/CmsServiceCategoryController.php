<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ServiceCategory;
use App\Models\ActivityLog;
use Illuminate\Support\Str;

class CmsServiceCategoryController extends Controller
{
    public function index()
    {
        $categories = ServiceCategory::withCount('services')->orderBy('sort_order', 'asc')->paginate(15);
        return view('admin.cms.service-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.cms.service-categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:service_categories,slug',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'sort_order' => 'integer',
            'status' => 'required|in:published,draft',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $cat = ServiceCategory::create($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => "Created Service Category: {$cat->name}",
        ]);

        return redirect()->route('admin.cms.service-categories.index')->with('success', 'Service Category created successfully.');
    }

    public function edit(ServiceCategory $serviceCategory)
    {
        return view('admin.cms.service-categories.edit', compact('serviceCategory'));
    }

    public function update(Request $request, ServiceCategory $serviceCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:service_categories,slug,' . $serviceCategory->id,
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'sort_order' => 'integer',
            'status' => 'required|in:published,draft',
        ]);

        $serviceCategory->update($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Updated Service Category: {$serviceCategory->name}",
        ]);

        return redirect()->route('admin.cms.service-categories.index')->with('success', 'Service Category updated successfully.');
    }

    public function destroy(ServiceCategory $serviceCategory)
    {
        if ($serviceCategory->services()->count() > 0) {
            return redirect()->back()->with('error', "Cannot delete category '{$serviceCategory->name}' because it contains active services. Reassign services first.");
        }

        $name = $serviceCategory->name;
        $serviceCategory->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => "Deleted Service Category: {$name}",
        ]);

        return redirect()->route('admin.cms.service-categories.index')->with('success', 'Service Category deleted successfully.');
    }
}
