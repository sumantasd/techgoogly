<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\EmailEventRule;
use App\Models\Project;
use App\Models\Quotation;
use App\Services\Email\TransactionalEmailService;
use App\Services\Finance\FinancialCalculationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminQuotationController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Quotation::class);

        $query = Quotation::with(['customer:id,customer_code,company_name,contact_name', 'project:id,project_code,title', 'invoice:id,quotation_id,invoice_number']);

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('quotation_number', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($c) => $c->where('company_name', 'like', "%{$search}%")->orWhere('contact_name', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $quotations = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin.finance.quotations.index', compact('quotations'));
    }

    public function create()
    {
        $this->authorize('create', Quotation::class);

        $customers = Customer::where('status', 'active')->orderBy('company_name')->get(['id', 'customer_code', 'company_name', 'contact_name']);
        $projects = Project::orderBy('title')->get(['id', 'project_code', 'title', 'customer_id']);
        $partners = \App\Models\ChannelPartner::where('status', 'active')
            ->orderBy('company_name')
            ->get(['id', 'partner_code', 'company_name', 'contact_name', 'status', 'commission_type', 'commission_rate', 'commission_calculation_basis']);
        $nextQuotationNumber = Quotation::generateNumber();

        return view('admin.finance.quotations.create', compact('customers', 'projects', 'partners', 'nextQuotationNumber'));
    }

    public function store(Request $request, FinancialCalculationService $calc)
    {
        $this->authorize('create', Quotation::class);

        $data = $this->validateQuotation($request);
        $computed = $calc->computeTotals($data['items'], $data);

        $quotation = DB::transaction(function () use ($data, $computed, $request) {
            $quotation = Quotation::create([
                'quotation_number' => Quotation::generateNumber($data['prefix'] ?? 'QTN'),
                'customer_id' => $data['customer_id'],
                'project_id' => $data['project_id'] ?? null,
                'created_by' => $request->user()->id,
                'title' => $data['title'],
                'currency' => $data['currency'] ?? 'INR',
                'subtotal' => $computed['subtotal'],
                'discount_type' => $computed['discount_type'],
                'discount_value' => $computed['discount_value'],
                'discount_amount' => $computed['discount_amount'],
                'tax_type' => $computed['tax_type'],
                'cgst_rate' => $computed['cgst_rate'],
                'sgst_rate' => $computed['sgst_rate'],
                'igst_rate' => $computed['igst_rate'],
                'cgst_amount' => $computed['cgst_amount'],
                'sgst_amount' => $computed['sgst_amount'],
                'igst_amount' => $computed['igst_amount'],
                'tax_amount' => $computed['tax_amount'],
                'grand_total' => $computed['grand_total'],
                'valid_until' => $data['valid_until'] ?? now()->addDays(15)->toDateString(),
                'terms_conditions' => $data['terms_conditions'] ?? null,
                'customer_notes' => $data['customer_notes'] ?? null,
                'internal_notes' => $data['internal_notes'] ?? null,
                'partner_commission_enabled' => $data['partner_commission_enabled'],
                'commission_partner_id' => $data['commission_partner_id'] ?? null,
                'commission_type' => $data['commission_type'] ?? null,
                'commission_value' => $data['commission_value'] ?? null,
                'commission_basis' => $data['commission_basis'] ?? null,
                'commission_notes' => $data['commission_notes'] ?? null,
                'status' => 'draft',
            ]);

            foreach ($computed['items'] as $item) {
                $quotation->items()->create($item);
            }

            return $quotation;
        });

        ActivityLog::record('quotation_created', 'finance', "Created quotation {$quotation->quotation_number}", $quotation);

        $quotation->loadMissing('customer');
        if ($quotation->customer?->email) {
            app(\App\Services\Email\TransactionalEmailService::class)->queueEventEmail(
                'quotation_created',
                $quotation->customer->email,
                $quotation->customer->contact_name ?: ($quotation->customer->company_name ?? 'Customer'),
                [
                    'quote_number' => $quotation->quotation_number,
                    'cta_text' => 'View Quotations',
                    'cta_url' => route('client.quotations.index'),
                ],
                'quotation-created:' . $quotation->id,
                $quotation
            );
        }

        return redirect()->route('admin.quotations.show', $quotation)->with('success', "Quotation {$quotation->quotation_number} created.");
    }

    public function show(Quotation $quotation)
    {
        $this->authorize('view', $quotation);

        $quotation->load(['customer', 'project', 'convertedProject', 'commissionPartner', 'creator', 'responder', 'approver', 'items', 'invoice', 'invoices.projectMilestone']);
        $activities = ActivityLog::with('user')
            ->where('subject_type', $quotation->getMorphClass())
            ->where('subject_id', $quotation->id)
            ->latest()
            ->take(20)
            ->get();

        return view('admin.finance.quotations.show', compact('quotation', 'activities'));
    }

    public function edit(Quotation $quotation)
    {
        $this->authorize('update', $quotation);
        abort_unless($quotation->isEditable(), 403, 'Accepted or converted quotations cannot be edited.');
        $quotation->load('items');

        $customers = Customer::where('status', 'active')->orderBy('company_name')->get(['id', 'customer_code', 'company_name', 'contact_name']);
        $projects = Project::orderBy('title')->get(['id', 'project_code', 'title', 'customer_id']);
        $partners = \App\Models\ChannelPartner::where('status', 'active')
            ->orderBy('company_name')
            ->get(['id', 'partner_code', 'company_name', 'contact_name', 'status', 'commission_type', 'commission_rate', 'commission_calculation_basis']);

        return view('admin.finance.quotations.edit', compact('quotation', 'customers', 'projects', 'partners'));
    }

    public function update(Request $request, Quotation $quotation, FinancialCalculationService $calc)
    {
        $this->authorize('update', $quotation);
        abort_unless($quotation->isEditable(), 403, 'Accepted or converted quotations cannot be edited.');

        $data = $this->validateQuotation($request);
        $computed = $calc->computeTotals($data['items'], $data);

        DB::transaction(function () use ($quotation, $data, $computed) {
            $quotation->update([
                'customer_id' => $data['customer_id'],
                'project_id' => $data['project_id'] ?? null,
                'title' => $data['title'],
                'currency' => $data['currency'] ?? 'INR',
                'subtotal' => $computed['subtotal'],
                'discount_type' => $computed['discount_type'],
                'discount_value' => $computed['discount_value'],
                'discount_amount' => $computed['discount_amount'],
                'tax_type' => $computed['tax_type'],
                'cgst_rate' => $computed['cgst_rate'],
                'sgst_rate' => $computed['sgst_rate'],
                'igst_rate' => $computed['igst_rate'],
                'cgst_amount' => $computed['cgst_amount'],
                'sgst_amount' => $computed['sgst_amount'],
                'igst_amount' => $computed['igst_amount'],
                'tax_amount' => $computed['tax_amount'],
                'grand_total' => $computed['grand_total'],
                'valid_until' => $data['valid_until'] ?? $quotation->valid_until,
                'terms_conditions' => $data['terms_conditions'] ?? null,
                'customer_notes' => $data['customer_notes'] ?? null,
                'internal_notes' => $data['internal_notes'] ?? null,
                'partner_commission_enabled' => $data['partner_commission_enabled'],
                'commission_partner_id' => $data['commission_partner_id'] ?? null,
                'commission_type' => $data['commission_type'] ?? null,
                'commission_value' => $data['commission_value'] ?? null,
                'commission_basis' => $data['commission_basis'] ?? null,
                'commission_notes' => $data['commission_notes'] ?? null,
            ]);

            $quotation->items()->delete();
            foreach ($computed['items'] as $item) {
                $quotation->items()->create($item);
            }
        });

        ActivityLog::record('quotation_updated', 'finance', "Updated quotation {$quotation->quotation_number}", $quotation);

        return redirect()->route('admin.quotations.show', $quotation)->with('success', "Quotation {$quotation->quotation_number} updated.");
    }

    public function destroy(Quotation $quotation)
    {
        $this->authorize('delete', $quotation);
        $num = $quotation->quotation_number;
        $quotation->delete();

        ActivityLog::record('quotation_deleted', 'finance', "Deleted draft quotation {$num}");

        return redirect()->route('admin.quotations.index')->with('success', "Draft quotation {$num} deleted.");
    }

    public function pdf(Request $request, Quotation $quotation, FinancialCalculationService $calc)
    {
        $this->authorize('view', $quotation);
        $quotation->load(['customer', 'project', 'items']);

        $branding = $calc->getPdfBrandingData();
        $amountInWords = $calc->amountInWords((float) $quotation->grand_total, $quotation->currency);

        $pdf = Pdf::loadView('finance.pdf.quotation', compact('quotation', 'branding', 'amountInWords'))
            ->setPaper('a4', 'portrait')
            ->setOption('isPhpEnabled', true);

        if ($request->boolean('preview')) {
            return $pdf->stream($quotation->quotation_number . '.pdf');
        }

        return $pdf->download($quotation->quotation_number . '.pdf');
    }

    public function send(Quotation $quotation, TransactionalEmailService $emailSvc, FinancialCalculationService $calc)
    {
        $this->authorize('send', $quotation);
        $quotation->load(['customer', 'project', 'items']);

        if (!$quotation->customer || empty($quotation->customer->email)) {
            return back()->with('error', 'Customer email address is missing.');
        }

        EmailEventRule::where('event_key', 'quotation_sent')->update(['is_enabled' => true, 'is_implemented' => true]);

        $branding = $calc->getPdfBrandingData();
        $amountInWords = $calc->amountInWords((float) $quotation->grand_total, $quotation->currency);

        $pdfBinary = Pdf::loadView('finance.pdf.quotation', compact('quotation', 'branding', 'amountInWords'))
            ->setPaper('a4', 'portrait')
            ->setOption('isPhpEnabled', true)
            ->output();
        $tmpRel = 'private/temp/' . $quotation->quotation_number . '.pdf';
        Storage::disk('local')->put($tmpRel, $pdfBinary);
        $tmpFull = Storage::disk('local')->path($tmpRel);

        $emailSvc->queueEventEmail(
            'quotation_sent',
            $quotation->customer->email,
            $quotation->customer->contact_name,
            [
                'quote_number' => $quotation->quotation_number,
                'subject' => "Quotation {$quotation->quotation_number}: {$quotation->title}",
                'cta_text' => 'Review Quotation',
                'cta_url' => route('client.quotations.show', $quotation),
                'details' => [
                    'Quotation Number' => $quotation->quotation_number,
                    'Total Amount' => $quotation->currency . ' ' . number_format((float) $quotation->grand_total, 2),
                    'Valid Until' => $quotation->valid_until?->format('d M Y') ?? 'N/A',
                ],
            ],
            'quotation-sent:' . $quotation->id . ':' . now()->timestamp,
            $quotation,
            [],
            [],
            [['path' => $tmpFull, 'name' => $quotation->quotation_number . '.pdf', 'mime_type' => 'application/pdf']]
        );

        $quotation->update([
            'status' => $quotation->status === 'draft' ? 'sent' : $quotation->status,
            'sent_at' => now(),
        ]);

        ActivityLog::record('quotation_sent', 'finance', "Sent quotation {$quotation->quotation_number} to {$quotation->customer->email}", $quotation);

        return back()->with('success', "Quotation {$quotation->quotation_number} queued for email delivery to {$quotation->customer->email}.");
    }

    public function convert(Quotation $quotation, FinancialCalculationService $calc)
    {
        $this->authorize('convert', $quotation);
        abort_unless($quotation->canConvertToInvoice(), 403, 'Only accepted, unconverted quotations can be converted.');

        $invoice = $calc->convertQuotationToInvoice($quotation, request()->user());

        return redirect()->route('admin.invoices.show', $invoice)->with('success', "Converted {$quotation->quotation_number} to Invoice {$invoice->invoice_number}.");
    }

    public function approve(Request $request, Quotation $quotation, \App\Services\Finance\QuotationWorkflowService $workflow)
    {
        $this->authorize('approve', $quotation);

        $data = $request->validate([
            'confirm_approval' => ['required', 'accepted'],
            'approval_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $workflow->approveByAdmin($quotation, $request->user(), $data['approval_notes'] ?? null);

        return back()->with('success', "Quotation {$quotation->quotation_number} manually approved by Admin.");
    }

    public function convertToProjectForm(Quotation $quotation)
    {
        $this->authorize('convert', $quotation);
        abort_unless($quotation->canConvertToProject(), 403, 'This quotation is not eligible for project conversion.');

        $quotation->load(['customer', 'items', 'commissionPartner']);
        $services = \App\Models\Service::orderBy('title')->get(['id', 'title']);
        $staffUsers = \App\Models\User::whereHas('roles', fn ($q) => $q->whereIn('slug', ['admin', 'project_manager', 'developer', 'designer']))
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.finance.quotations.convert-project', compact('quotation', 'services', 'staffUsers'));
    }

    public function convertToProjectStore(Request $request, Quotation $quotation, \App\Services\Finance\QuotationWorkflowService $workflow)
    {
        $this->authorize('convert', $quotation);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'budget' => ['required', 'numeric', 'min:0.01'],
            'start_date' => ['nullable', 'date'],
            'target_end_date' => ['nullable', 'date'],
            'service_id' => ['nullable', \Illuminate\Validation\Rule::exists('services', 'id')],
            'project_manager_id' => ['nullable', \Illuminate\Validation\Rule::exists('users', 'id')],
            'assigned_user_ids' => ['nullable', 'array'],
            'assigned_user_ids.*' => ['integer', \Illuminate\Validation\Rule::exists('users', 'id')],
            'billing_mode' => ['required', \Illuminate\Validation\Rule::in(['percentage', 'fixed'])],
            'generate_invoices_now' => ['nullable', 'boolean'],
            'milestones' => ['required', 'array', 'min:1'],
            'milestones.*.title' => ['required', 'string', 'max:255'],
            'milestones.*.description' => ['nullable', 'string', 'max:1000'],
            'milestones.*.due_date' => ['nullable', 'date'],
            'milestones.*.billing_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'milestones.*.billing_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $mode = $data['billing_mode'];
        $milestones = array_map(fn ($r) => [...$r, 'billing_type' => $mode], $data['milestones']);

        $project = $workflow->convertToProject(
            $quotation,
            $request->user(),
            $data,
            $milestones,
            $request->boolean('generate_invoices_now')
        );

        return redirect()->route('admin.projects.show', $project)
            ->with('success', "Converted {$quotation->quotation_number} to Project {$project->project_code} with payment milestones.");
    }

    private function validateQuotation(Request $request): array
    {
        $enabled = $request->boolean('partner_commission_enabled');

        $rules = [
            'prefix' => ['nullable', 'string', 'max:10'],
            'customer_id' => ['required', Rule::exists('customers', 'id')],
            'project_id' => ['nullable', Rule::exists('projects', 'id')],
            'title' => ['required', 'string', 'max:255'],
            'currency' => ['nullable', Rule::in(['INR', 'USD'])],
            'discount_type' => ['required', Rule::in(['none', 'percentage', 'fixed'])],
            'discount_value' => ['nullable', 'numeric', 'min:0'],
            'tax_type' => ['required', Rule::in(['none', 'cgst_sgst', 'igst'])],
            'cgst_rate' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'sgst_rate' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'igst_rate' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'valid_until' => ['nullable', 'date'],
            'terms_conditions' => ['nullable', 'string', 'max:5000'],
            'customer_notes' => ['nullable', 'string', 'max:2000'],
            'internal_notes' => ['nullable', 'string', 'max:2000'],
            'partner_commission_enabled' => ['nullable', 'boolean'],
            'commission_partner_id' => $enabled
                ? ['required', Rule::exists('channel_partners', 'id')->where('status', 'active')]
                : ['nullable'],
            'commission_type' => $enabled
                ? ['required', Rule::in(['percentage', 'fixed'])]
                : ['nullable'],
            'commission_value' => $enabled
                ? ['required', 'numeric', 'min:0.01', $request->input('commission_type') === 'percentage' ? 'max:100' : 'max:9999999.99']
                : ['nullable'],
            'commission_basis' => $enabled
                ? ['required', Rule::in(['invoice_total', 'collected_amount'])]
                : ['nullable'],
            'commission_notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_name' => ['required', 'string', 'max:255'],
            'items.*.description' => ['nullable', 'string', 'max:1000'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ];

        $validated = $request->validate($rules);
        $validated['partner_commission_enabled'] = $enabled;
        if (!$enabled) {
            $validated['commission_partner_id'] = null;
            $validated['commission_type'] = null;
            $validated['commission_value'] = null;
            $validated['commission_basis'] = null;
            $validated['commission_notes'] = null;
        }

        return $validated;
    }
}
