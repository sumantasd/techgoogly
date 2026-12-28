<?php

namespace App\Services\Support;

use App\Models\ActivityLog;
use App\Models\ChannelPartner;
use App\Models\Customer;
use App\Models\SupportTicket;
use App\Models\SupportTicketAttachment;
use App\Models\SupportTicketHistory;
use App\Models\SupportTicketMessage;
use App\Models\User;
use App\Services\Email\TransactionalEmailService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SupportTicketService
{
    public function __construct(
        private TransactionalEmailService $emailService,
    ) {}

    /**
     * @param array<int, UploadedFile> $files
     */
    public function createTicketForPartner(ChannelPartner $partner, User $actor, array $data, array $files = []): SupportTicket
    {
        return DB::transaction(function () use ($partner, $actor, $data, $files) {
            $ticket = SupportTicket::create([
                'ticket_number' => SupportTicket::generateNumber(),
                'customer_id' => $data['customer_id'] ?? null,
                'partner_id' => $partner->id,
                'created_by_user_id' => $actor->id,
                'project_id' => $data['project_id'] ?? null,
                'subject' => trim((string) $data['subject']),
                'category' => $data['category'],
                'priority' => $data['priority'] ?? 'normal',
                'status' => 'open',
                'description' => trim((string) $data['description']),
                'customer_unread' => false,
                'staff_unread' => true,
            ]);

            $msg = SupportTicketMessage::create([
                'ticket_id' => $ticket->id,
                'sender_user_id' => $actor->id,
                'sender_type' => 'customer',
                'message' => $ticket->description,
                'is_internal_note' => false,
            ]);

            $this->storeAttachments($ticket, $msg, $actor, $files, false);

            SupportTicketHistory::create([
                'ticket_id' => $ticket->id,
                'actor_user_id' => $actor->id,
                'action' => 'created',
                'previous_value' => null,
                'new_value' => 'open',
                'note' => "Ticket created by partner {$partner->partner_code}.",
                'created_at' => now(),
            ]);

            ActivityLog::record('partner_ticket_created', 'support_tickets', "Partner {$partner->partner_code} created ticket {$ticket->ticket_number}", $ticket);

            return $ticket->fresh(['messages', 'attachments', 'histories']);
        });
    }

    /**
     * @param array<int, UploadedFile> $files
     */
    public function createTicket(Customer $customer, User $actor, array $data, array $files = []): SupportTicket
    {
        return DB::transaction(function () use ($customer, $actor, $data, $files) {
            $ticket = SupportTicket::create([
                'ticket_number' => SupportTicket::generateNumber(),
                'customer_id' => $customer->id,
                'created_by_user_id' => $actor->id,
                'project_id' => $data['project_id'] ?? null,
                'invoice_id' => $data['invoice_id'] ?? null,
                'service_type' => $data['service_type'] ?? null,
                'service_id' => $data['service_id'] ?? null,
                'subject' => trim((string) $data['subject']),
                'category' => $data['category'],
                'priority' => $data['priority'] ?? 'normal',
                'status' => 'open',
                'description' => trim((string) $data['description']),
                'customer_unread' => false,
                'staff_unread' => true,
            ]);

            $msg = SupportTicketMessage::create([
                'ticket_id' => $ticket->id,
                'sender_user_id' => $actor->id,
                'sender_type' => 'customer',
                'message' => $ticket->description,
                'is_internal_note' => false,
            ]);

            $this->storeAttachments($ticket, $msg, $actor, $files, false);

            SupportTicketHistory::create([
                'ticket_id' => $ticket->id,
                'actor_user_id' => $actor->id,
                'action' => 'created',
                'previous_value' => null,
                'new_value' => 'open',
                'note' => 'Ticket created by customer.',
                'created_at' => now(),
            ]);

            ActivityLog::record('ticket_created', 'support_tickets', "Created support ticket {$ticket->ticket_number}", $ticket);

            if ($customer->email) {
                $this->emailService->queueEventEmail(
                    'ticket_created',
                    $customer->email,
                    $customer->contact_name,
                    [
                        'ticket_number' => $ticket->ticket_number,
                        'ticket_subject' => $ticket->subject,
                        'ticket_priority' => SupportTicket::PRIORITIES[$ticket->priority] ?? ucfirst($ticket->priority),
                        'subject' => "Support Ticket {$ticket->ticket_number} Created — Tech Googly",
                        'cta_text' => 'View Ticket',
                        'cta_url' => route('client.tickets.show', $ticket),
                    ],
                    'ticket-created:' . $ticket->id,
                    $ticket
                );
            }

            return $ticket->fresh(['messages', 'attachments', 'histories']);
        });
    }

    /**
     * @param array<int, UploadedFile> $files
     */
    public function replyToTicket(
        SupportTicket $ticket,
        User $actor,
        string $message,
        bool $isCustomer,
        bool $isInternalNote = false,
        array $files = []
    ): SupportTicketMessage {
        return DB::transaction(function () use ($ticket, $actor, $message, $isCustomer, $isInternalNote, $files) {
            $locked = SupportTicket::with(['customer', 'assignee'])->lockForUpdate()->findOrFail($ticket->id);

            if ($isCustomer && $locked->status === 'closed') {
                throw ValidationException::withMessages([
                    'message' => 'This ticket is closed. Please reopen it before posting a reply.',
                ]);
            }

            $internal = $isCustomer ? false : $isInternalNote;
            $senderType = $isCustomer ? 'customer' : ($actor->hasRole('admin') ? 'admin' : 'staff');

            $msg = SupportTicketMessage::create([
                'ticket_id' => $locked->id,
                'sender_user_id' => $actor->id,
                'sender_type' => $senderType,
                'message' => trim($message),
                'is_internal_note' => $internal,
            ]);

            $this->storeAttachments($locked, $msg, $actor, $files, $internal);

            if ($isCustomer) {
                $locked->staff_unread = true;
                $locked->customer_unread = false;
                $locked->last_response_at = now();
                if ($locked->status === 'waiting_for_customer') {
                    $locked->status = 'in_progress';
                }
                $locked->save();

                if ($locked->assignee && $locked->assignee->email) {
                    $this->emailService->queueEventEmail(
                        'ticket_customer_replied',
                        $locked->assignee->email,
                        $locked->assignee->name,
                        [
                            'ticket_number' => $locked->ticket_number,
                            'ticket_subject' => $locked->subject,
                            'subject' => "Customer Replied on {$locked->ticket_number}",
                            'cta_text' => 'Open Ticket',
                            'cta_url' => route('admin.tickets.show', $locked),
                        ],
                        'ticket-cust-reply:' . $msg->id,
                        $locked
                    );
                }
            } elseif (!$internal) {
                $locked->first_response_at = $locked->first_response_at ?? now();
                $locked->last_response_at = now();
                $locked->customer_unread = true;
                $locked->staff_unread = false;
                if (in_array($locked->status, ['open', 'assigned'], true)) {
                    $locked->status = 'in_progress';
                }
                $locked->save();

                $rcptEmail = $locked->partner_id ? ($locked->partner?->email) : ($locked->customer?->email);
                $rcptName = $locked->partner_id
                    ? ($locked->partner?->contact_name ?: ($locked->partner?->company_name ?? 'Partner'))
                    : ($locked->customer?->contact_name ?? 'Customer');
                $ctaUrl = $locked->partner_id ? route('partner.tickets.show', $locked) : route('client.tickets.show', $locked);

                if ($rcptEmail) {
                    $this->emailService->queueEventEmail(
                        'ticket_staff_replied',
                        $rcptEmail,
                        $rcptName,
                        [
                            'ticket_number' => $locked->ticket_number,
                            'ticket_subject' => $locked->subject,
                            'subject' => "New Reply on Ticket {$locked->ticket_number} — Tech Googly",
                            'cta_text' => 'View Reply',
                            'cta_url' => $ctaUrl,
                        ],
                        'ticket-staff-reply:' . $msg->id,
                        $locked
                    );
                }
            }

            SupportTicketHistory::create([
                'ticket_id' => $locked->id,
                'actor_user_id' => $actor->id,
                'action' => $internal ? 'internal_note_added' : ($isCustomer ? 'customer_replied' : 'staff_replied'),
                'previous_value' => null,
                'new_value' => $locked->status,
                'note' => $internal ? 'Internal staff note added.' : ($isCustomer ? 'Customer replied.' : 'Staff replied.'),
                'created_at' => now(),
            ]);

            ActivityLog::record(
                $internal ? 'ticket_internal_note' : 'ticket_replied',
                'support_tickets',
                ($internal ? 'Internal note added on ' : 'Reply posted on ') . $locked->ticket_number,
                $locked
            );

            return $msg;
        });
    }

    public function assignTicket(SupportTicket $ticket, User $actor, ?int $assigneeId): SupportTicket
    {
        return DB::transaction(function () use ($ticket, $actor, $assigneeId) {
            $locked = SupportTicket::with('assignee')->lockForUpdate()->findOrFail($ticket->id);
            $prevAssignee = $locked->assignee?->name ?? 'Unassigned';

            $locked->assigned_to_user_id = $assigneeId;
            if ($assigneeId !== null && $locked->status === 'open') {
                $locked->status = 'assigned';
            }
            $locked->save();
            $locked->load('assignee');

            $newAssigneeName = $locked->assignee?->name ?? 'Unassigned';

            SupportTicketHistory::create([
                'ticket_id' => $locked->id,
                'actor_user_id' => $actor->id,
                'action' => 'assigned',
                'previous_value' => $prevAssignee,
                'new_value' => $newAssigneeName,
                'note' => "Assigned to {$newAssigneeName}.",
                'created_at' => now(),
            ]);

            ActivityLog::record('ticket_assigned', 'support_tickets', "Assigned {$locked->ticket_number} to {$newAssigneeName}", $locked);

            if ($locked->assignee && $locked->assignee->email) {
                $this->emailService->queueEventEmail(
                    'ticket_assigned',
                    $locked->assignee->email,
                    $locked->assignee->name,
                    [
                        'ticket_number' => $locked->ticket_number,
                        'ticket_subject' => $locked->subject,
                        'subject' => "Ticket {$locked->ticket_number} Assigned to You",
                        'cta_text' => 'View Ticket',
                        'cta_url' => route('admin.tickets.show', $locked),
                    ],
                    'ticket-assigned:' . $locked->id . ':' . $locked->assignee->id . ':' . now()->timestamp,
                    $locked
                );
            }

            return $locked;
        });
    }

    public function updateStatus(SupportTicket $ticket, User $actor, string $newStatus, ?string $note = null): SupportTicket
    {
        if (!array_key_exists($newStatus, SupportTicket::STATUSES)) {
            throw ValidationException::withMessages(['status' => 'Invalid ticket status.']);
        }

        return DB::transaction(function () use ($ticket, $actor, $newStatus, $note) {
            $locked = SupportTicket::with('customer')->lockForUpdate()->findOrFail($ticket->id);
            $prevStatus = $locked->status;

            $locked->status = $newStatus;
            if ($newStatus === 'resolved') {
                $locked->resolved_at = $locked->resolved_at ?? now();
            } elseif ($newStatus === 'closed') {
                $locked->closed_at = $locked->closed_at ?? now();
            } elseif (in_array($newStatus, ['open', 'assigned', 'in_progress', 'waiting_for_customer'], true)) {
                $locked->closed_at = null;
            }
            $locked->customer_unread = true;
            $locked->save();

            SupportTicketHistory::create([
                'ticket_id' => $locked->id,
                'actor_user_id' => $actor->id,
                'action' => 'status_changed',
                'previous_value' => $prevStatus,
                'new_value' => $newStatus,
                'note' => $note ?: ('Status changed to ' . (SupportTicket::STATUSES[$newStatus] ?? $newStatus)),
                'created_at' => now(),
            ]);

            ActivityLog::record('ticket_status_changed', 'support_tickets', "Ticket {$locked->ticket_number} changed {$prevStatus} -> {$newStatus}", $locked);

            $rcptEmail = $locked->partner_id ? ($locked->partner?->email) : ($locked->customer?->email);
            $rcptName = $locked->partner_id
                ? ($locked->partner?->contact_name ?: ($locked->partner?->company_name ?? 'Partner'))
                : ($locked->customer?->contact_name ?? 'Customer');
            $ctaUrl = $locked->partner_id ? route('partner.tickets.show', $locked) : route('client.tickets.show', $locked);

            if ($rcptEmail && $prevStatus !== $newStatus) {
                $eventKey = match ($newStatus) {
                    'resolved' => 'ticket_resolved',
                    'closed' => 'ticket_closed',
                    default => 'ticket_status_changed',
                };
                $this->emailService->queueEventEmail(
                    $eventKey,
                    $rcptEmail,
                    $rcptName,
                    [
                        'ticket_number' => $locked->ticket_number,
                        'ticket_subject' => $locked->subject,
                        'ticket_status' => SupportTicket::STATUSES[$newStatus] ?? ucfirst($newStatus),
                        'subject' => "Ticket {$locked->ticket_number} Status Updated — Tech Googly",
                        'cta_text' => 'View Ticket',
                        'cta_url' => $ctaUrl,
                    ],
                    'ticket-status:' . $locked->id . ':' . $newStatus . ':' . now()->timestamp,
                    $locked
                );
            }

            return $locked;
        });
    }

    public function reopenTicket(SupportTicket $ticket, User $actor, ?string $note = null): SupportTicket
    {
        return DB::transaction(function () use ($ticket, $actor, $note) {
            $locked = SupportTicket::lockForUpdate()->findOrFail($ticket->id);
            if (!in_array($locked->status, ['resolved', 'closed'], true)) {
                throw ValidationException::withMessages(['status' => 'Only resolved or closed tickets can be reopened.']);
            }
            $prevStatus = $locked->status;
            $locked->status = 'open';
            $locked->resolved_at = null;
            $locked->closed_at = null;
            $locked->staff_unread = true;
            $locked->save();

            SupportTicketHistory::create([
                'ticket_id' => $locked->id,
                'actor_user_id' => $actor->id,
                'action' => 'reopened',
                'previous_value' => $prevStatus,
                'new_value' => 'open',
                'note' => $note ?: 'Ticket reopened by customer.',
                'created_at' => now(),
            ]);

            ActivityLog::record('ticket_reopened', 'support_tickets', "Ticket {$locked->ticket_number} reopened", $locked);

            return $locked;
        });
    }

    /**
     * @param array<int, UploadedFile> $files
     */
    private function storeAttachments(SupportTicket $ticket, SupportTicketMessage $message, User $actor, array $files, bool $isInternal): void
    {
        foreach ($files as $file) {
            if (!$file instanceof UploadedFile || !$file->isValid()) {
                continue;
            }
            $path = Storage::disk('local')->putFile("private/tickets/{$ticket->id}", $file);
            SupportTicketAttachment::create([
                'ticket_id' => $ticket->id,
                'message_id' => $message->id,
                'uploaded_by_user_id' => $actor->id,
                'original_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'mime_type' => (string) $file->getClientMimeType(),
                'file_size' => (int) $file->getSize(),
                'is_internal' => $isInternal,
            ]);
        }
    }
}
