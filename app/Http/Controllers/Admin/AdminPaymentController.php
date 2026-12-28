<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\Finance\FinancialCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminPaymentController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Payment::class);

        $query = Payment::with([
            'invoice:id,invoice_number,title,billable_type,billable_id,grand_total,paid_amount,balance_due,status',
            'customer:id,company_name,contact_name',
            'verifier:id,name',
            'rejecter:id,name',
            'receipt:id,payment_id,receipt_number',
        ]);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($channel = $request->input('channel')) {
            if ($channel === 'online') {
                $query->whereNotNull('gateway_code');
            } elseif ($channel === 'manual') {
                $query->whereNull('gateway_code');
            }
        }
        if ($method = $request->input('payment_method')) {
            $query->where('payment_method', $method);
        }

        $pendingManualCount = Payment::whereNull('gateway_code')->where('status', 'pending')->count();
        $payments = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin.finance.payments.index', compact('payments', 'pendingManualCount'));
    }

    public function store(Request $request, Invoice $invoice, FinancialCalculationService $calc)
    {
        $this->authorize('create', Payment::class);

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', Rule::in(['bank_transfer', 'upi', 'cash', 'cheque', 'razorpay', 'phonepe', 'other'])],
            'transaction_reference' => ['nullable', 'string', 'max:120'],
            'idempotency_key' => ['nullable', 'string', 'max:120'],
            'payment_date' => ['required', 'date'],
            'internal_notes' => ['nullable', 'string', 'max:2000'],
            'proof_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
            'verify_now' => ['nullable', 'boolean'],
        ]);

        $proofPath = $request->hasFile('proof_file')
            ? $request->file('proof_file')->store('private/payment-proofs', 'local')
            : null;

        $payment = $calc->recordPayment($invoice, $request->user(), [
            ...$data,
            'proof_path' => $proofPath,
            'verify_now' => $request->boolean('verify_now'),
        ]);

        return back()->with('success', "Payment {$payment->payment_reference} recorded ({$payment->status}).");
    }

    public function verify(Request $request, Payment $payment, FinancialCalculationService $calc)
    {
        $this->authorize('verify', $payment);

        if ($payment->gateway_code !== null) {
            return back()->with('error', 'Online gateway payments cannot be manually approved without verified gateway confirmation.');
        }
        if ($payment->status === 'verified') {
            return back()->with('error', "Payment {$payment->payment_reference} is already verified.");
        }
        if ($payment->status === 'rejected') {
            return back()->with('error', "Rejected payment {$payment->payment_reference} cannot be approved.");
        }

        $verified = $calc->verifyPayment($payment, $request->user());

        return back()->with('success', "Payment {$verified->payment_reference} approved and Receipt {$verified->receipt->receipt_number} generated.");
    }

    public function reject(Request $request, Payment $payment)
    {
        $this->authorize('verify', $payment);

        if ($payment->gateway_code !== null) {
            return back()->with('error', 'Online gateway payments cannot be manually rejected.');
        }

        $data = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $rejected = DB::transaction(function () use ($payment, $request, $data) {
            $locked = Payment::lockForUpdate()->findOrFail($payment->id);
            if ($locked->status === 'verified') {
                return false;
            }
            if ($locked->status === 'rejected') {
                return false;
            }

            $locked->update([
                'status' => 'rejected',
                'rejected_by' => $request->user()->id,
                'rejected_at' => now(),
                'rejection_reason' => $data['rejection_reason'] ?: 'Rejected by finance team',
            ]);

            ActivityLog::record('payment_rejected', 'finance', "Rejected payment {$locked->payment_reference}", $locked);
            return true;
        });

        if (!$rejected) {
            return back()->with('error', 'Verified or already-rejected payments cannot be rejected.');
        }

        return back()->with('success', "Payment {$payment->payment_reference} marked as rejected.");
    }

    public function proof(Payment $payment)
    {
        $this->authorize('viewAny', Payment::class);
        abort_unless($payment->proof_path && Storage::disk('local')->exists($payment->proof_path), 404);

        return Storage::disk('local')->response($payment->proof_path);
    }
}
