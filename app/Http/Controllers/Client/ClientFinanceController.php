<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Quotation;
use App\Models\Receipt;
use App\Services\Finance\FinancialCalculationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClientFinanceController extends Controller
{
    public function quotations(Request $request)
    {
        $customer = $request->user()->customer;
        $quotations = $customer
            ? Quotation::where('customer_id', $customer->id)->where('status', '!=', 'draft')->latest('id')->paginate(12)
            : collect();

        return view('client.finance.quotations', compact('quotations'));
    }

    public function showQuotation(Request $request, Quotation $quotation)
    {
        $this->authorize('view', $quotation);
        if ($quotation->status === 'sent' && !$quotation->viewed_at) {
            $quotation->update(['status' => 'viewed', 'viewed_at' => now()]);
        }
        $quotation->load(['items', 'project', 'invoice']);

        return view('client.finance.quotation-show', compact('quotation'));
    }

    public function quotationPdf(Quotation $quotation, FinancialCalculationService $calc)
    {
        $this->authorize('view', $quotation);
        $quotation->load(['customer', 'project', 'items']);

        $branding = $calc->getPdfBrandingData();
        $amountInWords = $calc->amountInWords((float) $quotation->grand_total, $quotation->currency);

        return Pdf::loadView('finance.pdf.quotation', compact('quotation', 'branding', 'amountInWords'))
            ->setPaper('a4', 'portrait')
            ->setOption('isPhpEnabled', true)
            ->download($quotation->quotation_number . '.pdf');
    }

    public function respondQuotation(Request $request, Quotation $quotation, \App\Services\Finance\QuotationWorkflowService $workflow)
    {
        $this->authorize('respond', $quotation);

        $data = $request->validate([
            'decision' => ['required', Rule::in(['accepted', 'rejected'])],
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $workflow->respondByCustomer($quotation, $request->user(), $data['decision'], $data['rejection_reason'] ?? null);

        return back()->with('success', "Quotation {$quotation->quotation_number} has been marked as {$data['decision']}.");
    }

    public function invoices(Request $request, \App\Services\Operations\RenewalLifecycleService $lifecycle)
    {
        $customer = $request->user()->customer;
        $invoices = $customer
            ? Invoice::with(['serviceRenewal.renewable', 'projectMilestone:id,title'])
                ->where('customer_id', $customer->id)
                ->where('status', '!=', 'draft')
                ->latest('id')
                ->paginate(12)
            : collect();

        return view('client.finance.invoices', compact('invoices', 'lifecycle'));
    }

    public function showInvoice(Invoice $invoice, \App\Services\Payments\CentralPaymentService $paymentService, \App\Services\Payments\PlatformFeeCalculator $feeCalc)
    {
        $this->authorize('view', $invoice);
        $invoice->load(['items', 'project', 'projectMilestone', 'quotation', 'payments.receipt']);

        $feeBreakdown = null;
        if (!in_array($invoice->status, ['draft', 'paid', 'cancelled'], true) && (float) $invoice->balance_due > 0) {
            $category = $paymentService->resolveInvoiceCategory($invoice);
            $feeBreakdown = $feeCalc->calculate((float) $invoice->balance_due, $category);
        }

        return view('client.finance.invoice-show', compact('invoice', 'feeBreakdown'));
    }

    public function invoicePdf(Request $request, Invoice $invoice, FinancialCalculationService $calc)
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

    public function payments(Request $request, \App\Services\Operations\RenewalLifecycleService $lifecycle)
    {
        $customer = $request->user()->customer;
        $payments = $customer
            ? Payment::with(['invoice:id,invoice_number,project_id,title', 'invoice.project:id,title', 'receipt:id,payment_id,receipt_number'])
                ->where('customer_id', $customer->id)
                ->latest('id')
                ->paginate(12)
            : collect();

        $gatewayTransactions = $customer
            ? \App\Models\PaymentGatewayTransaction::with(['invoice:id,invoice_number,service_renewal_id', 'invoice.serviceRenewal.renewable', 'projectMilestone:id,title'])
                ->where('customer_id', $customer->id)
                ->latest('id')
                ->take(15)
                ->get()
            : collect();

        return view('client.finance.payments', compact('payments', 'gatewayTransactions', 'lifecycle'));
    }

    public function receipts(Request $request)
    {
        $customer = $request->user()->customer;
        $receipts = $customer
            ? Receipt::with(['invoice:id,invoice_number', 'payment:id,payment_reference'])
                ->where('customer_id', $customer->id)
                ->latest('id')
                ->paginate(12)
            : collect();

        return view('client.finance.receipts', compact('receipts'));
    }

    public function showReceipt(Receipt $receipt)
    {
        $this->authorize('view', $receipt);
        $receipt->load(['customer', 'invoice.project', 'payment']);

        return view('client.finance.receipt-show', compact('receipt'));
    }

    public function receiptPdf(Receipt $receipt)
    {
        $this->authorize('view', $receipt);
        $receipt->load(['customer', 'invoice', 'payment']);

        return Pdf::loadView('finance.pdf.receipt', compact('receipt'))
            ->download($receipt->receipt_number . '.pdf');
    }

    public function dues(
        Request $request,
        \App\Services\Payments\ProjectMilestoneBillingService $billingService,
        \App\Services\Operations\RenewalLifecycleService $lifecycle
    ) {
        $customer = $request->user()->customer;

        $allOpenInvoices = $customer
            ? Invoice::with(['project:id,title', 'serviceRenewal.renewable'])
                ->where('customer_id', $customer->id)
                ->whereNotIn('status', ['draft', 'paid', 'cancelled'])
                ->where('balance_due', '>', 0)
                ->orderBy('due_date')
                ->get()
            : collect();

        $invoices = $allOpenInvoices->filter(function (Invoice $inv) use ($lifecycle) {
            if (!$inv->serviceRenewal) {
                return true;
            }
            return $lifecycle->renewalEligibility($inv->serviceRenewal->renewable)['is_eligible'];
        })->values();

        $invoicedMilestoneIds = $invoices->pluck('project_milestone_id')->filter()->unique();
        $invoicedRenewalIds = $invoices->pluck('service_renewal_id')->filter()->unique();

        // Only show milestones not already represented in Pending Invoices (prevents duplicate Pay Now)
        $unpaidMilestones = $customer
            ? \App\Models\ProjectMilestone::with(['project:id,title,currency,budget', 'invoice:id,invoice_number,status,balance_due'])
                ->whereHas('project', fn ($q) => $q->where('customer_id', $customer->id))
                ->where('is_client_visible', true)
                ->whereNotNull('billing_type')
                ->whereNotIn('payment_status', ['paid', 'waived'])
                ->when($invoicedMilestoneIds->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $invoicedMilestoneIds))
                ->orderBy('due_date')
                ->get()
            : collect();

        $allOpenRenewals = $customer
            ? \App\Models\ServiceRenewal::with('renewable')
                ->where('customer_id', $customer->id)
                ->whereNotIn('status', ['cancelled', 'waived', 'renewed'])
                ->where('payment_status', '!=', 'paid')
                ->orderBy('due_date')
                ->get()
            : collect();

        // Only show eligible renewals not already represented in Pending Invoices
        $dueRenewals = $allOpenRenewals->filter(function ($ren) use ($lifecycle, $invoicedRenewalIds) {
            if ($invoicedRenewalIds->contains($ren->id)) {
                return false;
            }
            return $ren->renewable ? $lifecycle->renewalEligibility($ren->renewable)['is_eligible'] : true;
        })->values();

        $scheduledRenewals = $allOpenRenewals->reject(
            fn ($ren) => $ren->renewable ? $lifecycle->renewalEligibility($ren->renewable)['is_eligible'] : true
        )->values();

        return view('client.finance.dues', compact('invoices', 'unpaidMilestones', 'dueRenewals', 'scheduledRenewals', 'billingService', 'lifecycle'));
    }
}
