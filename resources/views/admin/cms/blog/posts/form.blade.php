<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8 space-y-5 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Article Title *</label>
            <input type="text" name="title" value="{{ old('title', $blogPost->title ?? '') }}" required
                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $blogPost->slug ?? '') }}" placeholder="auto-generated-from-title"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Primary Category</label>
                <select name="category_id" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900">
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id', $blogPost->category_id ?? '') == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Excerpt</label>
            <textarea name="excerpt" rows="3" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900">{{ old('excerpt', $blogPost->excerpt ?? '') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Full Article Content (HTML / Rich Text)</label>
            <textarea name="content" rows="12" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 font-mono">{{ old('content', $blogPost->content ?? '') }}</textarea>
        </div>

        <div class="pt-4 border-t border-slate-100 space-y-4">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">SEO &amp; Open Graph</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">SEO Title</label>
                    <input type="text" name="seo_title" value="{{ old('seo_title', $blogPost->seo_title ?? '') }}" class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">SEO Keywords</label>
                    <input type="text" name="seo_keywords" value="{{ old('seo_keywords', $blogPost->seo_keywords ?? '') }}" class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">SEO Description</label>
                <textarea name="seo_description" rows="2" class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm">{{ old('seo_description', $blogPost->seo_description ?? '') }}</textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Canonical URL</label>
                    <input type="url" name="canonical_url" value="{{ old('canonical_url', $blogPost->canonical_url ?? '') }}" class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">OG Title</label>
                    <input type="text" name="og_title" value="{{ old('og_title', $blogPost->og_title ?? '') }}" class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm">
                </div>
            </div>
        </div>
    </div>

    <div class="lg:col-span-4 space-y-5 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs h-fit">
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Status *</label>
            <select name="status" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900">
                @foreach(['draft' => 'Draft', 'published' => 'Published', 'scheduled' => 'Scheduled', 'archived' => 'Archived'] as $val => $lbl)
                    <option value="{{ $val }}" @selected(old('status', $blogPost->status ?? 'published') === $val)>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Published At (for Published / Scheduled)</label>
            <input type="datetime-local" name="published_at"
                   value="{{ old('published_at', isset($blogPost->published_at) ? $blogPost->published_at->format('Y-m-d\TH:i') : '') }}"
                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Author</label>
            <input type="text" name="author" value="{{ old('author', $blogPost->author ?? 'Tech Googly Engineering Team') }}"
                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Reading Time</label>
            <input type="text" name="reading_time" value="{{ old('reading_time', $blogPost->reading_time ?? '6 min read') }}" placeholder="e.g. 6 min read"
                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tags (comma-separated)</label>
            <input type="text" name="tags_input" value="{{ old('tags_input', isset($blogPost->tags) && is_array($blogPost->tags) ? implode(', ', $blogPost->tags) : '') }}"
                   placeholder="Laravel, AI, Architecture"
                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900">
        </div>

        <div class="space-y-2">
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Featured Image (Upload to Media Library)</label>
            <input type="file" name="featured_image_file" accept="image/*" class="w-full text-xs text-slate-600">
            <input type="text" name="featured_image" value="{{ old('featured_image', $blogPost->featured_image ?? '') }}" placeholder="uploads/cms/insights/..."
                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-mono text-slate-700">
        </div>

        <label class="flex items-center gap-2.5 pt-2 cursor-pointer">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $blogPost->is_featured ?? false)) class="rounded border-slate-300 text-violet-600">
            <span class="text-xs font-bold text-slate-800">Mark as Featured Article</span>
        </label>

        <div class="pt-3 border-t border-slate-100 flex items-center gap-3">
            <button type="submit" class="w-full py-2.5 px-5 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold shadow-sm transition">
                Save Article
            </button>
        </div>
    </div>
</div>
