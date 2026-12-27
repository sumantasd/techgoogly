<?php

namespace App\Services\Operations;

use App\Models\ActivityLog;
use App\Models\ApiIntegration;
use App\Models\Customer;
use App\Models\Domain;
use App\Models\HostingService;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\MaintenanceContract;
use App\Models\Payment;
use App\Models\ServiceRenewal;
use App\Models\User;
use App\Services\Finance\FinancialCalculationService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ServiceBillingService
{
    public function __construct(
        private FinancialCalculationService $financialService,
    ) {}

    public function resolveServiceCategory(Model $service): string
    {
        if ($service instanceof Domain) {
            return 'domain_renewal';
        }
        if ($service instanceof HostingService) {
            return strtolower((string) $service->service_category) === 'ssl' ? 'ssl_renewal' : 'hosting_renewal';
        }
        if ($service instanceof ApiIntegration) {
            return 'api_integration';
        }
        if ($service instanceof MaintenanceContract) {
            return 'maintenance_amc';
        }
        return 'other';
    }

    public function resolveServiceDisplayName(Model $service): string
    {
        return (string) ($service->domain_name
            ?? $service->service_name
            ?? $service->integration_name
            ?? $service->title
            ?? 'Service #' . $service->getKey());
    }

    /**
     * Create an initial invoice (and optional manual payment) when Admin creates a service.
     */
    public function createInitialBillingForService(
        Model $service,
        array $input,
        User $actor,
        ?UploadedFile $proofFile = null
    ): ?Invoice {
        $collectionMethod = $input['payment_collection_method'] ?? 'none';
        $amount = round((float) ($input['initial_payment_amount'] ?? 0), 2);

        if ($collectionMethod === 'none' || $amount <= 0) {
            return null;
        }

        return DB::transaction(function () use ($service, $input, $actor, $proofFile, $collectionMethod, $amount) {
            $customer = Customer::findOrFail($service->customer_id);
            $category = $this->resolveServiceCategory($service);
            $serviceName = $this->resolveServiceDisplayName($service);

            $computed = $this->financialService->computeTotals([[
                'item_name' => $serviceName,
                'description' => $input['initial_service_details'] ?? ('Initial service setup & billing: ' . $serviceName),
                'quantity' => 1,
                'unit_price' => $amount,
            ]], [
                'discount_type' => 'fixed',
                'discount_value' => 0,
                'tax_type' => $input['tax_type'] ?? 'none',
                'cgst_rate' => (float) ($input['cgst_rate'] ?? 0),
                'sgst_rate' => (float) ($input['sgst_rate'] ?? 0),
                'igst_rate' => (float) ($input['igst_rate'] ?? 0),
            ]);

            $invoice = Invoice::create([
                'invoice_number' => Invoice::generateNumber(),
                'customer_id' => $customer->id,
                'project_id' => $service->project_id ?? null,
                'billable_type' => $service->getMorphClass(),
                'billable_id' => $service->getKey(),
                'payment_category' => $category,
                'created_by' => $actor->id,
                'title' => "Initial Service Billing — {$serviceName}",
                'currency' => strtoupper((string) ($service->currency ?? 'INR')),
                'subtotal' => $computed['subtotal'],
                'discount_type' => 'fixed',
                'discount_value' => 0,
                'discount_amount' => 0,
                'tax_type' => $input['tax_type'] ?? 'none',
                'cgst_rate' => (float) ($input['cgst_rate'] ?? 0),
                'sgst_rate' => (float) ($input['sgst_rate'] ?? 0),
                'igst_rate' => (float) ($input['igst_rate'] ?? 0),
                'cgst_amount' => $computed['cgst_amount'],
                'sgst_amount' => $computed['sgst_amount'],
                'igst_amount' => $computed['igst_amount'],
                'tax_amount' => $computed['tax_amount'],
                'grand_total' => $computed['grand_total'],
                'paid_amount' => 0,
                'balance_due' => $computed['grand_total'],
                'invoice_date' => now()->toDateString(),
                'due_date' => $input['payment_due_date'] ?? now()->addDays(7)->toDateString(),
                'billing_name' => $customer->company_name ?: $customer->contact_name,
                'billing_gstin' => $customer->gstin,
                'billing_address' => $customer->billing_address,
                'status' => 'sent',
                'sent_at' => now(),
            ]);

            foreach ($computed['items'] as $item) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    ...$item,
                ]);
            }

            if ($collectionMethod === 'online') {
                $service->update(['status' => 'pending_payment']);
            } elseif ($collectionMethod === 'manual') {
                $proofPath = null;
                if ($proofFile) {
                    $proofPath = $proofFile->store('private/payment-proofs', 'local');
                }

                $paidAmount = round((float) ($input['manual_amount_received'] ?? $computed['grand_total']), 2);
                $confirmNow = !empty($input['confirm_manual_payment']);

                $payment = $this->financialService->recordPayment($invoice, $actor, [
                    'amount' => min($paidAmount, (float) $computed['grand_total']),
                    'payment_method' => $input['manual_payment_method'] ?? 'bank_transfer',
                    'transaction_reference' => $input['manual_transaction_reference'] ?? null,
                    'payment_date' => $input['manual_payment_date'] ?? now()->toDateString(),
                    'internal_notes' => $input['manual_notes'] ?? "Initial manual payment for {$serviceName}",
                    'proof_path' => $proofPath,
                    'verify_now' => $confirmNow,
                ]);

                if ($payment->status !== 'verified') {
                    $service->update(['status' => 'pending_payment']);
                }
            }

            ActivityLog::record(
                'service_initial_invoice_created',
                'finance',
                "Created initial invoice {$invoice->invoice_number} for {$serviceName} ({$collectionMethod})",
                $invoice
            );

            return $invoice->fresh();
        });
    }

    /**
     * Build a unified, customer-safe list of all customer services (Domain, Hosting, SSL, API, Maintenance)
     * plus any standalone ServiceRenewals.
     */
    public function customerServicesFeed(int $customerId, ?string $category = null): Collection
    {
        $items = collect();

        $domains = Domain::with(['project:id,title', 'renewals.invoice.payments.receipt', 'invoices.payments.receipt'])
            ->where('customer_id', $customerId)
            ->get();

        foreach ($domains as $d) {
            $items->push($this->normalizeService($d, 'domain', 'Domain', [
                'name' => $d->domain_name,
                'subtitle' => $d->registrar ? 'Registrar: ' . $d->registrar : 'Domain Registration',
                'start_date' => $d->registered_at,
                'expiry_date' => $d->expiry_date,
                'next_renewal_date' => $d->expiry_date,
                'billing_cycle' => $d->billing_cycle ?: 'yearly',
                'amount' => (float) ($d->renewal_price ?? 0),
                'currency' => $d->currency ?: 'INR',
                'details' => [
                    'Registrar' => $d->registrar ?: '—',
                    'Registration Date' => $d->registered_at?->format('d M Y') ?? '—',
                    'Expiry Date' => $d->expiry_date?->format('d M Y') ?? '—',
                    'Auto Renew' => $d->auto_renew ? 'Enabled' : 'Manual',
                ],
            ]));
        }

        $hostings = HostingService::with(['project:id,title', 'renewals.invoice.payments.receipt', 'invoices.payments.receipt'])
            ->where('customer_id', $customerId)
            ->get();

        foreach ($hostings as $h) {
            $isSsl = strtolower((string) $h->service_category) === 'ssl';
            $catKey = $isSsl ? 'ssl' : 'hosting';
            $catLabel = $isSsl ? 'SSL Certificate' : 'Hosting & Server';
            $items->push($this->normalizeService($h, $catKey, $catLabel, [
                'name' => $h->service_name,
                'subtitle' => trim(($h->provider ?: '') . ($h->plan_name ? ' • ' . $h->plan_name : '')),
                'start_date' => $h->start_date,
                'expiry_date' => $isSsl ? ($h->ssl_expiry_date ?? $h->expiry_date) : $h->expiry_date,
                'next_renewal_date' => $h->expiry_date,
                'billing_cycle' => $h->billing_cycle ?: 'yearly',
                'amount' => (float) ($h->renewal_price ?? 0),
                'currency' => $h->currency ?: 'INR',
                'details' => [
                    'Plan / Tier' => $h->plan_name ?: '—',
                    'Server / Type' => $h->server_type ?: ($h->service_category ?: '—'),
                    'Start Date' => $h->start_date?->format('d M Y') ?? '—',
                    'Expiry Date' => $h->expiry_date?->format('d M Y') ?? '—',
                    'Billing Cycle' => ucfirst(str_replace('_', ' ', (string) $h->billing_cycle)),
                ],
            ]));
        }

        $apis = ApiIntegration::with(['project:id,title', 'renewals.invoice.payments.receipt', 'invoices.payments.receipt'])
            ->where('customer_id', $customerId)
            ->get();

        foreach ($apis as $api) {
            $items->push($this->normalizeService($api, 'api', 'API & Integrations', [
                'name' => $api->integration_name,
                'subtitle' => trim(($api->provider ?: '') . ($api->service_category ? ' • ' . strtoupper(str_replace('_', ' ', $api->service_category)) : '')),
                'start_date' => $api->created_at,
                'expiry_date' => $api->expiry_date,
                'next_renewal_date' => $api->expiry_date,
                'billing_cycle' => $api->billing_cycle ?: 'monthly',
                'amount' => (float) ($api->renewal_price ?? 0),
                'currency' => $api->currency ?: 'INR',
                'details' => [
                    'Provider' => $api->provider ?: '—',
                    'Category' => ucfirst(str_replace('_', ' ', (string) $api->service_category)),
                    'Start Date' => $api->created_at?->format('d M Y') ?? '—',
                    'Next Billing Date' => $api->expiry_date?->format('d M Y') ?? '—',
                    'Billing Cycle' => ucfirst(str_replace('_', ' ', (string) $api->billing_cycle)),
                ],
            ]));
        }

        $contracts = MaintenanceContract::with(['project:id,title', 'renewals.invoice.payments.receipt', 'invoices.payments.receipt'])
            ->where('customer_id', $customerId)
            ->get();

        foreach ($contracts as $mc) {
            $items->push($this->normalizeService($mc, 'maintenance', 'Maintenance & AMC', [
                'name' => $mc->title,
                'subtitle' => $mc->contract_code . ($mc->scope_summary ? ' • ' . str($mc->scope_summary)->limit(60) : ''),
                'start_date' => $mc->start_date,
                'expiry_date' => $mc->end_date,
                'next_renewal_date' => $mc->next_billing_date ?? $mc->end_date,
                'billing_cycle' => $mc->billing_cycle ?: 'monthly',
                'amount' => (float) ($mc->contract_amount ?? 0),
                'currency' => $mc->currency ?: 'INR',
                'details' => [
                    'Contract Code' => $mc->contract_code,
                    'Coverage' => $mc->scope_summary ?: 'Standard Maintenance & Support',
                    'Start Date' => $mc->start_date?->format('d M Y') ?? '—',
                    'End Date' => $mc->end_date?->format('d M Y') ?? '—',
                    'Next Billing Date' => ($mc->next_billing_date ?? $mc->end_date)?->format('d M Y') ?? '—',
                    'Billing Cycle' => ucfirst(str_replace('_', ' ', (string) $mc->billing_cycle)),
                ],
            ]));
        }

        if ($category && $category !== 'all') {
            $items = $items->where('category_key', $category)->values();
        }

        return $items->sortBy(fn ($item) => $item['due_date']?->timestamp ?? PHP_INT_MAX)->values();
    }

    private function normalizeService(Model $model, string $catKey, string $catLabel, array $meta): array
    {
        $latestRenewal = $model->renewals->sortByDesc('due_date')->first();
        $unpaidRenewal = $model->renewals
            ->whereNotIn('status', ['cancelled', 'waived', 'renewed'])
            ->where('payment_status', '!=', 'paid')
            ->sortBy('due_date')
            ->first();

        $openInvoice = $unpaidRenewal?->invoice
            ?? $model->invoices->whereNotIn('status', ['draft', 'paid', 'cancelled'])->where('balance_due', '>', 0)->first();

        $latestInvoice = $openInvoice
            ?? $latestRenewal?->invoice
            ?? $model->invoices->first();

        $pendingManualPayment = $latestInvoice?->payments?->firstWhere('status', 'pending');
        $verifiedPayment = $latestInvoice?->payments?->firstWhere('status', 'verified');

        $dueDate = $unpaidRenewal?->due_date ?? $openInvoice?->due_date ?? $meta['next_renewal_date'];
        $daysRemaining = $dueDate ? (int) now()->startOfDay()->diffInDays($dueDate->copy()->startOfDay(), false) : null;

        $status = (string) ($model->status ?? 'active');
        if ($pendingManualPayment) {
            $status = 'awaiting_verification';
        } elseif ($unpaidRenewal && $unpaidRenewal->due_date && $unpaidRenewal->due_date->isPast()) {
            $status = 'overdue';
        } elseif ($unpaidRenewal) {
            $status = 'payment_due';
        } elseif ($openInvoice) {
            $status = $openInvoice->isOverdue() ? 'overdue' : 'pending_payment';
        } elseif ($daysRemaining !== null && $daysRemaining <= 30 && $daysRemaining >= 0 && $status === 'active') {
            $status = 'expiring_soon';
        }

        return [
            'type_slug' => match ($catKey) {
                'domain' => 'domain',
                'hosting', 'ssl' => 'hosting',
                'api' => 'api',
                'maintenance' => 'maintenance',
                default => 'other',
            },
            'id' => $model->getKey(),
            'model' => $model,
            'category_key' => $catKey,
            'category_label' => $catLabel,
            'name' => $meta['name'],
            'subtitle' => $meta['subtitle'],
            'project' => $model->project,
            'start_date' => $meta['start_date'],
            'expiry_date' => $meta['expiry_date'],
            'due_date' => $dueDate,
            'days_remaining' => $daysRemaining,
            'billing_cycle' => $meta['billing_cycle'],
            'amount' => $openInvoice ? (float) $openInvoice->balance_due : ($unpaidRenewal ? (float) $unpaidRenewal->amount : $meta['amount']),
            'currency' => $openInvoice?->currency ?? $meta['currency'],
            'status' => $status,
            'details' => $meta['details'],
            'open_invoice' => $openInvoice,
            'latest_invoice' => $latestInvoice,
            'unpaid_renewal' => $unpaidRenewal,
            'pending_manual_payment' => $pendingManualPayment,
            'verified_payment' => $verifiedPayment,
            'renewal_history' => $model->renewals->sortByDesc('due_date')->values(),
            'invoice_history' => $model->invoices->values(),
        ];
    }
}
