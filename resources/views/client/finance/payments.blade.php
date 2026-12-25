@extends('layouts.client')

@section('title', 'My Payments')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-extrabold text-[#0B1F3A]">My Payments</h1>
    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-sm">
        <table class="w-full text-left text-xs">
            <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                <tr><th class="px-4 py-3">Reference</th><th class="px-4 py-3">Invoice</th><th class="px-4 py-3">Amount</th><th class="px-4 py-3">Status</th></tr>
            </thead>
            <tbody class="divide-y divide-[#E8ECF3]">
                @forelse($payments as $pay)
                    <tr>
                        <td class="px-4 py-3 font-mono font-bold">{{ $pay->payment_reference }}</td>
                        <td class="px-4 py-3 font-mono">{{ $pay->invoice->invoice_number ?? '—' }}</td>
                        <td class="px-4 py-3 font-bold">{{ $pay->currency }} {{ number_format((float) $pay->amount, 2) }}</td>
                        <td class="px-4 py-3 uppercase font-bold">{{ $pay->status }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-slate-400">No payments recorded.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
