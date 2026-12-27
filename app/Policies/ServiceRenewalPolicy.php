<?php

namespace App\Policies;

use App\Models\ServiceRenewal;
use App\Models\User;

class ServiceRenewalPolicy
{
    public function viewAny(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('renewals.view');
        }
        if ($user->isCustomer()) {
            return $user->hasPermission('renewals.view') && $user->customer !== null;
        }
        return false;
    }

    public function view(User $user, ServiceRenewal $serviceRenewal): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('renewals.view');
        }
        if ($user->isCustomer() && $user->customer !== null) {
            return (int) $serviceRenewal->customer_id === (int) $user->customer->id;
        }
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('renewals.create'));
    }

    public function update(User $user, ServiceRenewal $serviceRenewal): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('renewals.update'));
    }

    public function manage(User $user): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('renewals.manage'));
    }
}
