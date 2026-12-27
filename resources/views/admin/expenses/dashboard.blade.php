@extends('admin.layouts.app')

@section('title', 'Expense Dashboard')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Expense &amp; Vendor Dashboard</h1>
            <p class="text-sm text-slate-500">Live operational spend, approvals, vendor payables, and recurring commitments.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            @can('create', \App\Models\Expense::class)
                <a href="{{ route('admin.expenses.create') }}" class="px-4 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-xs transition">+ Add Expense</a>
            @endcan
            <a href="{{ route('admin.expenses.reports') }}" class="px-4 py-2.5 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold transition">View Reports</a>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5">
            <p class="text-xs font-bold uppercase text-slate-400">Expenses This Month</p>
            <p class="text-2xl font-extrabold text-[#0B1F3A] mt-2">₹{{ number_format($metrics['total_this_month'], 2) }}</p>
            <p class="text-xs text-slate-500 mt-1">YTD: ₹{{ number_format($metrics['total_this_year'], 2) }}</p>
        </div>
        <a href="{{ route('admin.expenses.index', ['status' => 'submitted']) }}" class="bg-white rounded-2xl border border-amber-200 p-5 hover:shadow-xs transition">
            <p class="text-xs font-bold uppercase text-amber-600">Pending Approval</p>
            <p class="text-2xl font-extrabold text-[#0B1F3A] mt-2">{{ $metrics['pending_approval_count'] }}</p>
            <p class="text-xs text-slate-500 mt-1">₹{{ number_format($metrics['pending_approval_amount'], 2) }}</p>
        </a>
        <a href="{{ route('admin.expenses.index', ['status' => 'approved']) }}" class="bg-white rounded-2xl border border-blue-200 p-5 hover:shadow-xs transition">
            <p class="text-xs font-bold uppercase text-blue-600">Unpaid Approved Expenses</p>
            <p class="text-2xl font-extrabold text-[#0B1F3A] mt-2">{{ $metrics['unpaid_count'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Balance: ₹{{ number_format($metrics['unpaid_amount'], 2) }}</p>
        </a>
        <a href="{{ route('admin.vendor-bills.index', ['status' => 'overdue']) }}" class="bg-white rounded-2xl border border-red-200 p-5 hover:shadow-xs transition">
            <p class="text-xs font-bold uppercase text-red-600">Overdue Vendor Bills</p>
            <p class="text-2xl font-extrabold text-[#0B1F3A] mt-2">{{ $metrics['overdue_bills_count'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Due: ₹{{ number_format($metrics['overdue_bills_amount'], 2) }}</p>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Category Breakdown -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 space-y-3">
            <h2 class="text-sm font-extrabold text-[#0B1F3A]">Category Breakdown</h2>
            <div class="space-y-2 text-xs">
                @forelse($metrics['category_breakdown']->take(8) as $row)
                    <div class="flex items-center justify-between py-1.5 border-b border-[#E8ECF3] last:border-0">
                        <span class="font-semibold text-slate-700">{{ $row->category_name }} ({{ $row->item_count }})</span>
                        <span class="font-bold text-[#0B1F3A]">₹{{ number_format((float) $row->total_sum, 2) }}</span>
                    </div>
                @empty
                    <p class="text-slate-400">No approved expenses recorded yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Vendor Breakdown -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 space-y-3">
            <h2 class="text-sm font-extrabold text-[#0B1F3A]">Top Vendors by Spend</h2>
            <div class="space-y-2 text-xs">
                @forelse($metrics['vendor_breakdown']->take(8) as $row)
                    <div class="flex items-center justify-between py-1.5 border-b border-[#E8ECF3] last:border-0">
                        <span class="font-semibold text-slate-700">{{ $row->vendor_name }} ({{ $row->item_count }})</span>
                        <span class="font-bold text-[#0B1F3A]">₹{{ number_format((float) $row->total_sum, 2) }}</span>
                    </div>
                @empty
                    <p class="text-slate-400">No vendor spend recorded yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Monthly Trend & Recurring -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 space-y-4">
            <div class="rounded-xl bg-[#0B1F3A] text-white p-4">
                <p class="text-[11px] uppercase tracking-wider text-slate-300 font-bold">Active Recurring Commitments (Next 30d)</p>
                <p class="text-xl font-extrabold mt-1">₹{{ number_format($metrics['upcoming_commitments_amount'], 2) }}</p>
                <p class="text-xs text-slate-300 mt-0.5">{{ $metrics['active_recurring_count'] }} active schedule(s)</p>
            </div>
            <div class="space-y-2 text-xs">
                <h3 class="font-extrabold text-[#0B1F3A]">6-Month Expense Trend</h3>
                @foreach($metrics['monthly_trend'] as $pt)
                    <div class="flex items-center justify-between py-1 border-b border-[#E8ECF3] last:border-0">
                        <span class="text-slate-600">{{ $pt['label'] }}</span>
                        <span class="font-bold text-[#0B1F3A]">₹{{ number_format($pt['amount'], 2) }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Recent Expenses -->
    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E8ECF3] flex items-center justify-between">
            <h2 class="text-sm font-extrabold text-[#0B1F3A]">Recent Expenses</h2>
            <a href="{{ route('admin.expenses.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">All Expenses →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-bold">Code</th>
                        <th class="px-5 py-3 font-bold">Title</th>
                        <th class="px-5 py-3 font-bold">Category</th>
                        <th class="px-5 py-3 font-bold">Vendor</th>
                        <th class="px-5 py-3 font-bold">Amount</th>
                        <th class="px-5 py-3 font-bold">Status</th>
                        <th class="px-5 py-3 font-bold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($recent as $exp)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3 font-mono text-xs font-bold text-[#0B1F3A]">{{ $exp->expense_code }}</td>
                            <td class="px-5 py-3 font-semibold text-[#0B1F3A]">{{ $exp->title }}</td>
                            <td class="px-5 py-3 text-xs text-slate-600">{{ $exp->category?->name ?? '—' }}</td>
                            <td class="px-5 py-3 text-xs text-slate-600">{{ $exp->vendor?->vendor_name ?? '—' }}</td>
                            <td class="px-5 py-3 text-xs font-bold">₹{{ number_format((float) $exp->total_amount, 2) }}</td>
                            <td class="px-5 py-3"><span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100">{{ $exp->statusLabel() }}</span></td>
                            <td class="px-5 py-3 text-right"><a href="{{ route('admin.expenses.show', $exp) }}" class="text-xs font-bold text-[#F4511E] hover:underline">View →</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-10 text-center text-sm text-slate-400">No expenses recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
