@extends('admin.layouts.app')

@section('title', 'Kanban Board')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Project Kanban Board</h1>
            <p class="text-sm text-slate-500">Manage tasks across To Do, In Progress, In Review, and Completed stages.</p>
        </div>
        <div class="flex items-center gap-2">
            <form method="GET" class="flex items-center gap-2">
                <select name="project_id" onchange="this.form.submit()" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs bg-white font-semibold">
                    <option value="">All Accessible Projects</option>
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}" @selected((string) $selectedProjectId === (string) $p->id)>{{ $p->project_code }} — {{ $p->title }}</option>
                    @endforeach
                </select>
            </form>
            <a href="{{ route('admin.projects.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Projects List</a>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">
        @foreach(['todo' => 'To Do', 'in_progress' => 'In Progress', 'in_review' => 'In Review', 'completed' => 'Completed'] as $statusKey => $label)
            <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4 flex flex-col gap-3 shadow-sm">
                <div class="flex items-center justify-between pb-2 border-b border-[#E8ECF3]">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-[#0B1F3A]">{{ $label }}</span>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#F5F6FC] text-[#F4511E]">{{ $columns[$statusKey]->count() }}</span>
                </div>

                <div class="space-y-3">
                    @forelse($columns[$statusKey] as $task)
                        <div class="p-3.5 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] space-y-2 text-xs">
                            <div class="flex items-center justify-between text-[10px] font-mono text-slate-400">
                                <span>{{ $task->task_code }}</span>
                                <span class="uppercase font-bold {{ $task->priority === 'urgent' ? 'text-red-600' : ($task->priority === 'high' ? 'text-[#F4511E]' : 'text-slate-500') }}">{{ $task->priority }}</span>
                            </div>
                            <a href="{{ route('admin.projects.show', $task->project_id) }}" class="block font-bold text-[#0B1F3A] hover:text-[#F4511E]">
                                {{ $task->title }}
                            </a>
                            <div class="text-[11px] text-slate-500">
                                {{ $task->project->project_code ?? '' }} &bull; {{ $task->assignee->name ?? 'Unassigned' }}
                            </div>
                            @if($task->due_date)
                                <div class="text-[11px] text-slate-500">Due: {{ $task->due_date->format('d M Y') }}</div>
                            @endif

                            @can('update', $task)
                                <form method="POST" action="{{ route('admin.projects.tasks.status', $task) }}" class="pt-2 border-t border-[#E8ECF3] flex items-center gap-1.5">
                                    @csrf
                                    <select name="status" class="flex-1 rounded-lg border border-[#E8ECF3] px-2 py-1 text-[11px] bg-white">
                                        @foreach(['todo' => 'To Do', 'in_progress' => 'In Progress', 'in_review' => 'In Review', 'completed' => 'Completed'] as $optKey => $optLabel)
                                            <option value="{{ $optKey }}" @selected($task->status === $optKey)>{{ $optLabel }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-[#0B1F3A] text-white text-[11px] font-bold hover:bg-[#F4511E]">Move</button>
                                </form>
                            @endcan
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 py-4 text-center">No tasks</p>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
