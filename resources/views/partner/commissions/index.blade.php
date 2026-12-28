@extends('layouts.partner')

@section('title', 'Commissions & Payouts')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">Finance &amp; Earnings</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] mt-0.5">
                @if(request('status') === 'pending') Pending Commissions
                @elseif(request('status') === 'approved') Approved Commissions
                @elseif(request('status') === 'paid') Paid Commissions
                @else Commission Dashboard
                @endif
            </h1>
            <p class="text-sm text-slate-500">Track your earned referral commissions, approvals, and settled payouts.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <div class="px-4 py-2 rounded-xl bg-white border border-[#E8ECF3] text-xs font-bold text-[#0B1F3A] shadow-xs">
                Tier: {{ ucfirst($partner->commission_type ?: 'percentage') }} ({{ number_format((float) ($partner->commission_rate ?? $partner->default_commission_rate ?? 0), 2) }}{{ ($partner->commission_type ?? 'percentage') === 'percentage' ? '%' : ' INR' }})
            </div>
            <a href="{{ route('partner.commissions.outstanding') }}" class="px-4 py-2 rounded-xl bg-[#0B1F3A] hover:bg-[#F4511E] text-white text-xs font-bold transition">Outstanding Balance</a>
        </div>
    </div>

    <!-- Financial KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('partner.commissions.index') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-5 shadow-xs hover:border-[#0B1F3A]/30 transition">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Earned</p>
            <p class="text-2xl font-extrabold text-[#0B1F3A] mt-1">₹{{ number_format((float) ($summary['total'] ?? 0), 2) }}</p>
        </a>
        <a href="{{ route('partner.commissions.index', ['status' => 'pending']) }}" class="bg-white rounded-2xl border border-amber-200 p-5 shadow-xs hover:border-amber-400 transition">
            <p class="text-[11px] font-bold uppercase tracking-wider text-amber-600">Pending Approval</p>
            <p class="text-2xl font-extrabold text-[#0B1F3A] mt-1">₹{{ number_format((float) $summary['pending'], 2) }}</p>
        </a>
        <a href="{{ route('partner.commissions.index', ['status' => 'approved']) }}" class="bg-white rounded-2xl border border-blue-200 p-5 shadow-xs hover:border-blue-400 transition">
            <p class="text-[11px] font-bold uppercase tracking-wider text-blue-600">Approved (Unpaid)</p>
            <p class="text-2xl font-extrabold text-[#0B1F3A] mt-1">₹{{ number_format((float) $summary['approved'], 2) }}</p>
        </a>
        <a href="{{ route('partner.commissions.payouts') }}" class="bg-white rounded-2xl border border-emerald-200 p-5 shadow-xs hover:border-emerald-400 transition">
            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Total Paid Out</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1">₹{{ number_format((float) $summary['paid'], 2) }}</p>
        </a>
    </div>

    <!-- Filter Tabs -->
    <div class="flex flex-wrap gap-2 text-xs font-bold">
        @foreach(['' => 'All Commissions', 'pending' => 'Pending', 'approved' => 'Approved', 'paid' => 'Paid'] as $sKey => $sLabel)
            <a href="{{ route('partner.commissions.index', $sKey !== '' ? ['status' => $sKey] : []) }}"
               class="px-4 py-2 rounded-xl border transition {{ (string) request('status') === $sKey ? 'bg-[#0B1F3A] text-white border-[#0B1F3A]' : 'bg-white text-slate-600 border-[#E8ECF3] hover:border-[#0B1F3A]' }}">
                {{ $sLabel }}
            </a>
        @endforeach
    </div>

    <!-- Commission Table / Cards -->
    <div class="bg-white rounded-2xl border border-[#E8ECF3] shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E8ECF3] flex items-center justify-between">
            <h2 class="text-sm font-extrabold text-[#0B1F3A]">Commission Ledger</h2>
            <a href="{{ route('partner.commissions.payouts') }}" class="text-xs font-bold text-[#F4511E] hover:underline">Payout History →</a>
        </div>
        @if($commissions->isEmpty())
            <div class="p-10 text-center text-sm text-slate-400">No commission records match this filter.</div>
        @else
            <div class="md:hidden divide-y divide-[#E8ECF3]">
                @foreach($commissions as $com)
                    <div class="p-4 space-y-1.5 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="font-mono font-bold text-[#0B1F3A]">{{ $com->commission_code }}</span>
                            <span class="px-2.5 py-0.5 rounded-lg bg-slate-100 font-bold capitalize">{{ $com->status }}</span>
                        </div>
                        <p class="text-slate-600 font-semibold">{{ $com->customer?->company_name ?: $com->customer?->contact_name ?: 'Referral' }}</p>
                        <div class="flex items-center justify-between pt-1">
                            <span class="text-slate-400">{{ $com->project?->project_code ?? '—' }}</span>
                            <span class="font-extrabold text-[#0B1F3A]">₹{{ number_format((float) $com->commission_amount, 2) }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="border-b border-[#E8ECF3] bg-[#F5F6FC] text-[11px] font-extrabold uppercase tracking-wider text-slate-600">
                            <th class="px-5 py-3">Commission #</th>
                            <th class="px-5 py-3">Customer / Project</th>
                            <th class="px-5 py-3">Commission</th>
                            <th class="px-5 py-3">Paid</th>
                            <th class="px-5 py-3">Balance</th>
                            <th class="px-5 py-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8ECF3] text-xs">
                        @foreach($commissions as $com)
                            <tr class="hover:bg-[#F5F6FC]/60">
                                <td class="px-5 py-3.5 font-mono font-bold text-[#0B1F3A]">{{ $com->commission_code }}</td>
                                <td class="px-5 py-3.5">
                                    <p class="font-bold text-[#0B1F3A]">{{ $com->customer?->company_name ?: $com->customer?->contact_name ?: 'Referral' }}</p>
                                    @if($com->project)<p class="text-slate-400 font-mono">{{ $com->project->project_code }}</p>@endif
                                </td>
                                <td class="px-5 py-3.5 font-extrabold text-[#0B1F3A]">₹{{ number_format((float) $com->commission_amount, 2) }}</td>
                                <td class="px-5 py-3.5 font-semibold text-emerald-700">₹{{ number_format((float) $com->paid_amount, 2) }}</td>
                                <td class="px-5 py-3.5 font-bold text-[#F4511E]">₹{{ number_format((float) $com->balance_amount, 2) }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    @php
                                        $cBadge = match ($com->status) {
                                            'paid' => 'bg-emerald-50 text-emerald-700',
                                            'approved' => 'bg-blue-50 text-blue-700',
                                            'rejected' => 'bg-red-50 text-red-700',
                                            default => 'bg-amber-50 text-amber-700',
                                        };
                                    @endphp
                                    <span class="px-2.5 py-1 rounded-lg font-bold capitalize {{ $cBadge }}">{{ $com->status }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
        @if($commissions->hasPages())
            <div class="px-5 py-4 border-t border-[#E8ECF3]">{{ $commissions->links() }}</div>
        @endif
    </div>

    <!-- Recent Payout History -->
    <div class="bg-white rounded-2xl border border-[#E8ECF3] shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E8ECF3] flex items-center justify-between">
            <h2 class="text-sm font-extrabold text-[#0B1F3A]">Recent Payout History</h2>
            <a href="{{ route('partner.commissions.payouts') }}" class="text-xs font-bold text-[#F4511E] hover:underline">View All Payouts →</a>
        </div>
        @if($payouts->isEmpty())
            <div class="p-8 text-center text-sm text-slate-400">No payouts recorded yet.</div>
        @else
            <div class="divide-y divide-[#E8ECF3]">
                @foreach($payouts as $pay)
                    <div class="p-4 flex items-center justify-between text-xs">
                        <div>
                            <p class="font-mono font-bold text-[#0B1F3A]">{{ $pay->payout_code }}</p>
                            <p class="text-slate-500">{{ $pay->payout_date?->format('d M Y') }} &bull; {{ $pay->payment_method }} &bull; Ref: {{ $pay->payment_reference ?: '—' }}</p>
                        </div>
                        <span class="font-extrabold text-emerald-700">₹{{ number_format((float) $pay->amount, 2) }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
