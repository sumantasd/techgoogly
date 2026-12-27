<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ExpenseCategory;
use App\Models\RecurringExpense;
use App\Models\Vendor;
use App\Services\Finance\ExpenseWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminRecurringExpenseController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', RecurringExpense::class);

        $query = RecurringExpense::with(['vendor:id,vendor_name', 'expenseCategory:id,name']);
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($cycle = $request->input('billing_cycle')) {
            $query->where('billing_cycle', $cycle);
        }

        $schedules = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin.recurring-expenses.index', compact('schedules'));
    }

    public function create()
    {
        $this->authorize('manage', RecurringExpense::class);
        $vendors = Vendor::where('status', 'active')->orderBy('vendor_name')->get(['id', 'vendor_name']);
        $categories = ExpenseCategory::where('is_active', true)->orderBy('sort_order')->get(['id', 'name']);

        return view('admin.recurring-expenses.create', compact('vendors', 'categories'));
    }

    public function store(Request $request)
    {
        $this->authorize('manage', RecurringExpense::class);
        $data = $this->validateSchedule($request);

        $vendor = !empty($data['vendor_id']) ? Vendor::find($data['vendor_id']) : null;
        $amount = round((float) $data['estimated_amount'], 2);
        $taxRate = round((float) ($data['tax_rate'] ?? 0), 2);
        $taxAmount = round($amount * $taxRate / 100.0, 2);

        $schedule = RecurringExpense::create([
            'expense_code' => RecurringExpense::generateCode(),
            'title' => trim($data['title']),
            'vendor_id' => $vendor?->id,
            'vendor_name' => $vendor?->vendor_name ?? ($data['vendor_name'] ?? null),
            'expense_category_id' => $data['expense_category_id'],
            'category' => ExpenseCategory::find($data['expense_category_id'])?->slug ?? 'other',
            'billing_cycle' => $data['billing_cycle'],
            'custom_interval_days' => $data['billing_cycle'] === 'custom' ? ($data['custom_interval_days'] ?? 30) : null,
            'estimated_amount' => $amount,
            'tax_rate' => $taxRate,
            'tax_amount' => $taxAmount,
            'currency' => 'INR',
            'start_date' => $data['start_date'] ?? $data['next_due_date'],
            'end_date' => $data['end_date'] ?? null,
            'next_due_date' => $data['next_due_date'],
            'status' => $data['status'] ?? 'active',
            'notes' => $data['notes'] ?? null,
            'created_by' => $request->user()->id,
        ]);

        ActivityLog::record('recurring_expense_created', 'expenses', "Created recurring expense {$schedule->expense_code}", $schedule);

        return redirect()->route('admin.recurring-expenses.show', $schedule)->with('success', "Recurring schedule {$schedule->expense_code} created.");
    }

    public function show(RecurringExpense $recurringExpense)
    {
        $this->authorize('viewAny', RecurringExpense::class);
        $recurringExpense->load(['vendor', 'expenseCategory', 'generatedExpenses.category']);

        return view('admin.recurring-expenses.show', compact('recurringExpense'));
    }

    public function edit(RecurringExpense $recurringExpense)
    {
        $this->authorize('manage', RecurringExpense::class);
        $vendors = Vendor::where('status', '!=', 'archived')->orderBy('vendor_name')->get(['id', 'vendor_name']);
        $categories = ExpenseCategory::where('is_active', true)->orderBy('sort_order')->get(['id', 'name']);

        return view('admin.recurring-expenses.edit', compact('recurringExpense', 'vendors', 'categories'));
    }

    public function update(Request $request, RecurringExpense $recurringExpense)
    {
        $this->authorize('manage', RecurringExpense::class);
        $data = $this->validateSchedule($request);

        $vendor = !empty($data['vendor_id']) ? Vendor::find($data['vendor_id']) : null;
        $amount = round((float) $data['estimated_amount'], 2);
        $taxRate = round((float) ($data['tax_rate'] ?? 0), 2);

        $recurringExpense->update([
            'title' => trim($data['title']),
            'vendor_id' => $vendor?->id,
            'vendor_name' => $vendor?->vendor_name ?? ($data['vendor_name'] ?? null),
            'expense_category_id' => $data['expense_category_id'],
            'billing_cycle' => $data['billing_cycle'],
            'custom_interval_days' => $data['billing_cycle'] === 'custom' ? ($data['custom_interval_days'] ?? 30) : null,
            'estimated_amount' => $amount,
            'tax_rate' => $taxRate,
            'tax_amount' => round($amount * $taxRate / 100.0, 2),
            'start_date' => $data['start_date'] ?? $recurringExpense->start_date,
            'end_date' => $data['end_date'] ?? null,
            'next_due_date' => $data['next_due_date'],
            'status' => $data['status'] ?? $recurringExpense->status,
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('admin.recurring-expenses.show', $recurringExpense)->with('success', 'Recurring schedule updated.');
    }

    public function generateDue(Request $request, ExpenseWorkflowService $workflow)
    {
        $this->authorize('manage', RecurringExpense::class);
        $count = $workflow->generateDueRecurringExpenses(now(), $request->user());

        return back()->with('success', $count > 0 ? "{$count} due recurring expense(s) generated." : 'No due recurring expenses to generate.');
    }

    private function validateSchedule(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'vendor_id' => ['nullable', 'exists:vendors,id'],
            'vendor_name' => ['nullable', 'string', 'max:150'],
            'expense_category_id' => ['required', 'exists:expense_categories,id'],
            'billing_cycle' => ['required', Rule::in(array_keys(RecurringExpense::BILLING_CYCLES))],
            'custom_interval_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'estimated_amount' => ['required', 'numeric', 'min:0.01'],
            'tax_rate' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'next_due_date' => ['required', 'date'],
            'status' => ['nullable', Rule::in(array_keys(RecurringExpense::STATUSES))],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
