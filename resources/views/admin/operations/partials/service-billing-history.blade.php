@php
    $serviceModel->loadMissing([
        'invoices.payments.receipt',
        'invoices.gatewayTransactions',
        'renewals.invoice.payments.receipt',
        'renewals.invoice.gatewayTransactions',
    ]);

    $allInvoices = collect();
    foreach ($serviceModel->invoices as $inv) {
        $allInvoices->put($inv->id, ['invoice' => $inv, 'renewal' => null]);
    }
    foreach ($serviceModel->renewals as $ren) {
        if ($ren->invoice) {
            $allInvoices->put($ren->invoice->id, ['invoice' => $ren->invoice, 'renewal' => $ren]);
        }
    }
    $historyGroups = $allInvoices->values()->sortByDesc(fn ($row) => $row['invoice']->invoice_date?->timestamp ?? $row['invoice']->id)->values();
    $openInvoice = $historyGroups->pluck('invoice')->first(fn ($inv) => !in_array($inv->status, ['draft', 'paid', 'cancelled'], true) && (float) $inv->balance_due > 0);
@endphp

<div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 shadow-xs space-y-5" x-data="{ showManualModal: false }">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#E8ECF3] pb-4">
        <div>
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Payment &amp; Renewal History</h2>
            <p class="text-xs text-slate-500">Invoices, verified manual/online payments, gateway references, and official documents.</p>
        </div>
        @if($openInvoice)
            <div class="flex flex-wrap items-center gap-2">
                @can('create', \App\Models\Payment::class)
                    <button type="button" @click="showManualModal = !showManualModal"
                            class="px-3.5 py-2 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold cursor-pointer transition">
                        Record Manual Payment
                    </button>
                @endcan
                @can('send', $openInvoice)
                    <form method="POST" action="{{ route('admin.invoices.send', $openInvoice) }}" class="inline">
                        @csrf
                        <button type="submit" class="px-3.5 py-2 rounded-xl bg-[#0B1F3A] hover:bg-[#172B45] text-white text-xs font-bold cursor-pointer transition">
                            Send Customer Payment Link
                        </button>
                    </form>
                @endcan
            </div>
        @endif
    </div>

    @if($openInvoice)
        <div x-show="showManualModal" x-cloak class="rounded-2xl border border-[#E8ECF3] bg-[#F5F6FC] p-5 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#0B1F3A]">
                    Record Manual Payment for {{ $openInvoice->invoice_number }} (Balance: {{ $openInvoice->currency }} {{ number_format((float) $openInvoice->balance_due, 2) }})
                </h3>
                <button type="button" @click="showManualModal = false" class="text-xs font-bold text-slate-500 hover:text-[#0B1F3A] cursor-pointer">Close</button>
            </div>
            <form method="POST" action="{{ route('admin.invoices.payments.store', $openInvoice) }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-600 mb-1">Payment Amount *</label>
                    <input type="number" step="0.01" min="0.01" max="{{ (float) $openInvoice->balance_due }}" name="amount" value="{{ (float) $openInvoice->balance_due }}" required class="w-full rounded-xl border border-[#E8ECF3] bg-white px-3 py-2">
                </div>
                <div>
                    <label class="block font-bold text-slate-600 mb-1">Payment Date *</label>
                    <input type="date" name="payment_date" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-[#E8ECF3] bg-white px-3 py-2">
                </div>
                <div>
                    <label class="block font-bold text-slate-600 mb-1">Payment Method *</label>
                    <select name="payment_method" required class="w-full rounded-xl border border-[#E8ECF3] bg-white px-3 py-2">
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="upi">UPI</option>
                        <option value="cash">Cash</option>
                        <option value="cheque">Cheque</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-600 mb-1">Transaction / Reference ID</label>
                    <input type="text" name="transaction_reference" class="w-full rounded-xl border border-[#E8ECF3] bg-white px-3 py-2" placeholder="UTR / Cheque #">
                </div>
                <div>
                    <label class="block font-bold text-slate-600 mb-1">Payment Proof (PDF/Image)</label>
                    <input type="file" name="proof_file" accept=".pdf,.jpg,.jpeg,.png,.webp" class="w-full rounded-xl border border-[#E8ECF3] bg-white px-3 py-1.5">
                </div>
                <div>
                    <label class="block font-bold text-slate-600 mb-1">Admin Notes</label>
                    <input type="text" name="internal_notes" class="w-full rounded-xl border border-[#E8ECF3] bg-white px-3 py-2" placeholder="Optional notes">
                </div>
                <div class="sm:col-span-3 flex flex-wrap items-center justify-between gap-3 pt-2">
                    <label class="inline-flex items-center gap-2 font-bold text-[#0B1F3A] cursor-pointer">
                        <input type="checkbox" name="verify_now" value="1" checked class="rounded border-slate-300 text-[#F4511E]">
                        <span>Confirm &amp; verify payment immediately</span>
                    </label>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white font-bold cursor-pointer">Save Payment</button>
                </div>
            </form>
        </div>
    @endif

    <div class="space-y-4">
        @forelse($historyGroups as $row)
            @php
                $inv = $row['invoice'];
                $ren = $row['renewal'];
                $pays = $inv->payments;
                $txns = $inv->gatewayTransactions;
            @endphp
            <div class="rounded-2xl border border-[#E8ECF3] overflow-hidden text-xs">
                <div class="bg-[#F5F6FC] px-4 py-3 border-b border-[#E8ECF3] flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-3">
                        @if($ren)
                            <span class="font-mono font-extrabold text-[#0B1F3A]">{{ $ren->renewal_number }}</span>
                        @endif
                        <span class="font-mono font-bold text-[#F4511E]">{{ $inv->invoice_number }}</span>
                        <span class="text-slate-500">Issued {{ $inv->invoice_date?->format('d M Y') ?? '—' }}</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-1 rounded-lg border text-[10px] font-bold uppercase {{ $inv->status === 'paid' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                            {{ str_replace('_', ' ', $inv->status) }}
                        </span>
                        <a href="{{ route('admin.invoices.show', $inv) }}" class="px-3 py-1.5 rounded-lg bg-white border border-[#E8ECF3] font-bold text-[#0B1F3A]">View Invoice</a>
                        <a href="{{ route('admin.invoices.pdf', $inv) }}" class="px-3 py-1.5 rounded-lg bg-[#0B1F3A] text-white font-bold">Download Invoice PDF</a>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-4 px-4 py-2.5 bg-white border-b border-[#E8ECF3]">
                    <div><span class="text-slate-400">Invoice:</span> <strong>{{ $inv->currency }} {{ number_format((float) $inv->grand_total, 2) }}</strong></div>
                    <div><span class="text-slate-400">Verified Paid:</span> <strong class="text-emerald-700">{{ $inv->currency }} {{ number_format((float) $inv->paid_amount, 2) }}</strong></div>
                    <div><span class="text-slate-400">Balance:</span> <strong class="{{ (float) $inv->balance_due > 0 ? 'text-[#F4511E]' : 'text-emerald-700' }}">{{ $inv->currency }} {{ number_format((float) $inv->balance_due, 2) }}</strong></div>
                </div>
                <div class="divide-y divide-[#E8ECF3]">
                    @foreach($pays as $p)
                        <div class="px-4 py-2.5 flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <span class="font-mono font-bold text-[#0B1F3A]">{{ $p->payment_reference }}</span>
                                <span class="ml-1 px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $p->status === 'verified' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $p->status }}</span>
                                <span class="ml-2 font-bold">{{ $p->currency }} {{ number_format((float) $p->amount, 2) }}</span>
                                <span class="text-slate-500 ml-2">{{ $p->payment_date?->format('d M Y') }} &bull; {{ strtoupper(str_replace('_', ' ', (string) $p->payment_method)) }}</span>
                                @if($p->gateway_payment_id || $p->transaction_reference)
                                    <span class="font-mono text-slate-400 ml-2">{{ $p->gateway_payment_id ?: $p->transaction_reference }}</span>
                                @endif
                            </div>
                            <div class="flex items-center gap-2">
                                @if($p->status === 'verified' && $p->receipt)
                                    <span class="px-2.5 py-1 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 font-mono font-bold">{{ $p->receipt->receipt_number }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                    @foreach($txns->where('status', '!=', 'captured') as $t)
                        <div class="px-4 py-2 bg-slate-50 text-[11px] flex flex-wrap items-center justify-between gap-2">
                            <span><strong class="font-mono">{{ $t->transaction_uid }}</strong> ({{ strtoupper((string) $t->status) }}) &bull; {{ $t->gateway_order_id }}</span>
                            <span class="text-slate-400">{{ $t->failure_reason ?: 'Pending / Incomplete' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <p class="text-xs text-slate-400 text-center py-4">No initial or renewal invoices recorded for this service.</p>
        @endforelse
    </div>
</div>
