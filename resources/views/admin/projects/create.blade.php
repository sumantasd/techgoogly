@extends('admin.layouts.app')

@section('title', 'Create Project')

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Create Project</h1>
            <p class="text-sm text-slate-500">Assign a customer, project manager, timeline, budget, and scope.</p>
        </div>
        <a href="{{ route('admin.projects.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Back</a>
    </div>

    <form method="POST" action="{{ route('admin.projects.store') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4 shadow-sm">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-600 mb-1">Project Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Customer *</label>
                <select name="customer_id" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                    <option value="">-- Select Customer --</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}" @selected((int) old('customer_id') === (int) $c->id)>{{ $c->company_name ?: $c->contact_name }} ({{ $c->customer_code }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Project Manager</label>
                <select name="project_manager_id" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                    <option value="">-- Assign PM --</option>
                    @foreach($staffUsers as $s)
                        <option value="{{ $s->id }}" @selected((int) old('project_manager_id', auth()->id()) === (int) $s->id)>{{ $s->name }} ({{ $s->role }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Project Type</label>
                <select name="project_type" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                    @foreach(['web_development' => 'Website / Web App', 'mobile_app' => 'Mobile App', 'ai_automation' => 'AI & Automation', 'erp_crm' => 'CRM / ERP', 'seo_marketing' => 'SEO & Growth', 'custom_software' => 'Custom Software'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('project_type') === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Category / Service</label>
                <select name="service_id" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                    <option value="">-- Optional Service --</option>
                    @foreach($services as $srv)
                        <option value="{{ $srv->id }}" @selected((int) old('service_id') === (int) $srv->id)>{{ $srv->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Channel Partner (Optional)</label>
                <select name="partner_id" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                    <option value="">-- Direct Client --</option>
                    @foreach($partners as $p)
                        <option value="{{ $p->id }}" @selected((int) old('partner_id') === (int) $p->id)>{{ $p->company_name }} ({{ $p->partner_code }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Status *</label>
                <select name="status" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                    @foreach(['planning' => 'Planning', 'in_progress' => 'In Progress', 'on_hold' => 'On Hold', 'review' => 'In Review', 'completed' => 'Completed'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('status', 'planning') === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Start Date</label>
                <input type="date" name="start_date" value="{{ old('start_date', now()->toDateString()) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Expected Completion Date</label>
                <input type="date" name="target_end_date" value="{{ old('target_end_date') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Budget</label>
                <input type="number" step="0.01" min="0" name="budget" value="{{ old('budget') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Currency</label>
                <select name="currency" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                    <option value="INR" @selected(old('currency', 'INR') === 'INR')>INR (₹)</option>
                    <option value="USD" @selected(old('currency') === 'USD')>USD ($)</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Requirements &amp; Scope</label>
            <textarea name="requirements" rows="3" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">{{ old('requirements') }}</textarea>
        </div>

        @include('admin.projects.partials.payment-schedule-builder', [
            'toggleable' => true,
            'initialMilestones' => [],
            'projectBudget' => old('budget', 0),
            'currency' => old('currency', 'INR'),
            'budgetInputSelector' => 'input[name=budget]',
        ])

        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-sm font-bold transition">Create Project</button>
    </form>
</div>
@endsection
