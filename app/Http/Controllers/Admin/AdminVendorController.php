<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminVendorController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Vendor::class);

        $query = Vendor::query();
        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('vendor_code', 'like', "%{$search}%")
                    ->orWhere('vendor_name', 'like', "%{$search}%")
                    ->orWhere('company_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%");
            });
        }
        if ($type = $request->input('vendor_type')) {
            $query->where('vendor_type', $type);
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $vendors = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin.vendors.index', compact('vendors'));
    }

    public function create()
    {
        $this->authorize('create', Vendor::class);
        return view('admin.vendors.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Vendor::class);

        $data = $this->validateVendor($request);
        $canFinancial = $request->user()->hasPermission('vendors.view_financial');

        $payload = [
            'vendor_code' => Vendor::generateCode(),
            'vendor_name' => trim($data['vendor_name']),
            'vendor_type' => $data['vendor_type'],
            'company_name' => $data['company_name'] ?? null,
            'contact_person' => $data['contact_person'] ?? null,
            'mobile' => $data['mobile'] ?? null,
            'email' => $data['email'] ?? null,
            'gstin' => !empty($data['gstin']) ? strtoupper(trim($data['gstin'])) : null,
            'billing_address' => $data['billing_address'] ?? null,
            'opening_balance' => (float) ($data['opening_balance'] ?? 0),
            'status' => $data['status'] ?? 'active',
            'notes' => $data['notes'] ?? null,
            'internal_remarks' => $data['internal_remarks'] ?? null,
            'created_by' => $request->user()->id,
        ];

        if ($canFinancial) {
            $pan = trim((string) ($data['pan_number'] ?? ''));
            $acct = trim((string) ($data['bank_account_number'] ?? ''));
            $payload['pan_number'] = $pan !== '' ? strtoupper($pan) : null;
            $payload['pan_masked'] = Vendor::maskValue($pan);
            $payload['bank_account_name'] = $data['bank_account_name'] ?? null;
            $payload['bank_account_number'] = $acct !== '' ? $acct : null;
            $payload['bank_account_masked'] = Vendor::maskValue($acct);
            $payload['bank_ifsc'] = !empty($data['bank_ifsc']) ? strtoupper(trim($data['bank_ifsc'])) : null;
            $payload['bank_name'] = $data['bank_name'] ?? null;
            $payload['bank_branch'] = $data['bank_branch'] ?? null;
        }

        $vendor = Vendor::create($payload);
        ActivityLog::record('vendor_created', 'vendors', "Created vendor {$vendor->vendor_code} ({$vendor->vendor_name})", $vendor);

        return redirect()->route('admin.vendors.show', $vendor)->with('success', "Vendor {$vendor->vendor_name} created.");
    }

    public function show(Request $request, Vendor $vendor)
    {
        $this->authorize('view', $vendor);

        $vendor->load([
            'bills' => fn ($q) => $q->latest('bill_date'),
            'expenses' => fn ($q) => $q->with('category')->latest('expense_date')->limit(20),
            'payments' => fn ($q) => $q->whereNull('reversed_at')->latest('payment_date')->limit(20),
        ]);

        $canViewFinancial = $request->user()->hasPermission('vendors.view_financial');
        $outstandingPayable = $vendor->outstandingPayable();

        return view('admin.vendors.show', compact('vendor', 'canViewFinancial', 'outstandingPayable'));
    }

    public function edit(Request $request, Vendor $vendor)
    {
        $this->authorize('update', $vendor);
        $canViewFinancial = $request->user()->hasPermission('vendors.view_financial');
        return view('admin.vendors.edit', compact('vendor', 'canViewFinancial'));
    }

    public function update(Request $request, Vendor $vendor)
    {
        $this->authorize('update', $vendor);

        $data = $this->validateVendor($request);
        $canFinancial = $request->user()->hasPermission('vendors.view_financial');

        $payload = [
            'vendor_name' => trim($data['vendor_name']),
            'vendor_type' => $data['vendor_type'],
            'company_name' => $data['company_name'] ?? null,
            'contact_person' => $data['contact_person'] ?? null,
            'mobile' => $data['mobile'] ?? null,
            'email' => $data['email'] ?? null,
            'gstin' => !empty($data['gstin']) ? strtoupper(trim($data['gstin'])) : null,
            'billing_address' => $data['billing_address'] ?? null,
            'opening_balance' => (float) ($data['opening_balance'] ?? $vendor->opening_balance),
            'status' => $data['status'] ?? $vendor->status,
            'notes' => $data['notes'] ?? null,
            'internal_remarks' => $data['internal_remarks'] ?? null,
        ];

        if ($canFinancial) {
            if (!empty($data['pan_number'])) {
                $pan = strtoupper(trim((string) $data['pan_number']));
                $payload['pan_number'] = $pan;
                $payload['pan_masked'] = Vendor::maskValue($pan);
            }
            if (!empty($data['bank_account_number'])) {
                $acct = trim((string) $data['bank_account_number']);
                $payload['bank_account_number'] = $acct;
                $payload['bank_account_masked'] = Vendor::maskValue($acct);
            }
            $payload['bank_account_name'] = $data['bank_account_name'] ?? $vendor->bank_account_name;
            $payload['bank_ifsc'] = !empty($data['bank_ifsc']) ? strtoupper(trim($data['bank_ifsc'])) : $vendor->bank_ifsc;
            $payload['bank_name'] = $data['bank_name'] ?? $vendor->bank_name;
            $payload['bank_branch'] = $data['bank_branch'] ?? $vendor->bank_branch;
        }

        $vendor->update($payload);
        ActivityLog::record('vendor_updated', 'vendors', "Updated vendor {$vendor->vendor_code}", $vendor);

        return redirect()->route('admin.vendors.show', $vendor)->with('success', 'Vendor updated.');
    }

    public function archive(Vendor $vendor)
    {
        $this->authorize('archive', $vendor);
        $vendor->update(['status' => 'archived']);
        ActivityLog::record('vendor_archived', 'vendors', "Archived vendor {$vendor->vendor_code}", $vendor);

        return back()->with('success', "Vendor {$vendor->vendor_name} archived.");
    }

    private function validateVendor(Request $request): array
    {
        return $request->validate([
            'vendor_name' => ['required', 'string', 'max:180'],
            'vendor_type' => ['required', Rule::in(array_keys(Vendor::VENDOR_TYPES))],
            'company_name' => ['nullable', 'string', 'max:200'],
            'contact_person' => ['nullable', 'string', 'max:150'],
            'mobile' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:180'],
            'gstin' => ['nullable', 'string', 'max:30'],
            'pan_number' => ['nullable', 'string', 'max:20'],
            'billing_address' => ['nullable', 'string', 'max:2000'],
            'bank_account_name' => ['nullable', 'string', 'max:180'],
            'bank_account_number' => ['nullable', 'string', 'max:40'],
            'bank_ifsc' => ['nullable', 'string', 'max:30'],
            'bank_name' => ['nullable', 'string', 'max:150'],
            'bank_branch' => ['nullable', 'string', 'max:150'],
            'opening_balance' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', Rule::in(array_keys(Vendor::STATUSES))],
            'notes' => ['nullable', 'string', 'max:2000'],
            'internal_remarks' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
