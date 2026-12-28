<?php

namespace App\Services\Operations;

use App\Models\ActivityLog;
use App\Models\Invoice;
use App\Models\ServiceRenewal;
use App\Models\User;
use App\Services\Finance\FinancialCalculationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RenewalBillingService
{
    public function __construct(private readonly FinancialCalculationService $calc)
    {
    }

    /**
     * Atomically generate a single Invoice for a ServiceRenewal, preventing duplicates.
     */
    public function generateInvoiceForRenewal(ServiceRenewal $renewal, ?User $actor = null): Invoice
    {
        return DB::transaction(function () use ($renewal, $actor) {
            $locked = ServiceRenewal::with(['customer', 'renewable'])->lockForUpdate()->findOrFail($renewal->id);

            $existing = $locked->invoice_id
                ? Invoice::find($locked->invoice_id)
                : Invoice::where('service_renewal_id', $locked->id)->first();

            if ($existing) {
                if (!$locked->invoice_id) {
                    $locked->update(['invoice_id' => $existing->id, 'payment_status' => 'invoiced']);
                }
                return $existing;
            }

            $customer = $locked->customer;
            $serviceLabel = $locked->renewable?->domain_name
                ?? $locked->renewable?->service_name
                ?? $locked->renewable?->integration_name
                ?? $locked->renewable?->title
                ?? 'Recurring Service';

            $periodText = $locked->period_start_date->format('d M Y') . ' – ' . $locked->period_end_date->format('d M Y');
            $computed = $this->calc->computeTotals([
                [
                    'item_name' => $serviceLabel . ' (' . ucwords(str_replace('_', ' ', $locked->billing_cycle)) . ')',
                    'description' => "Renewal / Billing Period: {$periodText}",
                    'quantity' => 1,
                    'unit_price' => (float) $locked->amount,
                ],
            ], [
                'discount_type' => 'none',
                'tax_type' => 'none',
            ]);

            $invoice = Invoice::create([
                'invoice_number' => Invoice::generateNumber(),
                'customer_id' => $locked->customer_id,
                'project_id' => $locked->project_id,
                'service_renewal_id' => $locked->id,
                'created_by' => $actor?->id ?? Auth::id(),
                'title' => "{$serviceLabel} — {$locked->renewal_number}",
                'currency' => $locked->currency,
                'subtotal' => $computed['subtotal'],
                'discount_type' => 'none',
                'discount_value' => 0,
                'discount_amount' => 0,
                'tax_type' => 'none',
                'tax_amount' => 0,
                'grand_total' => $computed['grand_total'],
                'paid_amount' => 0,
                'balance_due' => $computed['grand_total'],
                'invoice_date' => now()->toDateString(),
                'due_date' => $locked->due_date->toDateString(),
                'payment_terms' => 'Due on ' . $locked->due_date->format('d M Y'),
                'billing_name' => $customer->company_name ?: $customer->contact_name,
                'billing_gstin' => $customer->gstin,
                'billing_address' => trim(collect([$customer->billing_address, $customer->city, $customer->state, $customer->country])->filter()->implode(', ')),
                'status' => 'issued',
            ]);

            foreach ($computed['items'] as $item) {
                $invoice->items()->create($item);
            }

            $locked->update([
                'invoice_id' => $invoice->id,
                'payment_status' => $locked->due_date->isPast() ? 'overdue' : 'invoiced',
            ]);

            ActivityLog::record(
                'renewal_invoice_generated',
                'renewals',
                "Generated invoice {$invoice->invoice_number} for renewal {$locked->renewal_number}",
                $locked
            );

            if ($customer->email) {
                $emailSvc = app(\App\Services\Email\TransactionalEmailService::class);
                $emailSvc->queueEventEmail(
                    'renewal_invoice',
                    $customer->email,
                    $customer->contact_name ?: ($customer->company_name ?? 'Customer'),
                    [
                        'invoice_number' => $invoice->invoice_number,
                        'asset_name' => $serviceLabel,
                        'amount' => $invoice->currency . ' ' . number_format((float) $invoice->grand_total, 2),
                        'due_date' => $invoice->due_date?->format('d M Y') ?? '',
                        'cta_text' => 'View & Pay Invoice',
                        'cta_url' => route('client.invoices.show', $invoice),
                    ],
                    'renewal-invoice:' . $locked->id,
                    $invoice
                );

                $emailSvc->queueEventEmail(
                    'payment_due',
                    $customer->email,
                    $customer->contact_name ?: ($customer->company_name ?? 'Customer'),
                    [
                        'invoice_number' => $invoice->invoice_number,
                        'amount' => $invoice->currency . ' ' . number_format((float) $invoice->grand_total, 2),
                        'due_date' => $invoice->due_date?->format('d M Y') ?? '',
                        'cta_text' => 'Pay Now',
                        'cta_url' => route('client.invoices.show', $invoice),
                    ],
                    'payment-due:' . $invoice->id,
                    $invoice
                );
            }

            return $invoice;
        });
    }
}
