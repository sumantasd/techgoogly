@extends('admin.layouts.app')

@section('title', 'Refund Management')
@section('breadcrumb', 'Refund Management')

@section('content')
<div class="space-y-6">
    @if(session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-bold text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm">
        <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Refund Management</h1>
        <p class="text-xs text-slate-500 mt-1">Track gateway refunds and initiate full or partial refunds on verified payments.</p>

        @if($refundablePayments->isNotEmpty())
            <form method="POST" id="refund-form" class="grid grid-cols-1 md:grid-cols-4 gap-3 mt-5 p-4 rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3]"
                  onsubmit="this.action = '{{ url('/admin/finance/payment-gateway/refunds') }}/' + document.getElementById('refund-payment-id').value;">
                @csrf
                <select id="refund-payment-id" class="px-3 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold" required>
                    @foreach($refundablePayments as $p)
                        <option value="{{ $p->id }}">{{ $p->payment_reference }} — {{ $p->invoice?->invoice_number }} (Avail: {{ $p->currency }} {{ number_format((float) $p->amount - (float) $p->refunded_amount, 2) }})</option>
                    @endforeach
                </select>
                <input type="number" step="0.01" name="amount" placeholder="Refund amount" required class="px-3 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs">
                <input type="text" name="reason" placeholder="Reason for refund" required class="px-3 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs">
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#F4511E] text-white text-xs font-extrabold cursor-pointer">Initiate Refund</button>
            </form>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-sm">
        <table class="w-full text-left text-xs">
            <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                <tr>
                    <th class="px-4 py-3">Refund #</th>
                    <th class="px-4 py-3">Payment / Invoice</th>
                    <th class="px-4 py-3">Customer</th>
                    <th class="px-4 py-3">Gateway</th>
                    <th class="px-4 py-3">Amount</th>
                    <th class="px-4 py-3">Reason</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E8ECF3]">
                @forelse($refunds as $r)
                    <tr>
                        <td class="px-4 py-3 font-mono font-bold">{{ $r->refund_reference }}</td>
                        <td class="px-4 py-3">{{ $r->payment?->payment_reference }} / {{ $r->invoice?->invoice_number }}</td>
                        <td class="px-4 py-3">{{ $r->customer?->company_name ?: $r->customer?->contact_name }}</td>
                        <td class="px-4 py-3 uppercase font-bold">{{ $r->gateway_code }}</td>
                        <td class="px-4 py-3 font-bold">{{ $r->currency }} {{ number_format((float) $r->amount, 2) }}</td>
                        <td class="px-4 py-3">{{ $r->reason }}</td>
                        <td class="px-4 py-3 uppercase font-bold">{{ $r->status }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">No refunds recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $refunds->links() }}
</div>
@endsection
