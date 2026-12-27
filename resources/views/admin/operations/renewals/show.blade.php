@extends('admin.layouts.app')
@section('title', $renewal->renewal_number)
@section('content')
@php
    $svcName = $renewal->renewable?->domain_name ?? $renewal->renewable?->service_name ?? $renewal->renewable?->integration_name ?? $renewal->renewable?->title ?? 'Service';
@endphp
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 border border-[#E8ECF3] shadow-xs">
        <div>
            <div class="text-xs font-mono text-[#F4511E] font-bold">{{ $renewal->renewal_number }} &bull; {{ strtoupper($renewal->payment_status) }}</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">{{ $svcName }}</h1>
            <p class="text-xs text-slate-500">{{ $renewal->customer?->company_name ?: $renewal->customer?->contact_name }} &bull; Period: {{ $renewal->period_start_date?->format('d M Y') }} – {{ $renewal->period_end_date?->format('d M Y') }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.renewals.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] text-xs font-bold text-[#0B1F3A]">Back</a>
            @if(!$renewal->invoice)
                <form method="POST" action="{{ route('admin.renewals.generate-invoice', $renewal) }}">@csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#F4511E] text-white text-xs font-bold cursor-pointer">Generate Invoice</button>
                </form>
            @else
                <a href="{{ route('admin.invoices.show', $renewal->invoice) }}" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold">View Invoice {{ $renewal->invoice->invoice_number }}</a>
            @endif
            @if(!$renewal->reminders_stopped_at)
                <form method="POST" action="{{ route('admin.renewals.mark-renewed', $renewal) }}">@csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold cursor-pointer">Mark Renewed</button>
                </form>
                <form method="POST" action="{{ route('admin.renewals.waive', $renewal) }}">@csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-slate-200 text-[#0B1F3A] text-xs font-bold cursor-pointer">Waive</button>
                </form>
                <form method="POST" action="{{ route('admin.renewals.cancel', $renewal) }}">@csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 text-white text-xs font-bold cursor-pointer">Cancel</button>
                </form>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-semibold text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs shadow-xs">
        <div><span class="text-slate-400">Due Date:</span> <strong class="text-[#F4511E]">{{ $renewal->due_date?->format('d M Y') }}</strong></div>
        <div><span class="text-slate-400">Amount:</span> <strong class="font-mono text-[#0B1F3A]">{{ $renewal->currency }} {{ number_format((float)$renewal->amount, 2) }}</strong></div>
        <div><span class="text-slate-400">Reminders:</span> <strong class="text-[#0B1F3A]">{{ $renewal->reminders_stopped_at ? 'Stopped (' . $renewal->stop_reason . ')' : 'Active' }}</strong></div>
    </div>

    <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 shadow-xs space-y-4">
        <h2 class="text-base font-extrabold text-[#0B1F3A]">Reminder History</h2>
        <table class="w-full text-left text-xs border-collapse">
            <thead>
                <tr class="border-b border-[#E8ECF3] text-slate-400 uppercase font-mono">
                    <th class="py-2">Stage</th>
                    <th class="py-2">Scheduled Date</th>
                    <th class="py-2">Recipient</th>
                    <th class="py-2">EmailLog Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E8ECF3]">
                @forelse($renewal->reminderLogs as $rl)
                    <tr>
                        <td class="py-2.5 font-mono font-bold text-[#F4511E]">{{ $rl->stage_key }}</td>
                        <td class="py-2.5">{{ $rl->scheduled_for_date?->format('d M Y') }}</td>
                        <td class="py-2.5">{{ $rl->sent_to_email }}</td>
                        <td class="py-2.5 font-bold uppercase">{{ $rl->emailLog?->status ?? $rl->status }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-4 text-center text-slate-400">No reminders sent for this renewal period yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
