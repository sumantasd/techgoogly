@extends('admin.layouts.app')

@section('title', 'Edit Channel Partner')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Edit Partner — {{ $partner->partner_code }}</h1>
        <a href="{{ route('admin.partners.show', $partner) }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Back</a>
    </div>

    @if($errors->any())
        <div class="rounded-2xl bg-red-50 border border-red-200 p-4 text-sm text-red-700 space-y-1">
            @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.partners.update', $partner) }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Partner Company Name *</label>
                <input type="text" name="company_name" value="{{ old('company_name', $partner->company_name) }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Contact Name *</label>
                <input type="text" name="contact_name" value="{{ old('contact_name', $partner->contact_name) }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Email *</label>
                <input type="email" name="email" value="{{ old('email', $partner->email) }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $partner->phone) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">PAN / GSTIN</label>
                <input type="text" name="pan_gstin" value="{{ old('pan_gstin', $partner->pan_gstin) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Website URL</label>
                <input type="url" name="website_url" value="{{ old('website_url', $partner->website_url) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">City</label>
                <input type="text" name="city" value="{{ old('city', $partner->city) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Country</label>
                <input type="text" name="country" value="{{ old('country', $partner->country) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Address</label>
            <textarea name="address" rows="2" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">{{ old('address', $partner->address) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Commission Type</label>
                <select name="commission_type" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                    <option value="none" @selected(old('commission_type', $partner->commission_type ?? 'none') === 'none')>None</option>
                    <option value="percentage" @selected(old('commission_type', $partner->commission_type) === 'percentage')>Percentage (%)</option>
                    <option value="fixed" @selected(old('commission_type', $partner->commission_type) === 'fixed')>Fixed Amount</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Commission Rate</label>
                <input type="number" step="0.01" min="0" name="commission_rate" value="{{ old('commission_rate', $partner->commission_rate ?? 0) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
        </div>

        <label class="flex items-center gap-2 text-sm font-semibold text-[#0B1F3A]">
            <input type="checkbox" name="can_request_customer_login" value="1" @checked($partner->can_request_customer_login)>
            <span>Allow Partner to request Customer Portal logins</span>
        </label>

        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-sm font-bold transition">Save Changes</button>
    </form>
</div>
@endsection
