@extends('admin.layouts.app')

@section('title', 'Expense Reports')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Expense Reports &amp; Analytics</h1>
            <p class="text-sm text-slate-500">Category-wise, vendor-wise, and monthly spend breakdown from live records.</p>
        </div>
        <a href="{{ route('admin.expenses.dashboard') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">← Expense Dashboard</a>
    </div>

    <form method="GET" action="{{ route('admin.expenses.reports') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-4 flex flex-wrap items-end gap-3">
        <div>
            <label class="block text-[11px] font-bold text-slate-500 mb-1">From Date</label>
            <input type="date" name="from_date" value="{{ request('from_date') }}" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-[11px] font-bold text-slate-500 mb-1">To Date</label>
            <input type="date" name="to_date" value="{{ request('to_date') }}" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
        </div>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold cursor-pointer">Apply Range</button>
        <a href="{{ route('admin.expenses.reports') }}" class="px-4 py-2.5 rounded-xl border border-[#E8ECF3] text-xs font-bold text-slate-600">Reset</a>
    </form>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-3">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Category-Wise Expense Breakdown</h2>
            <table class="w-full text-left text-xs">
                <thead class="text-slate-400 uppercase border-b border-[#E8ECF3]">
                    <tr><th class="py-2">Category</th><th class="py-2 text-right">Count</th><th class="py-2 text-right">Total</th></tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($metrics['category_breakdown'] as $row)
                        <tr><td class="py-2.5 font-semibold">{{ $row->category_name }}</td><td class="py-2.5 text-right">{{ $row->item_count }}</td><td class="py-2.5 text-right font-bold">₹{{ number_format((float) $row->total_sum, 2) }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="py-6 text-center text-slate-400">No data for selected range.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-3">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Vendor-Wise Expense Breakdown</h2>
            <table class="w-full text-left text-xs">
                <thead class="text-slate-400 uppercase border-b border-[#E8ECF3]">
                    <tr><th class="py-2">Vendor</th><th class="py-2 text-right">Count</th><th class="py-2 text-right">Total</th></tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($metrics['vendor_breakdown'] as $row)
                        <tr><td class="py-2.5 font-semibold">{{ $row->vendor_name }}</td><td class="py-2.5 text-right">{{ $row->item_count }}</td><td class="py-2.5 text-right font-bold">₹{{ number_format((float) $row->total_sum, 2) }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="py-6 text-center text-slate-400">No data for selected range.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
