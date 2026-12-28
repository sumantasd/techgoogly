<div class="rounded-2xl border border-[#E8ECF3] bg-[#F5F6FC]/70 p-5 space-y-4"
     x-data="{ method: '{{ old('payment_collection_method', 'none') }}', taxType: '{{ old('tax_type', 'none') }}' }">
    <div>
        <h3 class="text-sm font-extrabold text-[#0B1F3A]">Initial Service Billing &amp; Payment Collection</h3>
        <p class="text-[11px] text-slate-500">Optionally generate an initial invoice for online customer payment or record an offline/manual payment.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Payment Collection Method</label>
            <select name="payment_collection_method" x-model="method" class="w-full rounded-xl border border-[#E8ECF3] bg-white px-3 py-2 text-xs font-bold">
                <option value="none">No Initial Invoice (Record Asset Only)</option>
                <option value="online">Customer Online Payment</option>
                <option value="manual">Admin Manual Payment</option>
            </select>
        </div>
        <div x-show="method !== 'none'">
            <label class="block text-xs font-bold text-slate-600 mb-1">Initial Payment Amount *</label>
            <input type="number" step="0.01" min="0" name="initial_payment_amount" value="{{ old('initial_payment_amount') }}"
                   class="w-full rounded-xl border border-[#E8ECF3] bg-white px-3 py-2 text-xs" placeholder="0.00">
        </div>
        <div x-show="method !== 'none'">
            <label class="block text-xs font-bold text-slate-600 mb-1">Payment Due Date</label>
            <input type="date" name="payment_due_date" value="{{ old('payment_due_date', now()->addDays(7)->toDateString()) }}"
                   class="w-full rounded-xl border border-[#E8ECF3] bg-white px-3 py-2 text-xs">
        </div>
    </div>

    <div x-show="method === 'online'" class="rounded-xl bg-blue-50 border border-blue-200 px-4 py-3 text-xs font-semibold text-blue-900">
        An invoice will be generated and made available for online payment.
    </div>
    <div x-show="method === 'manual'" class="rounded-xl bg-amber-50 border border-amber-200 px-4 py-3 text-xs font-semibold text-amber-900">
        Create the invoice first, then record the actual amount received from the customer.
    </div>

    <div x-show="method !== 'none'" class="grid grid-cols-1 sm:grid-cols-4 gap-3 pt-2 border-t border-[#E8ECF3]">
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Tax / GST</label>
            <select name="tax_type" x-model="taxType" class="w-full rounded-xl border border-[#E8ECF3] bg-white px-3 py-2 text-xs">
                <option value="none">No GST</option>
                <option value="cgst_sgst">CGST + SGST</option>
                <option value="igst">IGST</option>
            </select>
        </div>
        <div x-show="taxType === 'cgst_sgst'">
            <label class="block text-xs font-bold text-slate-600 mb-1">CGST (%)</label>
            <input type="number" step="0.01" min="0" name="cgst_rate" value="{{ old('cgst_rate', 9) }}" class="w-full rounded-xl border border-[#E8ECF3] bg-white px-3 py-2 text-xs">
        </div>
        <div x-show="taxType === 'cgst_sgst'">
            <label class="block text-xs font-bold text-slate-600 mb-1">SGST (%)</label>
            <input type="number" step="0.01" min="0" name="sgst_rate" value="{{ old('sgst_rate', 9) }}" class="w-full rounded-xl border border-[#E8ECF3] bg-white px-3 py-2 text-xs">
        </div>
        <div x-show="taxType === 'igst'">
            <label class="block text-xs font-bold text-slate-600 mb-1">IGST (%)</label>
            <input type="number" step="0.01" min="0" name="igst_rate" value="{{ old('igst_rate', 18) }}" class="w-full rounded-xl border border-[#E8ECF3] bg-white px-3 py-2 text-xs">
        </div>
        <div class="sm:col-span-4">
            <label class="block text-xs font-bold text-slate-600 mb-1">Initial Service Billing Details</label>
            <input type="text" name="initial_service_details" value="{{ old('initial_service_details') }}" class="w-full rounded-xl border border-[#E8ECF3] bg-white px-3 py-2 text-xs" placeholder="Optional line-item description">
        </div>
    </div>

    <div x-show="method === 'manual'" class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-3 border-t border-[#E8ECF3]">
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Offline Payment Method</label>
            <select name="manual_payment_method" class="w-full rounded-xl border border-[#E8ECF3] bg-white px-3 py-2 text-xs">
                <option value="bank_transfer">Bank Transfer (NEFT/RTGS/IMPS)</option>
                <option value="upi">UPI</option>
                <option value="cash">Cash</option>
                <option value="cheque">Cheque</option>
                <option value="other">Other Offline Payment</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Amount Received</label>
            <input type="number" step="0.01" min="0" name="manual_amount_received" value="{{ old('manual_amount_received') }}" class="w-full rounded-xl border border-[#E8ECF3] bg-white px-3 py-2 text-xs" placeholder="Defaults to full invoice total">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Payment Date</label>
            <input type="date" name="manual_payment_date" value="{{ old('manual_payment_date', now()->toDateString()) }}" class="w-full rounded-xl border border-[#E8ECF3] bg-white px-3 py-2 text-xs">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Transaction / Reference #</label>
            <input type="text" name="manual_transaction_reference" value="{{ old('manual_transaction_reference') }}" class="w-full rounded-xl border border-[#E8ECF3] bg-white px-3 py-2 text-xs" placeholder="UTR / Cheque / Receipt ref">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Supporting Proof (Optional PDF/Image)</label>
            <input type="file" name="manual_proof" accept=".pdf,.jpg,.jpeg,.png,.webp" class="w-full rounded-xl border border-[#E8ECF3] bg-white px-3 py-1.5 text-xs">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Notes</label>
            <input type="text" name="manual_notes" value="{{ old('manual_notes') }}" class="w-full rounded-xl border border-[#E8ECF3] bg-white px-3 py-2 text-xs" placeholder="Payment notes">
        </div>
        <div class="sm:col-span-2">
            <label class="inline-flex items-center gap-2 text-xs font-bold text-[#0B1F3A] cursor-pointer">
                <input type="checkbox" name="confirm_manual_payment" value="1" class="rounded border-slate-300 text-[#F4511E]">
                <span>Confirm &amp; verify manual payment immediately (otherwise stays Pending Approval)</span>
            </label>
        </div>
    </div>
</div>
