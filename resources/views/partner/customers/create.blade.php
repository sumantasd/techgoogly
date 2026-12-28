@extends('layouts.partner')

@section('title', 'Submit New Customer')

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">Referral Onboarding</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] mt-0.5">Submit New Customer</h1>
            <p class="text-sm text-slate-500">Customer submissions are reviewed and approved by Tech Googly Admin.</p>
        </div>
        <a href="{{ route('partner.customers.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold w-fit hover:border-[#0B1F3A] transition">← Back to Customers</a>
    </div>

    @if($errors->any())
        <div class="rounded-2xl bg-red-50 border border-red-200 p-4 text-sm text-red-700 space-y-1">
            @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('partner.customers.store') }}" class="space-y-6">
        @csrf

        <!-- Company Information -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4">
            <h2 class="text-sm font-extrabold text-[#0B1F3A] pb-2 border-b border-[#E8ECF3]">A. Company Information</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Company Name</label>
                    <input type="text" name="company_name" value="{{ old('company_name') }}" placeholder="e.g. Acme Pvt Ltd"
                           class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#0B1F3A] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Industry</label>
                    <input type="text" name="industry" value="{{ old('industry') }}" placeholder="e.g. Retail / Healthcare"
                           class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#0B1F3A] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">GSTIN (Optional)</label>
                    <input type="text" name="gstin" value="{{ old('gstin') }}" placeholder="e.g. 19AAAAA0000A1Z5"
                           class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm font-mono focus:border-[#0B1F3A] focus:outline-none">
                </div>
            </div>
        </div>

        <!-- Primary Contact Information -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4">
            <h2 class="text-sm font-extrabold text-[#0B1F3A] pb-2 border-b border-[#E8ECF3]">B. Primary Contact Information</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Contact Name <span class="text-red-500">*</span></label>
                    <input type="text" name="contact_name" value="{{ old('contact_name') }}" required
                           class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#0B1F3A] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Email Address <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#0B1F3A] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+91 9876543210"
                           class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#0B1F3A] focus:outline-none">
                </div>
            </div>
        </div>

        <!-- Address Information -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4">
            <h2 class="text-sm font-extrabold text-[#0B1F3A] pb-2 border-b border-[#E8ECF3]">C. Address &amp; Location</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">City</label>
                    <input type="text" name="city" value="{{ old('city') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">State</label>
                    <input type="text" name="state" value="{{ old('state') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Country</label>
                    <input type="text" name="country" value="{{ old('country', 'India') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Billing Address</label>
                <textarea name="billing_address" rows="2" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">{{ old('billing_address') }}</textarea>
            </div>
        </div>

        <!-- Business Details & Portal Access -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4">
            <h2 class="text-sm font-extrabold text-[#0B1F3A] pb-2 border-b border-[#E8ECF3]">D. Business Requirements</h2>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Project / Requirement Notes</label>
                <textarea name="notes" rows="3" placeholder="Describe required services, timeline, or project scope..."
                          class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">{{ old('notes') }}</textarea>
            </div>

            @if($partner->can_request_customer_login)
                <label class="flex items-center gap-2.5 p-3.5 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] text-sm font-semibold text-[#0B1F3A] cursor-pointer">
                    <input type="checkbox" name="request_login" value="1" class="rounded border-slate-300 text-[#F4511E] focus:ring-[#F4511E]">
                    <span>Request Client Portal login activation (subject to Admin approval)</span>
                </label>
            @endif
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('partner.customers.index') }}" class="px-5 py-2.5 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-slate-600">Cancel</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-sm font-bold shadow-sm transition cursor-pointer">Submit Customer for Approval</button>
        </div>
    </form>
</div>
@endsection
