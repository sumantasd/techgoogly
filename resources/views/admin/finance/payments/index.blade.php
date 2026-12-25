@extends('admin.layouts.app')

@section('title', 'Payments & History')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Payments &amp; Payment History</h1>
        <p class="text-sm text-slate-500">Track manual and verified customer payments across all invoices.</p>
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                    <tr>
                        <th class="px-4 py-3">Reference</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Invoice</th>
                        <th class="px-4 py-3">Amount</th>
                        <th class="px-4 py-3">Method</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($payments as $pay)
                        <tr>
                            <td class="px-4 py-3 font-mono font-bold text-[#0B1F3A]">{{ $pay->payment_reference }}</td>
                            <td class="px-4 py-3">{{ $pay->customer->company_name ?? $pay->customer->contact_name ?? '—' }}</td>
                            <td class="px-4 py-3 font-mono">{{ $pay->invoice->invoice_number ?? '—' }}</td>
                            <td class="px-4 py-3 font-bold">{{ $pay->currency }} {{ number_format((float) $pay->amount, 2) }}</td>
                            <td class="px-4 py-3 uppercase">{{ str_replace('_', ' ', $pay->payment_method) }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $pay->status === 'verified' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $pay->status }}</span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                @if($pay->receipt)
                                    <a href="{{ route('admin.receipts.pdf', $pay->receipt) }}" class="text-[#F4511E] font-bold hover:underline">Receipt</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">No payments recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
