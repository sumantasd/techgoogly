<?php

namespace App\Policies;

use App\Models\ProjectTask;
use App\Models\User;

class ProjectTaskPolicy
{
    public function view(User $user, ProjectTask $task): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff() && $user->hasPermission('projects.view')) {
            return (int) $task->assigned_to_user_id === (int) $user->id
                || ($task->project !== null && $task->project->isAccessibleByStaff($user));
        }
        if ($user->isCustomer() && $user->customer !== null && $task->project !== null) {
            return (int) $task->project->customer_id === (int) $user->customer->id;
        }
        return false;
    }

    public function update(User $user, ProjectTask $task): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return (int) $task->assigned_to_user_id === (int) $user->id
                || ($user->hasPermission('projects.update') && $task->project !== null && $task->project->isAccessibleByStaff($user));
        }
        return false;
    }

    public function review(User $user, ProjectTask $task): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff() && $user->hasPermission('projects.update') && $task->project !== null) {
            return (int) $task->project->project_manager_id === (int) $user->id
                || $task->project->assignments()
                    ->where('user_id', $user->id)
                    ->where('is_active', true)
                    ->whereIn('assignment_role', ['project_manager', 'lead'])
                    ->exists();
        }
        return false;
    }

    public function delete(User $user, ProjectTask $task): bool
    {
        return $user->isAdmin();
    }
}
