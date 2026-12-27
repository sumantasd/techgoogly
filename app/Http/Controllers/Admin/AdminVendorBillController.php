<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Vendor;
use App\Models\VendorBill;
use App\Services\Finance\ExpenseWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminVendorBillController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', VendorBill::class);

        $query = VendorBill::with(['vendor:id,vendor_name,vendor_code', 'category:id,name']);
        if ($vendorId = $request->input('vendor_id')) {
            $query->where('vendor_id', $vendorId);
        }
        if ($status = $request->input('status')) {
            if ($status === 'overdue') {
                $query->whereNotIn('status', ['paid', 'cancelled'])->whereDate('due_date', '<', now()->toDateString());
            } else {
                $query->where('status', $status);
            }
        }
        if ($search = trim((string) $request->input('search'))) {
            $query->where('bill_number', 'like', "%{$search}%");
        }

        $bills = $query->latest('bill_date')->paginate(15)->withQueryString();
        $vendors = Vendor::where('status', '!=', 'archived')->orderBy('vendor_name')->get(['id', 'vendor_name']);

        return view('admin.vendor-bills.index', compact('bills', 'vendors'));
    }

    public function create()
    {
        $this->authorize('manage', VendorBill::class);
        $vendors = Vendor::where('status', 'active')->orderBy('vendor_name')->get(['id', 'vendor_name']);
        $categories = ExpenseCategory::where('is_active', true)->orderBy('sort_order')->get(['id', 'name']);

        return view('admin.vendor-bills.create', compact('vendors', 'categories'));
    }

    public function store(Request $request)
    {
        $this->authorize('manage', VendorBill::class);

        $data = $request->validate([
            'bill_number' => ['required', 'string', 'max:80'],
            'vendor_id' => ['required', 'exists:vendors,id'],
            'expense_category_id' => ['nullable', 'exists:expense_categories,id'],
            'bill_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:bill_date'],
            'subtotal_amount' => ['required', 'numeric', 'min:0.01'],
            'tax_rate' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $subtotal = round((float) $data['subtotal_amount'], 2);
        $taxRate = round((float) ($data['tax_rate'] ?? 0), 2);
        $taxAmount = round($subtotal * $taxRate / 100.0, 2);
        $total = round($subtotal + $taxAmount, 2);

        $path = null;
        $name = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = Storage::disk('local')->putFile('private/vendor-bills', $file);
            $name = $file->getClientOriginalName();
        }

        $bill = VendorBill::create([
            'bill_number' => trim($data['bill_number']),
            'vendor_id' => $data['vendor_id'],
            'expense_category_id' => $data['expense_category_id'] ?? null,
            'bill_date' => $data['bill_date'],
            'due_date' => $data['due_date'] ?? null,
            'subtotal_amount' => $subtotal,
            'tax_rate' => $taxRate,
            'tax_amount' => $taxAmount,
            'total_amount' => $total,
            'paid_amount' => 0,
            'balance_amount' => $total,
            'currency' => 'INR',
            'status' => 'unpaid',
            'attachment_path' => $path,
            'attachment_name' => $name,
            'notes' => $data['notes'] ?? null,
            'created_by' => $request->user()->id,
        ]);

        ActivityLog::record('vendor_bill_created', 'vendor_bills', "Created vendor bill {$bill->bill_number}", $bill);

        return redirect()->route('admin.vendor-bills.show', $bill)->with('success', "Vendor bill {$bill->bill_number} created.");
    }

    public function show(VendorBill $vendorBill)
    {
        $this->authorize('view', $vendorBill);
        $vendorBill->load(['vendor', 'category', 'payments.recorder', 'creator']);

        return view('admin.vendor-bills.show', compact('vendorBill'));
    }

    public function recordPayment(Request $request, VendorBill $vendorBill, ExpenseWorkflowService $workflow)
    {
        $this->authorize('manage', VendorBill::class);
        $data = $request->validate([
            'payment_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', Rule::in(array_keys(Expense::PAYMENT_METHODS))],
            'payment_reference' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'receipt' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $workflow->recordVendorBillPayment($vendorBill, $request->user(), $data, $request->file('receipt'));

        return back()->with('success', 'Vendor bill payment recorded.');
    }

    public function downloadAttachment(VendorBill $vendorBill)
    {
        $this->authorize('view', $vendorBill);
        abort_unless($vendorBill->attachment_path && Storage::disk('local')->exists($vendorBill->attachment_path), 404);

        return Storage::disk('local')->download($vendorBill->attachment_path, $vendorBill->attachment_name ?: 'bill');
    }
}
