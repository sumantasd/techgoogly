@extends('admin.layouts.app')
@section('title', isset($hosting) ? 'Edit Hosting Service' : 'Add Hosting Service')
@section('content')
@php $isEdit = isset($hosting); @endphp
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between bg-white rounded-3xl p-6 border border-[#E8ECF3] shadow-xs">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">{{ $isEdit ? 'Edit Hosting: ' . $hosting->service_name : 'Add Hosting / Server' }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Configure server details, billing cycle, SSL expiry, and renewal amount.</p>
        </div>
        <a href="{{ $isEdit ? route('admin.hosting.show', $hosting) : route('admin.hosting.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] text-xs font-bold text-[#0B1F3A]">&larr; Back</a>
    </div>

    @if($errors->any())
        <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-xs text-rose-800 space-y-1">
            @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
        </div>
    @endif

    <form method="POST" enctype="multipart/form-data" action="{{ $isEdit ? route('admin.hosting.update', $hosting) : route('admin.hosting.store') }}" class="bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-8 shadow-xs space-y-5 text-xs">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Customer *</label>
                <select name="customer_id" required class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                    <option value="">-- Select Customer --</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}" @selected((int) old('customer_id', $hosting->customer_id ?? 0) === (int) $c->id)>{{ $c->company_name ?: $c->contact_name }} ({{ $c->customer_code }})</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Linked Project (Optional)</label>
                <select name="project_id" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                    <option value="">-- None --</option>
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}" @selected((int) old('project_id', $hosting->project_id ?? 0) === (int) $p->id)>{{ $p->project_code }} — {{ $p->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Service Name *</label>
                <input type="text" name="service_name" value="{{ old('service_name', $hosting->service_name ?? '') }}" required placeholder="Production Cloud Server" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Category *</label>
                    <select name="service_category" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                        @foreach(['hosting' => 'Hosting', 'vps' => 'VPS', 'ssl' => 'SSL Certificate'] as $k => $v)
                            <option value="{{ $k }}" @selected(old('service_category', $hosting->service_category ?? 'hosting') === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Server Type *</label>
                    <select name="server_type" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                        @foreach(['shared' => 'Shared', 'vps' => 'VPS', 'cloud' => 'Cloud', 'dedicated' => 'Dedicated'] as $k => $v)
                            <option value="{{ $k }}" @selected(old('server_type', $hosting->server_type ?? 'cloud') === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Provider</label>
                <input type="text" name="provider" value="{{ old('provider', $hosting->provider ?? '') }}" placeholder="AWS, DigitalOcean, Hostinger..." class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Server IP / Hostname</label>
                <input type="text" name="server_ip" value="{{ old('server_ip', $hosting->server_ip ?? '') }}" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-mono">
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Plan Name</label>
                <input type="text" name="plan_name" value="{{ old('plan_name', $hosting->plan_name ?? '') }}" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Control Panel URL</label>
                <input type="url" name="control_panel_url" value="{{ old('control_panel_url', $hosting->control_panel_url ?? '') }}" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Start Date</label>
                <input type="date" name="start_date" value="{{ old('start_date', isset($hosting) ? $hosting->start_date?->format('Y-m-d') : '') }}" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Expiry Date *</label>
                <input type="date" name="expiry_date" value="{{ old('expiry_date', isset($hosting) ? $hosting->expiry_date?->format('Y-m-d') : '') }}" required class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">SSL Expiry Date (Optional)</label>
                <input type="date" name="ssl_expiry_date" value="{{ old('ssl_expiry_date', isset($hosting) ? $hosting->ssl_expiry_date?->format('Y-m-d') : '') }}" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Billing Cycle *</label>
                <select name="billing_cycle" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                    @foreach(['monthly' => 'Monthly', 'quarterly' => 'Quarterly', 'half_yearly' => 'Half-Yearly', 'yearly' => 'Yearly'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('billing_cycle', $hosting->billing_cycle ?? 'yearly') === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Currency *</label>
                    <select name="currency" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                        <option value="INR" @selected(old('currency', $hosting->currency ?? 'INR') === 'INR')>INR (₹)</option>
                        <option value="USD" @selected(old('currency', $hosting->currency ?? 'INR') === 'USD')>USD ($)</option>
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Renewal Price *</label>
                    <input type="number" step="0.01" min="0" name="renewal_price" value="{{ old('renewal_price', $hosting->renewal_price ?? 0) }}" required class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
                </div>
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Status *</label>
                <select name="status" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                    @foreach(['active','expiring_soon','expired','suspended','cancelled'] as $st)
                        <option value="{{ $st }}" @selected(old('status', $hosting->status ?? 'active') === $st)>{{ ucwords(str_replace('_',' ',$st)) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex items-center gap-6">
            <label class="inline-flex items-center gap-2 font-bold text-[#0B1F3A]"><input type="checkbox" name="auto_renew" value="1" @checked(old('auto_renew', $hosting->auto_renew ?? false))><span>Auto-Renew</span></label>
            <label class="inline-flex items-center gap-2 font-bold text-[#0B1F3A]"><input type="checkbox" name="reminders_enabled" value="1" @checked(old('reminders_enabled', $hosting->reminders_enabled ?? true))><span>Reminders Enabled</span></label>
        </div>

        @if(!$isEdit)
            @include('admin.operations.partials.initial-billing-section')
        @endif

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.hosting.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-bold">Cancel</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D93D0E] text-white font-extrabold cursor-pointer">{{ $isEdit ? 'Update Hosting' : 'Save Hosting' }}</button>
        </div>
    </form>
</div>
@endsection
