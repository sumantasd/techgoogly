<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ApiIntegration;
use App\Models\Customer;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminIntegrationController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', ApiIntegration::class);

        $query = ApiIntegration::with(['customer:id,customer_code,company_name,contact_name', 'project:id,project_code,title']);

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('integration_name', 'like', "%{$search}%")
                    ->orWhere('provider', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($c) => $c->where('company_name', 'like', "%{$search}%")->orWhere('contact_name', 'like', "%{$search}%"));
            });
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($customerId = $request->input('customer_id')) {
            $query->where('customer_id', $customerId);
        }

        $integrations = $query->latest('id')->paginate(15)->withQueryString();
        $customers = Customer::where('status', 'active')->orderBy('company_name')->get(['id', 'customer_code', 'company_name', 'contact_name']);

        return view('admin.operations.integrations.index', compact('integrations', 'customers'));
    }

    public function create()
    {
        $this->authorize('create', ApiIntegration::class);
        $customers = Customer::where('status', 'active')->orderBy('company_name')->get(['id', 'customer_code', 'company_name', 'contact_name']);
        $projects = Project::orderBy('title')->get(['id', 'project_code', 'title', 'customer_id']);

        return view('admin.operations.integrations.form', compact('customers', 'projects'));
    }

    public function store(Request $request, \App\Services\Operations\ServiceBillingService $serviceBilling)
    {
        $this->authorize('create', ApiIntegration::class);
        $data = $this->validateIntegration($request);

        $integration = ApiIntegration::create(array_merge($data, [
            'created_by' => $request->user()->id,
        ]));

        $serviceBilling->createInitialBillingForService($integration, $request->all(), $request->user(), $request->file('manual_proof'));

        ActivityLog::record('integration_created', 'integrations', "Created integration {$integration->integration_name}", $integration);

        return redirect()->route('admin.integrations.show', $integration)->with('success', "Integration {$integration->integration_name} created.");
    }

    public function show(ApiIntegration $integration)
    {
        $this->authorize('view', $integration);
        $integration->load(['customer', 'project', 'creator']);
        return view('admin.operations.integrations.show', compact('integration'));
    }

    public function edit(ApiIntegration $integration)
    {
        $this->authorize('update', $integration);
        $customers = Customer::where('status', 'active')->orderBy('company_name')->get(['id', 'customer_code', 'company_name', 'contact_name']);
        $projects = Project::orderBy('title')->get(['id', 'project_code', 'title', 'customer_id']);

        return view('admin.operations.integrations.form', compact('integration', 'customers', 'projects'));
    }

    public function update(Request $request, ApiIntegration $integration)
    {
        $this->authorize('update', $integration);
        $data = $this->validateIntegration($request, $integration);
        $integration->update($data);

        ActivityLog::record('integration_updated', 'integrations', "Updated integration {$integration->integration_name}", $integration);

        return redirect()->route('admin.integrations.show', $integration)->with('success', "Integration {$integration->integration_name} updated.");
    }

    public function destroy(ApiIntegration $integration)
    {
        $this->authorize('delete', $integration);
        $name = $integration->integration_name;
        $integration->delete();

        ActivityLog::record('integration_deleted', 'integrations', "Deleted integration {$name}");

        return redirect()->route('admin.integrations.index')->with('success', "Integration {$name} deleted.");
    }

    private function validateIntegration(Request $request, ?ApiIntegration $existing = null): array
    {
        $validated = $request->validate([
            'customer_id' => ['required', Rule::exists('customers', 'id')],
            'project_id' => ['nullable', Rule::exists('projects', 'id')],
            'integration_name' => ['required', 'string', 'max:180'],
            'service_category' => ['required', Rule::in(['sms_gateway', 'whatsapp_api', 'email_service', 'software_license', 'other'])],
            'provider' => ['nullable', 'string', 'max:120'],
            'environment' => ['required', Rule::in(['sandbox', 'production'])],
            'endpoint_url' => ['nullable', 'url', 'max:255'],
            'api_key' => ['nullable', 'string', 'max:1000'],
            'api_secret' => ['nullable', 'string', 'max:1000'],
            'billing_cycle' => ['required', Rule::in(['monthly', 'quarterly', 'half_yearly', 'yearly'])],
            'usage_limit' => ['nullable', 'string', 'max:120'],
            'renewal_price' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', Rule::in(['INR', 'USD'])],
            'expiry_date' => ['nullable', 'date'],
            'reminders_enabled' => ['nullable', 'boolean'],
            'status' => ['required', Rule::in(['active', 'expiring_soon', 'expired', 'paused', 'cancelled'])],
        ]);

        $apiKey = trim((string) ($validated['api_key'] ?? ''));
        $apiSecret = trim((string) ($validated['api_secret'] ?? ''));
        unset($validated['api_key'], $validated['api_secret']);

        if ($apiKey !== '' || $apiSecret !== '') {
            $creds = $existing?->encrypted_credentials ?? [];
            if ($apiKey !== '') {
                $creds['api_key'] = $apiKey;
                $validated['credential_hint'] = mb_substr($apiKey, -4);
            }
            if ($apiSecret !== '') {
                $creds['api_secret'] = $apiSecret;
                if (empty($validated['credential_hint']) && empty($existing?->credential_hint)) {
                    $validated['credential_hint'] = mb_substr($apiSecret, -4);
                }
            }
            $validated['encrypted_credentials'] = $creds;
        }

        $validated['reminders_enabled'] = $request->boolean('reminders_enabled');

        return $validated;
    }
}
