<?php

namespace App\Policies;

use App\Models\ApiIntegration;
use App\Models\User;

class ApiIntegrationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('integrations.view'));
    }

    public function view(User $user, ApiIntegration $apiIntegration): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('integrations.view'));
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('integrations.create'));
    }

    public function update(User $user, ApiIntegration $apiIntegration): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('integrations.update'));
    }

    public function delete(User $user, ApiIntegration $apiIntegration): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('integrations.delete'));
    }
}
