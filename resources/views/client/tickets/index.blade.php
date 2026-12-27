@extends('layouts.client')

@section('title', 'Support Tickets')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Support Tickets</h1>
            <p class="text-sm text-slate-500 mt-0.5">Raise technical, billing, or project requests and track responses from our team.</p>
        </div>
        <a href="{{ route('client.tickets.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-sm transition">
            + Create New Ticket
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-medium">{{ session('success') }}</div>
    @endif

    <!-- Filters -->
    <form method="GET" action="{{ route('client.tickets.index') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-4 grid grid-cols-1 sm:grid-cols-4 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search ticket # or subject..."
               class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
        <select name="status" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            <option value="">All Statuses</option>
            @foreach(\App\Models\SupportTicket::STATUSES as $k => $label)
                <option value="{{ $k }}" @selected(request('status') === $k)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="category" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            <option value="">All Categories</option>
            @foreach(\App\Models\SupportTicket::CATEGORIES as $k => $label)
                <option value="{{ $k }}" @selected(request('category') === $k)>{{ $label }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold px-4 py-2 cursor-pointer">Filter</button>
            <a href="{{ route('client.tickets.index') }}" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs font-bold text-slate-600 flex items-center">Reset</a>
        </div>
    </form>

    <!-- Ticket List -->
    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-bold">Ticket #</th>
                        <th class="px-5 py-3 font-bold">Subject</th>
                        <th class="px-5 py-3 font-bold">Category</th>
                        <th class="px-5 py-3 font-bold">Priority</th>
                        <th class="px-5 py-3 font-bold">Status</th>
                        <th class="px-5 py-3 font-bold">Last Updated</th>
                        <th class="px-5 py-3 font-bold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($tickets as $ticket)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5 font-mono text-xs font-bold text-[#0B1F3A]">
                                {{ $ticket->ticket_number }}
                                @if($ticket->customer_unread)
                                    <span class="ml-1 inline-block w-2 h-2 rounded-full bg-[#F4511E]" title="New reply"></span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 font-semibold text-[#0B1F3A]">{{ $ticket->subject }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-600">{{ \App\Models\SupportTicket::CATEGORIES[$ticket->category] ?? $ticket->category }}</td>
                            <td class="px-5 py-3.5 text-xs font-bold capitalize">{{ $ticket->priority }}</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 text-[#0B1F3A]">
                                    {{ \App\Models\SupportTicket::STATUSES[$ticket->status] ?? $ticket->status }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-500">{{ $ticket->updated_at?->format('d M Y, h:i A') }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('client.tickets.show', $ticket) }}" class="text-xs font-bold text-[#F4511E] hover:underline">View →</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-sm text-slate-400">
                                No support tickets yet. Need help? <a href="{{ route('client.tickets.create') }}" class="text-[#F4511E] font-bold hover:underline">Create your first ticket</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($tickets->hasPages())
            <div class="px-5 py-4 border-t border-[#E8ECF3]">
                {{ $tickets->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
