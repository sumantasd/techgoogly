<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ClientDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $customer = $user->customer;

        $projects = collect();
        $recentUpdates = collect();

        if ($customer) {
            $projects = $customer->projects()->with('service')->latest('id')->get();
            $recentUpdates = ActivityLog::where(function ($q) use ($customer, $user) {
                $q->where(function ($sub) use ($customer) {
                    $sub->where('subject_type', $customer->getMorphClass())
                        ->where('subject_id', $customer->id);
                })->orWhere('user_id', $user->id);
            })->latest()->take(8)->get();
        }

        return view('client.dashboard', compact('user', 'customer', 'projects', 'recentUpdates'));
    }
}
