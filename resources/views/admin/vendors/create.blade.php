@extends('admin.layouts.app')

@section('title', 'New Vendor')

@section('content')
<div class="max-w-3xl space-y-6">
    <div>
        <a href="{{ route('admin.vendors.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to Vendors</a>
        <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">Add New Vendor</h1>
    </div>

    @if($errors->any())
        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            @foreach($errors->all() as $err)<p>{{ $err }}</p>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.vendors.store') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-5">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Vendor Name <span class="text-red-500">*</span></label>
                <input type="text" name="vendor_name" value="{{ old('vendor_name') }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Vendor Type <span class="text-red-500">*</span></label>
                <select name="vendor_type" required class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
                    @foreach(\App\Models\Vendor::VENDOR_TYPES as $k => $label)
                        <option value="{{ $k }}" @selected(old('vendor_type') === $k)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Company Name</label>
                <input type="text" name="company_name" value="{{ old('company_name') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Contact Person</label>
                <input type="text" name="contact_person" value="{{ old('contact_person') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Mobile</label>
                <input type="text" name="mobile" value="{{ old('mobile') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">GSTIN</label>
                <input type="text" name="gstin" value="{{ old('gstin') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm uppercase">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Opening Balance (₹)</label>
                <input type="number" step="0.01" min="0" name="opening_balance" value="{{ old('opening_balance', 0) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Billing Address</label>
                <textarea name="billing_address" rows="2" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">{{ old('billing_address') }}</textarea>
            </div>
        </div>

        @if(auth()->user()->hasPermission('vendors.view_financial'))
            <div class="pt-4 border-t border-[#E8ECF3] space-y-3">
                <h2 class="text-sm font-extrabold text-[#0B1F3A]">Bank &amp; Tax Details (Restricted)</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div><label class="block text-xs font-bold mb-1">PAN Number</label><input type="text" name="pan_number" value="{{ old('pan_number') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm uppercase"></div>
                    <div><label class="block text-xs font-bold mb-1">Account Holder Name</label><input type="text" name="bank_account_name" value="{{ old('bank_account_name') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm"></div>
                    <div><label class="block text-xs font-bold mb-1">Account Number</label><input type="text" name="bank_account_number" value="{{ old('bank_account_number') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm"></div>
                    <div><label class="block text-xs font-bold mb-1">IFSC Code</label><input type="text" name="bank_ifsc" value="{{ old('bank_ifsc') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm uppercase"></div>
                    <div><label class="block text-xs font-bold mb-1">Bank Name</label><input type="text" name="bank_name" value="{{ old('bank_name') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm"></div>
                    <div><label class="block text-xs font-bold mb-1">Branch</label><input type="text" name="bank_branch" value="{{ old('bank_branch') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm"></div>
                </div>
            </div>
        @endif

        <div class="flex justify-end">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] text-white text-xs font-bold cursor-pointer">Create Vendor</button>
        </div>
    </form>
</div>
@endsection
