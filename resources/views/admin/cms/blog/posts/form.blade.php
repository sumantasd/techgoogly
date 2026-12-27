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

        <div x-data="{
            mode: 'visual',
            html: @js(old('content', $blogPost->content ?? '')),
            exec(cmd, val = null) {
                this.$refs.editor.focus();
                document.execCommand(cmd, false, val);
                this.syncFromEditor();
            },
            insertSnippet(snippet) {
                this.$refs.editor.focus();
                document.execCommand('insertHTML', false, snippet);
                this.syncFromEditor();
            },
            syncFromEditor() {
                this.html = this.$refs.editor.innerHTML;
            },
            syncToEditor() {
                this.$refs.editor.innerHTML = this.html;
            }
        }" x-init="$refs.editor.innerHTML = html">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Full Article Content (Rich Text Editor)</label>
                <div class="inline-flex rounded-lg border border-slate-200 bg-slate-50 p-0.5 text-[11px] font-bold">
                    <button type="button" @click="mode = 'visual'; $nextTick(() => syncToEditor())" :class="mode === 'visual' ? 'bg-white text-[#0B1F3A] shadow-xs' : 'text-slate-500'" class="px-2.5 py-1 rounded-md">Visual</button>
                    <button type="button" @click="mode = 'html'" :class="mode === 'html' ? 'bg-white text-[#0B1F3A] shadow-xs' : 'text-slate-500'" class="px-2.5 py-1 rounded-md">HTML</button>
                </div>
            </div>

            <div x-show="mode === 'visual'" class="rounded-xl border border-slate-200 overflow-hidden bg-white">
                <div class="flex flex-wrap items-center gap-1 px-2.5 py-2 bg-slate-50 border-b border-slate-200 text-xs">
                    <button type="button" @click="exec('formatBlock', '<h2>')" class="px-2 py-1 rounded hover:bg-slate-200 font-bold">H2</button>
                    <button type="button" @click="exec('formatBlock', '<h3>')" class="px-2 py-1 rounded hover:bg-slate-200 font-bold">H3</button>
                    <button type="button" @click="exec('formatBlock', '<p>')" class="px-2 py-1 rounded hover:bg-slate-200">P</button>
                    <button type="button" @click="exec('bold')" class="px-2 py-1 rounded hover:bg-slate-200 font-bold">B</button>
                    <button type="button" @click="exec('italic')" class="px-2 py-1 rounded hover:bg-slate-200 italic">I</button>
                    <button type="button" @click="exec('insertUnorderedList')" class="px-2 py-1 rounded hover:bg-slate-200">&bull; List</button>
                    <button type="button" @click="exec('insertOrderedList')" class="px-2 py-1 rounded hover:bg-slate-200">1. List</button>
                    <button type="button" @click="exec('formatBlock', '<blockquote>')" class="px-2 py-1 rounded hover:bg-slate-200">Quote</button>
                    <button type="button" @click="const u = prompt('Enter link URL:'); if(u) exec('createLink', u)" class="px-2 py-1 rounded hover:bg-slate-200">Link</button>
                    <button type="button" @click="const img = prompt('Enter image URL:'); if(img) exec('insertImage', img)" class="px-2 py-1 rounded hover:bg-slate-200">Image</button>
                    <button type="button" @click="insertSnippet('<pre><code>// code block</code></pre>')" class="px-2 py-1 rounded hover:bg-slate-200 font-mono">&lt;/&gt;</button>
                    <button type="button" @click="insertSnippet('<table><thead><tr><th>Column 1</th><th>Column 2</th></tr></thead><tbody><tr><td>Value 1</td><td>Value 2</td></tr></tbody></table>')" class="px-2 py-1 rounded hover:bg-slate-200">Table</button>
                </div>
                <div x-ref="editor" contenteditable="true" @input="syncFromEditor()"
                     class="min-h-[320px] p-4 text-sm text-slate-800 prose prose-sm max-w-none focus:outline-none"></div>
            </div>

            <textarea x-show="mode === 'html'" name="content" x-model="html" rows="14"
                      class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 font-mono"></textarea>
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
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Scheduled At (for Scheduled status)</label>
            <input type="datetime-local" name="scheduled_at"
                   value="{{ old('scheduled_at', isset($blogPost->scheduled_at) ? $blogPost->scheduled_at->format('Y-m-d\TH:i') : '') }}"
                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900">
        </div>

        @if(isset($authors) && $authors->isNotEmpty())
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Author Account (Admin / Staff)</label>
                <select name="author_id" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900">
                    <option value="">-- Custom / Team Byline --</option>
                    @foreach($authors as $authUser)
                        <option value="{{ $authUser->id }}" @selected(old('author_id', $blogPost->author_id ?? '') == $authUser->id)>{{ $authUser->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Author Display Name</label>
            <input type="text" name="author" value="{{ old('author', $blogPost->author ?? 'Tech Googly Engineering Team') }}"
                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Reading Time</label>
            <input type="text" name="reading_time" value="{{ old('reading_time', $blogPost->reading_time ?? '6 min read') }}" placeholder="e.g. 6 min read"
                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900">
        </div>

        @if(isset($tags) && $tags->isNotEmpty())
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Select Existing Tags</label>
                @php $selectedTagIds = old('tag_ids', isset($blogPost) ? $blogPost->blogTags->pluck('id')->all() : []); @endphp
                <div class="max-h-32 overflow-y-auto rounded-xl border border-slate-200 p-2.5 space-y-1 bg-slate-50/50">
                    @foreach($tags as $tg)
                        <label class="flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                            <input type="checkbox" name="tag_ids[]" value="{{ $tg->id }}" @checked(in_array($tg->id, $selectedTagIds)) class="rounded border-slate-300 text-[#F4511E]">
                            <span>{{ $tg->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endif

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Add / Comma-Separated Tags</label>
            <input type="text" name="tags_input" value="{{ old('tags_input', isset($blogPost->tags) && is_array($blogPost->tags) ? implode(', ', $blogPost->tags) : '') }}"
                   placeholder="Laravel, AI, Architecture"
                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900">
        </div>

        <div class="space-y-2">
            <x-media-picker name="featured_image" label="Featured Image (Central Media Library)" :value="$blogPost->featured_image ?? ''" />
            <label class="block text-[11px] font-bold text-slate-500">Or upload directly:</label>
            <input type="file" name="featured_image_file" accept="image/*" class="w-full text-xs text-slate-600">
        </div>

        <label class="flex items-center gap-2.5 pt-2 cursor-pointer">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $blogPost->is_featured ?? false)) class="rounded border-slate-300 text-[#F4511E]">
            <span class="text-xs font-bold text-slate-800">Mark as Featured Article</span>
        </label>

        <div class="pt-3 border-t border-slate-100 flex items-center gap-3">
            <button type="submit" class="w-full py-2.5 px-5 rounded-xl bg-[#F4511E] hover:bg-[#D93D0E] text-white text-xs font-bold shadow-sm transition cursor-pointer">
                Save Article
            </button>
        </div>
    </div>
</div>
