@extends('admin.layouts.app')

@section('title', 'Staff Workspace')

@section('content')
<div class="space-y-6">
    <!-- Staff Header -->
    <div class="bg-[#0B1F3A] text-white rounded-2xl p-5 sm:p-7 border border-[#0B1F3A] shadow-md">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[#FF8A65] text-[11px] font-mono font-bold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-[#F4511E]"></span>
                    STAFF WORKSPACE
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Welcome, {{ $user->name }}</h1>
                <p class="text-xs sm:text-sm text-slate-300">Your assigned projects, tasks, and permitted operational queue.</p>
            </div>
            @if($user->hasPermission('projects.view'))
                <a href="{{ route('admin.projects.kanban') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-sm transition">
                    Open Task Board →
                </a>
            @endif
        </div>
    </div>

    <!-- Staff KPI Grid (2-col on mobile) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-[#E8ECF3] shadow-xs">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Assigned Projects</div>
            <div class="text-2xl font-extrabold text-[#0B1F3A] mt-1">{{ $accessibleProjects->count() }}</div>
        </div>
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-[#E8ECF3] shadow-xs">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pending Tasks</div>
            <div class="text-2xl font-extrabold text-[#F4511E] mt-1">{{ $pendingTaskCount }}</div>
        </div>
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-red-200 shadow-xs">
            <div class="text-[10px] font-bold uppercase tracking-wider text-red-600">Overdue Tasks</div>
            <div class="text-2xl font-extrabold text-red-600 mt-1">{{ $overdueTaskCount }}</div>
        </div>
        @if($user->hasPermission('tickets.view'))
            <a href="{{ route('admin.tickets.index', ['preset' => 'my_assigned']) }}" class="bg-white rounded-2xl p-4 sm:p-5 border border-[#E8ECF3] shadow-xs hover:border-[#F4511E] transition">
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Assigned Tickets</div>
                <div class="text-2xl font-extrabold text-[#0B1F3A] mt-1">{{ $assignedTickets->count() }}</div>
            </a>
        @else
            <a href="{{ route('admin.profile') }}" class="bg-white rounded-2xl p-4 sm:p-5 border border-[#E8ECF3] shadow-xs hover:border-[#F4511E] transition">
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">My Account</div>
                <div class="text-sm font-extrabold text-[#0B1F3A] mt-2">Profile &amp; Security →</div>
            </a>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Assigned Tasks -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-[#E8ECF3] pb-3">
                <h2 class="text-base font-extrabold text-[#0B1F3A]">My Pending Tasks</h2>
                @if($user->hasPermission('projects.view'))
                    <a href="{{ route('admin.projects.kanban') }}" class="text-xs font-bold text-[#F4511E] hover:underline">Kanban</a>
                @endif
            </div>
            @forelse($assignedTasks as $task)
                <div class="p-3.5 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs font-extrabold text-[#0B1F3A] truncate">{{ $task->title }}</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">
                            <span class="font-mono">{{ $task->task_code }}</span>
                            @if($task->project) · {{ $task->project->title }} @endif
                        </p>
                    </div>
                    <div class="text-right shrink-0">
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase bg-white border border-[#E8ECF3]">{{ str_replace('_', ' ', $task->status) }}</span>
                        @if($task->due_date)
                            <p class="text-[10px] mt-1 {{ $task->due_date->isPast() ? 'text-red-600 font-bold' : 'text-slate-400' }}">Due {{ $task->due_date->format('d M') }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-6 text-center">No pending tasks assigned to you.</p>
            @endforelse
        </div>

        <!-- Assigned Projects -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-[#E8ECF3] pb-3">
                <h2 class="text-base font-extrabold text-[#0B1F3A]">My Assigned Projects</h2>
                @if($user->hasPermission('projects.view'))
                    <a href="{{ route('admin.projects.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">All Assigned</a>
                @endif
            </div>
            @forelse($accessibleProjects as $proj)
                <div class="p-3.5 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs font-extrabold text-[#0B1F3A] truncate">{{ $proj->title }}</p>
                        <p class="text-[11px] text-slate-500 mt-0.5 font-mono">{{ $proj->project_code }} · {{ str_replace('_', ' ', $proj->status) }}</p>
                    </div>
                    @if($user->hasPermission('projects.view'))
                        <a href="{{ route('admin.projects.show', $proj) }}" class="px-3 py-1.5 rounded-lg bg-[#0B1F3A] text-white text-[11px] font-bold shrink-0">Open</a>
                    @endif
                </div>
            @empty
                <p class="text-xs text-slate-400 py-6 text-center">No projects assigned to you yet.</p>
            @endforelse
        </div>
    </div>

    <!-- Staff's Own Activity -->
    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 space-y-3">
        <h2 class="text-base font-extrabold text-[#0B1F3A]">My Recent Activity</h2>
        @forelse($staffActivities as $act)
            <div class="text-xs border-b border-[#E8ECF3] pb-2 flex justify-between gap-4">
                <span class="font-semibold text-[#0B1F3A]">{{ $act->description }}</span>
                <span class="text-slate-400 shrink-0">{{ $act->created_at?->diffForHumans() }}</span>
            </div>
        @empty
            <p class="text-xs text-slate-400">No recent activity recorded for your account.</p>
        @endforelse
    </div>
</div>
@endsection
