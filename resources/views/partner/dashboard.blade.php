@extends('layouts.partner')

@section('title', 'Partner Dashboard')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-extrabold uppercase tracking-wider text-[#F4511E]">Partner Portal</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">Welcome, {{ $user->name }}</h1>
            @if($partner)
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">{{ $partner->company_name }} · <span class="font-mono font-bold text-[#0B1F3A]">{{ $partner->partner_code }}</span></p>
            @endif
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('partner.services.index') }}" class="px-4 py-2.5 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] text-xs font-bold text-[#0B1F3A]">Customer Services</a>
            <a href="{{ route('partner.customers.create') }}" class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-xs transition">+ Submit Customer</a>
        </div>
    </div>

    <!-- 10 Real Partner KPIs (2-col on mobile) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
        <a href="{{ route('partner.customers.index') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-4 shadow-xs">
            <div class="text-[10px] font-bold uppercase text-slate-400">Total Customers</div>
            <div class="text-2xl font-extrabold text-[#0B1F3A] mt-1">{{ $stats['total_customers'] }}</div>
        </a>
        <a href="{{ route('partner.customers.index', ['status' => 'active']) }}" class="bg-white rounded-2xl border border-emerald-200 p-4 shadow-xs">
            <div class="text-[10px] font-bold uppercase text-emerald-600">Active Customers</div>
            <div class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $stats['active_customers'] }}</div>
        </a>
        <a href="{{ route('partner.customers.index', ['approval_status' => 'pending_approval']) }}" class="bg-white rounded-2xl border border-amber-200 p-4 shadow-xs">
            <div class="text-[10px] font-bold uppercase text-amber-600">Pending Approvals</div>
            <div class="text-2xl font-extrabold text-[#0B1F3A] mt-1">{{ $stats['pending_approvals'] }}</div>
        </a>
        <a href="{{ route('partner.projects.index') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-4 shadow-xs">
            <div class="text-[10px] font-bold uppercase text-slate-400">Total Projects</div>
            <div class="text-2xl font-extrabold text-[#0B1F3A] mt-1">{{ $stats['total_projects'] }}</div>
        </a>
        <a href="{{ route('partner.projects.index', ['status' => 'in_progress']) }}" class="bg-white rounded-2xl border border-blue-200 p-4 shadow-xs">
            <div class="text-[10px] font-bold uppercase text-blue-600">Active Projects</div>
            <div class="text-2xl font-extrabold text-[#0B1F3A] mt-1">{{ $stats['active_projects'] }}</div>
        </a>
        <a href="{{ route('partner.services.renewals', ['filter' => 'upcoming']) }}" class="bg-white rounded-2xl border border-amber-200 p-4 shadow-xs">
            <div class="text-[10px] font-bold uppercase text-amber-600">Upcoming Renewals</div>
            <div class="text-2xl font-extrabold text-[#0B1F3A] mt-1">{{ $stats['upcoming_renewals'] }}</div>
        </a>
        <a href="{{ route('partner.services.renewals', ['filter' => 'overdue']) }}" class="bg-white rounded-2xl border border-red-200 p-4 shadow-xs">
            <div class="text-[10px] font-bold uppercase text-red-600">Overdue Renewals</div>
            <div class="text-2xl font-extrabold text-red-600 mt-1">{{ $stats['overdue_renewals'] }}</div>
        </a>
        <a href="{{ route('partner.commissions.index', ['status' => 'pending']) }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-4 shadow-xs">
            <div class="text-[10px] font-bold uppercase text-slate-400">Pending Commission</div>
            <div class="text-xl font-extrabold text-[#0B1F3A] mt-1">₹{{ number_format($stats['pending_commission'], 2) }}</div>
        </a>
        <a href="{{ route('partner.commissions.index', ['status' => 'approved']) }}" class="bg-white rounded-2xl border border-blue-200 p-4 shadow-xs">
            <div class="text-[10px] font-bold uppercase text-blue-600">Approved Commission</div>
            <div class="text-xl font-extrabold text-[#0B1F3A] mt-1">₹{{ number_format($stats['approved_commission'], 2) }}</div>
        </a>
        <a href="{{ route('partner.commissions.payouts') }}" class="bg-[#0B1F3A] text-white rounded-2xl p-4 shadow-xs">
            <div class="text-[10px] font-bold uppercase text-slate-300">Paid Commission</div>
            <div class="text-xl font-extrabold text-[#FF8A65] mt-1">₹{{ number_format($stats['paid_commission'], 2) }}</div>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Renewal Alerts (Eligible Only) -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 space-y-3">
            <div class="flex items-center justify-between border-b border-[#E8ECF3] pb-3">
                <h2 class="text-sm font-extrabold text-[#0B1F3A]">Renewal Alerts</h2>
                <a href="{{ route('partner.services.renewals') }}" class="text-xs font-bold text-[#F4511E] hover:underline">All Renewals →</a>
            </div>
            @forelse($renewalAlerts as $item)
                @php
                    $ren = $item['renewal'];
                    $inv = $item['invoice'];
                    $pendingTxn = $item['pending_txn'];
                    $amt = $item['payable_amount'];
                @endphp
                <div class="p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] flex items-center justify-between gap-3 text-xs">
                    <div>
                        <p class="font-bold text-[#0B1F3A]">{{ $ren->customer?->company_name ?: $ren->customer?->contact_name }} · {{ $ren->service_name }}</p>
                        <p class="text-slate-500 font-mono">{{ $ren->renewal_number }} @if($inv) · {{ $inv->invoice_number }} @endif · Due {{ $ren->due_date?->format('d M Y') }}</p>
                    </div>
                    @if($pendingTxn)
                        <a href="{{ route('partner.payments.checkout', $pendingTxn) }}" class="px-3 py-1.5 rounded-lg bg-[#F4511E] text-white font-bold shrink-0">
                            Continue Payment ₹{{ number_format($amt, 0) }}
                        </a>
                    @else
                        <form method="POST" action="{{ route('partner.renewals.pay', $ren) }}">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#F4511E] text-white font-bold cursor-pointer shrink-0">
                                {{ ($inv && (float) $inv->paid_amount > 0) ? 'Pay Remaining' : 'Renew' }} ₹{{ number_format($amt, 0) }}
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-xs text-slate-400 py-4 text-center">No eligible renewal alerts right now.</p>
            @endforelse

            @if(($scheduledRenewals ?? collect())->isNotEmpty())
                <div class="pt-3 border-t border-[#E8ECF3] space-y-2">
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Scheduled Renewals (Not Yet Open)</p>
                    @foreach($scheduledRenewals as $sItem)
                        @php
                            $sRen = $sItem['renewal'];
                            $openDate = $sItem['eligibility']['renewal_available_from'] ?? null;
                        @endphp
                        <div class="p-3 rounded-xl bg-slate-50 border border-[#E8ECF3] flex items-center justify-between gap-3 text-xs">
                            <div>
                                <p class="font-bold text-[#0B1F3A]">{{ $sRen->customer?->company_name ?: $sRen->customer?->contact_name }} · {{ $sRen->service_name }}</p>
                                <p class="text-slate-500 font-mono">
                                    {{ $sRen->renewal_number }} · Expiry {{ $sRen->due_date?->format('d M Y') }}
                                    @if($openDate) · Opens {{ $openDate->format('d M Y') }} @endif
                                </p>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg bg-slate-200/80 text-slate-700 font-bold whitespace-nowrap shrink-0">Not Yet Open</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Project Updates -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 space-y-3">
            <div class="flex items-center justify-between border-b border-[#E8ECF3] pb-3">
                <h2 class="text-sm font-extrabold text-[#0B1F3A]">Project Progress</h2>
                <a href="{{ route('partner.projects.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">All Projects →</a>
            </div>
            @forelse($recentProjects as $proj)
                <a href="{{ route('partner.projects.show', $proj) }}" class="block p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] text-xs space-y-1.5">
                    <div class="flex justify-between font-bold text-[#0B1F3A]">
                        <span>{{ $proj->title }}</span>
                        <span class="text-[#F4511E]">{{ (int) $proj->progress_percent }}%</span>
                    </div>
                    <div class="w-full h-1.5 rounded-full bg-white overflow-hidden">
                        <div class="h-full bg-[#F4511E]" style="width: {{ min(100, max(0, (int) $proj->progress_percent)) }}%"></div>
                    </div>
                </a>
            @empty
                <p class="text-xs text-slate-400 py-4 text-center">No projects assigned yet.</p>
            @endforelse
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Customer Activity -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 space-y-3">
            <div class="flex items-center justify-between border-b border-[#E8ECF3] pb-3">
                <h2 class="text-sm font-extrabold text-[#0B1F3A]">Recent Customer Activity</h2>
                <a href="{{ route('partner.customers.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">My Customers →</a>
            </div>
            @forelse($recentActivities as $act)
                <div class="text-xs border-b border-[#E8ECF3] pb-2 flex justify-between gap-4">
                    <span class="font-semibold text-[#0B1F3A]">{{ $act->partner_label ?? $act->description }}</span>
                    <span class="text-slate-400 shrink-0">{{ $act->created_at?->diffForHumans() }}</span>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-4 text-center">No recent customer activity yet.</p>
            @endforelse
        </div>

        <!-- Commission Activity -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 space-y-3">
            <div class="flex items-center justify-between border-b border-[#E8ECF3] pb-3">
                <h2 class="text-sm font-extrabold text-[#0B1F3A]">Recent Commission Activity</h2>
                <a href="{{ route('partner.commissions.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">All Commissions →</a>
            </div>
            @forelse($recentCommissions as $com)
                <div class="text-xs border-b border-[#E8ECF3] pb-2 flex justify-between gap-4">
                    <span class="font-mono font-bold text-[#0B1F3A]">{{ $com->commission_code }} · {{ $com->customer?->company_name ?: 'Referral' }}</span>
                    <span class="font-bold capitalize text-[#F4511E]">₹{{ number_format((float) $com->commission_amount, 2) }} ({{ $com->status }})</span>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-4 text-center">No commission activity yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
