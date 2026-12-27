@extends('admin.layouts.app')

@section('title', $vendor->vendor_name)

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.vendors.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to Vendors</a>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">{{ $vendor->vendor_name }}</h1>
            <p class="text-xs text-slate-500 font-mono">{{ $vendor->vendor_code }} · {{ $vendor->typeLabel() }}</p>
        </div>
        <div class="flex items-center gap-2">
            @can('update', $vendor)
                <a href="{{ route('admin.vendors.edit', $vendor) }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Edit Vendor</a>
            @endcan
            @if($vendor->status !== 'archived')
                @can('archive', $vendor)
                    <form method="POST" action="{{ route('admin.vendors.archive', $vendor) }}">
                        @csrf
                        <button type="submit" onclick="return confirm('Archive this vendor?')" class="px-4 py-2 rounded-xl bg-slate-200 text-xs font-bold text-slate-700 cursor-pointer">Archive</button>
                    </form>
                @endcan
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div><p class="text-xs text-slate-400 font-bold">Company</p><p class="font-semibold">{{ $vendor->company_name ?: '—' }}</p></div>
                <div><p class="text-xs text-slate-400 font-bold">Contact Person</p><p class="font-semibold">{{ $vendor->contact_person ?: '—' }}</p></div>
                <div><p class="text-xs text-slate-400 font-bold">Email / Mobile</p><p class="font-semibold">{{ $vendor->email ?: '—' }} · {{ $vendor->mobile ?: '—' }}</p></div>
                <div><p class="text-xs text-slate-400 font-bold">GSTIN</p><p class="font-mono font-semibold">{{ $vendor->gstin ?: '—' }}</p></div>
                <div class="sm:col-span-2"><p class="text-xs text-slate-400 font-bold">Billing Address</p><p class="font-semibold">{{ $vendor->billing_address ?: '—' }}</p></div>
            </div>

            <!-- Vendor Bills -->
            <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-3">
                <h2 class="text-base font-extrabold text-[#0B1F3A]">Vendor Bills &amp; Statement</h2>
                <div class="divide-y divide-[#E8ECF3] text-xs">
                    @forelse($vendor->bills as $bill)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div>
                                <a href="{{ route('admin.vendor-bills.show', $bill) }}" class="font-mono font-bold text-[#0B1F3A] hover:underline">{{ $bill->bill_number }}</a>
                                <p class="text-slate-500">Bill: {{ $bill->bill_date?->format('d M Y') }} · Due: {{ $bill->due_date?->format('d M Y') ?? '—' }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold">Total: ₹{{ number_format((float) $bill->total_amount, 2) }}</p>
                                <p class="text-[#F4511E] font-semibold">Balance: ₹{{ number_format((float) $bill->balance_amount, 2) }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-slate-400 py-4">No vendor bills recorded yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <div class="bg-[#0B1F3A] text-white rounded-2xl p-6">
                <p class="text-xs uppercase tracking-wider text-slate-300 font-bold">Outstanding Payable</p>
                <p class="text-2xl font-extrabold mt-2">₹{{ number_format($outstandingPayable, 2) }}</p>
                <p class="text-xs text-slate-300 mt-1">Opening Balance: ₹{{ number_format((float) $vendor->opening_balance, 2) }}</p>
            </div>

            @if($canViewFinancial)
                <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 space-y-2 text-xs">
                    <h3 class="text-sm font-extrabold text-[#0B1F3A]">Bank &amp; Tax Details</h3>
                    <p><span class="text-slate-400 font-bold">PAN:</span> <span class="font-mono">{{ $vendor->pan_number ?: '—' }}</span></p>
                    <p><span class="text-slate-400 font-bold">Account Name:</span> {{ $vendor->bank_account_name ?: '—' }}</p>
                    <p><span class="text-slate-400 font-bold">Account #:</span> <span class="font-mono">{{ $vendor->bank_account_number ?: '—' }}</span></p>
                    <p><span class="text-slate-400 font-bold">IFSC:</span> <span class="font-mono">{{ $vendor->bank_ifsc ?: '—' }}</span></p>
                    <p><span class="text-slate-400 font-bold">Bank:</span> {{ $vendor->bank_name ?: '—' }} ({{ $vendor->bank_branch ?: '—' }})</p>
                </div>
            @else
                <div class="bg-slate-100 rounded-2xl border border-[#E8ECF3] p-5 text-xs text-slate-500">
                    Bank and tax identifiers are restricted to authorized finance roles.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
