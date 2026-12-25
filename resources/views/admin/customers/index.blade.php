@extends('admin.layouts.app')

@section('title', 'Customer Management')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Customer Management</h1>
            <p class="text-sm text-slate-500">Master Tech Googly customer records, portal invitations, and partner assignments.</p>
        </div>
        @if(auth()->user()->hasPermission('customers.create'))
            <a href="{{ route('admin.customers.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-sm transition">
                <span>+ New Customer</span>
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <!-- Search & Filters -->
    <form method="GET" action="{{ route('admin.customers.index') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search code, company, contact, email..." class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
        <select name="status" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            <option value="">All Statuses</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
        </select>
        <select name="approval_status" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            <option value="">All Approvals</option>
            <option value="approved" @selected(request('approval_status') === 'approved')>Approved</option>
            <option value="pending_approval" @selected(request('approval_status') === 'pending_approval')>Pending Approval</option>
        </select>
        <select name="partner_id" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            <option value="">All Partners</option>
            @foreach($partners as $p)
                <option value="{{ $p->id }}" @selected((string) request('partner_id') === (string) $p->id)>{{ $p->company_name }} ({{ $p->partner_code }})</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold hover:bg-[#F4511E] transition">Filter</button>
            <a href="{{ route('admin.customers.index') }}" class="px-3 py-2 rounded-xl border border-[#E8ECF3] text-xs font-bold text-slate-600">Reset</a>
        </div>
    </form>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-[#E8ECF3] shadow-sm overflow-x-auto">
        @if($customers->isEmpty())
            <div class="p-10 text-center text-sm text-slate-500">No customer records found.</div>
        @else
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#E8ECF3] bg-[#F5F6FC] text-[11px] font-extrabold uppercase tracking-wider text-slate-600">
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Assigned Partner(s)</th>
                        <th class="px-4 py-3">Projects</th>
                        <th class="px-4 py-3">Portal Login</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3] text-sm">
                    @foreach($customers as $c)
                        <tr class="hover:bg-[#F5F6FC]/50">
                            <td class="px-4 py-3">
                                <div class="text-[11px] font-mono text-slate-400">{{ $c->customer_code ?? '#' . $c->id }}</div>
                                <div class="font-bold text-[#0B1F3A]">{{ $c->company_name ?: $c->contact_name }}</div>
                                <div class="text-xs text-slate-500">{{ $c->contact_name }} &bull; {{ $c->email }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                @if($c->activePartners->isEmpty())
                                    <span class="text-slate-400">Direct / Unassigned</span>
                                @else
                                    @foreach($c->activePartners as $ap)
                                        <span class="inline-block px-2 py-0.5 rounded bg-[#F5F6FC] border border-[#E8ECF3] font-semibold text-[#0B1F3A] mr-1 mb-1">
                                            {{ $ap->company_name }} ({{ $ap->pivot->relationship_type }})
                                        </span>
                                    @endforeach
                                @endif
                            </td>
                            <td class="px-4 py-3 font-bold text-[#0B1F3A]">{{ $c->projects_count }}</td>
                            <td class="px-4 py-3 text-xs">
                                <span class="px-2.5 py-1 rounded-full font-bold {{ $c->login_status === 'active' ? 'bg-emerald-50 text-emerald-700' : ($c->login_status === 'invited' ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-600') }}">
                                    {{ $c->login_status }}
                                </span>
                                @if($c->login_requested_by_partner)
                                    <div class="text-[11px] text-[#F4511E] font-semibold mt-1">Login requested by Partner</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <span class="px-2.5 py-1 rounded-full font-bold {{ $c->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $c->status }}
                                </span>
                                @if($c->approval_status === 'pending_approval')
                                    <div class="text-[11px] text-[#F4511E] font-bold mt-1">Pending Approval</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.customers.show', $c) }}" class="px-3 py-1.5 rounded-lg bg-[#0B1F3A] text-white text-xs font-bold hover:bg-[#F4511E] transition">View</a>
                                @if(auth()->user()->hasPermission('customers.update'))
                                    <a href="{{ route('admin.customers.edit', $c) }}" class="px-3 py-1.5 rounded-lg border border-[#E8ECF3] text-xs font-bold text-[#0B1F3A]">Edit</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div>{{ $customers->links() }}</div>
</div>
@endsection
