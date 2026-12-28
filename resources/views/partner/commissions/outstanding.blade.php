@extends('layouts.partner')

@section('title', 'Outstanding Balance')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">Receivable Balance</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] mt-0.5">Outstanding Balance</h1>
            <p class="text-sm text-slate-500">Approved commissions awaiting payout settlement.</p>
        </div>
        <div class="px-5 py-3 rounded-2xl bg-[#F4511E] text-white text-xs font-bold shadow-xs w-fit">
            Payable Balance: <span class="text-base font-extrabold ml-1">₹{{ number_format((float) $outstandingTotal, 2) }}</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] shadow-xs overflow-hidden">
        @if($approvedUnpaid->isEmpty())
            <div class="p-12 text-center text-sm text-slate-400">No outstanding approved commissions awaiting payout.</div>
        @else
            <div class="md:hidden divide-y divide-[#E8ECF3]">
                @foreach($approvedUnpaid as $com)
                    <div class="p-4 space-y-1.5 text-xs">
                        <div class="flex justify-between font-bold text-[#0B1F3A]">
                            <span class="font-mono">{{ $com->commission_code }}</span>
                            <span class="text-[#F4511E] font-extrabold">₹{{ number_format((float) $com->balance_amount, 2) }}</span>
                        </div>
                        <p class="text-slate-600">{{ $com->customer?->company_name ?: $com->customer?->contact_name ?: 'Referral' }}</p>
                        <p class="text-slate-400">Commission: ₹{{ number_format((float) $com->commission_amount, 2) }} &bull; Paid: ₹{{ number_format((float) $com->paid_amount, 2) }}</p>
                    </div>
                @endforeach
            </div>
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="border-b border-[#E8ECF3] bg-[#F5F6FC] text-[11px] font-extrabold uppercase tracking-wider text-slate-600">
                            <th class="px-5 py-3.5">Commission #</th>
                            <th class="px-5 py-3.5">Customer / Project</th>
                            <th class="px-5 py-3.5">Total Commission</th>
                            <th class="px-5 py-3.5">Paid</th>
                            <th class="px-5 py-3.5 text-right">Balance Due</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8ECF3] text-xs">
                        @foreach($approvedUnpaid as $com)
                            <tr class="hover:bg-[#F5F6FC]/60">
                                <td class="px-5 py-3.5 font-mono font-bold text-[#0B1F3A]">{{ $com->commission_code }}</td>
                                <td class="px-5 py-3.5">{{ $com->customer?->company_name ?: $com->customer?->contact_name ?: 'Referral' }} @if($com->project) &bull; {{ $com->project->project_code }} @endif</td>
                                <td class="px-5 py-3.5 font-semibold">₹{{ number_format((float) $com->commission_amount, 2) }}</td>
                                <td class="px-5 py-3.5 text-emerald-700 font-semibold">₹{{ number_format((float) $com->paid_amount, 2) }}</td>
                                <td class="px-5 py-3.5 font-extrabold text-[#F4511E] text-right">₹{{ number_format((float) $com->balance_amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
        @if($approvedUnpaid->hasPages())
            <div class="px-5 py-4 border-t border-[#E8ECF3]">{{ $approvedUnpaid->links() }}</div>
        @endif
    </div>
</div>
@endsection
