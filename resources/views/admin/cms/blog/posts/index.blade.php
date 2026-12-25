@extends('admin.layouts.app')
@section('title', 'Blog Posts CMS')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Blog Posts &amp; Insights CMS</h1>
            <p class="text-xs text-slate-500 mt-1">Manage technical journal articles and architectural publications.</p>
        </div>
        <a href="{{ route('admin.cms.blog-posts.create') }}" class="px-4 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold shadow-xs transition">+ New Article</a>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-mono uppercase text-[10px]">
                    <tr>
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
                            <td class="px-6 py-4 font-bold text-slate-900">{{ $post->title }}</td>
                            <td class="px-6 py-4 text-slate-600 font-medium">{{ $post->author }}</td>
                            <td class="px-6 py-4 text-slate-500 font-mono text-[11px]">{{ $post->category->name ?? 'Uncategorized' }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800">{{ $post->status }}</span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('admin.cms.blog-posts.edit', $post) }}" class="text-violet-600 hover:underline font-bold">Edit</a>
                                <form action="{{ route('admin.cms.blog-posts.destroy', $post) }}" method="POST" class="inline" onsubmit="return confirm('Delete this article?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline font-bold">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-8 text-center text-slate-400">No blog posts found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
