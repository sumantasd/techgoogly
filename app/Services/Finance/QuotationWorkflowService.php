<?php

namespace App\Services\Finance;

use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\Quotation;
use App\Models\User;
use App\Services\Payments\ProjectMilestoneBillingService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class QuotationWorkflowService
{
    public function __construct(
        private ProjectMilestoneBillingService $milestoneBillingService,
    ) {}

    public function respondByCustomer(Quotation $quotation, User $actor, string $decision, ?string $rejectionReason = null): Quotation
    {
        return DB::transaction(function () use ($quotation, $actor, $decision, $rejectionReason) {
            $locked = Quotation::lockForUpdate()->findOrFail($quotation->id);

            if (!$locked->isPendingApproval()) {
                throw ValidationException::withMessages([
                    'decision' => 'This quotation is no longer awaiting customer response.',
                ]);
            }

            $isAccepted = $decision === 'accepted';
            $locked->update([
                'status' => $isAccepted ? 'accepted' : 'rejected',
                'responded_at' => now(),
                'responded_by_user_id' => $actor->id,
                'approval_method' => $isAccepted ? 'customer' : null,
                'approved_by_user_id' => $isAccepted ? $actor->id : null,
                'approved_at' => $isAccepted ? now() : null,
                'rejection_reason' => $isAccepted ? null : ($rejectionReason ?: 'Declined by customer'),
            ]);

            ActivityLog::record(
                'quotation_' . $decision,
                'finance',
                "Customer {$decision} quotation {$locked->quotation_number} via Customer Portal",
                $locked
            );

            $locked->loadMissing('customer');
            if ($locked->customer?->email) {
                app(\App\Services\Email\TransactionalEmailService::class)->queueEventEmail(
                    'quotation_status_changed',
                    $locked->customer->email,
                    $locked->customer->contact_name ?: ($locked->customer->company_name ?? 'Customer'),
                    [
                        'quote_number' => $locked->quotation_number,
                        'status' => ucfirst($decision),
                        'cta_text' => 'View Quotation',
                        'cta_url' => route('client.quotations.show', $locked),
                    ],
                    'quotation-status:' . $locked->id . ':' . $locked->status,
                    $locked
                );
            }

            return $locked->fresh();
        });
    }

    public function approveByAdmin(Quotation $quotation, User $admin, ?string $notes = null): Quotation
    {
        return DB::transaction(function () use ($quotation, $admin, $notes) {
            $locked = Quotation::lockForUpdate()->findOrFail($quotation->id);

            if ($locked->status === 'rejected') {
                throw ValidationException::withMessages([
                    'quotation' => 'Rejected quotations cannot be approved or converted.',
                ]);
            }

            if (!$locked->isPendingApproval()) {
                throw ValidationException::withMessages([
                    'quotation' => 'Only pending quotations can be manually approved.',
                ]);
            }

            $locked->update([
                'status' => 'admin_approved',
                'responded_at' => now(),
                'responded_by_user_id' => $admin->id,
                'approval_method' => 'admin',
                'approved_by_user_id' => $admin->id,
                'approved_at' => now(),
                'approval_notes' => $notes ?: 'Manually approved by Admin on behalf of customer.',
            ]);

            ActivityLog::record(
                'quotation_admin_approved',
                'finance',
                "Admin ({$admin->name}) manually approved quotation {$locked->quotation_number}",
                $locked
            );

            $locked->loadMissing('customer');
            if ($locked->customer?->email) {
                app(\App\Services\Email\TransactionalEmailService::class)->queueEventEmail(
                    'quotation_status_changed',
                    $locked->customer->email,
                    $locked->customer->contact_name ?: ($locked->customer->company_name ?? 'Customer'),
                    [
                        'quote_number' => $locked->quotation_number,
                        'status' => 'Approved by Admin',
                        'cta_text' => 'View Quotation',
                        'cta_url' => route('client.quotations.show', $locked),
                    ],
                    'quotation-status:' . $locked->id . ':admin_approved',
                    $locked
                );
            }

            return $locked->fresh();
        });
    }

    public function convertToProject(
        Quotation $quotation,
        User $actor,
        array $projectData,
        array $milestonesData,
        bool $generateInvoicesNow = false
    ): Project {
        return DB::transaction(function () use ($quotation, $actor, $projectData, $milestonesData, $generateInvoicesNow) {
            $locked = Quotation::with(['convertedProject', 'invoice'])->lockForUpdate()->findOrFail($quotation->id);

            if ($locked->status === 'rejected') {
                throw ValidationException::withMessages([
                    'quotation' => 'Rejected quotations cannot be converted to a project.',
                ]);
            }

            if ($locked->project_id !== null || $locked->convertedProject !== null) {
                throw ValidationException::withMessages([
                    'quotation' => 'This quotation has already been converted to a project.',
                ]);
            }

            if ($locked->invoice !== null) {
                throw ValidationException::withMessages([
                    'quotation' => 'This quotation has already been converted to a standalone invoice.',
                ]);
            }

            if (!$locked->isApproved()) {
                throw ValidationException::withMessages([
                    'quotation' => 'Quotation must be accepted by the customer or approved by Admin before conversion.',
                ]);
            }

            $commissionEnabled = (bool) $locked->partner_commission_enabled;

            $project = Project::create([
                'project_code' => Project::generateCode(),
                'customer_id' => $locked->customer_id,
                'quotation_id' => $locked->id,
                'partner_id' => $commissionEnabled ? $locked->commission_partner_id : null,
                'partner_commission_enabled' => $commissionEnabled,
                'commission_type' => $commissionEnabled ? $locked->commission_type : null,
                'commission_rate' => $commissionEnabled ? $locked->commission_value : null,
                'commission_calculation_basis' => $commissionEnabled ? $locked->commission_basis : null,
                'commission_notes' => $commissionEnabled ? $locked->commission_notes : null,
                'service_id' => $projectData['service_id'] ?? null,
                'project_manager_id' => $projectData['project_manager_id'] ?? $actor->id,
                'title' => trim((string) $projectData['title']),
                'project_type' => $projectData['project_type'] ?? 'custom_software',
                'status' => $projectData['status'] ?? 'planning',
                'progress_percent' => 0,
                'start_date' => $projectData['start_date'] ?? now()->toDateString(),
                'target_end_date' => $projectData['target_end_date'] ?? null,
                'budget' => round((float) $projectData['budget'], 2),
                'currency' => $locked->currency ?: 'INR',
                'description' => $projectData['description'] ?? null,
                'created_by' => $actor->id,
            ]);

            $assignedIds = collect($projectData['assigned_user_ids'] ?? [])
                ->push($project->project_manager_id)
                ->filter()
                ->unique()
                ->values();

            foreach ($assignedIds as $uid) {
                $project->assignments()->create([
                    'user_id' => (int) $uid,
                    'assignment_role' => ((int) $uid === (int) $project->project_manager_id) ? 'project_manager' : 'team_member',
                    'is_active' => true,
                    'assigned_by' => $actor->id,
                    'assigned_at' => now(),
                ]);
            }

            $this->milestoneBillingService->syncMilestonesForProject($project, $milestonesData, $actor);

            if ($generateInvoicesNow) {
                $milestones = $project->milestones()->orderBy('sort_order')->orderBy('id')->get();
                foreach ($milestones as $ms) {
                    $this->milestoneBillingService->ensureInvoiceForMilestone($ms, $actor);
                }
            }

            $locked->update([
                'project_id' => $project->id,
                'status' => 'converted_to_project',
                'converted_at' => now(),
            ]);

            ActivityLog::record(
                'quotation_converted_to_project',
                'finance',
                "Converted quotation {$locked->quotation_number} to project {$project->project_code}" . ($generateInvoicesNow ? ' (with immediate milestone invoices)' : ''),
                $locked
            );

            return $project->fresh(['milestones.invoice', 'quotation']);
        });
    }
}
