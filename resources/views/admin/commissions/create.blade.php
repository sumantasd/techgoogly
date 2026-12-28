@extends('admin.layouts.app')

@section('title', 'Generate Partner Commission')

@section('content')
<div class="max-w-3xl space-y-6">
    <div>
        <a href="{{ route('admin.commissions.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to Commissions</a>
        <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">Generate Partner Commission</h1>
    </div>

    @if($errors->any())
        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            @foreach($errors->all() as $err)<p>{{ $err }}</p>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.commissions.store') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold mb-1">Channel Partner *</label>
                <select name="partner_id" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
                    @foreach($partners as $p)
                        <option value="{{ $p->id }}">{{ $p->company_name }} ({{ $p->partner_code }} — {{ $p->commission_rate }}%)</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Customer (Optional)</label>
                <select name="customer_id" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
                    <option value="">None</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}">{{ $c->company_name ?: $c->contact_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Project (Optional)</label>
                <select name="project_id" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
                    <option value="">None</option>
                    @foreach($projects as $pr)
                        <option value="{{ $pr->id }}">{{ $pr->project_code }} — {{ $pr->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Invoice (Optional, duplicate-protected)</label>
                <select name="invoice_id" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
                    <option value="">None</option>
                    @foreach($invoices as $inv)
                        <option value="{{ $inv->id }}">{{ $inv->invoice_number }} (₹{{ number_format((float) $inv->grand_total, 2) }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Commission Type *</label>
                <select name="commission_type" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
                    <option value="percentage">Percentage (%)</option>
                    <option value="fixed">Fixed Amount (₹)</option>
                </select>
            </div>
            <div><label class="block text-xs font-bold mb-1">Rate / Fixed Amount *</label><input type="number" step="0.01" min="0.01" name="commission_rate" value="{{ old('commission_rate', 10) }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-bold mb-1">Base Invoice / Project Amount (₹) *</label><input type="number" step="0.01" min="0" name="base_amount" value="{{ old('base_amount', 0) }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-bold mb-1">Earned Date</label><input type="date" name="earned_at" value="{{ old('earned_at', now()->toDateString()) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm"></div>
            <div class="sm:col-span-2"><label class="block text-xs font-bold mb-1">Notes</label><textarea name="notes" rows="2" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">{{ old('notes') }}</textarea></div>
        </div>
        <div class="flex justify-end"><button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] text-white text-xs font-bold cursor-pointer">Generate Commission</button></div>
    </form>
</div>
@endsection
