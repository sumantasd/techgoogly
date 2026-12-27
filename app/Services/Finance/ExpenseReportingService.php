<?php

namespace App\Services\Finance;

use App\Models\Expense;
use App\Models\RecurringExpense;
use App\Models\VendorBill;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ExpenseReportingService
{
    public function dashboardMetrics(?Carbon $from = null, ?Carbon $to = null): array
    {
        $now = now();
        $monthStart = $now->copy()->startOfMonth()->toDateString();
        $monthEnd = $now->copy()->endOfMonth()->toDateString();
        $yearStart = $now->copy()->startOfYear()->toDateString();
        $yearEnd = $now->copy()->endOfYear()->toDateString();

        $activeStatuses = ['approved', 'partially_paid', 'paid'];

        $totalThisMonth = (float) Expense::whereIn('status', $activeStatuses)
            ->whereBetween('expense_date', [$monthStart, $monthEnd])
            ->sum('total_amount');

        $totalThisYear = (float) Expense::whereIn('status', $activeStatuses)
            ->whereBetween('expense_date', [$yearStart, $yearEnd])
            ->sum('total_amount');

        $pendingApprovalQuery = Expense::where('status', 'submitted');
        $pendingApprovalCount = (clone $pendingApprovalQuery)->count();
        $pendingApprovalAmount = (float) (clone $pendingApprovalQuery)->sum('total_amount');

        $unpaidQuery = Expense::whereIn('status', ['approved', 'partially_paid'])->where('balance_amount', '>', 0);
        $unpaidCount = (clone $unpaidQuery)->count();
        $unpaidAmount = (float) (clone $unpaidQuery)->sum('balance_amount');

        $overdueBillsQuery = VendorBill::whereNotIn('status', ['paid', 'cancelled'])
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', $now->toDateString())
            ->where('balance_amount', '>', 0);
        $overdueBillsCount = (clone $overdueBillsQuery)->count();
        $overdueBillsAmount = (float) (clone $overdueBillsQuery)->sum('balance_amount');

        $activeRecurringCount = RecurringExpense::where('status', 'active')->count();
        $upcomingCommitmentsAmount = (float) RecurringExpense::where('status', 'active')
            ->whereNotNull('next_due_date')
            ->whereBetween('next_due_date', [$now->toDateString(), $now->copy()->addDays(30)->toDateString()])
            ->sum('estimated_amount');

        $rangeQuery = Expense::whereIn('expenses.status', $activeStatuses);
        if ($from) {
            $rangeQuery->whereDate('expenses.expense_date', '>=', $from->toDateString());
        }
        if ($to) {
            $rangeQuery->whereDate('expenses.expense_date', '<=', $to->toDateString());
        }

        $categoryBreakdown = (clone $rangeQuery)
            ->leftJoin('expense_categories', 'expenses.expense_category_id', '=', 'expense_categories.id')
            ->selectRaw("COALESCE(expense_categories.name, 'Uncategorized') as category_name, COUNT(expenses.id) as item_count, SUM(expenses.total_amount) as total_sum")
            ->groupBy('category_name')
            ->orderByDesc('total_sum')
            ->get();

        $vendorBreakdown = (clone $rangeQuery)
            ->leftJoin('vendors', 'expenses.vendor_id', '=', 'vendors.id')
            ->selectRaw("COALESCE(vendors.vendor_name, 'Direct / Unassigned') as vendor_name, COUNT(expenses.id) as item_count, SUM(expenses.total_amount) as total_sum")
            ->groupBy('vendor_name')
            ->orderByDesc('total_sum')
            ->limit(10)
            ->get();

        $monthlyTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = $now->copy()->subMonths($i);
            $mStart = $m->copy()->startOfMonth()->toDateString();
            $mEnd = $m->copy()->endOfMonth()->toDateString();
            $sum = (float) Expense::whereIn('status', $activeStatuses)
                ->whereBetween('expense_date', [$mStart, $mEnd])
                ->sum('total_amount');
            $monthlyTrend[] = [
                'label' => $m->format('M Y'),
                'amount' => round($sum, 2),
            ];
        }

        return [
            'total_this_month' => round($totalThisMonth, 2),
            'total_this_year' => round($totalThisYear, 2),
            'pending_approval_count' => $pendingApprovalCount,
            'pending_approval_amount' => round($pendingApprovalAmount, 2),
            'unpaid_count' => $unpaidCount,
            'unpaid_amount' => round($unpaidAmount, 2),
            'overdue_bills_count' => $overdueBillsCount,
            'overdue_bills_amount' => round($overdueBillsAmount, 2),
            'active_recurring_count' => $activeRecurringCount,
            'upcoming_commitments_amount' => round($upcomingCommitmentsAmount, 2),
            'category_breakdown' => $categoryBreakdown,
            'vendor_breakdown' => $vendorBreakdown,
            'monthly_trend' => $monthlyTrend,
        ];
    }
}
