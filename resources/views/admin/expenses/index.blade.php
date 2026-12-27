@extends('admin.layouts.app')

@section('title', 'All Expenses')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Expense Management</h1>
            <p class="text-sm text-slate-500">Track, approve, and settle operational and vendor expenses.</p>
        </div>
        @can('create', \App\Models\Expense::class)
            <a href="{{ route('admin.expenses.create') }}" class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-xs">+ Add Expense</a>
        @endcan
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('admin.expenses.index') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Code, title, ref..." class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
        <select name="status" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            <option value="">All Statuses</option>
            @foreach(\App\Models\Expense::STATUSES as $k => $label)
                <option value="{{ $k }}" @selected(request('status') === $k)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="expense_category_id" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            <option value="">All Categories</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected((string) request('expense_category_id') === (string) $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        <select name="vendor_id" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            <option value="">All Vendors</option>
            @foreach($vendors as $v)
                <option value="{{ $v->id }}" @selected((string) request('vendor_id') === (string) $v->id)>{{ $v->vendor_name }}</option>
            @endforeach
        </select>
        <input type="date" name="from_date" value="{{ request('from_date') }}" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
        <div class="flex gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold px-4 py-2 cursor-pointer">Filter</button>
            <a href="{{ route('admin.expenses.index') }}" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs font-bold text-slate-600 flex items-center">Reset</a>
        </div>
    </form>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-bold">Code</th>
                        <th class="px-5 py-3 font-bold">Date</th>
                        <th class="px-5 py-3 font-bold">Title</th>
                        <th class="px-5 py-3 font-bold">Category / Vendor</th>
                        <th class="px-5 py-3 font-bold">Total</th>
                        <th class="px-5 py-3 font-bold">Balance</th>
                        <th class="px-5 py-3 font-bold">Status</th>
                        <th class="px-5 py-3 font-bold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($expenses as $expense)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5 font-mono text-xs font-bold text-[#0B1F3A]">{{ $expense->expense_code }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-500">{{ $expense->expense_date?->format('d M Y') }}</td>
                            <td class="px-5 py-3.5 font-semibold text-[#0B1F3A]">{{ $expense->title }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-600">{{ $expense->category?->name ?? '—' }} · {{ $expense->vendor?->vendor_name ?? 'Direct' }}</td>
                            <td class="px-5 py-3.5 text-xs font-bold">₹{{ number_format((float) $expense->total_amount, 2) }}</td>
                            <td class="px-5 py-3.5 text-xs font-semibold text-slate-700">₹{{ number_format((float) $expense->balance_amount, 2) }}</td>
                            <td class="px-5 py-3.5"><span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100">{{ $expense->statusLabel() }}</span></td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('admin.expenses.show', $expense) }}" class="px-3 py-1.5 rounded-lg bg-[#F4511E]/10 text-[#F4511E] text-xs font-bold hover:bg-[#F4511E] hover:text-white transition">Manage</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-5 py-10 text-center text-sm text-slate-400">No expenses found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($expenses->hasPages())
            <div class="px-5 py-4 border-t border-[#E8ECF3]">{{ $expenses->links() }}</div>
        @endif
    </div>
</div>
@endsection
