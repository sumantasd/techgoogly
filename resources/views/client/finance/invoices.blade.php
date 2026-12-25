@extends('layouts.client')

@section('title', 'My Invoices')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-extrabold text-[#0B1F3A]">My Invoices</h1>
    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-sm">
        <table class="w-full text-left text-xs">
            <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                <tr><th class="px-4 py-3">Invoice #</th><th class="px-4 py-3">Total</th><th class="px-4 py-3">Balance Due</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-[#E8ECF3]">
                @forelse($invoices as $inv)
                    <tr>
                        <td class="px-4 py-3 font-mono font-bold">{{ $inv->invoice_number }}</td>
                        <td class="px-4 py-3 font-bold">{{ $inv->currency }} {{ number_format((float) $inv->grand_total, 2) }}</td>
                        <td class="px-4 py-3 font-bold text-[#F4511E]">{{ $inv->currency }} {{ number_format((float) $inv->balance_due, 2) }}</td>
                        <td class="px-4 py-3 uppercase font-bold">{{ str_replace('_', ' ', $inv->status) }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('client.invoices.show', $inv) }}" class="text-[#F4511E] font-bold hover:underline">View</a>
                            <a href="{{ route('client.invoices.pdf', $inv) }}" class="text-[#0B1F3A] font-bold hover:underline">PDF</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">No invoices available.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
