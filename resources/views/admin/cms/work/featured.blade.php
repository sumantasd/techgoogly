@extends('admin.layouts.app')
@section('title', 'Featured Projects')
@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
        <div>
            <span class="text-[11px] font-extrabold uppercase tracking-widest text-[#F4511E]">Work Management</span>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">Featured Projects Manager</h1>
            <p class="text-xs text-slate-500 mt-1">Select which published projects appear on <code>/work/featured-projects</code> and the Work hub.</p>
        </div>
        <div class="flex gap-2.5">
            <a href="{{ route('work.featured-projects') }}" target="_blank" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50">View Public Page</a>
            <a href="{{ route('admin.cms.portfolio.index') }}" class="px-4 py-2.5 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">All Projects</a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="text-sm font-extrabold text-[#0B1F3A]">Currently Featured ({{ $featuredProjects->count() }})</h2>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($featuredProjects as $prj)
                <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        @if($prj->featured_image)
                            <img src="{{ str_starts_with($prj->featured_image, 'http') ? $prj->featured_image : asset('storage/' . ltrim($prj->featured_image, '/')) }}" alt="{{ $prj->title }}" class="w-20 h-14 rounded-xl object-cover border border-slate-200">
                        @endif
                        <div>
                            <div class="font-bold text-sm text-[#0B1F3A]">{{ $prj->title }}</div>
                            <div class="text-xs text-slate-500">{{ $prj->category }} &bull; Priority: {{ $prj->featured_priority ?? 0 }} &bull; Sort: {{ $prj->sort_order }} &bull; Status: <strong class="{{ $prj->status === 'published' ? 'text-emerald-600' : 'text-amber-600' }}">{{ ucfirst($prj->status) }}</strong></div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.cms.portfolio.preview', $prj) }}" target="_blank" class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50">Preview</a>
                        <form method="POST" action="{{ route('admin.cms.portfolio.toggle-featured', $prj) }}">
                            @csrf
                            <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-bold cursor-pointer">Remove from Featured</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-xs text-slate-500">No projects are currently marked as Featured.</div>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="text-sm font-extrabold text-[#0B1F3A]">Other Projects ({{ $otherProjects->count() }})</h2>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($otherProjects as $prj)
                <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="font-bold text-sm text-[#0B1F3A]">{{ $prj->title }}</div>
                        <div class="text-xs text-slate-500">{{ $prj->category }} &bull; {{ ucfirst($prj->status) }}</div>
                    </div>
                    <form method="POST" action="{{ route('admin.cms.portfolio.toggle-featured', $prj) }}">
                        @csrf
                        <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-[#F4511E] hover:bg-[#D93D0E] text-white text-xs font-bold cursor-pointer">Mark as Featured</button>
                    </form>
                </div>
            @empty
                <div class="p-8 text-center text-xs text-slate-500">All projects are already featured.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
