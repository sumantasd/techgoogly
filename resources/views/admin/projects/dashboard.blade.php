@extends('admin.layouts.app')

@section('title', 'Project Dashboard')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Project &amp; Delivery Dashboard</h1>
            <p class="text-sm text-slate-500">Live project progress, task queues, review bottlenecks, and staff workload.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.projects.kanban') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A] hover:border-[#F4511E]">Kanban Board</a>
            <a href="{{ route('admin.projects.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A] hover:border-[#F4511E]">All Projects</a>
            @if(auth()->user()->hasPermission('projects.create'))
                <a href="{{ route('admin.projects.create') }}" class="px-5 py-2 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold">+ New Project</a>
            @endif
        </div>
    </div>

    <!-- 6 KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-[#E8ECF3] shadow-sm">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Projects</div>
            <div class="text-2xl font-extrabold text-[#0B1F3A] mt-1">{{ $totalProjects }}</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-[#E8ECF3] shadow-sm">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Active Projects</div>
            <div class="text-2xl font-extrabold text-blue-600 mt-1">{{ $activeProjects }}</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-[#E8ECF3] shadow-sm">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Completed</div>
            <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $completedProjects }}</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-[#E8ECF3] shadow-sm">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Delayed Projects</div>
            <div class="text-2xl font-extrabold {{ $delayedProjects > 0 ? 'text-red-600' : 'text-[#0B1F3A]' }} mt-1">{{ $delayedProjects }}</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-[#E8ECF3] shadow-sm">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pending Tasks</div>
            <div class="text-2xl font-extrabold text-[#0B1F3A] mt-1">{{ $pendingTasks }}</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-[#E8ECF3] shadow-sm">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Awaiting Review</div>
            <div class="text-2xl font-extrabold {{ $tasksAwaitingReview > 0 ? 'text-[#F4511E]' : 'text-[#0B1F3A]' }} mt-1">{{ $tasksAwaitingReview }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Project Progress -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4 shadow-sm">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Project Progress</h2>
            <div class="space-y-3">
                @forelse($projects as $proj)
                    <a href="{{ route('admin.projects.show', $proj) }}" class="block p-4 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] hover:border-[#F4511E] transition">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <div>
                                <span class="font-mono text-[11px] text-slate-400">{{ $proj->project_code }}</span>
                                <span class="font-bold text-[#0B1F3A] ml-1">{{ $proj->title }}</span>
                                <div class="text-slate-500 mt-0.5">{{ $proj->customer->company_name ?? $proj->customer->contact_name ?? 'No Customer' }} &bull; PM: {{ $proj->projectManager->name ?? 'Unassigned' }}</div>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="font-extrabold text-[#F4511E]">{{ $proj->progress_percent }}%</span>
                                <div class="text-[10px] uppercase font-bold text-slate-500">{{ str_replace('_', ' ', $proj->status) }}</div>
                            </div>
                        </div>
                        <div class="w-full h-2 bg-white rounded-full overflow-hidden mt-2 border border-[#E8ECF3]">
                            <div class="h-full bg-[#F4511E]" style="width: {{ $proj->progress_percent }}%"></div>
                        </div>
                    </a>
                @empty
                    <p class="text-xs text-slate-400">No projects created yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Staff Workload -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4 shadow-sm">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Staff Workload (Active Tasks)</h2>
            <div class="space-y-3">
                @forelse($staffWorkload as $row)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] text-xs">
                        <div>
                            <div class="font-bold text-[#0B1F3A]">{{ $row->assignee->name ?? 'Staff' }}</div>
                            <div class="text-[11px] text-slate-500">{{ $row->assignee->role ?? '' }}</div>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-[#0B1F3A] text-white font-bold">{{ $row->active_count }} tasks</span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">No active assigned tasks.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
