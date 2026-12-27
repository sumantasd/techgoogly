<?php

namespace App\Console\Commands;

use App\Services\Finance\ExpenseWorkflowService;
use Illuminate\Console\Command;

class ProcessExpensesAndVendorBillsCommand extends Command
{
    protected $signature = 'expenses:process-scheduled';
    protected $description = 'Generate due recurring expenses and queue idempotent vendor bill due-soon/overdue reminders.';

    public function handle(ExpenseWorkflowService $workflow): int
    {
        $generated = $workflow->generateDueRecurringExpenses();
        $reminders = $workflow->processVendorBillReminders();

        $this->info("Generated {$generated} recurring expense(s). Due-soon queued: {$reminders['due_soon_queued']}, Overdue queued: {$reminders['overdue_queued']}.");

        return self::SUCCESS;
    }
}
