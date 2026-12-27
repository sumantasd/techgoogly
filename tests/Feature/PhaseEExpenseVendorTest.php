<?php

namespace Tests\Feature;

use App\Models\EmailLog;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\ExpensePayment;
use App\Models\Payment;
use App\Models\RecurringExpense;
use App\Models\Role;
use App\Models\User;
use App\Models\Vendor;
use App\Models\VendorBill;
use App\Services\Finance\ExpenseReportingService;
use App\Services\Finance\ExpenseWorkflowService;
use Illuminate\Console\Scheduling\Schedule;
use Database\Seeders\EmailSystemSeeder;
use Database\Seeders\PhaseEExpenseVendorSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhaseEExpenseVendorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        Http::fake(['*' => Http::response(['message' => 'OK'], 200)]);
        $this->seed(RbacSeeder::class);
        $this->seed(EmailSystemSeeder::class);
        $this->seed(PhaseEExpenseVendorSeeder::class);
    }

    private function makeUserWithRole(string $roleSlug, string $email): User
    {
        $user = User::create([
            'name' => ucfirst($roleSlug) . ' User',
            'email' => $email,
            'password' => Hash::make('Password!123'),
            'is_active' => true,
        ]);
        $user->roles()->attach(Role::where('slug', $roleSlug)->firstOrFail()->id);
        if ($roleSlug !== 'admin' && $roleSlug !== 'super_admin') {
            $user->roles()->syncWithoutDetaching([Role::where('slug', 'staff')->firstOrFail()->id]);
        }
        return $user;
    }

    public function test_vendor_crud_and_financial_information_access_restriction(): void
    {
        $admin = $this->makeUserWithRole('admin', 'admin-vnd@techgoogly.test');
        $manager = $this->makeUserWithRole('manager', 'mgr-vnd@techgoogly.test');

        $this->actingAs($admin)->post(route('admin.vendors.store'), [
            'vendor_name' => 'CloudHost India',
            'vendor_type' => 'hosting_provider',
            'company_name' => 'CloudHost Pvt Ltd',
            'email' => 'billing@cloudhost.test',
            'gstin' => '19ABCDE1234F1Z5',
            'pan_number' => 'ABCDE1234F',
            'bank_account_name' => 'CloudHost Pvt Ltd',
            'bank_account_number' => '987654321099',
            'bank_ifsc' => 'HDFC0001234',
            'bank_name' => 'HDFC Bank',
            'opening_balance' => 1000,
        ])->assertRedirect();

        $vendor = Vendor::where('vendor_name', 'CloudHost India')->firstOrFail();
        $this->assertSame('987654321099', $vendor->bank_account_number);
        $this->assertSame('********1099', $vendor->bank_account_masked);
        $this->assertArrayNotHasKey('bank_account_number', $vendor->toArray());

        // Admin sees bank details
        $this->actingAs($admin)->get(route('admin.vendors.show', $vendor))
            ->assertOk()
            ->assertSee('987654321099')
            ->assertSee('HDFC0001234');

        // Manager lacks vendors.view_financial -> bank details hidden
        $this->actingAs($manager)->get(route('admin.vendors.show', $vendor))
            ->assertOk()
            ->assertDontSee('987654321099')
            ->assertDontSee('HDFC0001234');

        // Admin archives vendor
        $this->actingAs($admin)->post(route('admin.vendors.archive', $vendor))->assertRedirect();
        $this->assertSame('archived', $vendor->fresh()->status);
    }

    public function test_expense_approval_locking_partial_payments_and_reversal(): void
    {
        Storage::fake('local');
        $admin = $this->makeUserWithRole('admin', 'admin-exp@techgoogly.test');
        $manager = $this->makeUserWithRole('manager', 'mgr-exp@techgoogly.test');
        $cat = ExpenseCategory::firstOrFail();

        // Manager creates & submits expense with CGST+SGST
        $this->actingAs($manager)->post(route('admin.expenses.store'), [
            'action' => 'submit',
            'title' => 'AWS Production Cluster',
            'expense_category_id' => $cat->id,
            'expense_date' => now()->toDateString(),
            'subtotal_amount' => 10000,
            'tax_type' => 'cgst_sgst',
            'tax_rate' => 18,
            'attachment' => UploadedFile::fake()->create('aws-bill.pdf', 100, 'application/pdf'),
        ])->assertRedirect();

        $expense = Expense::where('title', 'AWS Production Cluster')->firstOrFail();
        $this->assertSame('submitted', $expense->status);
        $this->assertEquals(11800.00, (float) $expense->total_amount);
        Storage::disk('local')->assertExists($expense->attachment_path);

        // Manager cannot approve (403)
        $this->actingAs($manager)->post(route('admin.expenses.approve', $expense))->assertForbidden();

        // Rejection requires reason
        $this->actingAs($admin)->post(route('admin.expenses.reject', $expense), ['rejection_reason' => ''])
            ->assertSessionHasErrors('rejection_reason');

        // Admin approves -> locks expense
        $this->actingAs($admin)->post(route('admin.expenses.approve', $expense), ['note' => 'Approved'])->assertRedirect();
        $expense->refresh();
        $this->assertSame('approved', $expense->status);
        $this->assertTrue($expense->is_locked);

        // Locked expense cannot be silently edited
        $this->actingAs($admin)->put(route('admin.expenses.update', $expense), [
            'title' => 'Tampered Title',
            'expense_category_id' => $cat->id,
            'expense_date' => now()->toDateString(),
            'subtotal_amount' => 5000,
            'tax_type' => 'none',
            'tax_rate' => 0,
        ])->assertSessionHasErrors('expense');

        // Partial payment 1
        $this->actingAs($admin)->post(route('admin.expenses.payments.store', $expense), [
            'payment_date' => now()->toDateString(),
            'amount' => 5000,
            'payment_method' => 'bank_transfer',
            'payment_reference' => 'UTR-EXP-001',
        ])->assertRedirect();
        $expense->refresh();
        $this->assertSame('partially_paid', $expense->status);
        $this->assertEquals(6800.00, (float) $expense->balance_amount);

        // Duplicate payment reference blocked
        $this->actingAs($admin)->post(route('admin.expenses.payments.store', $expense), [
            'payment_date' => now()->toDateString(),
            'amount' => 1000,
            'payment_method' => 'bank_transfer',
            'payment_reference' => 'UTR-EXP-001',
        ])->assertSessionHasErrors('payment_reference');

        // Payment 2 settles balance
        $this->actingAs($admin)->post(route('admin.expenses.payments.store', $expense), [
            'payment_date' => now()->toDateString(),
            'amount' => 6800,
            'payment_method' => 'upi',
            'payment_reference' => 'UPI-EXP-002',
        ])->assertRedirect();
        $this->assertSame('paid', $expense->fresh()->status);

        // Controlled payment reversal restores balance
        $payment2 = ExpensePayment::where('payment_reference', 'UPI-EXP-002')->firstOrFail();
        $this->actingAs($admin)->post(route('admin.expenses.payments.reverse', $payment2), [
            'reversal_reason' => 'Bank bounce',
        ])->assertRedirect();
        $this->assertSame('partially_paid', $expense->fresh()->status);
        $this->assertEquals(6800.00, (float) $expense->fresh()->balance_amount);

        // Vendor/expense payments never create customer Payment receipts
        $this->assertSame(0, Payment::count());
    }

    public function test_recurring_expense_generation_prevents_duplicates_and_vendor_bills_track_balances(): void
    {
        $admin = $this->makeUserWithRole('admin', 'admin-rec@techgoogly.test');
        $cat = ExpenseCategory::firstOrFail();

        $vendor = Vendor::create([
            'vendor_code' => Vendor::generateCode(),
            'vendor_name' => 'FiberNet ISP',
            'vendor_type' => 'utility_provider',
            'status' => 'active',
            'opening_balance' => 0,
            'created_by' => $admin->id,
        ]);

        $schedule = RecurringExpense::create([
            'expense_code' => RecurringExpense::generateCode(),
            'title' => 'Office Fiber Internet',
            'vendor_id' => $vendor->id,
            'vendor_name' => $vendor->vendor_name,
            'expense_category_id' => $cat->id,
            'category' => $cat->slug,
            'billing_cycle' => 'monthly',
            'estimated_amount' => 2500,
            'tax_rate' => 18,
            'tax_amount' => 450,
            'currency' => 'INR',
            'next_due_date' => now()->toDateString(),
            'status' => 'active',
            'created_by' => $admin->id,
        ]);

        $workflow = app(ExpenseWorkflowService::class);
        $count1 = $workflow->generateDueRecurringExpenses(now(), $admin);
        $count2 = $workflow->generateDueRecurringExpenses(now(), $admin);

        $this->assertSame(1, $count1);
        $this->assertSame(0, $count2);

        $generated = Expense::where('recurring_expense_id', $schedule->id)->firstOrFail();
        $this->assertSame('submitted', $generated->status); // Never auto-paid
        $this->assertEquals(2950.00, (float) $generated->total_amount);

        // Vendor bill + overdue + partial payment
        $this->actingAs($admin)->post(route('admin.vendor-bills.store'), [
            'bill_number' => 'INV-FIBER-99',
            'vendor_id' => $vendor->id,
            'expense_category_id' => $cat->id,
            'bill_date' => now()->subDays(20)->toDateString(),
            'due_date' => now()->subDays(2)->toDateString(),
            'subtotal_amount' => 4000,
            'tax_rate' => 0,
        ])->assertRedirect();

        $bill = VendorBill::where('bill_number', 'INV-FIBER-99')->firstOrFail();
        $this->assertTrue($bill->isOverdue());
        $this->assertEquals(4000.00, $vendor->fresh()->outstandingPayable());

        $this->actingAs($admin)->post(route('admin.vendor-bills.payments.store', $bill), [
            'payment_date' => now()->toDateString(),
            'amount' => 1500,
            'payment_method' => 'upi',
            'payment_reference' => 'BILL-PAY-1',
        ])->assertRedirect();
        $this->assertEquals(2500.00, (float) $bill->fresh()->balance_amount);

        // Reporting metrics & all UI pages HTTP 200
        $metrics = app(ExpenseReportingService::class)->dashboardMetrics();
        $this->assertSame(1, $metrics['overdue_bills_count']);
        $this->assertEquals(2500.00, $metrics['overdue_bills_amount']);

        $this->actingAs($admin)->get(route('admin.expenses.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.expenses.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.expenses.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.expenses.categories'))->assertOk();
        $this->actingAs($admin)->get(route('admin.expenses.reports'))->assertOk();
        $this->actingAs($admin)->get(route('admin.vendors.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.vendor-bills.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.recurring-expenses.index'))->assertOk();
    }

    public function test_scheduled_command_generates_recurring_expenses_and_vendor_bill_reminders_idempotently(): void
    {
        $admin = $this->makeUserWithRole('admin', 'sched-admin@techgoogly.test');
        $cat = ExpenseCategory::firstOrFail();

        $vendor = Vendor::create([
            'vendor_code' => Vendor::generateCode(),
            'vendor_name' => 'Sched Cloud Co',
            'vendor_type' => 'hosting_provider',
            'status' => 'active',
            'opening_balance' => 0,
            'created_by' => $admin->id,
        ]);

        RecurringExpense::create([
            'expense_code' => RecurringExpense::generateCode(),
            'title' => 'Monthly Cloud VPS',
            'vendor_id' => $vendor->id,
            'vendor_name' => $vendor->vendor_name,
            'expense_category_id' => $cat->id,
            'category' => $cat->slug,
            'billing_cycle' => 'monthly',
            'estimated_amount' => 3000,
            'tax_rate' => 0,
            'tax_amount' => 0,
            'currency' => 'INR',
            'next_due_date' => now()->toDateString(),
            'status' => 'active',
            'created_by' => $admin->id,
        ]);

        // Due soon bill (+3 days)
        VendorBill::create([
            'bill_number' => 'BILL-DUE-SOON',
            'vendor_id' => $vendor->id,
            'expense_category_id' => $cat->id,
            'bill_date' => now()->subDays(10)->toDateString(),
            'due_date' => now()->addDays(3)->toDateString(),
            'subtotal_amount' => 2000,
            'tax_rate' => 0,
            'tax_amount' => 0,
            'total_amount' => 2000,
            'paid_amount' => 0,
            'balance_amount' => 2000,
            'currency' => 'INR',
            'status' => 'unpaid',
            'created_by' => $admin->id,
        ]);

        // Overdue bill (-2 days)
        VendorBill::create([
            'bill_number' => 'BILL-OVERDUE',
            'vendor_id' => $vendor->id,
            'expense_category_id' => $cat->id,
            'bill_date' => now()->subDays(20)->toDateString(),
            'due_date' => now()->subDays(2)->toDateString(),
            'subtotal_amount' => 5000,
            'tax_rate' => 0,
            'tax_amount' => 0,
            'total_amount' => 5000,
            'paid_amount' => 0,
            'balance_amount' => 5000,
            'currency' => 'INR',
            'status' => 'unpaid',
            'created_by' => $admin->id,
        ]);

        // Verify schedule registration
        $events = app(Schedule::class)->events();
        $hasExpenseSchedule = collect($events)->contains(fn ($e) => str_contains((string) $e->command, 'expenses:process-scheduled'));
        $this->assertTrue($hasExpenseSchedule);

        // Run command first time
        $this->artisan('expenses:process-scheduled')->assertSuccessful();

        $this->assertSame(1, Expense::where('title', 'Monthly Cloud VPS')->count());
        $this->assertSame(1, EmailLog::where('event_key', 'recurring_expense_generated')->count());
        $this->assertSame(1, EmailLog::where('event_key', 'vendor_bill_due_soon')->count());
        $this->assertSame(1, EmailLog::where('event_key', 'vendor_bill_overdue')->count());

        // Run command second time -> strictly idempotent (no duplicates)
        $this->artisan('expenses:process-scheduled')->assertSuccessful();

        $this->assertSame(1, Expense::where('title', 'Monthly Cloud VPS')->count());
        $this->assertSame(1, EmailLog::where('event_key', 'recurring_expense_generated')->count());
        $this->assertSame(1, EmailLog::where('event_key', 'vendor_bill_due_soon')->count());
        $this->assertSame(1, EmailLog::where('event_key', 'vendor_bill_overdue')->count());
    }
}
