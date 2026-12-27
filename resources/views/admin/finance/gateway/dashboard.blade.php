@extends('admin.layouts.app')

@section('title', 'Payment Gateway Dashboard')
@section('breadcrumb', 'Payment Gateway')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">Finance &amp; Accounting &bull; Online Collection</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">Central Payment Gateway Dashboard</h1>
            <p class="text-xs text-slate-500 mt-1">Monitor online collections, active gateway status, pending attempts, and refunds.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.payment-gateway.settings') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A] hover:bg-slate-50">Gateway Settings</a>
            <a href="{{ route('admin.payment-gateway.fees') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A] hover:bg-slate-50">Platform Fee Settings</a>
            <a href="{{ route('admin.payment-gateway.transactions') }}" class="px-4 py-2 rounded-xl bg-[#F4511E] text-white text-xs font-bold hover:bg-[#d94315]">All Transactions</a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 shadow-sm">
            <div class="text-[11px] font-bold uppercase text-slate-400">Online Collected</div>
            <div class="text-2xl font-extrabold text-[#0B1F3A] mt-2">₹{{ number_format($metrics['captured_total'], 2) }}</div>
            <div class="text-xs text-emerald-600 font-semibold mt-1">{{ $metrics['captured_count'] }} successful payments</div>
        </div>
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 shadow-sm">
            <div class="text-[11px] font-bold uppercase text-slate-400">Pending / In-Progress</div>
            <div class="text-2xl font-extrabold text-[#0B1F3A] mt-2">{{ $metrics['pending_count'] }}</div>
            <div class="text-xs text-slate-500 mt-1">Awaiting callback or webhook</div>
        </div>
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 shadow-sm">
            <div class="text-[11px] font-bold uppercase text-slate-400">Failed / Abandoned</div>
            <div class="text-2xl font-extrabold text-red-600 mt-2">{{ $metrics['failed_count'] }}</div>
            <div class="text-xs text-slate-500 mt-1"><a href="{{ route('admin.payment-gateway.transactions', ['status' => 'failed_all']) }}" class="underline">Review failed attempts</a></div>
        </div>
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 shadow-sm">
            <div class="text-[11px] font-bold uppercase text-slate-400">Active Gateway</div>
            <div class="text-lg font-extrabold text-[#0B1F3A] mt-2">{{ $activeGateway?->display_name ?? 'None' }}</div>
            <div class="text-xs mt-1">
                @if($activeGateway && $activeGateway->is_enabled)
                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold uppercase text-[10px]">Enabled ({{ $activeGateway->mode }})</span>
                @else
                    <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 font-bold uppercase text-[10px]">Disabled</span>
                @endif
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-sm">
        <div class="px-6 py-4 border-b border-[#E8ECF3] flex items-center justify-between">
            <h2 class="text-sm font-extrabold text-[#0B1F3A]">Recent Online Gateway Transactions</h2>
            <a href="{{ route('admin.payment-gateway.transactions') }}" class="text-xs font-bold text-[#F4511E] hover:underline">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                    <tr>
                        <th class="px-4 py-3">Transaction UID</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Gateway</th>
                        <th class="px-4 py-3">Category</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($recentTransactions as $txn)
                        <tr>
                            <td class="px-4 py-3 font-mono font-bold">{{ $txn->transaction_uid }}</td>
                            <td class="px-4 py-3">{{ $txn->customer?->company_name ?: $txn->customer?->contact_name }}</td>
                            <td class="px-4 py-3 uppercase font-bold">{{ $txn->gateway_code }}</td>
                            <td class="px-4 py-3">{{ str_replace('_', ' ', $txn->payment_category) }}</td>
                            <td class="px-4 py-3 font-bold">{{ $txn->currency }} {{ number_format((float) $txn->total_amount, 2) }}</td>
                            <td class="px-4 py-3 uppercase font-bold">{{ $txn->status }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">No gateway transactions recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
