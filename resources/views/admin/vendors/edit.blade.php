@extends('admin.layouts.app')

@section('title', 'Edit Vendor — ' . $vendor->vendor_name)

@section('content')
<div class="max-w-3xl space-y-6">
    <div>
        <a href="{{ route('admin.vendors.show', $vendor) }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to {{ $vendor->vendor_name }}</a>
        <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">Edit Vendor</h1>
    </div>

    <form method="POST" action="{{ route('admin.vendors.update', $vendor) }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-5">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div><label class="block text-xs font-bold mb-1">Vendor Name *</label><input type="text" name="vendor_name" value="{{ old('vendor_name', $vendor->vendor_name) }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm"></div>
            <div>
                <label class="block text-xs font-bold mb-1">Vendor Type *</label>
                <select name="vendor_type" required class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
                    @foreach(\App\Models\Vendor::VENDOR_TYPES as $k => $label)
                        <option value="{{ $k }}" @selected(old('vendor_type', $vendor->vendor_type) === $k)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div><label class="block text-xs font-bold mb-1">Company Name</label><input type="text" name="company_name" value="{{ old('company_name', $vendor->company_name) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-bold mb-1">Contact Person</label><input type="text" name="contact_person" value="{{ old('contact_person', $vendor->contact_person) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-bold mb-1">Mobile</label><input type="text" name="mobile" value="{{ old('mobile', $vendor->mobile) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-bold mb-1">Email</label><input type="email" name="email" value="{{ old('email', $vendor->email) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-bold mb-1">GSTIN</label><input type="text" name="gstin" value="{{ old('gstin', $vendor->gstin) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm uppercase"></div>
            <div>
                <label class="block text-xs font-bold mb-1">Status</label>
                <select name="status" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
                    @foreach(\App\Models\Vendor::STATUSES as $k => $label)
                        <option value="{{ $k }}" @selected(old('status', $vendor->status) === $k)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2"><label class="block text-xs font-bold mb-1">Billing Address</label><textarea name="billing_address" rows="2" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">{{ old('billing_address', $vendor->billing_address) }}</textarea></div>
        </div>

        @if($canViewFinancial)
            <div class="pt-4 border-t border-[#E8ECF3] space-y-3">
                <h2 class="text-sm font-extrabold text-[#0B1F3A]">Bank &amp; Tax Details</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div><label class="block text-xs font-bold mb-1">PAN (Saved: {{ $vendor->pan_masked ?: 'None' }})</label><input type="text" name="pan_number" placeholder="Leave blank to keep existing" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm uppercase"></div>
                    <div><label class="block text-xs font-bold mb-1">Account Holder</label><input type="text" name="bank_account_name" value="{{ old('bank_account_name', $vendor->bank_account_name) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm"></div>
                    <div><label class="block text-xs font-bold mb-1">Account # (Saved: {{ $vendor->bank_account_masked ?: 'None' }})</label><input type="text" name="bank_account_number" placeholder="Leave blank to keep existing" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm"></div>
                    <div><label class="block text-xs font-bold mb-1">IFSC</label><input type="text" name="bank_ifsc" value="{{ old('bank_ifsc', $vendor->bank_ifsc) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm uppercase"></div>
                    <div><label class="block text-xs font-bold mb-1">Bank Name</label><input type="text" name="bank_name" value="{{ old('bank_name', $vendor->bank_name) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm"></div>
                    <div><label class="block text-xs font-bold mb-1">Branch</label><input type="text" name="bank_branch" value="{{ old('bank_branch', $vendor->bank_branch) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm"></div>
                </div>
            </div>
        @endif

        <div class="flex justify-end">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold cursor-pointer">Save Vendor</button>
        </div>
    </form>
</div>
@endsection
