@extends('admin.layouts.app')

@section('title', 'Invoices & Billing')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Invoices &amp; Billing</h1>
            <p class="text-sm text-slate-500">Generated from accepted quotations with automated balance tracking.</p>
        </div>
        <a href="{{ route('admin.finance.dues') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Outstanding Dues</a>
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                    <tr>
                        <th class="px-4 py-3">Invoice</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Paid</th>
                        <th class="px-4 py-3">Balance Due</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($invoices as $inv)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3">
                                <div class="font-mono text-[11px] text-slate-400">{{ $inv->invoice_number }}</div>
                                <div class="font-bold text-[#0B1F3A]">{{ $inv->title }}</div>
                            </td>
                            <td class="px-4 py-3">{{ $inv->customer->company_name ?? $inv->customer->contact_name ?? '—' }}</td>
                            <td class="px-4 py-3 font-bold">{{ $inv->currency }} {{ number_format((float) $inv->grand_total, 2) }}</td>
                            <td class="px-4 py-3 text-emerald-700 font-bold">{{ $inv->currency }} {{ number_format((float) $inv->paid_amount, 2) }}</td>
                            <td class="px-4 py-3 font-bold {{ (float) $inv->balance_due > 0 ? 'text-[#F4511E]' : 'text-slate-400' }}">{{ $inv->currency }} {{ number_format((float) $inv->balance_due, 2) }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $inv->status === 'paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-[#0B1F3A]' }}">{{ str_replace('_', ' ', $inv->status) }}</span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('admin.invoices.show', $inv) }}" class="text-[#F4511E] font-bold hover:underline">Open</a>
                                <a href="{{ route('admin.invoices.pdf', $inv) }}" class="text-[#0B1F3A] font-bold hover:underline">PDF</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">No invoices issued yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($invoices->hasPages())
            <div class="p-4 border-t border-[#E8ECF3]">{{ $invoices->links() }}</div>
        @endif
    </div>
</div>
@endsection
