@extends('admin.layouts.app')

@section('title', 'Online Payment Transactions')
@section('breadcrumb', 'Online Transactions')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm">
        <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Online Gateway Transactions</h1>
        <p class="text-xs text-slate-500 mt-1">Filter successful, pending, failed, abandoned, and refunded online payments.</p>

        <div class="flex flex-wrap gap-2 mt-4">
            @foreach(['' => 'All', 'captured' => 'Successful', 'pending' => 'Pending', 'failed_all' => 'Failed / Abandoned', 'refunded' => 'Refunded'] as $val => $label)
                <a href="{{ route('admin.payment-gateway.transactions', array_merge(request()->except('status', 'page'), $val !== '' ? ['status' => $val] : [])) }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold {{ request('status', '') === $val ? 'bg-[#0B1F3A] text-white' : 'bg-[#F5F6FC] text-slate-600 hover:bg-slate-200' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 mt-4">
            <input type="hidden" name="status" value="{{ request('status') }}">
            <select name="customer_id" class="px-3 py-2 rounded-xl border border-[#E8ECF3] text-xs">
                <option value="">All Customers</option>
                @foreach($customers as $c)
                    <option value="{{ $c->id }}" @selected(request('customer_id') == $c->id)>{{ $c->company_name ?: $c->contact_name }}</option>
                @endforeach
            </select>
            <select name="project_id" class="px-3 py-2 rounded-xl border border-[#E8ECF3] text-xs">
                <option value="">All Projects</option>
                @foreach($projects as $p)
                    <option value="{{ $p->id }}" @selected(request('project_id') == $p->id)>{{ $p->project_code }} — {{ $p->title }}</option>
                @endforeach
            </select>
            <select name="payment_category" class="px-3 py-2 rounded-xl border border-[#E8ECF3] text-xs">
                <option value="">All Categories</option>
                @foreach($categories as $key => $label)
                    <option value="{{ $key }}" @selected(request('payment_category') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="gateway_code" class="px-3 py-2 rounded-xl border border-[#E8ECF3] text-xs">
                <option value="">All Gateways</option>
                <option value="razorpay" @selected(request('gateway_code') === 'razorpay')>Razorpay</option>
                <option value="phonepe" @selected(request('gateway_code') === 'phonepe')>PhonePe</option>
            </select>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="px-3 py-2 rounded-xl border border-[#E8ECF3] text-xs">
            <div class="flex gap-2">
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full px-3 py-2 rounded-xl border border-[#E8ECF3] text-xs">
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold cursor-pointer">Filter</button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                    <tr>
                        <th class="px-4 py-3">Transaction UID</th>
                        <th class="px-4 py-3">Customer / Invoice</th>
                        <th class="px-4 py-3">Gateway &amp; Order</th>
                        <th class="px-4 py-3">Category</th>
                        <th class="px-4 py-3">Base / Fee / Total</th>
                        <th class="px-4 py-3">Verified</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($transactions as $txn)
                        <tr>
                            <td class="px-4 py-3 font-mono font-bold">{{ $txn->transaction_uid }}</td>
                            <td class="px-4 py-3">
                                <div class="font-bold text-[#0B1F3A]">{{ $txn->customer?->company_name ?: $txn->customer?->contact_name }}</div>
                                <div class="text-[11px] text-slate-400">{{ $txn->invoice?->invoice_number }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="uppercase font-bold">{{ $txn->gateway_code }} ({{ $txn->mode }})</div>
                                <div class="text-[11px] font-mono text-slate-400">{{ $txn->gateway_order_id }}</div>
                            </td>
                            <td class="px-4 py-3">{{ str_replace('_', ' ', $txn->payment_category) }}</td>
                            <td class="px-4 py-3">
                                <div>{{ $txn->currency }} {{ number_format((float) $txn->base_amount, 2) }}</div>
                                @if((float) $txn->platform_fee_amount > 0)
                                    <div class="text-[11px] text-slate-400">+ Fee {{ number_format((float) $txn->platform_fee_amount + (float) $txn->platform_fee_gst_amount, 2) }}</div>
                                @endif
                                <div class="font-bold text-[#0B1F3A]">Total: {{ $txn->currency }} {{ number_format((float) $txn->total_amount, 2) }}</div>
                            </td>
                            <td class="px-4 py-3 text-[11px]">
                                {{ $txn->verified_server_side ? 'Server Verified' : 'Pending' }}
                                @if($txn->webhook_verified) &bull; Webhook OK @endif
                            </td>
                            <td class="px-4 py-3 uppercase font-bold">{{ $txn->status }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                @if(in_array($txn->status, ['pending', 'failed'], true) && $txn->gateway_order_id)
                                    @can('verify', \App\Models\Payment::class)
                                        <form method="POST" action="{{ route('admin.payment-gateway.transactions.reconcile', $txn) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#0B1F3A] hover:bg-[#F4511E] text-white text-[11px] font-bold transition cursor-pointer">
                                                Reconcile
                                            </button>
                                        </form>
                                    @endcan
                                @else
                                    <span class="text-[11px] text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-8 text-center text-slate-400">No matching transactions.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{ $transactions->links() }}
</div>
@endsection
