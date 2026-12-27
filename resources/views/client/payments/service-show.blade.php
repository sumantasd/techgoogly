@extends('layouts.client')

@section('title', $service['name'])

@section('content')
<div class="space-y-6">
    <x-client.page-header :eyebrow="$service['category_label']" :title="$service['name']" :subtitle="$service['subtitle']">
        <x-slot:actions>
            <x-client.status-badge :status="$service['status']" />
            @if(!$service['pending_manual_payment'] && $service['open_invoice'])
                <a href="{{ route('client.pay.invoice.preview', $service['open_invoice']) }}" class="px-4 py-2 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white text-xs font-extrabold">Pay Now</a>
            @elseif(!$service['pending_manual_payment'] && $service['unpaid_renewal'])
                <form method="POST" action="{{ route('client.pay.renewal.initiate', $service['unpaid_renewal']) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white text-xs font-extrabold cursor-pointer">Pay &amp; Renew Now</button>
                </form>
            @endif
            <a href="{{ route('client.renewals.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Back</a>
        </x-slot:actions>
    </x-client.page-header>

    @if($service['pending_manual_payment'])
        <div class="rounded-2xl bg-amber-50 border border-amber-200 px-4 py-3 text-xs sm:text-sm font-bold text-amber-800">
            Payment Submitted — Awaiting Verification ({{ $service['pending_manual_payment']->payment_reference }})
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 text-xs">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-3">
            <h2 class="text-sm font-extrabold text-[#0B1F3A] border-b border-[#E8ECF3] pb-2">Service Information</h2>
            @foreach($service['details'] as $k => $v)
                <div class="flex justify-between gap-4"><span class="text-slate-400">{{ $k }}</span><strong class="text-[#0B1F3A] text-right">{{ $v }}</strong></div>
            @endforeach
            @if($service['project'])
                <div class="flex justify-between gap-4"><span class="text-slate-400">Related Project</span><strong class="text-[#0B1F3A]">{{ $service['project']->title }}</strong></div>
            @endif
            <div class="flex justify-between pt-2 border-t border-[#E8ECF3] text-sm">
                <span class="font-bold text-[#0B1F3A]">Service / Renewal Charge</span>
                <strong class="text-[#F4511E]">{{ $service['currency'] }} {{ number_format((float) $service['amount'], 2) }}</strong>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-3">
            <h2 class="text-sm font-extrabold text-[#0B1F3A] border-b border-[#E8ECF3] pb-2">Invoices &amp; Payment History</h2>
            @forelse($service['invoice_history'] as $inv)
                <div class="p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] flex items-center justify-between gap-3">
                    <div>
                        <a href="{{ route('client.invoices.show', $inv) }}" class="font-mono font-bold text-[#0B1F3A] hover:text-[#F4511E]">{{ $inv->invoice_number }}</a>
                        <div class="text-[11px] text-slate-400">Total: {{ $inv->currency }} {{ number_format((float) $inv->grand_total, 2) }} &bull; Due {{ $inv->due_date?->format('d M Y') ?? '—' }}</div>
                    </div>
                    <x-client.status-badge :status="$inv->status" />
                </div>
            @empty
                <p class="text-slate-400 py-2">No initial or renewal invoices generated yet.</p>
            @endforelse

            @if($service['verified_payment']?->receipt)
                <div class="pt-2 border-t border-[#E8ECF3] flex items-center justify-between">
                    <span class="text-slate-500">Latest Verified Receipt</span>
                    <a href="{{ route('client.receipts.show', $service['verified_payment']->receipt) }}" class="font-mono font-bold text-emerald-700 hover:underline">{{ $service['verified_payment']->receipt->receipt_number }}</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
