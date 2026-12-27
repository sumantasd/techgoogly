@extends('admin.layouts.app')
@section('title', 'Work Industries & Categories')
@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
        <div>
            <span class="text-[11px] font-extrabold uppercase tracking-widest text-[#F4511E]">Work Management</span>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">Industries &amp; Project Categories</h1>
            <p class="text-xs text-slate-500 mt-1">Overview of project distribution across industries and technical categories.</p>
        </div>
        <a href="{{ route('admin.cms.industries.index') }}" class="px-4 py-2.5 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">Manage Industries CMS</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h2 class="text-sm font-extrabold text-[#0B1F3A]">Project Categories</h2>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($projectCategoryCounts as $cat => $cnt)
                    <div class="px-6 py-3.5 flex items-center justify-between text-xs">
                        <span class="font-bold text-[#0B1F3A]">{{ $cat }}</span>
                        <a href="{{ route('admin.cms.portfolio.index', ['category' => $cat]) }}" class="px-2.5 py-1 rounded-full bg-orange-50 text-[#F4511E] font-bold hover:underline">{{ $cnt }} project(s)</a>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-slate-400">No categories assigned yet.</div>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h2 class="text-sm font-extrabold text-[#0B1F3A]">Industries Coverage</h2>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach($industries as $ind)
                    <div class="px-6 py-3.5 flex items-center justify-between text-xs">
                        <span class="font-bold text-[#0B1F3A]">{{ $ind->title }}</span>
                        <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 font-bold">{{ $projectIndustryCounts[$ind->title] ?? 0 }} project(s)</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
