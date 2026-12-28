@extends('layouts.partner')

@section('title', 'Partner Projects')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">Delivery Tracking</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] mt-0.5">
                @if(request('status') === 'completed') Completed Projects
                @elseif(request('status') === 'in_progress') Active Projects
                @else Assigned Projects
                @endif
            </h1>
            <p class="text-sm text-slate-500">Monitor delivery status, timelines, and milestone completion for your referred customers.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('partner.milestones.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A] hover:border-[#0B1F3A] transition">Milestones</a>
            <a href="{{ route('partner.projects.progress') }}" class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold hover:bg-[#F4511E] transition">Progress View</a>
        </div>
    </div>

    <!-- Filters -->
    <form method="GET" action="{{ route('partner.projects.index') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-4 shadow-xs grid grid-cols-1 sm:grid-cols-3 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search project code or title..." class="rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#0B1F3A] focus:outline-none">
        <select name="status" class="rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm bg-white focus:border-[#0B1F3A] focus:outline-none">
            <option value="">All Statuses</option>
            @foreach(['planning' => 'Planning', 'in_progress' => 'In Progress', 'on_hold' => 'On Hold', 'review' => 'In Review', 'completed' => 'Completed'] as $k => $label)
                <option value="{{ $k }}" @selected(request('status') === $k)>{{ $label }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-[#0B1F3A] hover:bg-[#F4511E] text-white text-xs font-bold px-4 py-2.5 transition cursor-pointer">Apply Filter</button>
            <a href="{{ route('partner.projects.index') }}" class="rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-xs font-bold text-slate-600 flex items-center">Reset</a>
        </div>
    </form>

    @if($projects->isEmpty())
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-12 text-center shadow-xs">
            <p class="text-sm font-bold text-[#0B1F3A]">No projects found</p>
            <p class="text-xs text-slate-500 mt-1">Projects linked to your referred customers will appear here.</p>
        </div>
    @else
        <!-- Mobile Cards -->
        <div class="md:hidden space-y-3">
            @foreach($projects as $proj)
                <a href="{{ route('partner.projects.show', $proj) }}" class="block bg-white rounded-2xl border border-[#E8ECF3] p-4 space-y-3 shadow-xs">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-mono text-slate-400">{{ $proj->project_code }}</p>
                            <p class="font-extrabold text-sm text-[#0B1F3A] truncate">{{ $proj->title }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ $proj->customer?->company_name ?: $proj->customer?->contact_name }}</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase {{ $proj->status === 'completed' ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-700' }} shrink-0">{{ str_replace('_', ' ', $proj->status) }}</span>
                    </div>
                    <div class="space-y-1">
                        <div class="flex justify-between text-[11px] font-semibold text-slate-500">
                            <span>Completion</span>
                            <span class="font-bold text-[#F4511E]">{{ (int) $proj->progress_percent }}%</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-[#F5F6FC] overflow-hidden">
                            <div class="h-full bg-[#F4511E] rounded-full" style="width: {{ min(100, max(0, (int) $proj->progress_percent)) }}%"></div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- Desktop Table -->
        <div class="hidden md:block bg-white rounded-2xl border border-[#E8ECF3] shadow-xs overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#E8ECF3] bg-[#F5F6FC] text-[11px] font-extrabold uppercase tracking-wider text-slate-600">
                        <th class="px-5 py-3.5">Project</th>
                        <th class="px-5 py-3.5">Customer</th>
                        <th class="px-5 py-3.5">Target Delivery</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Progress</th>
                        <th class="px-5 py-3.5 text-right">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3] text-sm">
                    @foreach($projects as $proj)
                        <tr class="hover:bg-[#F5F6FC]/60 transition">
                            <td class="px-5 py-3.5">
                                <div class="text-[11px] font-mono text-slate-400">{{ $proj->project_code }}</div>
                                <div class="font-bold text-[#0B1F3A]">{{ $proj->title }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-xs font-semibold text-slate-600">{{ $proj->customer?->company_name ?: $proj->customer?->contact_name }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-500">{{ $proj->target_end_date?->format('d M Y') ?? 'TBD' }}</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold capitalize {{ $proj->status === 'completed' ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-700' }}">
                                    {{ str_replace('_', ' ', $proj->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 w-44">
                                <div class="flex items-center gap-2">
                                    <div class="flex-1 h-2 rounded-full bg-[#F5F6FC] overflow-hidden">
                                        <div class="h-full bg-[#F4511E] rounded-full" style="width: {{ min(100, max(0, (int) $proj->progress_percent)) }}%"></div>
                                    </div>
                                    <span class="text-xs font-extrabold text-[#0B1F3A] w-9 text-right">{{ (int) $proj->progress_percent }}%</span>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('partner.projects.show', $proj) }}" class="px-3.5 py-1.5 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold hover:bg-[#F4511E] transition">Open</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div>{{ $projects->links() }}</div>
</div>
@endsection
