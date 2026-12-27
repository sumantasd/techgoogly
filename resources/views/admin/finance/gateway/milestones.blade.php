@extends('admin.layouts.app')

@section('title', 'Project Milestone Payments')
@section('breadcrumb', 'Project Milestones')

@section('content')
<div class="space-y-6">
    @if(session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-bold text-emerald-800">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs font-bold text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">Payment Gateway &bull; Project Billing</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">Project Payment Milestone Builder</h1>
            <p class="text-xs text-slate-500 mt-1">Configure percentage (100%) or fixed-amount milestones, generate invoices, and track payment status.</p>
        </div>

        <form method="GET" action="{{ route('admin.payment-gateway.milestones') }}" class="flex items-center gap-2">
            <select name="project_id" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A] min-w-[240px]">
                @forelse($allProjects as $p)
                    <option value="{{ $p->id }}" @selected($selectedProject && $selectedProject->id === $p->id)>
                        {{ $p->project_code }} — {{ $p->title }} ({{ $p->customer?->company_name ?: $p->customer?->contact_name }})
                    </option>
                @empty
                    <option value="">No projects available</option>
                @endforelse
            </select>
        </form>
    </div>

    @if($selectedProject)
        @php
            $billableMilestones = $selectedProject->milestones->whereNotNull('billing_type')->values();
            $existingSchedule = $billableMilestones->map(fn ($m) => [
                'id' => $m->id,
                'title' => $m->title,
                'description' => $m->description ?? '',
                'due_date' => $m->due_date?->format('Y-m-d') ?? '',
                'billing_type' => $m->billing_type ?? 'percentage',
                'billing_percentage' => (float) ($m->billing_percentage ?? 0),
                'billing_amount' => (float) ($m->billing_amount ?? 0),
                'payment_status' => $m->payment_status ?? 'unpaid',
                'invoice_id' => $m->invoice_id,
            ])->all();
        @endphp

        <form method="POST" action="{{ route('admin.payment-gateway.milestones.sync', $selectedProject) }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm space-y-5">
            @csrf
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <div class="text-xs font-mono text-slate-400">{{ $selectedProject->project_code }} &bull; {{ $selectedProject->customer?->company_name ?: $selectedProject->customer?->contact_name }}</div>
                    <h2 class="text-lg font-extrabold text-[#0B1F3A]">{{ $selectedProject->title }}</h2>
                </div>
                <a href="{{ route('admin.projects.edit', $selectedProject) }}" class="text-xs font-bold text-[#F4511E] hover:underline">Edit Project Details</a>
            </div>

            @include('admin.projects.partials.payment-schedule-builder', [
                'toggleable' => false,
                'initialMilestones' => $existingSchedule,
                'projectBudget' => (float) ($selectedProject->budget ?? 0),
                'currency' => $selectedProject->currency ?: 'INR',
            ])

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0B1F3A] hover:bg-[#132f57] text-white text-xs font-extrabold cursor-pointer">
                    Save Payment Schedule
                </button>
            </div>
        </form>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-[#E8ECF3] flex items-center justify-between">
                <h3 class="text-sm font-extrabold text-[#0B1F3A]">Saved Milestones &amp; Invoice Status</h3>
                <span class="text-xs text-slate-500">{{ $billableMilestones->count() }} milestone(s)</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                        <tr>
                            <th class="px-4 py-3">Milestone</th>
                            <th class="px-4 py-3">Mode</th>
                            <th class="px-4 py-3">Amount</th>
                            <th class="px-4 py-3">Due Date</th>
                            <th class="px-4 py-3">Payment Status</th>
                            <th class="px-4 py-3">Invoice</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8ECF3]">
                        @forelse($billableMilestones as $ms)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-bold text-[#0B1F3A]">{{ $ms->title }}</div>
                                    @if($ms->description)
                                        <div class="text-[11px] text-slate-400">{{ $ms->description }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 uppercase">
                                    {{ $ms->billing_type }}
                                    @if($ms->billing_type === 'percentage') ({{ number_format((float) $ms->billing_percentage, 2) }}%) @endif
                                </td>
                                <td class="px-4 py-3 font-bold text-[#0B1F3A]">{{ $selectedProject->currency ?: 'INR' }} {{ number_format($billingService->resolveMilestoneAmount($ms), 2) }}</td>
                                <td class="px-4 py-3">{{ $ms->due_date?->format('d M Y') ?? '—' }}</td>
                                <td class="px-4 py-3">
                                    @if($ms->payment_status === 'paid')
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold uppercase text-[10px]">Paid</span>
                                    @elseif($ms->payment_status === 'invoiced')
                                        <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 font-bold uppercase text-[10px]">Invoiced</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 font-bold uppercase text-[10px]">Unpaid</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if($ms->invoice)
                                        <a href="{{ route('admin.invoices.show', $ms->invoice) }}" class="font-mono font-bold text-[#F4511E] hover:underline">{{ $ms->invoice->invoice_number }}</a>
                                        <span class="text-[10px] uppercase text-slate-400 ml-1">({{ $ms->invoice->status }})</span>
                                    @else
                                        <span class="text-slate-400">Not generated</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right space-x-2">
                                    @if(!$ms->invoice_id && $ms->payment_status !== 'paid')
                                        <form method="POST" action="{{ route('admin.payment-gateway.milestones.invoice', $ms) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#0B1F3A] text-white font-bold hover:bg-[#132f57] cursor-pointer">
                                                Generate Invoice
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.payment-gateway.milestones.destroy', $ms) }}" class="inline"
                                              onsubmit="return confirm('Delete unpaid milestone {{ addslashes($ms->title) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-red-200 text-red-600 font-bold hover:bg-red-50 cursor-pointer">
                                                Delete
                                            </button>
                                        </form>
                                    @elseif($ms->payment_status === 'paid')
                                        <span class="text-[11px] font-bold text-emerald-600">Immutable (Paid)</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">No billable milestones saved yet. Use the builder above to create a schedule.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-8 text-center text-xs text-slate-400">Create a project first to manage payment milestones.</div>
    @endif
</div>
@endsection
