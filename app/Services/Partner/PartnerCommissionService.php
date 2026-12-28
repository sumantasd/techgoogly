<?php

namespace App\Services\Partner;

use App\Models\ActivityLog;
use App\Models\ChannelPartner;
use App\Models\Invoice;
use App\Models\PartnerCommission;
use App\Models\PartnerPayout;
use App\Models\Payment;
use App\Models\Project;
use App\Models\User;
use App\Services\Email\TransactionalEmailService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PartnerCommissionService
{
    public const PROHIBITED_CATEGORIES = [
        'domain_renewal',
        'hosting_renewal',
        'ssl_renewal',
        'api_integration',
        'maintenance_amc',
        'service_renewal',
        'extra_service',
    ];

    public function isInvoiceEligibleForCommission(Invoice $invoice): bool
    {
        if ($invoice->service_renewal_id !== null || $invoice->billable_type !== null) {
            return false;
        }

        if ($invoice->payment_category && in_array(strtolower((string) $invoice->payment_category), self::PROHIBITED_CATEGORIES, true)) {
            return false;
        }

        $invoice->loadMissing(['project.quotation', 'quotation']);
        $project = $invoice->project;
        $quotation = $invoice->quotation ?? $project?->quotation;

        if ($project === null && $quotation === null) {
            return false;
        }

        if ($project !== null && $project->partner_commission_enabled !== null) {
            return (bool) $project->partner_commission_enabled;
        }

        return (bool) ($quotation?->partner_commission_enabled ?? false);
    }

    public function resolveCommissionConfig(ChannelPartner $partner, ?Project $project = null): array
    {
        $hasProjectOverride = $project !== null
            && !empty($project->commission_type)
            && $project->commission_rate !== null
            && (float) $project->commission_rate > 0;

        $type = $hasProjectOverride
            ? (string) $project->commission_type
            : (string) ($partner->commission_type ?: 'percentage');

        $rate = $hasProjectOverride
            ? round((float) $project->commission_rate, 2)
            : round((float) ($partner->commission_rate ?? 0), 2);

        $basis = (string) ($project?->commission_calculation_basis
            ?: ($partner->commission_calculation_basis ?: 'invoice_total'));

        return [
            'commission_type' => $type,
            'commission_rate' => $rate,
            'calculation_basis' => $basis,
            'is_project_override' => $hasProjectOverride,
        ];
    }

    public function calculateCommissionAmount(string $type, float $rate, float $baseAmount): float
    {
        return $type === 'fixed'
            ? round($rate, 2)
            : round($baseAmount * $rate / 100.0, 2);
    }

    public function createCommission(ChannelPartner $partner, User $actor, array $data): PartnerCommission
    {
        return DB::transaction(function () use ($partner, $actor, $data) {
            if (!empty($data['invoice_id'])) {
                $invoice = Invoice::find($data['invoice_id']);
                if ($invoice && !$this->isInvoiceEligibleForCommission($invoice)) {
                    throw ValidationException::withMessages([
                        'invoice_id' => 'Partner commission is allowed only on approved Project Quotations and Projects (prohibited for domains, hosting, SSL, API, AMC, renewals, and standalone services).',
                    ]);
                }
                $exists = PartnerCommission::where('partner_id', $partner->id)
                    ->where('invoice_id', $data['invoice_id'])
                    ->exists();
                if ($exists) {
                    throw ValidationException::withMessages(['invoice_id' => 'A commission record already exists for this partner and invoice.']);
                }
            }

            $project = !empty($data['project_id']) ? Project::find($data['project_id']) : null;
            $resolved = $this->resolveCommissionConfig($partner, $project);

            $type = $data['commission_type'] ?? $resolved['commission_type'];
            $rate = round((float) ($data['commission_rate'] ?? $resolved['commission_rate']), 2);
            $basis = $data['calculation_basis'] ?? $resolved['calculation_basis'];
            $isOverride = array_key_exists('commission_rate', $data)
                ? ($project && $resolved['is_project_override'] && (float) $data['commission_rate'] === (float) $resolved['commission_rate'])
                : $resolved['is_project_override'];

            $base = round((float) ($data['base_amount'] ?? 0), 2);
            $amount = $this->calculateCommissionAmount($type, $rate, $base);

            if ($amount <= 0) {
                throw ValidationException::withMessages(['base_amount' => 'Calculated commission amount must be greater than zero.']);
            }

            $commission = PartnerCommission::create([
                'commission_code' => PartnerCommission::generateCode(),
                'partner_id' => $partner->id,
                'customer_id' => $data['customer_id'] ?? $project?->customer_id,
                'project_id' => $data['project_id'] ?? null,
                'invoice_id' => $data['invoice_id'] ?? null,
                'payment_id' => $data['payment_id'] ?? null,
                'commission_type' => $type,
                'commission_rate' => $rate,
                'calculation_basis' => $basis,
                'is_project_override' => $isOverride,
                'base_amount' => $base,
                'commission_amount' => $amount,
                'paid_amount' => 0,
                'balance_amount' => $amount,
                'currency' => $data['currency'] ?? 'INR',
                'status' => 'pending',
                'earned_at' => $data['earned_at'] ?? now()->toDateString(),
                'notes' => $data['notes'] ?? null,
                'created_by' => $actor->id,
            ]);

            ActivityLog::record('partner_commission_created', 'commissions', "Created commission {$commission->commission_code} for {$partner->partner_code}", $commission);

            return $commission;
        });
    }

    /**
     * Automatically sync or create a partner commission when a customer payment is verified.
     * STRICT RULE: Commission applies ONLY to approved Project Quotations / Projects with explicit commission enabled.
     * Domain, Hosting, SSL, API, AMC, Renewals, and standalone service invoices always generate ZERO commission.
     */
    public function syncCommissionForVerifiedPayment(Payment $payment, User $actor): ?PartnerCommission
    {
        return DB::transaction(function () use ($payment, $actor) {
            $invoice = Invoice::with(['project.partner', 'project.quotation.commissionPartner', 'quotation.commissionPartner'])->find($payment->invoice_id);
            if (!$invoice) {
                return null;
            }

            if (!$this->isInvoiceEligibleForCommission($invoice)) {
                return null;
            }

            $project = $invoice->project;
            $quotation = $invoice->quotation ?? $project?->quotation;

            $partner = $project?->partner ?? $quotation?->commissionPartner;
            if (!$partner || $partner->status !== 'active') {
                return null;
            }

            $type = (string) ($project?->commission_type ?: $quotation?->commission_type ?: 'percentage');
            $rate = round((float) ($project?->commission_rate ?? $quotation?->commission_value ?? 0), 2);
            $basis = (string) ($project?->commission_calculation_basis ?: $quotation?->commission_basis ?: 'collected_amount');
            $config = [
                'commission_type' => $type,
                'commission_rate' => $rate,
                'calculation_basis' => $basis,
                'is_project_override' => true,
            ];

            if ($config['commission_rate'] <= 0) {
                return null;
            }

            $baseAmount = $config['calculation_basis'] === 'collected_amount'
                ? round((float) $invoice->paid_amount, 2)
                : round((float) $invoice->grand_total, 2);

            if ($baseAmount <= 0) {
                return null;
            }

            $existing = PartnerCommission::where('partner_id', $partner->id)
                ->where('invoice_id', $invoice->id)
                ->lockForUpdate()
                ->first();

            if ($config['commission_type'] === 'fixed' && $config['calculation_basis'] === 'collected_amount' && (float) $invoice->grand_total > 0) {
                $newAmount = round($config['commission_rate'] * min(1.0, $baseAmount / (float) $invoice->grand_total), 2);
            } else {
                $newAmount = $this->calculateCommissionAmount($config['commission_type'], $config['commission_rate'], $baseAmount);
            }

            if ($existing) {
                if (in_array($existing->status, ['rejected', 'cancelled'], true)) {
                    return $existing;
                }

                // Update proportionally when additional partial payments arrive under collected_amount basis
                if ($existing->calculation_basis === 'collected_amount') {
                    $newBalance = max(0.0, round($newAmount - (float) $existing->paid_amount, 2));
                    $newStatus = $existing->status;
                    if ($existing->status === 'approved' && $newBalance > 0 && $invoice->status === 'paid') {
                        $newStatus = 'payable';
                    } elseif ($existing->status === 'paid' && $newBalance > 0) {
                        $newStatus = 'payable';
                    }

                    $existing->update([
                        'payment_id' => $payment->id,
                        'base_amount' => $baseAmount,
                        'commission_amount' => $newAmount,
                        'balance_amount' => $newBalance,
                        'status' => $newStatus,
                        'payable_at' => $newStatus === 'payable' ? ($existing->payable_at ?? now()) : $existing->payable_at,
                    ]);

                    ActivityLog::record('partner_commission_updated', 'commissions', "Updated commission {$existing->commission_code} for verified payment {$payment->payment_reference}", $existing);
                }

                return $existing->fresh();
            }

            $commission = PartnerCommission::create([
                'commission_code' => PartnerCommission::generateCode(),
                'partner_id' => $partner->id,
                'customer_id' => $invoice->customer_id,
                'project_id' => $invoice->project_id,
                'quotation_id' => $quotation?->id,
                'invoice_id' => $invoice->id,
                'payment_id' => $payment->id,
                'commission_type' => $config['commission_type'],
                'commission_rate' => $config['commission_rate'],
                'calculation_basis' => $config['calculation_basis'],
                'is_project_override' => $config['is_project_override'],
                'base_amount' => $baseAmount,
                'commission_amount' => $newAmount,
                'paid_amount' => 0,
                'balance_amount' => $newAmount,
                'currency' => $invoice->currency ?: 'INR',
                'status' => 'pending',
                'earned_at' => now()->toDateString(),
                'notes' => "Auto-calculated ({$config['calculation_basis']}) on invoice {$invoice->invoice_number}",
                'created_by' => $actor->id,
            ]);

            ActivityLog::record('partner_commission_created', 'commissions', "Auto-created commission {$commission->commission_code} for {$partner->partner_code}", $commission);

            return $commission;
        });
    }

    public function approveCommission(PartnerCommission $commission, User $actor, bool $markPayable = false): PartnerCommission
    {
        return DB::transaction(function () use ($commission, $actor, $markPayable) {
            $locked = PartnerCommission::with(['partner', 'invoice', 'project'])->lockForUpdate()->findOrFail($commission->id);
            if ($locked->status !== 'pending') {
                throw ValidationException::withMessages(['status' => 'Only pending commissions can be approved.']);
            }

            $invoiceSettled = !$locked->invoice || $locked->invoice->status === 'paid' || $locked->calculation_basis === 'collected_amount';
            $shouldBePayable = $markPayable && $invoiceSettled && (float) $locked->balance_amount > 0;

            $locked->update([
                'status' => $shouldBePayable ? 'payable' : 'approved',
                'approved_by' => $actor->id,
                'approved_at' => now(),
                'payable_at' => $shouldBePayable ? now() : null,
            ]);

            ActivityLog::record('partner_commission_approved', 'commissions', "Approved commission {$locked->commission_code}", $locked);

            $this->notifyPartner($locked, 'commission_approved');
            if ($shouldBePayable) {
                $this->notifyPartner($locked, 'commission_payable');
            }

            return $locked->fresh();
        });
    }

    public function markPayable(PartnerCommission $commission, User $actor): PartnerCommission
    {
        return DB::transaction(function () use ($commission, $actor) {
            $locked = PartnerCommission::with(['partner', 'invoice'])->lockForUpdate()->findOrFail($commission->id);
            if (!in_array($locked->status, ['approved', 'payable'], true)) {
                throw ValidationException::withMessages(['status' => 'Only approved commissions can be marked payable.']);
            }
            if ($locked->invoice && $locked->calculation_basis === 'invoice_total' && $locked->invoice->status !== 'paid') {
                throw ValidationException::withMessages(['status' => 'Invoice must be fully paid before an invoice-total commission becomes payable.']);
            }

            if ($locked->status === 'approved') {
                $locked->update([
                    'status' => 'payable',
                    'payable_at' => now(),
                ]);
                ActivityLog::record('partner_commission_payable', 'commissions', "Marked commission {$locked->commission_code} as payable", $locked);
                $this->notifyPartner($locked, 'commission_payable');
            }

            return $locked->fresh();
        });
    }

    public function rejectCommission(PartnerCommission $commission, User $actor, string $reason): PartnerCommission
    {
        if (trim($reason) === '') {
            throw ValidationException::withMessages(['rejection_reason' => 'Rejection reason is required.']);
        }

        return DB::transaction(function () use ($commission, $actor, $reason) {
            $locked = PartnerCommission::lockForUpdate()->findOrFail($commission->id);
            if ($locked->status !== 'pending') {
                throw ValidationException::withMessages(['status' => 'Only pending commissions can be rejected.']);
            }

            $locked->update([
                'status' => 'rejected',
                'rejected_by' => $actor->id,
                'rejected_at' => now(),
                'rejection_reason' => trim($reason),
            ]);

            ActivityLog::record('partner_commission_rejected', 'commissions', "Rejected commission {$locked->commission_code}", $locked);

            return $locked->fresh();
        });
    }

    public function adjustForRefundOrCancellation(?Invoice $invoice, ?Project $project, float $refundAmount, string $reason, User $actor): void
    {
        DB::transaction(function () use ($invoice, $project, $refundAmount, $reason, $actor) {
            $query = PartnerCommission::with('partner')->lockForUpdate();
            if ($invoice) {
                $query->where('invoice_id', $invoice->id);
            } elseif ($project) {
                $query->where('project_id', $project->id);
            } else {
                return;
            }

            foreach ($query->get() as $com) {
                if (in_array($com->status, ['rejected', 'cancelled'], true)) {
                    continue;
                }

                // Preserve paid commission history without deleting or silently altering paid_amount
                if ($com->status === 'paid') {
                    $delta = round($this->calculateCommissionAmount($com->commission_type, (float) $com->commission_rate, $refundAmount), 2);
                    $com->update([
                        'adjusted_amount' => round((float) $com->adjusted_amount + $delta, 2),
                        'adjustment_reason' => trim($reason),
                    ]);
                    ActivityLog::record('partner_commission_adjusted', 'commissions', "Logged post-payout adjustment ({$delta}) on {$com->commission_code}: {$reason}", $com);
                    continue;
                }

                if ($project && !$invoice && $project->status === 'cancelled') {
                    $com->update([
                        'status' => 'cancelled',
                        'cancelled_at' => now(),
                        'adjusted_amount' => (float) $com->balance_amount,
                        'balance_amount' => 0,
                        'adjustment_reason' => trim($reason),
                    ]);
                    ActivityLog::record('partner_commission_cancelled', 'commissions', "Cancelled commission {$com->commission_code}: {$reason}", $com);
                    continue;
                }

                $newBase = max(0.0, round((float) $com->base_amount - $refundAmount, 2));
                $newCommission = $newBase <= 0
                    ? 0.0
                    : $this->calculateCommissionAmount($com->commission_type, (float) $com->commission_rate, $newBase);

                $reduction = max(0.0, round((float) $com->commission_amount - $newCommission, 2));
                $newBalance = max(0.0, round($newCommission - (float) $com->paid_amount, 2));

                $com->update([
                    'base_amount' => $newBase,
                    'commission_amount' => $newCommission,
                    'balance_amount' => $newBalance,
                    'adjusted_amount' => round((float) $com->adjusted_amount + $reduction, 2),
                    'adjustment_reason' => trim($reason),
                    'status' => $newCommission <= 0 ? 'cancelled' : ($newBalance <= 0 && (float) $com->paid_amount > 0 ? 'paid' : 'adjusted'),
                    'cancelled_at' => $newCommission <= 0 ? now() : $com->cancelled_at,
                ]);

                ActivityLog::record('partner_commission_adjusted', 'commissions', "Adjusted commission {$com->commission_code} by -{$reduction}: {$reason}", $com);
            }
        });
    }

    public function recordPayout(ChannelPartner $partner, User $actor, array $commissionIds, array $data): PartnerPayout
    {
        return DB::transaction(function () use ($partner, $actor, $commissionIds, $data) {
            if (!empty($data['idempotency_key']) && PartnerPayout::where('idempotency_key', $data['idempotency_key'])->exists()) {
                throw ValidationException::withMessages(['idempotency_key' => 'Duplicate payout submission prevented.']);
            }

            $ref = isset($data['payment_reference']) ? trim((string) $data['payment_reference']) : null;
            if ($ref !== null && $ref !== '' && PartnerPayout::where('partner_id', $partner->id)->where('payment_reference', $ref)->exists()) {
                throw ValidationException::withMessages(['payment_reference' => 'Duplicate payment reference detected for this partner.']);
            }

            $commissions = PartnerCommission::where('partner_id', $partner->id)
                ->whereIn('id', $commissionIds)
                ->whereIn('status', ['approved', 'payable'])
                ->where('balance_amount', '>', 0)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($commissions->isEmpty() || $commissions->count() !== count($commissionIds)) {
                throw ValidationException::withMessages(['commission_ids' => 'All selected commissions must be approved/payable and have an unpaid balance.']);
            }

            $maxAvailable = round((float) $commissions->sum('balance_amount'), 2);
            $requestedAmount = isset($data['amount']) && (float) $data['amount'] > 0
                ? round((float) $data['amount'], 2)
                : $maxAvailable;

            if ($requestedAmount <= 0 || $requestedAmount > $maxAvailable + 0.001) {
                throw ValidationException::withMessages(['amount' => 'Payout amount must be positive and cannot exceed the selected unpaid balance.']);
            }

            $payout = PartnerPayout::create([
                'payout_code' => PartnerPayout::generateCode(),
                'partner_id' => $partner->id,
                'amount' => $requestedAmount,
                'currency' => $data['currency'] ?? 'INR',
                'payment_method' => $data['payment_method'],
                'payment_reference' => $ref ?: null,
                'idempotency_key' => $data['idempotency_key'] ?? null,
                'payout_date' => $data['payout_date'] ?? now()->toDateString(),
                'notes' => $data['notes'] ?? null,
                'recorded_by' => $actor->id,
            ]);

            $remainingToAllocate = $requestedAmount;
            foreach ($commissions as $com) {
                if ($remainingToAllocate <= 0) {
                    break;
                }
                $comBalance = round((float) $com->balance_amount, 2);
                $allocate = min($remainingToAllocate, $comBalance);
                $newPaid = round((float) $com->paid_amount + $allocate, 2);
                $newBalance = max(0.0, round((float) $com->commission_amount - $newPaid, 2));

                $com->update([
                    'paid_amount' => $newPaid,
                    'balance_amount' => $newBalance,
                    'partner_payout_id' => $payout->id,
                    'status' => $newBalance <= 0 ? 'paid' : $com->status,
                ]);

                $payout->allocatedCommissions()->attach($com->id, ['allocated_amount' => $allocate]);
                $remainingToAllocate = round($remainingToAllocate - $allocate, 2);
            }

            ActivityLog::record('partner_payout_recorded', 'commissions', "Recorded payout {$payout->payout_code} ({$requestedAmount}) for {$partner->partner_code}", $payout);

            if ($partner->email) {
                app(TransactionalEmailService::class)->queueEventEmail(
                    'commission_paid',
                    $partner->email,
                    $partner->contact_name ?: $partner->company_name,
                    [
                        'payout_reference' => $payout->payout_code,
                        'amount' => $payout->currency . ' ' . number_format((float) $payout->amount, 2),
                        'cta_text' => 'View Payout History',
                        'cta_url' => route('partner.commissions.payouts'),
                    ],
                    'commission-paid:' . $payout->id,
                    $payout
                );
            }

            return $payout->fresh(['commissions', 'allocatedCommissions']);
        });
    }

    private function notifyPartner(PartnerCommission $commission, string $eventKey): void
    {
        $partner = $commission->partner;
        if (!$partner?->email) {
            return;
        }

        app(TransactionalEmailService::class)->queueEventEmail(
            $eventKey,
            $partner->email,
            $partner->contact_name ?: $partner->company_name,
            [
                'commission_code' => $commission->commission_code,
                'amount' => $commission->currency . ' ' . number_format((float) $commission->commission_amount, 2),
                'cta_text' => 'View My Commissions',
                'cta_url' => route('partner.commissions.index'),
            ],
            $eventKey . ':' . $commission->id,
            $commission
        );
    }
}
