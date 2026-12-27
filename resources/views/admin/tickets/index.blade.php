@extends('admin.layouts.app')

@section('title', 'Support Tickets')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Support Tickets</h1>
            <p class="text-sm text-slate-500">Manage customer inquiries, staff assignments, and ticket resolutions.</p>
        </div>
        <a href="{{ route('admin.tickets.dashboard') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">← Support Dashboard</a>
    </div>

    <!-- Quick Presets -->
    <div class="flex flex-wrap gap-2">
        @foreach(['' => 'All', 'open' => 'Open Tickets', 'unassigned' => 'Unassigned Tickets', 'my_assigned' => 'My Assigned', 'waiting_for_customer' => 'Waiting for Customer', 'resolved' => 'Resolved', 'closed' => 'Closed'] as $presetKey => $presetLabel)
            <a href="{{ route('admin.tickets.index', $presetKey ? ['preset' => $presetKey] : []) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-bold border transition {{ request('preset', '') === $presetKey ? 'bg-[#0B1F3A] text-white border-[#0B1F3A]' : 'bg-white text-slate-600 border-[#E8ECF3] hover:border-slate-300' }}">
                {{ $presetLabel }}
            </a>
        @endforeach
    </div>

    <!-- Filters -->
    <form method="GET" action="{{ route('admin.tickets.index') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Ticket # or subject..." class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
        <select name="status" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            <option value="">All Statuses</option>
            @foreach(\App\Models\SupportTicket::STATUSES as $k => $label)
                <option value="{{ $k }}" @selected(request('status') === $k)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="priority" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            <option value="">All Priorities</option>
            @foreach(\App\Models\SupportTicket::PRIORITIES as $k => $label)
                <option value="{{ $k }}" @selected(request('priority') === $k)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="category" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            <option value="">All Categories</option>
            @foreach(\App\Models\SupportTicket::CATEGORIES as $k => $label)
                <option value="{{ $k }}" @selected(request('category') === $k)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="assignee_id" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            <option value="">All Staff</option>
            @foreach($staff as $s)
                <option value="{{ $s->id }}" @selected((string) request('assignee_id') === (string) $s->id)>{{ $s->name }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold px-4 py-2 cursor-pointer">Filter</button>
            <a href="{{ route('admin.tickets.index') }}" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs font-bold text-slate-600 flex items-center">Reset</a>
        </div>
    </form>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-bold">Ticket #</th>
                        <th class="px-5 py-3 font-bold">Customer</th>
                        <th class="px-5 py-3 font-bold">Subject</th>
                        <th class="px-5 py-3 font-bold">Priority</th>
                        <th class="px-5 py-3 font-bold">Status</th>
                        <th class="px-5 py-3 font-bold">Assigned To</th>
                        <th class="px-5 py-3 font-bold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($tickets as $ticket)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5 font-mono text-xs font-bold text-[#0B1F3A]">
                                {{ $ticket->ticket_number }}
                                @if($ticket->staff_unread)
                                    <span class="ml-1 inline-block w-2 h-2 rounded-full bg-[#F4511E]" title="Unread"></span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-xs font-semibold">{{ $ticket->customer?->company_name ?: $ticket->customer?->contact_name }}</td>
                            <td class="px-5 py-3.5 font-semibold text-[#0B1F3A]">{{ $ticket->subject }}</td>
                            <td class="px-5 py-3.5 text-xs capitalize font-bold">{{ $ticket->priority }}</td>
                            <td class="px-5 py-3.5"><span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100">{{ \App\Models\SupportTicket::STATUSES[$ticket->status] ?? $ticket->status }}</span></td>
                            <td class="px-5 py-3.5 text-xs text-slate-600">{{ $ticket->assignee?->name ?? 'Unassigned' }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('admin.tickets.show', $ticket) }}" class="px-3 py-1.5 rounded-lg bg-[#F4511E]/10 text-[#F4511E] text-xs font-bold hover:bg-[#F4511E] hover:text-white transition">Open</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-10 text-center text-sm text-slate-400">No support tickets match the selected filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($tickets->hasPages())
            <div class="px-5 py-4 border-t border-[#E8ECF3]">{{ $tickets->links() }}</div>
        @endif
    </div>
</div>
@endsection
