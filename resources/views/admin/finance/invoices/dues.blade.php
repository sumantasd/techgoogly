@extends('admin.layouts.app')

@section('title', 'Outstanding Dues')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Outstanding Dues</h1>
        <p class="text-sm text-slate-500">All issued and partially paid invoices with remaining receivable balances.</p>
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                    <tr>
                        <th class="px-4 py-3">Invoice</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Due Date</th>
                        <th class="px-4 py-3">Balance Due</th>
                        <th class="px-4 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($invoices as $inv)
                        <tr>
                            <td class="px-4 py-3 font-mono font-bold text-[#0B1F3A]">{{ $inv->invoice_number }}</td>
                            <td class="px-4 py-3">{{ $inv->customer->company_name ?? $inv->customer->contact_name }}</td>
                            <td class="px-4 py-3 {{ $inv->isOverdue() ? 'text-red-600 font-bold' : '' }}">{{ $inv->due_date?->format('d M Y') ?? '—' }}</td>
                            <td class="px-4 py-3 font-extrabold text-[#F4511E]">{{ $inv->currency }} {{ number_format((float) $inv->balance_due, 2) }}</td>
                            <td class="px-4 py-3 text-right"><a href="{{ route('admin.invoices.show', $inv) }}" class="text-[#0B1F3A] font-bold hover:underline">Record Payment</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">No outstanding dues.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
