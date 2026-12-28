@extends('layouts.client')

@section('title', 'Project Milestones')

@section('content')
<div class="space-y-6">
    <x-client.page-header eyebrow="Milestone Billing" title="Project Milestones" subtitle="Project-wise payment schedules, completion progress, and online milestone settlement." />

    @if($projects->isEmpty())
        <x-client.empty-state title="No billable project milestones" message="Scheduled project payment milestones will appear here once your project schedule is configured." />
    @else
        <div class="space-y-6">
            @foreach($projects as $proj)
                @php
                    $totalBudget = (float) ($proj->budget ?? 0);
                    $paidTotal = (float) $proj->milestones->sum(function ($m) use ($billingService) {
                        if ($m->invoice) {
                            return (float) $m->invoice->paid_amount;
                        }
                        return $m->payment_status === 'paid' ? $billingService->resolveMilestoneAmount($m) : 0.0;
                    });
                    $remaining = max(0, $totalBudget - $paidTotal);
                    $paidCount = $proj->milestones->where('payment_status', 'paid')->count();
                    $totalCount = $proj->milestones->count();
                    $curr = $proj->currency ?: 'INR';
                @endphp
                <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-xs">
                    <div class="p-5 sm:p-6 border-b border-[#E8ECF3] bg-[#F5F6FC]/60 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-mono font-bold text-slate-400">{{ $proj->project_code }}</span>
                                <x-client.status-badge :status="$proj->status" />
                            </div>
                            <h2 class="text-lg font-extrabold text-[#0B1F3A]">{{ $proj->title }}</h2>
                            <div class="text-xs text-slate-500">
                                Overall Progress: <strong class="text-[#0B1F3A]">{{ (int) $proj->progress_percent }}%</strong>
                                &bull; Milestones Paid: <strong class="text-[#0B1F3A]">{{ $paidCount }}/{{ $totalCount }}</strong>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-4 text-xs">
                            <div><span class="text-slate-400 block">Project Budget</span><strong class="text-[#0B1F3A]">{{ $curr }} {{ number_format($totalBudget, 2) }}</strong></div>
                            <div><span class="text-slate-400 block">Total Paid</span><strong class="text-emerald-700">{{ $curr }} {{ number_format($paidTotal, 2) }}</strong></div>
                            <div><span class="text-slate-400 block">Remaining</span><strong class="text-[#F4511E]">{{ $curr }} {{ number_format($remaining, 2) }}</strong></div>
                            <a href="{{ route('client.projects.show', $proj) }}" class="px-3.5 py-2 rounded-xl bg-[#0B1F3A] text-white font-bold hover:bg-[#132f57]">Project Details</a>
                        </div>
                    </div>

                    <div class="divide-y divide-[#E8ECF3]">
                        @foreach($proj->milestones as $ms)
                            @php $amt = $billingService->resolveMilestoneAmount($ms); @endphp
                            <div class="p-4 sm:px-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                                <div class="space-y-0.5 min-w-0">
                                    <div class="font-bold text-sm text-[#0B1F3A]">{{ $ms->title }}</div>
                                    @if($ms->description)
                                        <div class="text-slate-500">{{ $ms->description }}</div>
                                    @endif
                                    <div class="text-[11px] text-slate-400">
                                        @if($ms->billing_type === 'percentage')
                                            {{ number_format((float) $ms->billing_percentage, 2) }}% of budget &bull;
                                        @else
                                            Fixed Amount &bull;
                                        @endif
                                        Due: {{ $ms->due_date?->format('d M Y') ?? '—' }}
                                        @if($ms->invoice)
                                            &bull; Invoice: <span class="font-mono font-semibold text-[#0B1F3A]">{{ $ms->invoice->invoice_number }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 shrink-0">
                                    <div class="text-right">
                                        <div class="font-extrabold text-sm text-[#0B1F3A]">{{ $curr }} {{ number_format($ms->invoice ? (float) $ms->invoice->balance_due : $amt, 2) }}</div>
                                        <x-client.status-badge :status="$ms->invoice && (float) $ms->invoice->paid_amount > 0 && (float) $ms->invoice->balance_due > 0 ? 'partially_paid' : $ms->payment_status" />
                                    </div>
                                    @if($ms->payment_status !== 'paid' && $ms->payment_status !== 'waived' && $amt > 0)
                                        @if($ms->invoice && (float) $ms->invoice->balance_due > 0)
                                            <a href="{{ route('client.pay.invoice.preview', $ms->invoice) }}" class="px-4 py-2 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white font-extrabold">
                                                {{ (float) $ms->invoice->paid_amount > 0 ? 'Pay Remaining' : 'Pay Now' }}
                                            </a>
                                        @else
                                            <form method="POST" action="{{ route('client.pay.milestone.initiate', $ms) }}">
                                                @csrf
                                                <button type="submit" class="px-4 py-2 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white font-extrabold cursor-pointer">
                                                    Pay Now
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
        {{ $projects->links() }}
    @endif
</div>
@endsection
