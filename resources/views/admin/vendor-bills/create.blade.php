@extends('admin.layouts.app')

@section('title', 'Record Vendor Bill')

@section('content')
<div class="max-w-2xl space-y-6">
    <div>
        <a href="{{ route('admin.vendor-bills.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to Vendor Bills</a>
        <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">Record Vendor Bill</h1>
    </div>

    <form method="POST" action="{{ route('admin.vendor-bills.store') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div><label class="block text-xs font-bold mb-1">Bill Reference # *</label><input type="text" name="bill_number" value="{{ old('bill_number') }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm"></div>
            <div>
                <label class="block text-xs font-bold mb-1">Vendor *</label>
                <select name="vendor_id" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
                    @foreach($vendors as $v)
                        <option value="{{ $v->id }}" @selected((string) old('vendor_id') === (string) $v->id)>{{ $v->vendor_name }}</option>
                    @endforeach
                </select>
            </div>
            <div><label class="block text-xs font-bold mb-1">Bill Date *</label><input type="date" name="bill_date" value="{{ old('bill_date', now()->toDateString()) }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-bold mb-1">Due Date</label><input type="date" name="due_date" value="{{ old('due_date') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-bold mb-1">Subtotal (₹) *</label><input type="number" step="0.01" min="0.01" name="subtotal_amount" value="{{ old('subtotal_amount') }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-bold mb-1">Tax Rate (%)</label><input type="number" step="0.01" min="0" max="50" name="tax_rate" value="{{ old('tax_rate', 0) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm"></div>
            <div class="sm:col-span-2"><label class="block text-xs font-bold mb-1">Bill Attachment</label><input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png,.webp" class="text-xs"></div>
            <div class="sm:col-span-2"><label class="block text-xs font-bold mb-1">Notes</label><textarea name="notes" rows="2" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">{{ old('notes') }}</textarea></div>
        </div>
        <div class="flex justify-end"><button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] text-white text-xs font-bold cursor-pointer">Save Vendor Bill</button></div>
    </form>
</div>
@endsection
