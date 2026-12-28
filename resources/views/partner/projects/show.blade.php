@extends('layouts.partner')

@section('title', $project->project_code . ' — ' . $project->title)

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('partner.projects.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to Projects</a>
            <div class="flex flex-wrap items-center gap-2.5 mt-1">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">{{ $project->title }}</h1>
                <span class="px-3 py-1 rounded-lg text-xs font-bold capitalize {{ $project->status === 'completed' ? 'bg-emerald-50 text-emerald-700' : 'bg-[#0B1F3A] text-white' }}">{{ str_replace('_', ' ', $project->status) }}</span>
            </div>
            <p class="text-xs text-slate-500 font-mono mt-1">{{ $project->project_code }} &bull; {{ $project->customer?->company_name ?: $project->customer?->contact_name }}</p>
        </div>
        <a href="{{ route('partner.customers.show', $project->customer_id) }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A] hover:border-[#0B1F3A] transition w-fit">View Customer</a>
    </div>

    <!-- Summary KPI Strip -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase text-slate-400">Overall Progress</p>
            <p class="text-2xl font-extrabold text-[#F4511E] mt-1">{{ (int) $project->progress_percent }}%</p>
            <div class="w-full h-1.5 rounded-full bg-[#F5F6FC] mt-2 overflow-hidden">
                <div class="h-full bg-[#F4511E] rounded-full" style="width: {{ min(100, max(0, (int) $project->progress_percent)) }}%"></div>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase text-slate-400">Start Date</p>
            <p class="text-base font-extrabold text-[#0B1F3A] mt-1">{{ $project->start_date?->format('d M Y') ?? 'TBD' }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase text-slate-400">Target Delivery</p>
            <p class="text-base font-extrabold text-[#0B1F3A] mt-1">{{ $project->target_end_date?->format('d M Y') ?? 'TBD' }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase text-slate-400">Milestones</p>
            <p class="text-2xl font-extrabold text-[#0B1F3A] mt-1">{{ $project->milestones->count() }}</p>
        </div>
    </div>

    @if($project->description)
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs">
            <h2 class="text-sm font-extrabold text-[#0B1F3A] mb-2">Project Overview</h2>
            <p class="text-sm text-slate-600 leading-relaxed">{{ $project->description }}</p>
        </div>
    @endif

    <!-- Milestone Timeline -->
    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Milestone Timeline</h2>
            <a href="{{ route('partner.milestones.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">All Milestones</a>
        </div>
        @forelse($project->milestones as $ms)
            @php
                $msBadge = match ($ms->status) {
                    'paid', 'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'in_progress', 'invoiced' => 'bg-blue-50 text-blue-700 border-blue-200',
                    default => 'bg-slate-50 text-slate-700 border-[#E8ECF3]',
                };
            @endphp
            <div class="p-4 rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                <div class="flex items-start gap-3">
                    <span class="w-7 h-7 rounded-full bg-[#0B1F3A] text-white font-extrabold flex items-center justify-center shrink-0">{{ $loop->iteration }}</span>
                    <div>
                        <p class="font-extrabold text-sm text-[#0B1F3A]">{{ $ms->title }}</p>
                        @if($ms->description)
                            <p class="text-slate-500 mt-0.5">{{ $ms->description }}</p>
                        @endif
                        <p class="text-slate-400 mt-1">Due: <strong class="text-[#172B45]">{{ $ms->due_date?->format('d M Y') ?? 'TBD' }}</strong></p>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-lg border font-bold capitalize w-fit {{ $msBadge }}">{{ str_replace('_', ' ', $ms->status) }}</span>
            </div>
        @empty
            <p class="text-xs text-slate-400 py-6 text-center">No milestones scheduled yet.</p>
        @endforelse
    </div>
</div>
@endsection
