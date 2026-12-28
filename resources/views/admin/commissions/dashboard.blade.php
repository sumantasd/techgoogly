@extends('admin.layouts.app')

@section('title', 'Partner Commissions Dashboard')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Partner Commissions &amp; Payouts</h1>
            <p class="text-sm text-slate-500">Manage partner referral commissions, approvals, and payout settlements.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            @if(auth()->user()->hasPermission('commissions.configure') || auth()->user()->isAdmin())
                <a href="{{ route('admin.commissions.create') }}" class="px-4 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold">+ Generate Commission</a>
            @endif
            <a href="{{ route('admin.commissions.payouts') }}" class="px-4 py-2.5 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">Manage Payouts</a>
        </div>
    </div>

    <!-- 6 KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-6 gap-3 sm:gap-4">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4 sm:p-5">
            <p class="text-[10px] font-bold uppercase text-slate-400">Total Commissions</p>
            <p class="text-xl font-extrabold text-[#0B1F3A] mt-1">₹{{ number_format($stats['total_amount'], 2) }}</p>
            <p class="text-[11px] text-slate-500">{{ $stats['total_count'] }} record(s)</p>
        </div>
        <a href="{{ route('admin.commissions.index', ['status' => 'pending']) }}" class="bg-white rounded-2xl border border-amber-200 p-4 sm:p-5">
            <p class="text-[10px] font-bold uppercase text-amber-600">Pending</p>
            <p class="text-xl font-extrabold text-[#0B1F3A] mt-1">₹{{ number_format($stats['pending_amount'], 2) }}</p>
            <p class="text-[11px] text-slate-500">{{ $stats['pending_count'] }} pending</p>
        </a>
        <a href="{{ route('admin.commissions.index', ['status' => 'approved']) }}" class="bg-white rounded-2xl border border-blue-200 p-4 sm:p-5">
            <p class="text-[10px] font-bold uppercase text-blue-600">Approved</p>
            <p class="text-xl font-extrabold text-[#0B1F3A] mt-1">₹{{ number_format($stats['approved_amount'], 2) }}</p>
            <p class="text-[11px] text-slate-500">{{ $stats['approved_count'] }} approved</p>
        </a>
        <a href="{{ route('admin.commissions.index', ['status' => 'paid']) }}" class="bg-white rounded-2xl border border-emerald-200 p-4 sm:p-5">
            <p class="text-[10px] font-bold uppercase text-emerald-600">Paid Out</p>
            <p class="text-xl font-extrabold text-emerald-700 mt-1">₹{{ number_format($stats['paid_amount'], 2) }}</p>
            <p class="text-[11px] text-slate-500">{{ $stats['paid_count'] }} settled</p>
        </a>
        <a href="{{ route('admin.commissions.index', ['status' => 'rejected']) }}" class="bg-white rounded-2xl border border-red-200 p-4 sm:p-5">
            <p class="text-[10px] font-bold uppercase text-red-600">Rejected</p>
            <p class="text-xl font-extrabold text-[#0B1F3A] mt-1">₹{{ number_format($stats['rejected_amount'], 2) }}</p>
            <p class="text-[11px] text-slate-500">{{ $stats['rejected_count'] }} rejected</p>
        </a>
        <a href="{{ route('admin.commissions.payouts') }}" class="bg-[#0B1F3A] text-white rounded-2xl p-4 sm:p-5">
            <p class="text-[10px] font-bold uppercase text-slate-300">Outstanding Payout</p>
            <p class="text-xl font-extrabold text-[#FF8A65] mt-1">₹{{ number_format($stats['outstanding_payout'], 2) }}</p>
            <p class="text-[11px] text-slate-300">Approved unpaid</p>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 space-y-3">
            <div class="flex items-center justify-between border-b border-[#E8ECF3] pb-3">
                <h2 class="text-sm font-extrabold text-[#0B1F3A]">Recent Commissions</h2>
                <a href="{{ route('admin.commissions.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">View All →</a>
            </div>
            @forelse($recentCommissions as $com)
                <a href="{{ route('admin.commissions.show', $com) }}" class="flex items-center justify-between p-3 rounded-xl bg-[#F5F6FC] hover:border-[#F4511E] border border-[#E8ECF3] text-xs">
                    <div>
                        <p class="font-mono font-bold text-[#0B1F3A]">{{ $com->commission_code }}</p>
                        <p class="text-slate-500">{{ $com->partner?->company_name }} · {{ $com->project?->project_code ?? 'Direct' }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-extrabold text-[#0B1F3A]">₹{{ number_format((float) $com->commission_amount, 2) }}</p>
                        <span class="text-[10px] font-bold uppercase text-slate-500">{{ $com->status }}</span>
                    </div>
                </a>
            @empty
                <p class="text-xs text-slate-400 py-6 text-center">No commissions generated yet.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 space-y-3">
            <div class="flex items-center justify-between border-b border-[#E8ECF3] pb-3">
                <h2 class="text-sm font-extrabold text-[#0B1F3A]">Recent Partner Payouts</h2>
                <a href="{{ route('admin.commissions.payouts') }}" class="text-xs font-bold text-[#F4511E] hover:underline">Payouts →</a>
            </div>
            @forelse($recentPayouts as $pay)
                <a href="{{ route('admin.commissions.payouts.show', $pay) }}" class="flex items-center justify-between p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] text-xs">
                    <div>
                        <p class="font-mono font-bold text-[#0B1F3A]">{{ $pay->payout_code }}</p>
                        <p class="text-slate-500">{{ $pay->partner?->company_name }} · {{ $pay->payout_date?->format('d M Y') }}</p>
                    </div>
                    <span class="font-extrabold text-emerald-700">₹{{ number_format((float) $pay->amount, 2) }}</span>
                </a>
            @empty
                <p class="text-xs text-slate-400 py-6 text-center">No payouts recorded yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
