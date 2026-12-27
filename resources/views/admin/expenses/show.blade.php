@extends('admin.layouts.app')

@section('title', $expense->expense_code . ' — ' . $expense->title)

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.expenses.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to Expenses</a>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">{{ $expense->title }}</h1>
            <p class="text-xs text-slate-500 font-mono">{{ $expense->expense_code }} · {{ $expense->expense_date?->format('d M Y') }}</p>
        </div>
        <div class="flex items-center gap-2">
            @if(!$expense->is_locked && in_array($expense->status, ['draft', 'rejected'], true))
                @can('update', $expense)
                    <a href="{{ route('admin.expenses.edit', $expense) }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Edit</a>
                @endcan
            @endif
            <span class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">{{ $expense->statusLabel() }}</span>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            @foreach($errors->all() as $err)<p>{{ $err }}</p>@endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4">
                <h2 class="text-base font-extrabold text-[#0B1F3A]">Expense Summary</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-sm">
                    <div><p class="text-xs text-slate-400 font-bold">Category</p><p class="font-semibold">{{ $expense->category?->name ?? '—' }}</p></div>
                    <div><p class="text-xs text-slate-400 font-bold">Vendor</p><p class="font-semibold">{{ $expense->vendor?->vendor_name ?? 'Direct' }}</p></div>
                    <div><p class="text-xs text-slate-400 font-bold">Subtotal</p><p class="font-semibold">₹{{ number_format((float) $expense->subtotal_amount, 2) }}</p></div>
                    <div><p class="text-xs text-slate-400 font-bold">GST / Tax ({{ $expense->tax_rate }}%)</p><p class="font-semibold">₹{{ number_format((float) $expense->tax_amount, 2) }}</p></div>
                    <div><p class="text-xs text-slate-400 font-bold">Total Amount</p><p class="font-extrabold text-[#0B1F3A]">₹{{ number_format((float) $expense->total_amount, 2) }}</p></div>
                    <div><p class="text-xs text-slate-400 font-bold">Paid / Balance</p><p class="font-bold text-emerald-700">₹{{ number_format((float) $expense->paid_amount, 2) }} <span class="text-slate-400">/</span> <span class="text-[#F4511E]">₹{{ number_format((float) $expense->balance_amount, 2) }}</span></p></div>
                </div>
                @if($expense->description)
                    <div class="pt-3 border-t border-[#E8ECF3] text-sm text-slate-700">{{ $expense->description }}</div>
                @endif
                @if($expense->rejection_reason)
                    <div class="rounded-xl bg-red-50 border border-red-200 p-3 text-xs text-red-800"><strong>Rejection Reason:</strong> {{ $expense->rejection_reason }}</div>
                @endif
                @if($expense->attachment_path)
                    <a href="{{ route('admin.expenses.attachment', $expense) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 text-xs font-bold text-[#0B1F3A]">
                        📎 Download Attachment ({{ $expense->attachment_name }})
                    </a>
                @endif
            </div>

            <!-- Payments -->
            <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4">
                <h2 class="text-base font-extrabold text-[#0B1F3A]">Recorded Payments</h2>
                @if($expense->payments->isEmpty())
                    <p class="text-sm text-slate-400">No payments recorded yet.</p>
                @else
                    <div class="divide-y divide-[#E8ECF3]">
                        @foreach($expense->payments as $pay)
                            <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                                <div>
                                    <p class="font-bold text-[#0B1F3A] {{ $pay->reversed_at ? 'line-through text-slate-400' : '' }}">
                                        ₹{{ number_format((float) $pay->amount, 2) }} · {{ \App\Models\Expense::PAYMENT_METHODS[$pay->payment_method] ?? $pay->payment_method }}
                                    </p>
                                    <p class="text-slate-500">
                                        {{ $pay->payment_date?->format('d M Y') }} · Ref: {{ $pay->payment_reference ?: '—' }} · By {{ $pay->recorder?->name ?? 'System' }}
                                        @if($pay->reversed_at)
                                            <span class="text-red-600 font-bold"> (Reversed: {{ $pay->reversal_reason }})</span>
                                        @endif
                                    </p>
                                </div>
                                <div class="flex items-center gap-2">
                                    @if($pay->receipt_path)
                                        <a href="{{ route('admin.expenses.payments.receipt', $pay) }}" class="px-2.5 py-1 rounded-lg bg-slate-100 font-bold text-[#0B1F3A]">Receipt</a>
                                    @endif
                                    @if(!$pay->reversed_at && auth()->user()->hasPermission('expenses.mark_paid'))
                                        <form method="POST" action="{{ route('admin.expenses.payments.reverse', $pay) }}" class="flex items-center gap-1">
                                            @csrf
                                            <input type="text" name="reversal_reason" required placeholder="Reversal reason" class="rounded-lg border border-[#E8ECF3] px-2 py-1 text-[11px] w-32">
                                            <button type="submit" onclick="return confirm('Reverse this payment?')" class="px-2.5 py-1 rounded-lg bg-red-50 text-red-700 font-bold cursor-pointer">Reverse</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- History -->
            <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-3">
                <h2 class="text-base font-extrabold text-[#0B1F3A]">Audit History</h2>
                <div class="space-y-2">
                    @foreach($expense->histories as $h)
                        <div class="rounded-xl border border-[#E8ECF3] px-4 py-2.5 text-xs flex items-center justify-between gap-3">
                            <div>
                                <span class="font-bold text-[#0B1F3A] capitalize">{{ str_replace('_', ' ', $h->action) }}</span>
                                <span class="text-slate-500"> · {{ $h->actor?->name ?? 'System' }}{{ $h->note ? ' — ' . $h->note : '' }}</span>
                            </div>
                            <span class="text-slate-400 shrink-0">{{ $h->created_at?->format('d M Y, h:i A') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Actions Column -->
        <div class="space-y-4">
            @if(in_array($expense->status, ['draft', 'rejected'], true) && auth()->user()->hasPermission('expenses.submit'))
                <form method="POST" action="{{ route('admin.expenses.submit', $expense) }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-5">
                    @csrf
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#F4511E] text-white text-xs font-bold cursor-pointer">Submit for Approval</button>
                </form>
            @endif

            @if($expense->status === 'submitted')
                @can('approve', $expense)
                    <form method="POST" action="{{ route('admin.expenses.approve', $expense) }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-5 space-y-3">
                        @csrf
                        <h3 class="text-sm font-extrabold text-[#0B1F3A]">Approve Expense</h3>
                        <input type="text" name="note" placeholder="Optional approval note..." class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 text-white text-xs font-bold cursor-pointer">Approve Expense</button>
                    </form>
                @endcan
                @can('reject', $expense)
                    <form method="POST" action="{{ route('admin.expenses.reject', $expense) }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-5 space-y-3">
                        @csrf
                        <h3 class="text-sm font-extrabold text-red-700">Reject Expense</h3>
                        <textarea name="rejection_reason" rows="2" required placeholder="Mandatory rejection reason..." class="w-full rounded-xl border border-red-200 px-3 py-2 text-xs"></textarea>
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-red-600 text-white text-xs font-bold cursor-pointer">Reject Expense</button>
                    </form>
                @endcan
            @endif

            @if(in_array($expense->status, ['approved', 'partially_paid'], true) && (float) $expense->balance_amount > 0 && auth()->user()->hasPermission('expenses.mark_paid'))
                <form method="POST" action="{{ route('admin.expenses.payments.store', $expense) }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-[#E8ECF3] p-5 space-y-3">
                    @csrf
                    <input type="hidden" name="idempotency_key" value="{{ (string) \Illuminate\Support\Str::uuid() }}">
                    <h3 class="text-sm font-extrabold text-[#0B1F3A]">Record Payment</h3>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">Amount (Max ₹{{ number_format((float) $expense->balance_amount, 2) }})</label>
                        <input type="number" step="0.01" min="0.01" max="{{ $expense->balance_amount }}" name="amount" value="{{ $expense->balance_amount }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">Payment Date</label>
                        <input type="date" name="payment_date" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">Method</label>
                        <select name="payment_method" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                            @foreach(\App\Models\Expense::PAYMENT_METHODS as $k => $label)
                                <option value="{{ $k }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <input type="text" name="payment_reference" placeholder="UTR / Cheque / Ref #" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                    <input type="file" name="receipt" accept=".pdf,.jpg,.jpeg,.png,.webp" class="text-[11px] text-slate-500">
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold cursor-pointer">Record Payment</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
