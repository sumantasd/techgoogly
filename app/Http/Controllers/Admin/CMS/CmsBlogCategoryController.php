<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BlogCategory;
use App\Models\ActivityLog;
use Illuminate\Support\Str;

class CmsBlogCategoryController extends Controller
{
    public function index()
    {
        $categories = BlogCategory::withCount('posts')->orderBy('sort_order', 'asc')->paginate(15);
        return view('admin.cms.blog.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.cms.blog.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blog_categories,slug',
            'description' => 'nullable|string',
            'status' => 'required|in:published,draft',
            'sort_order' => 'integer',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $cat = BlogCategory::create($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => "Created Blog Category: {$cat->name}",
        ]);

        return redirect()->route('admin.cms.blog-categories.index')->with('success', 'Blog Category created successfully.');
    }

    public function edit(BlogCategory $blogCategory)
    {
        return view('admin.cms.blog.categories.edit', compact('blogCategory'));
    }

    public function update(Request $request, BlogCategory $blogCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:blog_categories,slug,' . $blogCategory->id,
            'description' => 'nullable|string',
            'status' => 'required|in:published,draft',
            'sort_order' => 'integer',
        ]);

        $blogCategory->update($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Updated Blog Category: {$blogCategory->name}",
        ]);

        return redirect()->route('admin.cms.blog-categories.index')->with('success', 'Blog Category updated successfully.');
    }

    public function destroy(BlogCategory $blogCategory)
    {
        if ($blogCategory->posts()->count() > 0) {
            return redirect()->back()->with('error', "Cannot delete category '{$blogCategory->name}' because it contains published articles. Reassign posts first.");
        }

        $name = $blogCategory->name;
        $blogCategory->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => "Deleted Blog Category: {$name}",
        ]);

        return redirect()->route('admin.cms.blog-categories.index')->with('success', 'Blog Category deleted successfully.');
    }
}
