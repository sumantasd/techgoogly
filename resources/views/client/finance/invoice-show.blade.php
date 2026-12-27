@extends('layouts.client')

@section('title', $invoice->invoice_number)

@section('content')
<div class="space-y-6">
    <x-client.page-header :eyebrow="$invoice->invoice_number . ($invoice->project ? ' • ' . $invoice->project->title : '')" :title="$invoice->title" :subtitle="'Invoice Date: ' . ($invoice->invoice_date?->format('d M Y') ?? '—') . ' • Due Date: ' . ($invoice->due_date?->format('d M Y') ?? '—')">
        <x-slot:actions>
            <x-client.status-badge :status="$invoice->status" />
            @if(!in_array($invoice->status, ['draft', 'paid', 'cancelled'], true) && (float) $invoice->balance_due > 0)
                <a href="{{ route('client.pay.invoice.preview', $invoice) }}" class="px-4 py-2 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white text-xs font-extrabold">Pay Now</a>
            @endif
            <a href="{{ route('client.invoices.pdf', $invoice) }}" class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">Download PDF</a>
            <a href="{{ route('client.invoices.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Back</a>
        </x-slot:actions>
    </x-client.page-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4 text-xs">
            <h2 class="text-sm font-extrabold text-[#0B1F3A]">Itemized Billing</h2>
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
                        @forelse($invoice->items as $item)
                            <tr>
                                <td class="px-3 py-3">
                                    <div class="font-bold text-[#0B1F3A]">{{ $item->item_name }}</div>
                                    @if($item->description)
                                        <div class="text-[11px] text-slate-400">{{ $item->description }}</div>
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-right">{{ $item->quantity }}</td>
                                <td class="px-3 py-3 text-right">{{ $invoice->currency }} {{ number_format((float) $item->unit_price, 2) }}</td>
                                <td class="px-3 py-3 text-right font-bold">{{ $invoice->currency }} {{ number_format((float) $item->line_total, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-3 py-4 text-center text-slate-400">No line items.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="max-w-xs ml-auto space-y-1.5 pt-3 border-t border-[#E8ECF3]">
                <div class="flex justify-between"><span>Subtotal</span><span class="font-bold">{{ $invoice->currency }} {{ number_format((float) $invoice->subtotal, 2) }}</span></div>
                @if((float) $invoice->tax_amount > 0)
                    <div class="flex justify-between"><span>GST / Tax</span><span>{{ $invoice->currency }} {{ number_format((float) $invoice->tax_amount, 2) }}</span></div>
                @endif
                <div class="flex justify-between font-bold text-[#0B1F3A]"><span>Grand Total</span><span>{{ $invoice->currency }} {{ number_format((float) $invoice->grand_total, 2) }}</span></div>
                <div class="flex justify-between text-emerald-700"><span>Paid Amount</span><span>{{ $invoice->currency }} {{ number_format((float) $invoice->paid_amount, 2) }}</span></div>
                <div class="flex justify-between text-sm font-extrabold text-[#F4511E] pt-2 border-t border-[#E8ECF3]">
                    <span>Balance Due</span><span>{{ $invoice->currency }} {{ number_format((float) $invoice->balance_due, 2) }}</span>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            @if($feeBreakdown)
                <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 shadow-xs space-y-3 text-xs">
                    <h2 class="text-sm font-extrabold text-[#0B1F3A]">Online Payment Summary</h2>
                    <div class="flex justify-between"><span class="text-slate-500">Original Amount</span><span class="font-bold">{{ $invoice->currency }} {{ number_format($feeBreakdown['base_amount'], 2) }}</span></div>
                    @if($feeBreakdown['fee_applied'])
                        <div class="flex justify-between"><span class="text-slate-500">Platform Fee</span><span>{{ $invoice->currency }} {{ number_format($feeBreakdown['platform_fee_amount'], 2) }}</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">GST on Fee</span><span>{{ $invoice->currency }} {{ number_format($feeBreakdown['platform_fee_gst_amount'], 2) }}</span></div>
                    @endif
                    <div class="flex justify-between text-sm font-extrabold text-[#0B1F3A] pt-2 border-t border-[#E8ECF3]">
                        <span>Final Payable</span><span class="text-[#F4511E]">{{ $invoice->currency }} {{ number_format($feeBreakdown['total_payable_amount'], 2) }}</span>
                    </div>
                    <a href="{{ route('client.pay.invoice.preview', $invoice) }}" class="block text-center w-full py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white font-extrabold">
                        Pay Now
                    </a>
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 shadow-xs space-y-3 text-xs">
                <h2 class="text-sm font-extrabold text-[#0B1F3A]">Payment History</h2>
                @forelse($invoice->payments as $pay)
                    <div class="flex items-center justify-between py-2 border-b border-[#E8ECF3] last:border-0">
                        <div>
                            <div class="font-mono font-bold text-[#0B1F3A]">{{ $pay->payment_reference }}</div>
                            <div class="text-[11px] text-slate-400">{{ $pay->payment_date?->format('d M Y') }} &bull; {{ strtoupper($pay->payment_method) }}</div>
                        </div>
                        <div class="text-right">
                            <div class="font-bold">{{ $pay->currency }} {{ number_format((float) $pay->amount, 2) }}</div>
                            <x-client.status-badge :status="$pay->status" />
                        </div>
                    </div>
                @empty
                    <p class="text-slate-400 text-center py-3">No payments recorded yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
