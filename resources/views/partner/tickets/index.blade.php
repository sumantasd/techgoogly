@extends('layouts.partner')

@section('title', 'Support Tickets')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">Partner Helpdesk</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] mt-0.5">Support Tickets</h1>
            <p class="text-sm text-slate-500">Create and track support requests for your Partner account and referred clients.</p>
        </div>
        <a href="{{ route('partner.tickets.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-sm transition w-fit">
            <span>+ Create Support Ticket</span>
        </a>
    </div>

    <!-- Status Filter Tabs -->
    <div class="flex flex-wrap gap-2 text-xs font-bold">
        @foreach(['all' => 'All Tickets', 'open' => 'Open', 'in_progress' => 'In Progress', 'resolved' => 'Resolved', 'closed' => 'Closed'] as $sKey => $sLabel)
            <a href="{{ route('partner.tickets.index', $sKey !== 'all' ? ['status' => $sKey] : []) }}"
               class="px-4 py-2 rounded-xl border transition {{ ($status ?? 'all') === $sKey ? 'bg-[#0B1F3A] text-white border-[#0B1F3A]' : 'bg-white text-slate-600 border-[#E8ECF3] hover:border-[#0B1F3A]' }}">
                {{ $sLabel }}
            </a>
        @endforeach
    </div>

    @if($tickets->isEmpty())
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-12 text-center shadow-xs">
            <p class="text-sm font-bold text-[#0B1F3A]">No support tickets found</p>
            <p class="text-xs text-slate-500 mt-1">Need assistance with a customer, renewal, or project? Open a ticket.</p>
            <a href="{{ route('partner.tickets.create') }}" class="inline-flex mt-4 px-5 py-2.5 rounded-xl bg-[#F4511E] text-white text-xs font-bold">Create Ticket</a>
        </div>
    @else
        <!-- Mobile Cards -->
        <div class="md:hidden space-y-3">
            @foreach($tickets as $t)
                <a href="{{ route('partner.tickets.show', $t) }}" class="block bg-white rounded-2xl border border-[#E8ECF3] p-4 space-y-2 shadow-xs">
                    <div class="flex items-center justify-between text-[11px]">
                        <span class="font-mono font-bold text-[#0B1F3A]">{{ $t->ticket_number }}</span>
                        <span class="px-2.5 py-0.5 rounded-lg bg-[#F5F6FC] font-bold capitalize text-[#F4511E]">{{ str_replace('_', ' ', $t->status) }}</span>
                    </div>
                    <p class="font-extrabold text-sm text-[#0B1F3A]">{{ $t->subject }}</p>
                    <p class="text-xs text-slate-500">{{ \App\Models\SupportTicket::CATEGORIES[$t->category] ?? $t->category }} &bull; {{ $t->updated_at?->diffForHumans() }}</p>
                </a>
            @endforeach
        </div>

        <!-- Desktop Table -->
        <div class="hidden md:block bg-white rounded-2xl border border-[#E8ECF3] shadow-xs overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="border-b border-[#E8ECF3] bg-[#F5F6FC] text-[11px] font-extrabold uppercase tracking-wider text-slate-600">
                        <th class="px-5 py-3.5">Ticket #</th>
                        <th class="px-5 py-3.5">Subject &amp; Category</th>
                        <th class="px-5 py-3.5">Customer / Project</th>
                        <th class="px-5 py-3.5">Priority</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Updated</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3] text-xs">
                    @foreach($tickets as $t)
                        <tr class="hover:bg-[#F5F6FC]/60 transition">
                            <td class="px-5 py-3.5 font-mono font-bold text-[#0B1F3A]">
                                <a href="{{ route('partner.tickets.show', $t) }}" class="hover:text-[#F4511E]">{{ $t->ticket_number }}</a>
                            </td>
                            <td class="px-5 py-3.5">
                                <a href="{{ route('partner.tickets.show', $t) }}" class="font-bold text-[#0B1F3A] hover:text-[#F4511E]">{{ $t->subject }}</a>
                                <p class="text-slate-400 mt-0.5">{{ \App\Models\SupportTicket::CATEGORIES[$t->category] ?? $t->category }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $t->customer?->company_name ?: $t->customer?->contact_name ?: 'General Partner' }}</td>
                            <td class="px-5 py-3.5 capitalize font-bold">{{ $t->priority }}</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-1 rounded-lg bg-[#F5F6FC] font-bold capitalize">{{ str_replace('_', ' ', $t->status) }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-right text-slate-400">{{ $t->updated_at?->diffForHumans() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div>{{ $tickets->links() }}</div>
</div>
@endsection
