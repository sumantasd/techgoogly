<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\ChannelPartner;
use App\Models\Customer;
use App\Models\Domain;
use App\Models\HostingService;
use App\Models\Invoice;
use App\Models\PartnerCommission;
use App\Models\PaymentGatewayConfig;
use App\Models\PaymentGatewayTransaction;
use App\Models\Role;
use App\Models\ServiceRenewal;
use App\Models\User;
use Database\Seeders\PhaseDPaymentGatewaySeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PartnerDashboardRenewalAlertsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $partnerUser;
    private ChannelPartner $partner;
    private Customer $customer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RbacSeeder::class);
        $this->seed(PhaseDPaymentGatewaySeeder::class);

        $adminRole = Role::where('slug', 'admin')->firstOrFail();
        $this->admin = User::factory()->create(['is_active' => true]);
        $this->admin->roles()->sync([$adminRole->id]);

        $partnerRole = Role::where('slug', 'partner')->firstOrFail();
        $this->partnerUser = User::factory()->create(['is_active' => true]);
        $this->partnerUser->roles()->sync([$partnerRole->id]);
        $this->partner = ChannelPartner::create([
            'user_id' => $this->partnerUser->id,
            'partner_code' => 'PRT-DASH-01',
            'company_name' => 'Dashboard Partner',
            'contact_name' => 'Partner Dash',
            'email' => 'pdash@example.test',
            'status' => 'active',
        ]);

        $this->customer = Customer::create([
            'customer_code' => 'CUST-0001',
            'company_name' => 'Subarna Enterprise',
            'contact_name' => 'Subarna Das',
            'email' => 'subarna@example.test',
            'phone' => '9876543210',
            'primary_partner_id' => $this->partner->id,
            'status' => 'active',
        ]);
        $this->partner->customers()->attach($this->customer->id, [
            'relationship_type' => 'primary',
            'is_active' => true,
            'assigned_at' => now(),
        ]);

        PaymentGatewayConfig::where('gateway_code', 'razorpay')->firstOrFail()->update([
            'is_active' => true,
            'is_enabled' => true,
            'mode' => 'test',
            'credentials' => ['key_id' => 'rzp_test_dash', 'key_secret' => 'rzp_secret_dash'],
        ]);
    }

    public function test_future_renewals_are_excluded_from_actionable_alerts_and_activity_is_sanitized(): void
    {
        $expiry = Carbon::create(2027, 12, 26, 0, 0, 0, config('app.timezone'));
        $today = Carbon::create(2026, 12, 28, 0, 0, 0, config('app.timezone'));
        Carbon::setTestNow($today);

        try {
            $domain = Domain::create([
                'customer_id' => $this->customer->id,
                'domain_name' => 'bongfood.com',
                'expiry_date' => $expiry->toDateString(),
                'billing_cycle' => 'yearly',
                'renewal_price' => 1999,
                'currency' => 'INR',
                'status' => 'active',
            ]);
            $hosting = HostingService::create([
                'customer_id' => $this->customer->id,
                'service_name' => 'Hostinger Cloud Hosting',
                'service_category' => 'hosting',
                'expiry_date' => $expiry->toDateString(),
                'billing_cycle' => 'yearly',
                'renewal_price' => 2999,
                'currency' => 'INR',
                'status' => 'active',
            ]);

            ServiceRenewal::create([
                'renewal_number' => 'REN-2026-0002',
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
            ServiceRenewal::create([
                'renewal_number' => 'REN-2026-0003',
                'customer_id' => $this->customer->id,
                'renewable_type' => $hosting->getMorphClass(),
                'renewable_id' => $hosting->id,
                'service_category' => 'hosting_renewal',
                'service_name' => 'Hostinger Cloud Hosting',
                'billing_cycle' => 'yearly',
                'period_start_date' => '2027-12-26',
                'period_end_date' => '2028-12-26',
                'due_date' => '2027-12-26',
                'next_expiry_date' => '2028-12-26',
                'amount' => 2999,
                'currency' => 'INR',
                'status' => 'upcoming',
                'payment_status' => 'invoiced',
            ]);

            // Technical internal activity log must not leak raw IDs or internal mode
            ActivityLog::create([
                'user_id' => $this->admin->id,
                'action' => 'customer_partner_assigned',
                'module' => 'customers',
                'description' => 'Assigned partner #12 (replace_primary) to CUST-0001',
                'subject_type' => Customer::class,
                'subject_id' => $this->customer->id,
            ]);

            // Commission totals remain accurate
            PartnerCommission::create([
                'commission_code' => 'COM-2026-00001',
                'partner_id' => $this->partner->id,
                'customer_id' => $this->customer->id,
                'commission_type' => 'percentage',
                'commission_rate' => 10,
                'calculation_basis' => 'invoice_total',
                'base_amount' => 10000,
                'commission_amount' => 1000.00,
                'paid_amount' => 0,
                'balance_amount' => 1000.00,
                'currency' => 'INR',
                'status' => 'pending',
            ]);
            PartnerCommission::create([
                'commission_code' => 'COM-2026-00002',
                'partner_id' => $this->partner->id,
                'customer_id' => $this->customer->id,
                'commission_type' => 'percentage',
                'commission_rate' => 10,
                'calculation_basis' => 'invoice_total',
                'base_amount' => 1999,
                'commission_amount' => 199.90,
                'paid_amount' => 0,
                'balance_amount' => 199.90,
                'currency' => 'INR',
                'status' => 'pending',
            ]);

            $this->actingAs($this->partnerUser)
                ->get(route('partner.dashboard'))
                ->assertOk()
                ->assertSee('No eligible renewal alerts right now.')
                ->assertSee('Scheduled Renewals (Not Yet Open)')
                ->assertSee('Opens 27 Oct 2027')
                ->assertSee('Not Yet Open')
                ->assertDontSee('Renew ₹1,999')
                ->assertDontSee('Renew ₹2,999')
                ->assertDontSee('Assigned partner #12 (replace_primary)')
                ->assertSee('Customer assignment updated')
                ->assertSee('1,199.90');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_eligible_renewal_on_exact_opening_date_and_pending_txn_shows_continue_payment(): void
    {
        $expiry = Carbon::create(2027, 12, 26, 0, 0, 0, config('app.timezone'));
        $openingDate = $expiry->copy()->subDays(60); // 2027-10-27
        Carbon::setTestNow($openingDate);

        try {
            $domain = Domain::create([
                'customer_id' => $this->customer->id,
                'domain_name' => 'eligible-dash.com',
                'expiry_date' => $expiry->toDateString(),
                'billing_cycle' => 'yearly',
                'renewal_price' => 1999,
                'currency' => 'INR',
                'status' => 'active',
            ]);
            $inv = Invoice::create([
                'invoice_number' => 'INV-DASH-01',
                'customer_id' => $this->customer->id,
                'created_by' => $this->admin->id,
                'title' => 'Eligible Renewal',
                'currency' => 'INR',
                'subtotal' => 1999,
                'grand_total' => 1999,
                'paid_amount' => 0,
                'balance_due' => 1999,
                'invoice_date' => $openingDate->toDateString(),
                'due_date' => $expiry->toDateString(),
                'status' => 'issued',
            ]);
            $ren = ServiceRenewal::create([
                'renewal_number' => 'REN-DASH-01',
                'customer_id' => $this->customer->id,
                'invoice_id' => $inv->id,
                'renewable_type' => $domain->getMorphClass(),
                'renewable_id' => $domain->id,
                'service_category' => 'domain_renewal',
                'service_name' => 'eligible-dash.com',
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
            $inv->update(['service_renewal_id' => $ren->id]);

            $txn = PaymentGatewayTransaction::create([
                'transaction_uid' => 'TXN-DASH-01',
                'customer_id' => $this->customer->id,
                'invoice_id' => $inv->id,
                'service_renewal_id' => $ren->id,
                'initiated_by' => $this->partnerUser->id,
                'gateway_code' => 'razorpay',
                'mode' => 'test',
                'payment_category' => 'domain_renewal',
                'idempotency_key' => 'idem_dash_01',
                'gateway_order_id' => 'order_dash_01',
                'base_amount' => 1999,
                'total_amount' => 1999,
                'currency' => 'INR',
                'status' => 'pending',
                'expires_at' => $openingDate->copy()->addMinutes(30),
            ]);

            $this->actingAs($this->partnerUser)
                ->get(route('partner.dashboard'))
                ->assertOk()
                ->assertSee('REN-DASH-01')
                ->assertSee('Continue Payment ₹1,999')
                ->assertSee(route('partner.payments.checkout', $txn));

            // Paid renewal does not appear in Renewal Alerts
            $inv->update(['status' => 'paid', 'paid_amount' => 1999, 'balance_due' => 0]);
            $ren->update(['payment_status' => 'paid', 'status' => 'renewed']);

            $this->actingAs($this->partnerUser)
                ->get(route('partner.dashboard'))
                ->assertOk()
                ->assertSee('No eligible renewal alerts right now.')
                ->assertDontSee('Continue Payment ₹1,999');
        } finally {
            Carbon::setTestNow();
        }
    }
}
