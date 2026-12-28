<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\PartnerCommission;
use App\Models\Project;
use App\Models\ServiceRenewal;
use App\Services\Operations\RenewalLifecycleService;
use Illuminate\Http\Request;

class PartnerDashboardController extends Controller
{
    public function index(Request $request, RenewalLifecycleService $lifecycle)
    {
        $user = $request->user();
        $partner = $user->channelPartner;

        $stats = [
            'total_customers' => 0,
            'active_customers' => 0,
            'pending_approvals' => 0,
            'total_projects' => 0,
            'active_projects' => 0,
            'upcoming_renewals' => 0,
            'overdue_renewals' => 0,
            'pending_commission' => 0.0,
            'approved_commission' => 0.0,
            'paid_commission' => 0.0,
        ];

        $recentActivities = collect();
        $recentProjects = collect();
        $renewalAlerts = collect();
        $scheduledRenewals = collect();
        $recentCommissions = collect();

        if ($partner) {
            $assignedCustomerIds = $partner->activeCustomers()->pluck('customers.id');

            $stats['total_customers'] = $assignedCustomerIds->count();
            $stats['active_customers'] = $partner->activeCustomers()->where('customers.status', 'active')->count();
            $stats['pending_approvals'] = $partner->activeCustomers()->where('customers.approval_status', 'pending_approval')->count();

            $projectQuery = Project::with('customer:id,company_name,contact_name')
                ->where(function ($q) use ($partner, $assignedCustomerIds) {
                    $q->where('partner_id', $partner->id);
                    if ($assignedCustomerIds->isNotEmpty()) {
                        $q->orWhereIn('customer_id', $assignedCustomerIds);
                    }
                });

            $stats['total_projects'] = (clone $projectQuery)->count();
            $stats['active_projects'] = (clone $projectQuery)->whereIn('status', ['planning', 'in_progress', 'review'])->count();
            $recentProjects = (clone $projectQuery)->latest('id')->take(5)->get();

            if ($assignedCustomerIds->isNotEmpty()) {
                $today = now(config('app.timezone'))->startOfDay();

                $openRenewals = ServiceRenewal::with([
                    'customer:id,company_name,contact_name',
                    'invoice:id,invoice_number,status,paid_amount,balance_due',
                    'invoice.gatewayTransactions',
                    'renewable',
                ])
                    ->whereIn('customer_id', $assignedCustomerIds)
                    ->whereNotIn('payment_status', ['paid', 'cancelled'])
                    ->where('status', '!=', 'renewed')
                    ->orderBy('due_date')
                    ->get();

                $eligibleItems = collect();
                $scheduledItems = collect();

                foreach ($openRenewals as $ren) {
                    $elig = $ren->renewable
                        ? $lifecycle->renewalEligibility($ren->renewable)
                        : ['is_eligible' => true, 'renewal_available_from' => null, 'days_until_window' => 0, 'is_expired' => false];

                    $inv = $ren->invoice;
                    if ($inv && ($inv->status === 'paid' || (float) $inv->balance_due <= 0)) {
                        continue;
                    }

                    $activePendingTxn = $inv?->gatewayTransactions->first(
                        fn ($t) => $t->status === 'pending' && $t->gateway_order_id && (!$t->expires_at || $t->expires_at->isFuture())
                    );

                    $item = [
                        'renewal' => $ren,
                        'invoice' => $inv,
                        'eligibility' => $elig,
                        'pending_txn' => $activePendingTxn,
                        'payable_amount' => $inv ? (float) $inv->balance_due : (float) $ren->amount,
                        'is_overdue' => $ren->due_date && $ren->due_date->copy()->startOfDay()->lt($today),
                    ];

                    if (!empty($elig['is_eligible'])) {
                        $eligibleItems->push($item);
                    } else {
                        $scheduledItems->push($item);
                    }
                }

                $stats['upcoming_renewals'] = $eligibleItems->where('is_overdue', false)->count();
                $stats['overdue_renewals'] = $eligibleItems->where('is_overdue', true)->count();

                $renewalAlerts = $eligibleItems->take(6)->values();
                $scheduledRenewals = $scheduledItems->take(6)->values();

                $recentActivities = ActivityLog::where('subject_type', \App\Models\Customer::class)
                    ->whereIn('subject_id', $assignedCustomerIds)
                    ->latest()
                    ->take(6)
                    ->get()
                    ->map(function (ActivityLog $log) {
                        $log->partner_label = $this->formatPartnerActivityMessage($log);
                        return $log;
                    });
            }

            $stats['pending_commission'] = (float) PartnerCommission::where('partner_id', $partner->id)->where('status', 'pending')->sum('commission_amount');
            $stats['approved_commission'] = (float) PartnerCommission::where('partner_id', $partner->id)->where('status', 'approved')->sum('balance_amount');
            $stats['paid_commission'] = (float) PartnerCommission::where('partner_id', $partner->id)->whereIn('status', ['approved', 'paid'])->sum('paid_amount');

            $recentCommissions = PartnerCommission::with('customer:id,company_name,contact_name')
                ->where('partner_id', $partner->id)
                ->latest('id')
                ->take(5)
                ->get();
        }

        return view('partner.dashboard', compact(
            'user',
            'partner',
            'stats',
            'recentActivities',
            'recentProjects',
            'renewalAlerts',
            'scheduledRenewals',
            'recentCommissions'
        ));
    }

    private function formatPartnerActivityMessage(ActivityLog $log): string
    {
        $action = strtolower((string) $log->action);
        $desc = (string) $log->description;

        return match (true) {
            str_contains($action, 'partner') || str_contains(strtolower($desc), 'assigned partner') => 'Customer assignment updated',
            str_contains($action, 'created') || str_contains(strtolower($desc), 'registered') => 'New customer registered',
            str_contains($action, 'approved') => 'Customer account approved',
            str_contains($action, 'updated') => 'Customer profile updated',
            default => preg_replace('/\s*#\d+|\s*\([^)]*\)/', '', $desc) ?: 'Customer activity recorded',
        };
    }
}
