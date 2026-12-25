@extends('admin.layouts.app')

@section('title', 'Channel Partners')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Channel Partner Management</h1>
            <p class="text-sm text-slate-500">Manage partner/agent accounts, portal invitations, assigned customers, and projects.</p>
        </div>
        @if(auth()->user()->hasPermission('partners.create'))
            <a href="{{ route('admin.partners.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-sm transition">
                <span>+ New Channel Partner</span>
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('admin.partners.index') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search code, company, contact, email..." class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
        <select name="status" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            <option value="">All Statuses</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold hover:bg-[#F4511E] transition">Filter</button>
            <a href="{{ route('admin.partners.index') }}" class="px-3 py-2 rounded-xl border border-[#E8ECF3] text-xs font-bold text-slate-600">Reset</a>
        </div>
    </form>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] shadow-sm overflow-x-auto">
        @if($partners->isEmpty())
            <div class="p-10 text-center text-sm text-slate-500">No channel partners found.</div>
        @else
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#E8ECF3] bg-[#F5F6FC] text-[11px] font-extrabold uppercase tracking-wider text-slate-600">
                        <th class="px-4 py-3">Partner</th>
                        <th class="px-4 py-3">Assigned Customers</th>
                        <th class="px-4 py-3">Projects</th>
                        <th class="px-4 py-3">Account</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3] text-sm">
                    @foreach($partners as $p)
                        <tr class="hover:bg-[#F5F6FC]/50">
                            <td class="px-4 py-3">
                                <div class="text-[11px] font-mono text-slate-400">{{ $p->partner_code }}</div>
                                <div class="font-bold text-[#0B1F3A]">{{ $p->company_name }}</div>
                                <div class="text-xs text-slate-500">{{ $p->contact_name }} &bull; {{ $p->email }}</div>
                            </td>
                            <td class="px-4 py-3 font-bold text-[#0B1F3A]">{{ $p->active_customers_count }}</td>
                            <td class="px-4 py-3 font-bold text-[#0B1F3A]">{{ $p->projects_count }}</td>
                            <td class="px-4 py-3 text-xs">
                                <span class="px-2.5 py-1 rounded-full font-bold {{ $p->user ? ($p->user->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700') : 'bg-slate-100 text-slate-600' }}">
                                    {{ $p->user ? $p->user->status : 'No Login' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <span class="px-2.5 py-1 rounded-full font-bold {{ $p->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                    {{ $p->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.partners.show', $p) }}" class="px-3 py-1.5 rounded-lg bg-[#0B1F3A] text-white text-xs font-bold hover:bg-[#F4511E] transition">View</a>
                                @if(auth()->user()->hasPermission('partners.update'))
                                    <a href="{{ route('admin.partners.edit', $p) }}" class="px-3 py-1.5 rounded-lg border border-[#E8ECF3] text-xs font-bold text-[#0B1F3A]">Edit</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div>{{ $partners->links() }}</div>
</div>
@endsection
