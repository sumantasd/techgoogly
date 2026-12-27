@extends('admin.layouts.app')
@section('title', 'Journal Tags')
@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 flex items-center justify-between shadow-xs">
        <div>
            <span class="text-[11px] font-extrabold uppercase tracking-widest text-[#F4511E]">Insights &amp; Journal</span>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">Journal Tags</h1>
            <p class="text-xs text-slate-500 mt-1">Organize articles by topic tags for filtered discovery on <code>/insights/journal</code>.</p>
        </div>
        <a href="{{ route('admin.cms.blog-posts.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700">Back to Posts</a>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs h-fit">
            <h2 class="text-sm font-extrabold text-[#0B1F3A] mb-4">Create Tag</h2>
            <form method="POST" action="{{ route('admin.cms.blog-tags.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tag Name *</label>
                    <input type="text" name="name" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Slug (optional)</label>
                    <input type="text" name="slug" placeholder="auto-generated" class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Description</label>
                    <textarea name="description" rows="2" class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs"></textarea>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D93D0E] text-white text-xs font-bold cursor-pointer">Save Tag</button>
            </form>
        </div>

        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3">Tag</th>
                            <th class="px-5 py-3">Slug</th>
                            <th class="px-5 py-3">Posts</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($tags as $tag)
                            <tr>
                                <td class="px-5 py-3 font-bold text-[#0B1F3A]">{{ $tag->name }}</td>
                                <td class="px-5 py-3 font-mono text-slate-500">{{ $tag->slug }}</td>
                                <td class="px-5 py-3 font-bold text-[#F4511E]">{{ $tag->posts_count }}</td>
                                <td class="px-5 py-3 text-right">
                                    <form method="POST" action="{{ route('admin.cms.blog-tags.destroy', $tag) }}" class="inline" onsubmit="return confirm('Delete tag?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-rose-600 font-bold hover:underline cursor-pointer">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-8 text-center text-slate-400">No tags yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-3 border-t border-slate-100">{{ $tags->links() }}</div>
        </div>
    </div>
</div>
@endsection
