@extends('layouts.client')

@section('title', 'My Renewals')

@section('content')
<div class="space-y-6">
    <x-client.page-header eyebrow="Services, Subscriptions & AMC" title="My Renewals" subtitle="View all your domains, hosting, SSL certificates, API integrations, and maintenance plans." />

    @php
        $tabs = [
            'all' => 'All Services',
            'domain' => 'Domain',
            'hosting' => 'Hosting & Server',
            'ssl' => 'SSL Certificate',
            'api' => 'API & Integrations',
            'maintenance' => 'Maintenance & AMC',
        ];
    @endphp

    <div class="flex flex-wrap gap-2">
        @foreach($tabs as $key => $label)
            <a href="{{ route('client.renewals.index', $key === 'all' ? [] : ['category' => $key]) }}"
               class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ ($category ?? 'all') === $key ? 'bg-[#0B1F3A] text-white shadow-xs' : 'bg-white border border-[#E8ECF3] text-slate-600 hover:border-[#F4511E]' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    @if($services->isEmpty())
        <x-client.empty-state title="No services found" message="Active domains, hosting, SSL, API integrations, and maintenance plans assigned to your account will appear here." />
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach($services as $svc)
                @php
                    $daysRemaining = $svc['days_remaining'];
                    $statusLabel = match ($svc['status']) {
                        'awaiting_verification' => 'Awaiting Verification',
                        'pending_payment' => 'Pending Payment',
                        'payment_due' => 'Payment Due',
                        'expiring_soon' => 'Expiring Soon',
                        default => ucwords(str_replace('_', ' ', $svc['status'])),
                    };
                @endphp
                <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 shadow-xs flex flex-col justify-between gap-4">
                    <div class="space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">{{ $svc['category_label'] }}</span>
                            <x-client.status-badge :status="$svc['status']" :label="$statusLabel" />
                        </div>
                        <div>
                            <h2 class="text-base font-extrabold text-[#0B1F3A]">{{ $svc['name'] }}</h2>
                            @if($svc['subtitle'])
                                <div class="text-xs text-slate-500 mt-0.5">{{ $svc['subtitle'] }}</div>
                            @endif
                            @if($svc['project'])
                                <div class="text-[11px] text-slate-400 mt-0.5">Project: {{ $svc['project']->title }}</div>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-2.5 text-[11px] pt-3 border-t border-[#E8ECF3]">
                            @foreach(array_slice($svc['details'], 0, 4, true) as $k => $v)
                                <div>
                                    <span class="text-slate-400 block">{{ $k }}</span>
                                    <strong class="text-[#0B1F3A]">{{ $v }}</strong>
                                </div>
                            @endforeach
                            <div>
                                <span class="text-slate-400 block">Renewal Available</span>
                                <strong class="text-[#0B1F3A]">{{ $svc['renewal_available_from']?->format('d M Y') ?? '—' }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-400 block">Renewal Status</span>
                                @if(($svc['days_until_window'] ?? 0) > 0)
                                    <strong class="text-slate-600">Opens in {{ $svc['days_until_window'] }} day(s)</strong>
                                @elseif($daysRemaining !== null && $daysRemaining < 0)
                                    <strong class="text-rose-600">{{ abs($daysRemaining) }} day(s) overdue</strong>
                                @elseif($daysRemaining === 0)
                                    <strong class="text-amber-600">Due today</strong>
                                @else
                                    <strong class="text-emerald-700">{{ $svc['renewal_status_label'] ?? 'Window Open' }}</strong>
                                @endif
                            </div>
                        </div>

                        @if($svc['pending_manual_payment'])
                            <div class="rounded-xl bg-amber-50 border border-amber-200 px-3 py-2 text-[11px] font-bold text-amber-800">
                                Payment Submitted — Awaiting Verification
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center gap-2 pt-2">
                        <a href="{{ route('client.services.show', [$svc['type_slug'], $svc['id']]) }}" class="flex-1 text-center py-2 rounded-xl border border-[#E8ECF3] text-xs font-bold text-[#0B1F3A] hover:bg-slate-50">
                            View Details
                        </a>
                        @if(!empty($svc['can_pay_initial_invoice']) && $svc['open_invoice'])
                            <a href="{{ route('client.pay.invoice.preview', $svc['open_invoice']) }}" class="flex-1 text-center py-2 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white text-xs font-extrabold">
                                Pay Initial Invoice
                            </a>
                        @elseif(!empty($svc['can_renew_now']) && $svc['open_invoice'])
                            <a href="{{ route('client.pay.invoice.preview', $svc['open_invoice']) }}" class="flex-1 text-center py-2 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white text-xs font-extrabold">
                                Renew Now
                            </a>
                        @elseif(!empty($svc['can_renew_now']) && $svc['unpaid_renewal'])
                            <form method="POST" action="{{ route('client.pay.renewal.initiate', $svc['unpaid_renewal']) }}" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full py-2 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white text-xs font-extrabold cursor-pointer">
                                    Renew Now
                                </button>
                            </form>
                        @elseif($continuePayRow = collect($svc['payment_history'] ?? [])->firstWhere('can_pay_invoice', true))
                            <a href="{{ route('client.pay.invoice.preview', $continuePayRow['invoice']) }}" class="flex-1 text-center py-2 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white text-xs font-extrabold">
                                {{ !empty($continuePayRow['has_active_pending_txn']) ? 'Continue Payment' : 'Pay Now' }}
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
