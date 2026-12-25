@extends('admin.layouts.app')
@section('title', 'Careers CMS')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Careers &amp; Job Openings CMS</h1>
            <p class="text-xs text-slate-500 mt-1">Manage open positions, requirements, deadlines, and review candidate applications.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.cms.careers.applications') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition">
                <span>Applications ({{ $recentApplicationsCount }})</span>
            </a>
            <a href="{{ route('admin.cms.careers.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold transition shadow-xs">
                <span>+ Add Opening</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-mono uppercase text-[10px]">
                    <tr>
                        <th class="px-6 py-3.5">Order</th>
                        <th class="px-6 py-3.5">Job Title &amp; Dept</th>
                        <th class="px-6 py-3.5">Type &amp; Location</th>
                        <th class="px-6 py-3.5">Apps</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($jobs as $job)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4 font-mono font-bold text-slate-500">#{{ $job->sort_order }}</td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-900">{{ $job->title }}</div>
                                <div class="text-[11px] text-slate-500">{{ $job->department ?: 'Engineering' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-700">{{ $job->employment_type }}</div>
                                <div class="text-[11px] text-slate-500">{{ $job->work_location }}</div>
                            </td>
                            <td class="px-6 py-4 font-bold text-violet-700">{{ $job->applications_count }}</td>
                            <td class="px-6 py-4">
                                <form action="{{ route('admin.cms.careers.toggle', $job) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase transition {{ $job->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                        {{ $job->is_active ? 'Active' : 'Closed' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.cms.careers.edit', $job) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">Edit</a>
                                    <form action="{{ route('admin.cms.careers.destroy', $job) }}" method="POST" onsubmit="return confirm('Delete this job listing?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-400">No job openings created yet. The public Careers page displays an open-application form until active roles are published.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
