<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Models\Media;
use App\Models\User;
use App\Services\SeoService;
use App\Support\HtmlSanitizer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CmsBlogPostController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total' => BlogPost::count(),
            'published' => BlogPost::where('status', 'published')->count(),
            'draft' => BlogPost::where('status', 'draft')->count(),
            'scheduled' => BlogPost::where('status', 'scheduled')->count(),
            'archived' => BlogPost::where('status', 'archived')->count(),
            'categories' => BlogCategory::count(),
            'tags' => BlogTag::count(),
        ];

        $recentPosts = BlogPost::with('category')->orderByDesc('updated_at')->take(8)->get();

        return view('admin.cms.blog.dashboard', compact('stats', 'recentPosts'));
    }

    public function index(Request $request)
    {
        $query = BlogPost::with(['category', 'blogTags', 'authorUser']);

        if ($request->filled('search')) {
            $s = trim((string) $request->search);
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('excerpt', 'like', "%{$s}%")
                  ->orWhere('author', 'like', "%{$s}%");
            });
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('tag')) {
            $tagSlug = $request->tag;
            $query->whereHas('blogTags', fn ($q) => $q->where('slug', $tagSlug));
        }

        $posts = $query->orderByDesc('published_at')->orderByDesc('created_at')->paginate(15)->withQueryString();
        $categories = BlogCategory::orderBy('sort_order')->get();
        $tags = BlogTag::orderBy('name')->get();

        return view('admin.cms.blog.posts.index', compact('posts', 'categories', 'tags'));
    }

    public function scheduled()
    {
        $posts = BlogPost::with('category')
            ->where('status', 'scheduled')
            ->orderBy('scheduled_at')
            ->orderBy('published_at')
            ->paginate(15);

        return view('admin.cms.blog.scheduled', compact('posts'));
    }

    public function authors()
    {
        $authors = User::whereHas('roles', fn ($q) => $q->whereNotIn('slug', ['partner', 'customer']))
            ->orderBy('name')
            ->get()
            ->map(function (User $u) {
                $u->posts_count = BlogPost::where('author_id', $u->id)
                    ->orWhere('author', $u->name)
                    ->count();
                return $u;
            });

        return view('admin.cms.blog.authors', compact('authors'));
    }

    public function create()
    {
        $categories = BlogCategory::orderBy('sort_order')->get();
        $tags = BlogTag::orderBy('name')->get();
        $authors = User::whereHas('roles', fn ($q) => $q->whereNotIn('slug', ['partner', 'customer']))
            ->orderBy('name')->get(['id', 'name', 'email']);

        return view('admin.cms.blog.posts.create', compact('categories', 'tags', 'authors'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()?->hasPermission('cms.manage') || auth()->user()?->isAdmin(), 403);

        $validated = $this->validatePost($request);
        $tagIds = $validated['_tag_ids'] ?? [];
        $tagNames = $validated['_tag_names'] ?? [];
        unset($validated['_tag_ids'], $validated['_tag_names']);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }
        if (empty($validated['published_at']) && $validated['status'] === 'published') {
            $validated['published_at'] = now();
        }
        if ($validated['status'] === 'scheduled' && !empty($validated['scheduled_at']) && empty($validated['published_at'])) {
            $validated['published_at'] = $validated['scheduled_at'];
        }

        $post = BlogPost::create($validated);
        $this->syncTags($post, $tagIds, $tagNames);

        ActivityLog::record('created', 'cms', "Created Blog Post: {$post->title}", $post, [], auth()->id());

        return redirect()->route('admin.cms.blog-posts.index')->with('success', 'Blog post created successfully.');
    }

    public function edit(BlogPost $blogPost)
    {
        $blogPost->load('blogTags');
        $categories = BlogCategory::orderBy('sort_order')->get();
        $tags = BlogTag::orderBy('name')->get();
        $authors = User::whereHas('roles', fn ($q) => $q->whereNotIn('slug', ['partner', 'customer']))
            ->orderBy('name')->get(['id', 'name', 'email']);

        return view('admin.cms.blog.posts.edit', compact('blogPost', 'categories', 'tags', 'authors'));
    }

    public function update(Request $request, BlogPost $blogPost)
    {
        abort_unless(auth()->user()?->hasPermission('cms.manage') || auth()->user()?->isAdmin(), 403);

        $validated = $this->validatePost($request, $blogPost->id);
        $tagIds = $validated['_tag_ids'] ?? [];
        $tagNames = $validated['_tag_names'] ?? [];
        unset($validated['_tag_ids'], $validated['_tag_names']);

        if (empty($validated['published_at']) && $validated['status'] === 'published' && empty($blogPost->published_at)) {
            $validated['published_at'] = now();
        }
        if ($validated['status'] === 'scheduled' && !empty($validated['scheduled_at']) && empty($validated['published_at'])) {
            $validated['published_at'] = $validated['scheduled_at'];
        }

        $blogPost->update($validated);
        $this->syncTags($blogPost, $tagIds, $tagNames);

        ActivityLog::record('updated', 'cms', "Updated Blog Post: {$blogPost->title}", $blogPost, [], auth()->id());

        return redirect()->route('admin.cms.blog-posts.index')->with('success', 'Blog post updated successfully.');
    }

    public function preview(BlogPost $blogPost)
    {
        $post = $blogPost->load(['category', 'blogTags', 'authorUser']);
        $relatedPosts = BlogPost::published()
            ->where('id', '!=', $post->id)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();
        $seo = SeoService::generate($post, [
            'title' => ($post->seo_title ?: $post->title) . ' (Preview)',
            'description' => $post->seo_description ?: $post->excerpt,
        ]);

        return view('pages.insights.show', compact('post', 'relatedPosts', 'seo'));
    }

    public function bulkStatus(Request $request)
    {
        abort_unless(auth()->user()?->hasPermission('cms.manage') || auth()->user()?->isAdmin(), 403);

        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:blog_posts,id',
            'status' => 'required|in:draft,published,scheduled,archived',
        ]);

        $posts = BlogPost::whereIn('id', $validated['ids'])->get();
        foreach ($posts as $post) {
            $post->status = $validated['status'];
            if ($validated['status'] === 'published' && !$post->published_at) {
                $post->published_at = now();
            }
            $post->save();
        }

        return redirect()->back()->with('success', 'Updated status for ' . $posts->count() . ' article(s).');
    }

    public function destroy(BlogPost $blogPost)
    {
        abort_unless(auth()->user()?->hasPermission('cms.manage') || auth()->user()?->isAdmin(), 403);

        $title = $blogPost->title;
        $blogPost->delete();

        ActivityLog::record('deleted', 'cms', "Deleted Blog Post: {$title}", null, [], auth()->id());

        return redirect()->route('admin.cms.blog-posts.index')->with('success', 'Blog post deleted successfully.');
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
            'author_id' => 'nullable|exists:users,id',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'integer|exists:blog_tags,id',
            'tags_input' => 'nullable|string|max:500',
            'reading_time' => 'nullable|string|max:50',
            'status' => 'required|in:draft,published,scheduled,archived',
            'published_at' => 'nullable|date',
            'scheduled_at' => 'nullable|date',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'seo_keywords' => 'nullable|string|max:255',
            'canonical_url' => 'nullable|url|max:500',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:500',
            'og_image' => 'nullable|string|max:500',
        ]);

        $validated['content'] = HtmlSanitizer::clean($validated['content'] ?? '');

        if (!empty($validated['author_id']) && empty($validated['author'])) {
            $validated['author'] = User::where('id', $validated['author_id'])->value('name');
        }

        if ($request->hasFile('featured_image_file')) {
            $path = $request->file('featured_image_file')->store('uploads/cms/insights', 'public');
            $validated['featured_image'] = $path;
            $media = Media::updateOrCreate(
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
            $validated['featured_media_id'] = $media->id;
        } elseif (!empty($validated['featured_image'])) {
            $validated['featured_media_id'] = Media::where('path', ltrim($validated['featured_image'], '/'))->value('id');
        }

        $tagNames = collect(explode(',', (string) ($validated['tags_input'] ?? '')))
            ->map(fn ($t) => trim($t))
            ->filter()
            ->values()
            ->all();

        $validated['_tag_ids'] = $validated['tag_ids'] ?? [];
        $validated['_tag_names'] = $tagNames;
        unset($validated['tags_input'], $validated['tag_ids'], $validated['featured_image_file']);

        $validated['is_featured'] = $request->boolean('is_featured');

        return $validated;
    }

    private function syncTags(BlogPost $post, array $tagIds, array $tagNames): void
    {
        $allIds = collect($tagIds)->map(fn ($id) => (int) $id)->filter()->values()->all();
        $allNames = [];

        foreach ($tagNames as $name) {
            $slug = Str::slug($name);
            if ($slug === '') {
                continue;
            }
            $tag = BlogTag::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'status' => 'active']
            );
            $allIds[] = $tag->id;
        }

        $allIds = array_values(array_unique($allIds));
        $post->blogTags()->sync($allIds);

        $allNames = BlogTag::whereIn('id', $allIds)->orderBy('name')->pluck('name')->all();
        $post->update(['tags' => $allNames]);
    }
}
