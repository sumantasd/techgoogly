@extends('layouts.client')

@section('title', 'Profile & Security')

@section('content')
<div class="max-w-4xl space-y-6">
    <x-client.page-header eyebrow="Account Management" title="Profile & Security" subtitle="Manage your contact details, billing address, and portal password." />

    @if($errors->any())
        <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-xs sm:text-sm text-rose-700 space-y-1">
            @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
        </div>
    @endif

    @if($customer)
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
            <div><span class="text-slate-400 block">Customer ID</span><strong class="font-mono text-[#0B1F3A]">{{ $customer->customer_code }}</strong></div>
            <div><span class="text-slate-400 block">Company Name</span><strong class="text-[#0B1F3A]">{{ $customer->company_name ?: '—' }}</strong></div>
            <div><span class="text-slate-400 block">Email Address</span><strong class="text-[#0B1F3A]">{{ $user->email }}</strong></div>
        </div>
    @endif

    <form method="POST" action="{{ route('client.profile.update') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4">
        @csrf
        <h2 class="text-base font-extrabold text-[#0B1F3A]">Contact &amp; Billing Details</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Full Name *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">City</label>
                <input type="text" name="city" value="{{ old('city', $customer?->city) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">State</label>
                <input type="text" name="state" value="{{ old('state', $customer?->state) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Country</label>
                <input type="text" name="country" value="{{ old('country', $customer?->country) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            @if($customer?->alternate_phone)
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Alternate Phone</label>
                    <input type="text" value="{{ $customer->alternate_phone }}" readonly class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 py-2 text-sm text-slate-500">
                </div>
            @endif
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Billing Address</label>
            <textarea name="billing_address" rows="2" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">{{ old('billing_address', $customer?->billing_address) }}</textarea>
        </div>
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white text-xs font-extrabold cursor-pointer">Update Profile</button>
    </form>

    <form method="POST" action="{{ route('client.profile.password') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4">
        @csrf
        <h2 class="text-base font-extrabold text-[#0B1F3A]">Security &amp; Password</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Current Password</label>
                <input type="password" name="current_password" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">New Password</label>
                <input type="password" name="password" required minlength="8" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" required minlength="8" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
        </div>
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0B1F3A] hover:bg-[#F4511E] text-white text-xs font-extrabold transition cursor-pointer">Update Password</button>
    </form>
</div>
@endsection
