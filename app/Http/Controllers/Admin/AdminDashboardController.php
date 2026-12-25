<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ChannelPartner;
use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\Lead;
use App\Models\StaffProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    /**
     * Display the Admin Production Dashboard.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Date Range Filter Logic
        $range = $request->get('range', '30_days');
        $queryDate = match($range) {
            'today' => now()->startOfDay(),
            'yesterday' => now()->subDay()->startOfDay(),
            '7_days' => now()->subDays(7),
            'this_month' => now()->startOfMonth(),
            'last_month' => now()->subMonth()->startOfMonth(),
            default => now()->subDays(30),
        };

        // Real Database KPI Metrics (Phase 3 Business Foundation + Website)
        $totalCustomers = Customer::count();
        $activeCustomers = Customer::where('status', 'active')->count();
        $totalPartners = ChannelPartner::count();
        $activePartners = ChannelPartner::where('status', 'active')->count();
        $totalStaff = StaffProfile::count();
        $pendingApprovals = Customer::where('approval_status', 'pending_approval')->count()
            + ChannelPartner::where('verification_status', 'pending')->count();

        $totalLeads = Lead::count();
        $newLeads = Lead::where('created_at', '>=', $queryDate)->count();
        $totalProjects = \App\Models\Project::count();
        $activeServices = \App\Models\Service::count();
        $blogPostsCount = \App\Models\BlogPost::where('status', 'published')->count();
        $websitePagesCount = \App\Models\Page::count();
        $totalMessages = ContactMessage::count();
        $unreadMessages = ContactMessage::where('status', 'Unread')->count();

        // Recent Records
        $recentLeads = Lead::where('created_at', '>=', $queryDate)
                            ->latest()
                            ->take(5)
                            ->get();

        $recentMessages = ContactMessage::latest()->take(5)->get();

        $activityLogs = ActivityLog::with('user')
                                   ->latest()
                                   ->take(10)
                                   ->get();

        // Real System Health Checks
        $health = [
            'database' => $this->checkDatabaseHealth(),
            'cache' => $this->checkCacheHealth(),
            'storage' => $this->checkStorageHealth(),
            'ai_agent' => file_exists(resource_path('views/components/tg-ai-widget.blade.php')),
        ];

        return view('admin.dashboard', compact(
            'user',
            'range',
            'totalCustomers',
            'activeCustomers',
            'totalPartners',
            'activePartners',
            'totalStaff',
            'pendingApprovals',
            'totalLeads',
            'newLeads',
            'totalProjects',
            'activeServices',
            'blogPostsCount',
            'websitePagesCount',
            'totalMessages',
            'unreadMessages',
            'recentLeads',
            'recentMessages',
            'activityLogs',
            'health'
        ));
    }

    private function checkDatabaseHealth(): bool
    {
        try {
            DB::connection()->getPdo();
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function checkCacheHealth(): bool
    {
        try {
            Cache::put('admin_health_check', true, 10);
            return Cache::get('admin_health_check', false);
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function checkStorageHealth(): bool
    {
        try {
            return is_writable(storage_path('framework/views'));
        } catch (\Throwable $e) {
            return false;
        }
    }
}
