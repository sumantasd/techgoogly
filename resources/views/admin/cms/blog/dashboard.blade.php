@extends('admin.layouts.app')
@section('title', 'Journal Dashboard')
@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
        <div>
            <span class="text-[11px] font-extrabold uppercase tracking-widest text-[#F4511E]">Insights &amp; Journal</span>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">Editorial &amp; Journal Dashboard</h1>
            <p class="text-xs text-slate-500 mt-1">Create, schedule, categorize, and publish technology &amp; engineering insights.</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('admin.cms.blog-posts.create') }}" class="px-4 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D93D0E] text-white text-xs font-bold shadow-sm transition">+ Create New Post</a>
            <a href="{{ route('insights.journal') }}" target="_blank" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">View Public Journal</a>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-7 gap-4">
        @foreach([
            ['label' => 'Total Posts', 'val' => $stats['total'], 'color' => 'text-[#0B1F3A]'],
            ['label' => 'Published', 'val' => $stats['published'], 'color' => 'text-emerald-600'],
            ['label' => 'Drafts', 'val' => $stats['draft'], 'color' => 'text-amber-600'],
            ['label' => 'Scheduled', 'val' => $stats['scheduled'], 'color' => 'text-indigo-600'],
            ['label' => 'Archived', 'val' => $stats['archived'], 'color' => 'text-slate-500'],
            ['label' => 'Categories', 'val' => $stats['categories'], 'color' => 'text-sky-600'],
            ['label' => 'Tags', 'val' => $stats['tags'], 'color' => 'text-[#F4511E]'],
        ] as $kpi)
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
                <div class="text-2xl font-extrabold {{ $kpi['color'] }}">{{ $kpi['val'] }}</div>
                <div class="text-[11px] font-semibold text-slate-500 mt-1">{{ $kpi['label'] }}</div>
            </div>
        @endforeach
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-sm font-extrabold text-[#0B1F3A]">Recent Articles</h2>
            <a href="{{ route('admin.cms.blog-posts.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">View All Posts &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3">Title</th>
                        <th class="px-6 py-3">Category</th>
                        <th class="px-6 py-3">Author</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentPosts as $post)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-3.5 font-bold text-[#0B1F3A]">{{ $post->title }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $post->category->name ?? 'Uncategorized' }}</td>
                            <td class="px-6 py-3.5 text-slate-500">{{ $post->author ?: 'Tech Googly' }}</td>
                            <td class="px-6 py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $post->status === 'published' ? 'bg-emerald-50 text-emerald-700' : ($post->status === 'scheduled' ? 'bg-indigo-50 text-indigo-700' : 'bg-amber-50 text-amber-700') }}">{{ $post->status }}</span>
                            </td>
                            <td class="px-6 py-3.5 text-right space-x-2">
                                <a href="{{ route('admin.cms.blog-posts.preview', $post) }}" target="_blank" class="font-bold text-slate-600 hover:text-[#0B1F3A]">Preview</a>
                                <a href="{{ route('admin.cms.blog-posts.edit', $post) }}" class="font-bold text-[#F4511E] hover:underline">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-8 text-center text-slate-400">No articles found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
