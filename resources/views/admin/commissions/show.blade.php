@extends('admin.layouts.app')

@section('title', $commission->commission_code)

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.commissions.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to Commissions</a>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">{{ $commission->commission_code }}</h1>
            <p class="text-xs text-slate-500">{{ $commission->partner?->company_name }} ({{ $commission->partner?->partner_code }})</p>
        </div>
        <span class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold capitalize">{{ $commission->status }}</span>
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
        <div class="lg:col-span-2 bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Commission Details</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-sm">
                <div><p class="text-xs text-slate-400 font-bold">Commission Amount</p><p class="font-extrabold text-[#0B1F3A]">₹{{ number_format((float) $commission->commission_amount, 2) }}</p></div>
                <div><p class="text-xs text-slate-400 font-bold">Paid Amount</p><p class="font-bold text-emerald-700">₹{{ number_format((float) $commission->paid_amount, 2) }}</p></div>
                <div><p class="text-xs text-slate-400 font-bold">Remaining Balance</p><p class="font-bold text-[#F4511E]">₹{{ number_format((float) $commission->balance_amount, 2) }}</p></div>
                <div><p class="text-xs text-slate-400 font-bold">Type / Rate</p><p class="font-semibold">{{ ucfirst($commission->commission_type) }} ({{ $commission->commission_rate }})</p></div>
                <div><p class="text-xs text-slate-400 font-bold">Base Amount</p><p class="font-semibold">₹{{ number_format((float) $commission->base_amount, 2) }}</p></div>
                <div><p class="text-xs text-slate-400 font-bold">Earned Date</p><p class="font-semibold">{{ $commission->earned_at?->format('d M Y') ?? '—' }}</p></div>
                <div><p class="text-xs text-slate-400 font-bold">Customer</p><p class="font-semibold">{{ $commission->customer?->company_name ?: $commission->customer?->contact_name ?: '—' }}</p></div>
                <div><p class="text-xs text-slate-400 font-bold">Project</p><p class="font-semibold">{{ $commission->project?->project_code ?? '—' }}</p></div>
                <div><p class="text-xs text-slate-400 font-bold">Invoice</p><p class="font-semibold">{{ $commission->invoice?->invoice_number ?? '—' }}</p></div>
            </div>
            @if($commission->rejection_reason)
                <div class="rounded-xl bg-red-50 border border-red-200 p-3 text-xs text-red-800"><strong>Rejection Reason:</strong> {{ $commission->rejection_reason }}</div>
            @endif
        </div>

        <div class="space-y-4">
            @if(auth()->user()->isAdmin() && $commission->status === 'pending')
                <form method="POST" action="{{ route('admin.commissions.approve', $commission) }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-5">
                    @csrf
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 text-white text-xs font-bold cursor-pointer">Approve Commission</button>
                </form>

                <form method="POST" action="{{ route('admin.commissions.reject', $commission) }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-5 space-y-3">
                    @csrf
                    <h3 class="text-sm font-extrabold text-red-700">Reject Commission</h3>
                    <textarea name="rejection_reason" rows="2" required placeholder="Mandatory rejection reason..." class="w-full rounded-xl border border-red-200 px-3 py-2 text-xs"></textarea>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-red-600 text-white text-xs font-bold cursor-pointer">Reject Commission</button>
                </form>
            @endif

            @if(auth()->user()->isAdmin() && $commission->status === 'approved' && (float) $commission->balance_amount > 0)
                <a href="{{ route('admin.commissions.payouts', ['partner_id' => $commission->partner_id]) }}"
                   class="block text-center w-full py-3 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">
                    Record Full / Partial Payout →
                </a>
            @endif
        </div>
    </div>
</div>
@endsection
