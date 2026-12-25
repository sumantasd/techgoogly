<?php

namespace App\Services\Finance;

use App\Models\ActivityLog;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Quotation;
use App\Models\Receipt;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FinancialCalculationService
{
    /**
     * Compute authoritative line totals, discount, GST, and grand total on the backend.
     */
    public function computeTotals(array $rawItems, array $config): array
    {
        $items = [];
        $subtotal = 0.0;

        foreach ($rawItems as $idx => $item) {
            $qty = max(0.01, round((float) ($item['quantity'] ?? 1), 2));
            $unitPrice = max(0.0, round((float) ($item['unit_price'] ?? 0), 2));
            $lineTotal = round($qty * $unitPrice, 2);
            $subtotal += $lineTotal;

            $items[] = [
                'item_name' => trim((string) ($item['item_name'] ?? 'Item')),
                'description' => isset($item['description']) ? trim((string) $item['description']) : null,
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
                'sort_order' => $idx,
            ];
        }

        $subtotal = round($subtotal, 2);
        $discountType = $config['discount_type'] ?? 'none';
        $discountValue = max(0.0, round((float) ($config['discount_value'] ?? 0), 2));

        $discountAmount = match ($discountType) {
            'percentage' => round($subtotal * min(100.0, $discountValue) / 100.0, 2),
            'fixed' => min($subtotal, $discountValue),
            default => 0.0,
        };

        $taxableAmount = max(0.0, round($subtotal - $discountAmount, 2));
        $taxType = $config['tax_type'] ?? 'none';

        $cgstRate = $taxType === 'cgst_sgst' ? max(0.0, min(50.0, round((float) ($config['cgst_rate'] ?? 0), 2))) : 0.0;
        $sgstRate = $taxType === 'cgst_sgst' ? max(0.0, min(50.0, round((float) ($config['sgst_rate'] ?? 0), 2))) : 0.0;
        $igstRate = $taxType === 'igst' ? max(0.0, min(50.0, round((float) ($config['igst_rate'] ?? 0), 2))) : 0.0;

        $cgstAmount = round($taxableAmount * $cgstRate / 100.0, 2);
        $sgstAmount = round($taxableAmount * $sgstRate / 100.0, 2);
        $igstAmount = round($taxableAmount * $igstRate / 100.0, 2);
        $taxAmount = round($cgstAmount + $sgstAmount + $igstAmount, 2);
        $grandTotal = round($taxableAmount + $taxAmount, 2);

        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'discount_type' => $discountType,
            'discount_value' => $discountValue,
            'discount_amount' => $discountAmount,
            'tax_type' => $taxType,
            'cgst_rate' => $cgstRate,
            'sgst_rate' => $sgstRate,
            'igst_rate' => $igstRate,
            'cgst_amount' => $cgstAmount,
            'sgst_amount' => $sgstAmount,
            'igst_amount' => $igstAmount,
            'tax_amount' => $taxAmount,
            'grand_total' => $grandTotal,
        ];
    }

    /**
     * Atomically convert an accepted quotation into an invoice, preventing duplicates.
     */
    public function convertQuotationToInvoice(Quotation $quotation, User $actor, array $overrides = []): Invoice
    {
        return DB::transaction(function () use ($quotation, $actor, $overrides) {
            $locked = Quotation::with(['items', 'customer', 'invoice'])->lockForUpdate()->findOrFail($quotation->id);

            if ($locked->invoice !== null || $locked->status === 'converted') {
                throw ValidationException::withMessages([
                    'quotation' => 'This quotation has already been converted to invoice ' . ($locked->invoice?->invoice_number ?? '') . '.',
                ]);
            }

            if ($locked->status !== 'accepted') {
                throw ValidationException::withMessages([
                    'quotation' => 'Only accepted quotations can be converted to an invoice.',
                ]);
            }

            $customer = $locked->customer;
            $invoice = Invoice::create([
                'invoice_number' => Invoice::generateNumber(),
                'quotation_id' => $locked->id,
                'customer_id' => $locked->customer_id,
                'project_id' => $locked->project_id,
                'created_by' => $actor->id,
                'title' => $overrides['title'] ?? $locked->title,
                'currency' => $locked->currency,
                'subtotal' => $locked->subtotal,
                'discount_type' => $locked->discount_type,
                'discount_value' => $locked->discount_value,
                'discount_amount' => $locked->discount_amount,
                'tax_type' => $locked->tax_type,
                'cgst_rate' => $locked->cgst_rate,
                'sgst_rate' => $locked->sgst_rate,
                'igst_rate' => $locked->igst_rate,
                'cgst_amount' => $locked->cgst_amount,
                'sgst_amount' => $locked->sgst_amount,
                'igst_amount' => $locked->igst_amount,
                'tax_amount' => $locked->tax_amount,
                'grand_total' => $locked->grand_total,
                'paid_amount' => 0,
                'balance_due' => $locked->grand_total,
                'invoice_date' => $overrides['invoice_date'] ?? now()->toDateString(),
                'due_date' => $overrides['due_date'] ?? now()->addDays(15)->toDateString(),
                'payment_terms' => $overrides['payment_terms'] ?? 'Net 15 Days',
                'billing_name' => $customer->company_name ?: $customer->contact_name,
                'billing_gstin' => $customer->gstin,
                'billing_address' => trim(collect([$customer->billing_address, $customer->city, $customer->state, $customer->country])->filter()->implode(', ')),
                'customer_notes' => $locked->customer_notes,
                'internal_notes' => $locked->internal_notes,
                'status' => 'issued',
            ]);

            foreach ($locked->items as $item) {
                $invoice->items()->create([
                    'item_name' => $item->item_name,
                    'description' => $item->description,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'line_total' => $item->line_total,
                    'sort_order' => $item->sort_order,
                ]);
            }

            $locked->update([
                'status' => 'converted',
                'converted_at' => now(),
            ]);

            ActivityLog::record(
                'quotation_converted',
                'finance',
                "Converted quotation {$locked->quotation_number} to invoice {$invoice->invoice_number}",
                $invoice,
                ['quotation_id' => $locked->id]
            );

            return $invoice;
        });
    }

    /**
     * Record a payment against an invoice inside a DB transaction with idempotency and balance checks.
     */
    public function recordPayment(Invoice $invoice, User $actor, array $data): Payment
    {
        return DB::transaction(function () use ($invoice, $actor, $data) {
            if (!empty($data['idempotency_key'])) {
                $existing = Payment::where('idempotency_key', $data['idempotency_key'])->first();
                if ($existing) {
                    return $existing;
                }
            }

            $lockedInvoice = Invoice::lockForUpdate()->findOrFail($invoice->id);

            if (in_array($lockedInvoice->status, ['cancelled', 'paid'], true)) {
                throw ValidationException::withMessages([
                    'amount' => 'Cannot record payment on a ' . $lockedInvoice->status . ' invoice.',
                ]);
            }

            $amount = round((float) $data['amount'], 2);
            if ($amount <= 0) {
                throw ValidationException::withMessages(['amount' => 'Payment amount must be greater than zero.']);
            }
            if ($amount > (float) $lockedInvoice->balance_due + 0.001) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment amount exceeds remaining invoice balance (' . number_format((float) $lockedInvoice->balance_due, 2) . ').',
                ]);
            }

            $payment = Payment::create([
                'payment_reference' => Payment::generateReference(),
                'invoice_id' => $lockedInvoice->id,
                'customer_id' => $lockedInvoice->customer_id,
                'recorded_by' => $actor->id,
                'amount' => $amount,
                'currency' => $lockedInvoice->currency,
                'payment_method' => $data['payment_method'],
                'transaction_reference' => $data['transaction_reference'] ?? null,
                'idempotency_key' => $data['idempotency_key'] ?? null,
                'payment_date' => $data['payment_date'] ?? now()->toDateString(),
                'status' => 'pending',
                'internal_notes' => $data['internal_notes'] ?? null,
            ]);

            ActivityLog::record(
                'payment_recorded',
                'finance',
                "Recorded payment {$payment->payment_reference} ({$payment->currency} {$payment->amount}) for invoice {$lockedInvoice->invoice_number}",
                $payment
            );

            $shouldVerify = !empty($data['verify_now']) && $actor->can('verify', $payment);
            if ($shouldVerify) {
                return $this->verifyPayment($payment, $actor);
            }

            return $payment;
        });
    }

    /**
     * Verify a pending payment, update invoice paid/balance/status, and issue a unique Receipt.
     */
    public function verifyPayment(Payment $payment, User $verifier): Payment
    {
        return DB::transaction(function () use ($payment, $verifier) {
            $lockedPayment = Payment::with('receipt')->lockForUpdate()->findOrFail($payment->id);
            $lockedInvoice = Invoice::lockForUpdate()->findOrFail($lockedPayment->invoice_id);

            if ($lockedPayment->status === 'verified') {
                return $lockedPayment;
            }

            $lockedPayment->update([
                'status' => 'verified',
                'verified_by' => $verifier->id,
                'verified_at' => now(),
            ]);

            $totalPaid = round((float) Payment::where('invoice_id', $lockedInvoice->id)
                ->where('status', 'verified')
                ->sum('amount'), 2);

            $grandTotal = round((float) $lockedInvoice->grand_total, 2);
            $balanceDue = max(0.0, round($grandTotal - $totalPaid, 2));

            $newStatus = $balanceDue <= 0.0
                ? 'paid'
                : ($totalPaid > 0.0 ? 'partially_paid' : $lockedInvoice->status);

            $lockedInvoice->update([
                'paid_amount' => $totalPaid,
                'balance_due' => $balanceDue,
                'status' => $newStatus,
                'paid_at' => $newStatus === 'paid' ? now() : null,
            ]);

            if ($lockedPayment->receipt === null) {
                $receipt = Receipt::create([
                    'receipt_number' => Receipt::generateNumber(),
                    'payment_id' => $lockedPayment->id,
                    'invoice_id' => $lockedInvoice->id,
                    'customer_id' => $lockedInvoice->customer_id,
                    'issued_by' => $verifier->id,
                    'amount_received' => $lockedPayment->amount,
                    'currency' => $lockedPayment->currency,
                    'payment_method' => $lockedPayment->payment_method,
                    'payment_date' => $lockedPayment->payment_date,
                ]);

                ActivityLog::record(
                    'receipt_generated',
                    'finance',
                    "Generated receipt {$receipt->receipt_number} for verified payment {$lockedPayment->payment_reference}",
                    $receipt
                );
            }

            ActivityLog::record(
                'payment_verified',
                'finance',
                "Verified payment {$lockedPayment->payment_reference}; invoice {$lockedInvoice->invoice_number} status is now {$newStatus}",
                $lockedPayment
            );

            return $lockedPayment->fresh(['receipt', 'invoice']);
        });
    }
}
