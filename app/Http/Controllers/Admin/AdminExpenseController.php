<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\ExpenseHistory;
use App\Models\ExpensePayment;
use App\Models\Vendor;
use App\Services\Finance\ExpenseReportingService;
use App\Services\Finance\ExpenseWorkflowService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminExpenseController extends Controller
{
    public function dashboard(Request $request, ExpenseReportingService $reporting)
    {
        $this->authorize('viewAny', Expense::class);

        $metrics = $reporting->dashboardMetrics();
        $recent = Expense::with(['category:id,name', 'vendor:id,vendor_name'])
            ->latest('id')
            ->limit(10)
            ->get();

        return view('admin.expenses.dashboard', compact('metrics', 'recent'));
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', Expense::class);

        $query = Expense::with(['category:id,name', 'vendor:id,vendor_name', 'creator:id,name']);

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('expense_code', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('payment_reference', 'like', "%{$search}%");
            });
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($catId = $request->input('expense_category_id')) {
            $query->where('expense_category_id', $catId);
        }
        if ($vendorId = $request->input('vendor_id')) {
            $query->where('vendor_id', $vendorId);
        }
        if ($from = $request->input('from_date')) {
            $query->whereDate('expense_date', '>=', $from);
        }
        if ($to = $request->input('to_date')) {
            $query->whereDate('expense_date', '<=', $to);
        }

        $expenses = $query->latest('expense_date')->latest('id')->paginate(15)->withQueryString();
        $categories = ExpenseCategory::where('is_active', true)->orderBy('sort_order')->get(['id', 'name']);
        $vendors = Vendor::where('status', '!=', 'archived')->orderBy('vendor_name')->get(['id', 'vendor_name']);

        return view('admin.expenses.index', compact('expenses', 'categories', 'vendors'));
    }

    public function create()
    {
        $this->authorize('create', Expense::class);
        $categories = ExpenseCategory::where('is_active', true)->orderBy('sort_order')->get(['id', 'name']);
        $vendors = Vendor::where('status', 'active')->orderBy('vendor_name')->get(['id', 'vendor_name']);

        return view('admin.expenses.create', compact('categories', 'vendors'));
    }

    public function store(Request $request, ExpenseWorkflowService $workflow)
    {
        $this->authorize('create', Expense::class);

        $data = $this->validateExpense($request);
        $submit = $request->input('action') === 'submit';
        if ($submit) {
            abort_unless($request->user()->hasPermission('expenses.submit'), 403);
        }

        $expense = $workflow->createExpense($data, $request->user(), $request->file('attachment'), $submit);

        return redirect()->route('admin.expenses.show', $expense)
            ->with('success', "Expense {$expense->expense_code} created.");
    }

    public function show(Expense $expense)
    {
        $this->authorize('view', $expense);
        $expense->load(['category', 'vendor', 'creator', 'submitter', 'approver', 'rejector', 'payments.recorder', 'histories.actor']);

        return view('admin.expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        $this->authorize('update', $expense);
        $categories = ExpenseCategory::where('is_active', true)->orderBy('sort_order')->get(['id', 'name']);
        $vendors = Vendor::where('status', '!=', 'archived')->orderBy('vendor_name')->get(['id', 'vendor_name']);

        return view('admin.expenses.edit', compact('expense', 'categories', 'vendors'));
    }

    public function update(Request $request, Expense $expense, ExpenseWorkflowService $workflow)
    {
        $this->authorize('update', $expense);
        $data = $this->validateExpense($request);

        $workflow->updateExpense($expense, $data, $request->user(), $request->file('attachment'));

        return redirect()->route('admin.expenses.show', $expense)->with('success', 'Expense updated.');
    }

    public function archive(Expense $expense)
    {
        $this->authorize('delete', $expense);
        if (in_array($expense->status, ['partially_paid', 'paid'], true)) {
            return back()->with('error', 'Paid expenses cannot be archived.');
        }
        $prev = $expense->status;
        $expense->update(['status' => 'archived']);
        ExpenseHistory::create([
            'expense_id' => $expense->id,
            'actor_user_id' => auth()->id(),
            'action' => 'archived',
            'previous_status' => $prev,
            'new_status' => 'archived',
            'note' => 'Expense archived.',
            'created_at' => now(),
        ]);

        return redirect()->route('admin.expenses.index')->with('success', "Expense {$expense->expense_code} archived.");
    }

    public function submit(Request $request, Expense $expense, ExpenseWorkflowService $workflow)
    {
        $this->authorize('submit', $expense);
        $workflow->submitExpense($expense, $request->user());

        return back()->with('success', 'Expense submitted for approval.');
    }

    public function approve(Request $request, Expense $expense, ExpenseWorkflowService $workflow)
    {
        $this->authorize('approve', $expense);
        $workflow->approveExpense($expense, $request->user(), $request->input('note'));

        return back()->with('success', 'Expense approved.');
    }

    public function reject(Request $request, Expense $expense, ExpenseWorkflowService $workflow)
    {
        $this->authorize('reject', $expense);
        $data = $request->validate(['rejection_reason' => ['required', 'string', 'max:1500']]);
        $workflow->rejectExpense($expense, $request->user(), $data['rejection_reason']);

        return back()->with('success', 'Expense rejected.');
    }

    public function recordPayment(Request $request, Expense $expense, ExpenseWorkflowService $workflow)
    {
        $this->authorize('markPaid', $expense);
        $data = $request->validate([
            'payment_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', Rule::in(array_keys(Expense::PAYMENT_METHODS))],
            'payment_reference' => ['nullable', 'string', 'max:120'],
            'idempotency_key' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'receipt' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $workflow->recordExpensePayment($expense, $request->user(), $data, $request->file('receipt'));

        return back()->with('success', 'Expense payment recorded.');
    }

    public function reversePayment(Request $request, ExpensePayment $payment, ExpenseWorkflowService $workflow)
    {
        abort_unless($request->user()->hasPermission('expenses.mark_paid'), 403);
        $data = $request->validate(['reversal_reason' => ['required', 'string', 'max:255']]);
        $workflow->reverseExpensePayment($payment, $request->user(), $data['reversal_reason']);

        return back()->with('success', 'Payment reversed cleanly.');
    }

    public function downloadAttachment(Expense $expense)
    {
        $this->authorize('view', $expense);
        abort_unless($expense->attachment_path && Storage::disk('local')->exists($expense->attachment_path), 404);

        return Storage::disk('local')->download($expense->attachment_path, $expense->attachment_name ?: 'attachment');
    }

    public function downloadPaymentReceipt(ExpensePayment $payment)
    {
        abort_unless(auth()->user()->hasPermission('expenses.view'), 403);
        abort_unless($payment->receipt_path && Storage::disk('local')->exists($payment->receipt_path), 404);

        return Storage::disk('local')->download($payment->receipt_path, $payment->receipt_name ?: 'receipt');
    }

    public function categories()
    {
        $this->authorize('viewAny', Expense::class);
        $categories = ExpenseCategory::withCount('expenses')->orderBy('sort_order')->orderBy('name')->get();

        return view('admin.expenses.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $this->authorize('create', Expense::class);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        ExpenseCategory::create([
            'name' => trim($data['name']),
            'slug' => Str::slug($data['name']) . '-' . Str::random(4),
            'description' => $data['description'] ?? null,
            'is_system' => false,
            'is_active' => true,
            'sort_order' => ((int) ExpenseCategory::max('sort_order')) + 1,
        ]);

        return back()->with('success', 'Expense category added.');
    }

    public function reports(Request $request, ExpenseReportingService $reporting)
    {
        $this->authorize('reports', Expense::class);
        $from = $request->filled('from_date') ? Carbon::parse($request->input('from_date')) : null;
        $to = $request->filled('to_date') ? Carbon::parse($request->input('to_date')) : null;

        $metrics = $reporting->dashboardMetrics($from, $to);

        return view('admin.expenses.reports', compact('metrics'));
    }

    private function validateExpense(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:2000'],
            'expense_category_id' => ['required', 'exists:expense_categories,id'],
            'vendor_id' => ['nullable', 'exists:vendors,id'],
            'expense_date' => ['required', 'date'],
            'subtotal_amount' => ['required', 'numeric', 'min:0.01'],
            'tax_type' => ['required', Rule::in(array_keys(Expense::TAX_TYPES))],
            'tax_rate' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'payment_method' => ['nullable', Rule::in(array_keys(Expense::PAYMENT_METHODS))],
            'payment_reference' => ['nullable', 'string', 'max:120'],
            'internal_notes' => ['nullable', 'string', 'max:2000'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
        ]);
    }
}
