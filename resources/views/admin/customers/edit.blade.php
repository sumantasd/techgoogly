@extends('admin.layouts.app')

@section('title', 'Edit Customer')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Edit Customer — {{ $customer->customer_code }}</h1>
        <a href="{{ route('admin.customers.show', $customer) }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Back</a>
    </div>

    @if($errors->any())
        <div class="rounded-2xl bg-red-50 border border-red-200 p-4 text-sm text-red-700 space-y-1">
            @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.customers.update', $customer) }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Company Name</label>
                <input type="text" name="company_name" value="{{ old('company_name', $customer->company_name) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Industry</label>
                <input type="text" name="industry" value="{{ old('industry', $customer->industry) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Primary Contact Name *</label>
                <input type="text" name="contact_name" value="{{ old('contact_name', $customer->contact_name) }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Email *</label>
                <input type="email" name="email" value="{{ old('email', $customer->email) }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">GSTIN</label>
                <input type="text" name="gstin" value="{{ old('gstin', $customer->gstin) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">City</label>
                <input type="text" name="city" value="{{ old('city', $customer->city) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">State</label>
                <input type="text" name="state" value="{{ old('state', $customer->state) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Country</label>
                <input type="text" name="country" value="{{ old('country', $customer->country) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Billing Address</label>
            <textarea name="billing_address" rows="2" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">{{ old('billing_address', $customer->billing_address) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Lifecycle Stage</label>
                <select name="lifecycle_stage" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                    @foreach(['onboarding' => 'Onboarding', 'active' => 'Active', 'at_risk' => 'At Risk', 'churned' => 'Churned', 'archived' => 'Archived'] as $val => $lbl)
                        <option value="{{ $val }}" @selected(old('lifecycle_stage', $customer->lifecycle_stage ?? 'onboarding') === $val)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Assigned Internal Staff</label>
                <select name="assigned_staff_id" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                    <option value="">-- Unassigned --</option>
                    @foreach($staffUsers as $staff)
                        <option value="{{ $staff->id }}" @selected((int) old('assigned_staff_id', $customer->assigned_staff_id) === (int) $staff->id)>{{ $staff->name }} ({{ $staff->role }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Internal Notes</label>
            <textarea name="notes" rows="2" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">{{ old('notes', $customer->notes) }}</textarea>
        </div>

        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-sm font-bold transition">Save Changes</button>
    </form>
</div>
@endsection
