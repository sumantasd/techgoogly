<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContactMessage;
use App\Models\Lead;
use App\Models\Service;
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
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%")
                  ->orWhere('service_interest', 'like', "%{$search}%");
            });
        }

        $leads = $leadsQuery->latest()->paginate(15);
        $totalCount = Lead::count();
        $newCount = Lead::where('status', 'New')->count();
        $inProgressCount = Lead::where('status', 'In Progress')->count();
        $contactMessages = ContactMessage::latest()->take(5)->get();

        $canonicalGroups = [
            'Development' => [
                'website-development' => 'Website Development',
                'mobile-app-development' => 'Mobile App Development',
                'custom-software-engineering' => 'Custom Software Engineering',
                'saas-platform-development' => 'SaaS Platform Development',
                'api-backend-development' => 'API & Backend Development',
            ],
            'AI & Automation' => [
                'ai-development' => 'AI Development',
                'autonomous-ai-agents' => 'Autonomous AI Agents',
                'rag-knowledge-systems' => 'RAG & Knowledge Systems',
                'ai-chatbots' => 'AI Chatbots',
                'workflow-automation' => 'Workflow Automation',
            ],
            'Business Systems' => [
                'crm-development' => 'CRM Development',
                'erp-development' => 'ERP Development',
                'business-management-software' => 'Business Management Software',
                'finance-accounting-systems' => 'Finance & Accounting Systems',
                'inventory-pos-systems' => 'Inventory & POS Systems',
            ],
            'Design & Growth' => [
                'ui-ux-design' => 'UI/UX Design',
                'product-design' => 'Product Design',
                'digital-marketing' => 'Digital Marketing',
                'technical-seo' => 'Technical SEO',
                'brand-growth-strategy' => 'Brand & Growth Strategy',
            ],
        ];

        $allSlugs = collect($canonicalGroups)->flatMap(fn ($items) => array_keys($items))->all();
        $dbServices = Service::with('category')
            ->where('status', 'published')
            ->whereIn('slug', $allSlugs)
            ->get()
            ->keyBy('slug');

        $serviceGroups = [];
        $serviceCategoryMap = [];
        foreach ($canonicalGroups as $categoryName => $slugMap) {
            $options = [];
            foreach ($slugMap as $slug => $fallbackTitle) {
                $dbSrv = $dbServices->get($slug);
                $title = $dbSrv ? $dbSrv->title : $fallbackTitle;
                $resolvedCategory = $dbSrv?->category?->name ?: $categoryName;
                $options[] = ['title' => $title, 'slug' => $slug];
                $serviceCategoryMap[$title] = $resolvedCategory;
            }
            $serviceGroups[] = [
                'category' => $categoryName,
                'services' => $options,
            ];
        }

        return view('admin.leads.index', compact(
            'leads',
            'totalCount',
            'newCount',
            'inProgressCount',
            'contactMessages',
            'serviceGroups',
            'serviceCategoryMap',
            'status',
            'search'
        ));
    }

    /**
     * Validate and normalize lead payload for create and update.
     */
    private function validateLeadPayload(Request $request): array
    {
        $request->merge([
            'name' => trim((string) $request->input('name', '')),
            'phone' => trim((string) $request->input('phone', '')),
            'email' => $request->filled('email') ? trim((string) $request->input('email')) : null,
            'company' => $request->filled('company') ? trim((string) $request->input('company')) : null,
            'service_interest' => $request->filled('service_interest') ? trim((string) $request->input('service_interest')) : null,
            'message' => $request->filled('message') ? trim((string) $request->input('message')) : null,
        ]);

        return $request->validate([
            'name' => 'required|string|max:255',
            'phone' => ['required', 'string', 'regex:/^(?:\+91[\s\-]?)?[6-9]\d{9}$/'],
            'email' => 'nullable|email|max:255',
            'company' => 'nullable|string|max:255',
            'service_interest' => 'nullable|string|max:255',
            'message' => 'nullable|string',
            'source' => 'nullable|string|max:100',
        ], [
            'name.required' => 'Prospect Name is required.',
            'phone.required' => 'Mobile Number is required.',
            'phone.regex' => 'Enter a valid 10-digit Indian mobile number (optional +91 prefix).',
        ]);
    }

    /**
     * Store new Lead (from public website contact or admin modal).
     */
    public function store(Request $request)
    {
        $validated = $this->validateLeadPayload($request);

        $lead = Lead::create([
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'company' => $validated['company'] ?? null,
            'phone' => $validated['phone'],
            'service_interest' => !empty($validated['service_interest']) ? $validated['service_interest'] : null,
            'message' => $validated['message'] ?? null,
            'source' => $validated['source'] ?? 'Admin Manual Entry',
            'status' => 'New',
        ]);

        if (Auth::check()) {
            $contactSummary = $lead->phone . ($lead->email ? " / {$lead->email}" : '');
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'Created Lead',
                'module' => 'Leads',
                'description' => "Logged new lead for {$lead->name} ({$contactSummary})",
                'ip_address' => $request->ip(),
            ]);
        }

        return back()->with('status', 'New lead enquiry logged successfully!');
    }

    /**
     * Update an existing Lead's details.
     */
    public function update(Request $request, Lead $lead)
    {
        $validated = $this->validateLeadPayload($request);

        $lead->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'company' => $validated['company'] ?? null,
            'service_interest' => !empty($validated['service_interest']) ? $validated['service_interest'] : null,
            'message' => $validated['message'] ?? null,
        ]);

        if (Auth::check()) {
            $contactSummary = $lead->phone . ($lead->email ? " / {$lead->email}" : '');
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'Updated Lead',
                'module' => 'Leads',
                'description' => "Updated lead details for {$lead->name} ({$contactSummary})",
                'ip_address' => $request->ip(),
            ]);
        }

        return back()->with('status', "Lead details updated for {$lead->name}.");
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
