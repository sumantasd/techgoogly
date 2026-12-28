@extends('layouts.partner')

@section('title', $service['name'] ?? $service['service_name'] ?? 'Service Detail')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('partner.services.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to Customer Services</a>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] mt-1">{{ $service['name'] ?? $service['service_name'] ?? 'Service' }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">{{ $customer->company_name ?: $customer->contact_name }} (<span class="font-mono">{{ $customer->customer_code }}</span>)</p>
        </div>
        @php
            $continuePayRow = collect($service['payment_history'] ?? [])->firstWhere('can_pay_invoice', true);
        @endphp
        @if(($service['status'] ?? '') === 'awaiting_verification')
            <span class="px-4 py-2.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold">
                Manual Payment Awaiting Verification
            </span>
        @elseif(!empty($service['can_pay_initial_invoice']) && $service['open_invoice'])
            <form method="POST" action="{{ route('partner.invoices.pay', $service['open_invoice']) }}">
                @csrf
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-sm transition cursor-pointer">
                    Pay Now (₹{{ number_format((float) $service['open_invoice']->balance_due, 2) }})
                </button>
            </form>
        @elseif(!empty($service['can_renew_now']))
            <form method="POST" action="{{ route('partner.services.renew', [$customer->id, $service['type_slug'], $service['id']]) }}">
                @csrf
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-sm transition cursor-pointer">
                    {{ !empty($service['open_invoice']) ? 'Pay Due' : 'Renew Now' }} (₹{{ number_format((float) ($service['amount'] ?? $service['renewal_price'] ?? 0), 2) }})
                </button>
            </form>
        @elseif($continuePayRow)
            <form method="POST" action="{{ route('partner.invoices.pay', $continuePayRow['invoice']) }}">
                @csrf
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-sm transition cursor-pointer">
                    {{ !empty($continuePayRow['has_active_pending_txn']) ? 'Continue Payment' : 'Pay Now' }} (₹{{ number_format((float) $continuePayRow['invoice']->balance_due, 2) }})
                </button>
            </form>
        @elseif(!empty($service['renewal_available_from']))
            <span class="px-4 py-2.5 rounded-xl bg-slate-100 border border-[#E8ECF3] text-slate-600 text-xs font-bold">
                Renewal opens {{ $service['renewal_available_from']->format('d M Y') }}
                @if(($service['days_until_window'] ?? 0) > 0)
                    ({{ $service['days_until_window'] }} days left)
                @endif
            </span>
        @endif
    </div>

    <!-- Service Summary Grid -->
    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs grid grid-cols-2 sm:grid-cols-4 gap-5 text-xs">
        <div><p class="text-slate-400 font-bold uppercase text-[10px]">Category</p><p class="font-bold text-[#0B1F3A] mt-1">{{ $service['category_label'] ?? ucfirst($service['type_slug']) }}</p></div>
        <div><p class="text-slate-400 font-bold uppercase text-[10px]">Service Info</p><p class="font-semibold text-[#172B45] mt-1">{{ $service['subtitle'] ?? '—' }}</p></div>
        <div><p class="text-slate-400 font-bold uppercase text-[10px]">Current Expiry Date</p><p class="font-bold text-[#0B1F3A] mt-1">{{ $service['expiry_date']?->format('d M Y') ?? '—' }}</p></div>
        <div><p class="text-slate-400 font-bold uppercase text-[10px]">Renewal Charge</p><p class="text-base font-extrabold text-[#F4511E] mt-0.5">₹{{ number_format((float) ($service['amount'] ?? $service['renewal_price'] ?? 0), 2) }}</p></div>
        <div><p class="text-slate-400 font-bold uppercase text-[10px]">Renewal Available From</p><p class="font-bold text-[#0B1F3A] mt-1">{{ $service['renewal_available_from']?->format('d M Y') ?? '—' }}</p></div>
        <div>
            <p class="text-slate-400 font-bold uppercase text-[10px]">Days Until Window</p>
            <p class="font-bold mt-1">
                @if(($service['days_until_window'] ?? null) === null) —
                @elseif($service['days_until_window'] > 0) {{ $service['days_until_window'] }} day(s)
                @else Open Now
                @endif
            </p>
        </div>
        <div><p class="text-slate-400 font-bold uppercase text-[10px]">Renewal Status</p><p class="font-bold mt-1 text-[#0B1F3A]">{{ $service['renewal_status_label'] ?? '—' }}</p></div>
        <div><p class="text-slate-400 font-bold uppercase text-[10px]">Billing Cycle</p><p class="font-bold capitalize mt-1">{{ str_replace('_', ' ', $service['billing_cycle'] ?? '—') }}</p></div>
    </div>

    @if(!empty($service['details']))
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-3">
            <h2 class="text-sm font-extrabold text-[#0B1F3A]">Configuration Details</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 text-xs">
                @foreach($service['details'] as $k => $v)
                    <div class="p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3]">
                        <p class="text-slate-400 font-bold">{{ $k }}</p>
                        <p class="font-bold text-[#0B1F3A] mt-0.5">{{ $v }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Payment & Renewal History (Structured Invoice & Transaction Cards) -->
    <div class="bg-white rounded-2xl border border-[#E8ECF3] shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E8ECF3]">
            <h2 class="text-sm font-extrabold text-[#0B1F3A]">Payment &amp; Renewal History</h2>
            <p class="text-xs text-slate-500">Complete historical invoices, individual payment transactions, and verified receipts for this service.</p>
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
                    <!-- Invoice Group Header -->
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
                            <span class="px-2.5 py-1 rounded-lg border text-[10px] font-bold uppercase whitespace-nowrap {{ $inv->status === 'paid' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                {{ str_replace('_', ' ', $inv->status) }}
                            </span>
                            @if($ren)
                                <span class="px-2.5 py-1 rounded-lg bg-white border border-[#E8ECF3] text-[10px] font-bold uppercase text-slate-600 whitespace-nowrap">
                                    Renewal: {{ str_replace('_', ' ', $ren->status) }}
                                </span>
                            @endif
                            @if(!empty($row['can_pay_invoice']))
                                <form method="POST" action="{{ route('partner.invoices.pay', $inv) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#F4511E] hover:bg-[#E04312] text-white text-[11px] font-bold cursor-pointer transition">
                                        {{ (!empty($row['has_active_pending_txn']) || (float) $inv->paid_amount > 0) ? 'Continue Payment' : 'Pay Now' }}
                                    </button>
                                </form>
                            @endif
                            <a href="{{ route('partner.invoices.show', $inv) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-white border border-[#E8ECF3] text-[11px] font-bold text-[#0B1F3A] hover:border-[#0B1F3A]">
                                View Invoice
                            </a>
                            <a href="{{ route('partner.invoices.pdf', $inv) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#0B1F3A] text-white text-[11px] font-bold hover:bg-[#172B45]">
                                Download Invoice PDF
                            </a>
                        </div>
                    </div>

                    <!-- Financial Totals Strip -->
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

                    <!-- Individual Payment Transactions -->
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
                                        <a href="{{ route('partner.receipts.show', $p->receipt) }}" class="px-3 py-1.5 rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-800 text-[11px] font-bold hover:bg-emerald-100">
                                            View Receipt ({{ $p->receipt->receipt_number }})
                                        </a>
                                        <a href="{{ route('partner.receipts.pdf', $p->receipt) }}" class="px-3 py-1.5 rounded-lg bg-emerald-700 text-white text-[11px] font-bold hover:bg-emerald-800">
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
                                    @if($t->gateway_order_id)
                                        <span class="font-mono text-slate-400">({{ $t->gateway_order_id }})</span>
                                    @endif
                                </div>
                                <span class="text-slate-400">{{ $t->failure_reason ?: 'No receipt issued' }}</span>
                            </div>
                        @endforeach

                        @if($pays->isEmpty() && $txns->isEmpty())
                            <div class="px-4 sm:px-5 py-3 text-slate-400">No payment transactions recorded yet.</div>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 text-center py-4">No historical invoices or payments found for this service.</p>
            @endforelse
        </div>
    </div>

    <!-- Chronological Service Timeline -->
    @if(!empty($service['timeline']) && $service['timeline']->isNotEmpty())
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4">
            <h2 class="text-sm font-extrabold text-[#0B1F3A]">Service Lifecycle Timeline</h2>
            <ol class="relative border-l border-[#E8ECF3] ml-2 space-y-4 text-xs">
                @foreach($service['timeline'] as $event)
                    <li class="ml-5">
                        <span class="absolute -left-1.5 mt-1 w-3 h-3 rounded-full bg-[#F4511E] border-2 border-white"></span>
                        <div class="flex flex-wrap items-center gap-2">
                            <strong class="text-[#0B1F3A]">{{ $event['title'] }}</strong>
                            <span class="text-[11px] text-slate-400">{{ $event['at'] instanceof \Carbon\CarbonInterface ? $event['at']->format('d M Y, H:i') : $event['at'] }}</span>
                        </div>
                        <p class="text-slate-600 mt-0.5">{{ $event['detail'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    @endif
</div>
@endsection
