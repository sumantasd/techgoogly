@extends('admin.layouts.app')
@section('title', $hosting->service_name)
@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 border border-[#E8ECF3] shadow-xs">
        <div>
            <div class="text-xs font-mono text-[#F4511E] font-bold uppercase">{{ $hosting->service_category }} &bull; {{ $hosting->status }}</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">{{ $hosting->service_name }}</h1>
            <p class="text-xs text-slate-500">{{ $hosting->customer?->company_name ?: $hosting->customer?->contact_name }} @if($hosting->project) &bull; {{ $hosting->project->project_code }} @endif</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.hosting.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] text-xs font-bold text-[#0B1F3A]">Back</a>
            @can('update', $hosting)<a href="{{ route('admin.hosting.edit', $hosting) }}" class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">Edit</a>@endcan
            @can('delete', $hosting)
                <form method="POST" action="{{ route('admin.hosting.destroy', $hosting) }}" onsubmit="return confirm('Delete this hosting service?')">@csrf @method('DELETE')
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 text-white text-xs font-bold cursor-pointer">Delete</button>
                </form>
            @endcan
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs shadow-xs">
        <div><span class="text-slate-400">Provider:</span> <strong class="text-[#0B1F3A]">{{ $hosting->provider ?? '—' }}</strong></div>
        <div><span class="text-slate-400">Server Type:</span> <strong class="uppercase text-[#0B1F3A]">{{ $hosting->server_type }}</strong></div>
        <div><span class="text-slate-400">Server IP:</span> <strong class="font-mono text-[#0B1F3A]">{{ $hosting->server_ip ?? '—' }}</strong></div>
        <div><span class="text-slate-400">Plan Name:</span> <strong class="text-[#0B1F3A]">{{ $hosting->plan_name ?? '—' }}</strong></div>
        <div><span class="text-slate-400">Expiry Date:</span> <strong class="text-[#F4511E]">{{ $hosting->expiry_date?->format('d M Y') }}</strong></div>
        <div><span class="text-slate-400">SSL Expiry:</span> <strong class="text-[#0B1F3A]">{{ $hosting->ssl_expiry_date?->format('d M Y') ?? '—' }}</strong></div>
        <div><span class="text-slate-400">Renewal Price:</span> <strong class="font-mono text-[#0B1F3A]">{{ $hosting->currency }} {{ number_format((float)$hosting->renewal_price, 2) }} ({{ $hosting->billing_cycle }})</strong></div>
        <div><span class="text-slate-400">Control Panel:</span> <strong class="text-[#0B1F3A]">{{ $hosting->control_panel_url ?? '—' }}</strong></div>
    </div>

    @include('admin.operations.partials.service-billing-history', ['serviceModel' => $hosting])
</div>
@endsection
