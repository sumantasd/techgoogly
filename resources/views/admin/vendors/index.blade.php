@extends('admin.layouts.app')

@section('title', 'Vendors & Suppliers')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Vendors &amp; Suppliers</h1>
            <p class="text-sm text-slate-500">Manage service providers, suppliers, payables, and vendor statements.</p>
        </div>
        @can('create', \App\Models\Vendor::class)
            <a href="{{ route('admin.vendors.create') }}" class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold">+ New Vendor</a>
        @endcan
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('admin.vendors.index') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-4 grid grid-cols-1 sm:grid-cols-4 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Code, name, company, email..." class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
        <select name="vendor_type" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            <option value="">All Types</option>
            @foreach(\App\Models\Vendor::VENDOR_TYPES as $k => $label)
                <option value="{{ $k }}" @selected(request('vendor_type') === $k)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            <option value="">All Statuses</option>
            @foreach(\App\Models\Vendor::STATUSES as $k => $label)
                <option value="{{ $k }}" @selected(request('status') === $k)>{{ $label }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold px-4 py-2 cursor-pointer">Filter</button>
            <a href="{{ route('admin.vendors.index') }}" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs font-bold text-slate-600 flex items-center">Reset</a>
        </div>
    </form>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-bold">Code</th>
                        <th class="px-5 py-3 font-bold">Vendor</th>
                        <th class="px-5 py-3 font-bold">Type</th>
                        <th class="px-5 py-3 font-bold">Contact</th>
                        <th class="px-5 py-3 font-bold">Payable Balance</th>
                        <th class="px-5 py-3 font-bold">Status</th>
                        <th class="px-5 py-3 font-bold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($vendors as $vendor)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5 font-mono text-xs font-bold text-[#0B1F3A]">{{ $vendor->vendor_code }}</td>
                            <td class="px-5 py-3.5">
                                <p class="font-bold text-[#0B1F3A]">{{ $vendor->vendor_name }}</p>
                                <p class="text-xs text-slate-400">{{ $vendor->company_name }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs">{{ $vendor->typeLabel() }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-600">{{ $vendor->email ?: '—' }} · {{ $vendor->mobile ?: '—' }}</td>
                            <td class="px-5 py-3.5 text-xs font-bold text-[#0B1F3A]">₹{{ number_format($vendor->outstandingPayable(), 2) }}</td>
                            <td class="px-5 py-3.5"><span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 capitalize">{{ $vendor->status }}</span></td>
                            <td class="px-5 py-3.5 text-right"><a href="{{ route('admin.vendors.show', $vendor) }}" class="text-xs font-bold text-[#F4511E] hover:underline">View →</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-10 text-center text-sm text-slate-400">No vendors found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($vendors->hasPages())
            <div class="px-5 py-4 border-t border-[#E8ECF3]">{{ $vendors->links() }}</div>
        @endif
    </div>
</div>
@endsection
