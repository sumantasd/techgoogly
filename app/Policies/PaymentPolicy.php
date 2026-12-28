<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    public function viewAny(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('payments.view');
        }
        if ($user->isCustomer()) {
            return $user->hasPermission('payments.view') && $user->customer !== null;
        }
        return false;
    }

    public function view(User $user, Payment $payment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('payments.view');
        }
        if ($user->isCustomer() && $user->customer !== null) {
            return (int) $payment->customer_id === (int) $user->customer->id;
        }
        if ($user->isPartner() && $user->channelPartner !== null) {
            return $user->channelPartner->activeCustomers()->where('customers.id', $payment->customer_id)->exists();
        }
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('payments.verify'));
    }

    public function verify(User $user, Payment $payment): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('payments.verify'));
    }
}
