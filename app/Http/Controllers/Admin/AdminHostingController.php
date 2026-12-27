<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\HostingService;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminHostingController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', HostingService::class);

        $query = HostingService::with(['customer:id,customer_code,company_name,contact_name', 'project:id,project_code,title']);

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('service_name', 'like', "%{$search}%")
                    ->orWhere('provider', 'like', "%{$search}%")
                    ->orWhere('server_ip', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($c) => $c->where('company_name', 'like', "%{$search}%")->orWhere('contact_name', 'like', "%{$search}%"));
            });
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($customerId = $request->input('customer_id')) {
            $query->where('customer_id', $customerId);
        }

        $services = $query->orderBy('expiry_date')->paginate(15)->withQueryString();
        $customers = Customer::where('status', 'active')->orderBy('company_name')->get(['id', 'customer_code', 'company_name', 'contact_name']);

        return view('admin.operations.hosting.index', compact('services', 'customers'));
    }

    public function create()
    {
        $this->authorize('create', HostingService::class);
        $customers = Customer::where('status', 'active')->orderBy('company_name')->get(['id', 'customer_code', 'company_name', 'contact_name']);
        $projects = Project::orderBy('title')->get(['id', 'project_code', 'title', 'customer_id']);

        return view('admin.operations.hosting.form', compact('customers', 'projects'));
    }

    public function store(Request $request, \App\Services\Operations\ServiceBillingService $serviceBilling)
    {
        $this->authorize('create', HostingService::class);
        $data = $this->validateHosting($request);

        $hosting = HostingService::create(array_merge($data, [
            'created_by' => $request->user()->id,
        ]));

        $serviceBilling->createInitialBillingForService($hosting, $request->all(), $request->user(), $request->file('manual_proof'));

        ActivityLog::record('hosting_created', 'hosting', "Created hosting service {$hosting->service_name}", $hosting);

        return redirect()->route('admin.hosting.show', $hosting)->with('success', "Hosting service {$hosting->service_name} created.");
    }

    public function show(HostingService $hosting)
    {
        $this->authorize('view', $hosting);
        $hosting->load(['customer', 'project', 'creator']);
        return view('admin.operations.hosting.show', compact('hosting'));
    }

    public function edit(HostingService $hosting)
    {
        $this->authorize('update', $hosting);
        $customers = Customer::where('status', 'active')->orderBy('company_name')->get(['id', 'customer_code', 'company_name', 'contact_name']);
        $projects = Project::orderBy('title')->get(['id', 'project_code', 'title', 'customer_id']);

        return view('admin.operations.hosting.form', compact('hosting', 'customers', 'projects'));
    }

    public function update(Request $request, HostingService $hosting)
    {
        $this->authorize('update', $hosting);
        $data = $this->validateHosting($request);
        $hosting->update($data);

        ActivityLog::record('hosting_updated', 'hosting', "Updated hosting service {$hosting->service_name}", $hosting);

        return redirect()->route('admin.hosting.show', $hosting)->with('success', "Hosting service {$hosting->service_name} updated.");
    }

    public function destroy(HostingService $hosting)
    {
        $this->authorize('delete', $hosting);
        $name = $hosting->service_name;
        $hosting->delete();

        ActivityLog::record('hosting_deleted', 'hosting', "Deleted hosting service {$name}");

        return redirect()->route('admin.hosting.index')->with('success', "Hosting service {$name} deleted.");
    }

    private function validateHosting(Request $request): array
    {
        $validated = $request->validate([
            'customer_id' => ['required', Rule::exists('customers', 'id')],
            'project_id' => ['nullable', Rule::exists('projects', 'id')],
            'service_name' => ['required', 'string', 'max:180'],
            'service_category' => ['required', Rule::in(['hosting', 'vps', 'ssl'])],
            'provider' => ['nullable', 'string', 'max:120'],
            'server_type' => ['required', Rule::in(['shared', 'vps', 'cloud', 'dedicated'])],
            'server_ip' => ['nullable', 'string', 'max:64'],
            'control_panel_url' => ['nullable', 'url', 'max:255'],
            'plan_name' => ['nullable', 'string', 'max:120'],
            'billing_cycle' => ['required', Rule::in(['monthly', 'quarterly', 'half_yearly', 'yearly'])],
            'renewal_price' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', Rule::in(['INR', 'USD'])],
            'start_date' => ['nullable', 'date'],
            'expiry_date' => ['required', 'date'],
            'ssl_expiry_date' => ['nullable', 'date'],
            'auto_renew' => ['nullable', 'boolean'],
            'reminders_enabled' => ['nullable', 'boolean'],
            'status' => ['required', Rule::in(['active', 'expiring_soon', 'expired', 'suspended', 'cancelled'])],
        ]);

        $validated['auto_renew'] = $request->boolean('auto_renew');
        $validated['reminders_enabled'] = $request->boolean('reminders_enabled');

        return $validated;
    }
}
