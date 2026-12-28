@extends('layouts.partner')

@section('title', 'Notifications')

@section('content')
<div class="space-y-6">
    <div>
        <span class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">Activity &amp; Alerts</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] mt-0.5">Notifications</h1>
        <p class="text-sm text-slate-500">Customer updates, renewal reminders, commission approvals, and payout alerts.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Renewal Alerts -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-[#E8ECF3]">
                <h2 class="text-sm font-extrabold text-[#0B1F3A]">Renewal Alerts</h2>
                <a href="{{ route('partner.services.renewals') }}" class="text-xs font-bold text-[#F4511E] hover:underline">All Renewals →</a>
            </div>
            @forelse($renewalAlerts as $r)
                <div class="p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] flex items-center justify-between text-xs gap-2">
                    <div class="min-w-0">
                        <p class="font-bold text-[#0B1F3A] truncate">{{ $r->service_name ?? $r->renewal_number }}</p>
                        <p class="text-slate-500 truncate">{{ $r->customer?->company_name ?: $r->customer?->contact_name }} &bull; Due {{ $r->due_date?->format('d M Y') ?? '—' }}</p>
                    </div>
                    <span class="font-extrabold text-[#F4511E] shrink-0">₹{{ number_format((float) $r->amount, 2) }}</span>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-4 text-center">No pending renewal alerts.</p>
            @endforelse
        </div>

        <!-- Customer Activity -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-[#E8ECF3]">
                <h2 class="text-sm font-extrabold text-[#0B1F3A]">Customer Updates</h2>
                <a href="{{ route('partner.customers.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">My Customers →</a>
            </div>
            @forelse($customerEvents as $ev)
                <div class="p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] text-xs space-y-0.5">
                    <p class="font-bold text-[#0B1F3A]">{{ $ev->description }}</p>
                    <p class="text-slate-400">{{ $ev->created_at?->diffForHumans() }}</p>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-4 text-center">No recent customer updates.</p>
            @endforelse
        </div>

        <!-- Commission Updates -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-[#E8ECF3]">
                <h2 class="text-sm font-extrabold text-[#0B1F3A]">Commission Updates</h2>
                <a href="{{ route('partner.commissions.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">Commissions →</a>
            </div>
            @forelse($commissionUpdates as $com)
                <div class="p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] flex items-center justify-between text-xs gap-2">
                    <div>
                        <p class="font-mono font-bold text-[#0B1F3A]">{{ $com->commission_code }}</p>
                        <p class="text-slate-500 capitalize">Status: {{ $com->status }}</p>
                    </div>
                    <span class="font-extrabold text-[#0B1F3A]">₹{{ number_format((float) $com->commission_amount, 2) }}</span>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-4 text-center">No recent commission updates.</p>
            @endforelse
        </div>

        <!-- Payout Alerts -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-[#E8ECF3]">
                <h2 class="text-sm font-extrabold text-[#0B1F3A]">Payout Alerts</h2>
                <a href="{{ route('partner.commissions.payouts') }}" class="text-xs font-bold text-[#F4511E] hover:underline">Payout History →</a>
            </div>
            @forelse($payoutUpdates as $pay)
                <div class="p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] flex items-center justify-between text-xs gap-2">
                    <div>
                        <p class="font-mono font-bold text-[#0B1F3A]">{{ $pay->payout_code }}</p>
                        <p class="text-slate-500">{{ $pay->payout_date?->format('d M Y') }} &bull; {{ $pay->payment_method }}</p>
                    </div>
                    <span class="font-extrabold text-emerald-700">₹{{ number_format((float) $pay->amount, 2) }}</span>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-4 text-center">No payouts recorded yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
