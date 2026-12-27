@extends('layouts.client')

@section('title', $quotation->quotation_number)

@section('content')
<div class="space-y-6">
    <x-client.page-header :eyebrow="$quotation->quotation_number . ' • ' . $quotation->statusLabel()" :title="$quotation->title" :subtitle="'Issued ' . ($quotation->created_at?->format('d M Y') ?? '') . ($quotation->valid_until ? ' • Valid until ' . $quotation->valid_until->format('d M Y') : '')">
        <x-slot:actions>
            <x-client.status-badge :status="$quotation->status" :label="$quotation->statusLabel()" />
            <a href="{{ route('client.quotations.pdf', $quotation) }}" class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold hover:bg-[#132f57]">Download PDF</a>
            <a href="{{ route('client.quotations.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Back</a>
        </x-slot:actions>
    </x-client.page-header>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-5 text-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                    <tr>
                        <th class="px-3 py-2.5">Item</th>
                        <th class="px-3 py-2.5 text-right">Qty</th>
                        <th class="px-3 py-2.5 text-right">Unit Price</th>
                        <th class="px-3 py-2.5 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @foreach($quotation->items as $item)
                        <tr>
                            <td class="px-3 py-3">
                                <div class="font-bold text-[#0B1F3A]">{{ $item->item_name }}</div>
                                @if($item->description)
                                    <div class="text-[11px] text-slate-500 mt-0.5">{{ $item->description }}</div>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-right">{{ $item->quantity }}</td>
                            <td class="px-3 py-3 text-right">{{ $quotation->currency }} {{ number_format((float) $item->unit_price, 2) }}</td>
                            <td class="px-3 py-3 text-right font-bold text-[#0B1F3A]">{{ $quotation->currency }} {{ number_format((float) $item->line_total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="max-w-xs ml-auto space-y-2 pt-3 border-t border-[#E8ECF3]">
            <div class="flex justify-between text-slate-600"><span>Subtotal</span><span class="font-bold text-[#0B1F3A]">{{ $quotation->currency }} {{ number_format((float) $quotation->subtotal, 2) }}</span></div>
            @if((float) $quotation->discount_amount > 0)
                <div class="flex justify-between text-emerald-700"><span>Discount</span><span>- {{ $quotation->currency }} {{ number_format((float) $quotation->discount_amount, 2) }}</span></div>
            @endif
            @if((float) $quotation->tax_amount > 0)
                <div class="flex justify-between text-slate-600"><span>GST ({{ strtoupper(str_replace('_', '+', (string) $quotation->tax_type)) }})</span><span>{{ $quotation->currency }} {{ number_format((float) $quotation->tax_amount, 2) }}</span></div>
            @endif
            <div class="flex justify-between text-base font-extrabold text-[#0B1F3A] pt-2 border-t border-[#E8ECF3]">
                <span>Grand Total</span>
                <span class="text-[#F4511E]">{{ $quotation->currency }} {{ number_format((float) $quotation->grand_total, 2) }}</span>
            </div>
        </div>

        @if($quotation->terms_conditions)
            <div class="pt-4 border-t border-[#E8ECF3]">
                <div class="text-[11px] font-bold uppercase text-slate-400 mb-1">Terms &amp; Conditions</div>
                <p class="text-slate-600 whitespace-pre-line">{{ $quotation->terms_conditions }}</p>
            </div>
        @endif
    </div>

    @if($quotation->approved_at || $quotation->responded_at || $quotation->status === 'rejected')
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 shadow-xs text-xs space-y-1">
            <div class="text-[11px] font-extrabold uppercase text-slate-400">Approval History</div>
            <div class="font-bold text-[#0B1F3A]">{{ $quotation->statusLabel() }}</div>
            @if($quotation->approved_at ?? $quotation->responded_at)
                <div class="text-slate-500">Recorded on {{ ($quotation->approved_at ?? $quotation->responded_at)->format('d M Y, h:i A') }}</div>
            @endif
            @if($quotation->rejection_reason)
                <div class="text-rose-600 font-semibold">Reason: {{ $quotation->rejection_reason }}</div>
            @endif
        </div>
    @endif

    @if($quotation->isPendingApproval() && auth()->user()?->can('respond', $quotation))
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center shadow-xs">
            <form method="POST" action="{{ route('client.quotations.respond', $quotation) }}">
                @csrf
                <input type="hidden" name="decision" value="accepted">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold cursor-pointer">Accept Quotation</button>
            </form>
            <form method="POST" action="{{ route('client.quotations.respond', $quotation) }}" class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                @csrf
                <input type="hidden" name="decision" value="rejected">
                <input type="text" name="rejection_reason" placeholder="Optional rejection reason..." class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold cursor-pointer">Reject</button>
            </form>
        </div>
    @endif
</div>
@endsection
