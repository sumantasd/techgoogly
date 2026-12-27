<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Quotation;
use App\Models\ServiceRenewal;
use Illuminate\Http\Request;

class ClientDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $customer = $user->customer;

        $projects = collect();
        $recentUpdates = collect();
        $recentQuotations = collect();
        $recentInvoices = collect();
        $recentPayments = collect();
        $dueInvoices = collect();
        $upcomingRenewals = collect();

        $stats = [
            'total_projects' => 0,
            'active_projects' => 0,
            'completed_projects' => 0,
            'pending_quotations' => 0,
            'unpaid_invoices' => 0,
            'total_payments' => 0.0,
            'outstanding_balance' => 0.0,
            'upcoming_renewals' => 0,
            'currency' => 'INR',
        ];

        if ($customer) {
            $allProjects = $customer->projects()->with('service:id,title')->latest('id')->get();
            $projects = $allProjects->take(4);

            $recentUpdates = ActivityLog::where(function ($q) use ($customer, $user) {
                $q->where(function ($sub) use ($customer) {
                    $sub->where('subject_type', $customer->getMorphClass())
                        ->where('subject_id', $customer->id);
                })->orWhere('user_id', $user->id);
            })->latest()->take(6)->get();

            $recentQuotations = Quotation::where('customer_id', $customer->id)
                ->where('status', '!=', 'draft')
                ->latest('id')
                ->take(4)
                ->get();

            $recentInvoices = Invoice::with('project:id,project_code,title')
                ->where('customer_id', $customer->id)
                ->where('status', '!=', 'draft')
                ->latest('id')
                ->take(5)
                ->get();

            $recentPayments = Payment::with('invoice:id,invoice_number')
                ->where('customer_id', $customer->id)
                ->latest('id')
                ->take(5)
                ->get();

            $dueInvoices = Invoice::with('project:id,title')
                ->where('customer_id', $customer->id)
                ->where('status', '!=', 'draft')
                ->whereNotIn('status', ['paid', 'cancelled'])
                ->where('balance_due', '>', 0)
                ->orderBy('due_date')
                ->take(5)
                ->get();

            $upcomingRenewals = ServiceRenewal::where('customer_id', $customer->id)
                ->whereNotIn('status', ['cancelled', 'waived', 'renewed'])
                ->where('payment_status', '!=', 'paid')
                ->orderBy('due_date')
                ->take(4)
                ->get();

            $stats = [
                'total_projects' => $allProjects->count(),
                'active_projects' => $allProjects->whereIn('status', ['active', 'in_progress', 'planning', 'review'])->count(),
                'completed_projects' => $allProjects->where('status', 'completed')->count(),
                'pending_quotations' => Quotation::where('customer_id', $customer->id)->whereIn('status', ['sent', 'viewed', 'pending_approval'])->count(),
                'unpaid_invoices' => Invoice::where('customer_id', $customer->id)->whereNotIn('status', ['draft', 'paid', 'cancelled'])->where('balance_due', '>', 0)->count(),
                'total_payments' => (float) Payment::where('customer_id', $customer->id)->where('status', 'verified')->sum('amount'),
                'outstanding_balance' => (float) Invoice::where('customer_id', $customer->id)->whereNotIn('status', ['draft', 'paid', 'cancelled'])->sum('balance_due'),
                'upcoming_renewals' => ServiceRenewal::where('customer_id', $customer->id)->whereNotIn('status', ['cancelled', 'waived', 'renewed'])->where('payment_status', '!=', 'paid')->count(),
                'currency' => $recentInvoices->first()?->currency ?? $recentQuotations->first()?->currency ?? 'INR',
            ];
        }

        return view('client.dashboard', compact(
            'user',
            'customer',
            'projects',
            'recentUpdates',
            'recentQuotations',
            'recentInvoices',
            'recentPayments',
            'dueInvoices',
            'upcomingRenewals',
            'stats'
        ));
    }
}
