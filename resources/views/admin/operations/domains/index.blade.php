@extends('admin.layouts.app')
@section('title', 'Domain Management')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 border border-[#E8ECF3] shadow-xs">
        <div>
            <div class="text-[11px] font-mono font-bold uppercase tracking-wider text-[#F4511E]">Business Operations</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Domain Management</h1>
            <p class="text-xs sm:text-sm text-slate-500">Track client domains, registrars, nameservers, and expiry dates.</p>
        </div>
        @can('create', \App\Models\Domain::class)
            <a href="{{ route('admin.domains.create') }}" class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D93D0E] text-white text-xs font-extrabold shadow-sm transition self-start sm:self-auto">+ Add Domain</a>
        @endcan
    </div>

    <form method="GET" class="bg-white rounded-2xl border border-[#E8ECF3] p-4 flex flex-wrap items-center gap-3 text-xs">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search domain, registrar, customer..." class="flex-1 min-w-[200px] h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-[#0B1F3A]">
        <select name="customer_id" class="h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-[#0B1F3A]">
            <option value="">All Customers</option>
            @foreach($customers as $c)
                <option value="{{ $c->id }}" @selected((int) request('customer_id') === (int) $c->id)>{{ $c->company_name ?: $c->contact_name }}</option>
            @endforeach
        </select>
        <select name="status" class="h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-[#0B1F3A]">
            <option value="">All Statuses</option>
            @foreach(['active','expiring_soon','expired','transferred','cancelled'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucwords(str_replace('_',' ',$st)) }}</option>
            @endforeach
        </select>
        <button type="submit" class="h-10 px-4 rounded-xl bg-[#0B1F3A] text-white font-bold">Filter</button>
    </form>

    <div class="bg-white rounded-3xl border border-[#E8ECF3] shadow-xs overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse">
            <thead>
                <tr class="border-b border-[#E8ECF3] bg-[#F5F6FC] text-slate-500 uppercase font-mono">
                    <th class="px-5 py-3.5">Domain</th>
                    <th class="px-5 py-3.5">Customer / Project</th>
                    <th class="px-5 py-3.5">Registrar</th>
                    <th class="px-5 py-3.5">Expiry &amp; Cycle</th>
                    <th class="px-5 py-3.5">Renewal</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E8ECF3]">
                @forelse($domains as $d)
                    <tr class="hover:bg-[#F5F6FC]/60">
                        <td class="px-5 py-3.5 font-bold text-[#0B1F3A]">{{ $d->domain_name }}</td>
                        <td class="px-5 py-3.5">
                            <div class="font-semibold text-[#0B1F3A]">{{ $d->customer?->company_name ?: $d->customer?->contact_name }}</div>
                            @if($d->project)<div class="text-[11px] text-slate-400">{{ $d->project->project_code }}</div>@endif
                        </td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $d->registrar ?? '—' }}</td>
                        <td class="px-5 py-3.5">
                            <div class="font-mono font-bold text-[#0B1F3A]">{{ $d->expiry_date?->format('d M Y') }}</div>
                            <div class="text-[11px] text-slate-400 capitalize">{{ $d->billing_cycle }}</div>
                        </td>
                        <td class="px-5 py-3.5 font-mono font-bold text-[#0B1F3A]">{{ $d->currency }} {{ number_format((float) $d->renewal_price, 2) }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $d->status === 'active' ? 'bg-emerald-50 text-emerald-700' : ($d->status === 'expired' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">
                                {{ str_replace('_', ' ', $d->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-2">
                            <a href="{{ route('admin.domains.show', $d) }}" class="font-bold text-[#0B1F3A] hover:text-[#F4511E]">View</a>
                            @can('update', $d)
                                <a href="{{ route('admin.domains.edit', $d) }}" class="font-bold text-[#F4511E] hover:underline">Edit</a>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-10 text-center text-slate-400">No domains recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $domains->links() }}</div>
</div>
@endsection
