@extends('layouts.partner')

@section('title', 'KYC Verification History')

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('partner.kyc.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to KYC Dashboard</a>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] mt-1">KYC Verification History</h1>
            <p class="text-sm text-slate-500">Complete audit trail of your Partner KYC submissions and Admin reviews.</p>
        </div>
        <a href="{{ route('partner.kyc.submit') }}" class="px-4 py-2 rounded-xl bg-[#F4511E] text-white text-xs font-bold w-fit">Update KYC</a>
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4">
        @forelse($profile->histories as $h)
            <div class="p-4 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                <div>
                    <div class="flex items-center gap-2 font-bold text-[#0B1F3A]">
                        <span class="capitalize">{{ str_replace('_', ' ', (string) $h->previous_status) ?: 'Initial' }}</span>
                        <span>→</span>
                        <span class="text-[#F4511E] capitalize">{{ str_replace('_', ' ', (string) $h->new_status) }}</span>
                    </div>
                    @if($h->review_notes)
                        <p class="text-slate-600 mt-1">{{ $h->review_notes }}</p>
                    @endif
                    @if($h->customer_response)
                        <p class="text-slate-500 mt-1 italic">Response: "{{ $h->customer_response }}"</p>
                    @endif
                </div>
                <div class="text-slate-400 shrink-0 sm:text-right">
                    <p class="font-semibold text-[#0B1F3A]">{{ $h->actor?->name ?? 'System' }}</p>
                    <p>{{ $h->created_at?->format('d M Y, h:i A') }}</p>
                </div>
            </div>
        @empty
            <div class="py-10 text-center text-sm text-slate-400">No KYC history recorded yet.</div>
        @endforelse
    </div>
</div>
@endsection
