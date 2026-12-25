<?php

namespace App\Policies;

use App\Models\ChannelPartner;
use App\Models\User;

class ChannelPartnerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('partners.view'));
    }

    public function view(User $user, ChannelPartner $partner): bool
    {
        if ($user->isAdmin() || ($user->isStaff() && $user->hasPermission('partners.view'))) {
            return true;
        }
        if ($user->isPartner()) {
            return (int) $partner->user_id === (int) $user->id;
        }
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('partners.create'));
    }

    public function update(User $user, ChannelPartner $partner): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('partners.update'));
    }

    public function delete(User $user, ChannelPartner $partner): bool
    {
        return $user->isAdmin();
    }
}
