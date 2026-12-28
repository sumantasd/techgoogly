@extends('admin.layouts.app')
@section('title', $amc->contract_code)
@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 border border-[#E8ECF3] shadow-xs">
        <div>
            <div class="text-xs font-mono text-[#F4511E] font-bold">{{ $amc->contract_code }} &bull; {{ strtoupper($amc->status) }}</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">{{ $amc->title }}</h1>
            <p class="text-xs text-slate-500">{{ $amc->customer?->company_name ?: $amc->customer?->contact_name }} @if($amc->project) &bull; {{ $amc->project->project_code }} @endif</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.amc.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] text-xs font-bold text-[#0B1F3A]">Back</a>
            @can('update', $amc)<a href="{{ route('admin.amc.edit', $amc) }}" class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">Edit</a>@endcan
            @can('delete', $amc)
                <form method="POST" action="{{ route('admin.amc.destroy', $amc) }}" onsubmit="return confirm('Delete this AMC?')">@csrf @method('DELETE')
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 text-white text-xs font-bold cursor-pointer">Delete</button>
                </form>
            @endcan
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs shadow-xs">
        <div><span class="text-slate-400">Billing Cycle:</span> <strong class="capitalize text-[#0B1F3A]">{{ str_replace('_',' ',$amc->billing_cycle) }}</strong></div>
        <div><span class="text-slate-400">Contract Amount:</span> <strong class="font-mono text-[#0B1F3A]">{{ $amc->currency }} {{ number_format((float)$amc->contract_amount, 2) }}</strong></div>
        <div><span class="text-slate-400">Start Date:</span> <strong class="text-[#0B1F3A]">{{ $amc->start_date?->format('d M Y') }}</strong></div>
        <div><span class="text-slate-400">Next Billing Date:</span> <strong class="text-[#F4511E]">{{ $amc->next_billing_date?->format('d M Y') ?? '—' }}</strong></div>
        <div><span class="text-slate-400">SLA Response:</span> <strong class="text-[#0B1F3A]">{{ $amc->sla_response_hours }} Hours</strong></div>
        <div><span class="text-slate-400">Automation Flags:</span> <strong class="text-[#0B1F3A]">{{ $amc->auto_renew ? 'Auto-Renew' : 'Manual' }} &bull; {{ $amc->auto_generate_invoice ? 'Auto-Invoice' : 'Manual Invoice' }}</strong></div>
        @if($amc->scope_summary)
            <div class="sm:col-span-2"><span class="text-slate-400 block mb-1">Scope Summary:</span><div class="text-slate-700 whitespace-pre-line">{{ $amc->scope_summary }}</div></div>
        @endif
    </div>

    @include('admin.operations.partials.service-billing-history', ['serviceModel' => $amc])
</div>
@endsection
