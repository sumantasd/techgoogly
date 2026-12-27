@extends('admin.layouts.app')

@section('title', 'Invoice & Bank Settings')
@section('breadcrumb', 'Billing Settings')

@section('content')
<div class="max-w-3xl space-y-6">
    @if(session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-bold text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm space-y-5">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Company Billing, Bank &amp; Invoice Settings</h1>
            <p class="text-xs text-slate-500 mt-1">Configure bank transfer details, UPI ID (for dynamic invoice QR codes), special notes, and authorized signature.</p>
        </div>

        <form method="POST" enctype="multipart/form-data" action="{{ route('admin.billing-settings.update') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Company GSTIN (Optional)</label>
                    <input type="text" name="company_gstin" value="{{ old('company_gstin', $settings['company_gstin'] ?? '') }}" class="w-full px-3 py-2 rounded-xl border border-[#E8ECF3] text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">UPI ID (for Scannable Invoice QR)</label>
                    <input type="text" name="upi_id" value="{{ old('upi_id', $settings['upi_id'] ?? '') }}" placeholder="e.g. merchant@upi" class="w-full px-3 py-2 rounded-xl border border-[#E8ECF3] text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Bank Account Name</label>
                    <input type="text" name="bank_account_name" value="{{ old('bank_account_name', $settings['bank_account_name'] ?? '') }}" class="w-full px-3 py-2 rounded-xl border border-[#E8ECF3] text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Bank Account Number</label>
                    <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $settings['bank_account_number'] ?? '') }}" class="w-full px-3 py-2 rounded-xl border border-[#E8ECF3] text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">IFSC Code</label>
                    <input type="text" name="bank_ifsc" value="{{ old('bank_ifsc', $settings['bank_ifsc'] ?? '') }}" class="w-full px-3 py-2 rounded-xl border border-[#E8ECF3] text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Bank Name</label>
                    <input type="text" name="bank_name" value="{{ old('bank_name', $settings['bank_name'] ?? '') }}" class="w-full px-3 py-2 rounded-xl border border-[#E8ECF3] text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Bank Branch (Optional)</label>
                    <input type="text" name="bank_branch" value="{{ old('bank_branch', $settings['bank_branch'] ?? '') }}" class="w-full px-3 py-2 rounded-xl border border-[#E8ECF3] text-xs">
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Custom Footer Disclaimer (Optional)</label>
                <input type="text" name="invoice_footer_disclaimer" value="{{ old('invoice_footer_disclaimer', $settings['invoice_footer_disclaimer'] ?? '') }}" class="w-full px-3 py-2 rounded-xl border border-[#E8ECF3] text-xs" placeholder="Leave blank for automatic Tax / Commercial / Proforma disclaimer">
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Default Invoice Special Notes</label>
                <textarea name="invoice_special_notes" rows="3" class="w-full px-3 py-2 rounded-xl border border-[#E8ECF3] text-xs">{{ old('invoice_special_notes', $settings['invoice_special_notes'] ?? '') }}</textarea>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Authorized Signature Image (PNG/JPG)</label>
                <input type="file" name="signature_image" accept=".png,.jpg,.jpeg" class="w-full px-3 py-2 rounded-xl border border-[#E8ECF3] text-xs">
                @if(!empty($settings['signature_image']))
                    <img src="{{ asset('storage/' . $settings['signature_image']) }}" alt="Authorized Signature" class="h-12 mt-2 border border-[#E8ECF3] rounded p-1">
                @endif
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white text-xs font-extrabold cursor-pointer">Save Billing Settings</button>
            </div>
        </form>
    </div>
</div>
@endsection
