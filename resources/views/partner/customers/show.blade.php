@extends('layouts.partner')

@section('title', ($customer->company_name ?: $customer->contact_name) . ' — Customer Details')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('partner.customers.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to My Customers</a>
            <div class="flex flex-wrap items-center gap-2.5 mt-1">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">{{ $customer->company_name ?: $customer->contact_name }}</h1>
                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold uppercase {{ $customer->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $customer->status }}</span>
                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold capitalize bg-slate-100 text-[#0B1F3A]">{{ str_replace('_', ' ', $customer->approval_status) }}</span>
            </div>
            <p class="text-xs font-mono text-slate-400 mt-1">{{ $customer->customer_code }} &bull; {{ $customer->industry ?: 'General Business' }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('partner.services.index', ['customer_id' => $customer->id]) }}" class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold hover:bg-[#F4511E] transition">Customer Services</a>
            <a href="{{ route('partner.tickets.create') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-[#0B1F3A] text-xs font-bold hover:border-[#0B1F3A] transition">Raise Ticket</a>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <!-- Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <!-- Company Information -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 shadow-xs space-y-3 text-xs">
            <h2 class="text-sm font-extrabold text-[#0B1F3A] pb-2 border-b border-[#E8ECF3]">Company Information</h2>
            <div class="flex justify-between gap-2"><span class="text-slate-400 font-semibold">Company Name</span><span class="font-bold text-[#0B1F3A] text-right">{{ $customer->company_name ?: '—' }}</span></div>
            <div class="flex justify-between gap-2"><span class="text-slate-400 font-semibold">Industry</span><span class="font-semibold text-[#172B45] text-right">{{ $customer->industry ?: '—' }}</span></div>
            <div class="flex justify-between gap-2"><span class="text-slate-400 font-semibold">GSTIN</span><span class="font-mono font-semibold text-[#172B45] text-right">{{ $customer->gstin ?: '—' }}</span></div>
            <div class="flex justify-between gap-2"><span class="text-slate-400 font-semibold">Portal Access</span><span class="px-2 py-0.5 rounded bg-[#F5F6FC] font-bold capitalize">{{ str_replace('_', ' ', $customer->login_status ?? 'none') }}</span></div>
        </div>

        <!-- Contact Information -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 shadow-xs space-y-3 text-xs">
            <h2 class="text-sm font-extrabold text-[#0B1F3A] pb-2 border-b border-[#E8ECF3]">Contact Information</h2>
            <div class="flex justify-between gap-2"><span class="text-slate-400 font-semibold">Primary Contact</span><span class="font-bold text-[#0B1F3A] text-right">{{ $customer->contact_name }}</span></div>
            <div class="flex justify-between gap-2"><span class="text-slate-400 font-semibold">Email Address</span><span class="font-semibold text-[#172B45] text-right break-all">{{ $customer->email }}</span></div>
            <div class="flex justify-between gap-2"><span class="text-slate-400 font-semibold">Phone Number</span><span class="font-semibold text-[#172B45] text-right">{{ $customer->phone ?: '—' }}</span></div>
            <div class="flex justify-between gap-2"><span class="text-slate-400 font-semibold">Alternate Phone</span><span class="font-semibold text-[#172B45] text-right">{{ $customer->alternate_phone ?: '—' }}</span></div>
        </div>

        <!-- Address -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 shadow-xs space-y-3 text-xs">
            <h2 class="text-sm font-extrabold text-[#0B1F3A] pb-2 border-b border-[#E8ECF3]">Address &amp; Location</h2>
            <div class="flex justify-between gap-2"><span class="text-slate-400 font-semibold">City</span><span class="font-semibold text-[#172B45] text-right">{{ $customer->city ?: '—' }}</span></div>
            <div class="flex justify-between gap-2"><span class="text-slate-400 font-semibold">State</span><span class="font-semibold text-[#172B45] text-right">{{ $customer->state ?: '—' }}</span></div>
            <div class="flex justify-between gap-2"><span class="text-slate-400 font-semibold">Country</span><span class="font-semibold text-[#172B45] text-right">{{ $customer->country ?: '—' }}</span></div>
            <div>
                <span class="text-slate-400 font-semibold block mb-1">Billing Address</span>
                <p class="text-[#172B45] leading-relaxed">{{ $customer->billing_address ?: 'Not provided' }}</p>
            </div>
        </div>
    </div>

    <!-- Assigned Projects & Registered Services -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-extrabold text-[#0B1F3A]">Assigned Projects ({{ $customer->projects->count() }})</h2>
                <a href="{{ route('partner.projects.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">All Projects</a>
            </div>
            @forelse($customer->projects as $proj)
                <a href="{{ route('partner.projects.show', $proj) }}" class="p-3.5 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] hover:border-[#F4511E] flex justify-between items-center text-xs transition">
                    <div class="min-w-0">
                        <div class="font-bold text-[#0B1F3A] truncate">{{ $proj->title }}</div>
                        <div class="text-slate-500 font-mono mt-0.5">{{ $proj->project_code }} &bull; {{ str_replace('_', ' ', $proj->status) }}</div>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-white border border-[#E8ECF3] font-extrabold text-[#F4511E] shrink-0">{{ (int) $proj->progress_percent }}%</span>
                </a>
            @empty
                <p class="text-xs text-slate-400 py-4 text-center">No projects assigned yet.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-extrabold text-[#0B1F3A]">Registered Services ({{ $services->count() }})</h2>
                <a href="{{ route('partner.services.index', ['customer_id' => $customer->id]) }}" class="text-xs font-bold text-[#F4511E] hover:underline">Manage Services</a>
            </div>
            @forelse($services as $svc)
                <div class="p-3.5 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] flex items-center justify-between gap-3 text-xs">
                    <div class="min-w-0">
                        <p class="font-bold text-[#0B1F3A] truncate">{{ $svc['name'] }}</p>
                        <p class="text-slate-500">{{ $svc['category_label'] }} &bull; Exp: {{ $svc['expiry_date']?->format('d M Y') ?? '—' }}</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="font-extrabold text-[#0B1F3A]">₹{{ number_format((float) $svc['amount'], 2) }}</span>
                        <a href="{{ route('partner.services.show', [$customer->id, $svc['type_slug'], $svc['id']]) }}" class="px-2.5 py-1 rounded-lg bg-[#0B1F3A] text-white font-bold hover:bg-[#F4511E] transition">View</a>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-4 text-center">No registered services for this customer.</p>
            @endforelse
        </div>
    </div>

    <!-- Upcoming Renewals, Renewal History & Support Tickets -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 shadow-xs space-y-3">
            <h2 class="text-sm font-extrabold text-[#0B1F3A]">Upcoming Renewals ({{ $upcomingRenewals->count() }})</h2>
            @forelse($upcomingRenewals as $ren)
                <div class="p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] flex items-center justify-between text-xs gap-2">
                    <div class="min-w-0">
                        <p class="font-bold text-[#0B1F3A] truncate">{{ $ren->service_name ?? $ren->renewal_number }}</p>
                        <p class="text-slate-500">Due: {{ $ren->due_date?->format('d M Y') ?? '—' }}</p>
                    </div>
                    <form method="POST" action="{{ route('partner.renewals.pay', $ren) }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#F4511E] text-white font-bold cursor-pointer">Renew</button>
                    </form>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-3">No upcoming unpaid renewals.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 shadow-xs space-y-3">
            <h2 class="text-sm font-extrabold text-[#0B1F3A]">Renewal History ({{ $renewalHistory->count() }})</h2>
            @forelse($renewalHistory as $hist)
                <div class="p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] flex items-center justify-between text-xs">
                    <div class="min-w-0">
                        <p class="font-bold text-[#0B1F3A] truncate">{{ $hist->service_name ?? $hist->renewal_number }}</p>
                        <p class="text-slate-500">{{ $hist->renewed_at?->format('d M Y') ?? $hist->due_date?->format('d M Y') }}</p>
                    </div>
                    <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-bold">Paid</span>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-3">No completed renewals yet.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 shadow-xs space-y-3">
            <h2 class="text-sm font-extrabold text-[#0B1F3A]">Support Tickets ({{ $tickets->count() }})</h2>
            @forelse($tickets as $t)
                <a href="{{ route('partner.tickets.show', $t) }}" class="block p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] hover:border-[#0B1F3A]/40 text-xs transition">
                    <div class="flex justify-between font-bold text-[#0B1F3A]">
                        <span class="font-mono">{{ $t->ticket_number }}</span>
                        <span class="capitalize text-[#F4511E]">{{ str_replace('_', ' ', $t->status) }}</span>
                    </div>
                    <p class="text-slate-600 truncate mt-0.5">{{ $t->subject }}</p>
                </a>
            @empty
                <p class="text-xs text-slate-400 py-3">No support tickets for this customer.</p>
            @endforelse
        </div>
    </div>

    <!-- Financial History Section (4 Tabs) -->
    <div class="bg-white rounded-2xl border border-[#E8ECF3] shadow-xs overflow-hidden" id="financialHistorySection">
        <div class="p-5 sm:p-6 border-b border-[#E8ECF3] flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">Read-Only Financial Overview</span>
                <h2 class="text-lg sm:text-xl font-extrabold text-[#0B1F3A] mt-0.5">Financial History</h2>
                <p class="text-xs text-slate-500">Invoices, payment records, official receipts, and outstanding dues for this customer.</p>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs">
                <div class="px-3.5 py-2 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3]">
                    <p class="text-[10px] font-bold uppercase text-slate-400">Invoices</p>
                    <p class="font-extrabold text-[#0B1F3A]">{{ $invoices->count() }}</p>
                </div>
                <div class="px-3.5 py-2 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3]">
                    <p class="text-[10px] font-bold uppercase text-slate-400">Payments</p>
                    <p class="font-extrabold text-[#0B1F3A]">{{ $payments->count() }}</p>
                </div>
                <div class="px-3.5 py-2 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3]">
                    <p class="text-[10px] font-bold uppercase text-slate-400">Receipts</p>
                    <p class="font-extrabold text-emerald-700">{{ $receipts->count() }}</p>
                </div>
                <div class="px-3.5 py-2 rounded-xl {{ $totalOutstanding > 0 ? 'bg-red-50 border-red-200' : 'bg-emerald-50 border-emerald-200' }} border">
                    <p class="text-[10px] font-bold uppercase {{ $totalOutstanding > 0 ? 'text-red-600' : 'text-emerald-700' }}">Outstanding</p>
                    <p class="font-extrabold {{ $totalOutstanding > 0 ? 'text-red-700' : 'text-emerald-700' }}">₹{{ number_format($totalOutstanding, 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="px-5 sm:px-6 pt-3 border-b border-[#E8ECF3] flex flex-wrap gap-2 bg-[#F5F6FC]/50" role="tablist" aria-label="Customer Financial History Tabs">
            @foreach(['invoices' => 'Invoices', 'payments' => 'Payments', 'receipts' => 'Receipts', 'dues' => 'Outstanding Dues'] as $tabKey => $tabLabel)
                <button type="button"
                        data-fin-tab="{{ $tabKey }}"
                        class="fin-tab-btn px-4 py-2.5 text-xs font-extrabold rounded-t-xl border-b-2 transition cursor-pointer {{ $tabKey === 'invoices' ? 'border-[#F4511E] text-[#0B1F3A] bg-white' : 'border-transparent text-slate-500 hover:text-[#0B1F3A]' }}">
                    {{ $tabLabel }}
                </button>
            @endforeach
        </div>

        <!-- Tab 1: Invoices -->
        <div data-fin-panel="invoices" class="fin-tab-panel p-5 sm:p-6">
            @if($invoices->isEmpty())
                <div class="py-10 text-center text-sm text-slate-400">No invoices issued for this customer yet.</div>
            @else
                <div class="md:hidden space-y-3">
                    @foreach($invoices as $inv)
                        <div class="p-4 rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] space-y-2 text-xs">
                            <div class="flex items-center justify-between">
                                <span class="font-mono font-bold text-[#0B1F3A]">{{ $inv->invoice_number }}</span>
                                <span class="px-2 py-0.5 rounded bg-white border border-[#E8ECF3] font-bold capitalize">{{ str_replace('_', ' ', $inv->status) }}</span>
                            </div>
                            <div class="flex justify-between text-slate-500">
                                <span>Date: {{ $inv->invoice_date?->format('d M Y') ?? '—' }}</span>
                                <span>Due: {{ $inv->due_date?->format('d M Y') ?? '—' }}</span>
                            </div>
                            <div class="flex justify-between font-bold text-[#0B1F3A] pt-1 border-t border-[#E8ECF3]">
                                <span>Total: ₹{{ number_format((float) $inv->grand_total, 2) }}</span>
                                <span class="text-[#F4511E]">Bal: ₹{{ number_format((float) $inv->balance_due, 2) }}</span>
                            </div>
                            <div class="flex gap-2 pt-1">
                                <a href="{{ route('partner.invoices.show', $inv) }}" class="flex-1 text-center py-2 rounded-xl bg-[#0B1F3A] text-white font-bold">View</a>
                                <a href="{{ route('partner.invoices.pdf', $inv) }}" class="flex-1 text-center py-2 rounded-xl border border-[#E8ECF3] bg-white text-[#0B1F3A] font-bold">PDF</a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="border-b border-[#E8ECF3] bg-[#F5F6FC] text-[11px] font-extrabold uppercase tracking-wider text-slate-600">
                                <th class="px-4 py-3">Invoice #</th>
                                <th class="px-4 py-3">Invoice Date</th>
                                <th class="px-4 py-3">Due Date</th>
                                <th class="px-4 py-3">Total</th>
                                <th class="px-4 py-3">Paid</th>
                                <th class="px-4 py-3">Balance</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E8ECF3]">
                            @foreach($invoices as $inv)
                                @php
                                    $invBadge = match ($inv->status) {
                                        'paid' => 'bg-emerald-50 text-emerald-700',
                                        'partially_paid' => 'bg-blue-50 text-blue-700',
                                        'overdue' => 'bg-red-50 text-red-700',
                                        default => 'bg-amber-50 text-amber-700',
                                    };
                                @endphp
                                <tr class="hover:bg-[#F5F6FC]/60">
                                    <td class="px-4 py-3 font-mono font-bold text-[#0B1F3A]">{{ $inv->invoice_number }}</td>
                                    <td class="px-4 py-3">{{ $inv->invoice_date?->format('d M Y') ?? '—' }}</td>
                                    <td class="px-4 py-3">{{ $inv->due_date?->format('d M Y') ?? '—' }}</td>
                                    <td class="px-4 py-3 font-extrabold text-[#0B1F3A]">₹{{ number_format((float) $inv->grand_total, 2) }}</td>
                                    <td class="px-4 py-3 font-semibold text-emerald-700">₹{{ number_format((float) $inv->paid_amount, 2) }}</td>
                                    <td class="px-4 py-3 font-bold text-[#F4511E]">₹{{ number_format((float) $inv->balance_due, 2) }}</td>
                                    <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-lg font-bold capitalize {{ $invBadge }}">{{ str_replace('_', ' ', $inv->status) }}</span></td>
                                    <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('partner.invoices.show', $inv) }}" class="px-3 py-1.5 rounded-lg bg-[#0B1F3A] text-white font-bold hover:bg-[#F4511E] transition">View</a>
                                        <a href="{{ route('partner.invoices.pdf', $inv) }}" class="px-3 py-1.5 rounded-lg border border-[#E8ECF3] font-bold text-[#0B1F3A] hover:border-[#0B1F3A]">PDF</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Tab 2: Payments -->
        <div data-fin-panel="payments" class="fin-tab-panel hidden p-5 sm:p-6">
            @if($payments->isEmpty())
                <div class="py-10 text-center text-sm text-slate-400">No payments recorded for this customer yet.</div>
            @else
                <div class="md:hidden space-y-3">
                    @foreach($payments as $pay)
                        <div class="p-4 rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] space-y-1.5 text-xs">
                            <div class="flex justify-between font-bold text-[#0B1F3A]">
                                <span>{{ $pay->payment_date?->format('d M Y') ?? $pay->created_at?->format('d M Y') }}</span>
                                <span class="px-2 py-0.5 rounded bg-white border border-[#E8ECF3] capitalize">{{ str_replace('_', ' ', $pay->status) }}</span>
                            </div>
                            <p class="font-extrabold text-sm text-emerald-700">₹{{ number_format((float) $pay->amount, 2) }}</p>
                            <p class="text-slate-500 uppercase">{{ str_replace('_', ' ', (string) $pay->payment_method) }} &bull; Ref: <span class="font-mono">{{ $pay->transaction_reference ?: $pay->payment_reference ?: '—' }}</span></p>
                        </div>
                    @endforeach
                </div>
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="border-b border-[#E8ECF3] bg-[#F5F6FC] text-[11px] font-extrabold uppercase tracking-wider text-slate-600">
                                <th class="px-4 py-3">Payment Date</th>
                                <th class="px-4 py-3">Invoice</th>
                                <th class="px-4 py-3">Amount</th>
                                <th class="px-4 py-3">Method</th>
                                <th class="px-4 py-3">Transaction / Reference ID</th>
                                <th class="px-4 py-3 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E8ECF3]">
                            @foreach($payments as $pay)
                                <tr class="hover:bg-[#F5F6FC]/60">
                                    <td class="px-4 py-3">{{ $pay->payment_date?->format('d M Y') ?? $pay->created_at?->format('d M Y') }}</td>
                                    <td class="px-4 py-3 font-mono font-bold text-[#0B1F3A]">{{ $pay->invoice?->invoice_number ?? '—' }}</td>
                                    <td class="px-4 py-3 font-extrabold text-emerald-700">₹{{ number_format((float) $pay->amount, 2) }}</td>
                                    <td class="px-4 py-3 uppercase font-semibold">{{ str_replace('_', ' ', (string) $pay->payment_method) }}</td>
                                    <td class="px-4 py-3 font-mono text-slate-600">{{ $pay->transaction_reference ?: $pay->payment_reference ?: '—' }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <span class="px-2.5 py-1 rounded-lg font-bold capitalize {{ $pay->status === 'verified' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ str_replace('_', ' ', $pay->status) }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Tab 3: Receipts -->
        <div data-fin-panel="receipts" class="fin-tab-panel hidden p-5 sm:p-6">
            @if($receipts->isEmpty())
                <div class="py-10 text-center text-sm text-slate-400">No payment receipts issued for this customer yet.</div>
            @else
                <div class="md:hidden space-y-3">
                    @foreach($receipts as $rec)
                        <div class="p-4 rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] space-y-2 text-xs">
                            <div class="flex justify-between font-bold text-[#0B1F3A]">
                                <span class="font-mono">{{ $rec->receipt_number }}</span>
                                <span class="text-emerald-700 font-extrabold">₹{{ number_format((float) ($rec->amount_received ?? $rec->payment?->amount ?? 0), 2) }}</span>
                            </div>
                            <p class="text-slate-500">Invoice: {{ $rec->invoice?->invoice_number ?? '—' }} &bull; {{ $rec->issued_at?->format('d M Y') ?? $rec->created_at?->format('d M Y') }}</p>
                            <div class="flex gap-2 pt-1">
                                <a href="{{ route('partner.receipts.show', $rec) }}" class="flex-1 text-center py-2 rounded-xl bg-[#0B1F3A] text-white font-bold">View</a>
                                <a href="{{ route('partner.receipts.pdf', $rec) }}" class="flex-1 text-center py-2 rounded-xl border border-[#E8ECF3] bg-white text-[#0B1F3A] font-bold">Download PDF</a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="border-b border-[#E8ECF3] bg-[#F5F6FC] text-[11px] font-extrabold uppercase tracking-wider text-slate-600">
                                <th class="px-4 py-3">Receipt #</th>
                                <th class="px-4 py-3">Invoice #</th>
                                <th class="px-4 py-3">Payment Ref</th>
                                <th class="px-4 py-3">Amount</th>
                                <th class="px-4 py-3">Issued Date</th>
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E8ECF3]">
                            @foreach($receipts as $rec)
                                <tr class="hover:bg-[#F5F6FC]/60">
                                    <td class="px-4 py-3 font-mono font-bold text-[#0B1F3A]">{{ $rec->receipt_number }}</td>
                                    <td class="px-4 py-3 font-mono">{{ $rec->invoice?->invoice_number ?? '—' }}</td>
                                    <td class="px-4 py-3 font-mono text-slate-500">{{ $rec->payment?->payment_reference ?: '—' }}</td>
                                    <td class="px-4 py-3 font-extrabold text-emerald-700">₹{{ number_format((float) ($rec->amount_received ?? $rec->payment?->amount ?? 0), 2) }}</td>
                                    <td class="px-4 py-3">{{ $rec->issued_at?->format('d M Y') ?? $rec->created_at?->format('d M Y') }}</td>
                                    <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('partner.receipts.show', $rec) }}" class="px-3 py-1.5 rounded-lg bg-[#0B1F3A] text-white font-bold hover:bg-[#F4511E] transition">View</a>
                                        <a href="{{ route('partner.receipts.pdf', $rec) }}" class="px-3 py-1.5 rounded-lg border border-[#E8ECF3] font-bold text-[#0B1F3A] hover:border-[#0B1F3A]">Download PDF</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Tab 4: Outstanding Dues -->
        <div data-fin-panel="dues" class="fin-tab-panel hidden p-5 sm:p-6 space-y-4">
            <div class="p-4 rounded-2xl {{ $totalOutstanding > 0 ? 'bg-red-50 border-red-200' : 'bg-emerald-50 border-emerald-200' }} border flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-wider {{ $totalOutstanding > 0 ? 'text-red-600' : 'text-emerald-700' }}">Total Outstanding Amount</p>
                    <p class="text-2xl font-extrabold {{ $totalOutstanding > 0 ? 'text-red-700' : 'text-emerald-800' }}">₹{{ number_format($totalOutstanding, 2) }}</p>
                </div>
                <span class="text-xs font-bold {{ $totalOutstanding > 0 ? 'text-red-700' : 'text-emerald-700' }}">{{ $outstandingInvoices->count() }} open invoice(s)</span>
            </div>

            @if($outstandingInvoices->isEmpty())
                <div class="py-8 text-center text-sm text-slate-400">All customer invoices are settled. No outstanding dues!</div>
            @else
                <div class="space-y-2.5">
                    @foreach($outstandingInvoices as $dueInv)
                        <div class="p-4 rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-mono font-bold text-[#0B1F3A]">{{ $dueInv->invoice_number }}</span>
                                    <span class="px-2 py-0.5 rounded bg-white border border-[#E8ECF3] font-bold capitalize">{{ str_replace('_', ' ', $dueInv->status) }}</span>
                                </div>
                                <p class="text-slate-500 mt-1">Due Date: <strong class="text-[#0B1F3A]">{{ $dueInv->due_date?->format('d M Y') ?? '—' }}</strong> &bull; Total: ₹{{ number_format((float) $dueInv->grand_total, 2) }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-sm font-extrabold text-[#F4511E]">Balance: ₹{{ number_format((float) $dueInv->balance_due, 2) }}</span>
                                <a href="{{ route('partner.invoices.show', $dueInv) }}" class="px-3 py-1.5 rounded-lg bg-[#0B1F3A] text-white font-bold">View</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var btns = document.querySelectorAll('.fin-tab-btn');
        var panels = document.querySelectorAll('.fin-tab-panel');
        btns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var target = btn.getAttribute('data-fin-tab');
                btns.forEach(function (b) {
                    var active = b.getAttribute('data-fin-tab') === target;
                    b.classList.toggle('border-[#F4511E]', active);
                    b.classList.toggle('text-[#0B1F3A]', active);
                    b.classList.toggle('bg-white', active);
                    b.classList.toggle('border-transparent', !active);
                    b.classList.toggle('text-slate-500', !active);
                });
                panels.forEach(function (p) {
                    p.classList.toggle('hidden', p.getAttribute('data-fin-panel') !== target);
                });
            });
        });
    })();
</script>
@endpush
