@extends('admin.layouts.app')

@section('title', 'New Recurring Expense')

@section('content')
<div class="max-w-3xl space-y-6">
    <div>
        <a href="{{ route('admin.recurring-expenses.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to Recurring Expenses</a>
        <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">Create Recurring Expense Schedule</h1>
    </div>

    <form method="POST" action="{{ route('admin.recurring-expenses.store') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2"><label class="block text-xs font-bold mb-1">Title *</label><input type="text" name="title" value="{{ old('title') }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm"></div>
            <div>
                <label class="block text-xs font-bold mb-1">Category *</label>
                <select name="expense_category_id" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Vendor (Optional)</label>
                <select name="vendor_id" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
                    <option value="">None / Direct</option>
                    @foreach($vendors as $v)
                        <option value="{{ $v->id }}">{{ $v->vendor_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Billing Cycle *</label>
                <select name="billing_cycle" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
                    @foreach(\App\Models\RecurringExpense::BILLING_CYCLES as $k => $label)
                        <option value="{{ $k }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div><label class="block text-xs font-bold mb-1">Custom Interval Days (if Custom)</label><input type="number" min="1" name="custom_interval_days" value="{{ old('custom_interval_days') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-bold mb-1">Base Amount (₹) *</label><input type="number" step="0.01" min="0.01" name="estimated_amount" value="{{ old('estimated_amount') }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-bold mb-1">Tax Rate (%)</label><input type="number" step="0.01" min="0" max="50" name="tax_rate" value="{{ old('tax_rate', 0) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-bold mb-1">Start Date</label><input type="date" name="start_date" value="{{ old('start_date', now()->toDateString()) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-bold mb-1">Next Due Date *</label><input type="date" name="next_due_date" value="{{ old('next_due_date', now()->toDateString()) }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-bold mb-1">End Date (Optional)</label><input type="date" name="end_date" value="{{ old('end_date') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm"></div>
            <div>
                <label class="block text-xs font-bold mb-1">Status</label>
                <select name="status" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
                    @foreach(\App\Models\RecurringExpense::STATUSES as $k => $label)
                        <option value="{{ $k }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2"><label class="block text-xs font-bold mb-1">Notes</label><textarea name="notes" rows="2" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">{{ old('notes') }}</textarea></div>
        </div>
        <div class="flex justify-end"><button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] text-white text-xs font-bold cursor-pointer">Create Schedule</button></div>
    </form>
</div>
@endsection
