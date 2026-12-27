@extends('layouts.client')

@section('title', 'My Projects')

@section('content')
<div class="space-y-6">
    <x-client.page-header eyebrow="Delivery & Milestones" title="My Projects" subtitle="Track active engagements, completion progress, and milestone schedules." />

    @if($projects->isEmpty())
        <x-client.empty-state title="No projects yet" message="Your active and completed projects with Tech Googly will appear here." />
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach($projects as $proj)
                <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 shadow-xs flex flex-col justify-between gap-4">
                    <div class="space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <span class="text-[11px] font-mono font-bold text-slate-400">{{ $proj->project_code }}</span>
                            <x-client.status-badge :status="$proj->status" />
                        </div>
                        <div>
                            <h2 class="text-base font-extrabold text-[#0B1F3A]">{{ $proj->title }}</h2>
                            <div class="text-xs text-slate-500 mt-0.5">{{ $proj->service?->title ?? 'Custom Engagement' }}</div>
                        </div>
                        <div>
                            <div class="flex justify-between text-[11px] font-semibold text-slate-500 mb-1">
                                <span>Overall Progress</span>
                                <span class="font-bold text-[#0B1F3A]">{{ (int) $proj->progress_percent }}%</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-[#F5F6FC] overflow-hidden">
                                <div class="h-full bg-[#F4511E] rounded-full" style="width: {{ min(100, max(0, (int) $proj->progress_percent)) }}%"></div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-[11px] pt-2 border-t border-[#E8ECF3]">
                            <div>
                                <div class="text-slate-400">Start Date</div>
                                <div class="font-bold text-[#0B1F3A]">{{ $proj->start_date?->format('d M Y') ?? '—' }}</div>
                            </div>
                            <div>
                                <div class="text-slate-400">Target Completion</div>
                                <div class="font-bold text-[#0B1F3A]">{{ $proj->target_end_date?->format('d M Y') ?? '—' }}</div>
                            </div>
                            @if($proj->projectManager)
                                <div class="col-span-2">
                                    <div class="text-slate-400">Project Manager</div>
                                    <div class="font-bold text-[#0B1F3A]">{{ $proj->projectManager->name }}</div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('client.projects.show', $proj) }}"
                       class="w-full text-center py-2.5 rounded-xl bg-[#0B1F3A] hover:bg-[#F4511E] text-white text-xs font-bold transition">
                        View Project Details
                    </a>
                </div>
            @endforeach
        </div>
        {{ $projects->links() }}
    @endif
</div>
@endsection
