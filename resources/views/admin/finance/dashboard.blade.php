@extends('admin.layouts.app')

@section('title', 'Finance Dashboard')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Finance &amp; Accounting Dashboard</h1>
            <p class="text-sm text-slate-500">Live database metrics across quotations, invoices, verified payments, and receivables.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            @if(auth()->user()->hasPermission('quotations.create'))
                <a href="{{ route('admin.quotations.create') }}" class="px-4 py-2 rounded-xl bg-[#F4511E] text-white text-xs font-bold">+ New Quotation</a>
            @endif
            <a href="{{ route('admin.invoices.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Invoices</a>
            <a href="{{ route('admin.finance.dues') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Outstanding Dues</a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-[#E8ECF3] shadow-sm">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Quotation Value</div>
            <div class="text-2xl font-extrabold text-[#0B1F3A] mt-1">₹{{ number_format($totalQuotationValue, 2) }}</div>
            <div class="text-[11px] text-slate-500 mt-1">{{ $pendingQuotations }} Pending &bull; {{ $acceptedQuotations }} Accepted</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-[#E8ECF3] shadow-sm">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Invoiced</div>
            <div class="text-2xl font-extrabold text-[#0B1F3A] mt-1">₹{{ number_format($totalInvoiced, 2) }}</div>
            <div class="text-[11px] text-slate-500 mt-1">Issued &amp; active invoices</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-[#E8ECF3] shadow-sm">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Received (Verified)</div>
            <div class="text-2xl font-extrabold text-emerald-600 mt-1">₹{{ number_format($totalReceived, 2) }}</div>
            <div class="text-[11px] text-slate-500 mt-1">Verified payments</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-[#E8ECF3] shadow-sm">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Outstanding Receivables</div>
            <div class="text-2xl font-extrabold text-[#F4511E] mt-1">₹{{ number_format($outstandingReceivables, 2) }}</div>
            <div class="text-[11px] {{ $overdueInvoices > 0 ? 'text-red-600 font-bold' : 'text-slate-500' }} mt-1">{{ $overdueInvoices }} Overdue Invoices</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4 shadow-sm">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Recent Payments</h2>
            <a href="{{ route('admin.payments.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">View All Payments</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="text-[11px] uppercase text-slate-400 border-b border-[#E8ECF3]">
                    <tr>
                        <th class="py-2 pr-4">Reference</th>
                        <th class="py-2 pr-4">Customer</th>
                        <th class="py-2 pr-4">Invoice</th>
                        <th class="py-2 pr-4">Amount</th>
                        <th class="py-2 pr-4">Method</th>
                        <th class="py-2">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($recentPayments as $pay)
                        <tr>
                            <td class="py-2.5 pr-4 font-mono font-bold text-[#0B1F3A]">{{ $pay->payment_reference }}</td>
                            <td class="py-2.5 pr-4">{{ $pay->customer->company_name ?? $pay->customer->contact_name ?? '—' }}</td>
                            <td class="py-2.5 pr-4 font-mono">{{ $pay->invoice->invoice_number ?? '—' }}</td>
                            <td class="py-2.5 pr-4 font-bold">{{ $pay->currency }} {{ number_format((float) $pay->amount, 2) }}</td>
                            <td class="py-2.5 pr-4 uppercase">{{ str_replace('_', ' ', $pay->payment_method) }}</td>
                            <td class="py-2.5">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $pay->status === 'verified' ? 'bg-emerald-50 text-emerald-700' : ($pay->status === 'rejected' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">
                                    {{ $pay->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-6 text-center text-slate-400">No payments recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
