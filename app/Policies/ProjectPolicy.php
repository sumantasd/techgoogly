<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function viewAny(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('projects.view');
        }
        if ($user->isPartner()) {
            return $user->hasPermission('projects.view') && $user->channelPartner !== null;
        }
        if ($user->isCustomer()) {
            return $user->hasPermission('projects.view') && $user->customer !== null;
        }
        return false;
    }

    public function view(User $user, Project $project): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('projects.view') && $project->isAccessibleByStaff($user);
        }
        if ($user->isPartner() && $user->channelPartner !== null && $user->hasPermission('projects.view')) {
            return $project->isAccessibleByPartner($user->channelPartner);
        }
        if ($user->isCustomer() && $user->customer !== null && $user->hasPermission('projects.view')) {
            return (int) $project->customer_id === (int) $user->customer->id;
        }
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('projects.create'));
    }

    public function update(User $user, Project $project): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('projects.update') && $project->isAccessibleByStaff($user));
    }

    public function delete(User $user, Project $project): bool
    {
        return $user->isAdmin();
    }

    public function viewInternalFinancials(User $user, Project $project): bool
    {
        return $user->isAdmin();
    }
}
