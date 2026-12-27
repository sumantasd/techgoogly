<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\SupportTicket;
use App\Models\SupportTicketAttachment;
use App\Services\Support\SupportTicketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ClientSupportTicketController extends Controller
{
    public function index(Request $request)
    {
        $customer = $request->user()->customer;
        abort_unless($customer !== null, 403, 'Customer profile not found.');

        $query = SupportTicket::where('customer_id', $customer->id)->with(['assignee:id,name']);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }
        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        $tickets = $query->latest('id')->paginate(12)->withQueryString();

        return view('client.tickets.index', compact('tickets'));
    }

    public function create(Request $request)
    {
        $customer = $request->user()->customer;
        abort_unless($customer !== null, 403);

        $projects = Project::where('customer_id', $customer->id)->orderBy('title')->get(['id', 'title', 'project_code']);
        $invoices = Invoice::where('customer_id', $customer->id)->latest('id')->get(['id', 'invoice_number']);

        return view('client.tickets.create', compact('projects', 'invoices'));
    }

    public function store(Request $request, SupportTicketService $ticketService)
    {
        $customer = $request->user()->customer;
        abort_unless($customer !== null, 403);

        $data = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(array_keys(SupportTicket::CATEGORIES))],
            'priority' => ['required', Rule::in(array_keys(SupportTicket::PRIORITIES))],
            'project_id' => ['nullable', Rule::exists('projects', 'id')->where('customer_id', $customer->id)],
            'invoice_id' => ['nullable', Rule::exists('invoices', 'id')->where('customer_id', $customer->id)],
            'service_type' => ['nullable', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:5000'],
            'attachments.*' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp,txt,zip,doc,docx', 'max:5120'],
        ]);

        $files = $request->file('attachments', []);
        $ticket = $ticketService->createTicket($customer, $request->user(), $data, is_array($files) ? $files : []);

        return redirect()->route('client.tickets.show', $ticket)
            ->with('success', "Support ticket {$ticket->ticket_number} has been created.");
    }

    public function show(Request $request, SupportTicket $ticket)
    {
        $this->authorize('view', $ticket);

        if ($ticket->customer_unread) {
            $ticket->update(['customer_unread' => false]);
        }

        $ticket->load([
            'project:id,title,project_code',
            'invoice:id,invoice_number',
            'assignee:id,name',
            'publicMessages.sender:id,name',
            'publicMessages.attachments',
            'attachments' => fn ($q) => $q->where('is_internal', false),
        ]);

        return view('client.tickets.show', compact('ticket'));
    }

    public function reply(Request $request, SupportTicket $ticket, SupportTicketService $ticketService)
    {
        $this->authorize('reply', $ticket);

        $data = $request->validate([
            'message' => ['required', 'string', 'max:5000'],
            'attachments.*' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp,txt,zip,doc,docx', 'max:5120'],
        ]);

        $files = $request->file('attachments', []);
        $ticketService->replyToTicket($ticket, $request->user(), $data['message'], true, false, is_array($files) ? $files : []);

        return back()->with('success', 'Your reply has been sent.');
    }

    public function reopen(Request $request, SupportTicket $ticket, SupportTicketService $ticketService)
    {
        $this->authorize('reply', $ticket);

        $ticketService->reopenTicket($ticket, $request->user(), $request->input('note'));

        return back()->with('success', 'Support ticket has been reopened.');
    }

    public function downloadAttachment(Request $request, SupportTicketAttachment $attachment)
    {
        $ticket = $attachment->ticket;
        $this->authorize('view', $ticket);
        abort_if($attachment->is_internal, 403, 'Internal attachments are restricted.');
        abort_unless(Storage::disk('local')->exists($attachment->file_path), 404);

        return Storage::disk('local')->download($attachment->file_path, $attachment->original_name);
    }
}
