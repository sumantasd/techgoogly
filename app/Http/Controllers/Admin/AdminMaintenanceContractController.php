<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\MaintenanceContract;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminMaintenanceContractController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', MaintenanceContract::class);

        $query = MaintenanceContract::with(['customer:id,customer_code,company_name,contact_name', 'project:id,project_code,title']);

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('contract_code', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($c) => $c->where('company_name', 'like', "%{$search}%")->orWhere('contact_name', 'like', "%{$search}%"));
            });
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($customerId = $request->input('customer_id')) {
            $query->where('customer_id', $customerId);
        }

        $contracts = $query->latest('id')->paginate(15)->withQueryString();
        $customers = Customer::where('status', 'active')->orderBy('company_name')->get(['id', 'customer_code', 'company_name', 'contact_name']);

        return view('admin.operations.amc.index', compact('contracts', 'customers'));
    }

    public function create()
    {
        $this->authorize('create', MaintenanceContract::class);
        $customers = Customer::where('status', 'active')->orderBy('company_name')->get(['id', 'customer_code', 'company_name', 'contact_name']);
        $projects = Project::orderBy('title')->get(['id', 'project_code', 'title', 'customer_id']);

        return view('admin.operations.amc.form', compact('customers', 'projects'));
    }

    public function store(Request $request, \App\Services\Operations\ServiceBillingService $serviceBilling)
    {
        $this->authorize('create', MaintenanceContract::class);
        $data = $this->validateAmc($request);

        $amc = MaintenanceContract::create(array_merge($data, [
            'contract_code' => MaintenanceContract::generateCode(),
            'created_by' => $request->user()->id,
        ]));

        $serviceBilling->createInitialBillingForService($amc, $request->all(), $request->user(), $request->file('manual_proof'));

        ActivityLog::record('amc_created', 'amc', "Created AMC {$amc->contract_code} ({$amc->title})", $amc);

        return redirect()->route('admin.amc.show', $amc)->with('success', "Maintenance contract {$amc->contract_code} created.");
    }

    public function show(MaintenanceContract $amc)
    {
        $this->authorize('view', $amc);
        $amc->load(['customer', 'project', 'creator']);
        return view('admin.operations.amc.show', compact('amc'));
    }

    public function edit(MaintenanceContract $amc)
    {
        $this->authorize('update', $amc);
        $customers = Customer::where('status', 'active')->orderBy('company_name')->get(['id', 'customer_code', 'company_name', 'contact_name']);
        $projects = Project::orderBy('title')->get(['id', 'project_code', 'title', 'customer_id']);

        return view('admin.operations.amc.form', compact('amc', 'customers', 'projects'));
    }

    public function update(Request $request, MaintenanceContract $amc)
    {
        $this->authorize('update', $amc);
        $data = $this->validateAmc($request);
        $amc->update($data);

        ActivityLog::record('amc_updated', 'amc', "Updated AMC {$amc->contract_code}", $amc);

        return redirect()->route('admin.amc.show', $amc)->with('success', "Maintenance contract {$amc->contract_code} updated.");
    }

    public function destroy(MaintenanceContract $amc)
    {
        $this->authorize('delete', $amc);
        $code = $amc->contract_code;
        $amc->delete();

        ActivityLog::record('amc_deleted', 'amc', "Deleted AMC {$code}");

        return redirect()->route('admin.amc.index')->with('success', "Maintenance contract {$code} deleted.");
    }

    private function validateAmc(Request $request): array
    {
        $validated = $request->validate([
            'customer_id' => ['required', Rule::exists('customers', 'id')],
            'project_id' => ['nullable', Rule::exists('projects', 'id')],
            'title' => ['required', 'string', 'max:200'],
            'scope_summary' => ['nullable', 'string', 'max:3000'],
            'sla_response_hours' => ['required', 'integer', 'min:1', 'max:720'],
            'billing_cycle' => ['required', Rule::in(['monthly', 'quarterly', 'half_yearly', 'yearly'])],
            'contract_amount' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', Rule::in(['INR', 'USD'])],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'next_billing_date' => ['nullable', 'date'],
            'auto_renew' => ['nullable', 'boolean'],
            'auto_generate_invoice' => ['nullable', 'boolean'],
            'reminders_enabled' => ['nullable', 'boolean'],
            'status' => ['required', Rule::in(['active', 'paused', 'expired', 'cancelled'])],
        ]);

        $validated['auto_renew'] = $request->boolean('auto_renew');
        $validated['auto_generate_invoice'] = $request->boolean('auto_generate_invoice');
        $validated['reminders_enabled'] = $request->boolean('reminders_enabled');

        return $validated;
    }
}
