@extends('admin.layouts.app')

@section('title', 'Quotations')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Quotations</h1>
            <p class="text-sm text-slate-500">Create proposals, send via Zoho CPaaS, track customer approval, and convert to invoices.</p>
        </div>
        @if(auth()->user()->hasPermission('quotations.create'))
            <a href="{{ route('admin.quotations.create') }}" class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-sm">+ New Quotation</a>
        @endif
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <form method="GET" class="bg-white rounded-2xl border border-[#E8ECF3] p-4 grid grid-cols-1 sm:grid-cols-3 gap-3 shadow-sm">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search number, title, customer..." class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
        <select name="status" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs bg-white">
            <option value="">All Statuses</option>
            @foreach(['draft','sent','viewed','accepted','rejected','expired','converted'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">Filter</button>
            <a href="{{ route('admin.quotations.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] text-xs font-bold text-slate-600">Reset</a>
        </div>
    </form>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                    <tr>
                        <th class="px-4 py-3">Quotation</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Grand Total</th>
                        <th class="px-4 py-3">Valid Until</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($quotations as $q)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3">
                                <div class="font-mono text-[11px] text-slate-400">{{ $q->quotation_number }}</div>
                                <div class="font-bold text-[#0B1F3A]">{{ $q->title }}</div>
                            </td>
                            <td class="px-4 py-3">{{ $q->customer->company_name ?? $q->customer->contact_name ?? '—' }}</td>
                            <td class="px-4 py-3 font-bold text-[#0B1F3A]">{{ $q->currency }} {{ number_format((float) $q->grand_total, 2) }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $q->valid_until?->format('d M Y') ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-slate-100 text-[#0B1F3A]">{{ $q->status }}</span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('admin.quotations.show', $q) }}" class="text-[#F4511E] font-bold hover:underline">View</a>
                                <a href="{{ route('admin.quotations.pdf', $q) }}" class="text-[#0B1F3A] font-bold hover:underline">PDF</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">No quotations created yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($quotations->hasPages())
            <div class="p-4 border-t border-[#E8ECF3]">{{ $quotations->links() }}</div>
        @endif
    </div>
</div>
@endsection
