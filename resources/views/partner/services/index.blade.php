@extends('layouts.partner')

@section('title', 'Customer Services & Renewals')

@section('content')
@php
    $categoryTitle = match ($category) {
        'domain' => 'Domain Renewals',
        'hosting' => 'Hosting & Server Renewals',
        'ssl' => 'SSL Renewals',
        'api_integration', 'api' => 'API & Integration Renewals',
        'amc', 'maintenance' => 'Maintenance & AMC Renewals',
        default => 'Customer Services',
    };
    $statusBadge = function (string $st) {
        return match (strtolower($st)) {
            'active', 'renewed', 'paid' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'expiring_soon', 'upcoming', 'payment_due', 'pending_payment' => 'bg-amber-50 text-amber-700 border-amber-200',
            'overdue', 'expired' => 'bg-red-50 text-red-700 border-red-200',
            default => 'bg-slate-100 text-slate-700 border-[#E8ECF3]',
        };
    };
@endphp
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">Service Lifecycle</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] mt-0.5">{{ $categoryTitle }}</h1>
            <p class="text-sm text-slate-500">Customer-wise domains, hosting, SSL, API integrations, and maintenance contracts.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('partner.services.renewals', ['filter' => 'upcoming']) }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A] hover:border-[#0B1F3A] transition">Upcoming Renewals</a>
            <a href="{{ route('partner.services.renewals', ['filter' => 'overdue']) }}" class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold hover:bg-[#F4511E] transition">Overdue</a>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <!-- Filters -->
    <form method="GET" action="{{ route('partner.services.index') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-4 shadow-xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <select name="customer_id" class="rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm bg-white focus:border-[#0B1F3A] focus:outline-none">
            <option value="">All Assigned Customers</option>
            @foreach($customers as $c)
                <option value="{{ $c->id }}" @selected((int) $selectedCustomerId === (int) $c->id)>{{ $c->company_name ?: $c->contact_name }} ({{ $c->customer_code }})</option>
            @endforeach
        </select>
        <select name="category" class="rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm bg-white focus:border-[#0B1F3A] focus:outline-none">
            <option value="">All Categories</option>
            <option value="domain" @selected($category === 'domain')>Domain</option>
            <option value="hosting" @selected($category === 'hosting')>Hosting &amp; Server</option>
            <option value="ssl" @selected($category === 'ssl')>SSL Certificate</option>
            <option value="api_integration" @selected($category === 'api_integration')>API &amp; Integration</option>
            <option value="amc" @selected($category === 'amc')>Maintenance &amp; AMC</option>
        </select>
        <select name="status" class="rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm bg-white focus:border-[#0B1F3A] focus:outline-none">
            <option value="all" @selected($statusFilter === 'all')>All Service States</option>
            <option value="active" @selected($statusFilter === 'active')>Active</option>
            <option value="upcoming_renewal" @selected($statusFilter === 'upcoming_renewal')>Upcoming Renewal</option>
            <option value="due_today" @selected($statusFilter === 'due_today')>Due Today</option>
            <option value="overdue" @selected($statusFilter === 'overdue')>Overdue</option>
            <option value="expired" @selected($statusFilter === 'expired')>Expired</option>
            <option value="renewed" @selected($statusFilter === 'renewed')>Renewed</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-[#0B1F3A] hover:bg-[#F4511E] text-white text-xs font-bold px-4 py-2.5 transition cursor-pointer">Apply Filter</button>
            <a href="{{ route('partner.services.index') }}" class="rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-xs font-bold text-slate-600 flex items-center">Reset</a>
        </div>
    </form>

    @if($services->isEmpty())
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-12 text-center shadow-xs">
            <p class="text-sm font-bold text-[#0B1F3A]">No matching services found</p>
            <p class="text-xs text-slate-500 mt-1">Adjust your customer, category, or status filters to view services.</p>
        </div>
    @else
        <!-- Mobile Cards -->
        <div class="md:hidden space-y-3">
            @foreach($services as $svc)
                @php $st = $svc['status'] ?? $svc['service_status'] ?? 'active'; @endphp
                <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4 space-y-3 shadow-xs text-xs">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-[11px] font-mono text-slate-400 truncate">{{ $svc['customer_code'] }} &bull; {{ $svc['customer_name'] }}</p>
                            <p class="text-sm font-extrabold text-[#0B1F3A] truncate mt-0.5">{{ $svc['name'] ?? $svc['service_name'] ?? 'Service' }}</p>
                            <p class="text-slate-500 truncate">{{ $svc['category_label'] ?? ucfirst($svc['type_slug']) }} &bull; {{ $svc['subtitle'] ?? '—' }}</p>
                        </div>
                        <div class="flex flex-col items-end gap-1 shrink-0">
                            <span class="px-2.5 py-0.5 rounded-lg border text-[10px] font-bold capitalize whitespace-nowrap {{ $statusBadge($svc['service_status'] ?? 'active') }}">{{ $svc['service_status_label'] ?? 'Active' }}</span>
                            <span class="px-2.5 py-0.5 rounded-lg bg-[#F5F6FC] border border-[#E8ECF3] text-[10px] font-semibold text-[#0B1F3A] whitespace-nowrap">{{ $svc['renewal_status_label'] ?? '—' }}</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between pt-2.5 border-t border-[#E8ECF3]">
                        <div>
                            <span>Expiry: <strong class="text-[#0B1F3A]">{{ $svc['expiry_date']?->format('d M Y') ?? '—' }}</strong></span>
                            @if(!empty($svc['renewal_available_from']))
                                <div class="text-[10px] text-slate-400">
                                    Window: {{ $svc['renewal_available_from']->format('d M Y') }}
                                    @if(($svc['days_until_window'] ?? 0) > 0)
                                        ({{ $svc['days_until_window'] }}d left)
                                    @endif
                                </div>
                            @endif
                        </div>
                        <span class="font-extrabold text-sm text-[#0B1F3A]">₹{{ number_format((float) ($svc['amount'] ?? $svc['renewal_price'] ?? 0), 2) }}</span>
                    </div>
                    <div class="flex gap-2 pt-1">
                        <a href="{{ route('partner.services.show', [$svc['customer_id'], $svc['type_slug'], $svc['id']]) }}" class="flex-1 text-center py-2.5 rounded-xl border border-[#E8ECF3] font-bold text-[#0B1F3A]">Details</a>
                        @if($st === 'awaiting_verification')
                            <span class="flex-1 text-center py-2.5 rounded-xl bg-amber-50 text-amber-700 font-bold">Awaiting Verification</span>
                        @elseif(!empty($svc['can_renew_now']))
                            <form method="POST" action="{{ route('partner.services.renew', [$svc['customer_id'], $svc['type_slug'], $svc['id']]) }}" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#F4511E] text-white font-bold cursor-pointer">
                                    {{ !empty($svc['open_invoice']) ? 'Pay Due' : 'Renew Now' }}
                                </button>
                            </form>
                        @elseif(!empty($svc['renewal_available_from']))
                            <span class="flex-1 text-center py-2.5 rounded-xl bg-slate-100 text-slate-500 font-bold">
                                Opens {{ $svc['renewal_available_from']->format('d M Y') }}
                            </span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Desktop Table -->
        <div class="hidden md:block bg-white rounded-2xl border border-[#E8ECF3] shadow-xs overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="border-b border-[#E8ECF3] bg-[#F5F6FC] text-[11px] font-extrabold uppercase tracking-wider text-slate-600">
                        <th class="px-5 py-3.5">Customer</th>
                        <th class="px-5 py-3.5">Service &amp; Category</th>
                        <th class="px-5 py-3.5">Expiry / Window</th>
                        <th class="px-5 py-3.5">Amount</th>
                        <th class="px-5 py-3.5">Service Status</th>
                        <th class="px-5 py-3.5">Renewal Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @foreach($services as $svc)
                        @php $st = $svc['status'] ?? $svc['service_status'] ?? 'active'; @endphp
                        <tr class="hover:bg-[#F5F6FC]/60 transition">
                            <td class="px-5 py-3.5 text-xs">
                                <p class="font-bold text-[#0B1F3A]">{{ $svc['customer_name'] }}</p>
                                <p class="font-mono text-slate-400">{{ $svc['customer_code'] }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs">
                                <p class="font-bold text-[#0B1F3A]">{{ $svc['name'] ?? $svc['service_name'] ?? 'Service' }}</p>
                                <p class="text-slate-500">{{ $svc['category_label'] ?? ucfirst($svc['type_slug']) }} &bull; {{ $svc['subtitle'] ?? '—' }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs font-semibold text-[#172B45]">
                                <div>{{ $svc['expiry_date']?->format('d M Y') ?? '—' }}</div>
                                @if(!empty($svc['renewal_available_from']))
                                    <div class="text-[11px] font-normal text-slate-400">
                                        Window: {{ $svc['renewal_available_from']->format('d M Y') }}
                                        @if(($svc['days_until_window'] ?? 0) > 0)
                                            ({{ $svc['days_until_window'] }}d)
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-xs font-extrabold text-[#0B1F3A]">₹{{ number_format((float) ($svc['amount'] ?? $svc['renewal_price'] ?? 0), 2) }}</td>
                            <td class="px-5 py-3.5 text-xs">
                                <span class="inline-block px-2.5 py-1 rounded-lg border font-bold capitalize whitespace-nowrap {{ $statusBadge($svc['service_status'] ?? 'active') }}">{{ $svc['service_status_label'] ?? 'Active' }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-xs">
                                <span class="inline-block px-2.5 py-1 rounded-lg bg-[#F5F6FC] border border-[#E8ECF3] font-semibold text-[#0B1F3A] whitespace-nowrap">{{ $svc['renewal_status_label'] ?? '—' }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('partner.services.show', [$svc['customer_id'], $svc['type_slug'], $svc['id']]) }}" class="px-3 py-1.5 rounded-lg border border-[#E8ECF3] text-xs font-bold text-[#0B1F3A] hover:border-[#0B1F3A]">Details</a>
                                @if($st === 'awaiting_verification')
                                    <span class="px-3 py-1.5 rounded-lg bg-amber-50 text-amber-700 text-xs font-bold">Awaiting Verification</span>
                                @elseif(!empty($svc['can_renew_now']))
                                    <form method="POST" action="{{ route('partner.services.renew', [$svc['customer_id'], $svc['type_slug'], $svc['id']]) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold cursor-pointer transition">
                                            {{ !empty($svc['open_invoice']) ? 'Pay Due' : 'Renew Now' }}
                                        </button>
                                    </form>
                                @elseif(!empty($svc['renewal_available_from']))
                                    <span class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-500 text-xs font-semibold">
                                        Opens {{ $svc['renewal_available_from']->format('d M Y') }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
