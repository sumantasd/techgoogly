@extends('admin.layouts.app')

@section('title', 'Platform Fee & GST Settings')
@section('breadcrumb', 'Platform Fee Settings')

@section('content')
<div class="max-w-3xl space-y-6">
    @if(session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-bold text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm space-y-5">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Platform Fee &amp; GST Configuration</h1>
            <p class="text-xs text-slate-500 mt-1">Keep customer-facing convenience/platform fees disabled until regulatory and gateway merchant terms are verified.</p>
        </div>

        <form method="POST" action="{{ route('admin.payment-gateway.fees.update') }}" class="space-y-5">
            @csrf
            <label class="inline-flex items-center gap-2 text-xs font-bold text-[#0B1F3A] cursor-pointer">
                <input type="checkbox" name="is_enabled" value="1" @checked($setting->is_enabled) class="rounded border-slate-300 text-[#F4511E]">
                <span>Enable Customer-Facing Platform Fee</span>
            </label>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Fee Type</label>
                    <select name="fee_type" class="w-full px-3 py-2.5 rounded-xl border border-[#E8ECF3] text-xs font-bold">
                        <option value="percentage" @selected($setting->fee_type === 'percentage')>Percentage (%)</option>
                        <option value="fixed" @selected($setting->fee_type === 'fixed')>Fixed Amount (₹)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Rounding Mode</label>
                    <select name="rounding_mode" class="w-full px-3 py-2.5 rounded-xl border border-[#E8ECF3] text-xs font-bold">
                        <option value="nearest" @selected($setting->rounding_mode === 'nearest')>Nearest (Standard)</option>
                        <option value="ceil" @selected($setting->rounding_mode === 'ceil')>Round Up (Ceil)</option>
                        <option value="floor" @selected($setting->rounding_mode === 'floor')>Round Down (Floor)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Percentage Value (%)</label>
                    <input type="number" step="0.01" name="percentage_value" value="{{ $setting->percentage_value }}" class="w-full px-3 py-2.5 rounded-xl border border-[#E8ECF3] text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Fixed Amount</label>
                    <input type="number" step="0.01" name="fixed_amount" value="{{ $setting->fixed_amount }}" class="w-full px-3 py-2.5 rounded-xl border border-[#E8ECF3] text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">GST Rate on Platform Fee (%)</label>
                    <input type="number" step="0.01" name="gst_rate" value="{{ $setting->gst_rate }}" class="w-full px-3 py-2.5 rounded-xl border border-[#E8ECF3] text-xs">
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3]">
                <div class="text-[11px] font-bold uppercase text-slate-500 mb-3">Apply Fee To Payment Categories</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @foreach($categories as $key => $label)
                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-[#0B1F3A] cursor-pointer">
                            <input type="checkbox" name="enabled_categories[]" value="{{ $key }}" @checked(in_array($key, $setting->enabled_categories ?? [], true)) class="rounded border-slate-300 text-[#F4511E]">
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white text-xs font-extrabold cursor-pointer">Save Fee Settings</button>
            </div>
        </form>
    </div>
</div>
@endsection
