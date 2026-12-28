@extends('layouts.partner')

@section('title', 'Project Progress')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">Live Completion</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] mt-0.5">Project Progress</h1>
            <p class="text-sm text-slate-500">Visual completion tracker across all assigned customer projects.</p>
        </div>
        <a href="{{ route('partner.projects.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A] w-fit">← Table View</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($projects as $proj)
            <a href="{{ route('partner.projects.show', $proj) }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4 hover:border-[#F4511E] transition block">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-[11px] font-mono text-slate-400">{{ $proj->project_code }}</p>
                        <p class="font-extrabold text-base text-[#0B1F3A] truncate mt-0.5">{{ $proj->title }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $proj->customer?->company_name ?: $proj->customer?->contact_name }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold capitalize shrink-0 {{ $proj->status === 'completed' ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-700' }}">{{ str_replace('_', ' ', $proj->status) }}</span>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-bold mb-1.5">
                        <span class="text-slate-500">Delivery Progress</span>
                        <span class="text-[#F4511E]">{{ (int) $proj->progress_percent }}%</span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-[#F5F6FC] overflow-hidden">
                        <div class="h-full bg-[#F4511E] rounded-full transition-all" style="width: {{ min(100, max(0, (int) $proj->progress_percent)) }}%"></div>
                    </div>
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-[#E8ECF3] text-[11px] text-slate-500">
                    <span>Target: <strong class="text-[#0B1F3A]">{{ $proj->target_end_date?->format('d M Y') ?? 'TBD' }}</strong></span>
                    <span class="font-bold text-[#0B1F3A]">View Details →</span>
                </div>
            </a>
        @empty
            <div class="md:col-span-2 bg-white rounded-2xl border border-[#E8ECF3] p-12 text-center text-sm text-slate-400 shadow-xs">No projects assigned yet.</div>
        @endforelse
    </div>

    <div>{{ $projects->links() }}</div>
</div>
@endsection
