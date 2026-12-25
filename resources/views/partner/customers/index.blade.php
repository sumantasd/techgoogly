@extends('layouts.partner')

@section('title', 'My Customers')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">My Customers</h1>
            <p class="text-sm text-slate-500">Customers explicitly assigned to your Partner account.</p>
        </div>
        <a href="{{ route('partner.customers.create') }}" class="px-5 py-2.5 rounded-full bg-[#F4511E] text-white text-xs font-bold">+ Submit Customer</a>
    </div>

    <form method="GET" action="{{ route('partner.customers.index') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-4 flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search code, company, contact, email..." class="flex-1 rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
        <button type="submit" class="px-5 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">Search</button>
    </form>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] shadow-sm overflow-x-auto">
        @if($customers->isEmpty())
            <div class="p-10 text-center text-sm text-slate-500">No assigned customers found.</div>
        @else
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#E8ECF3] bg-[#F5F6FC] text-[11px] font-extrabold uppercase tracking-wider text-slate-600">
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Projects</th>
                        <th class="px-4 py-3">Approval</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3] text-sm">
                    @foreach($customers as $c)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="text-[11px] font-mono text-slate-400">{{ $c->customer_code }}</div>
                                <div class="font-bold text-[#0B1F3A]">{{ $c->company_name ?: $c->contact_name }}</div>
                                <div class="text-xs text-slate-500">{{ $c->contact_name }} &bull; {{ $c->email }}</div>
                            </td>
                            <td class="px-4 py-3 font-bold text-[#0B1F3A]">{{ $c->projects_count }}</td>
                            <td class="px-4 py-3 text-xs font-bold">{{ $c->approval_status }}</td>
                            <td class="px-4 py-3 text-xs font-bold">{{ $c->status }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('partner.customers.show', $c) }}" class="px-3 py-1.5 rounded-lg bg-[#0B1F3A] text-white text-xs font-bold hover:bg-[#F4511E]">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div>{{ $customers->links() }}</div>
</div>
@endsection
