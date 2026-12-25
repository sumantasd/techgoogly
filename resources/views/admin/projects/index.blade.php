@extends('admin.layouts.app')

@section('title', 'Projects')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Projects</h1>
            <p class="text-sm text-slate-500">Track client delivery, milestones, tasks, and timelines.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.projects.kanban') }}" class="px-4 py-2.5 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Kanban Board</a>
            @if(auth()->user()->hasPermission('projects.create'))
                <a href="{{ route('admin.projects.create') }}" class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-sm">+ Create Project</a>
            @endif
        </div>
    </div>

    <form method="GET" class="bg-white rounded-2xl border border-[#E8ECF3] p-4 grid grid-cols-1 sm:grid-cols-4 gap-3 shadow-sm">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search code, title, customer..." class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
        <select name="status" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs bg-white">
            <option value="">All Statuses</option>
            @foreach(['planning' => 'Planning', 'in_progress' => 'In Progress', 'on_hold' => 'On Hold', 'review' => 'In Review', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $k => $v)
                <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
            @endforeach
        </select>
        <select name="project_type" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs bg-white">
            <option value="">All Types</option>
            @foreach(['web_development' => 'Website / Web App', 'mobile_app' => 'Mobile App', 'ai_automation' => 'AI & Automation', 'erp_crm' => 'CRM / ERP', 'seo_marketing' => 'SEO & Growth', 'custom_software' => 'Custom Software'] as $k => $v)
                <option value="{{ $k }}" @selected(request('project_type') === $k)>{{ $v }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">Filter</button>
            <a href="{{ route('admin.projects.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] text-xs font-bold text-slate-600">Reset</a>
        </div>
    </form>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                    <tr>
                        <th class="px-4 py-3">Project</th>
                        <th class="px-4 py-3">Customer &amp; PM</th>
                        <th class="px-4 py-3">Timeline</th>
                        <th class="px-4 py-3">Progress</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($projects as $project)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3">
                                <div class="font-mono text-[11px] text-slate-400">{{ $project->project_code }}</div>
                                <div class="font-bold text-[#0B1F3A]">{{ $project->title }}</div>
                                <div class="text-[11px] text-slate-500">{{ $project->tasks_count }} tasks &bull; {{ $project->milestones_count }} milestones</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-[#0B1F3A]">{{ $project->customer->company_name ?? $project->customer->contact_name ?? '—' }}</div>
                                <div class="text-slate-500">PM: {{ $project->projectManager->name ?? 'Unassigned' }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div>Start: {{ $project->start_date?->format('d M Y') ?: '—' }}</div>
                                <div class="{{ $project->isDelayed() ? 'text-red-600 font-bold' : 'text-slate-500' }}">
                                    Target: {{ $project->target_end_date?->format('d M Y') ?: '—' }}
                                    @if($project->isDelayed()) (Delayed) @endif
                                </div>
                            </td>
                            <td class="px-4 py-3 w-36">
                                <div class="font-bold text-[#F4511E] mb-1">{{ $project->progress_percent }}%</div>
                                <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-[#F4511E]" style="width: {{ $project->progress_percent }}%"></div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-slate-100 text-[#0B1F3A]">
                                    {{ str_replace('_', ' ', $project->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('admin.projects.show', $project) }}" class="text-[#F4511E] font-bold hover:underline">Open</a>
                                @can('update', $project)
                                    <a href="{{ route('admin.projects.edit', $project) }}" class="text-[#0B1F3A] font-bold hover:underline">Edit</a>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-400">No projects found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($projects->hasPages())
            <div class="p-4 border-t border-[#E8ECF3]">{{ $projects->links() }}</div>
        @endif
    </div>
</div>
@endsection
