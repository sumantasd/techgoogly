<?php

namespace App\Policies;

use App\Models\SupportTicket;
use App\Models\User;

class SupportTicketPolicy
{
    public function viewAny(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('tickets.view');
        }
        if ($user->isCustomer()) {
            return $user->customer !== null;
        }
        if ($user->isPartner()) {
            return $user->channelPartner !== null;
        }
        return false;
    }

    public function view(User $user, SupportTicket $ticket): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('tickets.view')
                && ($ticket->assigned_to_user_id === null || (int) $ticket->assigned_to_user_id === (int) $user->id);
        }
        if ($user->isCustomer() && $user->customer !== null) {
            return (int) $ticket->customer_id === (int) $user->customer->id;
        }
        if ($user->isPartner() && $user->channelPartner !== null) {
            return (int) $ticket->partner_id === (int) $user->channelPartner->id;
        }
        return false;
    }

    public function reply(User $user, SupportTicket $ticket): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('tickets.reply')
                && ($ticket->assigned_to_user_id === null || (int) $ticket->assigned_to_user_id === (int) $user->id);
        }
        if ($user->isCustomer() && $user->customer !== null) {
            return (int) $ticket->customer_id === (int) $user->customer->id;
        }
        if ($user->isPartner() && $user->channelPartner !== null) {
            return (int) $ticket->partner_id === (int) $user->channelPartner->id;
        }
        return false;
    }

    public function assign(User $user, SupportTicket $ticket): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $user->hasPermission('tickets.assign'));
    }

    public function close(User $user, SupportTicket $ticket): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStaff()) {
            return $user->hasPermission('tickets.close');
        }
        return false;
    }
}
