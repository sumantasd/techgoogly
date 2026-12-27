@extends('layouts.client')

@section('title', $renewal->service_name)

@section('content')
<div class="space-y-6">
    <x-client.page-header :eyebrow="$renewal->renewal_number . ' • ' . strtoupper(str_replace('_', ' ', (string) $renewal->service_category))" :title="$renewal->service_name" :subtitle="'Due Date: ' . ($renewal->due_date?->format('d M Y') ?? '—')">
        <x-slot:actions>
            <x-client.status-badge :status="$renewal->payment_status === 'paid' ? 'renewed' : $renewal->status" />
            @if($renewal->payment_status !== 'paid' && $renewal->status !== 'renewed')
                <form method="POST" action="{{ route('client.pay.renewal.initiate', $renewal) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white text-xs font-extrabold cursor-pointer">Pay &amp; Renew Now</button>
                </form>
            @endif
            <a href="{{ route('client.renewals.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Back</a>
        </x-slot:actions>
    </x-client.page-header>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 text-xs">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-3">
            <h2 class="text-sm font-extrabold text-[#0B1F3A] border-b border-[#E8ECF3] pb-2">Subscription Details</h2>
            <div class="flex justify-between"><span class="text-slate-400">Service Name</span><strong class="text-[#0B1F3A]">{{ $renewal->service_name }}</strong></div>
            <div class="flex justify-between"><span class="text-slate-400">Category</span><strong class="uppercase">{{ str_replace('_', ' ', (string) $renewal->service_category) }}</strong></div>
            <div class="flex justify-between"><span class="text-slate-400">Related Project</span><strong>{{ $renewal->project?->title ?? '—' }}</strong></div>
            <div class="flex justify-between"><span class="text-slate-400">Period Start</span><strong>{{ $renewal->period_start_date?->format('d M Y') ?? '—' }}</strong></div>
            <div class="flex justify-between"><span class="text-slate-400">Period End / Expiry</span><strong>{{ $renewal->period_end_date?->format('d M Y') ?? '—' }}</strong></div>
            <div class="flex justify-between"><span class="text-slate-400">Next Expiry After Renewal</span><strong>{{ $renewal->next_expiry_date?->format('d M Y') ?? '—' }}</strong></div>
            <div class="flex justify-between pt-2 border-t border-[#E8ECF3] text-sm">
                <span class="font-bold text-[#0B1F3A]">Renewal Amount</span>
                <strong class="text-[#F4511E]">{{ $renewal->currency }} {{ number_format((float) $renewal->amount, 2) }}</strong>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-3">
            <h2 class="text-sm font-extrabold text-[#0B1F3A] border-b border-[#E8ECF3] pb-2">Linked Invoice &amp; Previous History</h2>
            @if($renewal->invoice)
                <div class="p-3.5 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] flex items-center justify-between">
                    <div>
                        <a href="{{ route('client.invoices.show', $renewal->invoice) }}" class="font-mono font-bold text-[#0B1F3A] hover:text-[#F4511E]">{{ $renewal->invoice->invoice_number }}</a>
                        <div class="text-[11px] text-slate-400">Balance: {{ $renewal->invoice->currency }} {{ number_format((float) $renewal->invoice->balance_due, 2) }}</div>
                    </div>
                    <x-client.status-badge :status="$renewal->invoice->status" />
                </div>
            @else
                <p class="text-slate-400">An invoice will be generated automatically when you click Pay &amp; Renew Now.</p>
            @endif

            @if($previousRenewals->isNotEmpty())
                <div class="pt-2">
                    <div class="text-[11px] font-bold uppercase text-slate-400 mb-2">Previous Renewal Cycles</div>
                    @foreach($previousRenewals as $prev)
                        <div class="flex justify-between py-1.5 border-b border-[#E8ECF3] last:border-0">
                            <span class="font-mono">{{ $prev->renewal_number }} ({{ $prev->due_date?->format('d M Y') }})</span>
                            <x-client.status-badge :status="$prev->payment_status" />
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
