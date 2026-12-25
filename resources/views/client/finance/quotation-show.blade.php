@extends('layouts.client')

@section('title', $quotation->quotation_number)

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="text-xs font-mono text-slate-400">{{ $quotation->quotation_number }} &bull; {{ strtoupper($quotation->status) }}</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">{{ $quotation->title }}</h1>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('client.quotations.pdf', $quotation) }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Download PDF</a>
            <a href="{{ route('client.quotations.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold">Back</a>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4 shadow-sm text-xs">
        <table class="w-full text-left">
            <thead class="text-[11px] uppercase text-slate-400 border-b border-[#E8ECF3]">
                <tr><th class="py-2">Item</th><th class="py-2 text-right">Qty</th><th class="py-2 text-right">Unit Price</th><th class="py-2 text-right">Total</th></tr>
            </thead>
            <tbody class="divide-y divide-[#E8ECF3]">
                @foreach($quotation->items as $item)
                    <tr>
                        <td class="py-3 font-bold">{{ $item->item_name }}</td>
                        <td class="py-3 text-right">{{ $item->quantity }}</td>
                        <td class="py-3 text-right">{{ $quotation->currency }} {{ number_format((float) $item->unit_price, 2) }}</td>
                        <td class="py-3 text-right font-bold">{{ $quotation->currency }} {{ number_format((float) $item->line_total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="text-right text-base font-extrabold text-[#0B1F3A] pt-2 border-t border-[#E8ECF3]">
            Grand Total: <span class="text-[#F4511E]">{{ $quotation->currency }} {{ number_format((float) $quotation->grand_total, 2) }}</span>
        </div>
    </div>

    @can('respond', $quotation)
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center shadow-sm">
            <form method="POST" action="{{ route('client.quotations.respond', $quotation) }}">
                @csrf
                <input type="hidden" name="decision" value="accepted">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 text-white text-xs font-bold">Accept Quotation</button>
            </form>
            <form method="POST" action="{{ route('client.quotations.respond', $quotation) }}" class="flex gap-2 w-full sm:w-auto">
                @csrf
                <input type="hidden" name="decision" value="rejected">
                <input type="text" name="rejection_reason" placeholder="Optional reason..." class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                <button type="submit" class="px-4 py-2 rounded-xl bg-red-600 text-white text-xs font-bold">Reject</button>
            </form>
        </div>
    @endcan
</div>
@endsection
