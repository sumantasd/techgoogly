@extends('layouts.partner')

@section('title', $ticket->ticket_number . ' — ' . $ticket->subject)

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('partner.tickets.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to Support Tickets</a>
            <div class="flex flex-wrap items-center gap-2.5 mt-1">
                <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg bg-white border border-[#E8ECF3] text-[#0B1F3A]">{{ $ticket->ticket_number }}</span>
                <span class="px-2.5 py-1 rounded-lg text-xs font-bold capitalize bg-[#0B1F3A] text-white">{{ str_replace('_', ' ', $ticket->status) }}</span>
                <span class="px-2.5 py-1 rounded-lg text-xs font-bold capitalize bg-amber-50 text-amber-700">{{ $ticket->priority }}</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-[#0B1F3A] mt-2">{{ $ticket->subject }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                {{ \App\Models\SupportTicket::CATEGORIES[$ticket->category] ?? $ticket->category }}
                @if($ticket->customer) &bull; {{ $ticket->customer->company_name ?: $ticket->customer->contact_name }} @endif
                @if($ticket->project) &bull; {{ $ticket->project->project_code }} @endif
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <!-- Conversation Thread -->
    <div class="space-y-4">
        @foreach($ticket->publicMessages as $msg)
            @php $isSelf = (int) $msg->sender_user_id === (int) auth()->id(); @endphp
            <div class="rounded-2xl border p-5 shadow-xs space-y-2 {{ $isSelf ? 'bg-white border-[#E8ECF3]' : 'bg-[#0B1F3A]/[0.03] border-[#0B1F3A]/15' }}">
                <div class="flex items-center justify-between text-xs">
                    <div class="flex items-center gap-2">
                        <span class="w-7 h-7 rounded-full {{ $isSelf ? 'bg-[#F4511E]' : 'bg-[#0B1F3A]' }} text-white font-bold flex items-center justify-center uppercase">
                            {{ substr((string) ($msg->sender?->name ?? 'S'), 0, 1) }}
                        </span>
                        <span class="font-extrabold text-[#0B1F3A]">{{ $msg->sender?->name ?? 'Tech Googly Support' }}</span>
                    </div>
                    <span class="text-slate-400">{{ $msg->created_at?->format('d M Y, h:i A') }}</span>
                </div>
                <div class="text-sm text-[#172B45] whitespace-pre-line leading-relaxed">{{ $msg->message }}</div>
                @if($msg->attachments->isNotEmpty())
                    <div class="flex flex-wrap gap-2 pt-2">
                        @foreach($msg->attachments as $att)
                            <a href="{{ route('partner.tickets.attachments.download', $att) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] text-xs font-bold text-[#0B1F3A] hover:border-[#F4511E]">
                                <span>📎 {{ $att->original_name }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <!-- Reply Form -->
    @if(!in_array($ticket->status, ['closed'], true))
        <form method="POST" action="{{ route('partner.tickets.reply', $ticket) }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4">
            @csrf
            <h2 class="text-sm font-extrabold text-[#0B1F3A]">Post a Reply</h2>
            <textarea name="message" rows="4" required placeholder="Write your reply..." class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#0B1F3A] focus:outline-none"></textarea>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <input type="file" name="attachments[]" multiple class="text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#F5F6FC] file:text-[#0B1F3A]">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold cursor-pointer transition">Send Reply</button>
            </div>
        </form>
    @endif
</div>
@endsection
