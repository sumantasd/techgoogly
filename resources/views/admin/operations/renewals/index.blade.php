@extends('admin.layouts.app')
@section('title', 'Service Renewals & Billing')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 border border-[#E8ECF3] shadow-xs">
        <div>
            <div class="text-[11px] font-mono font-bold uppercase tracking-wider text-[#F4511E]">Renewals &amp; Subscriptions</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Renewal Dashboard &amp; Billing Queue</h1>
            <p class="text-xs sm:text-sm text-slate-500">Track upcoming expiries, monthly maintenance periods, overdue bills, and reminder history.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @can('manage', \App\Models\ServiceRenewal::class)
                <a href="{{ route('admin.renewals.settings') }}" class="px-4 py-2.5 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] text-xs font-bold text-[#0B1F3A]">Reminder Settings</a>
            @endcan
            @can('create', \App\Models\ServiceRenewal::class)
                <form method="POST" action="{{ route('admin.renewals.sync') }}">@csrf
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D93D0E] text-white text-xs font-extrabold shadow-sm cursor-pointer">Sync Upcoming Periods</button>
                </form>
            @endcan
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-semibold text-emerald-800">{{ session('success') }}</div>
    @endif

    <!-- Status Tabs -->
    <div class="flex flex-wrap gap-2">
        @foreach([
            'upcoming' => 'Upcoming',
            'due_today' => 'Due Today',
            'overdue' => 'Overdue',
            'paid' => 'Paid',
            'renewed' => 'Renewed',
            'cancelled' => 'Cancelled / Waived',
        ] as $key => $label)
            <a href="{{ route('admin.renewals.index', ['tab' => $key]) }}"
               class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $tab === $key ? 'bg-[#0B1F3A] text-white' : 'bg-white border border-[#E8ECF3] text-[#0B1F3A] hover:bg-[#F5F6FC]' }}">
                {{ $label }} <span class="ml-1 opacity-75">({{ $counts[$key] ?? 0 }})</span>
            </a>
        @endforeach
    </div>

    <!-- Filter Bar -->
    <form method="GET" class="bg-white rounded-2xl border border-[#E8ECF3] p-4 flex flex-wrap items-center gap-3 text-xs">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search renewal #, customer..." class="flex-1 min-w-[200px] h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-[#0B1F3A]">
        <select name="customer_id" class="h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-[#0B1F3A]">
            <option value="">All Customers</option>
            @foreach($customers as $c)
                <option value="{{ $c->id }}" @selected((int) request('customer_id') === (int) $c->id)>{{ $c->company_name ?: $c->contact_name }}</option>
            @endforeach
        </select>
        <button type="submit" class="h-10 px-4 rounded-xl bg-[#0B1F3A] text-white font-bold">Filter</button>
    </form>

    <!-- Renewals Table -->
    <div class="bg-white rounded-3xl border border-[#E8ECF3] shadow-xs overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse">
            <thead>
                <tr class="border-b border-[#E8ECF3] bg-[#F5F6FC] text-slate-500 uppercase font-mono">
                    <th class="px-5 py-3.5">Renewal &amp; Service</th>
                    <th class="px-5 py-3.5">Customer</th>
                    <th class="px-5 py-3.5">Billing Period</th>
                    <th class="px-5 py-3.5">Due Date</th>
                    <th class="px-5 py-3.5">Amount</th>
                    <th class="px-5 py-3.5">Invoice &amp; Payment</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E8ECF3]">
                @forelse($renewals as $r)
                    @php
                        $svcName = $r->renewable?->domain_name ?? $r->renewable?->service_name ?? $r->renewable?->integration_name ?? $r->renewable?->title ?? 'Service';
                    @endphp
                    <tr class="hover:bg-[#F5F6FC]/60">
                        <td class="px-5 py-3.5">
                            <div class="font-mono text-[11px] text-[#F4511E] font-bold">{{ $r->renewal_number }}</div>
                            <div class="font-bold text-[#0B1F3A]">{{ $svcName }}</div>
                            <div class="text-[10px] uppercase text-slate-400">{{ str_replace('_',' ',$r->service_category) }}</div>
                        </td>
                        <td class="px-5 py-3.5 font-semibold text-[#0B1F3A]">{{ $r->customer?->company_name ?: $r->customer?->contact_name }}</td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $r->period_start_date?->format('d M Y') }} &ndash; {{ $r->period_end_date?->format('d M Y') }}</td>
                        <td class="px-5 py-3.5 font-mono font-bold text-[#0B1F3A]">{{ $r->due_date?->format('d M Y') }}</td>
                        <td class="px-5 py-3.5 font-mono font-bold text-[#0B1F3A]">{{ $r->currency }} {{ number_format((float)$r->amount, 2) }}</td>
                        <td class="px-5 py-3.5">
                            @if($r->invoice)
                                <a href="{{ route('admin.invoices.show', $r->invoice) }}" class="font-mono font-bold text-[#0B1F3A] hover:text-[#F4511E]">{{ $r->invoice->invoice_number }}</a>
                            @else
                                <span class="text-slate-400">Unbilled</span>
                            @endif
                            <div class="mt-0.5"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-[#F5F6FC] text-[#0B1F3A]">{{ $r->payment_status }}</span></div>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-2">
                            <a href="{{ route('admin.renewals.show', $r) }}" class="font-bold text-[#0B1F3A] hover:text-[#F4511E]">View</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-10 text-center text-slate-400">No renewal records in this view.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $renewals->links() }}</div>

    <!-- Recent Reminder History -->
    <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 shadow-xs space-y-4">
        <h2 class="text-base font-extrabold text-[#0B1F3A]">Recent Reminder Dispatch History</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-[#E8ECF3] text-slate-400 uppercase font-mono">
                        <th class="py-2 pr-4">Renewal</th>
                        <th class="py-2 pr-4">Customer</th>
                        <th class="py-2 pr-4">Stage</th>
                        <th class="py-2 pr-4">Recipient</th>
                        <th class="py-2">Email Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($recentReminders as $rl)
                        <tr>
                            <td class="py-2.5 pr-4 font-mono font-bold text-[#0B1F3A]">{{ $rl->serviceRenewal?->renewal_number }}</td>
                            <td class="py-2.5 pr-4">{{ $rl->customer?->company_name ?: $rl->customer?->contact_name }}</td>
                            <td class="py-2.5 pr-4 font-mono text-[#F4511E]">{{ $rl->stage_key }}</td>
                            <td class="py-2.5 pr-4 text-slate-600">{{ $rl->sent_to_email }}</td>
                            <td class="py-2.5 font-bold uppercase text-[10px]">{{ $rl->emailLog?->status ?? $rl->status }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-4 text-center text-slate-400">No reminders queued yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
