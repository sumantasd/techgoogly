@extends('layouts.client')

@section('title', $project->title)

@section('content')
<div class="max-w-5xl mx-auto py-8 px-4 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="text-xs font-mono text-slate-400">{{ $project->project_code }}</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">{{ $project->title }}</h1>
            <p class="text-sm text-slate-500">Project Manager: {{ $project->projectManager->name ?? 'Tech Googly Team' }}</p>
        </div>
        <a href="{{ route('client.dashboard') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Back to Dashboard</a>
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4 shadow-sm text-xs">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div><span class="text-slate-400">Status</span><div class="font-bold uppercase text-[#0B1F3A]">{{ str_replace('_', ' ', $project->status) }}</div></div>
            <div><span class="text-slate-400">Overall Progress</span><div class="font-extrabold text-[#F4511E]">{{ $project->progress_percent }}%</div></div>
            <div><span class="text-slate-400">Start Date</span><div class="font-bold">{{ $project->start_date?->format('d M Y') ?: '—' }}</div></div>
            <div><span class="text-slate-400">Target Completion</span><div class="font-bold">{{ $project->target_end_date?->format('d M Y') ?: '—' }}</div></div>
        </div>
        @if($project->description)
            <p class="text-slate-600 whitespace-pre-line pt-2 border-t border-[#E8ECF3]">{{ $project->description }}</p>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4 shadow-sm">
        <h2 class="text-base font-extrabold text-[#0B1F3A]">Approved Milestones</h2>
        <div class="space-y-3">
            @forelse($project->milestones as $ms)
                <div class="p-4 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] text-xs flex items-center justify-between">
                    <div>
                        <div class="font-bold text-[#0B1F3A]">{{ $ms->title }}</div>
                        @if($ms->deliverables)
                            <div class="text-slate-500 mt-0.5">{{ $ms->deliverables }}</div>
                        @endif
                    </div>
                    <div class="text-right">
                        <div class="font-extrabold text-[#F4511E]">{{ $ms->completion_percent }}%</div>
                        <div class="text-[11px] text-slate-400">{{ $ms->due_date?->format('d M Y') ?: 'TBD' }}</div>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400">No client-visible milestones published yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
