<?php

namespace App\Services\Finance;

use App\Models\ActivityLog;
use App\Models\Expense;
use App\Models\ExpenseHistory;
use App\Models\ExpensePayment;
use App\Models\RecurringExpense;
use App\Models\User;
use App\Models\VendorBill;
use App\Services\Email\TransactionalEmailService;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ExpenseWorkflowService
{
    public function __construct(
        private TransactionalEmailService $emailService,
    ) {}

    public function computeTaxAmounts(float $subtotal, string $taxType, float $taxRate): array
    {
        $subtotal = max(0.0, round($subtotal, 2));
        $rate = max(0.0, min(50.0, round($taxRate, 2)));

        $cgst = 0.0;
        $sgst = 0.0;
        $igst = 0.0;

        if ($taxType === 'cgst_sgst' && $rate > 0) {
            $halfRate = $rate / 2.0;
            $cgst = round($subtotal * $halfRate / 100.0, 2);
            $sgst = round($subtotal * $halfRate / 100.0, 2);
        } elseif ($taxType === 'igst' && $rate > 0) {
            $igst = round($subtotal * $rate / 100.0, 2);
        } elseif ($taxType === 'flat' && $rate > 0) {
            $igst = round($subtotal * $rate / 100.0, 2);
        }

        $taxAmount = round($cgst + $sgst + $igst, 2);
        $total = round($subtotal + $taxAmount, 2);

        return [
            'subtotal_amount' => $subtotal,
            'tax_rate' => $taxType === 'none' ? 0.0 : $rate,
            'cgst_amount' => $cgst,
            'sgst_amount' => $sgst,
            'igst_amount' => $igst,
            'tax_amount' => $taxAmount,
            'total_amount' => $total,
        ];
    }

    public function createExpense(array $data, User $actor, ?UploadedFile $attachment = null, bool $submitImmediately = false): Expense
    {
        return DB::transaction(function () use ($data, $actor, $attachment, $submitImmediately) {
            $calc = $this->computeTaxAmounts(
                (float) ($data['subtotal_amount'] ?? 0),
                (string) ($data['tax_type'] ?? 'none'),
                (float) ($data['tax_rate'] ?? 0)
            );

            $attachmentPath = null;
            $attachmentName = null;
            if ($attachment instanceof UploadedFile && $attachment->isValid()) {
                $attachmentPath = Storage::disk('local')->putFile('private/expenses', $attachment);
                $attachmentName = $attachment->getClientOriginalName();
            }

            $expense = Expense::create([
                'expense_code' => Expense::generateCode(),
                'title' => trim((string) $data['title']),
                'description' => $data['description'] ?? null,
                'expense_category_id' => $data['expense_category_id'] ?? null,
                'vendor_id' => !empty($data['vendor_id']) ? $data['vendor_id'] : null,
                'recurring_expense_id' => $data['recurring_expense_id'] ?? null,
                'vendor_bill_id' => $data['vendor_bill_id'] ?? null,
                'expense_date' => $data['expense_date'],
                'period_key_date' => $data['period_key_date'] ?? null,
                'subtotal_amount' => $calc['subtotal_amount'],
                'tax_type' => $data['tax_type'] ?? 'none',
                'tax_rate' => $calc['tax_rate'],
                'cgst_amount' => $calc['cgst_amount'],
                'sgst_amount' => $calc['sgst_amount'],
                'igst_amount' => $calc['igst_amount'],
                'tax_amount' => $calc['tax_amount'],
                'total_amount' => $calc['total_amount'],
                'paid_amount' => 0,
                'balance_amount' => $calc['total_amount'],
                'currency' => $data['currency'] ?? 'INR',
                'status' => 'draft',
                'payment_method' => $data['payment_method'] ?? null,
                'payment_reference' => $data['payment_reference'] ?? null,
                'attachment_path' => $attachmentPath,
                'attachment_name' => $attachmentName,
                'internal_notes' => $data['internal_notes'] ?? null,
                'created_by' => $actor->id,
            ]);

            ExpenseHistory::create([
                'expense_id' => $expense->id,
                'actor_user_id' => $actor->id,
                'action' => 'created',
                'previous_status' => null,
                'new_status' => 'draft',
                'note' => 'Expense created.',
                'created_at' => now(),
            ]);

            ActivityLog::record('expense_created', 'expenses', "Created expense {$expense->expense_code}", $expense);

            if ($submitImmediately) {
                return $this->submitExpense($expense, $actor);
            }

            return $expense->fresh(['category', 'vendor', 'histories']);
        });
    }

    public function updateExpense(Expense $expense, array $data, User $actor, ?UploadedFile $attachment = null): Expense
    {
        return DB::transaction(function () use ($expense, $data, $actor, $attachment) {
            $locked = Expense::lockForUpdate()->findOrFail($expense->id);

            if ($locked->is_locked || in_array($locked->status, ['approved', 'partially_paid', 'paid'], true)) {
                throw ValidationException::withMessages([
                    'expense' => 'Approved or paid expenses are locked and cannot be edited directly. Use controlled payment reversal if needed.',
                ]);
            }

            $calc = $this->computeTaxAmounts(
                (float) ($data['subtotal_amount'] ?? $locked->subtotal_amount),
                (string) ($data['tax_type'] ?? $locked->tax_type),
                (float) ($data['tax_rate'] ?? $locked->tax_rate)
            );

            $update = [
                'title' => trim((string) $data['title']),
                'description' => $data['description'] ?? null,
                'expense_category_id' => $data['expense_category_id'] ?? null,
                'vendor_id' => !empty($data['vendor_id']) ? $data['vendor_id'] : null,
                'expense_date' => $data['expense_date'],
                'subtotal_amount' => $calc['subtotal_amount'],
                'tax_type' => $data['tax_type'] ?? 'none',
                'tax_rate' => $calc['tax_rate'],
                'cgst_amount' => $calc['cgst_amount'],
                'sgst_amount' => $calc['sgst_amount'],
                'igst_amount' => $calc['igst_amount'],
                'tax_amount' => $calc['tax_amount'],
                'total_amount' => $calc['total_amount'],
                'balance_amount' => max(0, round($calc['total_amount'] - (float) $locked->paid_amount, 2)),
                'payment_method' => $data['payment_method'] ?? null,
                'payment_reference' => $data['payment_reference'] ?? null,
                'internal_notes' => $data['internal_notes'] ?? null,
            ];

            if ($attachment instanceof UploadedFile && $attachment->isValid()) {
                $update['attachment_path'] = Storage::disk('local')->putFile('private/expenses', $attachment);
                $update['attachment_name'] = $attachment->getClientOriginalName();
            }

            $locked->update($update);

            ExpenseHistory::create([
                'expense_id' => $locked->id,
                'actor_user_id' => $actor->id,
                'action' => 'updated',
                'previous_status' => $locked->status,
                'new_status' => $locked->status,
                'note' => 'Expense details updated.',
                'created_at' => now(),
            ]);

            ActivityLog::record('expense_updated', 'expenses', "Updated expense {$locked->expense_code}", $locked);

            return $locked->fresh(['category', 'vendor', 'histories']);
        });
    }

    public function submitExpense(Expense $expense, User $actor): Expense
    {
        return DB::transaction(function () use ($expense, $actor) {
            $locked = Expense::lockForUpdate()->findOrFail($expense->id);
            if (!in_array($locked->status, ['draft', 'rejected'], true)) {
                throw ValidationException::withMessages(['status' => 'Only draft or rejected expenses can be submitted for approval.']);
            }

            $prev = $locked->status;
            $locked->update([
                'status' => 'submitted',
                'submitted_by' => $actor->id,
                'submitted_at' => now(),
                'rejection_reason' => null,
            ]);

            ExpenseHistory::create([
                'expense_id' => $locked->id,
                'actor_user_id' => $actor->id,
                'action' => 'submitted',
                'previous_status' => $prev,
                'new_status' => 'submitted',
                'note' => 'Submitted for approval.',
                'created_at' => now(),
            ]);

            ActivityLog::record('expense_submitted', 'expenses', "Submitted expense {$locked->expense_code} for approval", $locked);

            $adminRecipients = User::whereHas('roles', fn ($q) => $q->whereIn('slug', ['admin', 'super_admin']))->where('is_active', true)->get(['id', 'name', 'email']);
            foreach ($adminRecipients as $admin) {
                if ($admin->email) {
                    $this->emailService->queueEventEmail(
                        'expense_submitted',
                        $admin->email,
                        $admin->name,
                        [
                            'expense_code' => $locked->expense_code,
                            'expense_title' => $locked->title,
                            'expense_amount' => number_format((float) $locked->total_amount, 2),
                            'submitted_by' => $actor->name,
                            'subject' => "Expense {$locked->expense_code} Submitted for Approval",
                            'cta_text' => 'Review Expense',
                            'cta_url' => route('admin.expenses.show', $locked),
                        ],
                        'expense-submitted:' . $locked->id . ':' . $admin->id . ':' . now()->timestamp,
                        $locked
                    );
                }
            }

            return $locked->fresh();
        });
    }

    public function approveExpense(Expense $expense, User $actor, ?string $note = null): Expense
    {
        return DB::transaction(function () use ($expense, $actor, $note) {
            $locked = Expense::with('creator')->lockForUpdate()->findOrFail($expense->id);
            if ($locked->status !== 'submitted') {
                throw ValidationException::withMessages(['status' => 'Only submitted expenses can be approved.']);
            }

            $locked->update([
                'status' => 'approved',
                'approved_by' => $actor->id,
                'approved_at' => now(),
                'is_locked' => true,
            ]);

            ExpenseHistory::create([
                'expense_id' => $locked->id,
                'actor_user_id' => $actor->id,
                'action' => 'approved',
                'previous_status' => 'submitted',
                'new_status' => 'approved',
                'note' => $note ?: 'Expense approved.',
                'created_at' => now(),
            ]);

            ActivityLog::record('expense_approved', 'expenses', "Approved expense {$locked->expense_code}", $locked);

            if ($locked->creator && $locked->creator->email) {
                $this->emailService->queueEventEmail(
                    'expense_approved_or_rejected',
                    $locked->creator->email,
                    $locked->creator->name,
                    [
                        'expense_code' => $locked->expense_code,
                        'expense_title' => $locked->title,
                        'expense_amount' => number_format((float) $locked->total_amount, 2),
                        'decision' => 'Approved',
                        'decision_note' => $note ?: 'Approved for payment.',
                        'subject' => "Expense {$locked->expense_code} Approved",
                        'cta_text' => 'View Expense',
                        'cta_url' => route('admin.expenses.show', $locked),
                    ],
                    'expense-approved:' . $locked->id . ':' . now()->timestamp,
                    $locked
                );
            }

            return $locked->fresh();
        });
    }

    public function rejectExpense(Expense $expense, User $actor, string $reason): Expense
    {
        if (trim($reason) === '') {
            throw ValidationException::withMessages(['rejection_reason' => 'A rejection reason is required.']);
        }

        return DB::transaction(function () use ($expense, $actor, $reason) {
            $locked = Expense::with('creator')->lockForUpdate()->findOrFail($expense->id);
            if ($locked->status !== 'submitted') {
                throw ValidationException::withMessages(['status' => 'Only submitted expenses can be rejected.']);
            }

            $locked->update([
                'status' => 'rejected',
                'rejected_by' => $actor->id,
                'rejected_at' => now(),
                'rejection_reason' => trim($reason),
                'is_locked' => false,
            ]);

            ExpenseHistory::create([
                'expense_id' => $locked->id,
                'actor_user_id' => $actor->id,
                'action' => 'rejected',
                'previous_status' => 'submitted',
                'new_status' => 'rejected',
                'note' => trim($reason),
                'created_at' => now(),
            ]);

            ActivityLog::record('expense_rejected', 'expenses', "Rejected expense {$locked->expense_code}", $locked);

            if ($locked->creator && $locked->creator->email) {
                $this->emailService->queueEventEmail(
                    'expense_approved_or_rejected',
                    $locked->creator->email,
                    $locked->creator->name,
                    [
                        'expense_code' => $locked->expense_code,
                        'expense_title' => $locked->title,
                        'expense_amount' => number_format((float) $locked->total_amount, 2),
                        'decision' => 'Rejected',
                        'decision_note' => 'Reason: ' . trim($reason),
                        'subject' => "Expense {$locked->expense_code} Rejected",
                        'cta_text' => 'View Expense',
                        'cta_url' => route('admin.expenses.show', $locked),
                    ],
                    'expense-rejected:' . $locked->id . ':' . now()->timestamp,
                    $locked
                );
            }

            return $locked->fresh();
        });
    }

    public function recordExpensePayment(Expense $expense, User $actor, array $data, ?UploadedFile $receipt = null): ExpensePayment
    {
        return DB::transaction(function () use ($expense, $actor, $data, $receipt) {
            $locked = Expense::lockForUpdate()->findOrFail($expense->id);

            if (!in_array($locked->status, ['approved', 'partially_paid'], true)) {
                throw ValidationException::withMessages(['status' => 'Expense must be approved before recording payments.']);
            }

            $amount = round((float) ($data['amount'] ?? 0), 2);
            if ($amount <= 0) {
                throw ValidationException::withMessages(['amount' => 'Payment amount must be greater than zero.']);
            }
            if ($amount > (float) $locked->balance_amount + 0.001) {
                throw ValidationException::withMessages(['amount' => 'Payment amount cannot exceed remaining balance.']);
            }

            $ref = isset($data['payment_reference']) ? trim((string) $data['payment_reference']) : null;
            if ($ref !== null && $ref !== '') {
                $dupRef = ExpensePayment::where('expense_id', $locked->id)
                    ->where('payment_reference', $ref)
                    ->whereNull('reversed_at')
                    ->exists();
                if ($dupRef) {
                    throw ValidationException::withMessages(['payment_reference' => 'Duplicate payment reference detected for this expense.']);
                }
            }

            $idempotencyKey = $data['idempotency_key'] ?? null;
            if ($idempotencyKey && ExpensePayment::where('idempotency_key', $idempotencyKey)->exists()) {
                throw ValidationException::withMessages(['idempotency_key' => 'Duplicate payment submission prevented.']);
            }

            $receiptPath = null;
            $receiptName = null;
            if ($receipt instanceof UploadedFile && $receipt->isValid()) {
                $receiptPath = Storage::disk('local')->putFile('private/expense-receipts', $receipt);
                $receiptName = $receipt->getClientOriginalName();
            }

            $payment = ExpensePayment::create([
                'expense_id' => $locked->id,
                'vendor_id' => $locked->vendor_id,
                'vendor_bill_id' => $locked->vendor_bill_id,
                'payment_date' => $data['payment_date'] ?? now()->toDateString(),
                'amount' => $amount,
                'payment_method' => $data['payment_method'],
                'payment_reference' => $ref ?: null,
                'idempotency_key' => $idempotencyKey ?: null,
                'receipt_path' => $receiptPath,
                'receipt_name' => $receiptName,
                'notes' => $data['notes'] ?? null,
                'recorded_by' => $actor->id,
            ]);

            $prevStatus = $locked->status;
            $newPaid = round((float) $locked->paid_amount + $amount, 2);
            $newBalance = max(0.0, round((float) $locked->total_amount - $newPaid, 2));
            $newStatus = $newBalance <= 0 ? 'paid' : 'partially_paid';

            $locked->update([
                'paid_amount' => $newPaid,
                'balance_amount' => $newBalance,
                'status' => $newStatus,
                'payment_method' => $data['payment_method'],
                'payment_reference' => $ref ?: $locked->payment_reference,
                'paid_at' => $newStatus === 'paid' ? now() : null,
                'is_locked' => true,
            ]);

            ExpenseHistory::create([
                'expense_id' => $locked->id,
                'actor_user_id' => $actor->id,
                'action' => 'payment_recorded',
                'previous_status' => $prevStatus,
                'new_status' => $newStatus,
                'note' => "Recorded payment of {$amount} via {$data['payment_method']}" . ($ref ? " (Ref: {$ref})" : ''),
                'created_at' => now(),
            ]);

            ActivityLog::record('expense_payment_recorded', 'expenses', "Recorded payment {$amount} on {$locked->expense_code}", $locked);

            return $payment;
        });
    }

    public function reverseExpensePayment(ExpensePayment $payment, User $actor, string $reason): ExpensePayment
    {
        if (trim($reason) === '') {
            throw ValidationException::withMessages(['reversal_reason' => 'Reversal reason is required.']);
        }

        return DB::transaction(function () use ($payment, $actor, $reason) {
            $lockedPayment = ExpensePayment::lockForUpdate()->findOrFail($payment->id);
            if ($lockedPayment->reversed_at !== null) {
                throw ValidationException::withMessages(['payment' => 'Payment has already been reversed.']);
            }

            $lockedPayment->update([
                'reversed_at' => now(),
                'reversed_by' => $actor->id,
                'reversal_reason' => trim($reason),
            ]);

            if ($lockedPayment->expense_id) {
                $expense = Expense::lockForUpdate()->findOrFail($lockedPayment->expense_id);
                $prevStatus = $expense->status;
                $activePaid = (float) ExpensePayment::where('expense_id', $expense->id)->whereNull('reversed_at')->sum('amount');
                $newBalance = max(0.0, round((float) $expense->total_amount - $activePaid, 2));
                $newStatus = $activePaid <= 0 ? 'approved' : ($newBalance <= 0 ? 'paid' : 'partially_paid');

                $expense->update([
                    'paid_amount' => round($activePaid, 2),
                    'balance_amount' => $newBalance,
                    'status' => $newStatus,
                    'paid_at' => $newStatus === 'paid' ? $expense->paid_at : null,
                ]);

                ExpenseHistory::create([
                    'expense_id' => $expense->id,
                    'actor_user_id' => $actor->id,
                    'action' => 'payment_reversed',
                    'previous_status' => $prevStatus,
                    'new_status' => $newStatus,
                    'note' => "Reversed payment #{$lockedPayment->id}: " . trim($reason),
                    'created_at' => now(),
                ]);
            }

            if ($lockedPayment->vendor_bill_id) {
                $bill = VendorBill::lockForUpdate()->findOrFail($lockedPayment->vendor_bill_id);
                $activePaid = (float) ExpensePayment::where('vendor_bill_id', $bill->id)->whereNull('reversed_at')->sum('amount');
                $newBalance = max(0.0, round((float) $bill->total_amount - $activePaid, 2));
                $bill->update([
                    'paid_amount' => round($activePaid, 2),
                    'balance_amount' => $newBalance,
                    'status' => $activePaid <= 0 ? 'unpaid' : ($newBalance <= 0 ? 'paid' : 'partially_paid'),
                ]);
            }

            return $lockedPayment->fresh();
        });
    }

    public function recordVendorBillPayment(VendorBill $bill, User $actor, array $data, ?UploadedFile $receipt = null): ExpensePayment
    {
        return DB::transaction(function () use ($bill, $actor, $data, $receipt) {
            $locked = VendorBill::lockForUpdate()->findOrFail($bill->id);
            if ($locked->status === 'cancelled' || $locked->status === 'paid') {
                throw ValidationException::withMessages(['bill' => 'This vendor bill is already settled or cancelled.']);
            }

            $amount = round((float) ($data['amount'] ?? 0), 2);
            if ($amount <= 0 || $amount > (float) $locked->balance_amount + 0.001) {
                throw ValidationException::withMessages(['amount' => 'Payment amount must be positive and cannot exceed bill balance.']);
            }

            $ref = isset($data['payment_reference']) ? trim((string) $data['payment_reference']) : null;
            if ($ref !== null && $ref !== '') {
                $dup = ExpensePayment::where('vendor_bill_id', $locked->id)
                    ->where('payment_reference', $ref)
                    ->whereNull('reversed_at')
                    ->exists();
                if ($dup) {
                    throw ValidationException::withMessages(['payment_reference' => 'Duplicate payment reference for this vendor bill.']);
                }
            }

            $receiptPath = null;
            $receiptName = null;
            if ($receipt instanceof UploadedFile && $receipt->isValid()) {
                $receiptPath = Storage::disk('local')->putFile('private/vendor-bill-receipts', $receipt);
                $receiptName = $receipt->getClientOriginalName();
            }

            $payment = ExpensePayment::create([
                'vendor_id' => $locked->vendor_id,
                'vendor_bill_id' => $locked->id,
                'payment_date' => $data['payment_date'] ?? now()->toDateString(),
                'amount' => $amount,
                'payment_method' => $data['payment_method'],
                'payment_reference' => $ref ?: null,
                'receipt_path' => $receiptPath,
                'receipt_name' => $receiptName,
                'notes' => $data['notes'] ?? null,
                'recorded_by' => $actor->id,
            ]);

            $newPaid = round((float) $locked->paid_amount + $amount, 2);
            $newBalance = max(0.0, round((float) $locked->total_amount - $newPaid, 2));
            $locked->update([
                'paid_amount' => $newPaid,
                'balance_amount' => $newBalance,
                'status' => $newBalance <= 0 ? 'paid' : 'partially_paid',
            ]);

            ActivityLog::record('vendor_bill_payment', 'vendor_bills', "Recorded payment {$amount} on bill {$locked->bill_number}", $locked);

            return $payment;
        });
    }

    /**
     * Generate expenses for active recurring schedules due on or before $asOf.
     * Idempotent: unique(recurring_expense_id, period_key_date) + existence check prevents duplicates.
     */
    public function generateDueRecurringExpenses(?Carbon $asOf = null, ?User $actor = null): int
    {
        $cutoff = ($asOf ?? now())->copy()->startOfDay();
        $generatedCount = 0;

        $schedules = RecurringExpense::where('status', 'active')
            ->whereNotNull('next_due_date')
            ->whereDate('next_due_date', '<=', $cutoff->toDateString())
            ->get();

        foreach ($schedules as $schedule) {
            DB::transaction(function () use ($schedule, $actor, &$generatedCount) {
                $locked = RecurringExpense::lockForUpdate()->findOrFail($schedule->id);
                if ($locked->status !== 'active' || !$locked->next_due_date) {
                    return;
                }

                $dueDate = $locked->next_due_date->copy()->startOfDay();
                if ($locked->end_date && $dueDate->gt($locked->end_date->copy()->startOfDay())) {
                    $locked->update(['status' => 'completed']);
                    return;
                }

                $alreadyExists = Expense::where('recurring_expense_id', $locked->id)
                    ->whereDate('period_key_date', $dueDate->toDateString())
                    ->exists();

                if (!$alreadyExists) {
                    $subtotal = round((float) $locked->estimated_amount, 2);
                    $taxRate = round((float) ($locked->tax_rate ?? 0), 2);
                    $taxType = $taxRate > 0 ? 'flat' : 'none';
                    $calc = $this->computeTaxAmounts($subtotal, $taxType, $taxRate);

                    $expense = Expense::create([
                        'expense_code' => Expense::generateCode(),
                        'title' => $locked->title,
                        'description' => "Auto-generated from recurring schedule {$locked->expense_code} for {$dueDate->format('d M Y')}.",
                        'expense_category_id' => $locked->expense_category_id,
                        'vendor_id' => $locked->vendor_id,
                        'recurring_expense_id' => $locked->id,
                        'expense_date' => $dueDate->toDateString(),
                        'period_key_date' => $dueDate->toDateString(),
                        'subtotal_amount' => $calc['subtotal_amount'],
                        'tax_type' => $taxType,
                        'tax_rate' => $calc['tax_rate'],
                        'cgst_amount' => $calc['cgst_amount'],
                        'sgst_amount' => $calc['sgst_amount'],
                        'igst_amount' => $calc['igst_amount'],
                        'tax_amount' => $calc['tax_amount'],
                        'total_amount' => $calc['total_amount'],
                        'paid_amount' => 0,
                        'balance_amount' => $calc['total_amount'],
                        'currency' => $locked->currency ?: 'INR',
                        'status' => 'submitted', // Never auto-marked as paid
                        'submitted_by' => $actor?->id ?? $locked->created_by,
                        'submitted_at' => now(),
                        'created_by' => $actor?->id ?? $locked->created_by,
                    ]);

                    ExpenseHistory::create([
                        'expense_id' => $expense->id,
                        'actor_user_id' => $actor?->id ?? $locked->created_by,
                        'action' => 'recurring_generated',
                        'previous_status' => null,
                        'new_status' => 'submitted',
                        'note' => "Generated from recurring schedule {$locked->expense_code}.",
                        'created_at' => now(),
                    ]);

                    $recipients = User::whereHas('roles', fn ($q) => $q->whereIn('slug', ['admin', 'super_admin']))
                        ->where('is_active', true)
                        ->get(['id', 'name', 'email']);

                    foreach ($recipients as $recipient) {
                        if ($recipient->email) {
                            $this->emailService->queueEventEmail(
                                'recurring_expense_generated',
                                $recipient->email,
                                $recipient->name,
                                [
                                    'expense_code' => $expense->expense_code,
                                    'expense_title' => $expense->title,
                                    'expense_amount' => number_format((float) $expense->total_amount, 2),
                                    'recurring_code' => $locked->expense_code,
                                    'subject' => "Recurring Expense {$expense->expense_code} Generated — Tech Googly",
                                    'cta_text' => 'View Expense',
                                    'cta_url' => route('admin.expenses.show', $expense),
                                ],
                                'recurring-generated:' . $expense->id . ':' . $recipient->id,
                                $expense
                            );
                        }
                    }

                    $generatedCount++;
                }

                $nextDue = $this->advanceDate($dueDate, $locked->billing_cycle, $locked->custom_interval_days);
                $nextStatus = ($locked->end_date && $nextDue->gt($locked->end_date->copy()->startOfDay())) ? 'completed' : 'active';

                $locked->update([
                    'next_due_date' => $nextDue->toDateString(),
                    'last_generated_at' => now(),
                    'status' => $nextStatus,
                ]);
            });
        }

        return $generatedCount;
    }

    /**
     * Queue idempotent vendor bill due-soon (within 7 days) and overdue reminders.
     */
    public function processVendorBillReminders(?Carbon $asOf = null): array
    {
        $today = ($asOf ?? now())->copy()->startOfDay();
        $dueSoonEnd = $today->copy()->addDays(7);

        $bills = VendorBill::with('vendor:id,vendor_name')
            ->whereIn('status', ['unpaid', 'partially_paid', 'overdue'])
            ->where('balance_amount', '>', 0)
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<=', $dueSoonEnd->toDateString())
            ->get();

        $recipients = User::whereHas('roles', fn ($q) => $q->whereIn('slug', ['admin', 'super_admin', 'accountant']))
            ->where('is_active', true)
            ->get(['id', 'name', 'email']);

        $dueSoonQueued = 0;
        $overdueQueued = 0;

        foreach ($bills as $bill) {
            $dueDate = $bill->due_date->copy()->startOfDay();
            $isOverdue = $dueDate->lt($today);
            $eventKey = $isOverdue ? 'vendor_bill_overdue' : 'vendor_bill_due_soon';

            foreach ($recipients as $recipient) {
                if (!$recipient->email) {
                    continue;
                }

                $idempotencyKey = $isOverdue
                    ? "vendor-bill-overdue:{$bill->id}:{$today->toDateString()}:{$recipient->id}"
                    : "vendor-bill-due-soon:{$bill->id}:{$dueDate->toDateString()}:{$recipient->id}";

                $log = $this->emailService->queueEventEmail(
                    $eventKey,
                    $recipient->email,
                    $recipient->name,
                    [
                        'bill_number' => $bill->bill_number,
                        'vendor_name' => $bill->vendor?->vendor_name ?? 'Vendor',
                        'balance_amount' => number_format((float) $bill->balance_amount, 2),
                        'due_date' => $dueDate->format('d M Y'),
                        'subject' => ($isOverdue ? 'OVERDUE ' : '') . "Vendor Bill {$bill->bill_number} — Tech Googly",
                        'cta_text' => 'View Vendor Bill',
                        'cta_url' => route('admin.vendor-bills.show', $bill),
                    ],
                    $idempotencyKey,
                    $bill
                );

                if ($log && $log->wasRecentlyCreated) {
                    if ($isOverdue) {
                        $overdueQueued++;
                    } else {
                        $dueSoonQueued++;
                    }
                }
            }
        }

        return [
            'due_soon_queued' => $dueSoonQueued,
            'overdue_queued' => $overdueQueued,
        ];
    }

    private function advanceDate(Carbon $date, string $cycle, ?int $customDays): Carbon
    {
        return match ($cycle) {
            'monthly' => $date->copy()->addMonthNoOverflow(),
            'quarterly' => $date->copy()->addMonthsNoOverflow(3),
            'half_yearly' => $date->copy()->addMonthsNoOverflow(6),
            'yearly' => $date->copy()->addYearNoOverflow(),
            'custom' => $date->copy()->addDays(max(1, (int) ($customDays ?: 30))),
            default => $date->copy()->addMonthNoOverflow(),
        };
    }
}
