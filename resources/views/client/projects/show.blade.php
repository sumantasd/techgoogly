@extends('layouts.client')

@section('title', $project->title)

@section('content')
<div class="space-y-6">
    <x-client.page-header :eyebrow="$project->project_code . ' • ' . ($project->service?->title ?? 'Project')" :title="$project->title" :subtitle="'Progress: ' . (int) $project->progress_percent . '%'">
        <x-slot:actions>
            <x-client.status-badge :status="$project->status" />
            <a href="{{ route('client.projects.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">All Projects</a>
        </x-slot:actions>
    </x-client.page-header>

    <!-- Overview & Progress -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-[#0B1F3A]">Overview &amp; Scope</h2>
            @if($project->description)
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $project->description }}</p>
            @endif
            @if($project->requirements)
                <div class="p-4 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3]">
                    <div class="text-[11px] font-bold uppercase text-slate-400 mb-1">Scope of Work</div>
                    <p class="text-xs text-slate-600 whitespace-pre-line">{{ $project->requirements }}</p>
                </div>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4 text-xs">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-[#0B1F3A]">Project Progress</h2>
            <div>
                <div class="flex justify-between font-bold mb-1">
                    <span class="text-slate-500">Completion</span>
                    <span class="text-[#F4511E]">{{ (int) $project->progress_percent }}%</span>
                </div>
                <div class="w-full h-2.5 rounded-full bg-[#F5F6FC] overflow-hidden">
                    <div class="h-full bg-[#F4511E] rounded-full" style="width: {{ min(100, max(0, (int) $project->progress_percent)) }}%"></div>
                </div>
            </div>
            <div class="space-y-2 pt-2 border-t border-[#E8ECF3]">
                <div class="flex justify-between"><span class="text-slate-400">Start Date</span><span class="font-bold">{{ $project->start_date?->format('d M Y') ?? '—' }}</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Expected Completion</span><span class="font-bold">{{ $project->target_end_date?->format('d M Y') ?? '—' }}</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Project Manager</span><span class="font-bold">{{ $project->projectManager?->name ?? '—' }}</span></div>
                @if($project->quotation)
                    <div class="flex justify-between"><span class="text-slate-400">Source Quotation</span><span class="font-mono font-bold">{{ $project->quotation->quotation_number }}</span></div>
                @endif
            </div>
        </div>
    </div>

    <!-- Payment Schedule & Milestones -->
    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-xs">
        <div class="px-5 sm:px-6 py-4 border-b border-[#E8ECF3] flex items-center justify-between">
            <h2 class="text-sm font-extrabold text-[#0B1F3A]">Payment Schedule &amp; Milestones</h2>
            <span class="text-xs text-slate-400">{{ $project->milestones->count() }} milestone(s)</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                    <tr>
                        <th class="px-4 py-3">Milestone</th>
                        <th class="px-4 py-3">Due Date</th>
                        <th class="px-4 py-3">Amount</th>
                        <th class="px-4 py-3">Invoice</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($project->milestones as $ms)
                        @php $amt = $ms->billing_type ? $billingService->resolveMilestoneAmount($ms) : 0; @endphp
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-bold text-[#0B1F3A]">{{ $ms->title }}</div>
                                @if($ms->description)
                                    <div class="text-[11px] text-slate-400">{{ $ms->description }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $ms->due_date?->format('d M Y') ?? '—' }}</td>
                            <td class="px-4 py-3 font-bold">{{ $amt > 0 ? (($project->currency ?: 'INR') . ' ' . number_format($amt, 2)) : '—' }}</td>
                            <td class="px-4 py-3 font-mono">{{ $ms->invoice?->invoice_number ?? '—' }}</td>
                            <td class="px-4 py-3"><x-client.status-badge :status="$ms->billing_type ? $ms->payment_status : $ms->status" /></td>
                            <td class="px-4 py-3 text-right">
                                @if($ms->billing_type && $ms->payment_status !== 'paid' && $ms->payment_status !== 'waived' && $amt > 0)
                                    <form method="POST" action="{{ route('client.pay.milestone.initiate', $ms) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#F4511E] text-white font-bold hover:bg-[#d94315] cursor-pointer">Pay Now</button>
                                    </form>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-6 text-center text-slate-400">No client-visible milestones yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Invoices & Payments + Customer-Visible Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-3 text-xs">
            <h2 class="text-sm font-extrabold text-[#0B1F3A] border-b border-[#E8ECF3] pb-2">Project Invoices &amp; Payments</h2>
            @forelse($projectInvoices as $inv)
                <div class="flex items-center justify-between py-2 border-b border-[#E8ECF3] last:border-0">
                    <div>
                        <a href="{{ route('client.invoices.show', $inv) }}" class="font-mono font-bold text-[#0B1F3A] hover:text-[#F4511E]">{{ $inv->invoice_number }}</a>
                        <div class="text-[11px] text-slate-400">Balance: {{ $inv->currency }} {{ number_format((float) $inv->balance_due, 2) }}</div>
                    </div>
                    <x-client.status-badge :status="$inv->status" />
                </div>
            @empty
                <p class="text-slate-400 py-4 text-center">No project invoices issued yet.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-3 text-xs">
            <h2 class="text-sm font-extrabold text-[#0B1F3A] border-b border-[#E8ECF3] pb-2">Project Activity</h2>
            @forelse($activities as $act)
                <div class="py-2 border-b border-[#E8ECF3] last:border-0">
                    <div class="font-semibold text-[#0B1F3A]">{{ $act->description }}</div>
                    <div class="text-[11px] text-slate-400">{{ $act->created_at?->diffForHumans() }}</div>
                </div>
            @empty
                <p class="text-slate-400 py-4 text-center">No project activity recorded yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
