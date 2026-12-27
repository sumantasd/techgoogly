@extends('admin.layouts.app')
@section('title', 'API & Integrations Management')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 border border-[#E8ECF3] shadow-xs">
        <div>
            <div class="text-[11px] font-mono font-bold uppercase tracking-wider text-[#F4511E]">Business Operations</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">API &amp; Integrations Management</h1>
            <p class="text-xs sm:text-sm text-slate-500">Manage SMS gateways, WhatsApp APIs, email services, and encrypted API credentials.</p>
        </div>
        @can('create', \App\Models\ApiIntegration::class)
            <a href="{{ route('admin.integrations.create') }}" class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D93D0E] text-white text-xs font-extrabold shadow-sm transition self-start sm:self-auto">+ Add Integration</a>
        @endcan
    </div>

    <form method="GET" class="bg-white rounded-2xl border border-[#E8ECF3] p-4 flex flex-wrap items-center gap-3 text-xs">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search integration, provider, customer..." class="flex-1 min-w-[200px] h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-[#0B1F3A]">
        <select name="customer_id" class="h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-[#0B1F3A]">
            <option value="">All Customers</option>
            @foreach($customers as $c)
                <option value="{{ $c->id }}" @selected((int) request('customer_id') === (int) $c->id)>{{ $c->company_name ?: $c->contact_name }}</option>
            @endforeach
        </select>
        <select name="status" class="h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-[#0B1F3A]">
            <option value="">All Statuses</option>
            @foreach(['active','expiring_soon','expired','paused','cancelled'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucwords(str_replace('_',' ',$st)) }}</option>
            @endforeach
        </select>
        <button type="submit" class="h-10 px-4 rounded-xl bg-[#0B1F3A] text-white font-bold">Filter</button>
    </form>

    <div class="bg-white rounded-3xl border border-[#E8ECF3] shadow-xs overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse">
            <thead>
                <tr class="border-b border-[#E8ECF3] bg-[#F5F6FC] text-slate-500 uppercase font-mono">
                    <th class="px-5 py-3.5">Integration</th>
                    <th class="px-5 py-3.5">Customer / Project</th>
                    <th class="px-5 py-3.5">Provider &amp; Env</th>
                    <th class="px-5 py-3.5">Credential</th>
                    <th class="px-5 py-3.5">Expiry</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E8ECF3]">
                @forelse($integrations as $int)
                    <tr class="hover:bg-[#F5F6FC]/60">
                        <td class="px-5 py-3.5">
                            <div class="font-bold text-[#0B1F3A]">{{ $int->integration_name }}</div>
                            <div class="text-[11px] text-slate-400 uppercase">{{ str_replace('_', ' ', $int->service_category) }}</div>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="font-semibold text-[#0B1F3A]">{{ $int->customer?->company_name ?: $int->customer?->contact_name }}</div>
                            @if($int->project)<div class="text-[11px] text-slate-400">{{ $int->project->project_code }}</div>@endif
                        </td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $int->provider ?? '—' }} &bull; <span class="uppercase font-mono text-[10px]">{{ $int->environment }}</span></td>
                        <td class="px-5 py-3.5 font-mono text-slate-500">
                            {{ $int->credential_hint ? '••••••••' . $int->credential_hint : 'Not set' }}
                        </td>
                        <td class="px-5 py-3.5 font-mono font-bold text-[#0B1F3A]">{{ $int->expiry_date?->format('d M Y') ?? '—' }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $int->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ str_replace('_', ' ', $int->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-2">
                            <a href="{{ route('admin.integrations.show', $int) }}" class="font-bold text-[#0B1F3A] hover:text-[#F4511E]">View</a>
                            @can('update', $int)
                                <a href="{{ route('admin.integrations.edit', $int) }}" class="font-bold text-[#F4511E] hover:underline">Edit</a>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-10 text-center text-slate-400">No integrations recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $integrations->links() }}</div>
</div>
@endsection
