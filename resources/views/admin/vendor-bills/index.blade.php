@extends('admin.layouts.app')

@section('title', 'Vendor Bills')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Vendor Bills &amp; Payables</h1>
            <p class="text-sm text-slate-500">Track supplier bills, due dates, partial settlements, and overdue balances.</p>
        </div>
        @can('manage', \App\Models\VendorBill::class)
            <a href="{{ route('admin.vendor-bills.create') }}" class="px-5 py-2.5 rounded-xl bg-[#F4511E] text-white text-xs font-bold">+ Record Vendor Bill</a>
        @endcan
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-bold">Bill #</th>
                        <th class="px-5 py-3 font-bold">Vendor</th>
                        <th class="px-5 py-3 font-bold">Due Date</th>
                        <th class="px-5 py-3 font-bold">Total</th>
                        <th class="px-5 py-3 font-bold">Balance</th>
                        <th class="px-5 py-3 font-bold">Status</th>
                        <th class="px-5 py-3 font-bold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($bills as $bill)
                        @php $eff = $bill->effectiveStatus(); @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5 font-mono text-xs font-bold text-[#0B1F3A]">{{ $bill->bill_number }}</td>
                            <td class="px-5 py-3.5 font-semibold">{{ $bill->vendor?->vendor_name }}</td>
                            <td class="px-5 py-3.5 text-xs">{{ $bill->due_date?->format('d M Y') ?? '—' }}</td>
                            <td class="px-5 py-3.5 text-xs font-bold">₹{{ number_format((float) $bill->total_amount, 2) }}</td>
                            <td class="px-5 py-3.5 text-xs font-bold text-[#F4511E]">₹{{ number_format((float) $bill->balance_amount, 2) }}</td>
                            <td class="px-5 py-3.5"><span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $eff === 'overdue' ? 'bg-red-100 text-red-700' : 'bg-slate-100 text-[#0B1F3A]' }} capitalize">{{ str_replace('_', ' ', $eff) }}</span></td>
                            <td class="px-5 py-3.5 text-right"><a href="{{ route('admin.vendor-bills.show', $bill) }}" class="text-xs font-bold text-[#F4511E] hover:underline">Manage →</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-10 text-center text-sm text-slate-400">No vendor bills recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($bills->hasPages())
            <div class="px-5 py-4 border-t border-[#E8ECF3]">{{ $bills->links() }}</div>
        @endif
    </div>
</div>
@endsection
