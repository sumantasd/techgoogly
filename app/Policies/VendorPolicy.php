<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Vendor;

class VendorPolicy
{
    public function viewAny(User $user): bool { return $user->hasPermission('vendors.view'); }
    public function view(User $user, Vendor $vendor): bool { return $user->hasPermission('vendors.view'); }
    public function create(User $user): bool { return $user->hasPermission('vendors.create'); }
    public function update(User $user, Vendor $vendor): bool { return $user->hasPermission('vendors.edit'); }
    public function archive(User $user, Vendor $vendor): bool { return $user->hasPermission('vendors.archive'); }
    public function viewFinancial(User $user, Vendor $vendor): bool { return $user->hasPermission('vendors.view_financial'); }
}
