@extends('layouts.partner')

@section('title', 'Payout History')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">Settlements</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] mt-0.5">Payout History</h1>
            <p class="text-sm text-slate-500">All commission payouts settled to your Partner account.</p>
        </div>
        <div class="px-5 py-3 rounded-2xl bg-[#0B1F3A] text-white text-xs font-bold shadow-xs w-fit">
            Total Paid Out: <span class="text-[#FF8A65] text-base ml-1">₹{{ number_format((float) $totalPaid, 2) }}</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] shadow-xs overflow-hidden">
        @if($payouts->isEmpty())
            <div class="p-12 text-center text-sm text-slate-400">No payouts recorded yet.</div>
        @else
            <div class="md:hidden divide-y divide-[#E8ECF3]">
                @foreach($payouts as $pay)
                    <div class="p-4 space-y-1.5 text-xs">
                        <div class="flex justify-between font-bold text-[#0B1F3A]">
                            <span class="font-mono">{{ $pay->payout_code }}</span>
                            <span class="text-emerald-700 font-extrabold">₹{{ number_format((float) $pay->amount, 2) }}</span>
                        </div>
                        <p class="text-slate-500">{{ $pay->payout_date?->format('d M Y') }} &bull; {{ $pay->payment_method }}</p>
                        <p class="font-mono text-[11px] text-slate-400">Ref: {{ $pay->payment_reference ?: '—' }}</p>
                    </div>
                @endforeach
            </div>
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="border-b border-[#E8ECF3] bg-[#F5F6FC] text-[11px] font-extrabold uppercase tracking-wider text-slate-600">
                            <th class="px-5 py-3.5">Payout #</th>
                            <th class="px-5 py-3.5">Date</th>
                            <th class="px-5 py-3.5">Method</th>
                            <th class="px-5 py-3.5">Reference</th>
                            <th class="px-5 py-3.5 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8ECF3] text-xs">
                        @foreach($payouts as $pay)
                            <tr class="hover:bg-[#F5F6FC]/60">
                                <td class="px-5 py-3.5 font-mono font-bold text-[#0B1F3A]">{{ $pay->payout_code }}</td>
                                <td class="px-5 py-3.5">{{ $pay->payout_date?->format('d M Y') }}</td>
                                <td class="px-5 py-3.5 capitalize">{{ str_replace('_', ' ', (string) $pay->payment_method) }}</td>
                                <td class="px-5 py-3.5 font-mono text-slate-600">{{ $pay->payment_reference ?: '—' }}</td>
                                <td class="px-5 py-3.5 font-extrabold text-emerald-700 text-right">₹{{ number_format((float) $pay->amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
        @if($payouts->hasPages())
            <div class="px-5 py-4 border-t border-[#E8ECF3]">{{ $payouts->links() }}</div>
        @endif
    </div>
</div>
@endsection
