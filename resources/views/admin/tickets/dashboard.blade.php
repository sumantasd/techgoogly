@extends('admin.layouts.app')

@section('title', 'Support Dashboard')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Support Management Dashboard</h1>
            <p class="text-sm text-slate-500">Track customer support tickets, assignments, and response queues.</p>
        </div>
        <a href="{{ route('admin.tickets.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0B1F3A] hover:bg-[#16345C] text-white text-xs font-bold transition">
            All Tickets →
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
        <a href="{{ route('admin.tickets.index') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-5">
            <p class="text-xs font-bold uppercase text-slate-400">Total Tickets</p>
            <p class="text-2xl font-extrabold text-[#0B1F3A] mt-2">{{ $stats['total'] }}</p>
        </a>
        <a href="{{ route('admin.tickets.index', ['preset' => 'open']) }}" class="bg-white rounded-2xl border border-blue-200 p-5">
            <p class="text-xs font-bold uppercase text-blue-600">Open / Active</p>
            <p class="text-2xl font-extrabold text-[#0B1F3A] mt-2">{{ $stats['open'] }}</p>
        </a>
        <a href="{{ route('admin.tickets.index', ['preset' => 'unassigned']) }}" class="bg-white rounded-2xl border border-orange-200 p-5">
            <p class="text-xs font-bold uppercase text-[#F4511E]">Unassigned</p>
            <p class="text-2xl font-extrabold text-[#0B1F3A] mt-2">{{ $stats['unassigned'] }}</p>
        </a>
        <a href="{{ route('admin.tickets.index', ['preset' => 'waiting_for_customer']) }}" class="bg-white rounded-2xl border border-amber-200 p-5">
            <p class="text-xs font-bold uppercase text-amber-600">Waiting Customer</p>
            <p class="text-2xl font-extrabold text-[#0B1F3A] mt-2">{{ $stats['waiting_customer'] }}</p>
        </a>
        <a href="{{ route('admin.tickets.index', ['preset' => 'resolved']) }}" class="bg-white rounded-2xl border border-emerald-200 p-5">
            <p class="text-xs font-bold uppercase text-emerald-600">Resolved</p>
            <p class="text-2xl font-extrabold text-[#0B1F3A] mt-2">{{ $stats['resolved'] }}</p>
        </a>
        <a href="{{ route('admin.tickets.index', ['preset' => 'closed']) }}" class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-bold uppercase text-slate-500">Closed</p>
            <p class="text-2xl font-extrabold text-[#0B1F3A] mt-2">{{ $stats['closed'] }}</p>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E8ECF3] flex items-center justify-between">
            <h2 class="text-sm font-extrabold text-[#0B1F3A]">Recent Support Tickets</h2>
            <a href="{{ route('admin.tickets.index', ['preset' => 'unassigned']) }}" class="text-xs font-bold text-[#F4511E] hover:underline">View Unassigned</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-bold">Ticket #</th>
                        <th class="px-5 py-3 font-bold">Customer</th>
                        <th class="px-5 py-3 font-bold">Subject</th>
                        <th class="px-5 py-3 font-bold">Priority</th>
                        <th class="px-5 py-3 font-bold">Status</th>
                        <th class="px-5 py-3 font-bold">Assignee</th>
                        <th class="px-5 py-3 font-bold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($recent as $t)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5 font-mono text-xs font-bold text-[#0B1F3A]">{{ $t->ticket_number }}</td>
                            <td class="px-5 py-3.5 text-xs font-semibold">{{ $t->customer?->company_name ?: $t->customer?->contact_name }}</td>
                            <td class="px-5 py-3.5 font-semibold text-[#0B1F3A]">{{ $t->subject }}</td>
                            <td class="px-5 py-3.5 text-xs capitalize font-bold">{{ $t->priority }}</td>
                            <td class="px-5 py-3.5"><span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100">{{ \App\Models\SupportTicket::STATUSES[$t->status] ?? $t->status }}</span></td>
                            <td class="px-5 py-3.5 text-xs text-slate-600">{{ $t->assignee?->name ?? 'Unassigned' }}</td>
                            <td class="px-5 py-3.5 text-right"><a href="{{ route('admin.tickets.show', $t) }}" class="text-xs font-bold text-[#F4511E] hover:underline">Manage →</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-10 text-center text-sm text-slate-400">No support tickets found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
