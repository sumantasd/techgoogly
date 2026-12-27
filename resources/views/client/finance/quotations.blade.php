@extends('layouts.client')

@section('title', 'My Quotations')

@section('content')
<div class="space-y-6">
    <x-client.page-header eyebrow="Proposals & Estimates" title="My Quotations" subtitle="Review project proposals, pricing breakdowns, and submit your approval." />

    @if($quotations->isEmpty())
        <x-client.empty-state title="No quotations yet" message="When Tech Googly sends you a project proposal or estimate, it will appear here for review." />
    @else
        <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                        <tr>
                            <th class="px-4 py-3">Quotation #</th>
                            <th class="px-4 py-3">Title</th>
                            <th class="px-4 py-3">Issue Date</th>
                            <th class="px-4 py-3">Valid Until</th>
                            <th class="px-4 py-3">Total Amount</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8ECF3]">
                        @foreach($quotations as $q)
                            <tr class="hover:bg-[#F5F6FC]/50">
                                <td class="px-4 py-3 font-mono font-bold text-[#0B1F3A]">{{ $q->quotation_number }}</td>
                                <td class="px-4 py-3 font-semibold text-[#0B1F3A]">{{ $q->title }}</td>
                                <td class="px-4 py-3 text-slate-500">{{ $q->created_at?->format('d M Y') }}</td>
                                <td class="px-4 py-3 text-slate-500">{{ $q->valid_until?->format('d M Y') ?? '—' }}</td>
                                <td class="px-4 py-3 font-extrabold text-[#0B1F3A]">{{ $q->currency }} {{ number_format((float) $q->grand_total, 2) }}</td>
                                <td class="px-4 py-3"><x-client.status-badge :status="$q->status" :label="$q->statusLabel()" /></td>
                                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('client.quotations.show', $q) }}" class="px-3 py-1.5 rounded-lg bg-[#F4511E] text-white font-bold hover:bg-[#d94315]">View</a>
                                    <a href="{{ route('client.quotations.pdf', $q) }}" class="px-3 py-1.5 rounded-lg border border-[#E8ECF3] text-[#0B1F3A] font-bold hover:bg-slate-50">PDF</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        {{ $quotations->links() }}
    @endif
</div>
@endsection
