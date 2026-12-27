<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\EmailEventRule;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Quotation;
use App\Services\Email\TransactionalEmailService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminInvoiceController extends Controller
{
    public function dashboard()
    {
        $this->authorize('viewAny', Invoice::class);

        $totalQuotationValue = (float) Quotation::whereNotIn('status', ['rejected', 'expired'])->sum('grand_total');
        $pendingQuotations = Quotation::whereIn('status', ['draft', 'sent', 'viewed'])->count();
        $acceptedQuotations = Quotation::whereIn('status', ['accepted', 'converted'])->count();

        $totalInvoiced = (float) Invoice::where('status', '!=', 'cancelled')->sum('grand_total');
        $totalReceived = (float) Payment::where('status', 'verified')->sum('amount');
        $outstandingReceivables = (float) Invoice::whereNotIn('status', ['cancelled', 'paid'])->sum('balance_due');
        $overdueInvoices = Invoice::whereNotIn('status', ['paid', 'cancelled', 'draft'])
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', now()->toDateString())
            ->where('balance_due', '>', 0)
            ->count();

        $recentPayments = Payment::with(['customer:id,company_name,contact_name', 'invoice:id,invoice_number'])
            ->latest('id')
            ->take(8)
            ->get();

        return view('admin.finance.dashboard', compact(
            'totalQuotationValue',
            'pendingQuotations',
            'acceptedQuotations',
            'totalInvoiced',
            'totalReceived',
            'outstandingReceivables',
            'overdueInvoices',
            'recentPayments'
        ));
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', Invoice::class);

        $query = Invoice::with(['customer:id,customer_code,company_name,contact_name', 'quotation:id,quotation_number', 'project:id,project_code,title']);

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($c) => $c->where('company_name', 'like', "%{$search}%")->orWhere('contact_name', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $invoices = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin.finance.invoices.index', compact('invoices'));
    }

    public function dues()
    {
        $this->authorize('viewAny', Invoice::class);

        $invoices = Invoice::with(['customer:id,customer_code,company_name,contact_name,email'])
            ->whereNotIn('status', ['paid', 'cancelled'])
            ->where('balance_due', '>', 0)
            ->orderBy('due_date')
            ->paginate(15);

        return view('admin.finance.invoices.dues', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $this->authorize('view', $invoice);
        $invoice->load(['customer', 'project', 'quotation', 'items', 'payments.receipt', 'receipts']);

        $activities = ActivityLog::with('user')
            ->where('subject_type', $invoice->getMorphClass())
            ->where('subject_id', $invoice->id)
            ->latest()
            ->take(20)
            ->get();

        return view('admin.finance.invoices.show', compact('invoice', 'activities'));
    }

    public function pdf(Request $request, Invoice $invoice, \App\Services\Finance\FinancialCalculationService $calc)
    {
        $this->authorize('view', $invoice);
        $pdfData = $calc->getInvoicePdfData($invoice);

        $pdf = Pdf::loadView('finance.pdf.invoice', $pdfData)
            ->setPaper('a4', 'portrait')
            ->setOption('isPhpEnabled', true);

        if ($request->boolean('preview')) {
            return $pdf->stream($invoice->invoice_number . '.pdf');
        }

        return $pdf->download($invoice->invoice_number . '.pdf');
    }

    public function send(Invoice $invoice, TransactionalEmailService $emailSvc, \App\Services\Finance\FinancialCalculationService $calc)
    {
        $this->authorize('send', $invoice);
        $pdfData = $calc->getInvoicePdfData($invoice);

        if (!$invoice->customer || empty($invoice->customer->email)) {
            return back()->with('error', 'Customer email address is missing.');
        }

        EmailEventRule::where('event_key', 'invoice_generated')->update(['is_enabled' => true, 'is_implemented' => true]);

        $pdfBinary = Pdf::loadView('finance.pdf.invoice', $pdfData)
            ->setPaper('a4', 'portrait')
            ->setOption('isPhpEnabled', true)
            ->output();
        $tmpRel = 'private/temp/' . $invoice->invoice_number . '.pdf';
        Storage::disk('local')->put($tmpRel, $pdfBinary);
        $tmpFull = Storage::disk('local')->path($tmpRel);

        $emailSvc->queueEventEmail(
            'invoice_generated',
            $invoice->customer->email,
            $invoice->customer->contact_name,
            [
                'invoice_number' => $invoice->invoice_number,
                'subject' => "Invoice {$invoice->invoice_number}: {$invoice->title}",
                'cta_text' => 'View Invoice',
                'cta_url' => route('client.invoices.show', $invoice),
                'details' => [
                    'Invoice Number' => $invoice->invoice_number,
                    'Total Amount' => $invoice->currency . ' ' . number_format((float) $invoice->grand_total, 2),
                    'Balance Due' => $invoice->currency . ' ' . number_format((float) $invoice->balance_due, 2),
                    'Due Date' => $invoice->due_date?->format('d M Y') ?? 'N/A',
                ],
            ],
            'invoice-sent:' . $invoice->id . ':' . now()->timestamp,
            $invoice,
            [],
            [],
            [['path' => $tmpFull, 'name' => $invoice->invoice_number . '.pdf', 'mime_type' => 'application/pdf']]
        );

        $invoice->update([
            'status' => $invoice->status === 'draft' ? 'issued' : $invoice->status,
            'sent_at' => now(),
        ]);

        ActivityLog::record('invoice_sent', 'finance', "Sent invoice {$invoice->invoice_number} to {$invoice->customer->email}", $invoice);

        return back()->with('success', "Invoice {$invoice->invoice_number} queued for email delivery.");
    }
}
