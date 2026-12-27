<?php

namespace App\Policies;

use App\Models\MaintenanceContract;
use App\Models\User;

class MaintenanceContractPolicy
{
    public function viewAny(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('amc.view');
        }
        if ($user->isCustomer()) {
            return $user->hasPermission('renewals.view') && $user->customer !== null;
        }
        return false;
    }

    public function view(User $user, MaintenanceContract $maintenanceContract): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('amc.view');
        }
        if ($user->isCustomer() && $user->customer !== null) {
            return (int) $maintenanceContract->customer_id === (int) $user->customer->id;
        }
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('amc.create'));
    }

    public function update(User $user, MaintenanceContract $maintenanceContract): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('amc.update'));
    }

    public function delete(User $user, MaintenanceContract $maintenanceContract): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('amc.delete'));
    }
}
