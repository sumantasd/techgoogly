@extends('admin.layouts.app')

@section('title', 'Partner Payout Management')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Partner Payout Management</h1>
            <p class="text-sm text-slate-500">Settle approved partner commissions with full or partial payouts.</p>
        </div>
        <a href="{{ route('admin.commissions.dashboard') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold">← Commission Dashboard</a>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            @foreach($errors->all() as $err)<p>{{ $err }}</p>@endforeach
        </div>
    @endif

    <form method="GET" action="{{ route('admin.commissions.payouts') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-4 flex flex-wrap gap-3 items-center">
        <select name="partner_id" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm min-w-[240px]">
            <option value="">All Partners</option>
            @foreach($partners as $p)
                <option value="{{ $p->id }}" @selected((string) $selectedPartnerId === (string) $p->id)>{{ $p->company_name }} ({{ $p->partner_code }})</option>
            @endforeach
        </select>
        <button type="submit" class="px-5 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold cursor-pointer">Filter Partner</button>
    </form>

    @if(auth()->user()->isAdmin() && $unpaidCommissions->isNotEmpty())
        <form method="POST" action="{{ route('admin.commissions.payouts.store') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4">
            @csrf
            <input type="hidden" name="idempotency_key" value="{{ (string) \Illuminate\Support\Str::uuid() }}">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Record Full or Partial Payout</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <div>
                    <label class="block text-xs font-bold mb-1">Partner *</label>
                    <select name="partner_id" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                        @foreach($unpaidCommissions->pluck('partner')->unique('id') as $p)
                            <option value="{{ $p->id }}" @selected((string) $selectedPartnerId === (string) $p->id)>{{ $p->company_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div><label class="block text-xs font-bold mb-1">Payout Amount (Blank = Full)</label><input type="number" step="0.01" min="0.01" name="amount" placeholder="Full selected balance" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs"></div>
                <div>
                    <label class="block text-xs font-bold mb-1">Method *</label>
                    <select name="payment_method" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                        @foreach(\App\Models\Expense::PAYMENT_METHODS as $k => $label)
                            <option value="{{ $k }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div><label class="block text-xs font-bold mb-1">Reference #</label><input type="text" name="payment_reference" placeholder="UTR / Ref #" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs"></div>
                <div><label class="block text-xs font-bold mb-1">Payout Date *</label><input type="date" name="payout_date" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs"></div>
            </div>

            <div class="space-y-2 pt-2">
                <p class="text-xs font-bold text-slate-500 uppercase">Select Approved Unpaid Commissions:</p>
                @foreach($unpaidCommissions as $com)
                    <label class="flex items-center justify-between p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] text-xs cursor-pointer">
                        <span class="flex items-center gap-2.5">
                            <input type="checkbox" name="commission_ids[]" value="{{ $com->id }}" class="rounded text-[#F4511E]">
                            <span class="font-mono font-bold text-[#0B1F3A]">{{ $com->commission_code }}</span>
                            <span class="text-slate-500">{{ $com->partner?->company_name }} · {{ $com->project?->project_code ?? 'Direct' }}</span>
                        </span>
                        <span class="font-extrabold text-[#F4511E]">Unpaid: ₹{{ number_format((float) $com->balance_amount, 2) }}</span>
                    </label>
                @endforeach
            </div>

            <div class="flex justify-end"><button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] text-white text-xs font-bold cursor-pointer">Record Payout</button></div>
        </form>
    @endif

    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E8ECF3]"><h2 class="text-sm font-extrabold text-[#0B1F3A]">Payout History</h2></div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-bold">Payout #</th>
                        <th class="px-5 py-3 font-bold">Partner</th>
                        <th class="px-5 py-3 font-bold">Date</th>
                        <th class="px-5 py-3 font-bold">Method / Ref</th>
                        <th class="px-5 py-3 font-bold">Amount</th>
                        <th class="px-5 py-3 font-bold text-right">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($payoutHistory as $pay)
                        <tr>
                            <td class="px-5 py-3 font-mono text-xs font-bold text-[#0B1F3A]">{{ $pay->payout_code }}</td>
                            <td class="px-5 py-3 text-xs font-semibold">{{ $pay->partner?->company_name }}</td>
                            <td class="px-5 py-3 text-xs">{{ $pay->payout_date?->format('d M Y') }}</td>
                            <td class="px-5 py-3 text-xs text-slate-600">{{ $pay->payment_method }} · {{ $pay->payment_reference ?: '—' }}</td>
                            <td class="px-5 py-3 text-xs font-extrabold text-emerald-700">₹{{ number_format((float) $pay->amount, 2) }}</td>
                            <td class="px-5 py-3 text-right"><a href="{{ route('admin.commissions.payouts.show', $pay) }}" class="text-xs font-bold text-[#F4511E] hover:underline">View →</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center text-sm text-slate-400">No payouts recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payoutHistory->hasPages())
            <div class="px-5 py-4 border-t border-[#E8ECF3]">{{ $payoutHistory->links() }}</div>
        @endif
    </div>
</div>
@endsection
