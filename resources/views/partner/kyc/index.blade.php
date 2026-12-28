@extends('layouts.partner')

@section('title', 'KYC Dashboard')

@section('content')
@php
    $statusLabel = match ($profile->status) {
        'submitted' => 'Pending Review',
        'under_review' => 'Under Review',
        'more_info_required' => 'Additional Information Required',
        'verified' => 'Verified',
        'rejected' => 'Rejected',
        'draft' => 'Draft',
        default => 'Not Submitted',
    };
    $statusBadge = match ($profile->status) {
        'verified' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'rejected' => 'bg-red-50 text-red-700 border-red-200',
        'more_info_required' => 'bg-orange-50 text-orange-700 border-orange-200',
        'submitted', 'under_review' => 'bg-blue-50 text-blue-700 border-blue-200',
        default => 'bg-slate-100 text-slate-700 border-[#E8ECF3]',
    };
@endphp
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">Compliance &amp; Verification</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] mt-0.5">Partner KYC Dashboard</h1>
            <p class="text-sm text-slate-500">Complete your business or individual KYC verification for uninterrupted payouts.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('partner.kyc.history') }}" class="px-4 py-2.5 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A] hover:border-[#0B1F3A] transition">KYC History</a>
            <a href="{{ route('partner.kyc.submit') }}" class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-sm transition">
                {{ $profile->status === 'not_submitted' ? 'Submit KYC' : 'Update / Manage KYC' }}
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    @if($profile->status === 'more_info_required' && $profile->info_request_message)
        <div class="rounded-2xl bg-orange-50 border border-orange-200 p-4 sm:p-5 text-xs text-orange-900 space-y-1">
            <p class="font-extrabold uppercase tracking-wider">Additional Information Requested by Admin</p>
            <p class="text-sm">{{ $profile->info_request_message }}</p>
        </div>
    @endif

    @if($profile->status === 'rejected' && $profile->rejection_reason)
        <div class="rounded-2xl bg-red-50 border border-red-200 p-4 sm:p-5 text-xs text-red-900 space-y-1">
            <p class="font-extrabold uppercase tracking-wider">KYC Rejected</p>
            <p class="text-sm">{{ $profile->rejection_reason }}</p>
        </div>
    @endif

    <!-- Status Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 shadow-xs">
            <p class="text-[11px] font-bold uppercase text-slate-400">Verification Status</p>
            <span class="inline-flex mt-2 px-3 py-1 rounded-lg border text-xs font-extrabold {{ $statusBadge }}">{{ $statusLabel }}</span>
        </div>
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 shadow-xs">
            <p class="text-[11px] font-bold uppercase text-slate-400">KYC Profile Type</p>
            <p class="text-lg font-extrabold text-[#0B1F3A] capitalize mt-1">{{ $profile->kyc_type }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 shadow-xs">
            <p class="text-[11px] font-bold uppercase text-slate-400">Uploaded Documents</p>
            <p class="text-lg font-extrabold text-[#0B1F3A] mt-1">{{ $profile->documents->count() }}</p>
        </div>
    </div>

    <!-- Profile Summary & Documents -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-3 text-xs">
            <h2 class="text-base font-extrabold text-[#0B1F3A] pb-2 border-b border-[#E8ECF3]">Submitted Details</h2>
            <div class="flex justify-between py-1"><span class="text-slate-400">Legal / Contact Name</span><span class="font-bold text-[#0B1F3A]">{{ $profile->full_legal_name ?: '—' }}</span></div>
            <div class="flex justify-between py-1"><span class="text-slate-400">Business Name</span><span class="font-bold text-[#0B1F3A]">{{ $profile->business_name ?: '—' }}</span></div>
            <div class="flex justify-between py-1"><span class="text-slate-400">PAN (Masked)</span><span class="font-mono font-bold text-[#0B1F3A]">{{ $profile->pan_masked ?: 'Not Provided' }}</span></div>
            <div class="flex justify-between py-1"><span class="text-slate-400">GSTIN</span><span class="font-mono font-bold text-[#0B1F3A]">{{ $profile->gstin ?: '—' }}</span></div>
            <div class="flex justify-between py-1"><span class="text-slate-400">Registration #</span><span class="font-mono font-bold text-[#0B1F3A]">{{ $profile->registration_number ?: '—' }}</span></div>
            <div class="flex justify-between py-1"><span class="text-slate-400">Submitted At</span><span class="font-semibold">{{ $profile->submitted_at?->format('d M Y, h:i A') ?? 'Not yet submitted' }}</span></div>
            @if($profile->verified_at)
                <div class="flex justify-between py-1"><span class="text-slate-400">Verified At</span><span class="font-bold text-emerald-700">{{ $profile->verified_at->format('d M Y, h:i A') }}</span></div>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-[#E8ECF3]">
                <h2 class="text-base font-extrabold text-[#0B1F3A]">KYC Documents</h2>
                <a href="{{ route('partner.kyc.submit') }}" class="text-xs font-bold text-[#F4511E] hover:underline">Upload Documents</a>
            </div>
            @forelse($profile->documents as $doc)
                <div class="p-3.5 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] flex items-center justify-between gap-3 text-xs">
                    <div class="min-w-0">
                        <p class="font-bold text-[#0B1F3A] truncate">{{ \App\Models\CustomerKycDocument::TYPES[$doc->document_type] ?? $doc->document_type }}</p>
                        <p class="text-slate-400 truncate">{{ $doc->original_name }}</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="px-2 py-0.5 rounded bg-white border border-[#E8ECF3] font-bold capitalize">{{ str_replace('_', ' ', $doc->status) }}</span>
                        <a href="{{ route('partner.kyc.documents.download', $doc) }}" class="px-2.5 py-1 rounded-lg bg-[#0B1F3A] text-white font-bold hover:bg-[#F4511E]">Download</a>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-6 text-center">No KYC documents uploaded yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
