<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Domain;
use App\Models\EmailLog;
use App\Models\Invoice;
use App\Models\MaintenanceContract;
use App\Models\Payment;
use App\Models\RenewalReminderLog;
use App\Models\Role;
use App\Models\ServiceRenewal;
use App\Models\User;
use App\Services\Finance\FinancialCalculationService;
use App\Services\Operations\RenewalBillingService;
use App\Services\Operations\RenewalLifecycleService;
use App\Services\Operations\RenewalReminderService;
use Database\Seeders\EmailSystemSeeder;
use Database\Seeders\RbacSeeder;
use Database\Seeders\RenewalEmailTemplatesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PhaseCRenewalAndBillingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RbacSeeder::class);
        $this->seed(EmailSystemSeeder::class);
        $this->seed(RenewalEmailTemplatesSeeder::class);
    }

    private function makeUser(string $roleSlug, string $email): User
    {
        $role = Role::where('slug', $roleSlug)->firstOrFail();
        $user = User::create([
            'name' => ucfirst($roleSlug) . ' User',
            'email' => $email,
            'role' => $role->name,
            'status' => 'active',
            'is_active' => true,
            'password' => Hash::make('Secret123!'),
        ]);
        $user->roles()->sync([$role->id]);
        return $user;
    }

    public function test_monthly_maintenance_creates_independent_periods_and_invoices_without_duplicates(): void
    {
        $admin = $this->makeUser('admin', 'ren-admin@techgoogly.test');
        $customer = Customer::create([
            'customer_code' => 'CUST-9101',
            'company_name' => 'AMC Client Pvt Ltd',
            'contact_name' => 'Riya Sen',
            'email' => 'riya@amcclient.test',
            'phone' => '+91 9830011999',
            'status' => 'active',
            'approval_status' => 'approved',
        ]);

        $amc = MaintenanceContract::create([
            'customer_id' => $customer->id,
            'contract_code' => MaintenanceContract::generateCode(),
            'title' => 'Monthly Care Plan',
            'billing_cycle' => 'monthly',
            'contract_amount' => 2000,
            'currency' => 'INR',
            'start_date' => '2026-11-01',
            'next_billing_date' => '2026-11-01',
            'auto_generate_invoice' => true,
            'status' => 'active',
        ]);

        $lifecycle = app(RenewalLifecycleService::class);
        $billing = app(RenewalBillingService::class);

        // Period 1: Nov 2026
        $r1 = $lifecycle->ensureMaintenanceBillingPeriod($amc);
        $this->assertNotNull($r1);
        $this->assertSame('2026-11-01', $r1->period_start_date->toDateString());
        $this->assertSame('2026-11-30', $r1->period_end_date->toDateString());
        $this->assertNotNull($r1->invoice_id);
        $this->assertSame('2026-12-01', $amc->fresh()->next_billing_date->toDateString());

        // Calling generateInvoiceForRenewal again must return same invoice (zero duplicates)
        $inv1Again = $billing->generateInvoiceForRenewal($r1, $admin);
        $this->assertSame($r1->invoice_id, $inv1Again->id);
        $this->assertSame(1, Invoice::where('service_renewal_id', $r1->id)->count());

        // Period 2: Dec 2026 (Month 1 remains unpaid & independent)
        $r2 = $lifecycle->ensureMaintenanceBillingPeriod($amc->fresh());
        $this->assertNotNull($r2);
        $this->assertSame('2026-12-01', $r2->period_start_date->toDateString());
        $this->assertSame('2026-12-31', $r2->period_end_date->toDateString());
        $this->assertNotSame($r1->invoice_id, $r2->invoice_id);
        $this->assertSame('overdue', $r1->fresh()->payment_status);
    }

    public function test_reminder_schedule_idempotency_and_stop_on_payment(): void
    {
        config([
            'zoho_cpaas.enabled' => true,
            'zoho_cpaas.api_url' => 'https://cpaas.zoho.in/v1.1/email',
            'zoho_cpaas.api_token' => 'fake-renewal-token',
            'zoho_cpaas.from_email' => 'notifications@techgoogly.com',
            'queue.default' => 'sync',
        ]);

        Http::fake([
            'https://cpaas.zoho.in/v1.1/email' => Http::response([
                'data' => [['code' => 'EM_104', 'message' => 'Email request received']],
                'request_id' => 'req-ren-01',
            ], 201),
        ]);

        $admin = $this->makeUser('admin', 'ren2-admin@techgoogly.test');
        $customer = Customer::create([
            'customer_code' => 'CUST-9201',
            'company_name' => 'Domain Client Ltd',
            'contact_name' => 'Vikram Das',
            'email' => 'vikram@domainclient.test',
            'phone' => '+91 9830088776',
            'status' => 'active',
            'approval_status' => 'approved',
        ]);

        $domain = Domain::create([
            'customer_id' => $customer->id,
            'domain_name' => 'domainclient.test',
            'expiry_date' => '2026-12-31',
            'billing_cycle' => 'yearly',
            'renewal_price' => 1500,
            'currency' => 'INR',
            'reminders_enabled' => true,
            'status' => 'active',
        ]);

        $lifecycle = app(RenewalLifecycleService::class);
        $reminders = app(RenewalReminderService::class);
        $billing = app(RenewalBillingService::class);
        $calc = app(FinancialCalculationService::class);

        // Sync 30 days before expiry (2026-12-01)
        $created = $lifecycle->syncUpcomingRenewals(Carbon::parse('2026-12-01'));
        $this->assertSame(1, $created);
        $renewal = ServiceRenewal::firstOrFail();

        // 30d before reminder sends once; running again same day sends 0
        $res1 = $reminders->processDueReminders(Carbon::parse('2026-12-01'));
        $this->assertSame(1, $res1['queued']);
        $resDup = $reminders->processDueReminders(Carbon::parse('2026-12-01'));
        $this->assertSame(0, $resDup['queued']);

        // 15d, 7d, 3d, 0d, overdue 1d, overdue 14d (7+7)
        foreach (['2026-12-16', '2026-12-24', '2026-12-28', '2026-12-31', '2027-01-01', '2027-01-14'] as $d) {
            $r = $reminders->processDueReminders(Carbon::parse($d));
            $this->assertSame(1, $r['queued'], "Expected 1 reminder queued on {$d}");
        }
        $this->assertSame(7, RenewalReminderLog::where('service_renewal_id', $renewal->id)->count());

        // Generate invoice & record verified payment -> stops reminders & advances domain expiry
        $invoice = $billing->generateInvoiceForRenewal($renewal->fresh(), $admin);
        $payment = Payment::create([
            'payment_reference' => Payment::generateReference(),
            'invoice_id' => $invoice->id,
            'customer_id' => $customer->id,
            'recorded_by' => $admin->id,
            'amount' => 1500,
            'currency' => 'INR',
            'payment_method' => 'upi',
            'payment_date' => '2027-01-15',
            'status' => 'pending',
        ]);
        $calc->verifyPayment($payment, $admin);

        $renewal->refresh();
        $this->assertSame('paid', $renewal->payment_status);
        $this->assertNotNull($renewal->reminders_stopped_at);
        $this->assertSame('paid', $renewal->stop_reason);
        $this->assertSame('2027-12-31', $domain->fresh()->expiry_date->toDateString());

        // Subsequent reminder run sends 0
        $afterPaid = $reminders->processDueReminders(Carbon::parse('2027-01-21'));
        $this->assertSame(0, $afterPaid['queued']);
    }

    public function test_admin_renewal_ui_and_rbac_isolation(): void
    {
        $admin = $this->makeUser('admin', 'ui-admin@techgoogly.test');
        $customer = $this->makeUser('customer', 'ui-cust@techgoogly.test');

        $this->actingAs($admin)->get(route('admin.renewals.index'))->assertOk()->assertSee('Renewal Dashboard');
        $this->actingAs($admin)->get(route('admin.renewals.settings'))->assertOk()->assertSee('Reminder Settings');
        $this->actingAs($customer)->get(route('admin.renewals.index'))->assertForbidden();
    }
}
