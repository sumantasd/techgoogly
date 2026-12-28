@extends('admin.layouts.app')
@section('title', $domain->domain_name)
@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 border border-[#E8ECF3] shadow-xs">
        <div>
            <div class="text-xs font-mono text-[#F4511E] font-bold uppercase">{{ str_replace('_',' ',$domain->status) }}</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">{{ $domain->domain_name }}</h1>
            <p class="text-xs text-slate-500">{{ $domain->customer?->company_name ?: $domain->customer?->contact_name }} @if($domain->project) &bull; {{ $domain->project->project_code }} @endif</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.domains.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] text-xs font-bold text-[#0B1F3A]">Back</a>
            @can('update', $domain)<a href="{{ route('admin.domains.edit', $domain) }}" class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">Edit</a>@endcan
            @can('delete', $domain)
                <form method="POST" action="{{ route('admin.domains.destroy', $domain) }}" onsubmit="return confirm('Delete this domain?')">@csrf @method('DELETE')
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 text-white text-xs font-bold cursor-pointer">Delete</button>
                </form>
            @endcan
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs shadow-xs">
        <div><span class="text-slate-400">Registrar:</span> <strong class="text-[#0B1F3A]">{{ $domain->registrar ?? '—' }}</strong></div>
        <div><span class="text-slate-400">Billing Cycle:</span> <strong class="capitalize text-[#0B1F3A]">{{ $domain->billing_cycle }}</strong></div>
        <div><span class="text-slate-400">Registered At:</span> <strong class="text-[#0B1F3A]">{{ $domain->registered_at?->format('d M Y') ?? '—' }}</strong></div>
        <div><span class="text-slate-400">Expiry Date:</span> <strong class="text-[#F4511E]">{{ $domain->expiry_date?->format('d M Y') }}</strong></div>
        <div><span class="text-slate-400">Renewal Price:</span> <strong class="font-mono text-[#0B1F3A]">{{ $domain->currency }} {{ number_format((float)$domain->renewal_price, 2) }}</strong></div>
        <div><span class="text-slate-400">Auto-Renew / Reminders:</span> <strong class="text-[#0B1F3A]">{{ $domain->auto_renew ? 'Auto-Renew On' : 'Manual' }} &bull; {{ $domain->reminders_enabled ? 'Reminders On' : 'Reminders Off' }}</strong></div>
        @if($domain->nameservers)
            <div class="sm:col-span-2"><span class="text-slate-400 block mb-1">Nameservers:</span><div class="font-mono text-[#0B1F3A]">{{ implode(', ', $domain->nameservers) }}</div></div>
        @endif
        @if($domain->dns_notes)
            <div class="sm:col-span-2"><span class="text-slate-400 block mb-1">DNS Notes:</span><div class="text-slate-700 whitespace-pre-line">{{ $domain->dns_notes }}</div></div>
        @endif
    </div>

    @include('admin.operations.partials.service-billing-history', ['serviceModel' => $domain])
</div>
@endsection
