@extends('admin.layouts.app')
@section('title', isset($integration) ? 'Edit Integration' : 'Add Integration')
@section('content')
@php $isEdit = isset($integration); @endphp
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between bg-white rounded-3xl p-6 border border-[#E8ECF3] shadow-xs">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">{{ $isEdit ? 'Edit Integration: ' . $integration->integration_name : 'Add API / Integration' }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Credentials are encrypted at rest using Laravel encryption and never stored in plaintext.</p>
        </div>
        <a href="{{ $isEdit ? route('admin.integrations.show', $integration) : route('admin.integrations.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] text-xs font-bold text-[#0B1F3A]">&larr; Back</a>
    </div>

    @if($errors->any())
        <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-xs text-rose-800 space-y-1">
            @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
        </div>
    @endif

    <form method="POST" enctype="multipart/form-data" action="{{ $isEdit ? route('admin.integrations.update', $integration) : route('admin.integrations.store') }}" class="bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-8 shadow-xs space-y-5 text-xs">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Customer *</label>
                <select name="customer_id" required class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                    <option value="">-- Select Customer --</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}" @selected((int) old('customer_id', $integration->customer_id ?? 0) === (int) $c->id)>{{ $c->company_name ?: $c->contact_name }} ({{ $c->customer_code }})</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Linked Project (Optional)</label>
                <select name="project_id" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                    <option value="">-- None --</option>
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}" @selected((int) old('project_id', $integration->project_id ?? 0) === (int) $p->id)>{{ $p->project_code }} — {{ $p->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Integration Name *</label>
                <input type="text" name="integration_name" value="{{ old('integration_name', $integration->integration_name ?? '') }}" required class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Category *</label>
                    <select name="service_category" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                        @foreach(['sms_gateway' => 'SMS Gateway', 'whatsapp_api' => 'WhatsApp API', 'email_service' => 'Email Service', 'software_license' => 'Software License', 'other' => 'Other'] as $k => $v)
                            <option value="{{ $k }}" @selected(old('service_category', $integration->service_category ?? 'other') === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Environment *</label>
                    <select name="environment" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                        <option value="production" @selected(old('environment', $integration->environment ?? 'production') === 'production')>Production</option>
                        <option value="sandbox" @selected(old('environment', $integration->environment ?? 'production') === 'sandbox')>Sandbox</option>
                    </select>
                </div>
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Provider</label>
                <input type="text" name="provider" value="{{ old('provider', $integration->provider ?? '') }}" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Endpoint URL</label>
                <input type="url" name="endpoint_url" value="{{ old('endpoint_url', $integration->endpoint_url ?? '') }}" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">API Key / Token {{ $isEdit ? '(Leave blank to keep existing)' : '' }}</label>
                <input type="password" name="api_key" autocomplete="new-password" placeholder="{{ $isEdit && $integration->credential_hint ? '••••••••' . $integration->credential_hint : 'Enter API Key' }}" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-mono">
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">API Secret {{ $isEdit ? '(Leave blank to keep existing)' : '' }}</label>
                <input type="password" name="api_secret" autocomplete="new-password" placeholder="Optional secret" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-mono">
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Billing Cycle *</label>
                <select name="billing_cycle" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                    @foreach(['monthly' => 'Monthly', 'quarterly' => 'Quarterly', 'half_yearly' => 'Half-Yearly', 'yearly' => 'Yearly'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('billing_cycle', $integration->billing_cycle ?? 'monthly') === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Currency *</label>
                    <select name="currency" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                        <option value="INR" @selected(old('currency', $integration->currency ?? 'INR') === 'INR')>INR (₹)</option>
                        <option value="USD" @selected(old('currency', $integration->currency ?? 'INR') === 'USD')>USD ($)</option>
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Renewal Price *</label>
                    <input type="number" step="0.01" min="0" name="renewal_price" value="{{ old('renewal_price', $integration->renewal_price ?? 0) }}" required class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
                </div>
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Expiry / Renewal Date</label>
                <input type="date" name="expiry_date" value="{{ old('expiry_date', isset($integration) ? $integration->expiry_date?->format('Y-m-d') : '') }}" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm">
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Status *</label>
                <select name="status" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 text-sm">
                    @foreach(['active','expiring_soon','expired','paused','cancelled'] as $st)
                        <option value="{{ $st }}" @selected(old('status', $integration->status ?? 'active') === $st)>{{ ucwords(str_replace('_',' ',$st)) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <label class="inline-flex items-center gap-2 font-bold text-[#0B1F3A]"><input type="checkbox" name="reminders_enabled" value="1" @checked(old('reminders_enabled', $integration->reminders_enabled ?? true))><span>Reminders Enabled</span></label>

        @if(!$isEdit)
            @include('admin.operations.partials.initial-billing-section')
        @endif

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.integrations.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-bold">Cancel</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D93D0E] text-white font-extrabold cursor-pointer">{{ $isEdit ? 'Update Integration' : 'Save Integration' }}</button>
        </div>
    </form>
</div>
@endsection
