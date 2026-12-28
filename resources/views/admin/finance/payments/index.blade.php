@extends('admin.layouts.app')

@section('title', 'Payments & Approval Center')
@section('breadcrumb', 'Payments & Approvals')

@section('content')
<div class="space-y-6">
    @if(session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-bold text-emerald-800">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs font-bold text-red-700">{{ session('error') }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm space-y-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Payments &amp; Manual Approval Center</h1>
                <p class="text-xs text-slate-500 mt-1">Review online gateway settlements and approve or reject offline/manual payments.</p>
            </div>
            @if($pendingManualCount > 0)
                <a href="{{ route('admin.payments.index', ['channel' => 'manual', 'status' => 'pending']) }}"
                   class="px-4 py-2 rounded-xl bg-amber-50 border border-amber-200 text-xs font-extrabold text-amber-800">
                    {{ $pendingManualCount }} Pending Manual Approval(s)
                </a>
            @endif
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.payments.index') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold {{ !request('status') && !request('channel') ? 'bg-[#0B1F3A] text-white' : 'bg-[#F5F6FC] text-slate-600' }}">All Payments</a>
            <a href="{{ route('admin.payments.index', ['channel' => 'manual', 'status' => 'pending']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold {{ request('channel') === 'manual' && request('status') === 'pending' ? 'bg-[#F4511E] text-white' : 'bg-[#F5F6FC] text-slate-600' }}">Pending Manual Approvals</a>
            <a href="{{ route('admin.payments.index', ['channel' => 'online']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold {{ request('channel') === 'online' ? 'bg-[#0B1F3A] text-white' : 'bg-[#F5F6FC] text-slate-600' }}">Online Gateway</a>
            <a href="{{ route('admin.payments.index', ['channel' => 'manual']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold {{ request('channel') === 'manual' && !request('status') ? 'bg-[#0B1F3A] text-white' : 'bg-[#F5F6FC] text-slate-600' }}">Manual / Offline</a>
            <a href="{{ route('admin.payments.index', ['status' => 'verified']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold {{ request('status') === 'verified' ? 'bg-[#0B1F3A] text-white' : 'bg-[#F5F6FC] text-slate-600' }}">Verified</a>
            <a href="{{ route('admin.payments.index', ['status' => 'rejected']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold {{ request('status') === 'rejected' ? 'bg-[#0B1F3A] text-white' : 'bg-[#F5F6FC] text-slate-600' }}">Rejected</a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                    <tr>
                        <th class="px-4 py-3">Reference</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Invoice / Service</th>
                        <th class="px-4 py-3">Amount</th>
                        <th class="px-4 py-3">Method &amp; Ref</th>
                        <th class="px-4 py-3">Status &amp; Audit</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($payments as $pay)
                        <tr>
                            <td class="px-4 py-3 font-mono font-bold text-[#0B1F3A]">{{ $pay->payment_reference }}</td>
                            <td class="px-4 py-3">{{ $pay->customer->company_name ?? $pay->customer->contact_name ?? '—' }}</td>
                            <td class="px-4 py-3">
                                @if($pay->invoice)
                                    <a href="{{ route('admin.invoices.show', $pay->invoice) }}" class="font-mono font-bold text-[#0B1F3A] hover:text-[#F4511E]">{{ $pay->invoice->invoice_number }}</a>
                                    <div class="text-[11px] text-slate-400">{{ $pay->invoice->title }}</div>
                                    <div class="text-[10px] text-slate-500 mt-0.5">
                                        Total: ₹{{ number_format((float) $pay->invoice->grand_total, 2) }}
                                        &bull; Paid: ₹{{ number_format((float) $pay->invoice->paid_amount, 2) }}
                                        &bull; Bal: <strong class="text-[#F4511E]">₹{{ number_format((float) $pay->invoice->balance_due, 2) }}</strong>
                                    </div>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-4 py-3 font-bold">{{ $pay->currency }} {{ number_format((float) $pay->amount, 2) }}</td>
                            <td class="px-4 py-3">
                                <div class="uppercase font-bold">{{ str_replace('_', ' ', $pay->payment_method) }}</div>
                                <div class="text-[11px] font-mono text-slate-400">{{ $pay->transaction_reference ?: ($pay->gateway_payment_id ?: '—') }}</div>
                                @if($pay->proof_path)
                                    <a href="{{ route('admin.payments.proof', $pay) }}" target="_blank" class="text-[11px] font-bold text-[#F4511E] hover:underline">View Proof</a>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $pay->status === 'verified' ? 'bg-emerald-50 text-emerald-700' : ($pay->status === 'rejected' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">{{ $pay->status }}</span>
                                @if($pay->verifier && $pay->verified_at)
                                    <div class="text-[10px] text-slate-400 mt-1">Approved by {{ $pay->verifier->name }} ({{ $pay->verified_at->format('d M Y') }})</div>
                                @elseif($pay->rejecter && $pay->rejected_at)
                                    <div class="text-[10px] text-rose-600 mt-1">Rejected by {{ $pay->rejecter->name }}: {{ $pay->rejection_reason }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                @if($pay->gateway_code === null && $pay->status === 'pending' && auth()->user()?->can('verify', $pay))
                                    <form method="POST" action="{{ route('admin.payments.verify', $pay) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold cursor-pointer">Approve</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.payments.reject', $pay) }}" class="inline" onsubmit="var r = prompt('Rejection reason:'); if(r === null) return false; this.querySelector('input[name=rejection_reason]').value = r;">
                                        @csrf
                                        <input type="hidden" name="rejection_reason" value="">
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-bold cursor-pointer">Reject</button>
                                    </form>
                                @elseif($pay->receipt)
                                    <a href="{{ route('admin.receipts.pdf', $pay->receipt) }}" class="text-[#F4511E] font-bold hover:underline">Receipt ({{ $pay->receipt->receipt_number }})</a>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">No payments recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{ $payments->links() }}
</div>
@endsection
