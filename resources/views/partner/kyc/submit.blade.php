@extends('layouts.partner')

@section('title', 'Submit Partner KYC')

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('partner.kyc.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to KYC Dashboard</a>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] mt-1">Submit Partner KYC</h1>
            <p class="text-sm text-slate-500">Provide accurate business or individual verification details and upload supporting documents.</p>
        </div>
    </div>

    @if($errors->any())
        <div class="rounded-2xl bg-red-50 border border-red-200 p-4 text-sm text-red-700 space-y-1">
            @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('partner.kyc.save') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Profile Type -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4">
            <h2 class="text-sm font-extrabold text-[#0B1F3A] pb-2 border-b border-[#E8ECF3]">1. KYC Profile Type &amp; Identity</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">KYC Type <span class="text-red-500">*</span></label>
                    <select name="kyc_type" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm bg-white">
                        <option value="business" @selected(old('kyc_type', $profile->kyc_type) === 'business')>Business / Agency</option>
                        <option value="individual" @selected(old('kyc_type', $profile->kyc_type) === 'individual')>Individual Partner</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Full Legal Name</label>
                    <input type="text" name="full_legal_name" value="{{ old('full_legal_name', $profile->full_legal_name) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">PAN Number {{ $profile->pan_masked ? '(Current: '.$profile->pan_masked.')' : '' }}</label>
                    <input type="text" name="pan_number" value="{{ old('pan_number') }}" placeholder="ABCDE1234F" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm font-mono uppercase">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Contact Email</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email', $profile->contact_email) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Mobile Number</label>
                    <input type="text" name="mobile_number" value="{{ old('mobile_number', $profile->mobile_number) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Identity Proof Type</label>
                    <select name="identity_proof_type" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm bg-white">
                        <option value="">Select Proof Type</option>
                        @foreach(\App\Models\CustomerKycProfile::IDENTITY_PROOF_TYPES as $k => $label)
                            <option value="{{ $k }}" @selected(old('identity_proof_type', $profile->identity_proof_type) === $k)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Business Details -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4">
            <h2 class="text-sm font-extrabold text-[#0B1F3A] pb-2 border-b border-[#E8ECF3]">2. Business / Agency Details</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Business Name</label>
                    <input type="text" name="business_name" value="{{ old('business_name', $profile->business_name) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Business Type</label>
                    <input type="text" name="business_type" value="{{ old('business_type', $profile->business_type) }}" placeholder="e.g. Proprietorship / Pvt Ltd" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Registration Number</label>
                    <input type="text" name="registration_number" value="{{ old('registration_number', $profile->registration_number) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">GSTIN</label>
                    <input type="text" name="gstin" value="{{ old('gstin', $profile->gstin) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Authorized Representative</label>
                    <input type="text" name="authorized_rep_name" value="{{ old('authorized_rep_name', $profile->authorized_rep_name) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Designation</label>
                    <input type="text" name="authorized_rep_designation" value="{{ old('authorized_rep_designation', $profile->authorized_rep_designation) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Registered Office / Residential Address</label>
                <textarea name="registered_office_address" rows="2" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">{{ old('registered_office_address', $profile->registered_office_address) }}</textarea>
            </div>
        </div>

        <!-- Document Uploads -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4">
            <h2 class="text-sm font-extrabold text-[#0B1F3A] pb-2 border-b border-[#E8ECF3]">3. KYC Document Upload (PDF, JPG, PNG, WEBP — max 5MB)</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach(\App\Models\CustomerKycDocument::TYPES as $docKey => $docLabel)
                    <div class="p-3.5 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3]">
                        <label class="block text-xs font-bold text-[#0B1F3A] mb-1.5">{{ $docLabel }}</label>
                        <input type="file" name="documents[{{ $docKey }}]" class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-white file:text-[#0B1F3A]">
                    </div>
                @endforeach
            </div>
        </div>

        @if($profile->status === 'more_info_required')
            <div class="bg-white rounded-2xl border border-orange-200 p-5 shadow-xs space-y-2">
                <label class="block text-xs font-bold text-orange-800">Response to Admin Information Request</label>
                <textarea name="customer_response" rows="3" placeholder="Provide clarification or details requested by Admin..." class="w-full rounded-xl border border-orange-200 px-3.5 py-2.5 text-sm">{{ old('customer_response') }}</textarea>
            </div>
        @endif

        <div class="flex flex-col sm:flex-row justify-end gap-3">
            <button type="submit" name="action" value="draft" class="px-5 py-2.5 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A] hover:border-[#0B1F3A] cursor-pointer">Save Draft</button>
            <button type="submit" name="action" value="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-sm cursor-pointer transition">Submit KYC for Verification</button>
        </div>
    </form>
</div>
@endsection
