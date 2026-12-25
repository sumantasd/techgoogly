@extends('layouts.partner')

@section('title', 'Submit New Customer')

@section('content')
<div class="max-w-2xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Submit New Customer</h1>
            <p class="text-sm text-slate-500">Customer submissions are reviewed and approved by Tech Googly Admin.</p>
        </div>
        <a href="{{ route('partner.customers.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold">Back</a>
    </div>

    @if($errors->any())
        <div class="rounded-2xl bg-red-50 border border-red-200 p-4 text-sm text-red-700 space-y-1">
            @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('partner.customers.store') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Company Name</label>
                <input type="text" name="company_name" value="{{ old('company_name') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Industry</label>
                <input type="text" name="industry" value="{{ old('industry') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Contact Name *</label>
                <input type="text" name="contact_name" value="{{ old('contact_name') }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">City</label>
                <input type="text" name="city" value="{{ old('city') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Project / Requirement Notes</label>
            <textarea name="notes" rows="3" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">{{ old('notes') }}</textarea>
        </div>

        @if($partner->can_request_customer_login)
            <label class="flex items-center gap-2 text-sm font-semibold text-[#0B1F3A]">
                <input type="checkbox" name="request_login" value="1">
                <span>Request Client Portal login activation (subject to Admin approval)</span>
            </label>
        @endif

        <button type="submit" class="px-6 py-2.5 rounded-full bg-[#F4511E] hover:bg-[#E04312] text-white text-sm font-bold transition">Submit for Approval</button>
    </form>
</div>
@endsection
