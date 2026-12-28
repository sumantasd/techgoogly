@extends('layouts.client')

@section('title', 'Dashboard')

@section('content')
@php
    $currencySymbol = strtoupper((string) ($stats['currency'] ?? 'INR')) === 'USD' ? '$' : '₹';
@endphp
<div class="space-y-6">
    <!-- Welcome Header -->
    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4 sm:p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-3 sm:gap-4">
        <div class="space-y-1">
            <span class="inline-flex items-center gap-1.5 text-[11px] font-extrabold uppercase tracking-wider text-[#F4511E]">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F4511E]"></span>
                Tech Googly Client Portal
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] tracking-tight">Welcome back, {{ $user->name }}</h1>
            @if($customer)
                <p class="text-xs sm:text-sm text-slate-500">
                    {{ $customer->company_name ?: $customer->contact_name }}
                    <span class="mx-1.5 text-slate-300">&bull;</span>
                    <span class="font-mono font-semibold text-[#0B1F3A]">{{ $customer->customer_code }}</span>
                </p>
            @endif
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <x-client.status-badge :status="$user->isActiveAccount() ? 'active' : 'cancelled'" :label="$user->isActiveAccount() ? 'Account Active' : 'Suspended'" />
            <a href="{{ route('client.profile.edit') }}"
               class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] hover:border-[#F4511E] hover:bg-white text-xs font-bold text-[#0B1F3A] transition">
                Manage Profile
            </a>
        </div>
    </div>

    <!-- 8 Overview Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <x-client.stat-card label="Total Projects" :value="$stats['total_projects']" tone="navy" />
        <x-client.stat-card label="Active Projects" :value="$stats['active_projects']" tone="emerald" />
        <x-client.stat-card label="Completed Projects" :value="$stats['completed_projects']" tone="sky" />
        <x-client.stat-card label="Pending Quotations" :value="$stats['pending_quotations']" tone="amber" />
        <x-client.stat-card label="Unpaid Invoices" :value="$stats['unpaid_invoices']" tone="orange" />
        <x-client.stat-card label="Total Payments" :value="$currencySymbol . ' ' . number_format($stats['total_payments'], 2)" tone="sky" />
        <x-client.stat-card label="Outstanding Balance" :value="$currencySymbol . ' ' . number_format($stats['outstanding_balance'], 2)" :tone="$stats['outstanding_balance'] > 0 ? 'rose' : 'emerald'" />
        <x-client.stat-card label="Upcoming Renewals" :value="$stats['upcoming_renewals']" tone="navy" />
    </div>

    <!-- Projects & Payment Obligations -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-[#E8ECF3] pb-3">
                <h2 class="text-base font-extrabold text-[#0B1F3A]">Project Progress</h2>
                <a href="{{ route('client.projects.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">View All</a>
            </div>
            @forelse($projects as $proj)
                <div class="p-4 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] space-y-2.5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="font-bold text-sm text-[#0B1F3A] truncate">{{ $proj->title }}</div>
                            <div class="text-[11px] text-slate-500 mt-0.5 flex items-center gap-2">
                                <span class="font-mono">{{ $proj->project_code }}</span>
                                <x-client.status-badge :status="$proj->status" />
                            </div>
                        </div>
                        <a href="{{ route('client.projects.show', $proj) }}" class="px-3 py-1.5 rounded-lg bg-white border border-[#E8ECF3] hover:border-[#F4511E] text-[11px] font-bold text-[#0B1F3A] shrink-0">Open</a>
                    </div>
                    <div>
                        <div class="flex justify-between text-[11px] font-semibold text-slate-500 mb-1">
                            <span>Completion</span>
                            <span class="font-bold text-[#0B1F3A]">{{ (int) $proj->progress_percent }}%</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-white border border-[#E8ECF3] overflow-hidden">
                            <div class="h-full bg-[#F4511E] rounded-full" style="width: {{ min(100, max(0, (int) $proj->progress_percent)) }}%"></div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-6 text-center">No active projects assigned to your account yet.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-[#E8ECF3] pb-3">
                <h2 class="text-base font-extrabold text-[#0B1F3A]">Upcoming Payment Obligations</h2>
                <a href="{{ route('client.dues.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">All Dues</a>
            </div>
            @forelse($dueInvoices as $inv)
                <div class="p-3.5 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="font-mono font-bold text-xs text-[#0B1F3A]">{{ $inv->invoice_number }}</div>
                        <div class="text-[11px] text-slate-500 truncate">{{ $inv->title }} &bull; Due {{ $inv->due_date?->format('d M Y') ?? '—' }}</div>
                    </div>
                    <div class="flex items-center gap-2.5 shrink-0">
                        <span class="font-extrabold text-xs text-[#F4511E]">{{ $inv->currency }} {{ number_format((float) $inv->balance_due, 2) }}</span>
                        <a href="{{ route('client.pay.invoice.preview', $inv) }}" class="px-3 py-1.5 rounded-lg bg-[#F4511E] text-white text-[11px] font-bold hover:bg-[#d94315]">Pay Now</a>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-6 text-center">All invoices are settled. No pending payment obligations.</p>
            @endforelse
        </div>
    </div>

    <!-- Quotations & Renewals -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-3">
            <div class="flex items-center justify-between border-b border-[#E8ECF3] pb-3">
                <h2 class="text-base font-extrabold text-[#0B1F3A]">Recent Quotations</h2>
                <a href="{{ route('client.quotations.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">View All</a>
            </div>
            @forelse($recentQuotations as $q)
                <div class="flex items-center justify-between gap-3 py-2 border-b border-[#E8ECF3] last:border-0 text-xs">
                    <div class="min-w-0">
                        <a href="{{ route('client.quotations.show', $q) }}" class="font-bold text-[#0B1F3A] hover:text-[#F4511E] truncate block">{{ $q->quotation_number }} — {{ $q->title }}</a>
                        <span class="text-[11px] text-slate-400">{{ $q->currency }} {{ number_format((float) $q->grand_total, 2) }}</span>
                    </div>
                    <x-client.status-badge :status="$q->status" :label="$q->statusLabel()" />
                </div>
            @empty
                <p class="text-xs text-slate-400 py-4 text-center">No quotations available.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-3">
            <div class="flex items-center justify-between border-b border-[#E8ECF3] pb-3">
                <h2 class="text-base font-extrabold text-[#0B1F3A]">Upcoming Renewals</h2>
                <a href="{{ route('client.renewals.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">My Renewals</a>
            </div>
            @forelse($upcomingRenewals as $ren)
                <div class="flex items-center justify-between gap-3 py-2 border-b border-[#E8ECF3] last:border-0 text-xs">
                    <div class="min-w-0">
                        <a href="{{ route('client.renewals.show', $ren) }}" class="font-bold text-[#0B1F3A] hover:text-[#F4511E] truncate block">{{ $ren->service_name }}</a>
                        <span class="text-[11px] text-slate-400">Due {{ $ren->due_date?->format('d M Y') ?? '—' }} &bull; {{ $ren->currency }} {{ number_format((float) $ren->amount, 2) }}</span>
                    </div>
                    <x-client.status-badge :status="$ren->status" />
                </div>
            @empty
                <p class="text-xs text-slate-400 py-4 text-center">No eligible upcoming service renewals.</p>
            @endforelse
            @if(($scheduledRenewals ?? collect())->isNotEmpty())
                <div class="pt-3 border-t border-[#E8ECF3] space-y-2">
                    <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Scheduled / Not Yet Open</div>
                    @foreach($scheduledRenewals as $sRen)
                        <div class="flex items-center justify-between gap-3 py-1.5 text-xs">
                            <div class="min-w-0">
                                <div class="font-bold text-[#0B1F3A] truncate">{{ $sRen->service_name }}</div>
                                <span class="text-[11px] text-slate-400">Expiry {{ $sRen->due_date?->format('d M Y') ?? '—' }} &bull; Opens {{ $sRen->due_date?->copy()->subDays(60)->format('d M Y') ?? '—' }}</span>
                            </div>
                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-bold shrink-0">Not Yet Open</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Recent Payments & Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-3">
            <div class="flex items-center justify-between border-b border-[#E8ECF3] pb-3">
                <h2 class="text-base font-extrabold text-[#0B1F3A]">Recent Payments</h2>
                <a href="{{ route('client.payments.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">All Payments</a>
            </div>
            @forelse($recentPayments as $pay)
                <div class="flex items-center justify-between gap-3 py-2 border-b border-[#E8ECF3] last:border-0 text-xs">
                    <div>
                        <div class="font-mono font-bold text-[#0B1F3A]">{{ $pay->payment_reference }}</div>
                        <div class="text-[11px] text-slate-400">{{ $pay->invoice?->invoice_number }} &bull; {{ $pay->payment_date?->format('d M Y') }}</div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-[#0B1F3A]">{{ $pay->currency }} {{ number_format((float) $pay->amount, 2) }}</div>
                        <x-client.status-badge :status="$pay->status" />
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-4 text-center">No payments recorded yet.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-3">
            <div class="border-b border-[#E8ECF3] pb-3">
                <h2 class="text-base font-extrabold text-[#0B1F3A]">Recent Activity &amp; Notifications</h2>
            </div>
            @forelse($recentUpdates as $act)
                <div class="py-2 border-b border-[#E8ECF3] last:border-0 text-xs">
                    <div class="font-semibold text-[#0B1F3A]">{{ $act->client_label ?? $act->description }}</div>
                    <div class="text-[11px] text-slate-400 mt-0.5">{{ $act->created_at?->diffForHumans() }}</div>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-4 text-center">No recent notifications.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
