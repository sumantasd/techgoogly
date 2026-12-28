<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\Domain;
use App\Models\Invoice;
use App\Models\PaymentGatewayConfig;
use App\Models\PaymentGatewayTransaction;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\Role;
use App\Models\ServiceRenewal;
use App\Models\User;
use App\Services\Finance\FinancialCalculationService;
use Database\Seeders\PhaseDPaymentGatewaySeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ClientPortalFinancialConsistencyTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $clientUser;
    private User $otherClientUser;
    private Customer $customer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RbacSeeder::class);
        $this->seed(PhaseDPaymentGatewaySeeder::class);

        $adminRole = Role::where('slug', 'admin')->firstOrFail();
        $this->admin = User::factory()->create(['is_active' => true]);
        $this->admin->roles()->sync([$adminRole->id]);

        $custRole = Role::where('slug', 'customer')->firstOrFail();
        $this->clientUser = User::factory()->create(['is_active' => true]);
        $this->clientUser->roles()->sync([$custRole->id]);
        $this->customer = Customer::create([
            'user_id' => $this->clientUser->id,
            'customer_code' => 'CUST-0001',
            'company_name' => 'Subarna Das',
            'contact_name' => 'Subarna Das',
            'email' => 'subarna@example.test',
            'phone' => '9876543210',
            'status' => 'active',
        ]);

        $this->otherClientUser = User::factory()->create(['is_active' => true]);
        $this->otherClientUser->roles()->sync([$custRole->id]);
        Customer::create([
            'user_id' => $this->otherClientUser->id,
            'customer_code' => 'CUST-0002',
            'company_name' => 'Other Client',
            'contact_name' => 'Other',
            'email' => 'other@example.test',
            'phone' => '9876543211',
            'status' => 'active',
        ]);

        PaymentGatewayConfig::where('gateway_code', 'razorpay')->firstOrFail()->update([
            'is_active' => true,
            'is_enabled' => true,
            'mode' => 'test',
            'credentials' => ['key_id' => 'rzp_test_cp', 'key_secret' => 'rzp_secret_cp'],
        ]);
    }

    public function test_dashboard_dues_invoices_payments_and_milestones_are_financially_consistent(): void
    {
        $today = Carbon::create(2026, 12, 28, 0, 0, 0, config('app.timezone'));
        $expiry = Carbon::create(2027, 12, 26, 0, 0, 0, config('app.timezone'));
        Carbon::setTestNow($today);

        try {
            // Project + Milestone Advance Payment (₹10,000 invoiced via INV-CP-ADV)
            $project = Project::create([
                'project_code' => 'PRJ-0001',
                'customer_id' => $this->customer->id,
                'title' => 'Food Delivery App Development',
                'budget' => 25000,
                'currency' => 'INR',
                'status' => 'planning',
            ]);
            $advInv = Invoice::create([
                'invoice_number' => 'INV-CP-ADV',
                'customer_id' => $this->customer->id,
                'project_id' => $project->id,
                'created_by' => $this->admin->id,
                'title' => 'Milestone: Advance Payment',
                'currency' => 'INR',
                'subtotal' => 10000,
                'grand_total' => 10000,
                'paid_amount' => 0,
                'balance_due' => 10000,
                'invoice_date' => $today->toDateString(),
                'due_date' => $today->copy()->addDays(6)->toDateString(),
                'status' => 'sent',
            ]);
            $ms1 = ProjectMilestone::create([
                'project_id' => $project->id,
                'title' => 'Advance Payment',
                'billing_type' => 'percentage',
                'billing_percentage' => 40,
                'billing_amount' => 10000,
                'invoice_id' => $advInv->id,
                'payment_status' => 'invoiced',
                'is_client_visible' => true,
            ]);
            $advInv->update(['project_milestone_id' => $ms1->id]);
            ProjectMilestone::create([
                'project_id' => $project->id,
                'title' => 'Development Completion',
                'billing_type' => 'percentage',
                'billing_percentage' => 30,
                'billing_amount' => 7500,
                'payment_status' => 'unpaid',
                'is_client_visible' => true,
            ]);

            // Future Domain Renewal (Dec 2027) -> NOT eligible on 28 Dec 2026
            $domain = Domain::create([
                'customer_id' => $this->customer->id,
                'domain_name' => 'bongfood.com',
                'expiry_date' => $expiry->toDateString(),
                'billing_cycle' => 'yearly',
                'renewal_price' => 1999,
                'currency' => 'INR',
                'status' => 'active',
            ]);
            $ren = ServiceRenewal::create([
                'renewal_number' => 'REN-CP-02',
                'customer_id' => $this->customer->id,
                'renewable_type' => $domain->getMorphClass(),
                'renewable_id' => $domain->id,
                'service_category' => 'domain_renewal',
                'service_name' => 'bongfood.com',
                'billing_cycle' => 'yearly',
                'period_start_date' => '2027-12-26',
                'period_end_date' => '2028-12-26',
                'due_date' => '2027-12-26',
                'next_expiry_date' => '2028-12-26',
                'amount' => 1999,
                'currency' => 'INR',
                'status' => 'upcoming',
                'payment_status' => 'invoiced',
            ]);
            $renInv = Invoice::create([
                'invoice_number' => 'INV-CP-REN',
                'customer_id' => $this->customer->id,
                'service_renewal_id' => $ren->id,
                'created_by' => $this->admin->id,
                'title' => 'bongfood.com — REN-CP-02',
                'currency' => 'INR',
                'subtotal' => 1999,
                'grand_total' => 1999,
                'paid_amount' => 0,
                'balance_due' => 1999,
                'invoice_date' => $today->toDateString(),
                'due_date' => '2027-12-26',
                'status' => 'issued',
            ]);
            $ren->update(['invoice_id' => $renInv->id]);

            $pendingRenTxn = PaymentGatewayTransaction::create([
                'transaction_uid' => 'TXN-CP-REN',
                'customer_id' => $this->customer->id,
                'invoice_id' => $renInv->id,
                'service_renewal_id' => $ren->id,
                'initiated_by' => $this->clientUser->id,
                'gateway_code' => 'razorpay',
                'mode' => 'test',
                'payment_category' => 'domain_renewal',
                'idempotency_key' => 'idem_cp_ren',
                'gateway_order_id' => 'order_cp_ren',
                'base_amount' => 1999,
                'platform_fee_amount' => 59.97,
                'platform_fee_gst_amount' => 10.79,
                'total_amount' => 2069.76,
                'currency' => 'INR',
                'status' => 'pending',
            ]);

            // Technical activity log sanitized on client dashboard
            ActivityLog::create([
                'user_id' => $this->admin->id,
                'action' => 'customer_partner_assigned',
                'module' => 'customers',
                'description' => 'Assigned partner #12 (replace_primary) to CUST-0001',
                'subject_type' => Customer::class,
                'subject_id' => $this->customer->id,
            ]);

            // 1. Dashboard shows only INV-CP-ADV (₹10,000), excludes INV-CP-REN (₹1,999), sanitizes activity
            $this->actingAs($this->clientUser)
                ->get(route('client.dashboard'))
                ->assertOk()
                ->assertSee('INV-CP-ADV')
                ->assertSee('10,000.00')
                ->assertDontSee('INV-CP-REN')
                ->assertSee('Scheduled / Not Yet Open')
                ->assertSee('Opens 27 Oct 2027')
                ->assertDontSee('Assigned partner #12 (replace_primary)')
                ->assertSee('Account relationship updated');

            // 2. My Invoices hides Pay Now for future renewal INV-CP-REN
            $this->actingAs($this->clientUser)
                ->get(route('client.invoices.index'))
                ->assertOk()
                ->assertSee('INV-CP-ADV')
                ->assertSee('INV-CP-REN')
                ->assertSee('Opens 27 Oct 2027');

            // 3. My Payments shows fee breakdown & hides Resume Checkout on ineligible future renewal
            $this->actingAs($this->clientUser)
                ->get(route('client.payments.index'))
                ->assertOk()
                ->assertSee('Inv 1,999.00 + Fee/GST 70.76')
                ->assertDontSee(route('client.payments.checkout', $pendingRenTxn));

            // 4. Outstanding Dues excludes future renewal & excludes already-invoiced Advance Payment from Unpaid Milestones
            $this->actingAs($this->clientUser)
                ->get(route('client.dues.index'))
                ->assertOk()
                ->assertSee('INR 10,000.00')
                ->assertSee('Development Completion')
                ->assertDontSee('INV-CP-REN')
                ->assertDontSee(route('client.pay.milestone.initiate', $ms1));

            // 5. Partial payment on INV-CP-ADV (₹4,000) updates Project Milestones Total Paid & Remaining
            app(FinancialCalculationService::class)->recordPayment($advInv, $this->admin, [
                'amount' => 4000,
                'payment_method' => 'upi',
                'transaction_reference' => 'UPI-MS-PART',
                'payment_date' => $today->toDateString(),
                'verify_now' => true,
            ]);

            $this->actingAs($this->clientUser)
                ->get('/client/milestones')
                ->assertOk()
                ->assertSee('INR 4,000.00')
                ->assertSee('INR 21,000.00')
                ->assertSee('Pay Remaining');

            // 6. Cross-customer access blocked
            $this->actingAs($this->otherClientUser)
                ->get(route('client.invoices.show', $advInv))
                ->assertForbidden();
        } finally {
            Carbon::setTestNow();
        }
    }
}
