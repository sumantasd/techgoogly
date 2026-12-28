@extends('layouts.client')

@section('title', 'My Invoices')

@section('content')
<div class="space-y-6">
    <x-client.page-header eyebrow="Billing & Statements" title="My Invoices" subtitle="View itemized invoices, download PDFs, and pay outstanding balances online." />

    @if($invoices->isEmpty())
        <x-client.empty-state title="No invoices available" message="Issued invoices for your projects, milestones, and renewals will appear here." />
    @else
        <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                        <tr>
                            <th class="px-4 py-3">Invoice #</th>
                            <th class="px-4 py-3">Title / Reference</th>
                            <th class="px-4 py-3">Invoice Date</th>
                            <th class="px-4 py-3">Due Date</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Paid</th>
                            <th class="px-4 py-3">Balance Due</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8ECF3]">
                        @foreach($invoices as $inv)
                            <tr class="hover:bg-[#F5F6FC]/50">
                                <td class="px-4 py-3 font-mono font-bold text-[#0B1F3A]">{{ $inv->invoice_number }}</td>
                                <td class="px-4 py-3 font-semibold text-[#0B1F3A]">{{ $inv->title }}</td>
                                <td class="px-4 py-3 text-slate-500">{{ $inv->invoice_date?->format('d M Y') ?? '—' }}</td>
                                <td class="px-4 py-3 text-slate-500">{{ $inv->due_date?->format('d M Y') ?? '—' }}</td>
                                <td class="px-4 py-3 font-bold">{{ $inv->currency }} {{ number_format((float) $inv->grand_total, 2) }}</td>
                                <td class="px-4 py-3 text-emerald-700 font-semibold">{{ $inv->currency }} {{ number_format((float) $inv->paid_amount, 2) }}</td>
                                <td class="px-4 py-3 font-extrabold text-[#F4511E]">{{ $inv->currency }} {{ number_format((float) $inv->balance_due, 2) }}</td>
                                <td class="px-4 py-3"><x-client.status-badge :status="$inv->status" /></td>
                                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                    @php
                                        $isPayable = !in_array($inv->status, ['draft', 'paid', 'cancelled'], true) && (float) $inv->balance_due > 0;
                                        $renElig = ($isPayable && $inv->serviceRenewal)
                                            ? $lifecycle->renewalEligibility($inv->serviceRenewal->renewable)
                                            : ['is_eligible' => true, 'renewal_available_from' => null];
                                    @endphp
                                    @if($isPayable && !empty($renElig['is_eligible']))
                                        <a href="{{ route('client.pay.invoice.preview', $inv) }}" class="px-3 py-1.5 rounded-lg bg-[#F4511E] text-white font-bold hover:bg-[#d94315]">Pay Now</a>
                                    @elseif($isPayable && !empty($renElig['renewal_available_from']))
                                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 font-semibold">Opens {{ $renElig['renewal_available_from']->format('d M Y') }}</span>
                                    @endif
                                    <a href="{{ route('client.invoices.show', $inv) }}" class="px-3 py-1.5 rounded-lg border border-[#E8ECF3] text-[#0B1F3A] font-bold hover:bg-slate-50">View</a>
                                    <a href="{{ route('client.invoices.pdf', $inv) }}" class="px-3 py-1.5 rounded-lg border border-[#E8ECF3] text-[#0B1F3A] font-bold hover:bg-slate-50">PDF</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        {{ $invoices->links() }}
    @endif
</div>
@endsection
