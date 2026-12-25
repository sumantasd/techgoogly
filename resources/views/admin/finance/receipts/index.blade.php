@extends('admin.layouts.app')

@section('title', 'Receipts')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Payment Receipts</h1>
        <p class="text-sm text-slate-500">Official receipts generated automatically upon payment verification.</p>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                    <tr>
                        <th class="px-4 py-3">Receipt #</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Invoice / Payment</th>
                        <th class="px-4 py-3">Amount Received</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($receipts as $r)
                        <tr>
                            <td class="px-4 py-3 font-mono font-bold text-[#0B1F3A]">{{ $r->receipt_number }}</td>
                            <td class="px-4 py-3">{{ $r->customer->company_name ?? $r->customer->contact_name ?? '—' }}</td>
                            <td class="px-4 py-3 font-mono">{{ $r->invoice->invoice_number ?? '' }} &bull; {{ $r->payment->payment_reference ?? '' }}</td>
                            <td class="px-4 py-3 font-bold text-emerald-700">{{ $r->currency }} {{ number_format((float) $r->amount_received, 2) }}</td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('admin.receipts.pdf', $r) }}" class="text-[#0B1F3A] font-bold hover:underline">PDF</a>
                                <form method="POST" action="{{ route('admin.receipts.send', $r) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-[#F4511E] font-bold hover:underline">Email Receipt</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">No receipts generated yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
