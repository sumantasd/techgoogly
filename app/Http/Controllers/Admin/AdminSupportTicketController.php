<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\SupportTicket;
use App\Models\SupportTicketAttachment;
use App\Models\User;
use App\Services\Support\SupportTicketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminSupportTicketController extends Controller
{
    public function dashboard(Request $request)
    {
        $this->authorize('viewAny', SupportTicket::class);

        $stats = [
            'total' => SupportTicket::count(),
            'open' => SupportTicket::whereIn('status', ['open', 'assigned', 'in_progress'])->count(),
            'unassigned' => SupportTicket::whereNull('assigned_to_user_id')->whereNotIn('status', ['resolved', 'closed'])->count(),
            'waiting_customer' => SupportTicket::where('status', 'waiting_for_customer')->count(),
            'resolved' => SupportTicket::where('status', 'resolved')->count(),
            'closed' => SupportTicket::where('status', 'closed')->count(),
        ];

        $recent = SupportTicket::with(['customer:id,customer_code,company_name,contact_name', 'assignee:id,name'])
            ->latest('id')
            ->limit(10)
            ->get();

        return view('admin.tickets.dashboard', compact('stats', 'recent'));
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', SupportTicket::class);

        $query = SupportTicket::with(['customer:id,customer_code,company_name,contact_name', 'assignee:id,name']);

        if ($preset = $request->input('preset')) {
            match ($preset) {
                'open' => $query->whereIn('status', ['open', 'assigned', 'in_progress']),
                'unassigned' => $query->whereNull('assigned_to_user_id')->whereNotIn('status', ['resolved', 'closed']),
                'my_assigned' => $query->where('assigned_to_user_id', $request->user()->id),
                'waiting_for_customer' => $query->where('status', 'waiting_for_customer'),
                'resolved' => $query->where('status', 'resolved'),
                'closed' => $query->where('status', 'closed'),
                default => null,
            };
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($priority = $request->input('priority')) {
            $query->where('priority', $priority);
        }
        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }
        if ($customerId = $request->input('customer_id')) {
            $query->where('customer_id', $customerId);
        }
        if ($assigneeId = $request->input('assignee_id')) {
            $query->where('assigned_to_user_id', $assigneeId);
        }
        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        $tickets = $query->latest('id')->paginate(15)->withQueryString();
        $customers = Customer::orderBy('company_name')->get(['id', 'company_name', 'contact_name']);
        $staff = User::whereHas('roles', fn ($q) => $q->whereIn('slug', ['admin', 'manager']))->orderBy('name')->get(['id', 'name']);

        return view('admin.tickets.index', compact('tickets', 'customers', 'staff'));
    }

    public function show(SupportTicket $ticket)
    {
        $this->authorize('view', $ticket);

        if ($ticket->staff_unread) {
            $ticket->update(['staff_unread' => false]);
        }

        $ticket->load([
            'customer',
            'project:id,title,project_code',
            'invoice:id,invoice_number',
            'assignee:id,name',
            'messages.sender:id,name',
            'messages.attachments',
            'attachments',
            'histories.actor:id,name',
        ]);

        $staff = User::whereHas('roles', fn ($q) => $q->whereIn('slug', ['admin', 'manager']))->orderBy('name')->get(['id', 'name']);

        return view('admin.tickets.show', compact('ticket', 'staff'));
    }

    public function assign(Request $request, SupportTicket $ticket, SupportTicketService $ticketService)
    {
        $this->authorize('assign', $ticket);

        $data = $request->validate([
            'assigned_to_user_id' => ['nullable', 'exists:users,id'],
        ]);

        $ticketService->assignTicket($ticket, $request->user(), $data['assigned_to_user_id'] ? (int) $data['assigned_to_user_id'] : null);

        return back()->with('success', 'Ticket assignment updated.');
    }

    public function updateStatus(Request $request, SupportTicket $ticket, SupportTicketService $ticketService)
    {
        $status = (string) $request->input('status');
        if ($status === 'closed') {
            $this->authorize('close', $ticket);
        } else {
            $this->authorize('reply', $ticket);
        }

        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(SupportTicket::STATUSES))],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $ticketService->updateStatus($ticket, $request->user(), $data['status'], $data['note'] ?? null);

        return back()->with('success', 'Ticket status updated.');
    }

    public function reply(Request $request, SupportTicket $ticket, SupportTicketService $ticketService)
    {
        $this->authorize('reply', $ticket);

        $data = $request->validate([
            'message' => ['required', 'string', 'max:5000'],
            'is_internal_note' => ['nullable', 'boolean'],
            'attachments.*' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp,txt,zip,doc,docx', 'max:5120'],
        ]);

        $files = $request->file('attachments', []);
        $isInternal = (bool) ($data['is_internal_note'] ?? false);

        $ticketService->replyToTicket($ticket, $request->user(), $data['message'], false, $isInternal, is_array($files) ? $files : []);

        return back()->with('success', $isInternal ? 'Internal note added.' : 'Reply sent to customer.');
    }

    public function downloadAttachment(SupportTicketAttachment $attachment)
    {
        $this->authorize('view', $attachment->ticket);
        abort_unless(Storage::disk('local')->exists($attachment->file_path), 404);

        return Storage::disk('local')->download($attachment->file_path, $attachment->original_name);
    }
}
