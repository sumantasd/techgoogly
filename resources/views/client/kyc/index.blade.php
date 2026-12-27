@extends('layouts.client')

@section('title', 'My KYC Verification')

@section('content')
@php
    $statusColors = [
        'not_submitted' => 'bg-slate-100 text-slate-700 border-slate-200',
        'draft' => 'bg-slate-100 text-slate-700 border-slate-200',
        'submitted' => 'bg-blue-50 text-blue-700 border-blue-200',
        'under_review' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
        'more_info_required' => 'bg-amber-50 text-amber-800 border-amber-200',
        'verified' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'rejected' => 'bg-red-50 text-red-700 border-red-200',
    ];
    $badgeClass = $statusColors[$profile->status] ?? 'bg-slate-100 text-slate-700 border-slate-200';

    $isBiz = old('kyc_type', $profile->kyc_type) === 'business';
    $docsByType = $profile->documents->groupBy('document_type');

    $requiredChecks = $isBiz
        ? [!empty($profile->business_name), !empty($profile->gstin) || !empty($profile->registration_number), !empty($profile->registered_office_address), $profile->documents->isNotEmpty()]
        : [!empty($profile->full_legal_name), !empty($profile->pan_masked), !empty($profile->residential_address), $profile->documents->isNotEmpty()];
    $completedCount = collect($requiredChecks)->filter()->count();
    $progressPct = (int) round(($completedCount / max(1, count($requiredChecks))) * 100);
@endphp

<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">My KYC Verification</h1>
            <p class="text-sm text-slate-500 mt-0.5">Complete your identity or business verification to keep your account compliant.</p>
        </div>
        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border text-xs font-bold {{ $badgeClass }}">
            <span class="w-2 h-2 rounded-full bg-current"></span>
            {{ $profile->statusLabel() }}
        </span>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-medium">
            {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            <p class="font-bold mb-1">Please fix the following issues:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Status & Completion Banner -->
    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-1">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">KYC Completion Progress</p>
                <p class="text-lg font-extrabold text-[#0B1F3A]">{{ $progressPct }}% Complete</p>
                <p class="text-xs text-slate-500">
                    @if($profile->status === 'verified')
                        Your KYC profile was verified{{ $profile->verified_at ? ' on ' . $profile->verified_at->format('d M Y') : '' }}.
                        Note: Editing key identity details later will require re-verification.
                    @elseif($profile->status === 'under_review' || $profile->status === 'submitted')
                        Our compliance team is reviewing your submitted details and documents.
                    @elseif($profile->status === 'more_info_required')
                        Action required: Please review the feedback below, update your details/documents, and resubmit.
                    @elseif($profile->status === 'rejected')
                        Your previous submission was rejected. Update the requested details and resubmit for review.
                    @else
                        Select your KYC type, fill in the required information, and upload supporting documents.
                    @endif
                </p>
            </div>
            <div class="w-full md:w-64">
                <div class="h-2.5 w-full rounded-full bg-slate-100 overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-300 {{ $profile->status === 'verified' ? 'bg-emerald-500' : 'bg-[#F4511E]' }}" style="width: {{ $progressPct }}%"></div>
                </div>
                <div class="flex justify-between text-[11px] text-slate-400 font-semibold mt-1.5">
                    <span>Type: {{ ucfirst($profile->kyc_type) }}</span>
                    @if($profile->pan_masked)
                        <span>PAN: {{ $profile->pan_masked }}</span>
                    @endif
                </div>
            </div>
        </div>

        @if($profile->status === 'more_info_required' && $profile->info_request_message)
            <div class="mt-4 rounded-xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-900">
                <p class="font-bold text-xs uppercase tracking-wider text-amber-700 mb-1">Additional Information Requested</p>
                <p>{{ $profile->info_request_message }}</p>
            </div>
        @endif

        @if($profile->status === 'rejected' && $profile->rejection_reason)
            <div class="mt-4 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-800">
                <p class="font-bold text-xs uppercase tracking-wider text-red-700 mb-1">Rejection Reason</p>
                <p>{{ $profile->rejection_reason }}</p>
            </div>
        @endif

        @if($profile->review_notes)
            <div class="mt-3 rounded-xl bg-slate-50 border border-[#E8ECF3] p-4 text-sm text-slate-700">
                <p class="font-bold text-xs uppercase tracking-wider text-slate-500 mb-1">Reviewer Feedback</p>
                <p>{{ $profile->review_notes }}</p>
            </div>
        @endif
    </div>

    <!-- KYC Form -->
    <form method="POST" action="{{ route('client.kyc.save') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Step 1: KYC Type -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4">
            <div>
                <h2 class="text-base font-extrabold text-[#0B1F3A]">1. Account / KYC Type</h2>
                <p class="text-xs text-slate-500">Choose whether this account belongs to an individual or a registered business.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <label class="flex items-start gap-3 p-4 rounded-xl border cursor-pointer transition {{ !$isBiz ? 'border-[#F4511E] bg-[#F4511E]/5' : 'border-[#E8ECF3] hover:border-slate-300' }}">
                    <input type="radio" name="kyc_type" value="individual" class="mt-1 text-[#F4511E]" {{ !$isBiz ? 'checked' : '' }} onchange="toggleKycType('individual')">
                    <div>
                        <p class="text-sm font-bold text-[#0B1F3A]">Individual Customer</p>
                        <p class="text-xs text-slate-500">Personal identity proof, PAN, and residential address.</p>
                    </div>
                </label>
                <label class="flex items-start gap-3 p-4 rounded-xl border cursor-pointer transition {{ $isBiz ? 'border-[#F4511E] bg-[#F4511E]/5' : 'border-[#E8ECF3] hover:border-slate-300' }}">
                    <input type="radio" name="kyc_type" value="business" class="mt-1 text-[#F4511E]" {{ $isBiz ? 'checked' : '' }} onchange="toggleKycType('business')">
                    <div>
                        <p class="text-sm font-bold text-[#0B1F3A]">Business / Company Customer</p>
                        <p class="text-xs text-slate-500">Company registration, GSTIN, PAN, and authorized representative.</p>
                    </div>
                </label>
            </div>
        </div>

        <!-- Step 2A: Individual Details -->
        <div id="individualSection" class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4 {{ $isBiz ? 'hidden' : '' }}">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">2. Individual KYC Details</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Full Legal Name <span class="text-red-500">*</span></label>
                    <input type="text" name="full_legal_name" value="{{ old('full_legal_name', $profile->full_legal_name ?? $customer->contact_name) }}"
                           class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#F4511E] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Date of Birth</label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth', optional($profile->date_of_birth)->format('Y-m-d')) }}"
                           class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#F4511E] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Contact Email</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email', $profile->contact_email ?? $customer->email) }}"
                           class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#F4511E] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Mobile Number</label>
                    <input type="text" name="mobile_number" value="{{ old('mobile_number', $profile->mobile_number ?? $customer->phone) }}"
                           class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#F4511E] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Identity Proof Type</label>
                    <select name="identity_proof_type" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#F4511E] focus:outline-none">
                        <option value="">Select Identity Proof</option>
                        @foreach(\App\Models\CustomerKycProfile::IDENTITY_PROOF_TYPES as $key => $label)
                            <option value="{{ $key }}" @selected(old('identity_proof_type', $profile->identity_proof_type) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">
                        PAN Number
                        @if($profile->pan_masked)
                            <span class="text-[11px] font-semibold text-emerald-700 ml-1">(Saved: {{ $profile->pan_masked }})</span>
                        @endif
                    </label>
                    <input type="text" name="pan_number" value="{{ old('pan_number') }}" placeholder="{{ $profile->pan_masked ? 'Leave blank to keep ' . $profile->pan_masked : 'ABCDE1234F' }}"
                           class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm uppercase focus:border-[#F4511E] focus:outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Residential Address</label>
                    <textarea name="residential_address" rows="3" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#F4511E] focus:outline-none">{{ old('residential_address', $profile->residential_address ?? $customer->address) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Step 2B: Business Details -->
        <div id="businessSection" class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4 {{ $isBiz ? '' : 'hidden' }}">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">2. Business / Company KYC Details</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Business / Company Name <span class="text-red-500">*</span></label>
                    <input type="text" name="business_name" value="{{ old('business_name', $profile->business_name ?? $customer->company_name) }}"
                           class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#F4511E] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Business Type</label>
                    <select name="business_type" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#F4511E] focus:outline-none">
                        <option value="">Select Type</option>
                        @foreach(['Proprietorship', 'Partnership', 'LLP', 'Private Limited', 'Public Limited', 'OPC', 'Trust / NGO'] as $bType)
                            <option value="{{ $bType }}" @selected(old('business_type', $profile->business_type) === $bType)>{{ $bType }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Registration / CIN Number</label>
                    <input type="text" name="registration_number" value="{{ old('registration_number', $profile->registration_number) }}"
                           class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#F4511E] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">GSTIN</label>
                    <input type="text" name="gstin" value="{{ old('gstin', $profile->gstin ?? $customer->gstin) }}"
                           class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm uppercase focus:border-[#F4511E] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">
                        Company PAN
                        @if($profile->pan_masked)
                            <span class="text-[11px] font-semibold text-emerald-700 ml-1">(Saved: {{ $profile->pan_masked }})</span>
                        @endif
                    </label>
                    <input type="text" name="pan_number" value="{{ old('pan_number') }}" placeholder="{{ $profile->pan_masked ? 'Leave blank to keep ' . $profile->pan_masked : 'ABCDE1234F' }}"
                           class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm uppercase focus:border-[#F4511E] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Business Email</label>
                    <input type="email" name="business_email" value="{{ old('business_email', $profile->business_email ?? $customer->email) }}"
                           class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#F4511E] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Business Phone</label>
                    <input type="text" name="business_phone" value="{{ old('business_phone', $profile->business_phone ?? $customer->phone) }}"
                           class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#F4511E] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Authorized Representative Name</label>
                    <input type="text" name="authorized_rep_name" value="{{ old('authorized_rep_name', $profile->authorized_rep_name ?? $customer->contact_name) }}"
                           class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#F4511E] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Representative Designation</label>
                    <input type="text" name="authorized_rep_designation" value="{{ old('authorized_rep_designation', $profile->authorized_rep_designation) }}"
                           class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#F4511E] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Representative Contact</label>
                    <input type="text" name="authorized_rep_contact" value="{{ old('authorized_rep_contact', $profile->authorized_rep_contact) }}"
                           class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#F4511E] focus:outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Registered Office Address</label>
                    <textarea name="registered_office_address" rows="3" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#F4511E] focus:outline-none">{{ old('registered_office_address', $profile->registered_office_address ?? $customer->address) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Step 3: Documents -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4">
            <div>
                <h2 class="text-base font-extrabold text-[#0B1F3A]">3. Private KYC Document Uploads</h2>
                <p class="text-xs text-slate-500">Accepted formats: PDF, JPG, PNG, WEBP (max 5 MB each). Stored securely in private storage.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach(\App\Models\CustomerKycDocument::TYPES as $docType => $docLabel)
                    <div class="rounded-xl border border-[#E8ECF3] p-4 space-y-2 bg-slate-50/50">
                        <label class="block text-xs font-bold text-[#0B1F3A]">{{ $docLabel }}</label>
                        <input type="file" name="documents[{{ $docType }}]" accept=".pdf,.jpg,.jpeg,.png,.webp"
                               class="block w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#0B1F3A] file:text-white hover:file:bg-[#16345C]">
                        @if($docsByType->has($docType))
                            <div class="pt-1 space-y-1">
                                @foreach($docsByType->get($docType) as $doc)
                                    <div class="flex items-center justify-between text-xs bg-white rounded-lg border border-[#E8ECF3] px-2.5 py-1.5">
                                        <span class="truncate font-medium text-slate-700">{{ $doc->original_name }}</span>
                                        <a href="{{ route('client.kyc.documents.download', $doc) }}" class="text-[#F4511E] font-bold hover:underline shrink-0 ml-2">Download</a>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            @if(in_array($profile->status, ['more_info_required', 'rejected'], true))
                <div>
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Response / Clarification Note for Reviewer</label>
                    <textarea name="customer_response" rows="2" placeholder="Explain what was updated or respond to the reviewer's request..."
                              class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#F4511E] focus:outline-none">{{ old('customer_response', $profile->customer_response) }}</textarea>
                </div>
            @endif
        </div>

        <!-- Actions -->
        <div class="flex flex-wrap items-center justify-end gap-3">
            <button type="submit" name="action" value="draft"
                    class="px-5 py-2.5 rounded-xl border border-[#E8ECF3] bg-white hover:bg-slate-50 text-[#0B1F3A] text-xs font-bold cursor-pointer transition">
                Save as Draft
            </button>
            <button type="submit" name="action" value="submit"
                    class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-sm cursor-pointer transition">
                {{ in_array($profile->status, ['more_info_required', 'rejected'], true) ? 'Resubmit KYC for Verification' : 'Submit KYC for Verification' }}
            </button>
        </div>
    </form>

    <!-- Verification History -->
    @if($profile->histories->isNotEmpty())
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-3">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Verification Timeline</h2>
            <div class="space-y-2.5">
                @foreach($profile->histories->sortByDesc('id') as $history)
                    <div class="flex items-start justify-between gap-3 rounded-xl border border-[#E8ECF3] px-4 py-3 text-xs">
                        <div>
                            <p class="font-bold text-[#0B1F3A]">
                                {{ \App\Models\CustomerKycProfile::STATUSES[$history->new_status] ?? ucfirst((string) $history->new_status) }}
                            </p>
                            @if($history->review_notes)
                                <p class="text-slate-600 mt-0.5">{{ $history->review_notes }}</p>
                            @endif
                        </div>
                        <span class="text-slate-400 shrink-0">{{ $history->created_at?->format('d M Y, h:i A') }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<script>
function toggleKycType(type) {
    const ind = document.getElementById('individualSection');
    const biz = document.getElementById('businessSection');
    if (type === 'business') {
        ind.classList.add('hidden');
        biz.classList.remove('hidden');
        ind.querySelectorAll('input, select, textarea').forEach(el => el.disabled = true);
        biz.querySelectorAll('input, select, textarea').forEach(el => el.disabled = false);
    } else {
        biz.classList.add('hidden');
        ind.classList.remove('hidden');
        biz.querySelectorAll('input, select, textarea').forEach(el => el.disabled = true);
        ind.querySelectorAll('input, select, textarea').forEach(el => el.disabled = false);
    }
}
document.addEventListener('DOMContentLoaded', function () {
    const checked = document.querySelector('input[name="kyc_type"]:checked');
    if (checked) toggleKycType(checked.value);
});
</script>
@endsection
