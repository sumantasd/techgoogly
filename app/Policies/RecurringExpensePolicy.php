<?php

namespace App\Policies;

use App\Models\RecurringExpense;
use App\Models\User;

class RecurringExpensePolicy
{
    public function viewAny(User $user): bool { return $user->hasPermission('recurring_expenses.manage') || $user->hasPermission('expenses.view'); }
    public function manage(User $user): bool { return $user->hasPermission('recurring_expenses.manage'); }
}
