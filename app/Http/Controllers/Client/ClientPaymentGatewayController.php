<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\PaymentGatewayTransaction;
use App\Models\ProjectMilestone;
use App\Models\ServiceRenewal;
use App\Services\Payments\CentralPaymentService;
use App\Services\Payments\PaymentGatewayManager;
use App\Services\Payments\PlatformFeeCalculator;
use App\Services\Payments\ProjectMilestoneBillingService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ClientPaymentGatewayController extends Controller
{
    private function customerId(Request $request): int
    {
        $customer = $request->user()->customer;
        abort_unless($customer !== null, 403, 'Customer profile not found.');
        return (int) $customer->id;
    }

    public function milestones(Request $request, ProjectMilestoneBillingService $billingService)
    {
        $customerId = $this->customerId($request);

        $projects = \App\Models\Project::with([
            'milestones' => fn ($q) => $q->where('is_client_visible', true)
                ->whereNotNull('billing_type')
                ->with('invoice:id,invoice_number,status,paid_amount,balance_due')
                ->orderBy('sort_order')
                ->orderBy('due_date'),
        ])
            ->where('customer_id', $customerId)
            ->whereHas('milestones', fn ($q) => $q->where('is_client_visible', true)->whereNotNull('billing_type'))
            ->latest('id')
            ->paginate(10);

        return view('client.payments.milestones', compact('projects', 'billingService'));
    }

    public function renewals(Request $request, \App\Services\Operations\ServiceBillingService $serviceBilling)
    {
        $customerId = $this->customerId($request);
        $category = $request->input('category', 'all');

        $services = $serviceBilling->customerServicesFeed($customerId, $category);

        return view('client.payments.renewals', compact('services', 'category'));
    }

    public function showService(Request $request, string $type, int $id, \App\Services\Operations\ServiceBillingService $serviceBilling)
    {
        $customerId = $this->customerId($request);
        $all = $serviceBilling->customerServicesFeed($customerId);
        $service = $all->first(fn ($item) => $item['type_slug'] === $type && (int) $item['id'] === $id);

        abort_unless($service !== null, 404);

        return view('client.payments.service-show', compact('service'));
    }

    public function showRenewal(Request $request, ServiceRenewal $renewal)
    {
        abort_unless((int) $renewal->customer_id === $this->customerId($request), 403);
        $renewal->load(['project:id,project_code,title', 'invoice.payments.receipt', 'renewable']);

        $previousRenewals = ServiceRenewal::where('customer_id', $renewal->customer_id)
            ->where('renewable_type', $renewal->renewable_type)
            ->where('renewable_id', $renewal->renewable_id)
            ->where('id', '!=', $renewal->id)
            ->latest('due_date')
            ->take(10)
            ->get();

        return view('client.payments.renewal-show', compact('renewal', 'previousRenewals'));
    }

    public function previewInvoice(Request $request, Invoice $invoice, CentralPaymentService $paymentService, PlatformFeeCalculator $feeCalc, PaymentGatewayManager $gatewayManager)
    {
        abort_unless((int) $invoice->customer_id === $this->customerId($request), 403);
        abort_if(in_array($invoice->status, ['draft', 'paid', 'cancelled'], true) || (float) $invoice->balance_due <= 0, 422, 'Invoice is not payable.');
        $invoice->loadMissing('serviceRenewal.renewable');
        if ($invoice->serviceRenewal) {
            $hasActivePending = PaymentGatewayTransaction::where('invoice_id', $invoice->id)
                ->where('status', 'pending')
                ->whereNotNull('gateway_order_id')
                ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
                ->exists();

            if (!$hasActivePending && (float) $invoice->paid_amount <= 0) {
                app(\App\Services\Operations\RenewalLifecycleService::class)
                    ->assertRenewalEligible($invoice->serviceRenewal->renewable, $invoice->serviceRenewal);
            }
        }

        $category = $paymentService->resolveInvoiceCategory($invoice);
        $breakdown = $feeCalc->calculate((float) $invoice->balance_due, $category);
        $activeGateway = $gatewayManager->activeConfig();

        return view('client.payments.preview', [
            'title' => "Pay Invoice {$invoice->invoice_number}",
            'subtitle' => $invoice->title,
            'currency' => $invoice->currency ?: 'INR',
            'breakdown' => $breakdown,
            'activeGateway' => $activeGateway,
            'postRoute' => route('client.pay.invoice.initiate', $invoice),
            'backRoute' => route('client.invoices.show', $invoice),
        ]);
    }

    public function initiateInvoice(Request $request, Invoice $invoice, CentralPaymentService $paymentService)
    {
        abort_unless((int) $invoice->customer_id === $this->customerId($request), 403);

        $txn = $paymentService->initiateInvoicePayment($invoice, $request->user(), $request->input('idempotency_key'));
        return redirect()->route('client.payments.checkout', $txn);
    }

    public function initiateMilestone(Request $request, ProjectMilestone $milestone, CentralPaymentService $paymentService)
    {
        $milestone->loadMissing('project');
        abort_unless($milestone->project && (int) $milestone->project->customer_id === $this->customerId($request), 403);

        $txn = $paymentService->initiateMilestonePayment($milestone, $request->user(), $request->input('idempotency_key'));
        return redirect()->route('client.payments.checkout', $txn);
    }

    public function initiateRenewal(Request $request, ServiceRenewal $renewal, CentralPaymentService $paymentService)
    {
        abort_unless((int) $renewal->customer_id === $this->customerId($request), 403);

        $txn = $paymentService->initiateRenewalPayment($renewal, $request->user(), $request->input('idempotency_key'));
        return redirect()->route('client.payments.checkout', $txn);
    }

    public function checkout(Request $request, PaymentGatewayTransaction $transaction)
    {
        abort_unless((int) $transaction->customer_id === $this->customerId($request), 403);
        $transaction->load(['invoice', 'projectMilestone', 'serviceRenewal.renewable']);

        if ($transaction->serviceRenewal
            && $transaction->status !== 'captured'
            && $transaction->status !== 'pending'
            && $transaction->invoice?->status !== 'paid') {
            app(\App\Services\Operations\RenewalLifecycleService::class)
                ->assertRenewalEligible($transaction->serviceRenewal->renewable, $transaction->serviceRenewal);
        }

        return view('client.payments.checkout', compact('transaction'));
    }

    public function callback(Request $request, PaymentGatewayTransaction $transaction, CentralPaymentService $paymentService)
    {
        abort_unless((int) $transaction->customer_id === $this->customerId($request), 403);

        try {
            $settled = $paymentService->verifyAndSettleCallback($transaction, $request->all(), $request->user());
            $receiptNo = $settled->payment?->receipt?->receipt_number ?? '';

            return redirect()->route('client.payments.index')
                ->with('success', "Payment {$settled->transaction_uid} verified and settled." . ($receiptNo ? " Receipt: {$receiptNo}" : ''));
        } catch (ValidationException $e) {
            return redirect()->route('client.payments.checkout', $transaction)
                ->with('error', $e->getMessage());
        }
    }

    public function cancel(Request $request, PaymentGatewayTransaction $transaction, CentralPaymentService $paymentService)
    {
        abort_unless((int) $transaction->customer_id === $this->customerId($request), 403);

        $status = $request->input('status') === 'failed' ? 'failed' : 'abandoned';
        $paymentService->markFailedOrAbandoned($transaction, $status, $request->input('reason'));

        return redirect()->route('client.invoices.index')
            ->with('error', 'Online payment was not completed (' . $status . ').');
    }
}
