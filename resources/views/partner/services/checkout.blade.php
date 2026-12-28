@extends('layouts.partner')

@section('title', 'Renewal Checkout')

@section('content')
@php
    $payload = $transaction->checkout_payload ?? [];
    $invoice = $transaction->invoice;
    $renewal = $transaction->serviceRenewal;
    $invoiceTotal = (float) ($invoice?->grand_total ?? $transaction->base_amount);
    $paidAmount = (float) ($invoice?->paid_amount ?? 0);
    $remainingBalance = (float) ($invoice?->balance_due ?? $transaction->base_amount);
    $isPaidInFull = ($invoice && ($invoice->status === 'paid' || $remainingBalance <= 0)) || $transaction->status === 'captured';
    $feeTotal = (float) $transaction->platform_fee_amount + (float) $transaction->platform_fee_gst_amount;
    $invoiceTransactions = $invoiceTransactions ?? collect([$transaction]);
    $statusBadge = fn (string $st) => match (strtolower($st)) {
        'captured', 'paid' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'pending', 'created' => 'bg-amber-50 text-amber-700 border-amber-200',
        'failed' => 'bg-red-50 text-red-700 border-red-200',
        'abandoned' => 'bg-slate-100 text-slate-600 border-slate-200',
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };
@endphp

<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <a href="{{ route('partner.services.renewals') }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to Service Renewals</a>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] mt-1">Invoice &amp; Renewal Payment</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Customer: <strong class="text-[#0B1F3A]">{{ $transaction->customer?->company_name ?: $transaction->customer?->contact_name }}</strong>
                @if($renewal) &bull; Renewal <span class="font-mono">{{ $renewal->renewal_number }}</span> @endif
            </p>
        </div>
        <span class="px-3 py-1.5 rounded-xl border text-xs font-extrabold uppercase tracking-wider self-start {{ $isPaidInFull ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
            {{ $isPaidInFull ? 'Paid in Full' : ($paidAmount > 0 ? 'Partially Paid' : 'Payment Due') }}
        </span>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-semibold">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700 font-semibold">{{ session('error') }}</div>
    @endif

    <!-- Consolidated Invoice & Payment Summary -->
    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 sm:p-8 shadow-xs space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-[#E8ECF3]">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Consolidated Payment Summary</p>
                <h2 class="text-lg font-extrabold text-[#0B1F3A] mt-0.5">
                    @if($invoice)
                        Invoice {{ $invoice->invoice_number }}
                    @else
                        Transaction {{ $transaction->transaction_uid }}
                    @endif
                </h2>
                @if($renewal)
                    <p class="text-xs text-slate-500 mt-0.5">{{ $renewal->service_name }} ({{ ucfirst(str_replace('_', ' ', (string) $renewal->billing_cycle)) }})</p>
                @endif
            </div>
            <div class="flex flex-wrap gap-2">
                @if($invoice)
                    <a href="{{ route('partner.invoices.show', $invoice) }}" class="px-3.5 py-2 rounded-xl border border-[#E8ECF3] text-xs font-bold text-[#0B1F3A] hover:border-[#0B1F3A] transition">View Invoice</a>
                    <a href="{{ route('partner.invoices.pdf', $invoice) }}" class="px-3.5 py-2 rounded-xl border border-[#E8ECF3] text-xs font-bold text-slate-600 hover:border-[#0B1F3A] transition">Invoice PDF</a>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
            <div class="p-3.5 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3]">
                <p class="text-[10px] font-bold uppercase text-slate-400">Invoice Total</p>
                <p class="text-base font-extrabold text-[#0B1F3A] mt-1">{{ $transaction->currency }} {{ number_format($invoiceTotal, 2) }}</p>
            </div>
            <div class="p-3.5 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3]">
                <p class="text-[10px] font-bold uppercase text-slate-400">Total Paid</p>
                <p class="text-base font-extrabold text-emerald-700 mt-1">{{ $transaction->currency }} {{ number_format($paidAmount, 2) }}</p>
            </div>
            <div class="p-3.5 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3]">
                <p class="text-[10px] font-bold uppercase text-slate-400">Remaining Balance</p>
                <p class="text-base font-extrabold {{ $remainingBalance > 0 ? 'text-[#F4511E]' : 'text-emerald-700' }} mt-1">{{ $transaction->currency }} {{ number_format($remainingBalance, 2) }}</p>
            </div>
            <div class="p-3.5 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3]">
                <p class="text-[10px] font-bold uppercase text-slate-400">Active Gateway</p>
                <p class="text-sm font-extrabold text-[#0B1F3A] mt-1 uppercase">{{ $transaction->gateway_code }} ({{ $transaction->mode }})</p>
            </div>
        </div>

        @if($isPaidInFull)
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-extrabold text-emerald-900">Payment Confirmed — Paid in Full</p>
                    <p class="text-xs text-emerald-700 mt-1">
                        This invoice has zero remaining balance. No further payment is required.
                    </p>
                </div>
                @php $latestReceipt = $invoice?->payments?->where('status', 'verified')->first()?->receipt; @endphp
                @if($latestReceipt)
                    <a href="{{ route('partner.receipts.pdf', $latestReceipt) }}" class="px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold text-center transition shrink-0">
                        Download Receipt ({{ $latestReceipt->receipt_number }})
                    </a>
                @endif
            </div>
        @else
            <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-5 space-y-2.5 text-sm">
                <div class="flex justify-between">
                    <span class="text-slate-600">Payable Invoice Balance</span>
                    <span class="font-bold text-[#0B1F3A]">{{ $transaction->currency }} {{ number_format((float) $transaction->base_amount, 2) }}</span>
                </div>
                @if($feeTotal > 0)
                    <div class="flex justify-between">
                        <span class="text-slate-600">Platform Convenience Fee + GST</span>
                        <span class="font-bold text-[#0B1F3A]">{{ $transaction->currency }} {{ number_format($feeTotal, 2) }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-base font-extrabold text-[#0B1F3A] pt-2.5 border-t border-[#E8ECF3]">
                    <span>Total Payable Now</span>
                    <span class="text-[#F4511E]">{{ $transaction->currency }} {{ number_format((float) $transaction->total_amount, 2) }}</span>
                </div>
                <p class="text-[11px] text-slate-400">Active Order: <span class="font-mono">{{ $transaction->gateway_order_id ?? '—' }}</span> &bull; Ref: <span class="font-mono">{{ $transaction->transaction_uid }}</span></p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                @if(($payload['gateway'] ?? $transaction->gateway_code) === 'razorpay')
                    <button id="partner-rzp-pay-btn" type="button" class="flex-1 py-3.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-sm font-bold shadow-sm transition cursor-pointer">
                        {{ $paidAmount > 0 ? 'Pay Remaining' : 'Pay' }} {{ $transaction->currency }} {{ number_format((float) $transaction->total_amount, 2) }} Now
                    </button>
                    <form id="partner-rzp-callback-form" method="POST" action="{{ route('partner.payments.callback', $transaction) }}" class="hidden">
                        @csrf
                        <input type="hidden" name="razorpay_order_id" id="partner_rzp_order_id">
                        <input type="hidden" name="razorpay_payment_id" id="partner_rzp_payment_id">
                        <input type="hidden" name="razorpay_signature" id="partner_rzp_signature">
                    </form>
                @elseif(!empty($payload['redirect_url']))
                    <a href="{{ $payload['redirect_url'] }}" class="flex-1 text-center py-3.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-sm font-bold shadow-sm transition">
                        Continue to PhonePe ({{ $transaction->currency }} {{ number_format((float) $transaction->total_amount, 2) }})
                    </a>
                @endif

                @if($transaction->gateway_order_id)
                    <form method="POST" action="{{ route('partner.payments.reconcile', $transaction) }}">
                        @csrf
                        <button type="submit" class="w-full sm:w-auto px-5 py-3.5 rounded-xl bg-[#0B1F3A] hover:bg-[#172B45] text-white text-sm font-bold transition cursor-pointer">
                            Verify Status
                        </button>
                    </form>
                @endif

                <form method="POST" action="{{ route('partner.payments.cancel', $transaction) }}">
                    @csrf
                    <button type="submit" class="w-full sm:w-auto px-5 py-3.5 rounded-xl border border-[#E8ECF3] text-sm font-bold text-slate-600 hover:bg-slate-50 transition cursor-pointer">Cancel</button>
                </form>
            </div>
        @endif
    </div>

    <!-- Payment Attempt History for This Invoice -->
    <div class="bg-white rounded-2xl border border-[#E8ECF3] shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E8ECF3] flex items-center justify-between">
            <div>
                <h3 class="text-sm font-extrabold text-[#0B1F3A]">Payment Attempt History</h3>
                <p class="text-xs text-slate-500">All gateway attempts recorded for this invoice.</p>
            </div>
            <span class="text-xs font-bold text-slate-400">{{ $invoiceTransactions->count() }} {{ Str::plural('attempt', $invoiceTransactions->count()) }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-[#F5F6FC] border-b border-[#E8ECF3] text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
                        <th class="px-4 py-3">Transaction ID</th>
                        <th class="px-4 py-3">Gateway</th>
                        <th class="px-4 py-3">Order / Payment ID</th>
                        <th class="px-4 py-3">Amount</th>
                        <th class="px-4 py-3">Date &amp; Time</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($invoiceTransactions as $attempt)
                        <tr class="hover:bg-[#F5F6FC]/60">
                            <td class="px-4 py-3 font-mono font-bold text-[#0B1F3A]">{{ $attempt->transaction_uid }}</td>
                            <td class="px-4 py-3 uppercase font-bold">{{ $attempt->gateway_code }}</td>
                            <td class="px-4 py-3 font-mono text-[11px] text-slate-500">
                                <div>{{ $attempt->gateway_order_id ?: '—' }}</div>
                                @if($attempt->gateway_payment_id)
                                    <div class="text-emerald-700">{{ $attempt->gateway_payment_id }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-bold text-[#0B1F3A]">{{ $attempt->currency }} {{ number_format((float) $attempt->total_amount, 2) }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ ($attempt->paid_at ?? $attempt->created_at)?->format('d M Y, H:i') }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded-lg border text-[10px] font-bold uppercase {{ $statusBadge((string) $attempt->status) }}">
                                    {{ $attempt->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-[11px] text-slate-500 max-w-xs">
                                {{ $attempt->failure_reason ?: ($attempt->verified_server_side ? 'Server verified' : 'Awaiting completion') }}
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-6 text-center text-slate-400">No gateway attempts recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if(!$isPaidInFull && ($payload['gateway'] ?? $transaction->gateway_code) === 'razorpay')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.getElementById('partner-rzp-pay-btn')?.addEventListener('click', function () {
    const btn = this;
    if (typeof Razorpay === 'undefined') {
        alert('Razorpay Checkout could not load. Please check your internet connection and try again.');
        return;
    }
    btn.disabled = true;
    const options = {
        key: @json($payload['key_id'] ?? ''),
        amount: @json($payload['amount'] ?? 0),
        currency: @json($payload['currency'] ?? 'INR'),
        name: @json($payload['name'] ?? 'Tech Googly'),
        description: @json($payload['description'] ?? ('Renewal ' . $transaction->transaction_uid)),
        order_id: @json($payload['order_id'] ?? ''),
        prefill: @json($payload['prefill'] ?? []),
        theme: { color: '#0B1F3A' },
        modal: {
            ondismiss: function () {
                btn.disabled = false;
            }
        },
        handler: function (response) {
            document.getElementById('partner_rzp_order_id').value = response.razorpay_order_id;
            document.getElementById('partner_rzp_payment_id').value = response.razorpay_payment_id;
            document.getElementById('partner_rzp_signature').value = response.razorpay_signature;
            document.getElementById('partner-rzp-callback-form').submit();
        }
    };
    const rzp = new Razorpay(options);
    rzp.on('payment.failed', function (response) {
        btn.disabled = false;
        alert('Payment failed: ' + (response.error?.description || 'Please try again.'));
    });
    rzp.open();
});
</script>
@endif
@endsection
