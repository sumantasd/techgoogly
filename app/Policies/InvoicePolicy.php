<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('invoices.view');
        }
        if ($user->isCustomer()) {
            return $user->hasPermission('invoices.view') && $user->customer !== null;
        }
        return false;
    }

    public function view(User $user, Invoice $invoice): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('invoices.view');
        }
        if ($user->isCustomer() && $user->customer !== null) {
            return (int) $invoice->customer_id === (int) $user->customer->id;
        }
        if ($user->isPartner() && $user->channelPartner !== null) {
            return $invoice->status !== 'draft'
                && $user->channelPartner->activeCustomers()->where('customers.id', $invoice->customer_id)->exists();
        }
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('invoices.create'));
    }

    public function update(User $user, Invoice $invoice): bool
    {
        if (in_array($invoice->status, ['paid', 'cancelled'], true)) {
            return false;
        }
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('invoices.update'));
    }

    public function send(User $user, Invoice $invoice): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('invoices.update'));
    }
}
