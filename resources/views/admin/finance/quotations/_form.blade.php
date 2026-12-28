@php
    $isEdit = isset($quotation);
    $defaultItems = $isEdit
        ? $quotation->items->map(fn ($i) => [
            'item_name' => $i->item_name,
            'description' => $i->description ?? '',
            'quantity' => (float) $i->quantity,
            'unit_price' => (float) $i->unit_price,
        ])->values()->all()
        : [['item_name' => '', 'description' => '', 'quantity' => 1, 'unit_price' => 0]];

    $initialItems = old('items', $defaultItems);
    if (!is_array($initialItems) || count($initialItems) === 0) {
        $initialItems = [['item_name' => '', 'description' => '', 'quantity' => 1, 'unit_price' => 0]];
    }

    $initialState = [
        'items' => array_values($initialItems),
        'currency' => old('currency', $isEdit ? $quotation->currency : 'INR'),
        'discountType' => old('discount_type', $isEdit ? $quotation->discount_type : 'none'),
        'discountValue' => (float) old('discount_value', $isEdit ? $quotation->discount_value : 0),
        'taxType' => old('tax_type', $isEdit ? $quotation->tax_type : 'cgst_sgst'),
        'cgstRate' => (float) old('cgst_rate', $isEdit ? $quotation->cgst_rate : 9),
        'sgstRate' => (float) old('sgst_rate', $isEdit ? $quotation->sgst_rate : 9),
        'igstRate' => (float) old('igst_rate', $isEdit ? $quotation->igst_rate : 18),
    ];

    $displayQuotationNumber = $isEdit ? $quotation->quotation_number : ($nextQuotationNumber ?? 'QTN-' . date('Y') . '-XXXX');
    $displayDate = $isEdit ? ($quotation->created_at?->format('d M Y') ?? now()->format('d M Y')) : now()->format('d M Y');
    $displayStatus = $isEdit ? strtoupper($quotation->status) : 'DRAFT';
@endphp

<div class="max-w-6xl mx-auto space-y-6" x-data="quotationForm({{ json_encode($initialState) }})">
    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 border border-[#E8ECF3] shadow-xs">
        <div>
            <div class="flex items-center gap-2.5">
                <span class="px-2.5 py-0.5 rounded-full bg-[#F5F6FC] border border-[#E8ECF3] text-[11px] font-mono font-bold text-[#0B1F3A]">
                    {{ $displayQuotationNumber }}
                </span>
                <span class="px-2.5 py-0.5 rounded-full bg-orange-50 text-[#F4511E] text-[10px] font-mono font-bold uppercase">
                    {{ $displayStatus }}
                </span>
            </div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1.5 tracking-tight">
                {{ $isEdit ? 'Edit Quotation' : 'Create Corporate Quotation' }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                Configure line items, discounts, and GST. All totals are verified server-side on save.
            </p>
        </div>

        <a href="{{ $isEdit ? route('admin.quotations.show', $quotation) : route('admin.quotations.index') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] hover:bg-slate-200/70 text-xs font-bold text-[#0B1F3A] transition self-start sm:self-auto">
            &larr; Back
        </a>
    </div>

    @if($errors->any())
        <div class="rounded-2xl bg-rose-50 border border-rose-200 px-5 py-4 text-xs text-rose-800 space-y-1">
            <div class="font-extrabold uppercase tracking-wider text-rose-900">Please fix the following errors:</div>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ $isEdit ? route('admin.quotations.update', $quotation) : route('admin.quotations.store') }}"
          class="space-y-6">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <!-- 1. Quotation Information -->
        <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-7 shadow-xs space-y-5">
            <div class="flex items-center justify-between border-b border-[#E8ECF3] pb-3.5">
                <div>
                    <h2 class="text-sm font-extrabold text-[#0B1F3A] uppercase tracking-wider">1. Quotation Information</h2>
                    <p class="text-[11px] text-slate-500 mt-0.5">Core document metadata, client assignment, and validity window.</p>
                </div>
                <span class="text-[11px] text-slate-400">Required fields marked <span class="text-rose-600 font-bold">*</span></span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
                <div class="sm:col-span-2 lg:col-span-3 space-y-1.5">
                    <label for="qtn_title" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">
                        Quotation Title <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" id="qtn_title" name="title" value="{{ old('title', $isEdit ? $quotation->title : '') }}" required
                           placeholder="e.g. Custom ERP & Client Portal Development"
                           class="w-full rounded-xl border {{ $errors->has('title') ? 'border-rose-400' : 'border-[#E8ECF3]' }} bg-[#F5F6FC] px-3.5 py-2.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                    @error('title')<p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>@enderror
                </div>

                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Quotation Number</label>
                    <input type="text" value="{{ $displayQuotationNumber }}" readonly
                           class="w-full rounded-xl border border-[#E8ECF3] bg-slate-100 px-3.5 py-2.5 text-xs font-mono font-bold text-slate-600 cursor-not-allowed">
                    @if(!$isEdit)
                        <p class="text-[10px] text-slate-400">Auto-assigned on save</p>
                    @endif
                </div>

                <div class="sm:col-span-2 space-y-1.5">
                    <label for="qtn_customer" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">
                        Customer <span class="text-rose-600">*</span>
                    </label>
                    <select id="qtn_customer" name="customer_id" required
                            class="w-full rounded-xl border {{ $errors->has('customer_id') ? 'border-rose-400' : 'border-[#E8ECF3]' }} bg-[#F5F6FC] px-3.5 py-2.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                        <option value="">-- Select Customer --</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" @selected((int) old('customer_id', $isEdit ? $quotation->customer_id : 0) === (int) $c->id)>
                                {{ $c->company_name ?: $c->contact_name }} ({{ $c->customer_code }})
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id')<p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2 space-y-1.5">
                    <label for="qtn_project" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">
                        Linked Project <span class="text-slate-400 font-normal normal-case">(Optional)</span>
                    </label>
                    <select id="qtn_project" name="project_id"
                            class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 py-2.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                        <option value="">-- None (Standalone Quotation) --</option>
                        @foreach($projects as $p)
                            <option value="{{ $p->id }}" @selected((int) old('project_id', $isEdit ? $quotation->project_id : 0) === (int) $p->id)>
                                {{ $p->project_code }} — {{ $p->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label for="qtn_currency" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Currency</label>
                    <select id="qtn_currency" name="currency" x-model="currency"
                            class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 py-2.5 text-sm font-semibold text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                        <option value="INR">INR (₹)</option>
                        <option value="USD">USD ($)</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Quotation Date</label>
                    <input type="text" value="{{ $displayDate }}" readonly
                           class="w-full rounded-xl border border-[#E8ECF3] bg-slate-100 px-3.5 py-2.5 text-sm font-medium text-slate-600 cursor-not-allowed">
                </div>

                <div class="space-y-1.5">
                    <label for="qtn_valid_until" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Valid Until</label>
                    <input type="date" id="qtn_valid_until" name="valid_until"
                           value="{{ old('valid_until', $isEdit ? $quotation->valid_until?->format('Y-m-d') : now()->addDays(15)->toDateString()) }}"
                           class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 py-2.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                </div>

                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Status</label>
                    <div class="w-full rounded-xl border border-[#E8ECF3] bg-slate-100 px-3.5 py-2.5 text-xs font-mono font-bold text-[#0B1F3A]">
                        {{ $displayStatus }}
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Line Items -->
        <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-7 shadow-xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#E8ECF3] pb-3.5">
                <div>
                    <h2 class="text-sm font-extrabold text-[#0B1F3A] uppercase tracking-wider">2. Line Items</h2>
                    <p class="text-[11px] text-slate-500 mt-0.5">Add deliverables, services, quantities, and unit pricing.</p>
                </div>
                <button type="button" @click="addItem()"
                        class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-[#0B1F3A] hover:bg-[#172B45] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                    <span>+ Add Item</span>
                </button>
            </div>

            <!-- Desktop Column Headers -->
            <div class="hidden lg:grid lg:grid-cols-12 gap-3 px-3 text-[10px] font-mono font-bold uppercase tracking-wider text-slate-400">
                <div class="col-span-3">Item / Service Name <span class="text-rose-600">*</span></div>
                <div class="col-span-4">Description</div>
                <div class="col-span-1 text-right">Qty <span class="text-rose-600">*</span></div>
                <div class="col-span-2 text-right">Unit Price <span class="text-rose-600">*</span></div>
                <div class="col-span-1 text-right">Line Total</div>
                <div class="col-span-1 text-right">Action</div>
            </div>

            <div class="space-y-3">
                <template x-for="(item, idx) in items" :key="idx">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 p-4 lg:p-3 rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] items-start transition">
                        <div class="lg:col-span-3 space-y-1">
                            <label class="lg:hidden block text-[10px] font-bold uppercase text-slate-500">Item / Service Name *</label>
                            <input type="text" :name="'items['+idx+'][item_name]'" x-model="item.item_name" required
                                   placeholder="e.g. Custom Web Application"
                                   class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs font-semibold text-[#0B1F3A] bg-white focus:outline-none focus:border-[#0B1F3A]">
                        </div>

                        <div class="lg:col-span-4 space-y-1">
                            <label class="lg:hidden block text-[10px] font-bold uppercase text-slate-500">Description</label>
                            <textarea rows="2" :name="'items['+idx+'][description]'" x-model="item.description"
                                      placeholder="Scope, deliverables, or technical specifications..."
                                      class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs text-slate-700 bg-white focus:outline-none focus:border-[#0B1F3A] resize-y"></textarea>
                        </div>

                        <div class="grid grid-cols-2 lg:contents gap-3">
                            <div class="lg:col-span-1 space-y-1">
                                <label class="lg:hidden block text-[10px] font-bold uppercase text-slate-500">Qty *</label>
                                <input type="number" step="0.01" min="0.01" :name="'items['+idx+'][quantity]'" x-model.number="item.quantity" required
                                       class="w-full rounded-xl border border-[#E8ECF3] px-2.5 py-2 text-xs font-mono text-right text-[#0B1F3A] bg-white focus:outline-none focus:border-[#0B1F3A]">
                            </div>

                            <div class="lg:col-span-2 space-y-1">
                                <label class="lg:hidden block text-[10px] font-bold uppercase text-slate-500">Unit Price *</label>
                                <input type="number" step="0.01" min="0" :name="'items['+idx+'][unit_price]'" x-model.number="item.unit_price" required
                                       class="w-full rounded-xl border border-[#E8ECF3] px-2.5 py-2 text-xs font-mono text-right text-[#0B1F3A] bg-white focus:outline-none focus:border-[#0B1F3A]">
                            </div>
                        </div>

                        <div class="lg:col-span-1 flex items-center justify-between lg:justify-end pt-1 lg:pt-2">
                            <span class="lg:hidden text-[10px] font-bold uppercase text-slate-500">Line Total</span>
                            <span class="text-xs font-mono font-extrabold text-[#0B1F3A]" x-text="formatMoney(lineTotal(item))"></span>
                        </div>

                        <div class="lg:col-span-1 flex items-center justify-end pt-1 lg:pt-1.5">
                            <button type="button" x-show="items.length > 1" @click="removeItem(idx)"
                                    class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white text-[11px] font-bold transition cursor-pointer"
                                    title="Remove item">
                                Remove
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            <div class="flex items-center justify-between pt-3 border-t border-[#E8ECF3] text-xs">
                <span class="text-slate-500 font-medium">
                    <span class="font-bold text-[#0B1F3A]" x-text="items.length"></span> line item(s)
                </span>
                <div class="font-mono font-extrabold text-sm text-[#0B1F3A]">
                    Subtotal: <span x-text="formatMoney(subtotal())"></span>
                </div>
            </div>
        </div>

        <!-- 3. Discount & GST Configuration + Live Summary -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-7 bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-7 shadow-xs space-y-5">
                <div class="border-b border-[#E8ECF3] pb-3.5">
                    <h2 class="text-sm font-extrabold text-[#0B1F3A] uppercase tracking-wider">3. Discount &amp; GST Configuration</h2>
                    <p class="text-[11px] text-slate-500 mt-0.5">Configure commercial discounts and applicable Indian GST mode.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="space-y-1.5">
                        <label for="qtn_discount_type" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Discount Type</label>
                        <select id="qtn_discount_type" name="discount_type" x-model="discountType"
                                class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 py-2.5 text-xs font-semibold text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A]">
                            <option value="none">None</option>
                            <option value="percentage">Percentage (%)</option>
                            <option value="fixed">Fixed Amount</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="qtn_discount_value" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">
                            Discount Value <span x-show="discountType === 'percentage'">(%)</span>
                        </label>
                        <input type="number" step="0.01" min="0" :max="discountType === 'percentage' ? 100 : null"
                               id="qtn_discount_value" name="discount_value" x-model.number="discountValue"
                               :disabled="discountType === 'none'"
                               class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] disabled:bg-slate-100 disabled:text-slate-400 px-3 py-2.5 text-xs font-mono text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A]">
                    </div>

                    <div class="sm:col-span-2 space-y-1.5">
                        <label for="qtn_tax_type" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">GST Mode</label>
                        <select id="qtn_tax_type" name="tax_type" x-model="taxType"
                                class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 py-2.5 text-xs font-semibold text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A]">
                            <option value="cgst_sgst">CGST + SGST (Intra-State)</option>
                            <option value="igst">IGST (Inter-State)</option>
                            <option value="none">No GST</option>
                        </select>
                    </div>

                    <div x-show="taxType === 'cgst_sgst'" class="space-y-1.5">
                        <label for="qtn_cgst" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">CGST (%)</label>
                        <input type="number" step="0.01" min="0" max="50" id="qtn_cgst" name="cgst_rate" x-model.number="cgstRate"
                               class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 py-2.5 text-xs font-mono text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A]">
                    </div>

                    <div x-show="taxType === 'cgst_sgst'" class="space-y-1.5">
                        <label for="qtn_sgst" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">SGST (%)</label>
                        <input type="number" step="0.01" min="0" max="50" id="qtn_sgst" name="sgst_rate" x-model.number="sgstRate"
                               class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 py-2.5 text-xs font-mono text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A]">
                    </div>

                    <div x-show="taxType === 'igst'" class="sm:col-span-2 space-y-1.5">
                        <label for="qtn_igst" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">IGST (%)</label>
                        <input type="number" step="0.01" min="0" max="50" id="qtn_igst" name="igst_rate" x-model.number="igstRate"
                               class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 py-2.5 text-xs font-mono text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A]">
                    </div>
                </div>
            </div>

            <!-- Live Calculation Summary -->
            <div class="lg:col-span-5 bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-7 shadow-xs flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="border-b border-[#E8ECF3] pb-3.5 flex items-center justify-between">
                        <h2 class="text-sm font-extrabold text-[#0B1F3A] uppercase tracking-wider">Live Calculation Summary</h2>
                        <span class="px-2 py-0.5 rounded bg-[#F5F6FC] text-[10px] font-mono font-bold text-[#0B1F3A]" x-text="currency"></span>
                    </div>

                    <div class="space-y-2.5 text-xs">
                        <div class="flex justify-between text-slate-600">
                            <span>Subtotal</span>
                            <span class="font-mono font-bold text-[#0B1F3A]" x-text="formatMoney(subtotal())"></span>
                        </div>
                        <div class="flex justify-between text-emerald-700" x-show="discountAmount() > 0">
                            <span>Discount</span>
                            <span class="font-mono font-bold" x-text="'- ' + formatMoney(discountAmount())"></span>
                        </div>
                        <div class="flex justify-between text-slate-600 pt-1 border-t border-dashed border-[#E8ECF3]">
                            <span>Taxable Amount</span>
                            <span class="font-mono font-bold text-[#0B1F3A]" x-text="formatMoney(taxableAmount())"></span>
                        </div>
                        <div class="flex justify-between text-slate-600" x-show="taxType === 'cgst_sgst' && cgstAmount() > 0">
                            <span>CGST (<span x-text="clampRate(cgstRate)"></span>%)</span>
                            <span class="font-mono font-semibold text-[#0B1F3A]" x-text="formatMoney(cgstAmount())"></span>
                        </div>
                        <div class="flex justify-between text-slate-600" x-show="taxType === 'cgst_sgst' && sgstAmount() > 0">
                            <span>SGST (<span x-text="clampRate(sgstRate)"></span>%)</span>
                            <span class="font-mono font-semibold text-[#0B1F3A]" x-text="formatMoney(sgstAmount())"></span>
                        </div>
                        <div class="flex justify-between text-slate-600" x-show="taxType === 'igst' && igstAmount() > 0">
                            <span>IGST (<span x-text="clampRate(igstRate)"></span>%)</span>
                            <span class="font-mono font-semibold text-[#0B1F3A]" x-text="formatMoney(igstAmount())"></span>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl bg-[#0B1F3A] text-white p-4 flex items-center justify-between border-b-4 border-[#F4511E]">
                    <div>
                        <div class="text-[10px] font-mono uppercase tracking-wider text-slate-300">Grand Total</div>
                        <div class="text-[10px] text-slate-400">Inclusive of applicable taxes</div>
                    </div>
                    <div class="text-xl font-mono font-extrabold text-white" x-text="formatMoney(grandTotal())"></div>
                </div>
            </div>
        </div>

        <!-- 4. Partner Commission Configuration -->
        @php
            $commEnabled = (bool) old('partner_commission_enabled', $isEdit ? ($quotation->partner_commission_enabled ?? false) : false);
            $commPartnerId = (int) old('commission_partner_id', $isEdit ? ($quotation->commission_partner_id ?? 0) : 0);
            $commType = old('commission_type', $isEdit ? ($quotation->commission_type ?? 'percentage') : 'percentage');
            $commValue = old('commission_value', $isEdit ? ($quotation->commission_value ?? '') : '');
            $commBasis = old('commission_basis', $isEdit ? ($quotation->commission_basis ?? 'collected_amount') : 'collected_amount');
            $commNotes = old('commission_notes', $isEdit ? ($quotation->commission_notes ?? '') : '');
        @endphp
        <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-7 shadow-xs space-y-5"
             x-data="{
                 enabled: {{ $commEnabled ? 'true' : 'false' }},
                 partnerSearch: '',
                 commType: '{{ $commType }}'
             }">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#E8ECF3] pb-3.5">
                <div>
                    <h2 class="text-sm font-extrabold text-[#0B1F3A] uppercase tracking-wider">4. Partner Commission Configuration</h2>
                    <p class="text-[11px] text-slate-500 mt-0.5">Explicitly control whether a Partner earns commission on this quotation. Customer Partner assignment never enables commission automatically.</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider"
                      :class="enabled ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200'"
                      x-text="enabled ? 'Commission Enabled' : 'No Commission'"></span>
            </div>

            <div class="space-y-2 text-xs">
                <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Is Partner Commission Applicable?</label>
                <div class="flex flex-wrap gap-3">
                    <label class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border cursor-pointer transition"
                           :class="!enabled ? 'border-[#0B1F3A] bg-[#F5F6FC] font-bold text-[#0B1F3A]' : 'border-[#E8ECF3] bg-white text-slate-600'">
                        <input type="radio" name="partner_commission_enabled" value="0" @checked(!$commEnabled) @change="enabled = false" class="text-[#0B1F3A]">
                        <span>No (No Commission)</span>
                    </label>
                    <label class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border cursor-pointer transition"
                           :class="enabled ? 'border-[#F4511E] bg-orange-50/50 font-bold text-[#0B1F3A]' : 'border-[#E8ECF3] bg-white text-slate-600'">
                        <input type="radio" name="partner_commission_enabled" value="1" @checked($commEnabled) @change="enabled = true" class="text-[#F4511E]">
                        <span>Yes (Enable &amp; Configure Partner Commission)</span>
                    </label>
                </div>
            </div>

            <div x-show="enabled" x-cloak class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-3 border-t border-[#E8ECF3] text-xs">
                <div class="sm:col-span-2 space-y-1.5">
                    <label for="commission_partner_id" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">
                        Select Eligible Partner <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" x-model="partnerSearch" placeholder="Search partner by name or code..."
                           class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3 py-2 text-xs text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white mb-1.5">
                    <select id="commission_partner_id" name="commission_partner_id" :required="enabled"
                            class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 py-2.5 text-xs text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white">
                        <option value="">-- Select Partner --</option>
                        @foreach($partners ?? [] as $p)
                            @php $pLabel = ($p->company_name ?: $p->contact_name) . ' (' . $p->partner_code . ') — ' . ucfirst($p->status); @endphp
                            <option value="{{ $p->id }}"
                                    data-search="{{ strtolower($pLabel) }}"
                                    x-show="!partnerSearch || $el.dataset.search.includes(partnerSearch.toLowerCase())"
                                    @selected($commPartnerId === (int) $p->id)>
                                {{ $pLabel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label for="commission_type" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">
                        Calculation Type <span class="text-rose-600">*</span>
                    </label>
                    <select id="commission_type" name="commission_type" x-model="commType" :required="enabled"
                            class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 py-2.5 text-xs text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white">
                        <option value="percentage">Percentage (%)</option>
                        <option value="fixed">Fixed Amount (₹)</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label for="commission_value" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">
                        Commission Value <span class="text-rose-600">*</span>
                    </label>
                    <input id="commission_value" type="number" step="0.01" min="0.01" :max="commType === 'percentage' ? 100 : 9999999"
                           name="commission_value" value="{{ $commValue }}" :required="enabled"
                           :placeholder="commType === 'percentage' ? 'e.g. 10' : 'e.g. 1000'"
                           class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 py-2.5 text-xs font-mono text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white">
                </div>

                <div class="sm:col-span-2 space-y-1.5">
                    <label for="commission_basis" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">
                        Calculation Basis <span class="text-rose-600">*</span>
                    </label>
                    <select id="commission_basis" name="commission_basis" :required="enabled"
                            class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 py-2.5 text-xs text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white">
                        <option value="collected_amount" @selected($commBasis === 'collected_amount')>Collected Amount (Recommended — Paid Installments Only)</option>
                        <option value="invoice_total" @selected($commBasis === 'invoice_total')>Invoice Total</option>
                    </select>
                </div>

                <div class="sm:col-span-2 space-y-1.5">
                    <label for="commission_notes" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Commission Notes (Internal)</label>
                    <input id="commission_notes" type="text" name="commission_notes" value="{{ $commNotes }}"
                           placeholder="e.g. Special partner commission approved for this project."
                           class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 py-2.5 text-xs text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white">
                </div>
            </div>
        </div>

        <!-- 5. Terms & Customer Notes -->
        <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-7 shadow-xs space-y-5">
            <div class="border-b border-[#E8ECF3] pb-3.5">
                <h2 class="text-sm font-extrabold text-[#0B1F3A] uppercase tracking-wider">5. Terms &amp; Notes</h2>
                <p class="text-[11px] text-slate-500 mt-0.5">Clearly separate customer-facing terms from internal team notes.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 text-xs">
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label for="qtn_terms" class="font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Terms &amp; Conditions</label>
                        <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[10px] font-semibold">Shown on PDF</span>
                    </div>
                    <textarea id="qtn_terms" name="terms_conditions" rows="4"
                              placeholder="Payment schedule, delivery milestones, validity terms..."
                              class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 py-2.5 text-xs text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white">{{ old('terms_conditions', $isEdit ? $quotation->terms_conditions : '') }}</textarea>
                </div>

                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label for="qtn_customer_notes" class="font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Customer-Visible Notes</label>
                        <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[10px] font-semibold">Shown on PDF</span>
                    </div>
                    <textarea id="qtn_customer_notes" name="customer_notes" rows="4"
                              placeholder="Project summary, onboarding notes, or special inclusions for the client..."
                              class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 py-2.5 text-xs text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white">{{ old('customer_notes', $isEdit ? $quotation->customer_notes : '') }}</textarea>
                </div>

                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label for="qtn_internal_notes" class="font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Internal Admin Notes</label>
                        <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-semibold">Internal Only</span>
                    </div>
                    <textarea id="qtn_internal_notes" name="internal_notes" rows="4"
                              placeholder="Internal margin notes, approval context, or team remarks (never shown on PDF)..."
                              class="w-full rounded-xl border border-amber-200/80 bg-amber-50/40 px-3.5 py-2.5 text-xs text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white">{{ old('internal_notes', $isEdit ? $quotation->internal_notes : '') }}</textarea>
                </div>
            </div>
        </div>

        <!-- 5. Form Actions -->
        <div class="bg-white rounded-3xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="text-[11px] text-slate-500">
                Saved quotations start in <strong class="text-[#0B1F3A]">Draft</strong> status and can be previewed as PDF before sending to the customer.
            </p>
            <div class="flex flex-wrap items-center justify-end gap-3 w-full sm:w-auto">
                <a href="{{ $isEdit ? route('admin.quotations.show', $quotation) : route('admin.quotations.index') }}"
                   class="px-5 py-2.5 rounded-xl border border-[#E8ECF3] bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700 transition">
                    Cancel
                </a>
                @if(!$isEdit)
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl border border-[#0B1F3A] bg-white hover:bg-[#F5F6FC] text-xs font-bold text-[#0B1F3A] transition cursor-pointer">
                        Save as Draft
                    </button>
                @endif
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D93D0E] text-white text-xs sm:text-sm font-extrabold shadow-lg shadow-orange-200/40 transition cursor-pointer">
                    {{ $isEdit ? 'Update Quotation' : 'Create Quotation' }}
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    function quotationForm(initial) {
        return {
            items: initial.items || [{ item_name: '', description: '', quantity: 1, unit_price: 0 }],
            currency: initial.currency || 'INR',
            discountType: initial.discountType || 'none',
            discountValue: Number(initial.discountValue || 0),
            taxType: initial.taxType || 'cgst_sgst',
            cgstRate: Number(initial.cgstRate ?? 9),
            sgstRate: Number(initial.sgstRate ?? 9),
            igstRate: Number(initial.igstRate ?? 18),

            round2(val) {
                return Math.round((Number(val || 0) + Number.EPSILON) * 100) / 100;
            },
            clampRate(rate) {
                return Math.max(0, Math.min(50, this.round2(rate)));
            },
            addItem() {
                this.items.push({ item_name: '', description: '', quantity: 1, unit_price: 0 });
            },
            removeItem(idx) {
                if (this.items.length > 1) {
                    this.items.splice(idx, 1);
                }
            },
            lineTotal(item) {
                const qty = Math.max(0.01, this.round2(item.quantity));
                const price = Math.max(0, this.round2(item.unit_price));
                return this.round2(qty * price);
            },
            subtotal() {
                return this.round2(this.items.reduce((sum, item) => sum + this.lineTotal(item), 0));
            },
            discountAmount() {
                const sub = this.subtotal();
                const val = Math.max(0, this.round2(this.discountValue));
                if (this.discountType === 'percentage') {
                    return this.round2(sub * Math.min(100, val) / 100);
                }
                if (this.discountType === 'fixed') {
                    return Math.min(sub, val);
                }
                return 0;
            },
            taxableAmount() {
                return Math.max(0, this.round2(this.subtotal() - this.discountAmount()));
            },
            cgstAmount() {
                if (this.taxType !== 'cgst_sgst') return 0;
                return this.round2(this.taxableAmount() * this.clampRate(this.cgstRate) / 100);
            },
            sgstAmount() {
                if (this.taxType !== 'cgst_sgst') return 0;
                return this.round2(this.taxableAmount() * this.clampRate(this.sgstRate) / 100);
            },
            igstAmount() {
                if (this.taxType !== 'igst') return 0;
                return this.round2(this.taxableAmount() * this.clampRate(this.igstRate) / 100);
            },
            grandTotal() {
                return this.round2(this.taxableAmount() + this.cgstAmount() + this.sgstAmount() + this.igstAmount());
            },
            formatMoney(amount) {
                const symbol = this.currency === 'USD' ? '$' : '₹';
                const num = Number(amount || 0).toLocaleString('en-IN', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                });
                return symbol + ' ' + num;
            }
        };
    }
</script>
