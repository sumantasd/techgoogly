@extends('layouts.client')

@section('title', 'My Quotations')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#0B1F3A]">My Quotations</h1>
        <p class="text-sm text-slate-500">Review proposals, download PDFs, and approve or decline quotations.</p>
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-sm">
        <table class="w-full text-left text-xs">
            <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                <tr>
                    <th class="px-4 py-3">Quotation #</th>
                    <th class="px-4 py-3">Title</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E8ECF3]">
                @forelse($quotations as $q)
                    <tr>
                        <td class="px-4 py-3 font-mono font-bold">{{ $q->quotation_number }}</td>
                        <td class="px-4 py-3 font-semibold">{{ $q->title }}</td>
                        <td class="px-4 py-3 font-bold">{{ $q->currency }} {{ number_format((float) $q->grand_total, 2) }}</td>
                        <td class="px-4 py-3 uppercase font-bold">{{ $q->status }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('client.quotations.show', $q) }}" class="text-[#F4511E] font-bold hover:underline">Review</a>
                            <a href="{{ route('client.quotations.pdf', $q) }}" class="text-[#0B1F3A] font-bold hover:underline">PDF</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">No quotations available.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
