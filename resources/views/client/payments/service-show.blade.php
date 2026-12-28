@extends('layouts.client')

@section('title', $service['name'])

@section('content')
<div class="space-y-6">
    <x-client.page-header :eyebrow="$service['category_label']" :title="$service['name']" :subtitle="$service['subtitle']">
        @php
            $continuePayRow = collect($service['payment_history'] ?? [])->firstWhere('can_pay_invoice', true);
        @endphp
        <x-slot:actions>
            <x-client.status-badge :status="$service['status']" :label="$service['renewal_status_label'] ?? null" />
            @if(!empty($service['can_pay_initial_invoice']) && $service['open_invoice'])
                <a href="{{ route('client.pay.invoice.preview', $service['open_invoice']) }}" class="px-4 py-2 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white text-xs font-extrabold">Pay Now</a>
            @elseif(!empty($service['can_renew_now']) && $service['open_invoice'])
                <a href="{{ route('client.pay.invoice.preview', $service['open_invoice']) }}" class="px-4 py-2 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white text-xs font-extrabold">Renew Now</a>
            @elseif(!empty($service['can_renew_now']) && $service['unpaid_renewal'])
                <form method="POST" action="{{ route('client.pay.renewal.initiate', $service['unpaid_renewal']) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white text-xs font-extrabold cursor-pointer">Renew Now</button>
                </form>
            @elseif($continuePayRow)
                <a href="{{ route('client.pay.invoice.preview', $continuePayRow['invoice']) }}" class="px-4 py-2 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white text-xs font-extrabold">
                    {{ !empty($continuePayRow['has_active_pending_txn']) ? 'Continue Payment' : 'Pay Now' }}
                </a>
            @endif
            <a href="{{ route('client.renewals.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Back</a>
        </x-slot:actions>
    </x-client.page-header>

    @if($service['pending_manual_payment'])
        <div class="rounded-2xl bg-amber-50 border border-amber-200 px-4 py-3 text-xs sm:text-sm font-bold text-amber-800">
            Payment Submitted — Awaiting Verification ({{ $service['pending_manual_payment']->payment_reference }})
        </div>
    @elseif(empty($service['renewal_eligible']) && !empty($service['renewal_available_from']))
        <div class="rounded-2xl bg-slate-50 border border-[#E8ECF3] px-4 py-3 text-xs font-semibold text-slate-600">
            Renewal window opens on <strong class="text-[#0B1F3A]">{{ $service['renewal_available_from']->format('d M Y') }}</strong>
            @if(($service['days_until_window'] ?? 0) > 0)
                ({{ $service['days_until_window'] }} day(s) remaining).
            @endif
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 text-xs">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-3">
            <h2 class="text-sm font-extrabold text-[#0B1F3A] border-b border-[#E8ECF3] pb-2">Service Information</h2>
            @foreach($service['details'] as $k => $v)
                <div class="flex justify-between gap-4"><span class="text-slate-400">{{ $k }}</span><strong class="text-[#0B1F3A] text-right">{{ $v }}</strong></div>
            @endforeach
            <div class="flex justify-between gap-4"><span class="text-slate-400">Renewal Available From</span><strong class="text-[#0B1F3A]">{{ $service['renewal_available_from']?->format('d M Y') ?? '—' }}</strong></div>
            <div class="flex justify-between gap-4"><span class="text-slate-400">Renewal Status</span><strong class="text-[#0B1F3A]">{{ $service['renewal_status_label'] ?? '—' }}</strong></div>
            @if($service['project'])
                <div class="flex justify-between gap-4"><span class="text-slate-400">Related Project</span><strong class="text-[#0B1F3A]">{{ $service['project']->title }}</strong></div>
            @endif
            <div class="flex justify-between pt-2 border-t border-[#E8ECF3] text-sm">
                <span class="font-bold text-[#0B1F3A]">Service / Renewal Charge</span>
                <strong class="text-[#F4511E]">{{ $service['currency'] }} {{ number_format((float) $service['amount'], 2) }}</strong>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-3">
            <h2 class="text-sm font-extrabold text-[#0B1F3A] border-b border-[#E8ECF3] pb-2">Service Lifecycle Timeline</h2>
            @forelse($service['timeline'] ?? [] as $event)
                <div class="flex items-start justify-between gap-3 py-1.5 border-b border-[#E8ECF3]/60 last:border-0">
                    <div>
                        <div class="font-bold text-[#0B1F3A]">{{ $event['title'] }}</div>
                        <div class="text-slate-500">{{ $event['detail'] }}</div>
                    </div>
                    <span class="text-[11px] text-slate-400 shrink-0">{{ $event['at'] instanceof \Carbon\CarbonInterface ? $event['at']->format('d M Y') : $event['at'] }}</span>
                </div>
            @empty
                <p class="text-slate-400 py-2">No timeline events recorded yet.</p>
            @endforelse
        </div>
    </div>

    <!-- Payment & Renewal History (Structured Invoice & Transaction Cards) -->
    <div class="bg-white rounded-2xl border border-[#E8ECF3] shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E8ECF3]">
            <h2 class="text-sm font-extrabold text-[#0B1F3A]">Payment &amp; Renewal History</h2>
            <p class="text-xs text-slate-500">All renewal periods, invoices, verified payments, and downloadable receipts for this service.</p>
        </div>
        <div class="p-5 sm:p-6 space-y-5">
            @forelse($service['payment_history'] ?? [] as $row)
                @php
                    $inv = $row['invoice'];
                    $ren = $row['renewal'];
                    $txns = $row['gateway_transactions'];
                    $pays = $row['verified_payments'];
                @endphp
                <div class="rounded-2xl border border-[#E8ECF3] overflow-hidden">
                    <div class="bg-[#F5F6FC] px-4 sm:px-5 py-3.5 border-b border-[#E8ECF3] flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs">
                            @if($ren)
                                <span class="font-mono font-extrabold text-[#0B1F3A]">{{ $ren->renewal_number }}</span>
                            @endif
                            <span class="font-mono font-bold text-[#F4511E]">{{ $inv->invoice_number }}</span>
                            <span class="text-slate-500">{{ $row['period'] }}</span>
                            <span class="text-slate-400">Issued {{ $inv->invoice_date?->format('d M Y') ?? '—' }}</span>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-client.status-badge :status="$inv->status" />
                            @if(!empty($row['can_pay_invoice']))
                                <a href="{{ route('client.pay.invoice.preview', $inv) }}" class="px-3 py-1.5 rounded-lg bg-[#F4511E] hover:bg-[#d94315] text-white text-[11px] font-bold">
                                    {{ (!empty($row['has_active_pending_txn']) || (float) $inv->paid_amount > 0) ? 'Continue Payment' : 'Pay Now' }}
                                </a>
                            @endif
                            <a href="{{ route('client.invoices.show', $inv) }}" class="px-3 py-1.5 rounded-lg bg-white border border-[#E8ECF3] text-[11px] font-bold text-[#0B1F3A] hover:border-[#0B1F3A]">View Invoice</a>
                            <a href="{{ route('client.invoices.pdf', $inv) }}" class="px-3 py-1.5 rounded-lg bg-[#0B1F3A] text-white text-[11px] font-bold hover:bg-[#172B45]">Download Invoice PDF</a>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4 px-4 sm:px-5 py-3 bg-white border-b border-[#E8ECF3] text-xs">
                        <div>
                            <span class="text-[10px] font-bold uppercase text-slate-400 block">Invoice Amount</span>
                            <strong class="text-[#0B1F3A]">{{ $inv->currency }} {{ number_format((float) $inv->grand_total, 2) }}</strong>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase text-slate-400 block">Total Verified Paid</span>
                            <strong class="text-emerald-700">{{ $inv->currency }} {{ number_format((float) $inv->paid_amount, 2) }}</strong>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase text-slate-400 block">Remaining Balance</span>
                            <strong class="{{ (float) $inv->balance_due > 0 ? 'text-[#F4511E]' : 'text-emerald-700' }}">{{ $inv->currency }} {{ number_format((float) $inv->balance_due, 2) }}</strong>
                        </div>
                    </div>

                    <div class="divide-y divide-[#E8ECF3] bg-white text-xs">
                        @foreach($pays as $p)
                            <div class="px-4 sm:px-5 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="space-y-0.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-mono font-bold text-[#0B1F3A]">{{ $p->payment_reference }}</span>
                                        <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[10px] font-bold uppercase">Verified</span>
                                        <span class="font-extrabold text-[#0B1F3A]">{{ $p->currency }} {{ number_format((float) $p->amount, 2) }}</span>
                                    </div>
                                    <div class="text-[11px] text-slate-500">
                                        {{ $p->payment_date?->format('d M Y') ?? '—' }} &bull; {{ strtoupper(str_replace('_', ' ', (string) $p->payment_method)) }}
                                        @if($p->gateway_payment_id || $p->transaction_reference)
                                            &bull; Ref: <span class="font-mono">{{ $p->gateway_payment_id ?: $p->transaction_reference }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex flex-wrap items-center gap-2 shrink-0">
                                    @if($p->receipt)
                                        <a href="{{ route('client.receipts.show', $p->receipt) }}" class="px-3 py-1.5 rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-800 text-[11px] font-bold hover:bg-emerald-100">
                                            View Receipt ({{ $p->receipt->receipt_number }})
                                        </a>
                                        <a href="{{ route('client.receipts.pdf', $p->receipt) }}" class="px-3 py-1.5 rounded-lg bg-emerald-700 text-white text-[11px] font-bold hover:bg-emerald-800">
                                            Download Receipt PDF
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach

                        @foreach($txns->where('status', '!=', 'captured') as $t)
                            <div class="px-4 sm:px-5 py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-slate-50/70 text-[11px]">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono font-bold text-slate-700">{{ $t->transaction_uid }}</span>
                                    <span class="px-2 py-0.5 rounded bg-slate-200 text-slate-700 text-[10px] font-bold uppercase">{{ $t->status }}</span>
                                    <span class="text-slate-600">{{ $t->currency }} {{ number_format((float) $t->total_amount, 2) }} via {{ strtoupper((string) $t->gateway_code) }}</span>
                                </div>
                                <span class="text-slate-400">{{ $t->failure_reason ?: 'No receipt issued' }}</span>
                            </div>
                        @endforeach

                        @if($pays->isEmpty() && $txns->isEmpty())
                            <div class="px-4 sm:px-5 py-3 text-slate-400">No verified payments recorded yet.</div>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 text-center py-4">No initial or renewal invoices generated yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
