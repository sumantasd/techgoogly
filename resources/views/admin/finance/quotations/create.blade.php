@extends('admin.layouts.app')

@section('title', 'Create Quotation')

@section('content')
<div class="max-w-4xl space-y-6" x-data="{ items: [{ item_name: '', description: '', quantity: 1, unit_price: 0 }], taxType: 'cgst_sgst' }">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Create Quotation</h1>
            <p class="text-sm text-slate-500">All subtotal, discount, GST, and grand total calculations are verified server-side.</p>
        </div>
        <a href="{{ route('admin.quotations.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Back</a>
    </div>

    <form method="POST" action="{{ route('admin.quotations.store') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-5 shadow-sm">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-600 mb-1">Quotation Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Customer *</label>
                <select name="customer_id" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                    <option value="">-- Select Customer --</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}">{{ $c->company_name ?: $c->contact_name }} ({{ $c->customer_code }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Linked Project (Optional)</label>
                <select name="project_id" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                    <option value="">-- None --</option>
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}">{{ $p->project_code }} — {{ $p->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Currency</label>
                <select name="currency" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                    <option value="INR">INR (₹)</option>
                    <option value="USD">USD ($)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Valid Until</label>
                <input type="date" name="valid_until" value="{{ old('valid_until', now()->addDays(15)->toDateString()) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
        </div>

        <!-- Line Items -->
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-extrabold text-[#0B1F3A]">Line Items</h2>
                <button type="button" @click="items.push({ item_name: '', description: '', quantity: 1, unit_price: 0 })" class="px-3 py-1.5 rounded-lg bg-[#0B1F3A] text-white text-xs font-bold">+ Add Item</button>
            </div>
            <template x-for="(item, idx) in items" :key="idx">
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3]">
                    <div class="sm:col-span-4">
                        <input type="text" :name="'items['+idx+'][item_name]'" x-model="item.item_name" required placeholder="Item Name *" class="w-full rounded-lg border border-[#E8ECF3] px-2.5 py-1.5 text-xs bg-white">
                    </div>
                    <div class="sm:col-span-3">
                        <input type="text" :name="'items['+idx+'][description]'" x-model="item.description" placeholder="Description" class="w-full rounded-lg border border-[#E8ECF3] px-2.5 py-1.5 text-xs bg-white">
                    </div>
                    <div class="sm:col-span-2">
                        <input type="number" step="0.01" min="0.01" :name="'items['+idx+'][quantity]'" x-model="item.quantity" required placeholder="Qty" class="w-full rounded-lg border border-[#E8ECF3] px-2.5 py-1.5 text-xs bg-white">
                    </div>
                    <div class="sm:col-span-2">
                        <input type="number" step="0.01" min="0" :name="'items['+idx+'][unit_price]'" x-model="item.unit_price" required placeholder="Unit Price" class="w-full rounded-lg border border-[#E8ECF3] px-2.5 py-1.5 text-xs bg-white">
                    </div>
                    <div class="sm:col-span-1 flex items-center justify-end">
                        <button type="button" x-show="items.length > 1" @click="items.splice(idx, 1)" class="text-red-600 text-xs font-bold">✕</button>
                    </div>
                </div>
            </template>
        </div>

        <!-- Discount & GST -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 p-4 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3]">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Discount Type</label>
                <select name="discount_type" class="w-full rounded-lg border border-[#E8ECF3] px-2.5 py-2 text-xs bg-white">
                    <option value="none">None</option>
                    <option value="percentage">Percentage (%)</option>
                    <option value="fixed">Fixed Amount</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Discount Value</label>
                <input type="number" step="0.01" min="0" name="discount_value" value="0" class="w-full rounded-lg border border-[#E8ECF3] px-2.5 py-2 text-xs bg-white">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">GST Mode</label>
                <select name="tax_type" x-model="taxType" class="w-full rounded-lg border border-[#E8ECF3] px-2.5 py-2 text-xs bg-white">
                    <option value="none">No Tax</option>
                    <option value="cgst_sgst">CGST + SGST</option>
                    <option value="igst">IGST</option>
                </select>
            </div>
            <div x-show="taxType === 'cgst_sgst'">
                <label class="block text-xs font-bold text-slate-600 mb-1">CGST (%)</label>
                <input type="number" step="0.01" min="0" name="cgst_rate" value="9" class="w-full rounded-lg border border-[#E8ECF3] px-2.5 py-2 text-xs bg-white">
            </div>
            <div x-show="taxType === 'cgst_sgst'">
                <label class="block text-xs font-bold text-slate-600 mb-1">SGST (%)</label>
                <input type="number" step="0.01" min="0" name="sgst_rate" value="9" class="w-full rounded-lg border border-[#E8ECF3] px-2.5 py-2 text-xs bg-white">
            </div>
            <div x-show="taxType === 'igst'">
                <label class="block text-xs font-bold text-slate-600 mb-1">IGST (%)</label>
                <input type="number" step="0.01" min="0" name="igst_rate" value="18" class="w-full rounded-lg border border-[#E8ECF3] px-2.5 py-2 text-xs bg-white">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Terms &amp; Conditions</label>
                <textarea name="terms_conditions" rows="3" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">{{ old('terms_conditions') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Customer-Visible Notes</label>
                <textarea name="customer_notes" rows="3" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">{{ old('customer_notes') }}</textarea>
            </div>
        </div>

        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-sm font-bold transition">Create Quotation</button>
    </form>
</div>
@endsection
