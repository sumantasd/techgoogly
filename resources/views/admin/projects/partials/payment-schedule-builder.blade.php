@php
    $toggleable = $toggleable ?? false;
    $initiallyEnabled = old('payment_schedule_enabled', !empty($initialMilestones) ? '1' : ($toggleable ? '0' : '1'));
    $defaultMode = old('billing_mode', $initialMode ?? ($initialMilestones[0]['billing_type'] ?? 'percentage'));
    $budgetVal = (float) ($projectBudget ?? 0);
    $currencyCode = $currency ?? 'INR';
    $budgetSelector = $budgetInputSelector ?? null;

    $rows = old('milestones');
    if (!is_array($rows)) {
        $rows = !empty($initialMilestones) ? $initialMilestones : [
            ['id' => null, 'title' => 'Advance Payment', 'billing_percentage' => 40, 'billing_amount' => 0, 'due_date' => '', 'description' => '', 'payment_status' => 'unpaid', 'invoice_id' => null],
            ['id' => null, 'title' => 'Development Completion', 'billing_percentage' => 30, 'billing_amount' => 0, 'due_date' => '', 'description' => '', 'payment_status' => 'unpaid', 'invoice_id' => null],
            ['id' => null, 'title' => 'Final Delivery', 'billing_percentage' => 30, 'billing_amount' => 0, 'due_date' => '', 'description' => '', 'payment_status' => 'unpaid', 'invoice_id' => null],
        ];
    }
@endphp

<div class="rounded-2xl border border-[#E8ECF3] bg-[#F5F6FC]/60 p-5 space-y-4"
     x-data="{
        enabled: {{ $initiallyEnabled ? 'true' : 'false' }},
        mode: '{{ $defaultMode === 'fixed' ? 'fixed' : 'percentage' }}',
        budget: {{ $budgetVal }},
        currency: '{{ $currencyCode }}',
        rows: @js(array_values($rows)),
        init() {
            @if($budgetSelector)
            const budgetEl = document.querySelector(@js($budgetSelector));
            if (budgetEl) {
                this.budget = parseFloat(budgetEl.value || 0) || 0;
                budgetEl.addEventListener('input', () => {
                    this.budget = parseFloat(budgetEl.value || 0) || 0;
                });
            }
            const currEl = document.querySelector('select[name=currency]');
            if (currEl) {
                this.currency = currEl.value || 'INR';
                currEl.addEventListener('change', () => {
                    this.currency = currEl.value || 'INR';
                });
            }
            @endif
        },
        addRow() {
            this.rows.push({ id: null, title: '', billing_percentage: 0, billing_amount: 0, due_date: '', description: '', payment_status: 'unpaid', invoice_id: null });
        },
        removeRow(idx) {
            const r = this.rows[idx];
            if (r.payment_status === 'paid' || r.invoice_id) return;
            if (confirm('Remove this unpaid milestone from the schedule?')) {
                this.rows.splice(idx, 1);
            }
        },
        applyPreset() {
            if (this.rows.some(r => r.payment_status === 'paid' || r.invoice_id)) {
                alert('Cannot apply preset while paid or invoiced milestones exist.');
                return;
            }
            this.mode = 'percentage';
            this.rows = [
                { id: null, title: 'Advance Payment', billing_percentage: 40, billing_amount: 0, due_date: '', description: '', payment_status: 'unpaid', invoice_id: null },
                { id: null, title: 'Development Completion', billing_percentage: 30, billing_amount: 0, due_date: '', description: '', payment_status: 'unpaid', invoice_id: null },
                { id: null, title: 'Final Delivery', billing_percentage: 30, billing_amount: 0, due_date: '', description: '', payment_status: 'unpaid', invoice_id: null }
            ];
        },
        rowAmount(row) {
            if (this.mode === 'percentage') {
                return (this.budget * (parseFloat(row.billing_percentage || 0) / 100));
            }
            return parseFloat(row.billing_amount || 0);
        },
        totalPct() {
            return this.rows.reduce((sum, r) => sum + (parseFloat(r.billing_percentage || 0) || 0), 0);
        },
        totalAllocated() {
            return this.rows.reduce((sum, r) => sum + this.rowAmount(r), 0);
        },
        remainingAmount() {
            return Math.max(0, this.budget - this.totalAllocated());
        },
        fmt(val) {
            return (Number(val) || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
     }">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h3 class="text-sm font-extrabold text-[#0B1F3A]">Payment Schedule &amp; Milestones</h3>
            <p class="text-[11px] text-slate-500">Configure percentage-based (must total 100%) or fixed-amount milestones (within project budget).</p>
        </div>
        @if($toggleable)
            <label class="inline-flex items-center gap-2 text-xs font-bold text-[#0B1F3A] cursor-pointer">
                <input type="checkbox" name="payment_schedule_enabled" value="1" x-model="enabled" class="rounded border-slate-300 text-[#F4511E]">
                <span>Enable Payment Milestones</span>
            </label>
        @else
            <input type="hidden" name="payment_schedule_enabled" value="1">
        @endif
    </div>

    @if($errors->has('milestones'))
        <div class="rounded-xl bg-red-50 border border-red-200 px-3 py-2 text-xs font-bold text-red-700">
            {{ $errors->first('milestones') }}
        </div>
    @endif

    <div x-show="enabled" class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="inline-flex rounded-xl bg-white border border-[#E8ECF3] p-1">
                <button type="button" @click="mode = 'percentage'"
                        :class="mode === 'percentage' ? 'bg-[#0B1F3A] text-white' : 'text-slate-600 hover:text-[#0B1F3A]'"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer">
                    Percentage Based (%)
                </button>
                <button type="button" @click="mode = 'fixed'"
                        :class="mode === 'fixed' ? 'bg-[#0B1F3A] text-white' : 'text-slate-600 hover:text-[#0B1F3A]'"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer">
                    Fixed Amount
                </button>
                <input type="hidden" name="billing_mode" :value="mode">
            </div>

            <div class="flex flex-wrap gap-2">
                <button type="button" @click="applyPreset()"
                        class="px-3 py-1.5 rounded-xl border border-[#E8ECF3] bg-white hover:bg-slate-50 text-xs font-bold text-[#0B1F3A] cursor-pointer">
                    40% / 30% / 30% Preset
                </button>
                <button type="button" @click="addRow()"
                        class="px-3 py-1.5 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white text-xs font-bold cursor-pointer">
                    + Add Milestone
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="rounded-xl bg-white border border-[#E8ECF3] p-3">
                <div class="text-[10px] font-bold uppercase text-slate-400">Project Budget</div>
                <div class="text-sm font-extrabold text-[#0B1F3A] mt-0.5" x-text="currency + ' ' + fmt(budget)"></div>
            </div>
            <div class="rounded-xl bg-white border border-[#E8ECF3] p-3">
                <div class="text-[10px] font-bold uppercase text-slate-400">Allocated</div>
                <div class="text-sm font-extrabold mt-0.5"
                     :class="(mode === 'percentage' && Math.abs(totalPct() - 100) <= 0.01) || (mode === 'fixed' && (budget <= 0 || totalAllocated() <= budget + 0.01)) ? 'text-emerald-600' : 'text-red-600'">
                    <span x-show="mode === 'percentage'" x-text="totalPct().toFixed(2) + '% (' + currency + ' ' + fmt(totalAllocated()) + ')'"></span>
                    <span x-show="mode === 'fixed'" x-text="currency + ' ' + fmt(totalAllocated())"></span>
                </div>
            </div>
            <div class="rounded-xl bg-white border border-[#E8ECF3] p-3">
                <div class="text-[10px] font-bold uppercase text-slate-400">Remaining Unallocated</div>
                <div class="text-sm font-extrabold text-[#0B1F3A] mt-0.5">
                    <span x-show="mode === 'percentage'" x-text="(100 - totalPct()).toFixed(2) + '%'"></span>
                    <span x-show="mode === 'fixed'" x-text="currency + ' ' + fmt(remainingAmount())"></span>
                </div>
            </div>
        </div>

        <div class="space-y-3">
            <template x-for="(row, idx) in rows" :key="idx">
                <div class="rounded-xl bg-white border border-[#E8ECF3] p-4 space-y-3">
                    <input type="hidden" :name="`milestones[${idx}][id]`" :value="row.id || ''">
                    <input type="hidden" :name="`milestones[${idx}][billing_type]`" :value="mode">
                    <input type="hidden" :name="`milestones[${idx}][sort_order]`" :value="idx + 1">

                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-extrabold uppercase text-slate-400" x-text="'Milestone #' + (idx + 1)"></span>
                        <div class="flex items-center gap-2">
                            <span x-show="row.payment_status === 'paid'" class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold uppercase">Paid (Locked)</span>
                            <span x-show="row.payment_status !== 'paid' && row.invoice_id" class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[10px] font-bold uppercase">Invoiced</span>
                            <button type="button" x-show="row.payment_status !== 'paid' && !row.invoice_id" @click="removeRow(idx)"
                                    class="text-[11px] font-bold text-red-600 hover:underline cursor-pointer">
                                Remove
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                        <div class="sm:col-span-5">
                            <label class="block text-[11px] font-bold text-slate-500 mb-1">Title *</label>
                            <input type="text" :name="`milestones[${idx}][title]`" x-model="row.title" :readonly="row.payment_status === 'paid'" required
                                   class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs" placeholder="e.g. Advance Payment">
                        </div>
                        <div class="sm:col-span-3" x-show="mode === 'percentage'">
                            <label class="block text-[11px] font-bold text-slate-500 mb-1">Percentage (%) *</label>
                            <input type="number" step="0.01" min="0" max="100" :name="`milestones[${idx}][billing_percentage]`" x-model="row.billing_percentage" :readonly="row.payment_status === 'paid'"
                                   class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                            <div class="text-[10px] text-slate-400 mt-0.5" x-text="'≈ ' + currency + ' ' + fmt(rowAmount(row))"></div>
                        </div>
                        <div class="sm:col-span-3" x-show="mode === 'fixed'">
                            <label class="block text-[11px] font-bold text-slate-500 mb-1">Amount *</label>
                            <input type="number" step="0.01" min="0" :name="`milestones[${idx}][billing_amount]`" x-model="row.billing_amount" :readonly="row.payment_status === 'paid'"
                                   class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                        </div>
                        <div class="sm:col-span-4">
                            <label class="block text-[11px] font-bold text-slate-500 mb-1">Due Date</label>
                            <input type="date" :name="`milestones[${idx}][due_date]`" x-model="row.due_date" :readonly="row.payment_status === 'paid'"
                                   class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                        </div>
                        <div class="sm:col-span-12">
                            <label class="block text-[11px] font-bold text-slate-500 mb-1">Description</label>
                            <input type="text" :name="`milestones[${idx}][description]`" x-model="row.description" :readonly="row.payment_status === 'paid'"
                                   class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs" placeholder="Deliverable or payment condition">
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
