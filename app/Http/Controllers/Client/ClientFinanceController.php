<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Quotation;
use App\Models\Receipt;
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

    public function quotationPdf(Quotation $quotation)
    {
        $this->authorize('view', $quotation);
        $quotation->load(['customer', 'project', 'items']);

        return Pdf::loadView('finance.pdf.quotation', compact('quotation'))
            ->download($quotation->quotation_number . '.pdf');
    }

    public function respondQuotation(Request $request, Quotation $quotation)
    {
        $this->authorize('respond', $quotation);

        $data = $request->validate([
            'decision' => ['required', Rule::in(['accepted', 'rejected'])],
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $quotation->update([
            'status' => $data['decision'],
            'responded_at' => now(),
            'responded_by_user_id' => $request->user()->id,
            'rejection_reason' => $data['decision'] === 'rejected' ? ($data['rejection_reason'] ?? 'Declined by customer') : null,
        ]);

        ActivityLog::record(
            'quotation_' . $data['decision'],
            'finance',
            "Customer {$data['decision']} quotation {$quotation->quotation_number}",
            $quotation
        );

        return back()->with('success', "Quotation {$quotation->quotation_number} has been marked as {$data['decision']}.");
    }

    public function invoices(Request $request)
    {
        $customer = $request->user()->customer;
        $invoices = $customer
            ? Invoice::where('customer_id', $customer->id)->where('status', '!=', 'draft')->latest('id')->paginate(12)
            : collect();

        return view('client.finance.invoices', compact('invoices'));
    }

    public function showInvoice(Invoice $invoice)
    {
        $this->authorize('view', $invoice);
        $invoice->load(['items', 'project', 'payments.receipt']);

        return view('client.finance.invoice-show', compact('invoice'));
    }

    public function invoicePdf(Invoice $invoice)
    {
        $this->authorize('view', $invoice);
        $invoice->load(['customer', 'project', 'items']);

        return Pdf::loadView('finance.pdf.invoice', compact('invoice'))
            ->download($invoice->invoice_number . '.pdf');
    }

    public function payments(Request $request)
    {
        $customer = $request->user()->customer;
        $payments = $customer
            ? Payment::with(['invoice:id,invoice_number', 'receipt:id,payment_id,receipt_number'])
                ->where('customer_id', $customer->id)
                ->latest('id')
                ->paginate(12)
            : collect();

        return view('client.finance.payments', compact('payments'));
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

    public function receiptPdf(Receipt $receipt)
    {
        $this->authorize('view', $receipt);
        $receipt->load(['customer', 'invoice', 'payment']);

        return Pdf::loadView('finance.pdf.receipt', compact('receipt'))
            ->download($receipt->receipt_number . '.pdf');
    }

    public function dues(Request $request)
    {
        $customer = $request->user()->customer;
        $invoices = $customer
            ? Invoice::where('customer_id', $customer->id)
                ->whereNotIn('status', ['draft', 'paid', 'cancelled'])
                ->where('balance_due', '>', 0)
                ->orderBy('due_date')
                ->get()
            : collect();

        return view('client.finance.dues', compact('invoices'));
    }
}
