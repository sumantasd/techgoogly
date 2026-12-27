@extends('admin.layouts.app')

@section('title', 'Bill ' . $vendorBill->bill_number)

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.vendor-bills.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to Vendor Bills</a>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">Bill {{ $vendorBill->bill_number }}</h1>
            <p class="text-xs text-slate-500">{{ $vendorBill->vendor?->vendor_name }} · Due {{ $vendorBill->due_date?->format('d M Y') ?? '—' }}</p>
        </div>
        <span class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold capitalize">{{ str_replace('_', ' ', $vendorBill->effectiveStatus()) }}</span>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                <div><p class="text-xs text-slate-400 font-bold">Subtotal</p><p class="font-semibold">₹{{ number_format((float) $vendorBill->subtotal_amount, 2) }}</p></div>
                <div><p class="text-xs text-slate-400 font-bold">Tax</p><p class="font-semibold">₹{{ number_format((float) $vendorBill->tax_amount, 2) }}</p></div>
                <div><p class="text-xs text-slate-400 font-bold">Total</p><p class="font-extrabold">₹{{ number_format((float) $vendorBill->total_amount, 2) }}</p></div>
                <div><p class="text-xs text-slate-400 font-bold">Balance</p><p class="font-extrabold text-[#F4511E]">₹{{ number_format((float) $vendorBill->balance_amount, 2) }}</p></div>
            </div>

            <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-3">
                <h2 class="text-base font-extrabold text-[#0B1F3A]">Payment History</h2>
                @forelse($vendorBill->payments as $p)
                    <div class="py-2 border-b border-[#E8ECF3] last:border-0 flex items-center justify-between text-xs">
                        <div>
                            <p class="font-bold">₹{{ number_format((float) $p->amount, 2) }} · {{ $p->payment_method }}</p>
                            <p class="text-slate-500">{{ $p->payment_date?->format('d M Y') }} · Ref: {{ $p->payment_reference ?: '—' }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-400">No payments recorded against this bill.</p>
                @endforelse
            </div>
        </div>

        @if((float) $vendorBill->balance_amount > 0 && auth()->user()->hasPermission('vendor_bills.manage'))
            <form method="POST" action="{{ route('admin.vendor-bills.payments.store', $vendorBill) }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-[#E8ECF3] p-5 space-y-3 h-fit">
                @csrf
                <h3 class="text-sm font-extrabold text-[#0B1F3A]">Record Bill Payment</h3>
                <input type="number" step="0.01" min="0.01" max="{{ $vendorBill->balance_amount }}" name="amount" value="{{ $vendorBill->balance_amount }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                <input type="date" name="payment_date" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                <select name="payment_method" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                    @foreach(\App\Models\Expense::PAYMENT_METHODS as $k => $label)
                        <option value="{{ $k }}">{{ $label }}</option>
                    @endforeach
                </select>
                <input type="text" name="payment_reference" placeholder="UTR / Ref #" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold cursor-pointer">Record Payment</button>
            </form>
        @endif
    </div>
</div>
@endsection
