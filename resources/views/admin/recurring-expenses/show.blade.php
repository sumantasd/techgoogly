@extends('admin.layouts.app')

@section('title', $recurringExpense->expense_code)

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.recurring-expenses.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to Recurring Expenses</a>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">{{ $recurringExpense->title }}</h1>
            <p class="text-xs text-slate-500 font-mono">{{ $recurringExpense->expense_code }} · {{ str_replace('_', ' ', ucfirst($recurringExpense->billing_cycle)) }}</p>
        </div>
        @can('manage', \App\Models\RecurringExpense::class)
            <a href="{{ route('admin.recurring-expenses.edit', $recurringExpense) }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Edit Schedule</a>
        @endcan
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
        <div><p class="text-xs text-slate-400 font-bold">Vendor</p><p class="font-semibold">{{ $recurringExpense->vendor?->vendor_name ?? $recurringExpense->vendor_name ?? '—' }}</p></div>
        <div><p class="text-xs text-slate-400 font-bold">Amount</p><p class="font-extrabold">₹{{ number_format((float) $recurringExpense->estimated_amount, 2) }}</p></div>
        <div><p class="text-xs text-slate-400 font-bold">Next Due Date</p><p class="font-semibold">{{ $recurringExpense->next_due_date?->format('d M Y') ?? '—' }}</p></div>
        <div><p class="text-xs text-slate-400 font-bold">Status</p><p class="font-semibold capitalize">{{ $recurringExpense->status }}</p></div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-3">
        <h2 class="text-base font-extrabold text-[#0B1F3A]">Generated Expense History</h2>
        <div class="divide-y divide-[#E8ECF3] text-xs">
            @forelse($recurringExpense->generatedExpenses as $exp)
                <div class="py-3 flex items-center justify-between">
                    <div>
                        <a href="{{ route('admin.expenses.show', $exp) }}" class="font-mono font-bold text-[#0B1F3A] hover:underline">{{ $exp->expense_code }}</a>
                        <span class="text-slate-500 ml-2">{{ $exp->expense_date?->format('d M Y') }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="font-bold">₹{{ number_format((float) $exp->total_amount, 2) }}</span>
                        <span class="px-2 py-0.5 rounded bg-slate-100 font-bold">{{ $exp->statusLabel() }}</span>
                    </div>
                </div>
            @empty
                <p class="text-slate-400 py-4">No expenses generated from this schedule yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
