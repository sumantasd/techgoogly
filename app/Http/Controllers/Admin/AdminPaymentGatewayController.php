<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\PaymentGatewayConfig;
use App\Models\PaymentGatewayTransaction;
use App\Models\PaymentRefund;
use App\Models\PlatformFeeSetting;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Services\Payments\CentralPaymentService;
use App\Services\Payments\PaymentGatewayManager;
use App\Services\Payments\ProjectMilestoneBillingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminPaymentGatewayController extends Controller
{
    public function dashboard()
    {
        $this->authorize('viewAny', Payment::class);

        $activeGateway = PaymentGatewayConfig::where('is_active', true)->first();
        $feeSetting = PlatformFeeSetting::current();

        $metrics = [
            'captured_total' => (float) PaymentGatewayTransaction::where('status', 'captured')->sum('total_amount'),
            'captured_count' => PaymentGatewayTransaction::where('status', 'captured')->count(),
            'pending_count' => PaymentGatewayTransaction::whereIn('status', ['created', 'pending', 'authorized'])->count(),
            'failed_count' => PaymentGatewayTransaction::whereIn('status', ['failed', 'abandoned'])->count(),
            'refunded_total' => (float) PaymentRefund::where('status', 'processed')->sum('amount'),
        ];

        $recentTransactions = PaymentGatewayTransaction::with(['customer:id,company_name,contact_name', 'invoice:id,invoice_number'])
            ->latest('id')
            ->limit(10)
            ->get();

        return view('admin.finance.gateway.dashboard', compact('activeGateway', 'feeSetting', 'metrics', 'recentTransactions'));
    }

    public function transactions(Request $request)
    {
        $this->authorize('viewAny', Payment::class);

        $query = PaymentGatewayTransaction::with([
            'customer:id,company_name,contact_name',
            'invoice:id,invoice_number,project_id',
            'invoice.project:id,project_code,title',
            'payment:id,payment_reference',
        ]);

        if ($customerId = $request->input('customer_id')) {
            $query->where('customer_id', $customerId);
        }
        if ($projectId = $request->input('project_id')) {
            $query->whereHas('invoice', fn ($q) => $q->where('project_id', $projectId));
        }
        if ($category = $request->input('payment_category')) {
            $query->where('payment_category', $category);
        }
        if ($gateway = $request->input('gateway_code')) {
            $query->where('gateway_code', $gateway);
        }
        if ($status = $request->input('status')) {
            if ($status === 'failed_all') {
                $query->whereIn('status', ['failed', 'abandoned']);
            } else {
                $query->where('status', $status);
            }
        }
        if ($from = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        $transactions = $query->latest('id')->paginate(20)->withQueryString();
        $customers = Customer::orderBy('company_name')->get(['id', 'company_name', 'contact_name']);
        $projects = Project::orderBy('title')->get(['id', 'project_code', 'title']);
        $categories = PlatformFeeSetting::CATEGORIES;

        return view('admin.finance.gateway.transactions', compact('transactions', 'customers', 'projects', 'categories'));
    }

    public function reconcileTransaction(Request $request, PaymentGatewayTransaction $transaction, CentralPaymentService $paymentService)
    {
        $this->authorize('verify', new Payment());

        $updated = $paymentService->reconcileTransaction($transaction, $request->user());

        $message = match ($updated->status) {
            'captured' => "Transaction {$updated->transaction_uid} confirmed as captured and settled against invoice {$updated->invoice?->invoice_number}.",
            'failed' => "Transaction {$updated->transaction_uid} confirmed as failed by gateway: " . ($updated->failure_reason ?: 'Payment failed.'),
            'abandoned' => "Transaction {$updated->transaction_uid} marked as abandoned ({$updated->failure_reason}).",
            default => "Transaction {$updated->transaction_uid} is still pending at gateway.",
        };

        return back()->with($updated->status === 'captured' ? 'success' : ($updated->status === 'failed' ? 'error' : 'info'), $message);
    }

    public function gatewaySettings()
    {
        $this->authorize('viewAny', Payment::class);

        $gateways = PaymentGatewayConfig::orderBy('id')->get();
        return view('admin.finance.gateway.settings', compact('gateways'));
    }

    public function updateGatewaySettings(Request $request)
    {
        $this->authorize('verify', new Payment());

        $data = $request->validate([
            'active_gateway' => ['required', Rule::in(['razorpay', 'phonepe'])],
            'online_payments_enabled' => ['nullable', 'boolean'],
            'gateways' => ['required', 'array'],
            'gateways.*.mode' => ['required', Rule::in(['test', 'live'])],
            'gateways.*.webhook_secret' => ['nullable', 'string', 'max:255'],
            'gateways.*.credentials' => ['nullable', 'array'],
        ]);

        $onlineEnabled = $request->boolean('online_payments_enabled');

        DB::transaction(function () use ($data, $onlineEnabled, $request) {
            foreach ($data['gateways'] as $code => $gwData) {
                $config = PaymentGatewayConfig::where('gateway_code', $code)->first();
                if (!$config) {
                    continue;
                }

                $isActive = $data['active_gateway'] === $code;
                $updates = [
                    'is_active' => $isActive,
                    'is_enabled' => $isActive && $onlineEnabled,
                    'mode' => $gwData['mode'],
                    'updated_by' => $request->user()->id,
                ];

                $credsUndecryptable = $config->hasUndecryptableCredentials();
                $webhookUndecryptable = $config->hasUndecryptableWebhookSecret();

                $submittedCreds = [];
                foreach (($gwData['credentials'] ?? []) as $credKey => $credVal) {
                    $trimmed = trim((string) $credVal);
                    if ($trimmed !== '' && !str_contains($trimmed, '••')) {
                        $submittedCreds[$credKey] = $trimmed;
                    }
                }
                if ($submittedCreds !== []) {
                    if ($credsUndecryptable) {
                        $requiredKeys = $code === 'razorpay'
                            ? ['key_id', 'key_secret']
                            : ['merchant_id', 'salt_key'];
                        $missing = array_diff($requiredKeys, array_keys($submittedCreds));
                        if ($missing !== []) {
                            throw \Illuminate\Validation\ValidationException::withMessages([
                                "gateways.{$code}.credentials" => "{$config->display_name}: All required credentials (" . implode(', ', $requiredKeys) . ') must be re-entered together because the existing encrypted credentials cannot be decrypted.',
                            ]);
                        }
                    }
                    $updates['credentials'] = array_merge($config->safeCredentials(), $submittedCreds);
                }

                $submittedWebhook = trim((string) ($gwData['webhook_secret'] ?? ''));
                if ($submittedWebhook !== '' && !str_contains($submittedWebhook, '••')) {
                    $updates['webhook_secret'] = $submittedWebhook;
                }

                // If existing encrypted columns cannot be decrypted, bypass Eloquent's
                // originalIsEquivalent() dirty check so valid updates do not trigger DecryptException.
                if ($credsUndecryptable || $webhookUndecryptable) {
                    $rawUpdates = [
                        'is_active' => $isActive ? 1 : 0,
                        'is_enabled' => ($isActive && $onlineEnabled) ? 1 : 0,
                        'mode' => $gwData['mode'],
                        'updated_by' => $request->user()->id,
                        'updated_at' => now(),
                    ];
                    if (array_key_exists('credentials', $updates)) {
                        $rawUpdates['credentials'] = \Illuminate\Support\Facades\Crypt::encryptString((string) json_encode($updates['credentials']));
                    }
                    if (array_key_exists('webhook_secret', $updates)) {
                        $rawUpdates['webhook_secret'] = \Illuminate\Support\Facades\Crypt::encryptString((string) $updates['webhook_secret']);
                    }
                    DB::table('payment_gateway_configs')->where('id', $config->id)->update($rawUpdates);
                } else {
                    $config->update($updates);
                }
            }

            ActivityLog::record(
                'payment_gateway_settings_updated',
                'finance',
                "Updated payment gateway settings (active: {$data['active_gateway']}, enabled: " . ($onlineEnabled ? 'yes' : 'no') . ')'
            );
        });

        return back()->with('success', 'Payment gateway settings saved securely.');
    }

    public function testGateway(Request $request, PaymentGatewayConfig $config, PaymentGatewayManager $manager)
    {
        $this->authorize('verify', new Payment());

        if ($config->hasUndecryptableCredentials()) {
            return back()->with('error', "{$config->display_name}: Stored API credentials could not be decrypted with the current application key. Please re-enter them before testing.");
        }

        $adapter = $manager->adapterFor($config->gateway_code);
        $result = $adapter->testConfiguration($config);

        $config->update([
            'last_tested_at' => now(),
            'last_test_status' => $result['ok'] ? 'passed' : 'failed',
            'last_test_message' => $result['message'],
        ]);

        return back()->with($result['ok'] ? 'success' : 'error', "{$config->display_name}: {$result['message']}");
    }

    public function feeSettings()
    {
        $this->authorize('viewAny', Payment::class);

        $setting = PlatformFeeSetting::current();
        $categories = PlatformFeeSetting::CATEGORIES;
        return view('admin.finance.gateway.fee-settings', compact('setting', 'categories'));
    }

    public function updateFeeSettings(Request $request)
    {
        $this->authorize('verify', new Payment());

        $data = $request->validate([
            'is_enabled' => ['nullable', 'boolean'],
            'fee_type' => ['required', Rule::in(['percentage', 'fixed'])],
            'percentage_value' => ['required', 'numeric', 'min:0', 'max:25'],
            'fixed_amount' => ['required', 'numeric', 'min:0', 'max:100000'],
            'gst_rate' => ['required', 'numeric', 'min:0', 'max:28'],
            'rounding_mode' => ['required', Rule::in(['nearest', 'ceil', 'floor'])],
            'enabled_categories' => ['nullable', 'array'],
            'enabled_categories.*' => ['string', Rule::in(array_keys(PlatformFeeSetting::CATEGORIES))],
        ]);

        $setting = PlatformFeeSetting::current();
        $setting->update([
            'is_enabled' => $request->boolean('is_enabled'),
            'fee_type' => $data['fee_type'],
            'percentage_value' => $data['percentage_value'],
            'fixed_amount' => $data['fixed_amount'],
            'gst_rate' => $data['gst_rate'],
            'rounding_mode' => $data['rounding_mode'],
            'enabled_categories' => $data['enabled_categories'] ?? [],
            'updated_by' => $request->user()->id,
        ]);

        ActivityLog::record('platform_fee_settings_updated', 'finance', 'Updated platform fee settings', $setting);

        return back()->with('success', 'Platform fee settings updated.');
    }

    public function refunds(Request $request)
    {
        $this->authorize('viewAny', Payment::class);

        $refunds = PaymentRefund::with(['payment:id,payment_reference,amount', 'invoice:id,invoice_number', 'customer:id,company_name,contact_name'])
            ->latest('id')
            ->paginate(20);

        $refundablePayments = Payment::with(['invoice:id,invoice_number', 'customer:id,company_name,contact_name'])
            ->where('status', 'verified')
            ->whereColumn('refunded_amount', '<', 'amount')
            ->latest('id')
            ->limit(50)
            ->get();

        return view('admin.finance.gateway.refunds', compact('refunds', 'refundablePayments'));
    }

    public function storeRefund(Request $request, Payment $payment, CentralPaymentService $paymentService)
    {
        $this->authorize('verify', $payment);

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $refund = $paymentService->initiateRefund($payment, (float) $data['amount'], $data['reason'], $request->user());

        return back()->with('success', "Refund {$refund->refund_reference} recorded ({$refund->status}).");
    }

    public function milestones(Request $request, ProjectMilestoneBillingService $billingService)
    {
        $this->authorize('viewAny', Payment::class);

        $allProjects = Project::with('customer:id,company_name,contact_name')
            ->orderByDesc('id')
            ->get(['id', 'project_code', 'title', 'customer_id', 'budget', 'currency']);

        $selectedProjectId = (int) ($request->input('project_id') ?: ($allProjects->first()?->id ?? 0));
        $selectedProject = $selectedProjectId
            ? Project::with(['customer:id,company_name,contact_name', 'milestones' => fn ($q) => $q->with('invoice:id,invoice_number,status,balance_due')->orderBy('sort_order')->orderBy('id')])->find($selectedProjectId)
            : null;

        return view('admin.finance.gateway.milestones', compact('allProjects', 'selectedProject', 'billingService'));
    }

    public function syncProjectMilestones(Request $request, Project $project, ProjectMilestoneBillingService $billingService)
    {
        $this->authorize('update', $project);

        $data = $request->validate([
            'billing_mode' => ['nullable', Rule::in(['percentage', 'fixed'])],
            'milestones' => ['required', 'array', 'min:1'],
            'milestones.*.id' => ['nullable', 'integer'],
            'milestones.*.title' => ['required', 'string', 'max:255'],
            'milestones.*.description' => ['nullable', 'string', 'max:1000'],
            'milestones.*.due_date' => ['nullable', 'date'],
            'milestones.*.billing_type' => ['nullable', Rule::in(['percentage', 'fixed'])],
            'milestones.*.billing_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'milestones.*.billing_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $mode = $data['billing_mode'] ?? ($data['milestones'][0]['billing_type'] ?? 'percentage');
        $rows = array_map(fn ($r) => [...$r, 'billing_type' => $r['billing_type'] ?? $mode], $data['milestones']);

        $billingService->syncMilestonesForProject($project, $rows, $request->user());

        return redirect()->route('admin.payment-gateway.milestones', ['project_id' => $project->id])
            ->with('success', "Payment milestones saved for {$project->project_code}.");
    }

    public function createMilestoneInvoice(Request $request, ProjectMilestone $milestone, ProjectMilestoneBillingService $billingService)
    {
        $this->authorize('verify', new Payment());

        $invoice = $billingService->ensureInvoiceForMilestone($milestone, $request->user());

        return back()->with('success', "Invoice {$invoice->invoice_number} linked to milestone '{$milestone->title}'.");
    }

    public function destroyMilestone(ProjectMilestone $milestone, ProjectMilestoneBillingService $billingService)
    {
        $this->authorize('update', $milestone->project);

        $title = $milestone->title;
        $billingService->deleteMilestone($milestone);

        return back()->with('success', "Unpaid milestone '{$title}' deleted.");
    }

    public function billingSettings()
    {
        $this->authorize('viewAny', Payment::class);

        $settings = \App\Models\SiteSetting::where('group', 'billing')->pluck('value', 'key');
        return view('admin.finance.gateway.billing-settings', compact('settings'));
    }

    public function updateBillingSettings(Request $request)
    {
        $this->authorize('verify', new Payment());

        $data = $request->validate([
            'company_gstin' => ['nullable', 'string', 'max:30'],
            'bank_account_name' => ['nullable', 'string', 'max:150'],
            'bank_account_number' => ['nullable', 'string', 'max:60'],
            'bank_ifsc' => ['nullable', 'string', 'max:30'],
            'bank_name' => ['nullable', 'string', 'max:120'],
            'bank_branch' => ['nullable', 'string', 'max:120'],
            'upi_id' => ['nullable', 'string', 'max:120'],
            'invoice_special_notes' => ['nullable', 'string', 'max:2000'],
            'invoice_footer_disclaimer' => ['nullable', 'string', 'max:500'],
            'signature_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
        ]);

        if ($request->hasFile('signature_image')) {
            $data['signature_image'] = $request->file('signature_image')->store('uploads/billing', 'public');
        } else {
            unset($data['signature_image']);
        }

        foreach ($data as $key => $val) {
            \App\Models\SiteSetting::updateOrCreate(
                ['group' => 'billing', 'key' => $key],
                ['value' => $val]
            );
        }

        ActivityLog::record('billing_settings_updated', 'finance', 'Updated company invoice, bank & signature settings');

        return back()->with('success', 'Company billing & invoice settings saved.');
    }
}
