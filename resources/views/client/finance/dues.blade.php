@extends('layouts.client')

@section('title', 'Outstanding Dues')

@section('content')
@php
    $totalOutstanding = (float) $invoices->sum('balance_due');
    $overdueTotal = (float) $invoices->filter(fn ($i) => $i->isOverdue())->sum('balance_due');
    $upcomingTotal = max(0, $totalOutstanding - $overdueTotal);
    $curr = $invoices->first()?->currency ?? 'INR';
@endphp
<div class="space-y-6">
    <x-client.page-header eyebrow="Financial Summary" title="Outstanding Dues" subtitle="Review pending invoices, unpaid project milestones, and due service renewals." />

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <x-client.stat-card label="Total Outstanding" :value="$curr . ' ' . number_format($totalOutstanding, 2)" :tone="$totalOutstanding > 0 ? 'orange' : 'emerald'" />
        <x-client.stat-card label="Overdue Amount" :value="$curr . ' ' . number_format($overdueTotal, 2)" :tone="$overdueTotal > 0 ? 'rose' : 'emerald'" />
        <x-client.stat-card label="Upcoming Amount" :value="$curr . ' ' . number_format($upcomingTotal, 2)" tone="navy" />
    </div>

    @if($invoices->isEmpty() && $unpaidMilestones->isEmpty() && $dueRenewals->isEmpty() && ($scheduledRenewals ?? collect())->isEmpty())
        <x-client.empty-state title="No outstanding dues" message="You are completely caught up! All invoices, milestones, and renewals are settled." />
    @else
        @if($invoices->isNotEmpty())
            <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-xs">
                <div class="px-5 py-4 border-b border-[#E8ECF3]"><h2 class="text-sm font-extrabold text-[#0B1F3A]">Pending Invoices</h2></div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                            <tr>
                                <th class="px-4 py-3">Invoice</th>
                                <th class="px-4 py-3">Project / Title</th>
                                <th class="px-4 py-3">Due Date</th>
                                <th class="px-4 py-3">Balance Due</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E8ECF3]">
                            @foreach($invoices as $inv)
                                <tr>
                                    <td class="px-4 py-3 font-mono font-bold"><a href="{{ route('client.invoices.show', $inv) }}" class="hover:underline">{{ $inv->invoice_number }}</a></td>
                                    <td class="px-4 py-3 font-semibold">{{ $inv->project?->title ?? $inv->title }}</td>
                                    <td class="px-4 py-3">{{ $inv->due_date?->format('d M Y') ?? '—' }}</td>
                                    <td class="px-4 py-3 font-extrabold text-[#F4511E]">{{ $inv->currency }} {{ number_format((float) $inv->balance_due, 2) }}</td>
                                    <td class="px-4 py-3"><x-client.status-badge :status="$inv->isOverdue() ? 'overdue' : $inv->status" /></td>
                                    <td class="px-4 py-3 text-right">
                                        <a href="{{ route('client.pay.invoice.preview', $inv) }}" class="px-3 py-1.5 rounded-lg bg-[#F4511E] text-white font-bold hover:bg-[#d94315]">Pay Now</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if($unpaidMilestones->isNotEmpty())
            <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-xs">
                <div class="px-5 py-4 border-b border-[#E8ECF3]"><h2 class="text-sm font-extrabold text-[#0B1F3A]">Unpaid Project Milestones</h2></div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                            <tr>
                                <th class="px-4 py-3">Milestone</th>
                                <th class="px-4 py-3">Project</th>
                                <th class="px-4 py-3">Due Date</th>
                                <th class="px-4 py-3">Amount</th>
                                <th class="px-4 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E8ECF3]">
                            @foreach($unpaidMilestones as $ms)
                                @php $amt = $billingService->resolveMilestoneAmount($ms); @endphp
                                <tr>
                                    <td class="px-4 py-3 font-bold">{{ $ms->title }}</td>
                                    <td class="px-4 py-3">{{ $ms->project?->title }}</td>
                                    <td class="px-4 py-3">{{ $ms->due_date?->format('d M Y') ?? '—' }}</td>
                                    <td class="px-4 py-3 font-extrabold text-[#F4511E]">{{ $ms->project?->currency ?? 'INR' }} {{ number_format($amt, 2) }}</td>
                                    <td class="px-4 py-3 text-right">
                                        @if($amt > 0)
                                            <form method="POST" action="{{ route('client.pay.milestone.initiate', $ms) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#F4511E] text-white font-bold hover:bg-[#d94315] cursor-pointer">Pay Now</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if($dueRenewals->isNotEmpty())
            <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-xs">
                <div class="px-5 py-4 border-b border-[#E8ECF3]"><h2 class="text-sm font-extrabold text-[#0B1F3A]">Due Service Renewals</h2></div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                            <tr>
                                <th class="px-4 py-3">Service</th>
                                <th class="px-4 py-3">Category</th>
                                <th class="px-4 py-3">Due Date</th>
                                <th class="px-4 py-3">Amount</th>
                                <th class="px-4 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E8ECF3]">
                            @foreach($dueRenewals as $ren)
                                <tr>
                                    <td class="px-4 py-3 font-bold">{{ $ren->service_name }}</td>
                                    <td class="px-4 py-3 uppercase">{{ str_replace('_', ' ', $ren->service_category) }}</td>
                                    <td class="px-4 py-3">{{ $ren->due_date?->format('d M Y') ?? '—' }}</td>
                                    <td class="px-4 py-3 font-extrabold text-[#F4511E]">{{ $ren->currency }} {{ number_format((float) $ren->amount, 2) }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <form method="POST" action="{{ route('client.pay.renewal.initiate', $ren) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#F4511E] text-white font-bold hover:bg-[#d94315] cursor-pointer">Pay Now</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @endif
</div>
@endsection
