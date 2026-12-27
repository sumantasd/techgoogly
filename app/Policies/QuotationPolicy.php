<?php

namespace App\Policies;

use App\Models\Quotation;
use App\Models\User;

class QuotationPolicy
{
    public function viewAny(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('quotations.view');
        }
        if ($user->isCustomer()) {
            return $user->hasPermission('quotations.view') && $user->customer !== null;
        }
        return false;
    }

    public function view(User $user, Quotation $quotation): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('quotations.view');
        }
        if ($user->isCustomer() && $user->customer !== null) {
            return (int) $quotation->customer_id === (int) $user->customer->id;
        }
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('quotations.create'));
    }

    public function update(User $user, Quotation $quotation): bool
    {
        if (!$quotation->isEditable()) {
            return false;
        }
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('quotations.update'));
    }

    public function delete(User $user, Quotation $quotation): bool
    {
        return $quotation->status === 'draft' && ($user->isAdmin() || ($user->isStaff() && $user->hasPermission('quotations.update')));
    }

    public function send(User $user, Quotation $quotation): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('quotations.update'));
    }

    public function convert(User $user, Quotation $quotation): bool
    {
        return ($quotation->canConvertToInvoice() || $quotation->canConvertToProject())
            && ($user->isAdmin() || ($user->isStaff() && ($user->hasPermission('invoices.create') || $user->hasPermission('projects.create'))));
    }

    public function approve(User $user, Quotation $quotation): bool
    {
        return $quotation->isPendingApproval()
            && ($user->isAdmin() || ($user->isStaff() && $user->hasPermission('quotations.update')));
    }

    public function respond(User $user, Quotation $quotation): bool
    {
        return $user->isCustomer()
            && $user->customer !== null
            && (int) $quotation->customer_id === (int) $user->customer->id
            && in_array($quotation->status, ['sent', 'viewed', 'pending_approval'], true);
    }
}
