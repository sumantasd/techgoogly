<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContactMessage;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLeadsController extends Controller
{
    /**
     * Display Leads & Enquiries Manager.
     */
    public function index(Request $request)
    {
        $status = $request->get('status');
        $search = $request->get('search');

        $leadsQuery = Lead::query();

        if ($status) {
            $leadsQuery->where('status', $status);
        }

        if ($search) {
            $leadsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%")
                  ->orWhere('service_interest', 'like', "%{$search}%");
            });
        }

        $leads = $leadsQuery->latest()->paginate(15);
        $totalCount = Lead::count();
        $newCount = Lead::where('status', 'New')->count();
        $inProgressCount = Lead::where('status', 'In Progress')->count();
        $contactMessages = ContactMessage::latest()->take(5)->get();

        return view('admin.leads.index', compact(
            'leads',
            'totalCount',
            'newCount',
            'inProgressCount',
            'contactMessages',
            'status',
            'search'
        ));
    }

    /**
     * Store new Lead (from public website contact or admin modal).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'company' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'service_interest' => 'nullable|string|max:255',
            'message' => 'nullable|string',
            'source' => 'nullable|string|max:100',
        ]);

        $lead = Lead::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'company' => $validated['company'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'service_interest' => $validated['service_interest'] ?? 'General Enquiry',
            'message' => $validated['message'] ?? null,
            'source' => $validated['source'] ?? 'Admin Manual Entry',
            'status' => 'New',
        ]);

        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'Created Lead',
                'module' => 'Leads',
                'description' => "Logged new lead for {$lead->name} ({$lead->email})",
                'ip_address' => $request->ip(),
            ]);
        }

        return back()->with('status', 'New lead enquiry logged successfully!');
    }

    /**
     * Update Lead Status.
     */
    public function updateStatus(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'status' => 'required|in:New,In Progress,Qualified,Closed',
        ]);

        $oldStatus = $lead->status;
        $lead->update(['status' => $validated['status']]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Updated Lead Status',
            'module' => 'Leads',
            'description' => "Updated status for {$lead->name} from '{$oldStatus}' to '{$lead->status}'",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('status', "Lead status updated to '{$lead->status}'.");
    }
}
