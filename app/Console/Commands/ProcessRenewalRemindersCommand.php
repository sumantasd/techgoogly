<?php

namespace App\Console\Commands;

use App\Services\Operations\RenewalLifecycleService;
use App\Services\Operations\RenewalReminderService;
use Illuminate\Console\Command;

class ProcessRenewalRemindersCommand extends Command
{
    protected $signature = 'renewals:process-reminders';
    protected $description = 'Sync upcoming service renewals and queue idempotent due/overdue reminder emails.';

    public function handle(RenewalLifecycleService $lifecycle, RenewalReminderService $reminders): int
    {
        $created = $lifecycle->syncUpcomingRenewals();
        $result = $reminders->processDueReminders();

        $this->info("Synced {$created} renewal(s). Queued: {$result['queued']}, Skipped: {$result['skipped']}, Stopped: {$result['stopped']}.");

        return self::SUCCESS;
    }
}
