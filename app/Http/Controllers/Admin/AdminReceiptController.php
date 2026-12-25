<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\EmailEventRule;
use App\Models\Receipt;
use App\Services\Email\TransactionalEmailService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class AdminReceiptController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Receipt::class);

        $receipts = Receipt::with(['customer:id,company_name,contact_name', 'invoice:id,invoice_number', 'payment:id,payment_reference'])
            ->latest('id')
            ->paginate(15);

        return view('admin.finance.receipts.index', compact('receipts'));
    }

    public function pdf(Receipt $receipt)
    {
        $this->authorize('view', $receipt);
        $receipt->load(['customer', 'invoice', 'payment']);

        return Pdf::loadView('finance.pdf.receipt', compact('receipt'))
            ->download($receipt->receipt_number . '.pdf');
    }

    public function send(Receipt $receipt, TransactionalEmailService $emailSvc)
    {
        $this->authorize('view', $receipt);
        $receipt->load(['customer', 'invoice', 'payment']);

        if (!$receipt->customer || empty($receipt->customer->email)) {
            return back()->with('error', 'Customer email address is missing.');
        }

        EmailEventRule::where('event_key', 'receipt_generated')->update(['is_enabled' => true, 'is_implemented' => true]);

        $pdfBinary = Pdf::loadView('finance.pdf.receipt', compact('receipt'))->output();
        $tmpRel = 'private/temp/' . $receipt->receipt_number . '.pdf';
        Storage::disk('local')->put($tmpRel, $pdfBinary);
        $tmpFull = Storage::disk('local')->path($tmpRel);

        $emailSvc->queueEventEmail(
            'receipt_generated',
            $receipt->customer->email,
            $receipt->customer->contact_name,
            [
                'receipt_number' => $receipt->receipt_number,
                'subject' => "Payment Receipt {$receipt->receipt_number}",
                'cta_text' => 'View Receipts',
                'cta_url' => route('client.receipts.index'),
                'details' => [
                    'Receipt Number' => $receipt->receipt_number,
                    'Invoice' => $receipt->invoice->invoice_number ?? 'N/A',
                    'Amount Received' => $receipt->currency . ' ' . number_format((float) $receipt->amount_received, 2),
                    'Payment Method' => strtoupper(str_replace('_', ' ', $receipt->payment_method)),
                    'Payment Date' => $receipt->payment_date?->format('d M Y') ?? 'N/A',
                ],
            ],
            'receipt-sent:' . $receipt->id . ':' . now()->timestamp,
            $receipt,
            [],
            [],
            [['path' => $tmpFull, 'name' => $receipt->receipt_number . '.pdf', 'mime_type' => 'application/pdf']]
        );

        $receipt->update(['sent_at' => now()]);
        ActivityLog::record('receipt_sent', 'finance', "Sent receipt {$receipt->receipt_number} to {$receipt->customer->email}", $receipt);

        return back()->with('success', "Receipt {$receipt->receipt_number} queued for email delivery.");
    }
}
