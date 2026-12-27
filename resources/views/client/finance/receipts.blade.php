@extends('layouts.client')

@section('title', 'My Receipts')

@section('content')
<div class="space-y-6">
    <x-client.page-header eyebrow="Verified Payment Proofs" title="My Receipts" subtitle="Official receipts issued only for server-verified payments." />

    @if($receipts->isEmpty())
        <x-client.empty-state title="No receipts issued yet" message="Receipts are automatically generated once a payment is verified." />
    @else
        <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                        <tr>
                            <th class="px-4 py-3">Receipt #</th>
                            <th class="px-4 py-3">Invoice #</th>
                            <th class="px-4 py-3">Payment Ref</th>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Method</th>
                            <th class="px-4 py-3">Amount Received</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8ECF3]">
                        @foreach($receipts as $r)
                            <tr class="hover:bg-[#F5F6FC]/50">
                                <td class="px-4 py-3 font-mono font-bold text-[#0B1F3A]">{{ $r->receipt_number }}</td>
                                <td class="px-4 py-3 font-mono">{{ $r->invoice?->invoice_number ?? '—' }}</td>
                                <td class="px-4 py-3 font-mono">{{ $r->payment?->payment_reference ?? '—' }}</td>
                                <td class="px-4 py-3 text-slate-500">{{ $r->payment_date?->format('d M Y') ?? '—' }}</td>
                                <td class="px-4 py-3 uppercase font-semibold">{{ str_replace('_', ' ', (string) $r->payment_method) }}</td>
                                <td class="px-4 py-3 font-extrabold text-emerald-700">{{ $r->currency }} {{ number_format((float) $r->amount_received, 2) }}</td>
                                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('client.receipts.show', $r) }}" class="px-3 py-1.5 rounded-lg border border-[#E8ECF3] text-[#0B1F3A] font-bold hover:bg-slate-50">Preview</a>
                                    <a href="{{ route('client.receipts.pdf', $r) }}" class="px-3 py-1.5 rounded-lg bg-[#0B1F3A] text-white font-bold hover:bg-[#132f57]">Download PDF</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        {{ $receipts->links() }}
    @endif
</div>
@endsection
