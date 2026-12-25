@extends('admin.layouts.app')

@section('title', $quotation->quotation_number)

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="text-xs font-mono text-slate-400">{{ $quotation->quotation_number }} &bull; {{ strtoupper($quotation->status) }}</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">{{ $quotation->title }}</h1>
            <p class="text-sm text-slate-500">{{ $quotation->customer->company_name ?: $quotation->customer->contact_name }} &bull; {{ $quotation->customer->email }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.quotations.pdf', $quotation) }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Download PDF</a>
            @can('update', $quotation)
                <a href="{{ route('admin.quotations.edit', $quotation) }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Edit</a>
            @endcan
            @can('send', $quotation)
                <form method="POST" action="{{ route('admin.quotations.send', $quotation) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">Send via Email</button>
                </form>
            @endcan
            @can('convert', $quotation)
                <form method="POST" action="{{ route('admin.quotations.convert', $quotation) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#F4511E] text-white text-xs font-bold">Convert to Invoice</button>
                </form>
            @endcan
            @if($quotation->invoice)
                <a href="{{ route('admin.invoices.show', $quotation->invoice) }}" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold">View Invoice {{ $quotation->invoice->invoice_number }}</a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4 shadow-sm text-xs">
        <table class="w-full text-left">
            <thead class="text-[11px] uppercase text-slate-400 border-b border-[#E8ECF3]">
                <tr>
                    <th class="py-2">Item</th>
                    <th class="py-2 text-right">Qty</th>
                    <th class="py-2 text-right">Unit Price</th>
                    <th class="py-2 text-right">Line Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E8ECF3]">
                @foreach($quotation->items as $item)
                    <tr>
                        <td class="py-3 font-bold text-[#0B1F3A]">{{ $item->item_name }} <div class="font-normal text-slate-500">{{ $item->description }}</div></td>
                        <td class="py-3 text-right">{{ $item->quantity }}</td>
                        <td class="py-3 text-right">{{ $quotation->currency }} {{ number_format((float) $item->unit_price, 2) }}</td>
                        <td class="py-3 text-right font-bold">{{ $quotation->currency }} {{ number_format((float) $item->line_total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="max-w-xs ml-auto space-y-1.5 pt-3 border-t border-[#E8ECF3]">
            <div class="flex justify-between"><span>Subtotal</span><span class="font-bold">{{ $quotation->currency }} {{ number_format((float) $quotation->subtotal, 2) }}</span></div>
            @if((float) $quotation->discount_amount > 0)
                <div class="flex justify-between text-emerald-700"><span>Discount</span><span>- {{ $quotation->currency }} {{ number_format((float) $quotation->discount_amount, 2) }}</span></div>
            @endif
            @if((float) $quotation->tax_amount > 0)
                <div class="flex justify-between"><span>GST ({{ strtoupper(str_replace('_', '+', $quotation->tax_type)) }})</span><span>{{ $quotation->currency }} {{ number_format((float) $quotation->tax_amount, 2) }}</span></div>
            @endif
            <div class="flex justify-between text-sm font-extrabold text-[#0B1F3A] pt-2 border-t border-[#E8ECF3]">
                <span>Grand Total</span>
                <span class="text-[#F4511E]">{{ $quotation->currency }} {{ number_format((float) $quotation->grand_total, 2) }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
