@extends('admin.layouts.app')

@section('title', 'Partner Commissions')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Partner Commissions</h1>
            <p class="text-sm text-slate-500">Filter, review, approve, or reject partner commissions.</p>
        </div>
        @if(auth()->user()->hasPermission('commissions.configure') || auth()->user()->isAdmin())
            <a href="{{ route('admin.commissions.create') }}" class="px-5 py-2.5 rounded-xl bg-[#F4511E] text-white text-xs font-bold">+ Generate Commission</a>
        @endif
    </div>

    <form method="GET" action="{{ route('admin.commissions.index') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-4 grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        <select name="partner_id" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            <option value="">All Partners</option>
            @foreach($partners as $p)
                <option value="{{ $p->id }}" @selected((string) request('partner_id') === (string) $p->id)>{{ $p->company_name }} ({{ $p->partner_code }})</option>
            @endforeach
        </select>
        <select name="project_id" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            <option value="">All Projects</option>
            @foreach($projects as $pr)
                <option value="{{ $pr->id }}" @selected((string) request('project_id') === (string) $pr->id)>{{ $pr->project_code }} — {{ $pr->title }}</option>
            @endforeach
        </select>
        <select name="invoice_id" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            <option value="">All Invoices</option>
            @foreach($invoices as $inv)
                <option value="{{ $inv->id }}" @selected((string) request('invoice_id') === (string) $inv->id)>{{ $inv->invoice_number }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            <option value="">All Statuses</option>
            @foreach(\App\Models\PartnerCommission::STATUSES as $k => $label)
                <option value="{{ $k }}" @selected(request('status') === $k)>{{ $label }}</option>
            @endforeach
        </select>
        <input type="date" name="from_date" value="{{ request('from_date') }}" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
        <div class="flex gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold px-4 py-2 cursor-pointer">Filter</button>
            <a href="{{ route('admin.commissions.index') }}" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs font-bold text-slate-600 flex items-center">Reset</a>
        </div>
    </form>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-bold">Code</th>
                        <th class="px-5 py-3 font-bold">Partner</th>
                        <th class="px-5 py-3 font-bold">Project / Invoice</th>
                        <th class="px-5 py-3 font-bold">Commission</th>
                        <th class="px-5 py-3 font-bold">Balance</th>
                        <th class="px-5 py-3 font-bold">Status</th>
                        <th class="px-5 py-3 font-bold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($commissions as $com)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3 font-mono text-xs font-bold text-[#0B1F3A]">{{ $com->commission_code }}</td>
                            <td class="px-5 py-3 text-xs font-semibold">{{ $com->partner?->company_name }}</td>
                            <td class="px-5 py-3 text-xs text-slate-600">{{ $com->project?->project_code ?? '—' }} · {{ $com->invoice?->invoice_number ?? '—' }}</td>
                            <td class="px-5 py-3 text-xs font-bold">₹{{ number_format((float) $com->commission_amount, 2) }}</td>
                            <td class="px-5 py-3 text-xs font-bold text-[#F4511E]">₹{{ number_format((float) $com->balance_amount, 2) }}</td>
                            <td class="px-5 py-3"><span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 capitalize">{{ $com->status }}</span></td>
                            <td class="px-5 py-3 text-right"><a href="{{ route('admin.commissions.show', $com) }}" class="text-xs font-bold text-[#F4511E] hover:underline">Manage →</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-10 text-center text-sm text-slate-400">No commissions found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($commissions->hasPages())
            <div class="px-5 py-4 border-t border-[#E8ECF3]">{{ $commissions->links() }}</div>
        @endif
    </div>
</div>
@endsection
