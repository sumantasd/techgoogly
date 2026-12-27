<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\BlogTag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CmsBlogTagController extends Controller
{
    public function index()
    {
        $tags = BlogTag::withCount('posts')->orderBy('name')->paginate(25);
        return view('admin.cms.blog.tags.index', compact('tags'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()?->hasPermission('cms.manage') || auth()->user()?->isAdmin(), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'slug' => 'nullable|string|max:140|unique:blog_tags,slug',
            'description' => 'nullable|string|max:500',
            'status' => 'nullable|in:active,inactive',
        ]);

        $validated['slug'] = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['name']);
        $validated['status'] = $validated['status'] ?? 'active';

        $tag = BlogTag::create($validated);

        ActivityLog::record('created', 'cms', "Created Blog Tag: {$tag->name}", $tag, [], auth()->id());

        return redirect()->route('admin.cms.blog-tags.index')->with('success', "Tag '{$tag->name}' created.");
    }

    public function update(Request $request, BlogTag $blogTag)
    {
        abort_unless(auth()->user()?->hasPermission('cms.manage') || auth()->user()?->isAdmin(), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'slug' => 'required|string|max:140|unique:blog_tags,slug,' . $blogTag->id,
            'description' => 'nullable|string|max:500',
            'status' => 'required|in:active,inactive',
        ]);

        $validated['slug'] = Str::slug($validated['slug']);
        $blogTag->update($validated);

        ActivityLog::record('updated', 'cms', "Updated Blog Tag: {$blogTag->name}", $blogTag, [], auth()->id());

        return redirect()->route('admin.cms.blog-tags.index')->with('success', "Tag '{$blogTag->name}' updated.");
    }

    public function destroy(BlogTag $blogTag)
    {
        abort_unless(auth()->user()?->hasPermission('cms.manage') || auth()->user()?->isAdmin(), 403);

        $name = $blogTag->name;
        $blogTag->delete();

        ActivityLog::record('deleted', 'cms', "Deleted Blog Tag: {$name}", null, [], auth()->id());

        return redirect()->route('admin.cms.blog-tags.index')->with('success', "Tag '{$name}' deleted.");
    }
}
