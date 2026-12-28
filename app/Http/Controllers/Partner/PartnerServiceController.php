<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\ApiIntegration;
use App\Models\Domain;
use App\Models\HostingService;
use App\Models\MaintenanceContract;
use App\Models\PaymentGatewayTransaction;
use App\Models\ServiceRenewal;
use App\Services\Operations\RenewalLifecycleService;
use App\Services\Operations\ServiceBillingService;
use App\Services\Payments\CentralPaymentService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PartnerServiceController extends Controller
{
    private function partnerAndCustomerIds(Request $request): array
    {
        $partner = $request->user()->channelPartner;
        abort_if(!$partner, 403, 'Partner profile not linked to your account.');
        $customerIds = $partner->activeCustomers()->pluck('customers.id');

        return [$partner, $customerIds];
    }

    public function index(Request $request, ServiceBillingService $serviceBilling)
    {
        [$partner, $customerIds] = $this->partnerAndCustomerIds($request);
        $category = (string) $request->input('category', 'all');
        $statusFilter = (string) $request->input('status', 'all');
        $selectedCustomerId = $request->input('customer_id');

        $customers = $partner->activeCustomers()->orderBy('company_name')->get(['customers.id', 'customer_code', 'company_name', 'contact_name']);

        $services = collect();
        $targetCustomerIds = $selectedCustomerId && $customerIds->contains((int) $selectedCustomerId)
            ? collect([(int) $selectedCustomerId])
            : $customerIds;

        foreach ($targetCustomerIds as $cid) {
            $custObj = $customers->firstWhere('id', $cid);
            $feed = $serviceBilling->customerServicesFeed((int) $cid, $category)->map(function ($item) use ($custObj) {
                $item['customer_id'] = $custObj?->id;
                $item['customer_code'] = $custObj?->customer_code;
                $item['customer_name'] = $custObj?->company_name ?: $custObj?->contact_name;
                return $item;
            });
            $services = $services->merge($feed);
        }

        if ($statusFilter !== 'all' && $statusFilter !== '') {
            $today = now()->startOfDay();
            $services = $services->filter(function ($item) use ($statusFilter, $today) {
                $exp = $item['expiry_date'] ?? null;
                $svcStatus = strtolower((string) ($item['status'] ?? $item['service_status'] ?? ''));
                $renStatus = strtolower((string) ($item['unpaid_renewal']?->status ?? ''));
                $payStatus = strtolower((string) ($item['unpaid_renewal']?->payment_status ?? ''));

                return match ($statusFilter) {
                    'active' => $svcStatus === 'active',
                    'upcoming_renewal' => $exp && $exp->copy()->startOfDay()->between($today, $today->copy()->addDays(30)) && $payStatus !== 'paid',
                    'due_today' => $exp && $exp->copy()->startOfDay()->equalTo($today) && $payStatus !== 'paid',
                    'overdue' => $exp && $exp->copy()->startOfDay()->lt($today) && $payStatus !== 'paid',
                    'expired' => $svcStatus === 'expired' || ($exp && $exp->copy()->startOfDay()->lt($today)),
                    'renewed' => $renStatus === 'renewed' || $payStatus === 'paid',
                    default => true,
                };
            });
        }

        $services = $services->sortBy(fn ($s) => $s['expiry_date']?->timestamp ?? PHP_INT_MAX)->values();

        return view('partner.services.index', compact(
            'partner',
            'customers',
            'services',
            'category',
            'statusFilter',
            'selectedCustomerId'
        ));
    }

    public function show(Request $request, int $customerId, string $type, int $id, ServiceBillingService $serviceBilling)
    {
        [$partner, $customerIds] = $this->partnerAndCustomerIds($request);
        abort_unless($customerIds->contains($customerId), 403, 'Unauthorized customer service access.');

        $customer = $partner->activeCustomers()->where('customers.id', $customerId)->firstOrFail();
        $service = $serviceBilling->customerServicesFeed($customerId)->first(
            fn ($item) => $item['type_slug'] === $type && (int) $item['id'] === $id
        );
        abort_unless($service !== null, 404);

        return view('partner.services.show', compact('partner', 'customer', 'service'));
    }

    public function renewals(Request $request, RenewalLifecycleService $lifecycle)
    {
        [$partner, $customerIds] = $this->partnerAndCustomerIds($request);
        $filter = (string) $request->input('filter', 'all');
        $today = now()->toDateString();
        $windowEnd = now()->addDays(RenewalLifecycleService::RENEWAL_WINDOW_DAYS)->toDateString();

        $query = ServiceRenewal::with([
            'customer:id,customer_code,company_name,contact_name',
            'invoice:id,invoice_number,status,paid_amount,balance_due',
            'invoice.gatewayTransactions',
            'renewable',
        ])->whereIn('customer_id', $customerIds);

        match ($filter) {
            'upcoming' => $query->whereNotIn('payment_status', ['paid', 'cancelled'])
                ->where('status', '!=', 'renewed')
                ->whereDate('due_date', '>=', $today)
                ->whereDate('due_date', '<=', $windowEnd),
            'overdue' => $query->whereNotIn('payment_status', ['paid', 'cancelled'])
                ->where('status', '!=', 'renewed')
                ->whereDate('due_date', '<', $today),
            'history' => $query->where(fn ($q) => $q->where('payment_status', 'paid')->orWhere('status', 'renewed')),
            default => null,
        };

        $renewals = $query->latest('due_date')->paginate(15)->withQueryString();

        $scheduledRenewals = $filter === 'upcoming'
            ? ServiceRenewal::with([
                'customer:id,customer_code,company_name,contact_name',
                'invoice:id,invoice_number,status,paid_amount,balance_due',
                'renewable',
            ])
                ->whereIn('customer_id', $customerIds)
                ->whereNotIn('payment_status', ['paid', 'cancelled'])
                ->where('status', '!=', 'renewed')
                ->whereDate('due_date', '>', $windowEnd)
                ->orderBy('due_date')
                ->get()
            : collect();

        return view('partner.services.renewals', compact('partner', 'renewals', 'filter', 'lifecycle', 'scheduledRenewals'));
    }

    public function initiateServiceRenewal(
        Request $request,
        int $customerId,
        string $type,
        int $id,
        RenewalLifecycleService $lifecycle,
        CentralPaymentService $paymentService
    ) {
        [$partner, $customerIds] = $this->partnerAndCustomerIds($request);
        abort_unless($customerIds->contains($customerId), 403);

        $model = match ($type) {
            'domain' => Domain::where('customer_id', $customerId)->findOrFail($id),
            'hosting', 'ssl' => HostingService::where('customer_id', $customerId)->findOrFail($id),
            'api', 'api_integration' => ApiIntegration::where('customer_id', $customerId)->findOrFail($id),
            'maintenance', 'amc' => MaintenanceContract::where('customer_id', $customerId)->findOrFail($id),
            default => abort(404),
        };

        $lifecycle->assertRenewalEligible($model);

        $cycle = (string) ($model->billing_cycle ?? 'yearly');
        $start = ($model instanceof MaintenanceContract
            ? ($model->next_billing_date ?? $model->end_date ?? now())
            : ($model->expiry_date ?? $model->next_billing_date ?? now()))->copy()->startOfDay();
        $end = $lifecycle->computeNextPeriodEnd($start, $cycle);

        $renewal = ServiceRenewal::where('customer_id', $customerId)
            ->where('renewable_type', $model->getMorphClass())
            ->where('renewable_id', $model->getKey())
            ->whereDate('period_start_date', $start->toDateString())
            ->whereDate('period_end_date', $end->toDateString())
            ->whereNotIn('status', ['cancelled', 'waived'])
            ->latest('id')
            ->first();

        if ($renewal && ($renewal->payment_status === 'paid' || $renewal->status === 'renewed')) {
            throw ValidationException::withMessages([
                'renewal' => 'This renewal period has already been paid and renewed.',
            ]);
        }

        if (!$renewal) {
            $renewal = ServiceRenewal::where('customer_id', $customerId)
                ->where('renewable_type', $model->getMorphClass())
                ->where('renewable_id', $model->getKey())
                ->whereNotIn('payment_status', ['paid', 'cancelled'])
                ->latest('id')
                ->first();
        }

        if (!$renewal) {
            $amount = round((float) ($model->renewal_price ?? $model->contract_amount ?? $model->amount ?? 0), 2);
            abort_if($amount <= 0, 422, 'Renewal price is not configured by Admin for this service.');

            $renewal = ServiceRenewal::create([
                'renewal_number' => ServiceRenewal::generateNumber(),
                'customer_id' => $customerId,
                'project_id' => $model->project_id ?? null,
                'renewable_type' => $model->getMorphClass(),
                'renewable_id' => $model->getKey(),
                'service_category' => $type === 'domain' ? 'domain_renewal' : ($type === 'ssl' ? 'ssl_renewal' : ($type === 'hosting' ? 'hosting_renewal' : ($type === 'api' || $type === 'api_integration' ? 'api_integration' : 'amc_yearly'))),
                'service_name' => $model->domain_name ?? $model->service_name ?? $model->integration_name ?? $model->title ?? 'Service Renewal',
                'billing_cycle' => $cycle,
                'period_start_date' => $start->toDateString(),
                'period_end_date' => $end->toDateString(),
                'due_date' => $start->toDateString(),
                'next_expiry_date' => $end->toDateString(),
                'amount' => $amount,
                'currency' => $model->currency ?? 'INR',
                'status' => $start->isPast() ? 'overdue' : 'upcoming',
                'payment_status' => 'unpaid',
            ]);
        }

        $txn = $paymentService->initiateRenewalPayment($renewal, $request->user(), $request->input('idempotency_key'));

        return redirect()->route('partner.payments.checkout', $txn);
    }

    public function initiateRenewal(Request $request, ServiceRenewal $renewal, CentralPaymentService $paymentService, RenewalLifecycleService $lifecycle)
    {
        [, $customerIds] = $this->partnerAndCustomerIds($request);
        abort_unless($customerIds->contains((int) $renewal->customer_id), 403);
        $renewal->loadMissing('renewable');
        $lifecycle->assertRenewalEligible($renewal->renewable, $renewal);

        $txn = $paymentService->initiateRenewalPayment($renewal, $request->user(), $request->input('idempotency_key'));

        return redirect()->route('partner.payments.checkout', $txn);
    }

    public function payInvoice(Request $request, \App\Models\Invoice $invoice, CentralPaymentService $paymentService)
    {
        [, $customerIds] = $this->partnerAndCustomerIds($request);
        abort_unless($customerIds->contains((int) $invoice->customer_id), 403);

        $txn = $paymentService->initiateInvoicePayment($invoice, $request->user(), $request->input('idempotency_key'));

        return redirect()->route('partner.payments.checkout', $txn);
    }

    public function checkout(Request $request, PaymentGatewayTransaction $transaction, RenewalLifecycleService $lifecycle)
    {
        [, $customerIds] = $this->partnerAndCustomerIds($request);
        abort_unless($customerIds->contains((int) $transaction->customer_id), 403);
        $transaction->load(['invoice.payments.receipt', 'serviceRenewal.renewable', 'customer']);

        if ($transaction->serviceRenewal
            && $transaction->status !== 'captured'
            && $transaction->status !== 'pending'
            && $transaction->invoice?->status !== 'paid') {
            $lifecycle->assertRenewalEligible($transaction->serviceRenewal->renewable, $transaction->serviceRenewal);
        }

        $invoiceTransactions = $transaction->invoice_id
            ? PaymentGatewayTransaction::where('invoice_id', $transaction->invoice_id)
                ->orderByDesc('id')
                ->get()
            : collect([$transaction]);

        return view('partner.services.checkout', compact('transaction', 'invoiceTransactions'));
    }

    public function reconcile(Request $request, PaymentGatewayTransaction $transaction, CentralPaymentService $paymentService)
    {
        [, $customerIds] = $this->partnerAndCustomerIds($request);
        abort_unless($customerIds->contains((int) $transaction->customer_id), 403);

        $updated = $paymentService->reconcileTransaction($transaction, $request->user());
        if ($updated->status === 'captured') {
            return redirect()->route('partner.payments.checkout', $updated)
                ->with('success', 'Payment verified with Razorpay and invoice settled.');
        }

        if ($updated->status === 'abandoned') {
            return redirect()->route('partner.payments.checkout', $updated)
                ->with('success', $updated->failure_reason ?: 'Invoice is already settled.');
        }

        return redirect()->route('partner.payments.checkout', $updated)
            ->with('error', $updated->failure_reason ?: 'No captured payment found yet for this order.');
    }

    public function callback(Request $request, PaymentGatewayTransaction $transaction, CentralPaymentService $paymentService)
    {
        [, $customerIds] = $this->partnerAndCustomerIds($request);
        abort_unless($customerIds->contains((int) $transaction->customer_id), 403);

        try {
            $settled = $paymentService->verifyAndSettleCallback($transaction, $request->all(), $request->user());
            if (in_array($settled->status, ['captured', 'paid'], true)) {
                return redirect()->route('partner.services.renewals', ['filter' => 'history'])
                    ->with('success', 'Renewal payment verified and service expiry updated.');
            }
            return redirect()->route('partner.services.renewals')
                ->with('error', $settled->failure_reason ?: 'Payment was not completed. Service was not renewed.');
        } catch (ValidationException $e) {
            return redirect()->route('partner.services.renewals')
                ->with('error', collect($e->errors())->flatten()->first() ?? 'Payment verification failed.');
        }
    }

    public function cancel(Request $request, PaymentGatewayTransaction $transaction, CentralPaymentService $paymentService)
    {
        [, $customerIds] = $this->partnerAndCustomerIds($request);
        abort_unless($customerIds->contains((int) $transaction->customer_id), 403);
        $paymentService->markFailedOrAbandoned($transaction, 'abandoned', 'Cancelled by partner on checkout page.');

        return redirect()->route('partner.services.renewals')->with('error', 'Renewal payment was cancelled.');
    }
}
