<?php

namespace App\Services\Payments;

use App\Models\ActivityLog;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProjectMilestoneBillingService
{
    /**
     * Validate and save payment milestones for a project.
     * Preserves already-paid milestones and enforces 100% / budget caps.
     */
    public function syncMilestonesForProject(Project $project, array $milestonesData, User $actor): void
    {
        DB::transaction(function () use ($project, $milestonesData, $actor) {
            $lockedProject = Project::lockForUpdate()->findOrFail($project->id);
            $billingType = $milestonesData[0]['billing_type'] ?? null;
            $projectBudget = round((float) ($lockedProject->budget ?? 0), 2);

            $existingMilestones = ProjectMilestone::where('project_id', $lockedProject->id)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $submittedIds = collect($milestonesData)
                ->pluck('id')
                ->filter()
                ->map(fn ($id) => (int) $id)
                ->all();

            // Prevent removing paid or invoiced milestones
            foreach ($existingMilestones as $existing) {
                if (!in_array((int) $existing->id, $submittedIds, true)) {
                    if ($existing->payment_status === 'paid' || $existing->invoice_id) {
                        throw ValidationException::withMessages([
                            'milestones' => "Paid or invoiced milestone '{$existing->title}' cannot be removed.",
                        ]);
                    }
                    $existing->delete();
                }
            }

            if ($billingType === 'percentage') {
                $sumPct = 0.0;
                foreach ($milestonesData as $row) {
                    $existing = !empty($row['id']) ? $existingMilestones->get((int) $row['id']) : null;
                    if ($existing && $existing->payment_status === 'paid') {
                        $sumPct += (float) ($existing->billing_percentage ?? 0);
                    } else {
                        $sumPct += (float) ($row['billing_percentage'] ?? 0);
                    }
                }
                if (abs($sumPct - 100.0) > 0.01) {
                    throw ValidationException::withMessages([
                        'milestones' => 'Percentage-based payment milestones must total exactly 100%. Current total: ' . number_format($sumPct, 2) . '%.',
                    ]);
                }
            } elseif ($billingType === 'fixed') {
                $sumFixed = 0.0;
                foreach ($milestonesData as $row) {
                    $existing = !empty($row['id']) ? $existingMilestones->get((int) $row['id']) : null;
                    if ($existing && $existing->payment_status === 'paid') {
                        $sumFixed += (float) ($existing->billing_amount ?? 0);
                    } else {
                        $sumFixed += (float) ($row['billing_amount'] ?? 0);
                    }
                }
                if ($projectBudget > 0 && $sumFixed > $projectBudget + 0.01) {
                    throw ValidationException::withMessages([
                        'milestones' => 'Fixed-amount milestones total (' . number_format($sumFixed, 2) . ') cannot exceed the project budget (' . number_format($projectBudget, 2) . ').',
                    ]);
                }
            }

            foreach ($milestonesData as $index => $row) {
                $existing = !empty($row['id']) ? $existingMilestones->get((int) $row['id']) : null;

                if ($existing && $existing->payment_status === 'paid') {
                    // Paid milestones are strictly immutable
                    continue;
                }

                $rowType = $row['billing_type'] ?? $billingType ?? 'fixed';
                $pct = $rowType === 'percentage' ? round((float) ($row['billing_percentage'] ?? 0), 2) : null;
                $amount = $rowType === 'percentage'
                    ? round($projectBudget * (((float) $pct) / 100.0), 2)
                    : round((float) ($row['billing_amount'] ?? 0), 2);

                $payload = [
                    'project_id' => $lockedProject->id,
                    'title' => trim((string) $row['title']),
                    'description' => $row['description'] ?? null,
                    'due_date' => $row['due_date'] ?? null,
                    'billing_type' => $rowType,
                    'billing_percentage' => $pct,
                    'billing_amount' => $amount,
                    'is_client_visible' => (bool) ($row['is_client_visible'] ?? true),
                    'sort_order' => (int) ($row['sort_order'] ?? ($index + 1)),
                ];

                if ($existing) {
                    $existing->update($payload);
                } else {
                    $payload['payment_status'] = 'unpaid';
                    $payload['status'] = $row['status'] ?? 'pending';
                    $payload['created_by'] = $actor->id;
                    ProjectMilestone::create($payload);
                }
            }

            ActivityLog::record('project_milestones_synced', 'projects', "Updated payment milestones for {$lockedProject->project_code}", $lockedProject);
        });
    }

    /**
     * Safely delete an eligible unpaid milestone (without a paid/issued invoice).
     */
    public function deleteMilestone(ProjectMilestone $milestone): void
    {
        DB::transaction(function () use ($milestone) {
            $locked = ProjectMilestone::with(['project', 'invoice'])->lockForUpdate()->findOrFail($milestone->id);

            if ($locked->payment_status === 'paid') {
                throw ValidationException::withMessages([
                    'milestone' => 'Paid milestones are immutable and cannot be deleted.',
                ]);
            }

            if ($locked->invoice_id && $locked->invoice && $locked->invoice->status !== 'cancelled') {
                throw ValidationException::withMessages([
                    'milestone' => "Cannot delete milestone '{$locked->title}' because invoice {$locked->invoice->invoice_number} is already linked.",
                ]);
            }

            $project = $locked->project;
            $title = $locked->title;
            $locked->delete();

            ActivityLog::record('milestone_deleted', 'projects', "Deleted unpaid payment milestone '{$title}'", $project);
        });
    }

    /**
     * Compute the payable amount for a milestone.
     */
    public function resolveMilestoneAmount(ProjectMilestone $milestone): float
    {
        if ($milestone->billing_type === 'percentage' && $milestone->billing_percentage !== null) {
            $budget = (float) ($milestone->project->budget ?? 0);
            if ($budget > 0) {
                return round($budget * ((float) $milestone->billing_percentage / 100.0), 2);
            }
        }
        return round((float) ($milestone->billing_amount ?? 0), 2);
    }

    /**
     * Ensure a single, non-duplicate Invoice exists for a payable milestone.
     */
    public function ensureInvoiceForMilestone(ProjectMilestone $milestone, User $actor): Invoice
    {
        return DB::transaction(function () use ($milestone, $actor) {
            $locked = ProjectMilestone::with(['project.customer', 'invoice'])->lockForUpdate()->findOrFail($milestone->id);

            if ($locked->payment_status === 'paid') {
                throw ValidationException::withMessages([
                    'milestone' => 'This milestone is already paid.',
                ]);
            }

            if ($locked->invoice_id && $locked->invoice && $locked->invoice->status !== 'cancelled') {
                return $locked->invoice;
            }

            $amount = $this->resolveMilestoneAmount($locked);
            if ($amount <= 0) {
                throw ValidationException::withMessages([
                    'milestone' => 'Milestone payable amount must be greater than zero.',
                ]);
            }

            $project = $locked->project;
            $customer = $project->customer;

            $invoice = Invoice::create([
                'invoice_number' => Invoice::generateNumber(),
                'quotation_id' => $project->quotation_id,
                'customer_id' => $project->customer_id,
                'project_id' => $project->id,
                'project_milestone_id' => $locked->id,
                'payment_category' => 'milestone',
                'created_by' => $actor->id,
                'title' => "{$project->title} — Milestone: {$locked->title}",
                'currency' => $project->currency ?: 'INR',
                'subtotal' => $amount,
                'discount_type' => 'fixed',
                'discount_value' => 0,
                'discount_amount' => 0,
                'tax_type' => 'none',
                'cgst_rate' => 0,
                'sgst_rate' => 0,
                'igst_rate' => 0,
                'cgst_amount' => 0,
                'sgst_amount' => 0,
                'igst_amount' => 0,
                'tax_amount' => 0,
                'grand_total' => $amount,
                'paid_amount' => 0,
                'balance_due' => $amount,
                'invoice_date' => now()->toDateString(),
                'due_date' => ($locked->due_date ?? now()->addDays(7))->toDateString(),
                'billing_name' => $customer?->company_name ?: $customer?->contact_name,
                'billing_gstin' => $customer?->gstin,
                'billing_address' => $customer?->billing_address,
                'status' => 'sent',
                'sent_at' => now(),
            ]);

            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'item_name' => "Milestone: {$locked->title}",
                'description' => $locked->description ?: "Project {$project->project_code} milestone payment",
                'quantity' => 1,
                'unit_price' => $amount,
                'line_total' => $amount,
                'sort_order' => 1,
            ]);

            $locked->update([
                'invoice_id' => $invoice->id,
                'payment_status' => 'invoiced',
            ]);

            ActivityLog::record(
                'milestone_invoice_created',
                'finance',
                "Generated invoice {$invoice->invoice_number} for milestone '{$locked->title}'",
                $invoice
            );

            return $invoice;
        });
    }
}
