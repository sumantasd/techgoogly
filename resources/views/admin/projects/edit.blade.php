@extends('admin.layouts.app')

@section('title', 'Edit Project')

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <div class="text-xs font-mono text-slate-400">{{ $project->project_code }}</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Edit Project</h1>
        </div>
        <a href="{{ route('admin.projects.show', $project) }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Back</a>
    </div>

    <form method="POST" action="{{ route('admin.projects.update', $project) }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4 shadow-sm">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-600 mb-1">Project Title *</label>
                <input type="text" name="title" value="{{ old('title', $project->title) }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Customer *</label>
                <select name="customer_id" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}" @selected((int) old('customer_id', $project->customer_id) === (int) $c->id)>{{ $c->company_name ?: $c->contact_name }} ({{ $c->customer_code }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Project Manager</label>
                <select name="project_manager_id" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                    <option value="">-- Unassigned --</option>
                    @foreach($staffUsers as $s)
                        <option value="{{ $s->id }}" @selected((int) old('project_manager_id', $project->project_manager_id) === (int) $s->id)>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Category / Service</label>
                <select name="service_id" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                    <option value="">-- Optional Service --</option>
                    @foreach($services as $srv)
                        <option value="{{ $srv->id }}" @selected((int) old('service_id', $project->service_id) === (int) $srv->id)>{{ $srv->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Status *</label>
                <select name="status" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                    @foreach(['planning' => 'Planning', 'in_progress' => 'In Progress', 'on_hold' => 'On Hold', 'review' => 'In Review', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('status', $project->status) === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Progress (%)</label>
                <input type="number" min="0" max="100" name="progress_percent" value="{{ old('progress_percent', $project->progress_percent) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Start Date</label>
                <input type="date" name="start_date" value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Expected Completion Date</label>
                <input type="date" name="target_end_date" value="{{ old('target_end_date', $project->target_end_date?->format('Y-m-d')) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Budget</label>
                <input type="number" step="0.01" min="0" name="budget" value="{{ old('budget', $project->budget) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Currency</label>
                <select name="currency" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                    <option value="INR" @selected(old('currency', $project->currency ?? 'INR') === 'INR')>INR (₹)</option>
                    <option value="USD" @selected(old('currency', $project->currency) === 'USD')>USD ($)</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">{{ old('description', $project->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Requirements</label>
            <textarea name="requirements" rows="3" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">{{ old('requirements', $project->requirements) }}</textarea>
        </div>

        @php
            $existingSchedule = $project->milestones->map(fn ($m) => [
                'id' => $m->id,
                'title' => $m->title,
                'description' => $m->description ?? '',
                'due_date' => $m->due_date?->format('Y-m-d') ?? '',
                'billing_type' => $m->billing_type ?? 'percentage',
                'billing_percentage' => (float) ($m->billing_percentage ?? 0),
                'billing_amount' => (float) ($m->billing_amount ?? 0),
                'payment_status' => $m->payment_status ?? 'unpaid',
                'invoice_id' => $m->invoice_id,
            ])->values()->all();
        @endphp

        @include('admin.projects.partials.payment-schedule-builder', [
            'toggleable' => true,
            'initialMilestones' => $existingSchedule,
            'projectBudget' => old('budget', (float) ($project->budget ?? 0)),
            'currency' => old('currency', $project->currency ?? 'INR'),
            'budgetInputSelector' => 'input[name=budget]',
        ])

        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-sm font-bold transition">Save Project</button>
    </form>
</div>
@endsection
