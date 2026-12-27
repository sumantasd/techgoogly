<?php

namespace App\Services\Operations;

use App\Models\RenewalReminderLog;
use App\Models\RenewalReminderSetting;
use App\Models\ServiceRenewal;
use App\Models\SiteSetting;
use App\Services\Email\TransactionalEmailService;
use Illuminate\Support\Carbon;

class RenewalReminderService
{
    public function __construct(private readonly TransactionalEmailService $emailSvc)
    {
    }

    /**
     * Evaluate all eligible ServiceRenewal records and queue due/overdue reminders idempotently.
     */
    public function processDueReminders(?Carbon $asOf = null): array
    {
        $today = ($asOf ?? now())->copy()->startOfDay();
        $settings = RenewalReminderSetting::current();

        if (!$settings->enabled) {
            return ['queued' => 0, 'skipped' => 0, 'stopped' => 0];
        }

        $queued = 0;
        $skipped = 0;
        $stopped = 0;

        $renewals = ServiceRenewal::with(['customer', 'renewable', 'invoice'])
            ->whereNull('reminders_stopped_at')
            ->whereNotIn('payment_status', ['paid', 'waived', 'cancelled'])
            ->whereNotIn('status', ['renewed', 'waived', 'cancelled'])
            ->get();

        foreach ($renewals as $renewal) {
            if ($this->shouldStopRenewal($renewal)) {
                $stopped++;
                continue;
            }

            if (!$this->isCategoryEnabled($settings, $renewal->service_category)) {
                $skipped++;
                continue;
            }

            $stage = $this->resolveStageForDate($renewal, $today, $settings);
            if ($stage === null) {
                $skipped++;
                continue;
            }

            if ($renewal->due_date->lt($today) && $renewal->payment_status === 'invoiced') {
                $renewal->update(['payment_status' => 'overdue']);
            }

            $idempotencyKey = "renewal:{$renewal->id}:stage:{$stage['key']}";
            if (RenewalReminderLog::where('idempotency_key', $idempotencyKey)->exists()) {
                $skipped++;
                continue;
            }

            $recipientEmail = $this->resolveRecipientEmail($renewal);
            if (!$recipientEmail) {
                $skipped++;
                continue;
            }

            $serviceName = $renewal->renewable?->domain_name
                ?? $renewal->renewable?->service_name
                ?? $renewal->renewable?->integration_name
                ?? $renewal->renewable?->title
                ?? 'Recurring Service';

            $supportEmail = SiteSetting::where('group', 'general')->where('key', 'contact_email')->value('value')
                ?: config('zoho_cpaas.reply_to', 'info@techgoogly.com');

            $emailLog = $this->emailSvc->queueEventEmail(
                $stage['event_key'],
                $recipientEmail,
                $renewal->customer->contact_name,
                [
                    'customer_name' => $renewal->customer->contact_name,
                    'company_name' => $renewal->customer->company_name ?: $renewal->customer->contact_name,
                    'service_name' => $serviceName,
                    'billing_period' => $renewal->period_start_date->format('d M Y') . ' – ' . $renewal->period_end_date->format('d M Y'),
                    'due_date' => $renewal->due_date->format('d M Y'),
                    'renewal_amount' => $renewal->currency . ' ' . number_format((float) $renewal->amount, 2),
                    'invoice_number' => $renewal->invoice?->invoice_number ?? 'Pending',
                    'payment_status' => strtoupper($renewal->payment_status),
                    'support_email' => $supportEmail,
                    'cta_text' => $renewal->invoice ? 'View Invoice & Pay' : 'View Client Portal',
                    'cta_url' => $renewal->invoice ? route('client.invoices.show', $renewal->invoice) : route('client.dues.index'),
                    'details' => [
                        'Service' => $serviceName,
                        'Billing Period' => $renewal->period_start_date->format('d M Y') . ' – ' . $renewal->period_end_date->format('d M Y'),
                        'Due / Expiry Date' => $renewal->due_date->format('d M Y'),
                        'Amount' => $renewal->currency . ' ' . number_format((float) $renewal->amount, 2),
                        'Invoice' => $renewal->invoice?->invoice_number ?? 'N/A',
                        'Support' => $supportEmail,
                    ],
                ],
                $idempotencyKey,
                $renewal
            );

            RenewalReminderLog::create([
                'service_renewal_id' => $renewal->id,
                'customer_id' => $renewal->customer_id,
                'email_log_id' => $emailLog?->id,
                'stage_key' => $stage['key'],
                'idempotency_key' => $idempotencyKey,
                'scheduled_for_date' => $today->toDateString(),
                'sent_to_email' => $recipientEmail,
                'status' => $emailLog ? $emailLog->status : 'skipped',
            ]);

            if ($emailLog) {
                $queued++;
            } else {
                $skipped++;
            }
        }

        return ['queued' => $queued, 'skipped' => $skipped, 'stopped' => $stopped];
    }

    private function shouldStopRenewal(ServiceRenewal $renewal): bool
    {
        if ($renewal->invoice && ($renewal->invoice->status === 'paid' || (float) $renewal->invoice->balance_due <= 0)) {
            $renewal->update([
                'payment_status' => 'paid',
                'reminders_stopped_at' => now(),
                'stop_reason' => 'paid',
            ]);
            return true;
        }

        $service = $renewal->renewable;
        if (!$service) {
            return true;
        }

        if (in_array($service->status ?? 'active', ['cancelled', 'terminated', 'paused'], true) || !($service->reminders_enabled ?? true)) {
            $renewal->update([
                'reminders_stopped_at' => now(),
                'stop_reason' => 'ineligible',
            ]);
            return true;
        }

        if (!in_array($renewal->service_category, ['maintenance_monthly', 'maintenance_quarterly', 'maintenance_half_yearly', 'amc_yearly'], true)
            && isset($service->expiry_date)
            && $service->expiry_date->gt($renewal->due_date)) {
            $renewal->update([
                'status' => 'renewed',
                'reminders_stopped_at' => now(),
                'stop_reason' => 'renewed',
            ]);
            return true;
        }

        return false;
    }

    private function isCategoryEnabled(RenewalReminderSetting $settings, string $category): bool
    {
        $map = $settings->enabled_service_types ?? [];
        return $map[$category] ?? true;
    }

    public function resolveStageForDate(ServiceRenewal $renewal, Carbon $today, RenewalReminderSetting $settings): ?array
    {
        $daysUntilDue = (int) $today->diffInDays($renewal->due_date->copy()->startOfDay(), false);

        if ($daysUntilDue > 0 && in_array($daysUntilDue, $settings->before_intervals ?? [30, 15, 7, 3, 0], true)) {
            $event = str_starts_with($renewal->service_category, 'maintenance_') ? 'maintenance_payment_reminder' : 'renewal_reminder';
            return ['key' => "before_{$daysUntilDue}d", 'event_key' => $event];
        }

        if ($daysUntilDue === 0 && in_array(0, $settings->before_intervals ?? [30, 15, 7, 3, 0], true)) {
            return ['key' => 'due_today', 'event_key' => 'renewal_due_today'];
        }

        if ($daysUntilDue < 0) {
            $daysOverdue = abs($daysUntilDue);
            $after = $settings->after_intervals ?? [1, 3, 7];
            if (in_array($daysOverdue, $after, true)) {
                return ['key' => "overdue_{$daysOverdue}d", 'event_key' => 'renewal_overdue'];
            }

            $maxAfter = empty($after) ? 7 : max($after);
            $every = max(1, (int) ($settings->recurring_overdue_every_days ?? 7));
            if ($daysOverdue > $maxAfter && (($daysOverdue - $maxAfter) % $every === 0)) {
                return ['key' => "overdue_recurring_{$daysOverdue}d", 'event_key' => 'renewal_overdue'];
            }
        }

        return null;
    }

    private function resolveRecipientEmail(ServiceRenewal $renewal): ?string
    {
        $custom = $renewal->renewable?->recipient_emails ?? null;
        if (is_array($custom) && !empty($custom[0])) {
            return $custom[0];
        }
        return $renewal->customer?->email ?: null;
    }
}
