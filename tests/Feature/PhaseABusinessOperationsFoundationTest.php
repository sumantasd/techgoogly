<?php

namespace Tests\Feature;

use App\Models\ApiIntegration;
use App\Models\Contract;
use App\Models\Customer;
use App\Models\Domain;
use App\Models\ExpenseEntry;
use App\Models\HostingService;
use App\Models\Invoice;
use App\Models\MaintenanceContract;
use App\Models\Permission;
use App\Models\Project;
use App\Models\RecurringExpense;
use App\Models\RenewalReminderLog;
use App\Models\RenewalReminderSetting;
use App\Models\Role;
use App\Models\ServiceRenewal;
use Database\Seeders\RbacSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PhaseABusinessOperationsFoundationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RbacSeeder::class);
    }

    public function test_phase_a_tables_columns_and_rbac_permissions_exist(): void
    {
        foreach ([
            'domains',
            'hosting_services',
            'api_integrations',
            'maintenance_contracts',
            'contracts',
            'service_renewals',
            'renewal_reminder_logs',
            'renewal_reminder_settings',
            'recurring_expenses',
            'expense_entries',
        ] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Missing table {$table}");
        }

        $this->assertTrue(Schema::hasColumn('invoices', 'service_renewal_id'));

        $admin = Role::where('slug', 'admin')->firstOrFail();
        foreach (['domains', 'hosting', 'integrations', 'amc', 'contracts', 'expenses', 'renewals'] as $module) {
            $this->assertTrue(
                Permission::where('module', $module)->exists(),
                "Missing permissions for module {$module}"
            );
            $viewPerm = Permission::where('slug', "{$module}.view")->firstOrFail();
            $this->assertTrue($admin->permissions()->where('permissions.id', $viewPerm->id)->exists());
        }
    }

    public function test_customer_project_relationships_and_encrypted_api_credentials(): void
    {
        $customer = Customer::create([
            'customer_code' => 'CUST-7001',
            'company_name' => 'Bengal Cloud Pvt Ltd',
            'contact_name' => 'Arjun Sen',
            'email' => 'arjun@bengalcloud.test',
            'phone' => '+91 9830011223',
            'status' => 'active',
            'approval_status' => 'approved',
        ]);

        $project = Project::create([
            'project_code' => 'PRJ-7001',
            'customer_id' => $customer->id,
            'title' => 'Cloud & Domain Suite',
            'status' => 'active',
        ]);

        $domain = Domain::create([
            'customer_id' => $customer->id,
            'project_id' => $project->id,
            'domain_name' => 'bengalcloud.test',
            'registrar' => 'GoDaddy',
            'expiry_date' => now()->addDays(25)->toDateString(),
            'renewal_price' => 1299,
        ]);

        $hosting = HostingService::create([
            'customer_id' => $customer->id,
            'project_id' => $project->id,
            'service_name' => 'Production AWS EC2',
            'service_category' => 'hosting',
            'provider' => 'AWS',
            'billing_cycle' => 'monthly',
            'renewal_price' => 4500,
            'expiry_date' => now()->addDays(15)->toDateString(),
        ]);

        $integration = ApiIntegration::create([
            'customer_id' => $customer->id,
            'project_id' => $project->id,
            'integration_name' => 'WhatsApp Business Cloud API',
            'service_category' => 'whatsapp_api',
            'provider' => 'Meta',
            'encrypted_credentials' => ['api_key' => 'SUPER_SECRET_KEY_1234', 'secret' => 'TOP_SECRET_9999'],
            'credential_hint' => '1234',
            'billing_cycle' => 'monthly',
            'renewal_price' => 2500,
            'expiry_date' => now()->addDays(10)->toDateString(),
        ]);

        // Verify raw DB column is encrypted & not plaintext, and hidden from toArray()
        $rawEncrypted = DB::table('api_integrations')->where('id', $integration->id)->value('encrypted_credentials');
        $this->assertNotSame('SUPER_SECRET_KEY_1234', $rawEncrypted);
        $this->assertStringNotContainsString('SUPER_SECRET_KEY_1234', (string) $rawEncrypted);
        $this->assertArrayNotHasKey('encrypted_credentials', $integration->toArray());
        $this->assertSame('SUPER_SECRET_KEY_1234', $integration->fresh()->encrypted_credentials['api_key']);

        $amc = MaintenanceContract::create([
            'customer_id' => $customer->id,
            'project_id' => $project->id,
            'contract_code' => MaintenanceContract::generateCode(),
            'title' => 'Monthly Application Maintenance',
            'billing_cycle' => 'monthly',
            'contract_amount' => 2000,
            'start_date' => now()->toDateString(),
            'next_billing_date' => now()->addMonth()->toDateString(),
        ]);

        $contract = Contract::create([
            'customer_id' => $customer->id,
            'project_id' => $project->id,
            'contract_number' => Contract::generateNumber(),
            'title' => 'Master Services Agreement',
            'contract_type' => 'msa',
            'contract_value' => 150000,
            'status' => 'signed',
        ]);

        $this->assertSame(1, $customer->domains()->count());
        $this->assertSame(1, $customer->hostingServices()->count());
        $this->assertSame(1, $customer->apiIntegrations()->count());
        $this->assertSame(1, $customer->maintenanceContracts()->count());
        $this->assertSame(1, $customer->contracts()->count());
        $this->assertSame(1, $project->domains()->count());

        // ServiceRenewal + unique period constraint + Invoice link
        $renewal = ServiceRenewal::create([
            'customer_id' => $customer->id,
            'project_id' => $project->id,
            'renewable_type' => MaintenanceContract::class,
            'renewable_id' => $amc->id,
            'renewal_number' => ServiceRenewal::generateNumber(),
            'service_category' => 'maintenance_monthly',
            'billing_cycle' => 'monthly',
            'period_start_date' => '2026-12-01',
            'period_end_date' => '2026-12-31',
            'due_date' => '2026-12-31',
            'amount' => 2000,
        ]);

        $invoice = Invoice::create([
            'invoice_number' => Invoice::generateNumber(),
            'customer_id' => $customer->id,
            'project_id' => $project->id,
            'service_renewal_id' => $renewal->id,
            'title' => 'Monthly Maintenance — Dec 2026',
            'currency' => 'INR',
            'subtotal' => 2000,
            'grand_total' => 2000,
            'balance_due' => 2000,
            'invoice_date' => '2026-12-01',
            'due_date' => '2026-12-31',
            'status' => 'issued',
        ]);

        $renewal->update(['invoice_id' => $invoice->id, 'payment_status' => 'invoiced']);
        $this->assertSame($renewal->id, $invoice->serviceRenewal->id);
        $this->assertSame($invoice->id, $renewal->fresh()->invoice->id);

        // Duplicate period for same service must fail at DB level
        $this->expectException(QueryException::class);
        ServiceRenewal::create([
            'customer_id' => $customer->id,
            'renewable_type' => MaintenanceContract::class,
            'renewable_id' => $amc->id,
            'renewal_number' => ServiceRenewal::generateNumber(),
            'service_category' => 'maintenance_monthly',
            'billing_cycle' => 'monthly',
            'period_start_date' => '2026-12-01',
            'period_end_date' => '2026-12-31',
            'due_date' => '2026-12-31',
            'amount' => 2000,
        ]);
    }

    public function test_reminder_settings_logs_and_recurring_expenses_work(): void
    {
        $settings = RenewalReminderSetting::current();
        $this->assertTrue($settings->enabled);
        $this->assertSame([30, 15, 7, 3, 0], $settings->before_intervals);
        $this->assertSame([1, 3, 7], $settings->after_intervals);
        $this->assertSame(7, $settings->recurring_overdue_every_days);

        $expense = RecurringExpense::create([
            'expense_code' => RecurringExpense::generateCode(),
            'title' => 'AWS Production Account',
            'vendor_name' => 'Amazon Web Services',
            'category' => 'cloud_infra',
            'billing_cycle' => 'monthly',
            'estimated_amount' => 12000,
            'next_due_date' => now()->addDays(10)->toDateString(),
        ]);

        $entry = ExpenseEntry::create([
            'recurring_expense_id' => $expense->id,
            'period_start' => '2026-12-01',
            'period_end' => '2026-12-31',
            'actual_amount' => 11850,
            'paid_at' => '2026-12-27',
            'payment_reference' => 'UTR-998877',
        ]);

        $this->assertSame(1, $expense->entries()->count());
        $this->assertSame($expense->id, $entry->recurringExpense->id);
    }
}
