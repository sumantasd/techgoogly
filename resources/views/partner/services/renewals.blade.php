@extends('layouts.partner')

@section('title', 'Service Renewals')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">Renewal Tracker</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] mt-0.5">
                @if($filter === 'upcoming') Upcoming Renewals
                @elseif($filter === 'overdue') Overdue Renewals
                @elseif($filter === 'history') Renewal History
                @else All Customer Renewals
                @endif
            </h1>
            <p class="text-sm text-slate-500">Track upcoming, overdue, and completed customer service renewals.</p>
        </div>
        <div class="flex flex-wrap gap-2 text-xs font-bold">
            @foreach(['all' => 'All', 'upcoming' => 'Upcoming', 'overdue' => 'Overdue', 'history' => 'History'] as $fKey => $fLabel)
                <a href="{{ route('partner.services.renewals', ['filter' => $fKey]) }}"
                   class="px-3.5 py-2 rounded-xl border transition {{ $filter === $fKey ? 'bg-[#0B1F3A] text-white border-[#0B1F3A]' : 'bg-white text-slate-600 border-[#E8ECF3] hover:border-[#0B1F3A]' }}">
                    {{ $fLabel }}
                </a>
            @endforeach
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    @if($renewals->isEmpty() && ($scheduledRenewals ?? collect())->isEmpty())
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-12 text-center shadow-xs">
            <p class="text-sm font-bold text-[#0B1F3A]">No renewal records found for this filter</p>
            <p class="text-xs text-slate-500 mt-1">Eligible renewals appear 60 days before service expiry.</p>
        </div>
    @else
        @if($renewals->isNotEmpty())
        <!-- Mobile Cards -->
        <div class="md:hidden space-y-3">
            @foreach($renewals as $r)
                <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4 space-y-2.5 shadow-xs text-xs">
                    @php
                        $inv = $r->invoice;
                        $rem = $inv ? (float) $inv->balance_due : (float) $r->amount;
                        $isPaid = $r->payment_status === 'paid' || $r->status === 'renewed' || ($inv && ($inv->status === 'paid' || $rem <= 0));
                        $elig = $r->renewable ? $lifecycle->renewalEligibility($r->renewable) : ['is_eligible' => true, 'renewal_available_from' => null, 'days_until_window' => 0];
                        $isEligible = (bool) ($elig['is_eligible'] ?? true);
                        $hasPendingTxn = $inv && $inv->gatewayTransactions->contains(fn ($t) => $t->status === 'pending' && $t->gateway_order_id && (!$t->expires_at || $t->expires_at->isFuture()));
                        $statusText = match (true) {
                            $isPaid => 'Paid / Renewed',
                            !$isEligible => 'Renewal Not Yet Open',
                            $r->due_date && $r->due_date->isPast() => 'Overdue',
                            $inv && (float) $inv->paid_amount > 0 => 'Partially Paid',
                            $hasPendingTxn => 'Payment Pending',
                            default => 'Renewal Available',
                        };
                        $statusClass = match (true) {
                            $isPaid => 'bg-emerald-50 text-emerald-700',
                            !$isEligible => 'bg-slate-100 text-slate-600',
                            $r->due_date && $r->due_date->isPast() => 'bg-rose-50 text-rose-700',
                            default => 'bg-amber-50 text-amber-700',
                        };
                    @endphp
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="font-mono text-[11px] text-slate-400">{{ $r->renewal_number }} @if($inv) &bull; {{ $inv->invoice_number }} @endif</p>
                            <p class="font-extrabold text-sm text-[#0B1F3A] truncate">{{ $r->service_name ?? ucfirst(str_replace('_', ' ', (string) $r->service_category)) }}</p>
                            <p class="text-slate-500 truncate">{{ $r->customer?->company_name ?: $r->customer?->contact_name }}</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg font-bold shrink-0 {{ $statusClass }}">{{ $statusText }}</span>
                    </div>
                    <div class="flex items-center justify-between pt-2 border-t border-[#E8ECF3]">
                        <span>Due: <strong>{{ $r->due_date?->format('d M Y') ?? '—' }}</strong></span>
                        <span class="font-extrabold text-[#0B1F3A]">₹{{ number_format($isPaid ? (float) $r->amount : $rem, 2) }}</span>
                    </div>
                    @if(!$isPaid && $rem > 0 && $isEligible)
                        <form method="POST" action="{{ route('partner.renewals.pay', $r) }}">
                            @csrf
                            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#F4511E] text-white font-bold cursor-pointer">
                                {{ ($inv && (float) $inv->paid_amount > 0) ? 'Pay Remaining' : 'Pay Renewal' }}
                            </button>
                        </form>
                    @elseif(!$isPaid && !$isEligible && !empty($elig['renewal_available_from']))
                        <div class="text-center w-full py-2 rounded-xl bg-slate-100 text-slate-600 font-semibold">
                            Renewal opens {{ $elig['renewal_available_from']->format('d M Y') }}
                        </div>
                    @elseif($inv)
                        <a href="{{ route('partner.invoices.show', $inv) }}" class="block text-center w-full py-2 rounded-xl border border-[#E8ECF3] text-[#0B1F3A] font-bold">View Invoice</a>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Desktop Table -->
        <div class="hidden md:block bg-white rounded-2xl border border-[#E8ECF3] shadow-xs overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="border-b border-[#E8ECF3] bg-[#F5F6FC] text-[11px] font-extrabold uppercase tracking-wider text-slate-600">
                        <th class="px-5 py-3.5">Renewal #</th>
                        <th class="px-5 py-3.5">Customer &amp; Service</th>
                        <th class="px-5 py-3.5">Expiry / Window</th>
                        <th class="px-5 py-3.5">Amount</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @foreach($renewals as $r)
                        @php
                            $inv = $r->invoice;
                            $rem = $inv ? (float) $inv->balance_due : (float) $r->amount;
                            $isPaid = $r->payment_status === 'paid' || $r->status === 'renewed' || ($inv && ($inv->status === 'paid' || $rem <= 0));
                            $elig = $r->renewable ? $lifecycle->renewalEligibility($r->renewable) : ['is_eligible' => true, 'renewal_available_from' => null, 'days_until_window' => 0];
                            $isEligible = (bool) ($elig['is_eligible'] ?? true);
                            $hasPendingTxn = $inv && $inv->gatewayTransactions->contains(fn ($t) => $t->status === 'pending' && $t->gateway_order_id && (!$t->expires_at || $t->expires_at->isFuture()));
                            $statusText = match (true) {
                                $isPaid => 'Paid / Renewed',
                                !$isEligible => 'Renewal Not Yet Open',
                                $r->due_date && $r->due_date->isPast() => 'Overdue',
                                $inv && (float) $inv->paid_amount > 0 => 'Partially Paid',
                                $hasPendingTxn => 'Payment Pending',
                                default => 'Renewal Available',
                            };
                            $statusClass = match (true) {
                                $isPaid => 'bg-emerald-50 text-emerald-700',
                                !$isEligible => 'bg-slate-100 text-slate-600',
                                $r->due_date && $r->due_date->isPast() => 'bg-rose-50 text-rose-700',
                                default => 'bg-amber-50 text-amber-700',
                            };
                        @endphp
                        <tr class="hover:bg-[#F5F6FC]/60 transition">
                            <td class="px-5 py-3.5 text-xs">
                                <div class="font-mono font-bold text-[#0B1F3A]">{{ $r->renewal_number }}</div>
                                @if($inv)
                                    <a href="{{ route('partner.invoices.show', $inv) }}" class="font-mono text-[11px] text-[#F4511E] hover:underline">{{ $inv->invoice_number }}</a>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-xs">
                                <p class="font-bold text-[#0B1F3A]">{{ $r->service_name ?? ucfirst(str_replace('_', ' ', (string) $r->service_category)) }}</p>
                                <p class="text-slate-500">{{ $r->customer?->company_name ?: $r->customer?->contact_name }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs">
                                <div>{{ $r->due_date?->format('d M Y') ?? '—' }}</div>
                                @if(!$isPaid && !empty($elig['renewal_available_from']))
                                    <div class="text-[11px] text-slate-400">Opens {{ $elig['renewal_available_from']->format('d M Y') }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-xs font-extrabold text-[#0B1F3A]">
                                ₹{{ number_format((float) $r->amount, 2) }}
                                @if(!$isPaid && $inv && (float) $inv->paid_amount > 0)
                                    <div class="text-[11px] font-normal text-slate-500">Bal: ₹{{ number_format($rem, 2) }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-xs">
                                <span class="px-2.5 py-1 rounded-lg font-bold whitespace-nowrap {{ $statusClass }}">{{ $statusText }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                @if(!$isPaid && $rem > 0 && $isEligible)
                                    <form method="POST" action="{{ route('partner.renewals.pay', $r) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold cursor-pointer">
                                            {{ ($inv && (float) $inv->paid_amount > 0) ? 'Pay Remaining' : 'Pay Renewal' }}
                                        </button>
                                    </form>
                                @elseif(!$isPaid && !$isEligible && !empty($elig['renewal_available_from']))
                                    <span class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-600 text-xs font-semibold">
                                        Renewal opens {{ $elig['renewal_available_from']->format('d M Y') }}
                                    </span>
                                @elseif($inv)
                                    <a href="{{ route('partner.invoices.show', $inv) }}" class="px-3 py-1.5 rounded-lg border border-[#E8ECF3] text-xs font-bold text-[#0B1F3A]">View Invoice</a>
                                @else
                                    <span class="text-xs font-bold text-emerald-700">Settled</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        @if(($scheduledRenewals ?? collect())->isNotEmpty())
            <div class="bg-white rounded-2xl border border-[#E8ECF3] shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-[#E8ECF3] bg-[#F5F6FC]">
                    <h2 class="text-sm font-extrabold text-[#0B1F3A]">Scheduled / Not Yet Open</h2>
                    <p class="text-xs text-slate-500">These renewals are outside the 60-day renewal window and cannot be paid yet.</p>
                </div>
                <div class="divide-y divide-[#E8ECF3] text-xs">
                    @foreach($scheduledRenewals as $sr)
                        @php
                            $sElig = $sr->renewable ? $lifecycle->renewalEligibility($sr->renewable) : ['renewal_available_from' => null];
                        @endphp
                        <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <div class="font-bold text-[#0B1F3A]">{{ $sr->service_name }} <span class="font-mono text-slate-400">({{ $sr->renewal_number }})</span></div>
                                <div class="text-slate-500">{{ $sr->customer?->company_name ?: $sr->customer?->contact_name }} &bull; Expiry: {{ $sr->due_date?->format('d M Y') ?? '—' }}</div>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 font-bold">Renewal Not Yet Open</span>
                                @if(!empty($sElig['renewal_available_from']))
                                    <span class="text-slate-500 font-semibold">Renewal opens {{ $sElig['renewal_available_from']->format('d M Y') }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endif

    <div>{{ $renewals->links() }}</div>
</div>
@endsection
