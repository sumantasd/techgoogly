@extends('admin.layouts.app')
@section('title', 'Work Dashboard')
@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
        <div>
            <span class="text-[11px] font-extrabold uppercase tracking-widest text-[#F4511E]">Work Management</span>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">Work &amp; Portfolio Dashboard</h1>
            <p class="text-xs text-slate-500 mt-1">Manage unified projects across Portfolio, Case Studies, and Featured Projects from one place.</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('admin.cms.portfolio.index') }}" class="px-4 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D93D0E] text-white text-xs font-bold shadow-sm transition">
                Manage All Projects &rarr;
            </a>
            <a href="{{ route('work.index') }}" target="_blank" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                View Public /work
            </a>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-6 gap-4">
        @foreach([
            ['label' => 'Total Projects', 'val' => $stats['total'], 'color' => 'text-[#0B1F3A]'],
            ['label' => 'Published', 'val' => $stats['published'], 'color' => 'text-emerald-600'],
            ['label' => 'Drafts', 'val' => $stats['draft'], 'color' => 'text-amber-600'],
            ['label' => 'Portfolio', 'val' => $stats['portfolio'], 'color' => 'text-indigo-600'],
            ['label' => 'Case Studies', 'val' => $stats['case_studies'], 'color' => 'text-sky-600'],
            ['label' => 'Featured', 'val' => $stats['featured'], 'color' => 'text-[#F4511E]'],
        ] as $kpi)
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                <div class="text-2xl font-extrabold {{ $kpi['color'] }}">{{ $kpi['val'] }}</div>
                <div class="text-xs font-semibold text-slate-500 mt-1">{{ $kpi['label'] }}</div>
            </div>
        @endforeach
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-sm font-extrabold text-[#0B1F3A]">Recent Projects</h2>
            <div class="flex items-center gap-3 text-xs font-bold">
                <a href="{{ route('admin.cms.work.featured') }}" class="text-[#F4511E] hover:underline">Featured Manager</a>
                <a href="{{ route('admin.cms.case-studies.index') }}" class="text-slate-600 hover:underline">Legacy Case Studies ({{ $stats['legacy_case_studies'] }})</a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3">Project</th>
                        <th class="px-6 py-3">Category / Industry</th>
                        <th class="px-6 py-3">Classifications</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentProjects as $prj)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-3.5 font-bold text-[#0B1F3A]">
                                <div>{{ $prj->title }}</div>
                                <div class="text-[11px] font-normal text-slate-400">{{ $prj->client_name ?: 'Internal / Confidential' }}</div>
                            </td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $prj->category }} @if($prj->industry) &bull; {{ $prj->industry }} @endif</td>
                            <td class="px-6 py-3.5">
                                <div class="flex flex-wrap gap-1">
                                    @if($prj->show_on_portfolio)<span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 font-bold text-[10px]">Portfolio</span>@endif
                                    @if($prj->show_on_case_studies)<span class="px-2 py-0.5 rounded bg-sky-50 text-sky-700 font-bold text-[10px]">Case Study</span>@endif
                                    @if($prj->show_on_featured || $prj->is_featured)<span class="px-2 py-0.5 rounded bg-orange-50 text-[#F4511E] font-bold text-[10px]">Featured</span>@endif
                                </div>
                            </td>
                            <td class="px-6 py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $prj->status === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ ucfirst($prj->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-right space-x-2">
                                <a href="{{ route('admin.cms.portfolio.preview', $prj) }}" target="_blank" class="text-slate-600 hover:text-[#0B1F3A] font-bold">Preview</a>
                                <a href="{{ route('admin.cms.portfolio.index', ['search' => $prj->title]) }}" class="text-[#F4511E] font-bold hover:underline">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-8 text-center text-slate-400">No projects found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
