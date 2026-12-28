<?php

namespace App\Policies;

use App\Models\PartnerCommission;
use App\Models\User;

class PartnerCommissionPolicy
{
    public function viewAny(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isPartner() && $user->channelPartner !== null) {
            return $user->hasPermission('commissions.view');
        }
        return $user->isStaff() && $user->hasPermission('commissions.view');
    }

    public function view(User $user, PartnerCommission $commission): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isPartner() && $user->channelPartner !== null) {
            return $user->hasPermission('commissions.view')
                && (int) $commission->partner_id === (int) $user->channelPartner->id;
        }
        return $user->isStaff() && $user->hasPermission('commissions.view');
    }

    public function approve(User $user, PartnerCommission $commission): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('commissions.approve'));
    }

    public function payout(User $user): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('commissions.payout'));
    }
}
