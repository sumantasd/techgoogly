<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Models\ActivityLog;
use Illuminate\Support\Str;

class CmsBlogPostController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::with('category');
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        $posts = $query->orderBy('published_at', 'desc')->paginate(15);
        return view('admin.cms.blog.posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = BlogCategory::all();
        return view('admin.cms.blog.posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $this->validatePost($request);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }
        if (empty($validated['published_at']) && $validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        $post = BlogPost::create($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => "Created Blog Post: {$post->title}",
        ]);

        return redirect()->route('admin.cms.blog-posts.index')->with('success', 'Blog post created successfully.');
    }

    public function edit(BlogPost $blogPost)
    {
        $categories = BlogCategory::orderBy('sort_order')->get();
        return view('admin.cms.blog.posts.edit', compact('blogPost', 'categories'));
    }

    public function update(Request $request, BlogPost $blogPost)
    {
        $validated = $this->validatePost($request, $blogPost->id);

        if (empty($validated['published_at']) && $validated['status'] === 'published' && empty($blogPost->published_at)) {
            $validated['published_at'] = now();
        }

        $blogPost->update($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Updated Blog Post: {$blogPost->title}",
        ]);

        return redirect()->route('admin.cms.blog-posts.index')->with('success', 'Blog post updated successfully.');
    }

    private function validatePost(Request $request, ?int $ignoreId = null): array
    {
        $slugRule = $ignoreId
            ? 'required|string|max:255|unique:blog_posts,slug,' . $ignoreId
            : 'nullable|string|max:255|unique:blog_posts,slug';

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => $slugRule,
            'category_id' => 'nullable|exists:blog_categories,id',
            'excerpt' => 'nullable|string',
            'content' => 'nullable|string',
            'featured_image' => 'nullable|string|max:500',
            'featured_image_file' => 'nullable|image|max:4096',
            'author' => 'nullable|string|max:255',
            'tags_input' => 'nullable|string|max:500',
            'reading_time' => 'nullable|string|max:50',
            'status' => 'required|in:draft,published,scheduled,archived',
            'published_at' => 'nullable|date',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'seo_keywords' => 'nullable|string|max:255',
            'canonical_url' => 'nullable|url|max:500',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:500',
            'og_image' => 'nullable|string|max:500',
        ]);

        if ($request->hasFile('featured_image_file')) {
            $path = $request->file('featured_image_file')->store('uploads/cms/insights', 'public');
            $validated['featured_image'] = $path;
            \App\Models\Media::updateOrCreate(
                ['path' => $path],
                [
                    'name' => $validated['title'],
                    'file_name' => basename($path),
                    'mime_type' => $request->file('featured_image_file')->getMimeType(),
                    'disk' => 'public',
                    'size' => $request->file('featured_image_file')->getSize(),
                    'alt_text' => $validated['title'],
                    'user_id' => auth()->id() ?? 1,
                ]
            );
        }

        $tagsRaw = $validated['tags_input'] ?? '';
        unset($validated['tags_input'], $validated['featured_image_file']);
        $validated['tags'] = collect(explode(',', $tagsRaw))
            ->map(fn ($t) => trim($t))
            ->filter()
            ->values()
            ->all();
        $validated['is_featured'] = $request->boolean('is_featured');

        return $validated;
    }

    public function destroy(BlogPost $blogPost)
    {
        $title = $blogPost->title;
        $blogPost->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => "Deleted Blog Post: {$title}",
        ]);

        return redirect()->route('admin.cms.blog-posts.index')->with('success', 'Blog post deleted successfully.');
    }
}
