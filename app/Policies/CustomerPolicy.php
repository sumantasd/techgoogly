<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;

class CustomerPolicy
{
    public function viewAny(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('customers.view');
        }
        if ($user->isPartner()) {
            return $user->hasPermission('customers.view') && $user->channelPartner !== null;
        }
        return false;
    }

    public function view(User $user, Customer $customer): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('customers.view');
        }
        if ($user->isPartner() && $user->channelPartner !== null && $user->hasPermission('customers.view')) {
            return $customer->isAssignedToPartner($user->channelPartner->id);
        }
        if ($user->isCustomer()) {
            return (int) $customer->user_id === (int) $user->id;
        }
        return false;
    }

    public function create(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('customers.create');
        }
        if ($user->isPartner()) {
            return $user->hasPermission('customers.create_request');
        }
        return false;
    }

    public function update(User $user, Customer $customer): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('customers.update');
        }
        return false;
    }

    public function delete(User $user, Customer $customer): bool
    {
        return $user->isAdmin();
    }

    public function manageLogin(User $user, Customer $customer): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('customers.manage_login');
        }
        return false;
    }

    public function assignPartner(User $user, Customer $customer): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('customers.assign_partner'));
    }
}
