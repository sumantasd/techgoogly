<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Contract;
use App\Models\Customer;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminContractController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Contract::class);

        $query = Contract::with(['customer:id,customer_code,company_name,contact_name', 'project:id,project_code,title']);

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('contract_number', 'like', "%{$search}%")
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

        return view('admin.operations.contracts.index', compact('contracts', 'customers'));
    }

    public function create()
    {
        $this->authorize('create', Contract::class);
        $customers = Customer::where('status', 'active')->orderBy('company_name')->get(['id', 'customer_code', 'company_name', 'contact_name']);
        $projects = Project::orderBy('title')->get(['id', 'project_code', 'title', 'customer_id']);

        return view('admin.operations.contracts.form', compact('customers', 'projects'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Contract::class);
        $data = $this->validateContract($request);

        if ($request->hasFile('document')) {
            $data['document_path'] = Storage::disk('local')->putFile('private/contracts', $request->file('document'));
        }

        $contract = Contract::create(array_merge($data, [
            'contract_number' => Contract::generateNumber(),
            'created_by' => $request->user()->id,
        ]));

        ActivityLog::record('contract_created', 'contracts', "Created contract {$contract->contract_number}", $contract);

        return redirect()->route('admin.contracts.show', $contract)->with('success', "Contract {$contract->contract_number} created.");
    }

    public function show(Contract $contract)
    {
        $this->authorize('view', $contract);
        $contract->load(['customer', 'project', 'creator']);
        return view('admin.operations.contracts.show', compact('contract'));
    }

    public function edit(Contract $contract)
    {
        $this->authorize('update', $contract);
        $customers = Customer::where('status', 'active')->orderBy('company_name')->get(['id', 'customer_code', 'company_name', 'contact_name']);
        $projects = Project::orderBy('title')->get(['id', 'project_code', 'title', 'customer_id']);

        return view('admin.operations.contracts.form', compact('contract', 'customers', 'projects'));
    }

    public function update(Request $request, Contract $contract)
    {
        $this->authorize('update', $contract);
        $data = $this->validateContract($request);

        if ($request->hasFile('document')) {
            if ($contract->document_path && Storage::disk('local')->exists($contract->document_path)) {
                Storage::disk('local')->delete($contract->document_path);
            }
            $data['document_path'] = Storage::disk('local')->putFile('private/contracts', $request->file('document'));
        }

        $contract->update($data);

        ActivityLog::record('contract_updated', 'contracts', "Updated contract {$contract->contract_number}", $contract);

        return redirect()->route('admin.contracts.show', $contract)->with('success', "Contract {$contract->contract_number} updated.");
    }

    public function destroy(Contract $contract)
    {
        $this->authorize('delete', $contract);
        $num = $contract->contract_number;
        $contract->delete();

        ActivityLog::record('contract_deleted', 'contracts', "Deleted contract {$num}");

        return redirect()->route('admin.contracts.index')->with('success', "Contract {$num} deleted.");
    }

    public function download(Contract $contract)
    {
        $this->authorize('view', $contract);
        abort_unless($contract->document_path && Storage::disk('local')->exists($contract->document_path), 404, 'Contract document not found.');

        $ext = pathinfo($contract->document_path, PATHINFO_EXTENSION) ?: 'pdf';
        return Storage::disk('local')->download($contract->document_path, "{$contract->contract_number}.{$ext}");
    }

    private function validateContract(Request $request): array
    {
        $validated = $request->validate([
            'customer_id' => ['required', Rule::exists('customers', 'id')],
            'project_id' => ['nullable', Rule::exists('projects', 'id')],
            'title' => ['required', 'string', 'max:200'],
            'contract_type' => ['required', Rule::in(['msa', 'sow', 'nda', 'amc', 'sla'])],
            'effective_date' => ['nullable', 'date'],
            'expiry_date' => ['nullable', 'date'],
            'contract_value' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', Rule::in(['INR', 'USD'])],
            'signed_by_client_at' => ['nullable', 'date'],
            'signed_by_company_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:3000'],
            'status' => ['required', Rule::in(['draft', 'sent', 'signed', 'expired', 'terminated'])],
            'document' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        ]);

        unset($validated['document']);
        return $validated;
    }
}
