<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\Finance\FinancialCalculationService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminPaymentController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Payment::class);

        $query = Payment::with(['invoice:id,invoice_number', 'customer:id,company_name,contact_name', 'receipt:id,payment_id,receipt_number']);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($method = $request->input('payment_method')) {
            $query->where('payment_method', $method);
        }

        $payments = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin.finance.payments.index', compact('payments'));
    }

    public function store(Request $request, Invoice $invoice, FinancialCalculationService $calc)
    {
        $this->authorize('create', Payment::class);

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', Rule::in(['bank_transfer', 'upi', 'cash', 'cheque', 'razorpay', 'other'])],
            'transaction_reference' => ['nullable', 'string', 'max:120'],
            'idempotency_key' => ['nullable', 'string', 'max:120'],
            'payment_date' => ['required', 'date'],
            'internal_notes' => ['nullable', 'string', 'max:2000'],
            'verify_now' => ['nullable', 'boolean'],
        ]);

        $payment = $calc->recordPayment($invoice, $request->user(), [
            ...$data,
            'verify_now' => $request->boolean('verify_now'),
        ]);

        return back()->with('success', "Payment {$payment->payment_reference} recorded ({$payment->status}).");
    }

    public function verify(Request $request, Payment $payment, FinancialCalculationService $calc)
    {
        $this->authorize('verify', $payment);

        $verified = $calc->verifyPayment($payment, $request->user());

        return back()->with('success', "Payment {$verified->payment_reference} verified and Receipt {$verified->receipt->receipt_number} generated.");
    }

    public function reject(Request $request, Payment $payment)
    {
        $this->authorize('verify', $payment);

        if ($payment->status === 'verified') {
            return back()->with('error', 'Verified payments cannot be rejected.');
        }

        $data = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $payment->update([
            'status' => 'rejected',
            'rejection_reason' => $data['rejection_reason'] ?? 'Rejected by finance team',
        ]);

        ActivityLog::record('payment_rejected', 'finance', "Rejected payment {$payment->payment_reference}", $payment);

        return back()->with('success', "Payment {$payment->payment_reference} marked as rejected.");
    }
}
