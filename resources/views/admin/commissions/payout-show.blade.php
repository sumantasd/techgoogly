@extends('admin.layouts.app')

@section('title', $payout->payout_code)

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.commissions.payouts') }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to Payouts</a>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">Payout {{ $payout->payout_code }}</h1>
            <p class="text-xs text-slate-500">{{ $payout->partner?->company_name }} · {{ $payout->payout_date?->format('d M Y') }}</p>
        </div>
        <span class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold">₹{{ number_format((float) $payout->amount, 2) }}</span>
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
        <div><p class="text-slate-400 font-bold">Payment Method</p><p class="font-semibold">{{ $payout->payment_method }}</p></div>
        <div><p class="text-slate-400 font-bold">Reference #</p><p class="font-mono font-semibold">{{ $payout->payment_reference ?: '—' }}</p></div>
        <div><p class="text-slate-400 font-bold">Recorded By</p><p class="font-semibold">{{ $payout->recorder?->name ?? 'System' }}</p></div>
        <div><p class="text-slate-400 font-bold">Payout Date</p><p class="font-semibold">{{ $payout->payout_date?->format('d M Y') }}</p></div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-3">
        <h2 class="text-sm font-extrabold text-[#0B1F3A]">Allocated Commissions</h2>
        @forelse($payout->allocatedCommissions as $com)
            <div class="p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] flex items-center justify-between text-xs">
                <div>
                    <a href="{{ route('admin.commissions.show', $com) }}" class="font-mono font-bold text-[#0B1F3A] hover:underline">{{ $com->commission_code }}</a>
                    <span class="text-slate-500 ml-2">{{ $com->project?->project_code ?? 'Direct' }}</span>
                </div>
                <span class="font-extrabold text-emerald-700">Allocated: ₹{{ number_format((float) $com->pivot->allocated_amount, 2) }}</span>
            </div>
        @empty
            <p class="text-xs text-slate-400">No allocated commission items.</p>
        @endforelse
    </div>
</div>
@endsection
