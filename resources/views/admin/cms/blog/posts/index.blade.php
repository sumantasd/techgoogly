@extends('admin.layouts.app')
@section('title', 'Blog Posts CMS')
@section('content')
<div class="space-y-6" x-data="{ selected: [] }">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-[#0B1F3A]">Insights &amp; Journal Articles</h1>
            <p class="text-xs text-slate-500 mt-1">Manage technical journal articles, scheduled posts, categories, and tags.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.cms.journal.dashboard') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50">Journal Dashboard</a>
            <a href="{{ route('admin.cms.blog-posts.create') }}" class="px-4 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D93D0E] text-white text-xs font-bold shadow-xs transition">+ Create New Post</a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('admin.cms.blog-posts.index') }}" class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex flex-wrap items-center gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title, excerpt, author..." class="flex-1 min-w-[200px] rounded-xl border border-slate-200 px-3.5 py-2 text-xs">
        <select name="category_id" class="rounded-xl border border-slate-200 px-3 py-2 text-xs">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-xl border border-slate-200 px-3 py-2 text-xs">
            <option value="">All Statuses</option>
            @foreach(['published' => 'Published', 'draft' => 'Draft', 'scheduled' => 'Scheduled', 'archived' => 'Archived'] as $sv => $sl)
                <option value="{{ $sv }}" @selected(request('status') === $sv)>{{ $sl }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold cursor-pointer">Filter</button>
    </form>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <form method="POST" action="{{ route('admin.cms.blog-posts.bulk-status') }}" x-show="selected.length > 0" class="px-6 py-3 bg-slate-50 border-b border-slate-200 flex items-center gap-3 text-xs">
            @csrf
            <template x-for="id in selected" :key="id">
                <input type="hidden" name="ids[]" :value="id">
            </template>
            <span class="font-bold text-[#0B1F3A]" x-text="selected.length + ' selected'"></span>
            <select name="status" class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs">
                <option value="published">Publish</option>
                <option value="draft">Move to Draft</option>
                <option value="archived">Archive</option>
            </select>
            <button type="submit" class="px-3 py-1 rounded-lg bg-[#F4511E] text-white font-bold cursor-pointer">Apply</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-mono uppercase text-[10px]">
                    <tr>
                        <th class="px-4 py-3.5 w-8"></th>
                        <th class="px-6 py-3.5">Article Title</th>
                        <th class="px-6 py-3.5">Author</th>
                        <th class="px-6 py-3.5">Category</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($posts as $post)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-4 py-4">
                                <input type="checkbox" value="{{ $post->id }}" x-model="selected" class="rounded border-slate-300 text-[#F4511E]">
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-900">
                                <div>{{ $post->title }}</div>
                                @if($post->is_featured)<span class="text-[10px] font-bold text-[#F4511E]">Featured</span>@endif
                            </td>
                            <td class="px-6 py-4 text-slate-600 font-medium">{{ $post->author }}</td>
                            <td class="px-6 py-4 text-slate-500 font-mono text-[11px]">{{ $post->category->name ?? 'Uncategorized' }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $post->status === 'published' ? 'bg-emerald-100 text-emerald-800' : ($post->status === 'scheduled' ? 'bg-indigo-100 text-indigo-800' : 'bg-amber-100 text-amber-800') }}">{{ $post->status }}</span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('admin.cms.blog-posts.preview', $post) }}" target="_blank" class="text-slate-600 hover:underline font-bold">Preview</a>
                                <a href="{{ route('admin.cms.blog-posts.edit', $post) }}" class="text-[#F4511E] hover:underline font-bold">Edit</a>
                                <form action="{{ route('admin.cms.blog-posts.destroy', $post) }}" method="POST" class="inline" onsubmit="return confirm('Delete this article?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline font-bold cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-8 text-center text-slate-400">No blog posts found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-100">{{ $posts->links() }}</div>
    </div>
</div>
@endsection
