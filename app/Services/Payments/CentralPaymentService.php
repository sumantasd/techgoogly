<?php

namespace App\Services\Payments;

use App\Models\ActivityLog;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentGatewayTransaction;
use App\Models\PaymentRefund;
use App\Models\ProjectMilestone;
use App\Models\ServiceRenewal;
use App\Models\User;
use App\Services\Finance\FinancialCalculationService;
use App\Services\Operations\RenewalBillingService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CentralPaymentService
{
    public function __construct(
        private PaymentGatewayManager $gatewayManager,
        private PlatformFeeCalculator $feeCalculator,
        private FinancialCalculationService $financialService,
        private ProjectMilestoneBillingService $milestoneBillingService,
        private RenewalBillingService $renewalBillingService,
    ) {}

    public function resolveInvoiceCategory(Invoice $invoice): string
    {
        if ($invoice->project_milestone_id) {
            return 'milestone';
        }
        if ($invoice->service_renewal_id && $invoice->serviceRenewal) {
            return match ($invoice->serviceRenewal->service_category) {
                'domain' => 'domain_renewal',
                'hosting', 'vps', 'server' => 'hosting_renewal',
                'ssl' => 'ssl_renewal',
                'maintenance_monthly', 'maintenance_quarterly', 'maintenance_half_yearly', 'amc_yearly' => 'maintenance_amc',
                'api_integration' => 'api_integration',
                default => 'other',
            };
        }
        return $invoice->payment_category ?: 'invoice';
    }

    public function initiateInvoicePayment(Invoice $invoice, User $actor, ?string $idempotencyKey = null): PaymentGatewayTransaction
    {
        $invoice->loadMissing(['customer', 'serviceRenewal.renewable']);

        if (in_array($invoice->status, ['draft', 'paid', 'cancelled'], true) || (float) $invoice->balance_due <= 0) {
            throw ValidationException::withMessages([
                'invoice' => 'This invoice is not eligible for online payment.',
            ]);
        }

        if ($invoice->serviceRenewal) {
            $hasActivePending = PaymentGatewayTransaction::where('invoice_id', $invoice->id)
                ->where('status', 'pending')
                ->whereNotNull('gateway_order_id')
                ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
                ->exists();

            if (!$hasActivePending && (float) $invoice->paid_amount <= 0) {
                app(\App\Services\Operations\RenewalLifecycleService::class)
                    ->assertRenewalEligible($invoice->serviceRenewal->renewable, $invoice->serviceRenewal);
            }
        }

        $category = $this->resolveInvoiceCategory($invoice);
        return $this->createGatewayOrder(
            customerId: (int) $invoice->customer_id,
            baseAmount: (float) $invoice->balance_due,
            currency: $invoice->currency ?: 'INR',
            category: $category,
            actor: $actor,
            invoice: $invoice,
            milestone: $invoice->projectMilestone,
            renewal: $invoice->serviceRenewal,
            description: "Invoice {$invoice->invoice_number} — {$invoice->title}",
            idempotencyKey: $idempotencyKey
        );
    }

    public function initiateMilestonePayment(ProjectMilestone $milestone, User $actor, ?string $idempotencyKey = null): PaymentGatewayTransaction
    {
        if ($milestone->payment_status === 'paid') {
            throw ValidationException::withMessages([
                'milestone' => 'This milestone has already been paid.',
            ]);
        }

        $invoice = $this->milestoneBillingService->ensureInvoiceForMilestone($milestone, $actor);
        return $this->initiateInvoicePayment($invoice, $actor, $idempotencyKey);
    }

    public function initiateRenewalPayment(ServiceRenewal $renewal, User $actor, ?string $idempotencyKey = null): PaymentGatewayTransaction
    {
        $renewal->loadMissing('renewable');
        app(\App\Services\Operations\RenewalLifecycleService::class)
            ->assertRenewalEligible($renewal->renewable, $renewal);

        if ($renewal->payment_status === 'paid' || $renewal->status === 'renewed') {
            throw ValidationException::withMessages([
                'renewal' => 'This service renewal has already been paid.',
            ]);
        }

        $invoice = $renewal->invoice_id
            ? $renewal->invoice
            : $this->renewalBillingService->generateInvoiceForRenewal($renewal, $actor);

        return $this->initiateInvoicePayment($invoice, $actor, $idempotencyKey);
    }

    private function createGatewayOrder(
        int $customerId,
        float $baseAmount,
        string $currency,
        string $category,
        User $actor,
        ?Invoice $invoice = null,
        ?ProjectMilestone $milestone = null,
        ?ServiceRenewal $renewal = null,
        string $description = 'Online Payment',
        ?string $idempotencyKey = null
    ): PaymentGatewayTransaction {
        $key = $idempotencyKey ?: ('pg_' . Str::uuid()->toString());

        $existing = PaymentGatewayTransaction::where('idempotency_key', $key)->first();
        if ($existing) {
            return $existing;
        }

        if ($invoice) {
            return Cache::lock("payment_order_init_inv_{$invoice->id}", 15)->block(5, function () use (
                $customerId,
                $baseAmount,
                $currency,
                $category,
                $actor,
                $invoice,
                $milestone,
                $renewal,
                $description,
                $key
            ) {
                $freshInvoice = Invoice::findOrFail($invoice->id);
                $verifiedSum = (float) Payment::where('invoice_id', $freshInvoice->id)
                    ->where('status', 'verified')
                    ->sum('amount');

                if (in_array($freshInvoice->status, ['draft', 'paid', 'cancelled'], true)
                    || (float) $freshInvoice->balance_due <= 0
                    || $verifiedSum >= (float) $freshInvoice->grand_total) {
                    throw ValidationException::withMessages([
                        'invoice' => 'This invoice has already been paid or is not eligible for payment.',
                    ]);
                }

                $existingByKey = PaymentGatewayTransaction::where('idempotency_key', $key)->first();
                if ($existingByKey) {
                    return $existingByKey;
                }

                ['config' => $config, 'adapter' => $adapter] = $this->gatewayManager->resolveActive();
                $breakdown = $this->feeCalculator->calculate((float) $freshInvoice->balance_due, $category);
                $normCurrency = strtoupper($currency ?: 'INR');

                // Expire any past-due pending transactions for this invoice
                PaymentGatewayTransaction::where('invoice_id', $freshInvoice->id)
                    ->where('status', 'pending')
                    ->whereNotNull('expires_at')
                    ->where('expires_at', '<=', now())
                    ->update([
                        'status' => 'abandoned',
                        'failure_reason' => 'Order expired before payment completion.',
                    ]);

                // Enforce at most ONE active pending transaction per invoice
                $activePendings = PaymentGatewayTransaction::where('invoice_id', $freshInvoice->id)
                    ->where('status', 'pending')
                    ->whereNotNull('gateway_order_id')
                    ->orderByDesc('id')
                    ->get();

                $reusable = $activePendings->first(function (PaymentGatewayTransaction $t) use ($config, $breakdown, $normCurrency) {
                    return $t->gateway_code === $config->gateway_code
                        && $t->mode === $config->mode
                        && (float) $t->base_amount === (float) $breakdown['base_amount']
                        && (float) $t->total_amount === (float) $breakdown['total_payable_amount']
                        && strtoupper((string) $t->currency) === $normCurrency;
                });

                if ($reusable) {
                    // Supersede any older duplicate pending rows so only one remains active
                    PaymentGatewayTransaction::where('invoice_id', $freshInvoice->id)
                        ->where('status', 'pending')
                        ->where('id', '!=', $reusable->id)
                        ->update([
                            'status' => 'abandoned',
                            'failure_reason' => "Superseded duplicate pending order; consolidated to {$reusable->transaction_uid}.",
                        ]);

                    return $reusable;
                }

                if ($activePendings->isNotEmpty()) {
                    PaymentGatewayTransaction::where('invoice_id', $freshInvoice->id)
                        ->where('status', 'pending')
                        ->update([
                            'status' => 'abandoned',
                            'failure_reason' => 'Superseded by updated payable amount or gateway configuration.',
                        ]);
                }

                return $this->issueGatewayOrderRecord(
                    $config,
                    $adapter,
                    $breakdown,
                    $customerId,
                    $normCurrency,
                    $category,
                    $actor,
                    $freshInvoice,
                    $milestone,
                    $renewal,
                    $description,
                    $key
                );
            });
        }

        ['config' => $config, 'adapter' => $adapter] = $this->gatewayManager->resolveActive();
        $breakdown = $this->feeCalculator->calculate($baseAmount, $category);

        return $this->issueGatewayOrderRecord(
            $config,
            $adapter,
            $breakdown,
            $customerId,
            strtoupper($currency ?: 'INR'),
            $category,
            $actor,
            $invoice,
            $milestone,
            $renewal,
            $description,
            $key
        );
    }

    private function issueGatewayOrderRecord(
        \App\Models\PaymentGatewayConfig $config,
        \App\Services\Payments\Contracts\PaymentGatewayAdapterInterface $adapter,
        array $breakdown,
        int $customerId,
        string $currency,
        string $category,
        User $actor,
        ?Invoice $invoice,
        ?ProjectMilestone $milestone,
        ?ServiceRenewal $renewal,
        string $description,
        string $key
    ): PaymentGatewayTransaction {
        $txn = PaymentGatewayTransaction::create([
            'transaction_uid' => PaymentGatewayTransaction::generateUid(),
            'customer_id' => $customerId,
            'invoice_id' => $invoice?->id,
            'service_renewal_id' => $renewal?->id,
            'project_milestone_id' => $milestone?->id,
            'initiated_by' => $actor->id,
            'gateway_code' => $config->gateway_code,
            'mode' => $config->mode,
            'payment_category' => $category,
            'idempotency_key' => $key,
            'base_amount' => $breakdown['base_amount'],
            'platform_fee_amount' => $breakdown['platform_fee_amount'],
            'platform_fee_gst_amount' => $breakdown['platform_fee_gst_amount'],
            'total_amount' => $breakdown['total_payable_amount'],
            'currency' => strtoupper($currency ?: 'INR'),
            'status' => 'created',
            'expires_at' => now()->addMinutes(30),
        ]);

        try {
            $customer = $invoice?->customer;
            $order = $adapter->createOrder($config, $txn, [
                'description' => $description,
                'customer_name' => $customer?->contact_name ?? $actor->name,
                'customer_email' => $customer?->email ?? $actor->email,
                'customer_phone' => $customer?->phone ?? '',
                'redirect_url' => route('client.payments.callback', ['transaction' => $txn->id]),
                'webhook_url' => url("/webhooks/payments/{$config->gateway_code}"),
            ]);

            $txn->update([
                'gateway_order_id' => $order['gateway_order_id'],
                'checkout_payload' => $order['checkout_payload'],
                'status' => 'pending',
            ]);

            ActivityLog::record(
                'payment_gateway_order_created',
                'finance',
                "Initiated {$config->gateway_code} order {$order['gateway_order_id']} ({$txn->currency} {$txn->total_amount})",
                $txn
            );

            return $txn->fresh();
        } catch (\Throwable $e) {
            $txn->update([
                'status' => 'failed',
                'failure_reason' => Str::limit($e->getMessage(), 450),
            ]);
            throw $e;
        }
    }

    /**
     * Server-side callback verification & idempotent settlement.
     */
    public function verifyAndSettleCallback(PaymentGatewayTransaction $txn, array $payload, User $actor): PaymentGatewayTransaction
    {
        if ($txn->status === 'captured' && $txn->payment_id) {
            return $txn->fresh(['payment.receipt', 'invoice']);
        }

        $config = \App\Models\PaymentGatewayConfig::where('gateway_code', $txn->gateway_code)->firstOrFail();
        $adapter = $this->gatewayManager->adapterFor($txn->gateway_code);

        if (!$adapter->verifyCallbackSignature($config, $txn, $payload)) {
            if ($txn->status !== 'captured') {
                $txn->update([
                    'status' => 'failed',
                    'failure_reason' => 'Server-side signature verification failed.',
                    'callback_payload' => $payload,
                ]);
            }
            ActivityLog::record('payment_signature_failed', 'security', "Invalid payment signature for {$txn->transaction_uid}", $txn);
            throw ValidationException::withMessages([
                'signature' => 'Payment signature verification failed. Payment was not settled.',
            ]);
        }

        $gatewayPaymentId = (string) ($payload['razorpay_payment_id'] ?? $payload['transactionId'] ?? $payload['gateway_payment_id'] ?? '');

        if ($gatewayPaymentId !== '' && method_exists($adapter, 'fetchPayment')) {
            $gatewayPayment = $adapter->fetchPayment($config, $gatewayPaymentId);
            if ($gatewayPayment === null) {
                throw ValidationException::withMessages([
                    'gateway' => 'Unable to verify payment status with gateway. Please retry reconciliation.',
                ]);
            }

            $expectedPaise = (int) round(((float) $txn->total_amount) * 100);
            $expectedCurrency = strtoupper($txn->currency ?: 'INR');

            if (($gatewayPayment['order_id'] ?? null) && $txn->gateway_order_id && !hash_equals($txn->gateway_order_id, (string) $gatewayPayment['order_id'])) {
                throw ValidationException::withMessages([
                    'order' => 'Gateway payment order mismatch. Payment was not settled.',
                ]);
            }

            if ((int) ($gatewayPayment['amount_paise'] ?? 0) !== $expectedPaise || strtoupper((string) ($gatewayPayment['currency'] ?? '')) !== $expectedCurrency) {
                throw ValidationException::withMessages([
                    'amount' => 'Gateway payment amount or currency mismatch. Payment was not settled.',
                ]);
            }

            if (($gatewayPayment['status'] ?? '') !== 'captured') {
                $reason = $gatewayPayment['error_description'] ?: ('Gateway payment status is ' . ($gatewayPayment['status'] ?: 'unknown') . ' (not captured).');
                if (($gatewayPayment['status'] ?? '') === 'failed' && $txn->status !== 'captured') {
                    $txn->update([
                        'status' => 'failed',
                        'gateway_payment_id' => $gatewayPaymentId,
                        'failure_reason' => $reason,
                        'callback_payload' => $payload,
                    ]);
                }
                throw ValidationException::withMessages(['status' => $reason]);
            }
        }

        return $this->settleTransaction($txn, $gatewayPaymentId, $payload, $actor, viaWebhook: false);
    }

    /**
     * Reconcile a pending/failed transaction against the gateway API idempotently.
     */
    public function reconcileTransaction(PaymentGatewayTransaction $txn, User $actor): PaymentGatewayTransaction
    {
        if ($txn->status === 'captured' && $txn->payment_id) {
            return $txn->fresh(['payment.receipt', 'invoice']);
        }

        $invoice = $txn->invoice_id ? Invoice::find($txn->invoice_id) : null;
        if ($invoice && $invoice->status === 'paid' && (float) $invoice->balance_due <= 0) {
            $txn->update([
                'status' => 'abandoned',
                'failure_reason' => "Superseded by already paid invoice {$invoice->invoice_number}.",
            ]);
            return $txn->fresh(['payment.receipt', 'invoice']);
        }

        $config = \App\Models\PaymentGatewayConfig::where('gateway_code', $txn->gateway_code)->firstOrFail();
        $adapter = $this->gatewayManager->adapterFor($txn->gateway_code);
        $expectedPaise = (int) round(((float) $txn->total_amount) * 100);
        $expectedCurrency = strtoupper($txn->currency ?: 'INR');

        $candidates = [];
        if ($txn->gateway_payment_id && method_exists($adapter, 'fetchPayment')) {
            $single = $adapter->fetchPayment($config, $txn->gateway_payment_id);
            if ($single) {
                $candidates[] = $single;
            }
        }
        if (empty($candidates) && $txn->gateway_order_id && method_exists($adapter, 'fetchOrderPayments')) {
            $candidates = $adapter->fetchOrderPayments($config, $txn->gateway_order_id);
        }

        foreach ($candidates as $gp) {
            if (($gp['status'] ?? '') === 'captured'
                && (int) ($gp['amount_paise'] ?? 0) === $expectedPaise
                && strtoupper((string) ($gp['currency'] ?? '')) === $expectedCurrency
                && (!$txn->gateway_order_id || !($gp['order_id'] ?? null) || hash_equals($txn->gateway_order_id, (string) $gp['order_id']))
            ) {
                return $this->settleTransaction($txn, (string) $gp['id'], $gp['raw'] ?? $gp, $actor, viaWebhook: false);
            }
        }

        $failedCandidate = collect($candidates)->firstWhere('status', 'failed');
        if ($failedCandidate && $txn->status !== 'captured') {
            $txn->update([
                'status' => 'failed',
                'gateway_payment_id' => $failedCandidate['id'] ?: $txn->gateway_payment_id,
                'failure_reason' => $failedCandidate['error_description'] ?: 'Gateway reported payment failed during reconciliation.',
            ]);
        }

        return $txn->fresh(['payment.receipt', 'invoice']);
    }

    /**
     * Verify and process an incoming gateway webhook idempotently.
     */
    public function handleWebhook(string $gatewayCode, string $rawBody, array $headers): array
    {
        $config = \App\Models\PaymentGatewayConfig::where('gateway_code', $gatewayCode)->first();
        if (!$config) {
            return ['status' => 'ignored', 'reason' => 'unknown_gateway'];
        }

        $adapter = $this->gatewayManager->adapterFor($gatewayCode);
        if (!$adapter->verifyWebhookSignature($config, $rawBody, $headers)) {
            ActivityLog::record('payment_webhook_invalid_signature', 'security', "Rejected {$gatewayCode} webhook with invalid signature");
            throw ValidationException::withMessages(['webhook' => 'Invalid webhook signature.']);
        }

        $payload = json_decode($rawBody, true) ?? [];
        $parsed = $adapter->parseWebhookEvent($payload);

        $orderId = $parsed['gateway_order_id'] ?? null;
        if (!$orderId) {
            return ['status' => 'ignored', 'reason' => 'no_order_id'];
        }

        $txn = PaymentGatewayTransaction::where('gateway_code', $gatewayCode)
            ->where('gateway_order_id', $orderId)
            ->first();

        if (!$txn) {
            return ['status' => 'ignored', 'reason' => 'transaction_not_found'];
        }

        if ($parsed['status'] === 'captured') {
            $actor = $txn->initiator ?? User::whereHas('roles', fn ($q) => $q->where('slug', 'admin'))->firstOrFail();
            $settled = $this->settleTransaction($txn, (string) ($parsed['gateway_payment_id'] ?? ''), $payload, $actor, viaWebhook: true);
            return ['status' => 'settled', 'transaction_uid' => $settled->transaction_uid];
        }

        if ($parsed['status'] === 'failed' && $txn->status !== 'captured') {
            $txn->update([
                'status' => 'failed',
                'failure_reason' => 'Gateway reported payment failed (' . ($parsed['event'] ?? 'webhook') . ').',
                'webhook_verified' => true,
                'webhook_payload' => $payload,
            ]);
            return ['status' => 'marked_failed', 'transaction_uid' => $txn->transaction_uid];
        }

        $txn->update([
            'webhook_verified' => true,
            'webhook_payload' => $payload,
        ]);

        return ['status' => 'acknowledged', 'transaction_uid' => $txn->transaction_uid];
    }

    private function settleTransaction(
        PaymentGatewayTransaction $txn,
        string $gatewayPaymentId,
        array $payload,
        User $actor,
        bool $viaWebhook
    ): PaymentGatewayTransaction {
        return DB::transaction(function () use ($txn, $gatewayPaymentId, $payload, $actor, $viaWebhook) {
            $lockedTxn = PaymentGatewayTransaction::lockForUpdate()->findOrFail($txn->id);

            if ($lockedTxn->status === 'captured' && $lockedTxn->payment_id) {
                if ($viaWebhook && !$lockedTxn->webhook_verified) {
                    $lockedTxn->update(['webhook_verified' => true, 'webhook_payload' => $payload]);
                }
                return $lockedTxn->fresh(['payment', 'invoice']);
            }

            $invoice = Invoice::lockForUpdate()->findOrFail($lockedTxn->invoice_id);
            if ($invoice->status === 'paid' && (float) $invoice->balance_due <= 0) {
                // Already settled by an earlier callback/webhook
                $existingPayment = Payment::where('invoice_id', $invoice->id)->where('status', 'verified')->latest('id')->first();
                $lockedTxn->update([
                    'status' => 'captured',
                    'verified_server_side' => true,
                    'webhook_verified' => $viaWebhook ? true : $lockedTxn->webhook_verified,
                    'gateway_payment_id' => $gatewayPaymentId ?: $lockedTxn->gateway_payment_id,
                    'payment_id' => $existingPayment?->id,
                    'paid_at' => $lockedTxn->paid_at ?? now(),
                ]);
                return $lockedTxn->fresh(['payment', 'invoice']);
            }

            $payment = $this->financialService->recordPayment($invoice, $actor, [
                'amount' => (float) $lockedTxn->base_amount,
                'payment_method' => $lockedTxn->gateway_code,
                'transaction_reference' => $gatewayPaymentId ?: $lockedTxn->gateway_order_id,
                'idempotency_key' => 'settle_' . $lockedTxn->idempotency_key,
                'payment_date' => now()->toDateString(),
                'internal_notes' => "Settled online via {$lockedTxn->gateway_code} ({$lockedTxn->transaction_uid})",
                'verify_now' => false,
            ]);

            $payment->update([
                'gateway_code' => $lockedTxn->gateway_code,
                'gateway_order_id' => $lockedTxn->gateway_order_id,
                'gateway_payment_id' => $gatewayPaymentId ?: null,
                'payment_category' => $lockedTxn->payment_category,
                'base_amount' => $lockedTxn->base_amount,
                'platform_fee_amount' => $lockedTxn->platform_fee_amount,
                'platform_fee_gst_amount' => $lockedTxn->platform_fee_gst_amount,
                'total_charged_amount' => $lockedTxn->total_amount,
                'gateway_status' => 'captured',
                'project_milestone_id' => $lockedTxn->project_milestone_id,
            ]);

            $verifiedPayment = $this->financialService->verifyPayment($payment, $actor);

            $lockedTxn->update([
                'payment_id' => $verifiedPayment->id,
                'gateway_payment_id' => $gatewayPaymentId ?: $lockedTxn->gateway_payment_id,
                'status' => 'captured',
                'verified_server_side' => true,
                'webhook_verified' => $viaWebhook ? true : $lockedTxn->webhook_verified,
                'paid_at' => now(),
                $viaWebhook ? 'webhook_payload' : 'callback_payload' => $payload,
            ]);

            $invoice->refresh();
            if ((float) $invoice->balance_due <= 0) {
                PaymentGatewayTransaction::where('invoice_id', $invoice->id)
                    ->where('id', '!=', $lockedTxn->id)
                    ->where('status', 'pending')
                    ->update([
                        'status' => 'abandoned',
                        'failure_reason' => "Superseded by completed payment {$lockedTxn->transaction_uid}.",
                    ]);
            }

            ActivityLog::record(
                'payment_gateway_settled',
                'finance',
                "Settled {$lockedTxn->transaction_uid} via {$lockedTxn->gateway_code}; payment {$verifiedPayment->payment_reference}",
                $lockedTxn
            );

            return $lockedTxn->fresh(['payment.receipt', 'invoice']);
        });
    }

    public function markFailedOrAbandoned(PaymentGatewayTransaction $txn, string $status, ?string $reason = null): PaymentGatewayTransaction
    {
        if (!in_array($status, ['failed', 'abandoned'], true)) {
            throw ValidationException::withMessages(['status' => 'Invalid failure status.']);
        }
        if ($txn->status === 'captured') {
            return $txn;
        }
        $txn->update([
            'status' => $status,
            'failure_reason' => $reason ?: ($status === 'abandoned' ? 'Customer cancelled or abandoned checkout.' : 'Payment failed.'),
        ]);

        if ($status === 'failed') {
            $txn->loadMissing(['customer', 'invoice']);
            if ($txn->customer?->email) {
                app(\App\Services\Email\TransactionalEmailService::class)->queueEventEmail(
                    'payment_failed',
                    $txn->customer->email,
                    $txn->customer->contact_name ?: ($txn->customer->company_name ?? 'Customer'),
                    [
                        'invoice_number' => $txn->invoice?->invoice_number ?? $txn->transaction_uid,
                        'reason' => $txn->failure_reason,
                        'cta_text' => 'Retry Payment',
                        'cta_url' => $txn->invoice ? route('client.invoices.show', $txn->invoice) : route('client.dashboard'),
                    ],
                    'payment-failed:' . $txn->id,
                    $txn
                );
            }
        }

        return $txn->fresh();
    }

    public function initiateRefund(Payment $payment, float $amount, string $reason, User $actor): PaymentRefund
    {
        return DB::transaction(function () use ($payment, $amount, $reason, $actor) {
            $lockedPayment = Payment::with('gatewayTransaction')->lockForUpdate()->findOrFail($payment->id);

            if ($lockedPayment->status !== 'verified') {
                throw ValidationException::withMessages(['amount' => 'Only verified payments can be refunded.']);
            }

            $refundable = round((float) $lockedPayment->amount - (float) $lockedPayment->refunded_amount, 2);
            $refundAmount = round($amount, 2);
            if ($refundAmount <= 0 || $refundAmount > $refundable + 0.001) {
                throw ValidationException::withMessages([
                    'amount' => 'Refund amount must be between 0.01 and ' . number_format($refundable, 2) . '.',
                ]);
            }

            $refund = PaymentRefund::create([
                'refund_reference' => PaymentRefund::generateReference(),
                'payment_id' => $lockedPayment->id,
                'gateway_transaction_id' => $lockedPayment->gatewayTransaction?->id,
                'invoice_id' => $lockedPayment->invoice_id,
                'customer_id' => $lockedPayment->customer_id,
                'gateway_code' => $lockedPayment->gateway_code ?: $lockedPayment->payment_method,
                'amount' => $refundAmount,
                'currency' => $lockedPayment->currency,
                'reason' => $reason,
                'status' => 'pending',
                'initiated_by' => $actor->id,
            ]);

            $txn = $lockedPayment->gatewayTransaction;
            if ($txn && $lockedPayment->gateway_code) {
                $config = \App\Models\PaymentGatewayConfig::where('gateway_code', $lockedPayment->gateway_code)->first();
                if ($config) {
                    $adapter = $this->gatewayManager->adapterFor($lockedPayment->gateway_code);
                    $res = $adapter->initiateRefund($config, $txn, $refund);
                    $refund->update([
                        'gateway_refund_id' => $res['gateway_refund_id'],
                        'status' => $res['status'],
                        'processed_at' => $res['status'] === 'processed' ? now() : null,
                        'gateway_response' => $res['raw'],
                    ]);
                }
            } else {
                $refund->update(['status' => 'processed', 'processed_at' => now()]);
            }

            if ($refund->status !== 'failed') {
                $newRefunded = round((float) $lockedPayment->refunded_amount + $refundAmount, 2);
                $fullRefund = $newRefunded >= (float) $lockedPayment->amount - 0.001;
                $lockedPayment->update([
                    'refunded_amount' => $newRefunded,
                    'gateway_status' => $fullRefund ? 'refunded' : 'partially_refunded',
                ]);
                if ($txn) {
                    $txn->update(['status' => $fullRefund ? 'refunded' : 'partially_refunded']);
                }
            }

            ActivityLog::record(
                'payment_refund_initiated',
                'finance',
                "Initiated refund {$refund->refund_reference} ({$refund->currency} {$refund->amount}) [{$refund->status}]",
                $refund
            );

            if ($refund->status !== 'failed' && $lockedPayment->invoice) {
                app(\App\Services\Partner\PartnerCommissionService::class)->adjustForRefundOrCancellation(
                    $lockedPayment->invoice,
                    null,
                    $refundAmount,
                    "Payment refund {$refund->refund_reference}: {$reason}",
                    $actor
                );
            }

            return $refund->fresh();
        });
    }
}
