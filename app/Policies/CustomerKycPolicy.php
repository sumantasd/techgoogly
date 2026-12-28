<?php

namespace App\Policies;

use App\Models\CustomerKycProfile;
use App\Models\User;

class CustomerKycPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('kyc.view'));
    }

    public function view(User $user, CustomerKycProfile $kyc): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('kyc.view');
        }
        if ($user->isCustomer() && $user->customer !== null) {
            return (int) $kyc->customer_id === (int) $user->customer->id;
        }
        if ($user->isPartner() && $user->channelPartner !== null) {
            return (int) $kyc->partner_id === (int) $user->channelPartner->id;
        }
        return false;
    }

    public function review(User $user, CustomerKycProfile $kyc): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('kyc.review'));
    }

    public function verify(User $user, CustomerKycProfile $kyc): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('kyc.verify'));
    }
}
