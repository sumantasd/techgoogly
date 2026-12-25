@extends('layouts.client')

@section('title', $invoice->invoice_number)

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <div class="text-xs font-mono text-slate-400">{{ $invoice->invoice_number }} &bull; {{ strtoupper(str_replace('_', ' ', $invoice->status)) }}</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">{{ $invoice->title }}</h1>
        </div>
        <a href="{{ route('client.invoices.pdf', $invoice) }}" class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">Download PDF</a>
    </div>
    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-3 text-xs shadow-sm">
        <div><strong>Total:</strong> {{ $invoice->currency }} {{ number_format((float) $invoice->grand_total, 2) }}</div>
        <div><strong>Paid:</strong> {{ $invoice->currency }} {{ number_format((float) $invoice->paid_amount, 2) }}</div>
        <div><strong>Balance Due:</strong> <span class="font-bold text-[#F4511E]">{{ $invoice->currency }} {{ number_format((float) $invoice->balance_due, 2) }}</span></div>
    </div>
</div>
@endsection
