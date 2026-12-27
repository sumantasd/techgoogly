<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\Domain;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminDomainController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Domain::class);

        $query = Domain::with(['customer:id,customer_code,company_name,contact_name', 'project:id,project_code,title']);

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('domain_name', 'like', "%{$search}%")
                    ->orWhere('registrar', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($c) => $c->where('company_name', 'like', "%{$search}%")->orWhere('contact_name', 'like', "%{$search}%"));
            });
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($customerId = $request->input('customer_id')) {
            $query->where('customer_id', $customerId);
        }

        $domains = $query->orderBy('expiry_date')->paginate(15)->withQueryString();
        $customers = Customer::where('status', 'active')->orderBy('company_name')->get(['id', 'customer_code', 'company_name', 'contact_name']);

        return view('admin.operations.domains.index', compact('domains', 'customers'));
    }

    public function create()
    {
        $this->authorize('create', Domain::class);
        $customers = Customer::where('status', 'active')->orderBy('company_name')->get(['id', 'customer_code', 'company_name', 'contact_name']);
        $projects = Project::orderBy('title')->get(['id', 'project_code', 'title', 'customer_id']);

        return view('admin.operations.domains.form', compact('customers', 'projects'));
    }

    public function store(Request $request, \App\Services\Operations\ServiceBillingService $serviceBilling)
    {
        $this->authorize('create', Domain::class);
        $data = $this->validateDomain($request);

        $domain = Domain::create(array_merge($data, [
            'created_by' => $request->user()->id,
        ]));

        $serviceBilling->createInitialBillingForService($domain, $request->all(), $request->user(), $request->file('manual_proof'));

        ActivityLog::record('domain_created', 'domains', "Created domain {$domain->domain_name}", $domain);

        return redirect()->route('admin.domains.show', $domain)->with('success', "Domain {$domain->domain_name} created.");
    }

    public function show(Domain $domain)
    {
        $this->authorize('view', $domain);
        $domain->load(['customer', 'project', 'creator']);
        return view('admin.operations.domains.show', compact('domain'));
    }

    public function edit(Domain $domain)
    {
        $this->authorize('update', $domain);
        $customers = Customer::where('status', 'active')->orderBy('company_name')->get(['id', 'customer_code', 'company_name', 'contact_name']);
        $projects = Project::orderBy('title')->get(['id', 'project_code', 'title', 'customer_id']);

        return view('admin.operations.domains.form', compact('domain', 'customers', 'projects'));
    }

    public function update(Request $request, Domain $domain)
    {
        $this->authorize('update', $domain);
        $data = $this->validateDomain($request);
        $domain->update($data);

        ActivityLog::record('domain_updated', 'domains', "Updated domain {$domain->domain_name}", $domain);

        return redirect()->route('admin.domains.show', $domain)->with('success', "Domain {$domain->domain_name} updated.");
    }

    public function destroy(Domain $domain)
    {
        $this->authorize('delete', $domain);
        $name = $domain->domain_name;
        $domain->delete();

        ActivityLog::record('domain_deleted', 'domains', "Deleted domain {$name}");

        return redirect()->route('admin.domains.index')->with('success', "Domain {$name} deleted.");
    }

    private function validateDomain(Request $request): array
    {
        $validated = $request->validate([
            'customer_id' => ['required', Rule::exists('customers', 'id')],
            'project_id' => ['nullable', Rule::exists('projects', 'id')],
            'domain_name' => ['required', 'string', 'max:190'],
            'registrar' => ['nullable', 'string', 'max:120'],
            'registered_at' => ['nullable', 'date'],
            'expiry_date' => ['required', 'date'],
            'auto_renew' => ['nullable', 'boolean'],
            'billing_cycle' => ['required', Rule::in(['yearly', 'biennial'])],
            'renewal_price' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', Rule::in(['INR', 'USD'])],
            'nameservers_text' => ['nullable', 'string', 'max:1000'],
            'dns_notes' => ['nullable', 'string', 'max:2000'],
            'reminders_enabled' => ['nullable', 'boolean'],
            'status' => ['required', Rule::in(['active', 'expiring_soon', 'expired', 'transferred', 'cancelled'])],
        ]);

        $ns = collect(preg_split('/[\r\n,]+/', (string) ($validated['nameservers_text'] ?? '')))
            ->map(fn ($v) => trim($v))
            ->filter()
            ->values()
            ->all();

        unset($validated['nameservers_text']);
        $validated['nameservers'] = $ns ?: null;
        $validated['auto_renew'] = $request->boolean('auto_renew');
        $validated['reminders_enabled'] = $request->boolean('reminders_enabled');

        return $validated;
    }
}
