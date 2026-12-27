@extends('admin.layouts.app')
@section('title', 'Scheduled Posts')
@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 flex items-center justify-between shadow-xs">
        <div>
            <span class="text-[11px] font-extrabold uppercase tracking-widest text-[#F4511E]">Insights &amp; Journal</span>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">Scheduled Posts</h1>
            <p class="text-xs text-slate-500 mt-1">Articles queued for future publication via <code>insights:publish-scheduled</code>.</p>
        </div>
        <a href="{{ route('admin.cms.blog-posts.create') }}" class="px-4 py-2.5 rounded-xl bg-[#F4511E] text-white text-xs font-bold">+ Schedule New Post</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3">Title</th>
                        <th class="px-6 py-3">Category</th>
                        <th class="px-6 py-3">Scheduled For</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($posts as $post)
                        <tr>
                            <td class="px-6 py-3.5 font-bold text-[#0B1F3A]">{{ $post->title }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $post->category->name ?? 'Uncategorized' }}</td>
                            <td class="px-6 py-3.5 font-mono text-indigo-700">{{ ($post->scheduled_at ?? $post->published_at)?->format('M d, Y H:i') ?? 'Not set' }}</td>
                            <td class="px-6 py-3.5 text-right space-x-2">
                                <a href="{{ route('admin.cms.blog-posts.preview', $post) }}" target="_blank" class="font-bold text-slate-600">Preview</a>
                                <a href="{{ route('admin.cms.blog-posts.edit', $post) }}" class="font-bold text-[#F4511E]">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-8 text-center text-slate-400">No scheduled posts at the moment.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-100">{{ $posts->links() }}</div>
    </div>
</div>
@endsection
