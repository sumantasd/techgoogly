@extends('layouts.partner')

@section('title', $receipt->receipt_number . ' — Payment Receipt')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('partner.customers.show', $receipt->customer_id) }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to Customer</a>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] font-mono mt-1">{{ $receipt->receipt_number }}</h1>
            <p class="text-xs text-slate-500">{{ $receipt->customer?->company_name ?: $receipt->customer?->contact_name }}</p>
        </div>
        <a href="{{ route('partner.receipts.pdf', $receipt) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-sm transition w-fit">
            Download Receipt PDF
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-xs space-y-4 text-xs">
        <h2 class="text-sm font-extrabold text-[#0B1F3A] pb-2 border-b border-[#E8ECF3]">Receipt Summary</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div><p class="text-slate-400 font-bold">Receipt Number</p><p class="font-mono font-bold text-[#0B1F3A] mt-0.5">{{ $receipt->receipt_number }}</p></div>
            <div><p class="text-slate-400 font-bold">Issued Date</p><p class="font-semibold text-[#0B1F3A] mt-0.5">{{ $receipt->issued_at?->format('d M Y, h:i A') ?? $receipt->created_at?->format('d M Y') }}</p></div>
            <div><p class="text-slate-400 font-bold">Invoice Number</p><p class="font-mono font-bold text-[#0B1F3A] mt-0.5">{{ $receipt->invoice?->invoice_number ?? '—' }}</p></div>
            <div><p class="text-slate-400 font-bold">Amount Paid</p><p class="text-base font-extrabold text-emerald-700 mt-0.5">₹{{ number_format((float) ($receipt->amount_received ?? $receipt->payment?->amount ?? 0), 2) }}</p></div>
            <div><p class="text-slate-400 font-bold">Payment Method</p><p class="uppercase font-semibold mt-0.5">{{ str_replace('_', ' ', (string) ($receipt->payment?->payment_method ?? '—')) }}</p></div>
            <div><p class="text-slate-400 font-bold">Transaction Reference</p><p class="font-mono text-slate-600 mt-0.5">{{ $receipt->payment?->transaction_reference ?: $receipt->payment?->payment_reference ?: '—' }}</p></div>
        </div>
    </div>
</div>
@endsection
