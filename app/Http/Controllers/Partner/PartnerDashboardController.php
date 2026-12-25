<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Project;
use Illuminate\Http\Request;

class PartnerDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $partner = $user->channelPartner;

        $customerCount = 0;
        $activeCustomerCount = 0;
        $assignedProjectCount = 0;
        $recentActivities = collect();

        if ($partner) {
            $assignedCustomerIds = $partner->activeCustomers()->pluck('customers.id');
            $customerCount = $assignedCustomerIds->count();
            $activeCustomerCount = $partner->activeCustomers()->where('customers.status', 'active')->count();
            $assignedProjectCount = Project::where(function ($q) use ($partner, $assignedCustomerIds) {
                $q->where('partner_id', $partner->id)
                    ->orWhereIn('customer_id', $assignedCustomerIds);
            })->count();

            if ($assignedCustomerIds->isNotEmpty()) {
                $recentActivities = ActivityLog::where('subject_type', \App\Models\Customer::class)
                    ->whereIn('subject_id', $assignedCustomerIds)
                    ->latest()
                    ->take(8)
                    ->get();
            }
        }

        return view('partner.dashboard', compact(
            'user',
            'partner',
            'customerCount',
            'activeCustomerCount',
            'assignedProjectCount',
            'recentActivities'
        ));
    }
}
