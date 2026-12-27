@extends('admin.layouts.app')

@section('title', 'KYC Review — ' . ($kyc->customer?->company_name ?: $kyc->customer?->contact_name))

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.kyc.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to KYC Profiles</a>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">
                {{ $kyc->customer?->company_name ?: $kyc->customer?->contact_name }}
            </h1>
            <p class="text-xs text-slate-500">{{ $kyc->customer?->customer_code }} · {{ ucfirst($kyc->kyc_type) }} KYC</p>
        </div>
        <span class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">
            Status: {{ $kyc->statusLabel() }}
        </span>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            @foreach($errors->all() as $err)<p>{{ $err }}</p>@endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left: Details & Documents -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4">
                <h2 class="text-base font-extrabold text-[#0B1F3A]">Submitted KYC Information</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    @if($kyc->kyc_type === 'business')
                        <div><p class="text-xs text-slate-400 font-bold">Business Name</p><p class="font-semibold text-[#0B1F3A]">{{ $kyc->business_name ?: '—' }}</p></div>
                        <div><p class="text-xs text-slate-400 font-bold">Business Type</p><p class="font-semibold text-[#0B1F3A]">{{ $kyc->business_type ?: '—' }}</p></div>
                        <div><p class="text-xs text-slate-400 font-bold">Registration / CIN</p><p class="font-semibold text-[#0B1F3A]">{{ $kyc->registration_number ?: '—' }}</p></div>
                        <div><p class="text-xs text-slate-400 font-bold">GSTIN</p><p class="font-semibold text-[#0B1F3A]">{{ $kyc->gstin ?: '—' }}</p></div>
                        <div><p class="text-xs text-slate-400 font-bold">PAN (Masked)</p><p class="font-mono font-semibold text-[#0B1F3A]">{{ $kyc->pan_masked ?: '—' }}</p></div>
                        <div><p class="text-xs text-slate-400 font-bold">Business Email / Phone</p><p class="font-semibold text-[#0B1F3A]">{{ $kyc->business_email ?: '—' }} · {{ $kyc->business_phone ?: '—' }}</p></div>
                        <div><p class="text-xs text-slate-400 font-bold">Authorized Representative</p><p class="font-semibold text-[#0B1F3A]">{{ $kyc->authorized_rep_name ?: '—' }} ({{ $kyc->authorized_rep_designation ?: '—' }})</p></div>
                        <div><p class="text-xs text-slate-400 font-bold">Rep Contact</p><p class="font-semibold text-[#0B1F3A]">{{ $kyc->authorized_rep_contact ?: '—' }}</p></div>
                        <div class="sm:col-span-2"><p class="text-xs text-slate-400 font-bold">Registered Office Address</p><p class="font-semibold text-[#0B1F3A]">{{ $kyc->registered_office_address ?: '—' }}</p></div>
                    @else
                        <div><p class="text-xs text-slate-400 font-bold">Full Legal Name</p><p class="font-semibold text-[#0B1F3A]">{{ $kyc->full_legal_name ?: '—' }}</p></div>
                        <div><p class="text-xs text-slate-400 font-bold">Date of Birth</p><p class="font-semibold text-[#0B1F3A]">{{ $kyc->date_of_birth?->format('d M Y') ?: '—' }}</p></div>
                        <div><p class="text-xs text-slate-400 font-bold">Contact Email</p><p class="font-semibold text-[#0B1F3A]">{{ $kyc->contact_email ?: '—' }}</p></div>
                        <div><p class="text-xs text-slate-400 font-bold">Mobile Number</p><p class="font-semibold text-[#0B1F3A]">{{ $kyc->mobile_number ?: '—' }}</p></div>
                        <div><p class="text-xs text-slate-400 font-bold">Identity Proof Type</p><p class="font-semibold text-[#0B1F3A]">{{ \App\Models\CustomerKycProfile::IDENTITY_PROOF_TYPES[$kyc->identity_proof_type] ?? '—' }}</p></div>
                        <div><p class="text-xs text-slate-400 font-bold">PAN (Masked)</p><p class="font-mono font-semibold text-[#0B1F3A]">{{ $kyc->pan_masked ?: '—' }}</p></div>
                        <div class="sm:col-span-2"><p class="text-xs text-slate-400 font-bold">Residential Address</p><p class="font-semibold text-[#0B1F3A]">{{ $kyc->residential_address ?: '—' }}</p></div>
                    @endif
                    @if($kyc->customer_response)
                        <div class="sm:col-span-2 rounded-xl bg-blue-50 border border-blue-200 p-3">
                            <p class="text-xs font-bold text-blue-700">Customer Clarification Response</p>
                            <p class="text-sm text-blue-900 mt-1">{{ $kyc->customer_response }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Uploaded Documents -->
            <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4">
                <h2 class="text-base font-extrabold text-[#0B1F3A]">Uploaded Private Documents ({{ $kyc->documents->count() }})</h2>
                @if($kyc->documents->isEmpty())
                    <p class="text-sm text-slate-400">No documents uploaded yet.</p>
                @else
                    <div class="divide-y divide-[#E8ECF3]">
                        @foreach($kyc->documents as $doc)
                            <div class="py-3 flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-sm font-bold text-[#0B1F3A]">{{ $doc->typeLabel() }}</p>
                                    <p class="text-xs text-slate-500">{{ $doc->original_name }} · {{ number_format(($doc->file_size ?? 0) / 1024, 1) }} KB</p>
                                </div>
                                <a href="{{ route('admin.kyc.documents.download', $doc) }}" class="px-3.5 py-1.5 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold hover:bg-[#16345C]">
                                    Download
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Verification History -->
            <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-3">
                <h2 class="text-base font-extrabold text-[#0B1F3A]">Audit &amp; Verification History</h2>
                <div class="space-y-2">
                    @forelse($kyc->histories->sortByDesc('id') as $history)
                        <div class="rounded-xl border border-[#E8ECF3] px-4 py-3 text-xs flex items-start justify-between gap-3">
                            <div>
                                <p class="font-bold text-[#0B1F3A]">
                                    {{ \App\Models\CustomerKycProfile::STATUSES[$history->previous_status] ?? ($history->previous_status ?: 'New') }}
                                    → {{ \App\Models\CustomerKycProfile::STATUSES[$history->new_status] ?? $history->new_status }}
                                </p>
                                <p class="text-slate-500 mt-0.5">By {{ $history->actor?->name ?? 'System' }}{{ $history->review_notes ? ' — ' . $history->review_notes : '' }}</p>
                            </div>
                            <span class="text-slate-400 shrink-0">{{ $history->created_at?->format('d M Y, h:i A') }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">No history entries yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right: Review Actions -->
        <div class="space-y-6">
            <form method="POST" action="{{ route('admin.kyc.review', $kyc) }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4">
                @csrf
                <h2 class="text-base font-extrabold text-[#0B1F3A]">Compliance Review Actions</h2>

                <div>
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Public Review Notes (visible to customer)</label>
                    <textarea name="review_notes" rows="2" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">{{ old('review_notes', $kyc->review_notes) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">More Info Request Message (required if requesting info)</label>
                    <textarea name="info_request_message" rows="2" placeholder="Specify missing documents or unclear details..." class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">{{ old('info_request_message', $kyc->info_request_message) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Rejection Reason (required if rejecting)</label>
                    <textarea name="rejection_reason" rows="2" placeholder="Mandatory reason when rejecting KYC..." class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">{{ old('rejection_reason', $kyc->rejection_reason) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">Internal Staff Notes (Admin Only — Never shown to customer)</label>
                    <textarea name="internal_notes" rows="3" class="w-full rounded-xl border border-amber-200 bg-amber-50/40 px-3 py-2 text-xs">{{ old('internal_notes', $kyc->internal_notes) }}</textarea>
                </div>

                <div class="space-y-2 pt-2">
                    @can('review', $kyc)
                        <button type="submit" name="action" value="start_review"
                                class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold cursor-pointer">
                            Mark Under Review
                        </button>
                        <button type="submit" name="action" value="request_info"
                                class="w-full py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold cursor-pointer">
                            Request More Information
                        </button>
                    @endcan

                    @can('verify', $kyc)
                        <button type="submit" name="action" value="verify"
                                class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold cursor-pointer">
                            Verify &amp; Approve KYC
                        </button>
                        <button type="submit" name="action" value="reject"
                                class="w-full py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold cursor-pointer">
                            Reject KYC
                        </button>
                    @endcan
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
