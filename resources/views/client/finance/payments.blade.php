@extends('layouts.client')

@section('title', 'My Payments')

@section('content')
<div class="space-y-6">
    <x-client.page-header eyebrow="Transaction History" title="My Payments" subtitle="Track verified payments and online gateway checkout attempts." />

    @if($payments->isEmpty() && $gatewayTransactions->isEmpty())
        <x-client.empty-state title="No payments recorded yet" message="Completed and attempted payments will appear here once you pay an invoice, milestone, or renewal." />
    @else
        <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-xs">
            <div class="px-5 py-4 border-b border-[#E8ECF3]">
                <h2 class="text-sm font-extrabold text-[#0B1F3A]">Verified &amp; Ledger Payments</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                        <tr>
                            <th class="px-4 py-3">Reference</th>
                            <th class="px-4 py-3">Invoice / Project</th>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Method</th>
                            <th class="px-4 py-3">Gateway Ref</th>
                            <th class="px-4 py-3">Amount</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Receipt</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8ECF3]">
                        @forelse($payments as $pay)
                            <tr class="hover:bg-[#F5F6FC]/50">
                                <td class="px-4 py-3 font-mono font-bold text-[#0B1F3A]">{{ $pay->payment_reference }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-mono font-semibold">{{ $pay->invoice?->invoice_number ?? '—' }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $pay->invoice?->title ?? $pay->invoice?->project?->title ?? '' }}</div>
                                </td>
                                <td class="px-4 py-3 text-slate-500">{{ $pay->payment_date?->format('d M Y') ?? '—' }}</td>
                                <td class="px-4 py-3 uppercase font-semibold">{{ str_replace('_', ' ', (string) $pay->payment_method) }}</td>
                                <td class="px-4 py-3 font-mono text-[11px] text-slate-500">{{ $pay->gateway_payment_id ?: ($pay->transaction_reference ?: '—') }}</td>
                                <td class="px-4 py-3 font-extrabold text-[#0B1F3A]">{{ $pay->currency }} {{ number_format((float) $pay->amount, 2) }}</td>
                                <td class="px-4 py-3"><x-client.status-badge :status="$pay->gateway_status ?: $pay->status" /></td>
                                <td class="px-4 py-3 text-right">
                                    @if($pay->receipt)
                                        <a href="{{ route('client.receipts.show', $pay->receipt) }}" class="text-[#F4511E] font-bold hover:underline">{{ $pay->receipt->receipt_number }}</a>
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-4 py-6 text-center text-slate-400">No ledger payments yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if(method_exists($payments, 'links')) {{ $payments->links() }} @endif

        @if($gatewayTransactions->isNotEmpty())
            <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-xs">
                <div class="px-5 py-4 border-b border-[#E8ECF3]">
                    <h2 class="text-sm font-extrabold text-[#0B1F3A]">Online Checkout Attempts</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                            <tr>
                                <th class="px-4 py-3">Transaction UID</th>
                                <th class="px-4 py-3">Invoice / Milestone</th>
                                <th class="px-4 py-3">Gateway</th>
                                <th class="px-4 py-3">Amount</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E8ECF3]">
                            @foreach($gatewayTransactions as $txn)
                                @php
                                    $feeTotal = (float) $txn->platform_fee_amount + (float) $txn->platform_fee_gst_amount;
                                    $txnRen = $txn->invoice?->serviceRenewal;
                                    $txnElig = $txnRen ? $lifecycle->renewalEligibility($txnRen->renewable) : ['is_eligible' => true, 'renewal_available_from' => null];
                                @endphp
                                <tr>
                                    <td class="px-4 py-3 font-mono font-bold">{{ $txn->transaction_uid }}</td>
                                    <td class="px-4 py-3">{{ $txn->invoice?->invoice_number ?? '—' }} {{ $txn->projectMilestone ? '• ' . $txn->projectMilestone->title : '' }}</td>
                                    <td class="px-4 py-3 uppercase font-bold">{{ $txn->gateway_code }}</td>
                                    <td class="px-4 py-3">
                                        <div class="font-bold">{{ $txn->currency }} {{ number_format((float) $txn->total_amount, 2) }}</div>
                                        @if($feeTotal > 0)
                                            <div class="text-[11px] text-slate-400">Inv {{ number_format((float) $txn->base_amount, 2) }} + Fee/GST {{ number_format($feeTotal, 2) }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3"><x-client.status-badge :status="$txn->status" /></td>
                                    <td class="px-4 py-3 text-right">
                                        @if(in_array($txn->status, ['created', 'pending'], true) && !empty($txnElig['is_eligible']))
                                            <a href="{{ route('client.payments.checkout', $txn) }}" class="text-[#F4511E] font-bold hover:underline">Resume Checkout</a>
                                        @elseif(in_array($txn->status, ['created', 'pending'], true) && !empty($txnElig['renewal_available_from']))
                                            <span class="text-slate-500 font-semibold">Opens {{ $txnElig['renewal_available_from']->format('d M Y') }}</span>
                                        @else
                                            <span class="text-slate-400">{{ $txn->created_at?->format('d M Y') }}</span>
                                        @endif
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
