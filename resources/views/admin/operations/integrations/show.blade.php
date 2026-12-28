@extends('admin.layouts.app')
@section('title', $integration->integration_name)
@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 border border-[#E8ECF3] shadow-xs">
        <div>
            <div class="text-xs font-mono text-[#F4511E] font-bold uppercase">{{ str_replace('_',' ',$integration->service_category) }} &bull; {{ $integration->environment }}</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">{{ $integration->integration_name }}</h1>
            <p class="text-xs text-slate-500">{{ $integration->customer?->company_name ?: $integration->customer?->contact_name }} @if($integration->project) &bull; {{ $integration->project->project_code }} @endif</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.integrations.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] text-xs font-bold text-[#0B1F3A]">Back</a>
            @can('update', $integration)<a href="{{ route('admin.integrations.edit', $integration) }}" class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">Edit</a>@endcan
            @can('delete', $integration)
                <form method="POST" action="{{ route('admin.integrations.destroy', $integration) }}" onsubmit="return confirm('Delete this integration?')">@csrf @method('DELETE')
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 text-white text-xs font-bold cursor-pointer">Delete</button>
                </form>
            @endcan
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs shadow-xs">
        <div><span class="text-slate-400">Provider:</span> <strong class="text-[#0B1F3A]">{{ $integration->provider ?? '—' }}</strong></div>
        <div><span class="text-slate-400">Status:</span> <strong class="uppercase text-[#0B1F3A]">{{ $integration->status }}</strong></div>
        <div><span class="text-slate-400">Endpoint URL:</span> <strong class="font-mono text-[#0B1F3A] break-all">{{ $integration->endpoint_url ?? '—' }}</strong></div>
        <div><span class="text-slate-400">Expiry Date:</span> <strong class="text-[#F4511E]">{{ $integration->expiry_date?->format('d M Y') ?? '—' }}</strong></div>
        <div><span class="text-slate-400">Renewal Price:</span> <strong class="font-mono text-[#0B1F3A]">{{ $integration->currency }} {{ number_format((float)$integration->renewal_price, 2) }} ({{ $integration->billing_cycle }})</strong></div>
        <div><span class="text-slate-400">Encrypted Credential:</span> <strong class="font-mono text-[#0B1F3A]">{{ $integration->credential_hint ? '••••••••' . $integration->credential_hint . ' (AES-Encrypted)' : 'Not configured' }}</strong></div>
    </div>

    @include('admin.operations.partials.service-billing-history', ['serviceModel' => $integration])
</div>
@endsection
