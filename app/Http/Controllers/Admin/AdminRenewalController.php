<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\RenewalReminderLog;
use App\Models\RenewalReminderSetting;
use App\Models\ServiceRenewal;
use App\Services\Operations\RenewalBillingService;
use App\Services\Operations\RenewalLifecycleService;
use Illuminate\Http\Request;

class AdminRenewalController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', ServiceRenewal::class);

        $tab = $request->input('tab', 'upcoming');
        $today = now()->toDateString();

        $query = ServiceRenewal::with(['customer:id,customer_code,company_name,contact_name', 'project:id,project_code,title', 'renewable', 'invoice:id,invoice_number,status,balance_due']);

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('renewal_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($c) => $c->where('company_name', 'like', "%{$search}%")->orWhere('contact_name', 'like', "%{$search}%"));
            });
        }
        if ($customerId = $request->input('customer_id')) {
            $query->where('customer_id', $customerId);
        }

        match ($tab) {
            'due_today' => $query->whereDate('due_date', $today)->whereNotIn('payment_status', ['paid', 'waived', 'cancelled']),
            'overdue' => $query->whereDate('due_date', '<', $today)->whereNotIn('payment_status', ['paid', 'waived', 'cancelled']),
            'paid' => $query->where('payment_status', 'paid'),
            'renewed' => $query->where('status', 'renewed'),
            'cancelled' => $query->whereIn('status', ['cancelled', 'waived']),
            default => $query->whereDate('due_date', '>', $today)->whereNotIn('payment_status', ['paid', 'waived', 'cancelled']),
        };

        $renewals = $query->orderBy('due_date')->paginate(15)->withQueryString();
        $customers = Customer::where('status', 'active')->orderBy('company_name')->get(['id', 'customer_code', 'company_name', 'contact_name']);

        $counts = [
            'upcoming' => ServiceRenewal::whereDate('due_date', '>', $today)->whereNotIn('payment_status', ['paid', 'waived', 'cancelled'])->count(),
            'due_today' => ServiceRenewal::whereDate('due_date', $today)->whereNotIn('payment_status', ['paid', 'waived', 'cancelled'])->count(),
            'overdue' => ServiceRenewal::whereDate('due_date', '<', $today)->whereNotIn('payment_status', ['paid', 'waived', 'cancelled'])->count(),
            'paid' => ServiceRenewal::where('payment_status', 'paid')->count(),
            'renewed' => ServiceRenewal::where('status', 'renewed')->count(),
            'cancelled' => ServiceRenewal::whereIn('status', ['cancelled', 'waived'])->count(),
        ];

        $recentReminders = RenewalReminderLog::with(['customer:id,company_name,contact_name', 'serviceRenewal:id,renewal_number', 'emailLog:id,status,attempts'])
            ->latest('id')
            ->take(10)
            ->get();

        return view('admin.operations.renewals.index', compact('renewals', 'customers', 'tab', 'counts', 'recentReminders'));
    }

    public function show(ServiceRenewal $renewal)
    {
        $this->authorize('view', $renewal);
        $renewal->load(['customer', 'project', 'renewable', 'invoice', 'reminderLogs.emailLog']);

        return view('admin.operations.renewals.show', compact('renewal'));
    }

    public function sync(RenewalLifecycleService $lifecycle)
    {
        $this->authorize('create', ServiceRenewal::class);
        $count = $lifecycle->syncUpcomingRenewals();

        return back()->with('success', "Synced {$count} upcoming renewal / billing period(s).");
    }

    public function generateInvoice(ServiceRenewal $renewal, RenewalBillingService $billing, Request $request)
    {
        $this->authorize('update', $renewal);
        $invoice = $billing->generateInvoiceForRenewal($renewal, $request->user());

        return back()->with('success', "Invoice {$invoice->invoice_number} linked to {$renewal->renewal_number}.");
    }

    public function markRenewed(ServiceRenewal $renewal, RenewalLifecycleService $lifecycle)
    {
        $this->authorize('update', $renewal);
        $lifecycle->markRenewed($renewal);
        ActivityLog::record('renewal_marked_renewed', 'renewals', "Marked renewal {$renewal->renewal_number} as renewed", $renewal);

        return back()->with('success', "{$renewal->renewal_number} marked as renewed and reminders stopped.");
    }

    public function waive(ServiceRenewal $renewal, RenewalLifecycleService $lifecycle)
    {
        $this->authorize('update', $renewal);
        $lifecycle->waive($renewal);
        ActivityLog::record('renewal_waived', 'renewals', "Waived renewal {$renewal->renewal_number}", $renewal);

        return back()->with('success', "{$renewal->renewal_number} waived and reminders stopped.");
    }

    public function cancel(ServiceRenewal $renewal, RenewalLifecycleService $lifecycle)
    {
        $this->authorize('update', $renewal);
        $lifecycle->cancel($renewal);
        ActivityLog::record('renewal_cancelled', 'renewals', "Cancelled renewal {$renewal->renewal_number}", $renewal);

        return back()->with('success', "{$renewal->renewal_number} cancelled and reminders stopped.");
    }

    public function settings()
    {
        $this->authorize('manage', ServiceRenewal::class);
        $settings = RenewalReminderSetting::current();

        return view('admin.operations.renewals.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $this->authorize('manage', ServiceRenewal::class);

        $data = $request->validate([
            'before_intervals_text' => ['required', 'string', 'max:120'],
            'after_intervals_text' => ['required', 'string', 'max:120'],
            'recurring_overdue_every_days' => ['required', 'integer', 'min:1', 'max:90'],
            'enabled_service_types' => ['nullable', 'array'],
        ]);

        $parseInts = fn (string $txt) => collect(explode(',', $txt))
            ->map(fn ($v) => (int) trim($v))
            ->filter(fn ($v) => $v >= 0 && $v <= 365)
            ->unique()
            ->sortDesc()
            ->values()
            ->all();

        $allTypes = [
            'domain', 'hosting', 'ssl', 'maintenance_monthly', 'maintenance_quarterly',
            'maintenance_half_yearly', 'amc_yearly', 'sms_gateway', 'whatsapp_api',
            'email_service', 'software_license', 'other',
        ];
        $submittedTypes = $request->input('enabled_service_types', []);
        $typeMap = [];
        foreach ($allTypes as $t) {
            $typeMap[$t] = in_array($t, $submittedTypes, true);
        }

        $settings = RenewalReminderSetting::current();
        $settings->update([
            'enabled' => $request->boolean('enabled'),
            'before_intervals' => $parseInts($data['before_intervals_text']) ?: [30, 15, 7, 3, 0],
            'after_intervals' => collect($parseInts($data['after_intervals_text']))->filter(fn ($v) => $v > 0)->sort()->values()->all() ?: [1, 3, 7],
            'recurring_overdue_every_days' => $data['recurring_overdue_every_days'],
            'enabled_service_types' => $typeMap,
            'auto_create_maintenance_invoice' => $request->boolean('auto_create_maintenance_invoice'),
            'updated_by' => $request->user()->id,
        ]);

        ActivityLog::record('renewal_settings_updated', 'renewals', 'Updated renewal reminder and recurring billing settings');

        return back()->with('success', 'Renewal reminder and recurring billing settings updated.');
    }
}
