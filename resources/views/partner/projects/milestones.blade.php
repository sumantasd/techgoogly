@extends('layouts.partner')

@section('title', 'Project Milestones')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">Delivery Schedule</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] mt-0.5">Project Milestones</h1>
            <p class="text-sm text-slate-500">Deliverable milestones and target dates across your assigned customer projects.</p>
        </div>
        <a href="{{ route('partner.projects.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A] w-fit">← All Projects</a>
    </div>

    @forelse($projects as $proj)
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-[#E8ECF3] pb-3.5">
                <div>
                    <a href="{{ route('partner.projects.show', $proj) }}" class="text-base font-extrabold text-[#0B1F3A] hover:text-[#F4511E] transition">{{ $proj->title }}</a>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $proj->customer?->company_name ?: $proj->customer?->contact_name }} &bull; <span class="font-mono">{{ $proj->project_code }}</span></p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-28 h-2 rounded-full bg-[#F5F6FC] overflow-hidden">
                        <div class="h-full bg-[#F4511E] rounded-full" style="width: {{ min(100, max(0, (int) $proj->progress_percent)) }}%"></div>
                    </div>
                    <span class="text-xs font-extrabold text-[#F4511E]">{{ (int) $proj->progress_percent }}%</span>
                </div>
            </div>
            <div class="space-y-2.5">
                @forelse($proj->milestones as $ms)
                    <div class="p-3.5 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                        <div>
                            <p class="font-bold text-[#0B1F3A]">{{ $ms->title }}</p>
                            <p class="text-slate-500 mt-0.5">Due: {{ $ms->due_date?->format('d M Y') ?? 'TBD' }}</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-white border border-[#E8ECF3] font-bold capitalize w-fit {{ in_array($ms->status, ['paid', 'completed']) ? 'text-emerald-700' : 'text-[#0B1F3A]' }}">{{ str_replace('_', ' ', $ms->status) }}</span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">No milestones recorded for this project.</p>
                @endforelse
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-12 text-center text-sm text-slate-400 shadow-xs">No project milestones available yet.</div>
    @endforelse

    <div>{{ $projects->links() }}</div>
</div>
@endsection
