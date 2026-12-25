@extends('layouts.client')

@section('title', 'Profile & Security')

@section('content')
<div class="max-w-3xl space-y-6">
    <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Profile &amp; Account Security</h1>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="rounded-2xl bg-red-50 border border-red-200 p-4 text-sm text-red-700 space-y-1">
            @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('client.profile.update') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm space-y-4">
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
                <label class="block text-xs font-bold text-slate-600 mb-1">Country</label>
                <input type="text" name="country" value="{{ old('country', $customer?->country) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Billing Address</label>
            <textarea name="billing_address" rows="2" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">{{ old('billing_address', $customer?->billing_address) }}</textarea>
        </div>
        <button type="submit" class="px-6 py-2.5 rounded-full bg-[#F4511E] text-white text-xs font-bold">Update Profile</button>
    </form>

    <form method="POST" action="{{ route('client.profile.password') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm space-y-4">
        @csrf
        <h2 class="text-base font-extrabold text-[#0B1F3A]">Change Password</h2>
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
        <button type="submit" class="px-6 py-2.5 rounded-full bg-[#0B1F3A] text-white text-xs font-bold hover:bg-[#F4511E] transition">Update Password</button>
    </form>
</div>
@endsection
