@extends('admin.layouts.app')
@section('title', isset($amc) ? 'Edit Maintenance Contract' : 'Add Maintenance / AMC')
@section('content')
@php $isEdit = isset($amc); @endphp
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between bg-white rounded-3xl p-6 border border-[#E8ECF3] shadow-xs">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">{{ $isEdit ? 'Edit AMC: ' . $amc->contract_code : 'Add Maintenance / AMC' }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Configure billing cycle, SLA response hours, and retainer fee.</p>
        </div>
        <a href="{{ $isEdit ? route('admin.amc.show', $amc) : route('admin.amc.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] text-xs font-bold text-[#0B1F3A]">&larr; Back</a>
    </div>

    @if($errors->any())
        <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-xs text-rose-800 space-y-1">
            @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
        </div>
    @endif

    <form method="POST" enctype="multipart/form-data" action="{{ $isEdit ? route('admin.amc.update', $amc) : route('admin.amc.store') }}" class="bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-8 shadow-xs space-y-5 text-xs">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Customer *</label>
                <select name="customer_id" required class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                    <option value="">-- Select Customer --</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}" @selected((int) old('customer_id', $amc->customer_id ?? 0) === (int) $c->id)>{{ $c->company_name ?: $c->contact_name }} ({{ $c->customer_code }})</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Linked Project (Optional)</label>
                <select name="project_id" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                    <option value="">-- None --</option>
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}" @selected((int) old('project_id', $amc->project_id ?? 0) === (int) $p->id)>{{ $p->project_code }} — {{ $p->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2 space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Contract Title *</label>
                <input type="text" name="title" value="{{ old('title', $amc->title ?? '') }}" required placeholder="Monthly Website & Server Maintenance" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Billing Cycle *</label>
                <select name="billing_cycle" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                    @foreach(['monthly' => 'Monthly', 'quarterly' => 'Quarterly', 'half_yearly' => 'Half-Yearly', 'yearly' => 'Yearly (AMC)'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('billing_cycle', $amc->billing_cycle ?? 'monthly') === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Currency *</label>
                    <select name="currency" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                        <option value="INR" @selected(old('currency', $amc->currency ?? 'INR') === 'INR')>INR (₹)</option>
                        <option value="USD" @selected(old('currency', $amc->currency ?? 'INR') === 'USD')>USD ($)</option>
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Contract Amount *</label>
                    <input type="number" step="0.01" min="0" name="contract_amount" value="{{ old('contract_amount', $amc->contract_amount ?? 2000) }}" required class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
                </div>
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Start Date *</label>
                <input type="date" name="start_date" value="{{ old('start_date', isset($amc) ? $amc->start_date?->format('Y-m-d') : now()->toDateString()) }}" required class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">End Date (Optional)</label>
                <input type="date" name="end_date" value="{{ old('end_date', isset($amc) ? $amc->end_date?->format('Y-m-d') : '') }}" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Next Billing Date</label>
                <input type="date" name="next_billing_date" value="{{ old('next_billing_date', isset($amc) ? $amc->next_billing_date?->format('Y-m-d') : '') }}" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">SLA (Hours) *</label>
                    <input type="number" min="1" max="720" name="sla_response_hours" value="{{ old('sla_response_hours', $amc->sla_response_hours ?? 24) }}" required class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
                </div>
                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Status *</label>
                    <select name="status" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                        @foreach(['active','paused','expired','cancelled'] as $st)
                            <option value="{{ $st }}" @selected(old('status', $amc->status ?? 'active') === $st)>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="space-y-1.5">
            <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Scope Summary</label>
            <textarea name="scope_summary" rows="3" class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 py-2.5 text-sm">{{ old('scope_summary', $amc->scope_summary ?? '') }}</textarea>
        </div>

        <div class="flex flex-wrap items-center gap-6">
            <label class="inline-flex items-center gap-2 font-bold text-[#0B1F3A]"><input type="checkbox" name="auto_renew" value="1" @checked(old('auto_renew', $amc->auto_renew ?? true))><span>Auto-Renew</span></label>
            <label class="inline-flex items-center gap-2 font-bold text-[#0B1F3A]"><input type="checkbox" name="auto_generate_invoice" value="1" @checked(old('auto_generate_invoice', $amc->auto_generate_invoice ?? true))><span>Auto-Generate Invoice</span></label>
            <label class="inline-flex items-center gap-2 font-bold text-[#0B1F3A]"><input type="checkbox" name="reminders_enabled" value="1" @checked(old('reminders_enabled', $amc->reminders_enabled ?? true))><span>Reminders Enabled</span></label>
        </div>

        @if(!$isEdit)
            @include('admin.operations.partials.initial-billing-section')
        @endif

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.amc.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-bold">Cancel</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D93D0E] text-white font-extrabold cursor-pointer">{{ $isEdit ? 'Update AMC' : 'Save AMC' }}</button>
        </div>
    </form>
</div>
@endsection
