<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Receipt;
use App\Services\Finance\FinancialCalculationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PartnerFinanceController extends Controller
{
    public function showInvoice(Request $request, Invoice $invoice)
    {
        $this->authorize('view', $invoice);
        $partner = $request->user()->channelPartner;
        abort_unless($partner && $partner->activeCustomers()->where('customers.id', $invoice->customer_id)->exists(), 403);

        $invoice->load(['customer', 'items', 'project', 'payments' => fn ($q) => $q->latest('id'), 'payments.receipt']);

        return view('partner.finance.invoice-show', compact('partner', 'invoice'));
    }

    public function invoicePdf(Request $request, Invoice $invoice, FinancialCalculationService $calc)
    {
        $this->authorize('view', $invoice);
        $partner = $request->user()->channelPartner;
        abort_unless($partner && $partner->activeCustomers()->where('customers.id', $invoice->customer_id)->exists(), 403);

        $pdfData = $calc->getInvoicePdfData($invoice);

        $pdf = Pdf::loadView('finance.pdf.invoice', $pdfData)
            ->setPaper('a4', 'portrait')
            ->setOption('isPhpEnabled', true);

        if ($request->boolean('preview')) {
            return $pdf->stream($invoice->invoice_number . '.pdf');
        }

        return $pdf->download($invoice->invoice_number . '.pdf');
    }

    public function showReceipt(Request $request, Receipt $receipt)
    {
        $this->authorize('view', $receipt);
        $partner = $request->user()->channelPartner;
        abort_unless($partner && $partner->activeCustomers()->where('customers.id', $receipt->customer_id)->exists(), 403);

        $receipt->load(['customer', 'invoice.project', 'payment']);

        return view('partner.finance.receipt-show', compact('partner', 'receipt'));
    }

    public function receiptPdf(Request $request, Receipt $receipt)
    {
        $this->authorize('view', $receipt);
        $partner = $request->user()->channelPartner;
        abort_unless($partner && $partner->activeCustomers()->where('customers.id', $receipt->customer_id)->exists(), 403);

        $receipt->load(['customer', 'invoice', 'payment']);

        return Pdf::loadView('finance.pdf.receipt', compact('receipt'))
            ->download($receipt->receipt_number . '.pdf');
    }
}
