@extends('admin.layouts.app')

@section('title', $project->title)

@section('content')
<div class="space-y-6" x-data="{ tab: 'overview' }">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="text-xs font-mono text-slate-400">{{ $project->project_code }} &bull; {{ strtoupper($project->project_type ?: 'Project') }}</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">{{ $project->title }}</h1>
            <p class="text-sm text-slate-500">
                Customer: <span class="font-semibold text-[#0B1F3A]">{{ $project->customer->company_name ?? $project->customer->contact_name ?? '—' }}</span>
                &bull; PM: <span class="font-semibold text-[#0B1F3A]">{{ $project->projectManager->name ?? 'Unassigned' }}</span>
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.projects.kanban', ['project_id' => $project->id]) }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Kanban</a>
            <a href="{{ route('admin.projects.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Back</a>
            @can('update', $project)
                <a href="{{ route('admin.projects.edit', $project) }}" class="px-4 py-2 rounded-xl bg-[#F4511E] text-white text-xs font-bold">Edit Project</a>
            @endcan
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <!-- Tabs -->
    <div class="flex flex-wrap gap-2 border-b border-[#E8ECF3] pb-2">
        @foreach(['overview' => 'Overview & Team', 'tasks' => 'Tasks (' . $project->tasks->count() . ')', 'milestones' => 'Milestones (' . $project->milestones->count() . ')', 'timeline' => 'Timeline', 'docs' => 'Documents & Notes'] as $tKey => $tLabel)
            <button type="button" @click="tab = '{{ $tKey }}'" :class="tab === '{{ $tKey }}' ? 'bg-[#0B1F3A] text-white' : 'bg-white text-slate-600 border border-[#E8ECF3]'" class="px-4 py-2 rounded-xl text-xs font-bold transition">
                {{ $tLabel }}
            </button>
        @endforeach
    </div>

    <!-- TAB: OVERVIEW -->
    <div x-show="tab === 'overview'" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4 shadow-sm text-xs">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Project Details &amp; Scope</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-4 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3]">
                <div><div class="text-slate-400">Status</div><div class="font-bold uppercase text-[#0B1F3A]">{{ str_replace('_', ' ', $project->status) }}</div></div>
                <div><div class="text-slate-400">Progress</div><div class="font-extrabold text-[#F4511E]">{{ $project->progress_percent }}%</div></div>
                <div><div class="text-slate-400">Start Date</div><div class="font-bold">{{ $project->start_date?->format('d M Y') ?: '—' }}</div></div>
                <div><div class="text-slate-400">Target Date</div><div class="font-bold {{ $project->isDelayed() ? 'text-red-600' : '' }}">{{ $project->target_end_date?->format('d M Y') ?: '—' }}</div></div>
            </div>
            @if(auth()->user()->can('viewInternalFinancials', $project) && $project->budget)
                <div><span class="text-slate-500">Budget:</span> <span class="font-bold text-[#0B1F3A]">{{ $project->currency }} {{ number_format((float) $project->budget, 2) }}</span></div>
            @endif
            @if($project->description)
                <div>
                    <div class="font-bold text-[#0B1F3A] mb-1">Description</div>
                    <p class="text-slate-600 whitespace-pre-line">{{ $project->description }}</p>
                </div>
            @endif
            @if($project->requirements)
                <div>
                    <div class="font-bold text-[#0B1F3A] mb-1">Requirements</div>
                    <p class="text-slate-600 whitespace-pre-line">{{ $project->requirements }}</p>
                </div>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4 shadow-sm text-xs">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Assigned Team</h2>
            @can('update', $project)
                <form method="POST" action="{{ route('admin.projects.assign-team', $project) }}" class="space-y-2 bg-[#F5F6FC] p-3 rounded-xl border border-[#E8ECF3]">
                    @csrf
                    <select name="user_id" required class="w-full rounded-lg border border-[#E8ECF3] px-2.5 py-1.5 text-xs bg-white">
                        @foreach($staffUsers as $s)
                            <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->role }})</option>
                        @endforeach
                    </select>
                    <div class="flex gap-2">
                        <select name="assignment_role" required class="flex-1 rounded-lg border border-[#E8ECF3] px-2.5 py-1.5 text-xs bg-white">
                            <option value="developer">Developer</option>
                            <option value="designer">Designer</option>
                            <option value="project_manager">Project Manager</option>
                            <option value="lead">Tech Lead</option>
                            <option value="qa">QA</option>
                        </select>
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#0B1F3A] text-white font-bold">Assign</button>
                    </div>
                </form>
            @endcan

            <div class="space-y-2">
                @forelse($project->assignments->where('is_active', true) as $assign)
                    <div class="p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] flex justify-between items-center">
                        <span class="font-bold text-[#0B1F3A]">{{ $assign->user->name ?? 'User' }}</span>
                        <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-white text-[#F4511E]">{{ str_replace('_', ' ', $assign->assignment_role) }}</span>
                    </div>
                @empty
                    <p class="text-slate-400">No team members assigned yet.</p>
                @endforelse
            </div>

            <h3 class="text-sm font-extrabold text-[#0B1F3A] pt-2 border-t border-[#E8ECF3]">Activity Timeline</h3>
            <div class="space-y-2 max-h-56 overflow-y-auto">
                @forelse($activities as $act)
                    <div class="border-b border-[#E8ECF3] pb-1.5">
                        <div class="font-semibold text-[#0B1F3A]">{{ $act->description }}</div>
                        <div class="text-[11px] text-slate-400">{{ $act->user->name ?? 'System' }} &bull; {{ $act->created_at?->diffForHumans() }}</div>
                    </div>
                @empty
                    <p class="text-slate-400">No activity recorded.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- TAB: TASKS -->
    <div x-show="tab === 'tasks'" class="space-y-6">
        @can('update', $project)
            <form method="POST" action="{{ route('admin.projects.tasks.store', $project) }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 grid grid-cols-1 sm:grid-cols-4 gap-3 shadow-sm">
                @csrf
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Task Title *</label>
                    <input type="text" name="title" required placeholder="e.g. Build REST API endpoint" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Assignee</label>
                    <select name="assigned_to_user_id" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs bg-white">
                        <option value="">-- Unassigned --</option>
                        @foreach($staffUsers as $s)
                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Priority</label>
                    <select name="priority" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs bg-white">
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                        <option value="urgent">Urgent</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Milestone</label>
                    <select name="milestone_id" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs bg-white">
                        <option value="">-- None --</option>
                        @foreach($project->milestones as $ms)
                            <option value="{{ $ms->id }}">{{ $ms->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Depends On</label>
                    <select name="depends_on_task_id" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs bg-white">
                        <option value="">-- No dependency --</option>
                        @foreach($project->tasks as $t)
                            <option value="{{ $t->id }}">{{ $t->task_code }} — {{ $t->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Due Date</label>
                    <input type="date" name="due_date" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                </div>
                <div class="flex items-end gap-2">
                    <input type="number" step="0.5" min="0" name="estimated_hours" placeholder="Est. hrs" class="w-24 rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                    <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[#F4511E] text-white text-xs font-bold">+ Add Task</button>
                </div>
            </form>
        @endcan

        <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-sm">
            <div class="divide-y divide-[#E8ECF3]">
                @forelse($project->tasks as $task)
                    <div class="p-5 space-y-3 text-xs">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <span class="font-mono text-[11px] text-slate-400">{{ $task->task_code }}</span>
                                <span class="font-bold text-sm text-[#0B1F3A] ml-1">{{ $task->title }}</span>
                                @if($task->dependsOn)
                                    <span class="ml-2 text-[10px] px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 font-bold">Depends on {{ $task->dependsOn->task_code }}</span>
                                @endif
                                <div class="text-slate-500 mt-0.5">
                                    Assignee: {{ $task->assignee->name ?? 'Unassigned' }}
                                    &bull; Priority: <span class="uppercase font-bold">{{ $task->priority }}</span>
                                    &bull; Est/Actual: {{ $task->estimated_hours ?? '0' }}h / {{ $task->actual_hours ?? '0' }}h
                                    @if($task->due_date) &bull; Due: {{ $task->due_date->format('d M Y') }} @endif
                                </div>
                            </div>
                            @can('update', $task)
                                <form method="POST" action="{{ route('admin.projects.tasks.status', $task) }}" class="flex items-center gap-2">
                                    @csrf
                                    <input type="number" step="0.5" min="0" name="actual_hours" value="{{ $task->actual_hours }}" placeholder="Hrs" class="w-16 rounded-lg border border-[#E8ECF3] px-2 py-1 text-xs">
                                    <select name="status" class="rounded-lg border border-[#E8ECF3] px-2.5 py-1 text-xs bg-white">
                                        @foreach(['todo' => 'To Do', 'in_progress' => 'In Progress', 'in_review' => 'In Review', 'completed' => 'Completed'] as $k => $v)
                                            <option value="{{ $k }}" @selected($task->status === $k)>{{ $v }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="px-3 py-1 rounded-lg bg-[#0B1F3A] text-white font-bold hover:bg-[#F4511E]">Update</button>
                                </form>
                            @endcan
                        </div>

                        <!-- Task Comments -->
                        <div class="pl-4 border-l-2 border-[#E8ECF3] space-y-2">
                            @foreach($task->comments as $comment)
                                <div class="text-[11px] text-slate-600">
                                    <span class="font-bold text-[#0B1F3A]">{{ $comment->author->name ?? 'User' }}:</span> {{ $comment->comment }}
                                    <span class="text-slate-400">({{ $comment->created_at?->diffForHumans() }})</span>
                                </div>
                            @endforeach
                            @can('view', $task)
                                <form method="POST" action="{{ route('admin.projects.tasks.comments', $task) }}" class="flex gap-2">
                                    @csrf
                                    <input type="text" name="comment" required placeholder="Add task comment..." class="flex-1 rounded-lg border border-[#E8ECF3] px-2.5 py-1 text-[11px]">
                                    <button type="submit" class="px-3 py-1 rounded-lg border border-[#E8ECF3] bg-[#F5F6FC] text-[11px] font-bold text-[#0B1F3A]">Comment</button>
                                </form>
                            @endcan
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-slate-400">No tasks created for this project yet.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- TAB: MILESTONES -->
    <div x-show="tab === 'milestones'" class="space-y-6">
        @can('update', $project)
            <form method="POST" action="{{ route('admin.projects.milestones.store', $project) }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 grid grid-cols-1 sm:grid-cols-4 gap-3 shadow-sm">
                @csrf
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Milestone Title *</label>
                    <input type="text" name="title" required placeholder="e.g. Phase 1 MVP Delivery" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Due Date</label>
                    <input type="date" name="due_date" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Status</label>
                    <select name="status" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs bg-white">
                        <option value="pending">Pending</option>
                        <option value="in_progress">In Progress</option>
                        <option value="completed">Completed</option>
                        <option value="delayed">Delayed</option>
                    </select>
                </div>
                <div class="sm:col-span-3">
                    <input type="text" name="deliverables" placeholder="Deliverables summary..." class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                </div>
                <div class="flex items-center justify-between gap-2">
                    <label class="inline-flex items-center gap-1 text-[11px] font-semibold"><input type="checkbox" name="is_client_visible" value="1" checked> Client visible</label>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#F4511E] text-white text-xs font-bold">+ Add Milestone</button>
                </div>
            </form>
        @endcan

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($project->milestones as $ms)
                <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 space-y-3 text-xs shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="font-bold text-sm text-[#0B1F3A]">{{ $ms->title }}</div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-[#F5F6FC] text-[#F4511E]">{{ $ms->completion_percent }}% &bull; {{ str_replace('_', ' ', $ms->status) }}</span>
                    </div>
                    @if($ms->deliverables)
                        <p class="text-slate-600">{{ $ms->deliverables }}</p>
                    @endif
                    <div class="text-[11px] text-slate-400">Due: {{ $ms->due_date?->format('d M Y') ?: 'TBD' }} &bull; {{ $ms->is_client_visible ? 'Visible to Client' : 'Internal Only' }}</div>
                </div>
            @empty
                <div class="md:col-span-2 bg-white rounded-2xl border border-[#E8ECF3] p-8 text-center text-xs text-slate-400">No milestones added yet.</div>
            @endforelse
        </div>
    </div>

    <!-- TAB: TIMELINE -->
    <div x-show="tab === 'timeline'" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4 shadow-sm">
        <h2 class="text-base font-extrabold text-[#0B1F3A]">Project Milestone &amp; Delivery Timeline</h2>
        <div class="space-y-4 border-l-2 border-[#F4511E] pl-5 ml-2">
            @forelse($project->milestones as $ms)
                <div class="relative">
                    <div class="w-3 h-3 rounded-full bg-[#F4511E] absolute -left-[27px] top-1"></div>
                    <div class="text-xs font-bold text-[#0B1F3A]">{{ $ms->title }} <span class="text-slate-400 font-normal">&mdash; {{ $ms->due_date?->format('d M Y') ?: 'No due date' }}</span></div>
                    <div class="text-[11px] text-slate-500">Status: {{ str_replace('_', ' ', $ms->status) }} ({{ $ms->completion_percent }}%)</div>
                </div>
            @empty
                <p class="text-xs text-slate-400">Add milestones to populate the project delivery timeline.</p>
            @endforelse
        </div>
    </div>

    <!-- TAB: DOCUMENTS & NOTES -->
    <div x-show="tab === 'docs'">
        @include('admin.partials.notes-and-documents', [
            'record' => $project,
            'type' => 'project',
            'canEdit' => auth()->user()->can('update', $project),
        ])
    </div>
</div>
@endsection
