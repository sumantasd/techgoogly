@extends('admin.layouts.app')

@section('title', 'Recurring Expenses')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Recurring Expenses</h1>
            <p class="text-sm text-slate-500">Automate scheduled expense generation for rent, cloud hosting, SaaS, and utilities.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            @can('manage', \App\Models\RecurringExpense::class)
                <form method="POST" action="{{ route('admin.recurring-expenses.generate-due') }}">
                    @csrf
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold cursor-pointer">Generate Due Expenses</button>
                </form>
                <a href="{{ route('admin.recurring-expenses.create') }}" class="px-5 py-2.5 rounded-xl bg-[#F4511E] text-white text-xs font-bold">+ New Schedule</a>
            @endcan
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-bold">Code</th>
                        <th class="px-5 py-3 font-bold">Title</th>
                        <th class="px-5 py-3 font-bold">Vendor / Category</th>
                        <th class="px-5 py-3 font-bold">Cycle</th>
                        <th class="px-5 py-3 font-bold">Amount</th>
                        <th class="px-5 py-3 font-bold">Next Due</th>
                        <th class="px-5 py-3 font-bold">Status</th>
                        <th class="px-5 py-3 font-bold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($schedules as $s)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5 font-mono text-xs font-bold">{{ $s->expense_code }}</td>
                            <td class="px-5 py-3.5 font-semibold text-[#0B1F3A]">{{ $s->title }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-600">{{ $s->vendor?->vendor_name ?? $s->vendor_name ?? '—' }} · {{ $s->expenseCategory?->name ?? $s->category }}</td>
                            <td class="px-5 py-3.5 text-xs capitalize">{{ str_replace('_', ' ', $s->billing_cycle) }}</td>
                            <td class="px-5 py-3.5 text-xs font-bold">₹{{ number_format((float) $s->estimated_amount, 2) }}</td>
                            <td class="px-5 py-3.5 text-xs">{{ $s->next_due_date?->format('d M Y') ?? '—' }}</td>
                            <td class="px-5 py-3.5"><span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 capitalize">{{ $s->status }}</span></td>
                            <td class="px-5 py-3.5 text-right"><a href="{{ route('admin.recurring-expenses.show', $s) }}" class="text-xs font-bold text-[#F4511E] hover:underline">View →</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-5 py-10 text-center text-sm text-slate-400">No recurring expense schedules found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($schedules->hasPages())
            <div class="px-5 py-4 border-t border-[#E8ECF3]">{{ $schedules->links() }}</div>
        @endif
    </div>
</div>
@endsection
