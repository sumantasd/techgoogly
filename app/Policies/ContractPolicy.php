<?php

namespace App\Policies;

use App\Models\Contract;
use App\Models\User;

class ContractPolicy
{
    public function viewAny(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('contracts.view');
        }
        if ($user->isCustomer()) {
            return $user->hasPermission('documents.view') && $user->customer !== null;
        }
        return false;
    }

    public function view(User $user, Contract $contract): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('contracts.view');
        }
        if ($user->isCustomer() && $user->customer !== null) {
            return (int) $contract->customer_id === (int) $user->customer->id;
        }
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('contracts.create'));
    }

    public function update(User $user, Contract $contract): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('contracts.update'));
    }

    public function delete(User $user, Contract $contract): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('contracts.delete'));
    }
}
