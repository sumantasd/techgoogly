<?php

namespace App\Services\Finance;

use App\Models\ActivityLog;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Quotation;
use App\Models\Receipt;
use App\Models\SiteSetting;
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
                'proof_path' => $data['proof_path'] ?? null,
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

            if ($newStatus === 'paid' && $lockedInvoice->project_milestone_id) {
                $milestone = \App\Models\ProjectMilestone::lockForUpdate()->find($lockedInvoice->project_milestone_id);
                if ($milestone && $milestone->payment_status !== 'paid') {
                    $milestone->update([
                        'payment_status' => 'paid',
                        'paid_at' => now(),
                    ]);
                }
            }

            if ($newStatus === 'paid' && $lockedInvoice->billable_type && $lockedInvoice->billable_id) {
                $billable = $lockedInvoice->billable()->lockForUpdate()->first();
                if ($billable && ($billable->status ?? null) === 'pending_payment') {
                    $billable->update(['status' => 'active']);
                }
            }

            if ($newStatus === 'paid' && $lockedInvoice->service_renewal_id) {
                $renewal = \App\Models\ServiceRenewal::with('renewable')->lockForUpdate()->find($lockedInvoice->service_renewal_id);
                if ($renewal) {
                    $renewal->update([
                        'payment_status' => 'paid',
                        'status' => 'renewed',
                        'reminders_stopped_at' => now(),
                        'stop_reason' => 'paid',
                        'renewed_at' => now(),
                    ]);
                    if ($renewal->renewable && $renewal->next_expiry_date) {
                        if ($renewal->renewable instanceof \App\Models\MaintenanceContract) {
                            $updates = [
                                'next_billing_date' => $renewal->next_expiry_date->toDateString(),
                                'status' => 'active',
                            ];
                            if ($renewal->renewable->end_date && $renewal->renewable->end_date->lt($renewal->next_expiry_date)) {
                                $updates['end_date'] = $renewal->next_expiry_date->toDateString();
                            }
                            $renewal->renewable->update($updates);
                        } elseif (!in_array($renewal->service_category, ['maintenance_monthly', 'maintenance_quarterly', 'maintenance_half_yearly', 'amc_yearly'], true)
                            && isset($renewal->renewable->expiry_date)) {
                            $renewal->renewable->update([
                                'expiry_date' => $renewal->next_expiry_date->toDateString(),
                                'status' => 'active',
                            ]);
                        }
                    }
                }
            }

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

            app(\App\Services\Partner\PartnerCommissionService::class)->syncCommissionForVerifiedPayment($lockedPayment, $verifier);

            $lockedInvoice->loadMissing('customer');
            $lockedPayment->load('receipt');
            $custEmail = $lockedInvoice->customer?->email;
            $custName = $lockedInvoice->customer?->contact_name ?: ($lockedInvoice->customer?->company_name ?? 'Customer');

            if ($custEmail) {
                $emailSvc = app(\App\Services\Email\TransactionalEmailService::class);
                $emailSvc->queueVerifiedPaymentNotification(
                    'payment_received',
                    $lockedPayment->id,
                    true,
                    $custEmail,
                    $custName,
                    [
                        'invoice_number' => $lockedInvoice->invoice_number,
                        'receipt_number' => $lockedPayment->receipt?->receipt_number ?? '',
                        'amount' => $lockedPayment->currency . ' ' . number_format((float) $lockedPayment->amount, 2),
                        'cta_text' => 'View Invoice',
                        'cta_url' => route('client.invoices.show', $lockedInvoice),
                    ],
                    $lockedPayment
                );

                if ($lockedPayment->receipt) {
                    $emailSvc->queueVerifiedPaymentNotification(
                        'receipt_generated',
                        $lockedPayment->id,
                        true,
                        $custEmail,
                        $custName,
                        [
                            'receipt_number' => $lockedPayment->receipt->receipt_number,
                            'invoice_number' => $lockedInvoice->invoice_number,
                            'amount' => $lockedPayment->currency . ' ' . number_format((float) $lockedPayment->amount, 2),
                            'cta_text' => 'View Receipt',
                            'cta_url' => route('client.receipts.show', $lockedPayment->receipt),
                        ],
                        $lockedPayment->receipt
                    );
                }
            }

            return $lockedPayment->fresh(['receipt', 'invoice']);
        });
    }

    /**
     * Resolve official Tech Googly branding and DomPDF-compatible logo data URI from SiteSetting.
     */
    public function getPdfBrandingData(): array
    {
        $settings = SiteSetting::where('group', 'general')
            ->whereIn('key', ['site_name', 'tagline', 'contact_email', 'contact_phone', 'office_address', 'header_logo'])
            ->pluck('value', 'key');

        $logoRel = ltrim((string) ($settings['header_logo'] ?? 'uploads/cms/20220630-181216-3-1787769225.webp'), '/');
        $logoFullPath = storage_path('app/public/' . $logoRel);
        $logoDataUri = null;

        if (is_file($logoFullPath)) {
            $ext = strtolower(pathinfo($logoFullPath, PATHINFO_EXTENSION));
            if ($ext === 'webp' && function_exists('imagecreatefromwebp')) {
                $im = @imagecreatefromwebp($logoFullPath);
                if ($im) {
                    imagesavealpha($im, true);
                    ob_start();
                    imagepng($im);
                    $pngData = ob_get_clean();
                    imagedestroy($im);
                    if ($pngData) {
                        $logoDataUri = 'data:image/png;base64,' . base64_encode($pngData);
                    }
                }
            } elseif (in_array($ext, ['png', 'jpg', 'jpeg', 'gif'], true)) {
                $mime = $ext === 'jpg' ? 'jpeg' : $ext;
                $raw = @file_get_contents($logoFullPath);
                if ($raw !== false) {
                    $logoDataUri = "data:image/{$mime};base64," . base64_encode($raw);
                }
            }
        }

        $appHost = parse_url((string) config('app.url', ''), PHP_URL_HOST);
        $website = ($appHost && !in_array($appHost, ['localhost', '127.0.0.1'], true))
            ? $appHost
            : 'www.techgoogly.com';

        return [
            'company_name' => strtoupper((string) ($settings['site_name'] ?? 'TECH GOOGLY')),
            'tagline' => (string) ($settings['tagline'] ?? 'Innovation For You'),
            'email' => (string) ($settings['contact_email'] ?? 'info@techgoogly.com'),
            'phone' => (string) ($settings['contact_phone'] ?? '+91 6295710238'),
            'address' => (string) ($settings['office_address'] ?? '2 No. Park Street Road, Near Surendra Cinema Hall, Ranaghat - 741201, West Bengal, India'),
            'website' => $website,
            'logo_data_uri' => $logoDataUri,
        ];
    }

    /**
     * Prepare centralized, consistent data for Invoice PDF rendering (Admin, Client Portal, and Email).
     */
    public function getInvoicePdfData(Invoice $invoice): array
    {
        $invoice->loadMissing([
            'customer',
            'project',
            'quotation',
            'projectMilestone',
            'serviceRenewal',
            'items',
            'payments.receipt',
        ]);

        $branding = $this->getPdfBrandingData();
        $financeSettings = SiteSetting::whereIn('group', ['finance', 'billing', 'bank'])
            ->pluck('value', 'key');

        $isTaxInvoice = (float) $invoice->tax_amount > 0 || !empty($financeSettings['company_gstin']);
        $documentTitle = $invoice->status === 'draft'
            ? 'PROFORMA INVOICE'
            : ($isTaxInvoice ? 'TAX INVOICE' : 'INVOICE');

        $currency = $invoice->currency ?: 'INR';
        $amountInWords = $this->amountInWords((float) $invoice->grand_total, $currency);

        $latestPayment = $invoice->payments
            ->where('status', 'verified')
            ->sortByDesc('id')
            ->first();

        // Generate genuine scannable UPI QR code when UPI ID is configured and balance is due
        $upiQrDataUri = null;
        $upiId = trim((string) ($financeSettings['upi_id'] ?? ''));
        $balanceDue = round((float) $invoice->balance_due, 2);
        if ($upiId !== '' && $balanceDue > 0 && strtoupper($currency) === 'INR') {
            $payeeName = rawurlencode((string) ($financeSettings['bank_account_name'] ?? $branding['company_name'] ?? 'Tech Googly'));
            $note = rawurlencode($invoice->invoice_number);
            $upiUri = "upi://pay?pa={$upiId}&pn={$payeeName}&am=" . number_format($balanceDue, 2, '.', '') . "&cu=INR&tn={$note}";
            $qrOptions = new \chillerlan\QRCode\QROptions([
                'outputType' => \chillerlan\QRCode\Output\QRGdImagePNG::class,
                'eccLevel' => \chillerlan\QRCode\Common\EccLevel::M,
                'scale' => 5,
                'imageBase64' => true,
            ]);
            $upiQrDataUri = (new \chillerlan\QRCode\QRCode($qrOptions))->render($upiUri);
        }

        // Resolve optional uploaded Authorized Signature image from SiteSetting
        $signatureDataUri = null;
        $sigRel = ltrim((string) ($financeSettings['signature_image'] ?? ''), '/');
        if ($sigRel !== '') {
            $sigFull = storage_path('app/public/' . $sigRel);
            if (is_file($sigFull)) {
                $ext = strtolower(pathinfo($sigFull, PATHINFO_EXTENSION));
                $mime = $ext === 'jpg' ? 'jpeg' : $ext;
                $raw = @file_get_contents($sigFull);
                if ($raw !== false && in_array($mime, ['png', 'jpeg', 'gif'], true)) {
                    $signatureDataUri = "data:image/{$mime};base64," . base64_encode($raw);
                }
            }
        }

        return [
            'invoice' => $invoice,
            'branding' => $branding,
            'financeSettings' => $financeSettings,
            'isTaxInvoice' => $isTaxInvoice,
            'documentTitle' => $documentTitle,
            'amountInWords' => $amountInWords,
            'latestPayment' => $latestPayment,
            'upiQrDataUri' => $upiQrDataUri,
            'signatureDataUri' => $signatureDataUri,
        ];
    }

    /**
     * Convert a monetary amount into words (Indian numbering for INR, International for USD).
     */
    public function amountInWords(float $amount, string $currency = 'INR'): string
    {
        $amount = max(0.0, round($amount, 2));
        $whole = (int) floor($amount);
        $fraction = (int) round(($amount - $whole) * 100);
        if ($fraction >= 100) {
            $whole += 1;
            $fraction = 0;
        }

        $isInr = strtoupper($currency) === 'INR';
        $majorLabel = $isInr ? 'Indian Rupees' : 'US Dollars';
        $minorLabel = $isInr ? 'Paise' : 'Cents';

        $wholeWords = $whole === 0
            ? 'Zero'
            : ($isInr ? $this->numberToIndianWords($whole) : $this->numberToWesternWords($whole));

        $result = "{$majorLabel} {$wholeWords}";
        if ($fraction > 0) {
            $fracWords = $this->numberToTwoDigitWords($fraction);
            $result .= " and {$fracWords} {$minorLabel}";
        }

        return $result . ' Only';
    }

    private function numberToIndianWords(int $num): string
    {
        $parts = [];
        if ($num >= 10000000) {
            $crores = intdiv($num, 10000000);
            $parts[] = $this->numberToIndianWords($crores) . ' Crore';
            $num %= 10000000;
        }
        if ($num >= 100000) {
            $lakhs = intdiv($num, 100000);
            $parts[] = $this->numberToTwoDigitWords($lakhs) . ' Lakh';
            $num %= 100000;
        }
        if ($num >= 1000) {
            $thousands = intdiv($num, 1000);
            $parts[] = $this->numberToTwoDigitWords($thousands) . ' Thousand';
            $num %= 1000;
        }
        if ($num >= 100) {
            $hundreds = intdiv($num, 100);
            $parts[] = $this->numberToTwoDigitWords($hundreds) . ' Hundred';
            $num %= 100;
        }
        if ($num > 0) {
            $parts[] = $this->numberToTwoDigitWords($num);
        }

        return implode(' ', $parts);
    }

    private function numberToWesternWords(int $num): string
    {
        $scales = [
            1000000000 => 'Billion',
            1000000 => 'Million',
            1000 => 'Thousand',
        ];
        $parts = [];
        foreach ($scales as $divisor => $label) {
            if ($num >= $divisor) {
                $chunk = intdiv($num, $divisor);
                $parts[] = $this->numberToHundredsWords($chunk) . ' ' . $label;
                $num %= $divisor;
            }
        }
        if ($num > 0) {
            $parts[] = $this->numberToHundredsWords($num);
        }

        return implode(' ', $parts);
    }

    private function numberToHundredsWords(int $num): string
    {
        $parts = [];
        if ($num >= 100) {
            $parts[] = $this->numberToTwoDigitWords(intdiv($num, 100)) . ' Hundred';
            $num %= 100;
        }
        if ($num > 0) {
            $parts[] = $this->numberToTwoDigitWords($num);
        }

        return implode(' ', $parts);
    }

    private function numberToTwoDigitWords(int $num): string
    {
        $ones = [
            0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four',
            5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
            10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen',
            15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen', 19 => 'Nineteen',
        ];
        $tens = [
            2 => 'Twenty', 3 => 'Thirty', 4 => 'Forty', 5 => 'Fifty',
            6 => 'Sixty', 7 => 'Seventy', 8 => 'Eighty', 9 => 'Ninety',
        ];

        if ($num < 20) {
            return $ones[$num] ?? '';
        }

        $t = intdiv($num, 10);
        $o = $num % 10;

        return $tens[$t] . ($o > 0 ? ' ' . $ones[$o] : '');
    }
}
