@extends('admin.layouts.app')
@section('title', isset($domain) ? 'Edit Domain' : 'Add Domain')
@section('content')
@php $isEdit = isset($domain); @endphp
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between bg-white rounded-3xl p-6 border border-[#E8ECF3] shadow-xs">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">{{ $isEdit ? 'Edit Domain: ' . $domain->domain_name : 'Add Domain' }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Configure registrar, renewal pricing, and expiry tracking.</p>
        </div>
        <a href="{{ $isEdit ? route('admin.domains.show', $domain) : route('admin.domains.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] text-xs font-bold text-[#0B1F3A]">&larr; Back</a>
    </div>

    @if($errors->any())
        <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-xs text-rose-800 space-y-1">
            @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
        </div>
    @endif

    <form method="POST" enctype="multipart/form-data" action="{{ $isEdit ? route('admin.domains.update', $domain) : route('admin.domains.store') }}" class="bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-8 shadow-xs space-y-5 text-xs">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Customer *</label>
                <select name="customer_id" required class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                    <option value="">-- Select Customer --</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}" @selected((int) old('customer_id', $domain->customer_id ?? 0) === (int) $c->id)>{{ $c->company_name ?: $c->contact_name }} ({{ $c->customer_code }})</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Linked Project (Optional)</label>
                <select name="project_id" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                    <option value="">-- None --</option>
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}" @selected((int) old('project_id', $domain->project_id ?? 0) === (int) $p->id)>{{ $p->project_code }} — {{ $p->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Domain Name *</label>
                <input type="text" name="domain_name" value="{{ old('domain_name', $domain->domain_name ?? '') }}" required placeholder="example.com" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Registrar</label>
                <input type="text" name="registrar" value="{{ old('registrar', $domain->registrar ?? '') }}" placeholder="GoDaddy, Namecheap, Cloudflare..." class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Registered Date</label>
                <input type="date" name="registered_at" value="{{ old('registered_at', isset($domain) ? $domain->registered_at?->format('Y-m-d') : '') }}" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Expiry Date *</label>
                <input type="date" name="expiry_date" value="{{ old('expiry_date', isset($domain) ? $domain->expiry_date?->format('Y-m-d') : '') }}" required class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Billing Cycle *</label>
                <select name="billing_cycle" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                    @foreach(['yearly' => 'Yearly', 'biennial' => 'Biennial (2 Years)'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('billing_cycle', $domain->billing_cycle ?? 'yearly') === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Currency *</label>
                    <select name="currency" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                        <option value="INR" @selected(old('currency', $domain->currency ?? 'INR') === 'INR')>INR (₹)</option>
                        <option value="USD" @selected(old('currency', $domain->currency ?? 'INR') === 'USD')>USD ($)</option>
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Renewal Price *</label>
                    <input type="number" step="0.01" min="0" name="renewal_price" value="{{ old('renewal_price', $domain->renewal_price ?? 0) }}" required class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
                </div>
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Status *</label>
                <select name="status" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                    @foreach(['active','expiring_soon','expired','transferred','cancelled'] as $st)
                        <option value="{{ $st }}" @selected(old('status', $domain->status ?? 'active') === $st)>{{ ucwords(str_replace('_',' ',$st)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-6 pt-6">
                <label class="inline-flex items-center gap-2 font-bold text-[#0B1F3A]">
                    <input type="checkbox" name="auto_renew" value="1" @checked(old('auto_renew', $domain->auto_renew ?? false))>
                    <span>Auto-Renew</span>
                </label>
                <label class="inline-flex items-center gap-2 font-bold text-[#0B1F3A]">
                    <input type="checkbox" name="reminders_enabled" value="1" @checked(old('reminders_enabled', $domain->reminders_enabled ?? true))>
                    <span>Reminders Enabled</span>
                </label>
            </div>
        </div>

        <div class="space-y-1.5">
            <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Nameservers (comma or newline separated)</label>
            <textarea name="nameservers_text" rows="2" class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 py-2.5 text-sm">{{ old('nameservers_text', isset($domain) && $domain->nameservers ? implode("\n", $domain->nameservers) : '') }}</textarea>
        </div>

        <div class="space-y-1.5">
            <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">DNS Notes</label>
            <textarea name="dns_notes" rows="2" class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 py-2.5 text-sm">{{ old('dns_notes', $domain->dns_notes ?? '') }}</textarea>
        </div>

        @if(!$isEdit)
            @include('admin.operations.partials.initial-billing-section')
        @endif

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.domains.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-bold">Cancel</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D93D0E] text-white font-extrabold cursor-pointer">{{ $isEdit ? 'Update Domain' : 'Save Domain' }}</button>
        </div>
    </form>
</div>
@endsection
