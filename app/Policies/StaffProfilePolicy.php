<?php

namespace App\Policies;

use App\Models\StaffProfile;
use App\Models\User;

class StaffProfilePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('staff.view'));
    }

    public function view(User $user, StaffProfile $staff): bool
    {
        if ($user->isAdmin() || ($user->isStaff() && $user->hasPermission('staff.view'))) {
            return true;
        }
        return (int) $staff->user_id === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('staff.create'));
    }

    public function update(User $user, StaffProfile $staff): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('staff.update'));
    }

    public function delete(User $user, StaffProfile $staff): bool
    {
        return $user->isAdmin();
    }
}
