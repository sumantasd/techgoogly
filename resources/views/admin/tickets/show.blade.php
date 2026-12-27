@extends('admin.layouts.app')

@section('title', $ticket->ticket_number . ' — ' . $ticket->subject)

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.tickets.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to Support Tickets</a>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">{{ $ticket->subject }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                <span class="font-mono font-bold text-[#0B1F3A]">{{ $ticket->ticket_number }}</span>
                · {{ $ticket->customer?->company_name ?: $ticket->customer?->contact_name }}
                · {{ \App\Models\SupportTicket::CATEGORIES[$ticket->category] ?? $ticket->category }}
            </p>
        </div>
        <span class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">
            {{ \App\Models\SupportTicket::STATUSES[$ticket->status] ?? $ticket->status }}
        </span>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            @foreach($errors->all() as $err)<p>{{ $err }}</p>@endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Conversation & Reply -->
        <div class="lg:col-span-2 space-y-4">
            @foreach($ticket->messages as $msg)
                @php
                    $isInternal = (bool) $msg->is_internal_note;
                    $isCustomer = $msg->sender_type === 'customer';
                @endphp
                <div class="rounded-2xl border p-5 {{ $isInternal ? 'bg-amber-50/70 border-amber-300' : ($isCustomer ? 'bg-white border-[#E8ECF3]' : 'bg-blue-50/40 border-blue-200') }}">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-extrabold text-[#0B1F3A]">{{ $msg->sender?->name ?? 'System' }}</span>
                            @if($isInternal)
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase bg-amber-600 text-white">Internal Staff Note (Hidden from Customer)</span>
                            @elseif($isCustomer)
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase bg-slate-100 text-slate-600">Customer</span>
                            @else
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase bg-[#0B1F3A] text-white">Staff Reply</span>
                            @endif
                        </div>
                        <span class="text-[11px] text-slate-400">{{ $msg->created_at?->format('d M Y, h:i A') }}</span>
                    </div>
                    <p class="text-sm text-slate-700 whitespace-pre-line">{{ $msg->message }}</p>

                    @if($msg->attachments->isNotEmpty())
                        <div class="mt-3 pt-3 border-t border-[#E8ECF3] flex flex-wrap gap-2">
                            @foreach($msg->attachments as $att)
                                <a href="{{ route('admin.tickets.attachments.download', $att) }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold text-[#0B1F3A]">
                                    📎 {{ $att->original_name }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach

            <!-- Reply / Internal Note Form -->
            @can('reply', $ticket)
                <form method="POST" action="{{ route('admin.tickets.reply', $ticket) }}" enctype="multipart/form-data"
                      class="bg-white rounded-2xl border border-[#E8ECF3] p-5 space-y-4">
                    @csrf
                    <h2 class="text-sm font-extrabold text-[#0B1F3A]">Reply or Add Internal Note</h2>
                    <textarea name="message" rows="4" required placeholder="Write a response to the customer or an internal staff note..."
                              class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#F4511E] focus:outline-none"></textarea>
                    <label class="inline-flex items-center gap-2 text-xs font-bold text-amber-800 cursor-pointer">
                        <input type="checkbox" name="is_internal_note" value="1" class="rounded text-amber-600">
                        Internal Note only (hidden from customer &amp; no customer email sent)
                    </label>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <input type="file" name="attachments[]" multiple accept=".pdf,.jpg,.jpeg,.png,.webp,.txt,.zip,.doc,.docx"
                               class="text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-[#0B1F3A]">
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold cursor-pointer">
                            Post Message
                        </button>
                    </div>
                </form>
            @endcan

            <!-- Ticket History -->
            <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 space-y-3">
                <h2 class="text-sm font-extrabold text-[#0B1F3A]">Ticket Activity History</h2>
                <div class="space-y-2">
                    @foreach($ticket->histories->sortByDesc('id') as $h)
                        <div class="rounded-xl border border-[#E8ECF3] px-4 py-2.5 text-xs flex items-center justify-between gap-3">
                            <div>
                                <span class="font-bold text-[#0B1F3A] capitalize">{{ str_replace('_', ' ', $h->action) }}</span>
                                <span class="text-slate-500"> · {{ $h->actor?->name ?? 'System' }}{{ $h->note ? ' — ' . $h->note : '' }}</span>
                            </div>
                            <span class="text-slate-400 shrink-0">{{ $h->created_at?->format('d M Y, h:i A') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right Sidebar: Assignment & Status -->
        <div class="space-y-4">
            @can('assign', $ticket)
                <form method="POST" action="{{ route('admin.tickets.assign', $ticket) }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-5 space-y-3">
                    @csrf
                    <h2 class="text-sm font-extrabold text-[#0B1F3A]">Staff Assignment</h2>
                    <select name="assigned_to_user_id" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                        <option value="">Unassigned</option>
                        @foreach($staff as $s)
                            <option value="{{ $s->id }}" @selected((int) $ticket->assigned_to_user_id === (int) $s->id)>{{ $s->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="w-full py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold cursor-pointer">Update Assignment</button>
                </form>
            @endcan

            <form method="POST" action="{{ route('admin.tickets.status', $ticket) }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-5 space-y-3">
                @csrf
                <h2 class="text-sm font-extrabold text-[#0B1F3A]">Update Status</h2>
                <select name="status" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                    @foreach(\App\Models\SupportTicket::STATUSES as $k => $label)
                        <option value="{{ $k }}" @selected($ticket->status === $k)>{{ $label }}</option>
                    @endforeach
                </select>
                <input type="text" name="note" placeholder="Optional status note..." class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                <button type="submit" class="w-full py-2 rounded-xl bg-[#F4511E] text-white text-xs font-bold cursor-pointer">Update Status</button>
            </form>

            <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 space-y-2 text-xs">
                <h2 class="text-sm font-extrabold text-[#0B1F3A]">Customer &amp; SLA Info</h2>
                <div><p class="text-slate-400 font-bold">Customer</p><p class="font-semibold text-[#0B1F3A]">{{ $ticket->customer?->company_name ?: $ticket->customer?->contact_name }}</p></div>
                <div><p class="text-slate-400 font-bold">Priority</p><p class="font-semibold capitalize text-[#0B1F3A]">{{ $ticket->priority }}</p></div>
                <div><p class="text-slate-400 font-bold">First Response</p><p class="font-semibold text-[#0B1F3A]">{{ $ticket->first_response_at?->format('d M Y, h:i A') ?? 'Pending' }}</p></div>
                <div><p class="text-slate-400 font-bold">Last Response</p><p class="font-semibold text-[#0B1F3A]">{{ $ticket->last_response_at?->format('d M Y, h:i A') ?? '—' }}</p></div>
            </div>
        </div>
    </div>
</div>
@endsection
