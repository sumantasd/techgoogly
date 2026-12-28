<?php

namespace App\Policies;

use App\Models\Receipt;
use App\Models\User;

class ReceiptPolicy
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

    public function view(User $user, Receipt $receipt): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('payments.view');
        }
        if ($user->isCustomer() && $user->customer !== null) {
            return (int) $receipt->customer_id === (int) $user->customer->id;
        }
        if ($user->isPartner() && $user->channelPartner !== null) {
            return $user->channelPartner->activeCustomers()->where('customers.id', $receipt->customer_id)->exists();
        }
        return false;
    }
}
