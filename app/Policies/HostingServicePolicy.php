<?php

namespace App\Policies;

use App\Models\HostingService;
use App\Models\User;

class HostingServicePolicy
{
    public function viewAny(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('hosting.view');
        }
        if ($user->isCustomer()) {
            return $user->hasPermission('renewals.view') && $user->customer !== null;
        }
        return false;
    }

    public function view(User $user, HostingService $hostingService): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('hosting.view');
        }
        if ($user->isCustomer() && $user->customer !== null) {
            return (int) $hostingService->customer_id === (int) $user->customer->id;
        }
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('hosting.create'));
    }

    public function update(User $user, HostingService $hostingService): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('hosting.update'));
    }

    public function delete(User $user, HostingService $hostingService): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('hosting.delete'));
    }
}
