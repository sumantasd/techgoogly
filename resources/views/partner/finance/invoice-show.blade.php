@extends('layouts.partner')

@section('title', $invoice->invoice_number . ' — Invoice Details')

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('partner.customers.show', $invoice->customer_id) }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to Customer</a>
            <div class="flex flex-wrap items-center gap-2.5 mt-1">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] font-mono">{{ $invoice->invoice_number }}</h1>
                <span class="px-3 py-1 rounded-lg text-xs font-bold capitalize bg-[#0B1F3A] text-white">{{ str_replace('_', ' ', $invoice->status) }}</span>
            </div>
            <p class="text-xs text-slate-500 mt-0.5">{{ $invoice->customer?->company_name ?: $invoice->customer?->contact_name }} @if($invoice->project) &bull; {{ $invoice->project->title }} @endif</p>
        </div>
        <a href="{{ route('partner.invoices.pdf', $invoice) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-sm transition w-fit">
            Download Invoice PDF
        </a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4 shadow-xs">
            <p class="text-[10px] font-bold uppercase text-slate-400">Invoice Date</p>
            <p class="text-sm font-extrabold text-[#0B1F3A] mt-1">{{ $invoice->invoice_date?->format('d M Y') ?? '—' }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4 shadow-xs">
            <p class="text-[10px] font-bold uppercase text-slate-400">Due Date</p>
            <p class="text-sm font-extrabold text-[#0B1F3A] mt-1">{{ $invoice->due_date?->format('d M Y') ?? '—' }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4 shadow-xs">
            <p class="text-[10px] font-bold uppercase text-slate-400">Total Amount</p>
            <p class="text-base font-extrabold text-[#0B1F3A] mt-1">₹{{ number_format((float) $invoice->grand_total, 2) }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4 shadow-xs">
            <p class="text-[10px] font-bold uppercase text-slate-400">Balance Due</p>
            <p class="text-base font-extrabold text-[#F4511E] mt-1">₹{{ number_format((float) $invoice->balance_due, 2) }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E8ECF3]"><h2 class="text-sm font-extrabold text-[#0B1F3A]">Line Items</h2></div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-[#E8ECF3] bg-[#F5F6FC] text-[11px] font-extrabold uppercase text-slate-600">
                        <th class="px-5 py-3">Item</th>
                        <th class="px-5 py-3">Qty</th>
                        <th class="px-5 py-3">Unit Price</th>
                        <th class="px-5 py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($invoice->items as $item)
                        <tr>
                            <td class="px-5 py-3">
                                <p class="font-bold text-[#0B1F3A]">{{ $item->item_name }}</p>
                                @if($item->description)<p class="text-slate-400">{{ $item->description }}</p>@endif
                            </td>
                            <td class="px-5 py-3">{{ $item->quantity }}</td>
                            <td class="px-5 py-3">₹{{ number_format((float) $item->unit_price, 2) }}</td>
                            <td class="px-5 py-3 text-right font-bold text-[#0B1F3A]">₹{{ number_format((float) $item->line_total, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-6 text-center text-slate-400">No line items recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-3">
        <h2 class="text-sm font-extrabold text-[#0B1F3A]">Recorded Payments</h2>
        @forelse($invoice->payments as $pay)
            <div class="p-3.5 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                <div>
                    <p class="font-bold text-[#0B1F3A]">₹{{ number_format((float) $pay->amount, 2) }} &bull; <span class="uppercase">{{ str_replace('_', ' ', (string) $pay->payment_method) }}</span></p>
                    <p class="text-slate-500 font-mono">Ref: {{ $pay->transaction_reference ?: $pay->payment_reference ?: '—' }} &bull; {{ $pay->payment_date?->format('d M Y') }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 rounded-lg bg-white border border-[#E8ECF3] font-bold capitalize">{{ str_replace('_', ' ', $pay->status) }}</span>
                    @if($pay->receipt)
                        <a href="{{ route('partner.receipts.show', $pay->receipt) }}" class="px-3 py-1 rounded-lg bg-[#0B1F3A] text-white font-bold">Receipt</a>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-xs text-slate-400">No payments recorded against this invoice yet.</p>
        @endforelse
    </div>
</div>
@endsection
