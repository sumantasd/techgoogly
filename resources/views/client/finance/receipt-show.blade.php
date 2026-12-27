@extends('layouts.client')

@section('title', $receipt->receipt_number)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <x-client.page-header eyebrow="Official Payment Receipt" :title="$receipt->receipt_number" :subtitle="'Issued on ' . ($receipt->payment_date?->format('d M Y') ?? '—')">
        <x-slot:actions>
            <a href="{{ route('client.receipts.pdf', $receipt) }}" class="px-4 py-2 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white text-xs font-extrabold">Download PDF</a>
            <a href="{{ route('client.receipts.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Back</a>
        </x-slot:actions>
    </x-client.page-header>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-xs space-y-4 text-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pb-4 border-b border-[#E8ECF3]">
            <div>
                <div class="text-slate-400 uppercase font-bold text-[10px]">Received From</div>
                <div class="font-extrabold text-sm text-[#0B1F3A] mt-0.5">{{ $receipt->customer?->company_name ?: $receipt->customer?->contact_name }}</div>
                <div class="text-slate-500">{{ $receipt->customer?->email }}</div>
            </div>
            <div class="sm:text-right">
                <div class="text-slate-400 uppercase font-bold text-[10px]">Amount Received</div>
                <div class="font-extrabold text-xl text-emerald-700 mt-0.5">{{ $receipt->currency }} {{ number_format((float) $receipt->amount_received, 2) }}</div>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div><span class="text-slate-400 block">Invoice Reference</span><strong class="font-mono">{{ $receipt->invoice?->invoice_number ?? '—' }}</strong></div>
            <div><span class="text-slate-400 block">Payment Reference</span><strong class="font-mono">{{ $receipt->payment?->payment_reference ?? '—' }}</strong></div>
            <div><span class="text-slate-400 block">Payment Method</span><strong class="uppercase">{{ str_replace('_', ' ', (string) $receipt->payment_method) }}</strong></div>
        </div>
    </div>
</div>
@endsection
