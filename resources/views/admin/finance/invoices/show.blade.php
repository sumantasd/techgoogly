@extends('admin.layouts.app')

@section('title', $invoice->invoice_number)

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="text-xs font-mono text-slate-400">{{ $invoice->invoice_number }} &bull; {{ strtoupper(str_replace('_', ' ', $invoice->status)) }}</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">{{ $invoice->title }}</h1>
            <p class="text-sm text-slate-500">{{ $invoice->billing_name }} &bull; Due: {{ $invoice->due_date?->format('d M Y') ?? 'N/A' }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.invoices.pdf', $invoice) }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Download PDF</a>
            @can('send', $invoice)
                <form method="POST" action="{{ route('admin.invoices.send', $invoice) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">Send Invoice Email</button>
                </form>
            @endcan
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-[#E8ECF3] shadow-sm">
            <div class="text-[10px] font-bold uppercase text-slate-400">Grand Total</div>
            <div class="text-xl font-extrabold text-[#0B1F3A] mt-1">{{ $invoice->currency }} {{ number_format((float) $invoice->grand_total, 2) }}</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-[#E8ECF3] shadow-sm">
            <div class="text-[10px] font-bold uppercase text-slate-400">Verified Paid</div>
            <div class="text-xl font-extrabold text-emerald-600 mt-1">{{ $invoice->currency }} {{ number_format((float) $invoice->paid_amount, 2) }}</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-[#E8ECF3] shadow-sm">
            <div class="text-[10px] font-bold uppercase text-slate-400">Outstanding Balance</div>
            <div class="text-xl font-extrabold text-[#F4511E] mt-1">{{ $invoice->currency }} {{ number_format((float) $invoice->balance_due, 2) }}</div>
        </div>
    </div>

    @if((float) $invoice->balance_due > 0 && auth()->user()->hasPermission('payments.verify'))
        <form method="POST" action="{{ route('admin.invoices.payments.store', $invoice) }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 grid grid-cols-1 sm:grid-cols-5 gap-3 items-end shadow-sm">
            @csrf
            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Amount *</label>
                <input type="number" step="0.01" min="0.01" max="{{ $invoice->balance_due }}" name="amount" value="{{ $invoice->balance_due }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Method *</label>
                <select name="payment_method" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs bg-white">
                    <option value="bank_transfer">Bank Transfer</option>
                    <option value="upi">UPI</option>
                    <option value="cash">Cash</option>
                    <option value="cheque">Cheque</option>
                    <option value="razorpay">Razorpay</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Txn / Ref #</label>
                <input type="text" name="transaction_reference" placeholder="UTR / Ref ID" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Payment Date *</label>
                <input type="date" name="payment_date" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
            </div>
            <div class="flex flex-col gap-2">
                <label class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-[#0B1F3A]">
                    <input type="checkbox" name="verify_now" value="1" checked> Verify &amp; Issue Receipt
                </label>
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#F4511E] text-white text-xs font-bold">Record Payment</button>
            </div>
        </form>
    @endif

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-3 shadow-sm text-xs">
        <h2 class="text-base font-extrabold text-[#0B1F3A]">Payment History ({{ $invoice->payments->count() }})</h2>
        @forelse($invoice->payments as $pay)
            <div class="p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <span class="font-mono font-bold text-[#0B1F3A]">{{ $pay->payment_reference }}</span>
                    &bull; {{ $pay->currency }} {{ number_format((float) $pay->amount, 2) }}
                    &bull; {{ strtoupper(str_replace('_', ' ', $pay->payment_method)) }}
                    @if($pay->transaction_reference) &bull; Ref: {{ $pay->transaction_reference }} @endif
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $pay->status === 'verified' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $pay->status }}</span>
                    @if($pay->status === 'pending' && auth()->user()->hasPermission('payments.verify'))
                        <form method="POST" action="{{ route('admin.payments.verify', $pay) }}">
                            @csrf
                            <button type="submit" class="px-3 py-1 rounded-lg bg-emerald-600 text-white font-bold">Verify</button>
                        </form>
                    @endif
                    @if($pay->receipt)
                        <a href="{{ route('admin.receipts.pdf', $pay->receipt) }}" class="px-3 py-1 rounded-lg bg-[#0B1F3A] text-white font-bold">Receipt PDF</a>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-slate-400">No payments recorded for this invoice yet.</p>
        @endforelse
    </div>
</div>
@endsection
