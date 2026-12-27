<?php

namespace App\Policies;

use App\Models\Domain;
use App\Models\User;

class DomainPolicy
{
    public function viewAny(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('domains.view');
        }
        if ($user->isCustomer()) {
            return $user->hasPermission('renewals.view') && $user->customer !== null;
        }
        return false;
    }

    public function view(User $user, Domain $domain): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('domains.view');
        }
        if ($user->isCustomer() && $user->customer !== null) {
            return (int) $domain->customer_id === (int) $user->customer->id;
        }
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('domains.create'));
    }

    public function update(User $user, Domain $domain): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('domains.update'));
    }

    public function delete(User $user, Domain $domain): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('domains.delete'));
    }
}
