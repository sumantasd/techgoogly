@extends('layouts.client')

@section('title', 'Outstanding Dues')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Outstanding Dues</h1>
    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-sm">
        <table class="w-full text-left text-xs">
            <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                <tr><th class="px-4 py-3">Invoice #</th><th class="px-4 py-3">Due Date</th><th class="px-4 py-3">Balance Due</th></tr>
            </thead>
            <tbody class="divide-y divide-[#E8ECF3]">
                @forelse($invoices as $inv)
                    <tr>
                        <td class="px-4 py-3 font-mono font-bold"><a href="{{ route('client.invoices.show', $inv) }}" class="hover:underline">{{ $inv->invoice_number }}</a></td>
                        <td class="px-4 py-3">{{ $inv->due_date?->format('d M Y') ?? '—' }}</td>
                        <td class="px-4 py-3 font-extrabold text-[#F4511E]">{{ $inv->currency }} {{ number_format((float) $inv->balance_due, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-4 py-8 text-center text-slate-400">No outstanding dues.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
