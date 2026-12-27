@extends('admin.layouts.app')

@section('title', 'Add Expense')

@section('content')
<div class="max-w-3xl space-y-6">
    <div>
        <a href="{{ route('admin.expenses.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to Expenses</a>
        <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">Record New Expense</h1>
    </div>

    @if($errors->any())
        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            @foreach($errors->all() as $err)<p>{{ $err }}</p>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.expenses.store') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Expense Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Category <span class="text-red-500">*</span></label>
                <select name="expense_category_id" required class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected((string) old('expense_category_id') === (string) $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Vendor (Optional)</label>
                <select name="vendor_id" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
                    <option value="">Direct / No Vendor</option>
                    @foreach($vendors as $v)
                        <option value="{{ $v->id }}" @selected((string) old('vendor_id') === (string) $v->id)>{{ $v->vendor_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Expense Date <span class="text-red-500">*</span></label>
                <input type="date" name="expense_date" value="{{ old('expense_date', now()->toDateString()) }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Subtotal Amount (₹) <span class="text-red-500">*</span></label>
                <input type="number" step="0.01" min="0.01" name="subtotal_amount" value="{{ old('subtotal_amount') }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">GST / Tax Type</label>
                <select name="tax_type" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
                    @foreach(\App\Models\Expense::TAX_TYPES as $k => $label)
                        <option value="{{ $k }}" @selected(old('tax_type', 'none') === $k)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Tax Rate (%)</label>
                <input type="number" step="0.01" min="0" max="50" name="tax_rate" value="{{ old('tax_rate', 0) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Description</label>
                <textarea name="description" rows="3" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">{{ old('description') }}</textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Invoice / Receipt Attachment</label>
                <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png,.webp" class="text-xs text-slate-600">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Internal Notes</label>
                <textarea name="internal_notes" rows="2" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">{{ old('internal_notes') }}</textarea>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <button type="submit" name="action" value="draft" class="px-5 py-2.5 rounded-xl border border-[#E8ECF3] text-xs font-bold text-[#0B1F3A] cursor-pointer">Save Draft</button>
            @if(auth()->user()->hasPermission('expenses.submit'))
                <button type="submit" name="action" value="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] text-white text-xs font-bold cursor-pointer">Save &amp; Submit for Approval</button>
            @endif
        </div>
    </form>
</div>
@endsection
