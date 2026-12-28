<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\PartnerCommission;
use App\Models\PartnerPayout;
use App\Models\Project;
use App\Models\ServiceRenewal;
use App\Models\SupportTicket;
use App\Models\SupportTicketAttachment;
use App\Services\Support\SupportTicketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PartnerSupportController extends Controller
{
    public function index(Request $request)
    {
        $partner = $request->user()->channelPartner;
        abort_if(!$partner, 403);

        $tickets = SupportTicket::where('partner_id', $partner->id)
            ->with(['customer:id,company_name,contact_name', 'assignee:id,name'])
            ->latest('id')
            ->paginate(12);

        return view('partner.tickets.index', compact('partner', 'tickets'));
    }

    public function create(Request $request)
    {
        $partner = $request->user()->channelPartner;
        abort_if(!$partner, 403);

        $customers = $partner->activeCustomers()->orderBy('company_name')->get(['customers.id', 'company_name', 'contact_name']);
        $projects = Project::where('partner_id', $partner->id)->orderBy('title')->get(['id', 'project_code', 'title']);

        return view('partner.tickets.create', compact('partner', 'customers', 'projects'));
    }

    public function store(Request $request, SupportTicketService $ticketService)
    {
        $partner = $request->user()->channelPartner;
        abort_if(!$partner, 403);

        $customerIds = $partner->activeCustomers()->pluck('customers.id')->all();

        $data = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(array_keys(SupportTicket::CATEGORIES))],
            'priority' => ['required', Rule::in(array_keys(SupportTicket::PRIORITIES))],
            'customer_id' => ['nullable', Rule::in($customerIds)],
            'project_id' => ['nullable', 'exists:projects,id'],
            'description' => ['required', 'string', 'max:5000'],
            'attachments.*' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp,txt,zip,doc,docx', 'max:5120'],
        ]);

        $files = $request->file('attachments', []);
        $ticket = $ticketService->createTicketForPartner($partner, $request->user(), $data, is_array($files) ? $files : []);

        return redirect()->route('partner.tickets.show', $ticket)
            ->with('success', "Support ticket {$ticket->ticket_number} created.");
    }

    public function show(Request $request, SupportTicket $ticket)
    {
        $this->authorize('view', $ticket);

        $ticket->load([
            'customer:id,company_name,contact_name',
            'project:id,project_code,title',
            'assignee:id,name',
            'publicMessages.sender:id,name',
            'publicMessages.attachments',
        ]);

        return view('partner.tickets.show', compact('ticket'));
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

    public function downloadAttachment(SupportTicketAttachment $attachment)
    {
        $this->authorize('view', $attachment->ticket);
        abort_if($attachment->is_internal, 403);
        abort_unless(Storage::disk('local')->exists($attachment->file_path), 404);

        return Storage::disk('local')->download($attachment->file_path, $attachment->original_name);
    }

    public function notifications(Request $request)
    {
        $partner = $request->user()->channelPartner;
        abort_if(!$partner, 403);

        $customerIds = $partner->activeCustomers()->pluck('customers.id');

        $customerEvents = $customerIds->isNotEmpty()
            ? ActivityLog::where('subject_type', \App\Models\Customer::class)
                ->whereIn('subject_id', $customerIds)
                ->latest()
                ->take(10)
                ->get()
            : collect();

        $renewalAlerts = $customerIds->isNotEmpty()
            ? ServiceRenewal::with('customer:id,company_name,contact_name')
                ->whereIn('customer_id', $customerIds)
                ->whereNotIn('payment_status', ['paid', 'cancelled'])
                ->orderBy('due_date')
                ->take(10)
                ->get()
            : collect();

        $commissionUpdates = PartnerCommission::where('partner_id', $partner->id)
            ->latest('updated_at')
            ->take(10)
            ->get();

        $payoutUpdates = PartnerPayout::where('partner_id', $partner->id)
            ->latest('payout_date')
            ->take(5)
            ->get();

        return view('partner.notifications.index', compact(
            'partner',
            'customerEvents',
            'renewalAlerts',
            'commissionUpdates',
            'payoutUpdates'
        ));
    }
}
