@extends('layouts.client')

@section('title', 'My Receipts')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-extrabold text-[#0B1F3A]">My Receipts</h1>
    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-sm">
        <table class="w-full text-left text-xs">
            <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                <tr><th class="px-4 py-3">Receipt #</th><th class="px-4 py-3">Invoice</th><th class="px-4 py-3">Amount</th><th class="px-4 py-3 text-right">PDF</th></tr>
            </thead>
            <tbody class="divide-y divide-[#E8ECF3]">
                @forelse($receipts as $r)
                    <tr>
                        <td class="px-4 py-3 font-mono font-bold">{{ $r->receipt_number }}</td>
                        <td class="px-4 py-3 font-mono">{{ $r->invoice->invoice_number ?? '—' }}</td>
                        <td class="px-4 py-3 font-bold text-emerald-700">{{ $r->currency }} {{ number_format((float) $r->amount_received, 2) }}</td>
                        <td class="px-4 py-3 text-right"><a href="{{ route('client.receipts.pdf', $r) }}" class="text-[#F4511E] font-bold hover:underline">Download PDF</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-slate-400">No receipts available.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
