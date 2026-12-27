@extends('admin.layouts.app')
@section('title', $contract->contract_number)
@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 border border-[#E8ECF3] shadow-xs">
        <div>
            <div class="text-xs font-mono text-[#F4511E] font-bold">{{ $contract->contract_number }} &bull; {{ strtoupper($contract->contract_type) }} &bull; {{ strtoupper($contract->status) }}</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">{{ $contract->title }}</h1>
            <p class="text-xs text-slate-500">{{ $contract->customer?->company_name ?: $contract->customer?->contact_name }} @if($contract->project) &bull; {{ $contract->project->project_code }} @endif</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.contracts.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] text-xs font-bold text-[#0B1F3A]">Back</a>
            @if($contract->document_path)
                <a href="{{ route('admin.contracts.download', $contract) }}" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold">Download Document</a>
            @endif
            @can('update', $contract)<a href="{{ route('admin.contracts.edit', $contract) }}" class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">Edit</a>@endcan
            @can('delete', $contract)
                <form method="POST" action="{{ route('admin.contracts.destroy', $contract) }}" onsubmit="return confirm('Delete this contract?')">@csrf @method('DELETE')
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 text-white text-xs font-bold cursor-pointer">Delete</button>
                </form>
            @endcan
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs shadow-xs">
        <div><span class="text-slate-400">Effective Date:</span> <strong class="text-[#0B1F3A]">{{ $contract->effective_date?->format('d M Y') ?? '—' }}</strong></div>
        <div><span class="text-slate-400">Expiry Date:</span> <strong class="text-[#F4511E]">{{ $contract->expiry_date?->format('d M Y') ?? '—' }}</strong></div>
        <div><span class="text-slate-400">Contract Value:</span> <strong class="font-mono text-[#0B1F3A]">{{ $contract->currency }} {{ number_format((float)$contract->contract_value, 2) }}</strong></div>
        <div><span class="text-slate-400">Document:</span> <strong class="text-[#0B1F3A]">{{ $contract->document_path ? 'Private file attached' : 'None' }}</strong></div>
        @if($contract->notes)
            <div class="sm:col-span-2"><span class="text-slate-400 block mb-1">Notes:</span><div class="text-slate-700 whitespace-pre-line">{{ $contract->notes }}</div></div>
        @endif
    </div>
</div>
@endsection
