@extends('admin.layouts.app')

@section('title', 'Create Channel Partner')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Create Channel Partner</h1>
        <a href="{{ route('admin.partners.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Back</a>
    </div>

    @if($errors->any())
        <div class="rounded-2xl bg-red-50 border border-red-200 p-4 text-sm text-red-700 space-y-1">
            @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.partners.store') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Partner Company Name *</label>
                <input type="text" name="company_name" value="{{ old('company_name') }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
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
                <label class="block text-xs font-bold text-slate-600 mb-1">PAN / GSTIN</label>
                <input type="text" name="pan_gstin" value="{{ old('pan_gstin') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Website URL</label>
                <input type="url" name="website_url" value="{{ old('website_url') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">City</label>
                <input type="text" name="city" value="{{ old('city') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Country</label>
                <input type="text" name="country" value="{{ old('country', 'India') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Address</label>
            <textarea name="address" rows="2" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">{{ old('address') }}</textarea>
        </div>

        <div class="space-y-2 pt-1">
            <label class="flex items-center gap-2 text-sm font-semibold text-[#0B1F3A]">
                <input type="checkbox" name="can_request_customer_login" value="1">
                <span>Allow Partner to request Customer Portal logins when submitting customers</span>
            </label>
            <label class="flex items-center gap-2 text-sm font-semibold text-[#0B1F3A]">
                <input type="checkbox" name="send_invite" value="1" checked>
                <span>Create Partner Portal login &amp; generate invitation immediately</span>
            </label>
        </div>

        <div class="pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-sm font-bold transition">Create Channel Partner</button>
        </div>
    </form>
</div>
@endsection
