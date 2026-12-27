@extends('admin.layouts.app')
@section('title', isset($contract) ? 'Edit Contract' : 'Add Contract')
@section('content')
@php $isEdit = isset($contract); @endphp
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between bg-white rounded-3xl p-6 border border-[#E8ECF3] shadow-xs">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">{{ $isEdit ? 'Edit Contract: ' . $contract->contract_number : 'Add Contract / Agreement' }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Upload signed agreements to private storage with customer isolation.</p>
        </div>
        <a href="{{ $isEdit ? route('admin.contracts.show', $contract) : route('admin.contracts.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] text-xs font-bold text-[#0B1F3A]">&larr; Back</a>
    </div>

    @if($errors->any())
        <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-xs text-rose-800 space-y-1">
            @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
        </div>
    @endif

    <form method="POST" enctype="multipart/form-data" action="{{ $isEdit ? route('admin.contracts.update', $contract) : route('admin.contracts.store') }}" class="bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-8 shadow-xs space-y-5 text-xs">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Customer *</label>
                <select name="customer_id" required class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                    <option value="">-- Select Customer --</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}" @selected((int) old('customer_id', $contract->customer_id ?? 0) === (int) $c->id)>{{ $c->company_name ?: $c->contact_name }} ({{ $c->customer_code }})</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Linked Project (Optional)</label>
                <select name="project_id" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                    <option value="">-- None --</option>
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}" @selected((int) old('project_id', $contract->project_id ?? 0) === (int) $p->id)>{{ $p->project_code }} — {{ $p->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2 space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Contract Title *</label>
                <input type="text" name="title" value="{{ old('title', $contract->title ?? '') }}" required class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Contract Type *</label>
                <select name="contract_type" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                    @foreach(['msa' => 'MSA', 'sow' => 'SOW', 'nda' => 'NDA', 'amc' => 'AMC', 'sla' => 'SLA'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('contract_type', $contract->contract_type ?? 'msa') === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Currency *</label>
                    <select name="currency" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                        <option value="INR" @selected(old('currency', $contract->currency ?? 'INR') === 'INR')>INR (₹)</option>
                        <option value="USD" @selected(old('currency', $contract->currency ?? 'INR') === 'USD')>USD ($)</option>
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Contract Value *</label>
                    <input type="number" step="0.01" min="0" name="contract_value" value="{{ old('contract_value', $contract->contract_value ?? 0) }}" required class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
                </div>
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Effective Date</label>
                <input type="date" name="effective_date" value="{{ old('effective_date', isset($contract) ? $contract->effective_date?->format('Y-m-d') : '') }}" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Expiry Date</label>
                <input type="date" name="expiry_date" value="{{ old('expiry_date', isset($contract) ? $contract->expiry_date?->format('Y-m-d') : '') }}" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Status *</label>
                <select name="status" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                    @foreach(['draft','sent','signed','expired','terminated'] as $st)
                        <option value="{{ $st }}" @selected(old('status', $contract->status ?? 'draft') === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Agreement Document (PDF/DOC/DOCX, Max 10MB)</label>
                <input type="file" name="document" accept=".pdf,.doc,.docx" class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] p-2 text-xs">
            </div>
        </div>

        <div class="space-y-1.5">
            <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Notes</label>
            <textarea name="notes" rows="3" class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 py-2.5 text-sm">{{ old('notes', $contract->notes ?? '') }}</textarea>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.contracts.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-bold">Cancel</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D93D0E] text-white font-extrabold cursor-pointer">{{ $isEdit ? 'Update Contract' : 'Save Contract' }}</button>
        </div>
    </form>
</div>
@endsection
