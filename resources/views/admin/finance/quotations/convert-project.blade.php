@extends('admin.layouts.app')

@section('title', 'Convert Quotation to Project — ' . $quotation->quotation_number)
@section('breadcrumb', 'Convert to Project')

@section('content')
<div class="max-w-5xl space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <div class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">Quotation &rarr; Project &rarr; Payment Schedule</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">Convert {{ $quotation->quotation_number }} to Project</h1>
            <p class="text-xs text-slate-500 mt-1">Customer: <strong>{{ $quotation->customer->company_name ?: $quotation->customer->contact_name }}</strong> &bull; Approved Total: <strong>{{ $quotation->currency }} {{ number_format((float) $quotation->grand_total, 2) }}</strong></p>
        </div>
        <a href="{{ route('admin.quotations.show', $quotation) }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Back to Quotation</a>
    </div>

    @if($errors->any())
        <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs font-bold text-red-700">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.quotations.convert-project.store', $quotation) }}" class="space-y-6">
        @csrf

        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm space-y-4">
            <h2 class="text-sm font-extrabold text-[#0B1F3A] uppercase tracking-wider">1. Project Details Preview</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-600 mb-1">Project Title *</label>
                    <input type="text" name="title" value="{{ old('title', $quotation->title) }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Project Budget ({{ $quotation->currency }}) *</label>
                    <input type="number" step="0.01" min="0.01" name="budget" value="{{ old('budget', (float) $quotation->grand_total) }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Service Category</label>
                    <select name="service_id" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                        <option value="">-- Optional Service --</option>
                        @foreach($services as $srv)
                            <option value="{{ $srv->id }}" @selected((int) old('service_id') === (int) $srv->id)>{{ $srv->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Start Date</label>
                    <input type="date" name="start_date" value="{{ old('start_date', now()->toDateString()) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Target Deadline</label>
                    <input type="date" name="target_end_date" value="{{ old('target_end_date') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Project Manager</label>
                    <select name="project_manager_id" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                        @foreach($staffUsers as $s)
                            <option value="{{ $s->id }}" @selected((int) old('project_manager_id', auth()->id()) === (int) $s->id)>{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Assigned Team (Optional)</label>
                    <select name="assigned_user_ids[]" multiple class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs bg-white h-20">
                        @foreach($staffUsers as $s)
                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-600 mb-1">Description / Scope</label>
                    <textarea name="description" rows="2" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">{{ old('description', $quotation->customer_notes) }}</textarea>
                </div>
                <div class="sm:col-span-2 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] p-3.5 text-xs">
                    <div class="font-bold text-[#0B1F3A] uppercase tracking-wider text-[10px]">Partner Commission Snapshot (Transferred from Quotation)</div>
                    @if($quotation->partner_commission_enabled && $quotation->commissionPartner)
                        <p class="mt-1 text-emerald-800 font-semibold">
                            Enabled &bull; Partner: <strong>{{ $quotation->commissionPartner->company_name ?: $quotation->commissionPartner->contact_name }}</strong> ({{ $quotation->commissionPartner->partner_code }})
                            &bull; {{ $quotation->commission_type === 'fixed' ? 'Fixed ₹' . number_format((float) $quotation->commission_value, 2) : number_format((float) $quotation->commission_value, 2) . '%' }}
                            ({{ str_replace('_', ' ', (string) $quotation->commission_basis) }})
                        </p>
                    @else
                        <p class="mt-1 text-slate-600 font-semibold">Disabled — No Partner Commission will be generated for this project.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm space-y-4">
            <h2 class="text-sm font-extrabold text-[#0B1F3A] uppercase tracking-wider">2. Configure Payment Schedule</h2>
            @include('admin.projects.partials.payment-schedule-builder', [
                'toggleable' => false,
                'initialMilestones' => [],
                'projectBudget' => old('budget', (float) $quotation->grand_total),
                'currency' => $quotation->currency ?: 'INR',
                'budgetInputSelector' => 'input[name=budget]',
            ])

            <div class="pt-3 border-t border-[#E8ECF3] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <label class="inline-flex items-center gap-2 text-xs font-bold text-[#0B1F3A] cursor-pointer">
                    <input type="checkbox" name="generate_invoices_now" value="1" @checked(old('generate_invoices_now')) class="rounded border-slate-300 text-[#F4511E]">
                    <span>Generate separate milestone invoices immediately after conversion</span>
                </label>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white text-sm font-extrabold cursor-pointer">
                    Confirm &amp; Convert to Project
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
