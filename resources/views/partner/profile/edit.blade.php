@extends('layouts.partner')

@section('title', 'Partner Profile & Security')

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">Account Settings</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] mt-0.5">Partner Profile &amp; Security</h1>
            <p class="text-sm text-slate-500">Manage your contact details and account password. Partner tier and commission terms are managed by Tech Googly Admin.</p>
        </div>
        <a href="{{ route('partner.kyc.index') }}" class="px-4 py-2 rounded-xl bg-[#0B1F3A] hover:bg-[#F4511E] text-white text-xs font-bold transition w-fit">Partner KYC Status →</a>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700 space-y-1">
            @foreach($errors->all() as $err)<p>{{ $err }}</p>@endforeach
        </div>
    @endif

    <!-- Partner Tier Summary Strip -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4 shadow-xs">
            <p class="text-[10px] font-bold uppercase text-slate-400">Partner Code</p>
            <p class="text-base font-mono font-extrabold text-[#0B1F3A] mt-1">{{ $partner->partner_code }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4 shadow-xs">
            <p class="text-[10px] font-bold uppercase text-slate-400">Commission Structure</p>
            <p class="text-base font-extrabold text-[#F4511E] mt-1">{{ ucfirst($partner->commission_type ?: 'percentage') }} ({{ number_format((float) ($partner->commission_rate ?? $partner->default_commission_rate ?? 0), 2) }}{{ ($partner->commission_type ?? 'percentage') === 'percentage' ? '%' : ' INR' }})</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4 shadow-xs">
            <p class="text-[10px] font-bold uppercase text-slate-400">Account Status</p>
            <p class="text-base font-extrabold text-emerald-700 capitalize mt-1">{{ $partner->status }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('partner.profile.update') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4">
        @csrf
        <h2 class="text-base font-extrabold text-[#0B1F3A] pb-2 border-b border-[#E8ECF3]">Contact &amp; Business Information</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div><label class="block text-xs font-bold text-slate-600 mb-1.5">Contact Name <span class="text-red-500">*</span></label><input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1.5">Company Name <span class="text-red-500">*</span></label><input type="text" name="company_name" value="{{ old('company_name', $partner->company_name) }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1.5">Email (Read-Only)</label><input type="email" value="{{ $user->email }}" disabled class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 py-2.5 text-sm text-slate-500"></div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1.5">Phone</label><input type="text" name="phone" value="{{ old('phone', $partner->phone) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1.5">City</label><input type="text" name="city" value="{{ old('city', $partner->city) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1.5">State</label><input type="text" name="state" value="{{ old('state', $partner->state) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1.5">Country</label><input type="text" name="country" value="{{ old('country', $partner->country) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1.5">Website URL</label><input type="url" name="website_url" value="{{ old('website_url', $partner->website_url) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm"></div>
            <div class="sm:col-span-2"><label class="block text-xs font-bold text-slate-600 mb-1.5">Address</label><textarea name="address" rows="2" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">{{ old('address', $partner->address) }}</textarea></div>
        </div>
        <div class="flex justify-end"><button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0B1F3A] hover:bg-[#F4511E] text-white text-xs font-bold cursor-pointer transition">Save Profile</button></div>
    </form>

    <form id="password-section" method="POST" action="{{ route('partner.profile.password') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4">
        @csrf
        <h2 class="text-base font-extrabold text-[#0B1F3A] pb-2 border-b border-[#E8ECF3]">Change Password &amp; Security</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div><label class="block text-xs font-bold text-slate-600 mb-1.5">Current Password <span class="text-red-500">*</span></label><input type="password" name="current_password" required class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1.5">New Password <span class="text-red-500">*</span></label><input type="password" name="password" required class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1.5">Confirm Password <span class="text-red-500">*</span></label><input type="password" name="password_confirmation" required class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm"></div>
        </div>
        <div class="flex justify-end"><button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold cursor-pointer transition">Update Password</button></div>
    </form>
</div>
@endsection
