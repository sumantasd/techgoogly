@extends('admin.layouts.app')
@section('title', 'Case Studies CMS')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Case Studies CMS</h1>
            <p class="text-xs text-slate-500 mt-1">Manage technical case studies linked to Portfolio Projects.</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-mono uppercase text-[10px]">
                    <tr>
                        <th class="px-6 py-3.5">Case Study Title</th>
                        <th class="px-6 py-3.5">Client</th>
                        <th class="px-6 py-3.5">Linked Portfolio Project</th>
                        <th class="px-6 py-3.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($caseStudies as $cs)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4 font-bold text-slate-900">{{ $cs->title }}</td>
                            <td class="px-6 py-4 font-medium text-slate-600">{{ $cs->client ?? '—' }}</td>
                            <td class="px-6 py-4 font-mono text-slate-500 text-[11px]">{{ $cs->portfolioProject->title ?? 'None' }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800">{{ $cs->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-8 text-center text-slate-400">No case studies found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
