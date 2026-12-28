@extends('admin.layouts.app')

@section('title', 'Partner Commission Reports')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Partner &amp; Project Commission Reports</h1>
            <p class="text-sm text-slate-500">Aggregated commission totals, paid amounts, and payable balances.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.commissions.reports', array_merge(request()->query(), ['export' => 'csv'])) }}"
               class="px-4 py-2 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-xs">Export CSV</a>
            <a href="{{ route('admin.commissions.dashboard') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Back to Dashboard</a>
        </div>
    </div>

    <form method="GET" class="bg-white rounded-2xl border border-[#E8ECF3] p-4 flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-[11px] font-bold text-slate-500 mb-1">From Date</label>
            <input type="date" name="from_date" value="{{ $from }}" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
        </div>
        <div>
            <label class="block text-[11px] font-bold text-slate-500 mb-1">To Date</label>
            <input type="date" name="to_date" value="{{ $to }}" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
        </div>
        <button type="submit" class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold cursor-pointer">Apply</button>
    </form>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-xs">
            <div class="px-5 py-4 border-b border-[#E8ECF3] font-extrabold text-sm text-[#0B1F3A]">Partner-Wise Summary</div>
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F5F6FC] text-slate-500 uppercase">
                    <tr><th class="px-4 py-3">Partner</th><th class="px-4 py-3">Count</th><th class="px-4 py-3">Total</th><th class="px-4 py-3">Paid</th><th class="px-4 py-3 text-right">Balance</th></tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($partnerSummary as $row)
                        <tr>
                            <td class="px-4 py-3 font-bold text-[#0B1F3A]">{{ $row->partner?->company_name ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $row->total_count }}</td>
                            <td class="px-4 py-3 font-bold">₹{{ number_format((float) $row->total_commission, 2) }}</td>
                            <td class="px-4 py-3 text-emerald-700 font-semibold">₹{{ number_format((float) $row->total_paid, 2) }}</td>
                            <td class="px-4 py-3 text-right font-extrabold text-[#F4511E]">₹{{ number_format((float) $row->total_balance, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">No partner commission records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-xs">
            <div class="px-5 py-4 border-b border-[#E8ECF3] font-extrabold text-sm text-[#0B1F3A]">Project-Wise Summary</div>
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F5F6FC] text-slate-500 uppercase">
                    <tr><th class="px-4 py-3">Project</th><th class="px-4 py-3">Count</th><th class="px-4 py-3">Total</th><th class="px-4 py-3">Paid</th><th class="px-4 py-3 text-right">Balance</th></tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($projectSummary as $row)
                        <tr>
                            <td class="px-4 py-3 font-bold text-[#0B1F3A]">{{ $row->project?->project_code }} — {{ $row->project?->title }}</td>
                            <td class="px-4 py-3">{{ $row->total_count }}</td>
                            <td class="px-4 py-3 font-bold">₹{{ number_format((float) $row->total_commission, 2) }}</td>
                            <td class="px-4 py-3 text-emerald-700 font-semibold">₹{{ number_format((float) $row->total_paid, 2) }}</td>
                            <td class="px-4 py-3 text-right font-extrabold text-[#F4511E]">₹{{ number_format((float) $row->total_balance, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">No project commission records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
