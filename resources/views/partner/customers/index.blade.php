@extends('layouts.partner')

@section('title', 'My Customers')

@section('content')
<div class="space-y-6">
    <!-- Premium Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F4511E]"></span> Customer Management
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] mt-0.5">My Customers</h1>
            <p class="text-sm text-slate-500 mt-0.5">Manage referred clients, monitor approval status, and track assigned accounts.</p>
        </div>
        <a href="{{ route('partner.customers.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-sm transition shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            <span>Submit New Customer</span>
        </a>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <a href="{{ route('partner.customers.index') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-5 shadow-xs hover:border-[#0B1F3A]/30 transition flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Customers</p>
                <p class="text-2xl font-extrabold text-[#0B1F3A] mt-1">{{ $customerStats['total'] ?? $customers->total() }}</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#0B1F3A]/5 text-[#0B1F3A] flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </a>
        <a href="{{ route('partner.customers.index', ['status' => 'active']) }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-5 shadow-xs hover:border-emerald-300 transition flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Active Customers</p>
                <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $customerStats['active'] ?? 0 }}</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </a>
        <a href="{{ route('partner.customers.index', ['approval_status' => 'pending_approval']) }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-5 shadow-xs hover:border-amber-300 transition flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pending Approvals</p>
                <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $customerStats['pending_approvals'] ?? 0 }}</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </a>
    </div>

    <!-- Search & Filters -->
    <form method="GET" action="{{ route('partner.customers.index') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-4 shadow-xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search code, company, contact, email..."
               class="rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#0B1F3A] focus:outline-none">
        <select name="status" class="rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm bg-white focus:border-[#0B1F3A] focus:outline-none">
            <option value="">All Account Statuses</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
        </select>
        <select name="approval_status" class="rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm bg-white focus:border-[#0B1F3A] focus:outline-none">
            <option value="">All Approval Statuses</option>
            <option value="approved" @selected(request('approval_status') === 'approved')>Approved</option>
            <option value="pending_approval" @selected(in_array(request('approval_status'), ['pending_approval', 'pending'], true))>Pending Approval</option>
            <option value="rejected" @selected(request('approval_status') === 'rejected')>Rejected</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-[#0B1F3A] hover:bg-[#F4511E] text-white text-xs font-bold transition cursor-pointer">Apply Filters</button>
            <a href="{{ route('partner.customers.index') }}" class="px-3.5 py-2.5 rounded-xl border border-[#E8ECF3] text-xs font-bold text-slate-600 hover:bg-slate-50 flex items-center">Reset</a>
        </div>
    </form>

    @if($customers->isEmpty())
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-12 text-center shadow-xs">
            <div class="w-12 h-12 rounded-2xl bg-[#F5F6FC] text-slate-400 flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <p class="text-sm font-bold text-[#0B1F3A]">No customer records match your criteria</p>
            <p class="text-xs text-slate-500 mt-1">Submit a new customer referral for Tech Googly Admin approval.</p>
            <a href="{{ route('partner.customers.create') }}" class="inline-flex items-center gap-1.5 mt-4 px-5 py-2.5 rounded-xl bg-[#F4511E] text-white text-xs font-bold">Submit Customer</a>
        </div>
    @else
        <!-- Mobile Stacked Cards -->
        <div class="md:hidden space-y-3">
            @foreach($customers as $c)
                <a href="{{ route('partner.customers.show', $c) }}" class="block bg-white rounded-2xl border border-[#E8ECF3] p-4 space-y-3 shadow-xs hover:border-[#0B1F3A]/30 transition">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-mono text-slate-400">{{ $c->customer_code }}</p>
                            <p class="font-extrabold text-sm text-[#0B1F3A] truncate">{{ $c->company_name ?: $c->contact_name }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ $c->contact_name }} &bull; {{ $c->email }}</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase {{ $c->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }} shrink-0">{{ $c->status }}</span>
                    </div>
                    <div class="flex items-center justify-between pt-2.5 border-t border-[#E8ECF3] text-[11px]">
                        <span class="text-slate-500">Projects: <strong class="text-[#0B1F3A]">{{ $c->projects_count }}</strong></span>
                        <span class="px-2 py-0.5 rounded-md bg-slate-100 font-bold text-[#0B1F3A] capitalize">{{ str_replace('_', ' ', $c->approval_status) }}</span>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- Desktop Table -->
        <div class="hidden md:block bg-white rounded-2xl border border-[#E8ECF3] shadow-xs overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#E8ECF3] bg-[#F5F6FC] text-[11px] font-extrabold uppercase tracking-wider text-slate-600">
                        <th class="px-5 py-3.5">Customer</th>
                        <th class="px-5 py-3.5">Location</th>
                        <th class="px-5 py-3.5">Projects</th>
                        <th class="px-5 py-3.5">Approval</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3] text-sm">
                    @foreach($customers as $c)
                        <tr class="hover:bg-[#F5F6FC]/60 transition">
                            <td class="px-5 py-3.5">
                                <div class="text-[11px] font-mono text-slate-400">{{ $c->customer_code }}</div>
                                <div class="font-bold text-[#0B1F3A]">{{ $c->company_name ?: $c->contact_name }}</div>
                                <div class="text-xs text-slate-500">{{ $c->contact_name }} &bull; {{ $c->email }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-600">{{ collect([$c->city, $c->country])->filter()->implode(', ') ?: '—' }}</td>
                            <td class="px-5 py-3.5 font-extrabold text-[#0B1F3A]">{{ $c->projects_count }}</td>
                            <td class="px-5 py-3.5">
                                @php
                                    $appBadge = match ($c->approval_status) {
                                        'approved' => 'bg-emerald-50 text-emerald-700',
                                        'rejected' => 'bg-red-50 text-red-700',
                                        default => 'bg-amber-50 text-amber-700',
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold capitalize {{ $appBadge }}">{{ str_replace('_', ' ', $c->approval_status) }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold capitalize {{ $c->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $c->status }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('partner.customers.show', $c) }}" class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold hover:bg-[#F4511E] transition">View Profile</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div>{{ $customers->links() }}</div>
</div>
@endsection
