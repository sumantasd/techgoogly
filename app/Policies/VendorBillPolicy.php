<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VendorBill;

class VendorBillPolicy
{
    public function viewAny(User $user): bool { return $user->hasPermission('vendor_bills.manage') || $user->hasPermission('vendors.view'); }
    public function view(User $user, VendorBill $bill): bool { return $user->hasPermission('vendor_bills.manage') || $user->hasPermission('vendors.view'); }
    public function manage(User $user): bool { return $user->hasPermission('vendor_bills.manage'); }
}
