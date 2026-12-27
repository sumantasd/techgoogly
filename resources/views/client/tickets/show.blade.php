@extends('layouts.client')

@section('title', $ticket->ticket_number . ' — ' . $ticket->subject)

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('client.tickets.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to Support Tickets</a>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">{{ $ticket->subject }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                <span class="font-mono font-bold text-[#0B1F3A]">{{ $ticket->ticket_number }}</span>
                · {{ \App\Models\SupportTicket::CATEGORIES[$ticket->category] ?? $ticket->category }}
                · Priority: <span class="capitalize font-semibold">{{ $ticket->priority }}</span>
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">
                {{ \App\Models\SupportTicket::STATUSES[$ticket->status] ?? $ticket->status }}
            </span>
            @if(in_array($ticket->status, ['resolved', 'closed'], true))
                <form method="POST" action="{{ route('client.tickets.reopen', $ticket) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#F4511E] text-white text-xs font-bold cursor-pointer">
                        Reopen Ticket
                    </button>
                </form>
            @endif
        </div>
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
        <!-- Conversation Thread -->
        <div class="lg:col-span-2 space-y-4">
            @foreach($ticket->publicMessages as $msg)
                @php $isCustomer = $msg->sender_type === 'customer'; @endphp
                <div class="rounded-2xl border p-5 {{ $isCustomer ? 'bg-white border-[#E8ECF3]' : 'bg-blue-50/40 border-blue-200' }}">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-extrabold text-[#0B1F3A]">{{ $msg->sender?->name ?? ($isCustomer ? 'You' : 'Tech Googly Support') }}</span>
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase {{ $isCustomer ? 'bg-slate-100 text-slate-600' : 'bg-[#0B1F3A] text-white' }}">
                                {{ $isCustomer ? 'Customer' : 'Support Team' }}
                            </span>
                        </div>
                        <span class="text-[11px] text-slate-400">{{ $msg->created_at?->format('d M Y, h:i A') }}</span>
                    </div>
                    <p class="text-sm text-slate-700 whitespace-pre-line">{{ $msg->message }}</p>

                    @if($msg->attachments->where('is_internal', false)->isNotEmpty())
                        <div class="mt-3 pt-3 border-t border-[#E8ECF3] flex flex-wrap gap-2">
                            @foreach($msg->attachments->where('is_internal', false) as $att)
                                <a href="{{ route('client.tickets.attachments.download', $att) }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold text-[#0B1F3A]">
                                    📎 {{ $att->original_name }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach

            <!-- Reply Form -->
            @if($ticket->status !== 'closed')
                <form method="POST" action="{{ route('client.tickets.reply', $ticket) }}" enctype="multipart/form-data"
                      class="bg-white rounded-2xl border border-[#E8ECF3] p-5 space-y-4">
                    @csrf
                    <h2 class="text-sm font-extrabold text-[#0B1F3A]">Post a Reply</h2>
                    <textarea name="message" rows="4" required placeholder="Type your reply..."
                              class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#F4511E] focus:outline-none"></textarea>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <input type="file" name="attachments[]" multiple accept=".pdf,.jpg,.jpeg,.png,.webp,.txt,.zip,.doc,.docx"
                               class="text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-[#0B1F3A]">
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold cursor-pointer">
                            Send Reply
                        </button>
                    </div>
                </form>
            @else
                <div class="rounded-2xl bg-slate-100 border border-[#E8ECF3] p-4 text-xs text-slate-600">
                    This ticket is closed. Click <strong>Reopen Ticket</strong> above if you need further assistance.
                </div>
            @endif
        </div>

        <!-- Ticket Metadata -->
        <div class="space-y-4">
            <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 space-y-3 text-xs">
                <h2 class="text-sm font-extrabold text-[#0B1F3A]">Ticket Details</h2>
                <div><p class="text-slate-400 font-bold">Assigned To</p><p class="font-semibold text-[#0B1F3A]">{{ $ticket->assignee?->name ?? 'Support Queue' }}</p></div>
                @if($ticket->project)
                    <div><p class="text-slate-400 font-bold">Linked Project</p><p class="font-semibold text-[#0B1F3A]">{{ $ticket->project->project_code }} — {{ $ticket->project->title }}</p></div>
                @endif
                @if($ticket->invoice)
                    <div><p class="text-slate-400 font-bold">Linked Invoice</p><p class="font-semibold text-[#0B1F3A]">{{ $ticket->invoice->invoice_number }}</p></div>
                @endif
                <div><p class="text-slate-400 font-bold">Created</p><p class="font-semibold text-[#0B1F3A]">{{ $ticket->created_at?->format('d M Y, h:i A') }}</p></div>
                @if($ticket->resolved_at)
                    <div><p class="text-slate-400 font-bold">Resolved At</p><p class="font-semibold text-emerald-700">{{ $ticket->resolved_at->format('d M Y, h:i A') }}</p></div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
