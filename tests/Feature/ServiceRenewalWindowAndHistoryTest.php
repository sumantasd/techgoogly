<?php

namespace Tests\Feature;

use App\Models\ApiIntegration;
use App\Models\ChannelPartner;
use App\Models\Customer;
use App\Models\Domain;
use App\Models\HostingService;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\MaintenanceContract;
use App\Models\Payment;
use App\Models\PaymentGatewayConfig;
use App\Models\PaymentGatewayTransaction;
use App\Models\Receipt;
use App\Models\Role;
use App\Models\ServiceRenewal;
use App\Models\User;
use App\Services\Finance\FinancialCalculationService;
use App\Services\Operations\RenewalLifecycleService;
use App\Services\Payments\CentralPaymentService;
use Database\Seeders\PhaseDPaymentGatewaySeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ServiceRenewalWindowAndHistoryTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $partnerUser;
    private User $otherPartnerUser;
    private User $clientUser;
    private User $otherClientUser;
    private ChannelPartner $partner;
    private Customer $customer;
    private Customer $otherCustomer;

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
            'partner_code' => 'PRT-WIN-01',
            'company_name' => 'Window Partner',
            'contact_name' => 'Partner One',
            'email' => 'pwin1@example.test',
            'status' => 'active',
        ]);

        $this->otherPartnerUser = User::factory()->create(['is_active' => true]);
        $this->otherPartnerUser->roles()->sync([$partnerRole->id]);
        ChannelPartner::create([
            'user_id' => $this->otherPartnerUser->id,
            'partner_code' => 'PRT-WIN-02',
            'company_name' => 'Other Partner',
            'contact_name' => 'Partner Two',
            'email' => 'pwin2@example.test',
            'status' => 'active',
        ]);

        $custRole = Role::where('slug', 'customer')->firstOrFail();
        $this->clientUser = User::factory()->create(['is_active' => true]);
        $this->clientUser->roles()->sync([$custRole->id]);
        $this->customer = Customer::create([
            'user_id' => $this->clientUser->id,
            'customer_code' => 'CUST-WIN-01',
            'company_name' => 'Win Client Co',
            'contact_name' => 'Client One',
            'email' => 'cwin1@example.test',
            'phone' => '9876543210',
            'primary_partner_id' => $this->partner->id,
            'status' => 'active',
        ]);
        $this->partner->customers()->attach($this->customer->id, [
            'relationship_type' => 'primary',
            'is_active' => true,
            'assigned_at' => now(),
        ]);

        $this->otherClientUser = User::factory()->create(['is_active' => true]);
        $this->otherClientUser->roles()->sync([$custRole->id]);
        $this->otherCustomer = Customer::create([
            'user_id' => $this->otherClientUser->id,
            'customer_code' => 'CUST-WIN-02',
            'company_name' => 'Other Client Co',
            'contact_name' => 'Client Two',
            'email' => 'cwin2@example.test',
            'phone' => '9876543211',
            'status' => 'active',
        ]);

        PaymentGatewayConfig::where('gateway_code', 'razorpay')->firstOrFail()->update([
            'is_active' => true,
            'is_enabled' => true,
            'mode' => 'test',
            'credentials' => ['key_id' => 'rzp_test_win', 'key_secret' => 'rzp_secret_win'],
        ]);
    }

    public function test_strict_60_day_window_across_domain_hosting_ssl_api_and_maintenance(): void
    {
        $lifecycle = app(RenewalLifecycleService::class);
        $expiry = Carbon::create(2027, 12, 26, 0, 0, 0, config('app.timezone'));

        $domain = Domain::create([
            'customer_id' => $this->customer->id,
            'domain_name' => 'strict60.in',
            'expiry_date' => $expiry->toDateString(),
            'billing_cycle' => 'yearly',
            'renewal_price' => 1499,
            'currency' => 'INR',
            'status' => 'active',
        ]);
        $hosting = HostingService::create([
            'customer_id' => $this->customer->id,
            'service_name' => 'Cloud VPS',
            'service_category' => 'hosting',
            'expiry_date' => $expiry->toDateString(),
            'billing_cycle' => 'yearly',
            'renewal_price' => 4999,
            'currency' => 'INR',
            'status' => 'active',
        ]);
        $ssl = HostingService::create([
            'customer_id' => $this->customer->id,
            'service_name' => 'Wildcard SSL',
            'service_category' => 'ssl',
            'expiry_date' => $expiry->toDateString(),
            'billing_cycle' => 'yearly',
            'renewal_price' => 2999,
            'currency' => 'INR',
            'status' => 'active',
        ]);
        $api = ApiIntegration::create([
            'customer_id' => $this->customer->id,
            'integration_name' => 'WhatsApp API',
            'service_category' => 'whatsapp_api',
            'expiry_date' => $expiry->toDateString(),
            'billing_cycle' => 'yearly',
            'renewal_price' => 3999,
            'currency' => 'INR',
            'status' => 'active',
        ]);
        $amc = MaintenanceContract::create([
            'customer_id' => $this->customer->id,
            'contract_code' => 'AMC-60-01',
            'title' => 'Annual AMC',
            'start_date' => '2026-12-26',
            'end_date' => $expiry->toDateString(),
            'next_billing_date' => $expiry->toDateString(),
            'billing_cycle' => 'yearly',
            'contract_amount' => 12000,
            'currency' => 'INR',
            'status' => 'active',
        ]);

        $day61Before = $expiry->copy()->subDays(61); // 2027-10-26
        $day60Before = $expiry->copy()->subDays(60); // 2027-10-27

        foreach ([$domain, $hosting, $ssl, $api, $amc] as $svc) {
            $e61 = $lifecycle->renewalEligibility($svc, $day61Before);
            $this->assertFalse($e61['is_eligible']);
            $this->assertSame(1, $e61['days_until_window']);
            $this->assertSame('2027-10-27', $e61['renewal_available_from']->toDateString());

            $e60 = $lifecycle->renewalEligibility($svc, $day60Before);
            $this->assertTrue($e60['is_eligible']);
            $this->assertSame(0, $e60['days_until_window']);
        }

        // Server-side controller rejection when 61 days before expiry
        Carbon::setTestNow($day61Before);
        try {
            $this->actingAs($this->partnerUser)
                ->post(route('partner.services.renew', [$this->customer->id, 'domain', $domain->id]))
                ->assertSessionHasErrors('renewal');

            $this->actingAs($this->partnerUser)
                ->get(route('partner.services.show', [$this->customer->id, 'domain', $domain->id]))
                ->assertOk()
                ->assertSee('27 Oct 2027')
                ->assertDontSee('Renew Now');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_successful_renewal_closes_next_year_window_and_prevents_duplicate_or_repayment(): void
    {
        $expiry = Carbon::create(2027, 12, 26, 0, 0, 0, config('app.timezone'));
        $day60Before = $expiry->copy()->subDays(60); // 2027-10-27
        Carbon::setTestNow($day60Before);

        try {
            $domain = Domain::create([
                'customer_id' => $this->customer->id,
                'domain_name' => 'nextyear.com',
                'expiry_date' => $expiry->toDateString(),
                'billing_cycle' => 'yearly',
                'renewal_price' => 1999,
                'currency' => 'INR',
                'status' => 'active',
            ]);

            Http::fake([
                'https://api.razorpay.com/v1/orders' => Http::response(['id' => 'order_ny_1', 'amount' => 199900], 200),
                'https://api.razorpay.com/v1/payments/pay_ny_1' => Http::response([
                    'id' => 'pay_ny_1',
                    'order_id' => 'order_ny_1',
                    'status' => 'captured',
                    'amount' => 199900,
                    'currency' => 'INR',
                ], 200),
            ]);

            // 1. Partner initiates renewal inside 60-day window -> creates 1 renewal, 1 invoice, 1 pending txn
            $this->actingAs($this->partnerUser)
                ->post(route('partner.services.renew', [$this->customer->id, 'domain', $domain->id]))
                ->assertRedirect();

            // 2. Repeated click reuses existing renewal, invoice, and pending order
            $this->actingAs($this->partnerUser)
                ->post(route('partner.services.renew', [$this->customer->id, 'domain', $domain->id]))
                ->assertRedirect();

            $this->assertSame(1, ServiceRenewal::where('renewable_id', $domain->id)->count());
            $this->assertSame(1, PaymentGatewayTransaction::count());

            $txn = PaymentGatewayTransaction::firstOrFail();
            $sig = hash_hmac('sha256', 'order_ny_1|pay_ny_1', 'rzp_secret_win');
            $this->actingAs($this->partnerUser)
                ->post(route('partner.payments.callback', $txn), [
                    'razorpay_order_id' => 'order_ny_1',
                    'razorpay_payment_id' => 'pay_ny_1',
                    'razorpay_signature' => $sig,
                ])
                ->assertRedirect();

            $domain->refresh();
            $this->assertSame('2028-12-26', $domain->expiry_date->toDateString());

            // 3. Next year's renewal window (2028-10-27) is closed today (2027-10-27)
            $eligibility = app(RenewalLifecycleService::class)->renewalEligibility($domain, $day60Before);
            $this->assertFalse($eligibility['is_eligible']);
            $this->assertSame('2028-10-27', $eligibility['renewal_available_from']->toDateString());

            // 4. Attempting to renew again immediately is rejected server-side
            $this->actingAs($this->partnerUser)
                ->post(route('partner.services.renew', [$this->customer->id, 'domain', $domain->id]))
                ->assertSessionHasErrors('renewal');

            // 5. Fully paid renewal cannot be paid again
            $renewal = ServiceRenewal::firstOrFail();
            $this->expectException(ValidationException::class);
            app(CentralPaymentService::class)->initiateRenewalPayment($renewal->fresh(), $this->partnerUser);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_service_history_partial_payments_pdfs_and_strict_authorization(): void
    {
        $domain = Domain::create([
            'customer_id' => $this->customer->id,
            'domain_name' => 'history.in',
            'expiry_date' => now()->addDays(20)->toDateString(),
            'billing_cycle' => 'yearly',
            'renewal_price' => 2000,
            'currency' => 'INR',
            'status' => 'active',
        ]);

        $renewal = ServiceRenewal::create([
            'renewal_number' => 'REN-HIST-01',
            'customer_id' => $this->customer->id,
            'renewable_type' => $domain->getMorphClass(),
            'renewable_id' => $domain->id,
            'service_category' => 'domain_renewal',
            'service_name' => 'history.in',
            'billing_cycle' => 'yearly',
            'period_start_date' => now()->subYear()->toDateString(),
            'period_end_date' => now()->addDays(20)->toDateString(),
            'due_date' => now()->addDays(20)->toDateString(),
            'next_expiry_date' => now()->addYear()->addDays(20)->toDateString(),
            'amount' => 2000,
            'currency' => 'INR',
            'status' => 'upcoming',
            'payment_status' => 'invoiced',
        ]);

        $invoice = Invoice::create([
            'invoice_number' => 'INV-HIST-01',
            'customer_id' => $this->customer->id,
            'service_renewal_id' => $renewal->id,
            'created_by' => $this->admin->id,
            'title' => 'History Domain Renewal',
            'currency' => 'INR',
            'subtotal' => 2000,
            'grand_total' => 2000,
            'paid_amount' => 0,
            'balance_due' => 2000,
            'invoice_date' => now()->toDateString(),
            'due_date' => now()->addDays(20)->toDateString(),
            'status' => 'issued',
        ]);
        InvoiceItem::create([
            'invoice_id' => $invoice->id,
            'item_name' => 'history.in',
            'quantity' => 1,
            'unit_price' => 2000,
            'line_total' => 2000,
        ]);
        $renewal->update(['invoice_id' => $invoice->id]);

        // Failed attempt must not create a receipt
        PaymentGatewayTransaction::create([
            'transaction_uid' => 'TXN-HIST-FAIL',
            'customer_id' => $this->customer->id,
            'invoice_id' => $invoice->id,
            'service_renewal_id' => $renewal->id,
            'initiated_by' => $this->partnerUser->id,
            'gateway_code' => 'razorpay',
            'mode' => 'test',
            'payment_category' => 'domain_renewal',
            'idempotency_key' => 'k_fail_hist',
            'gateway_order_id' => 'order_fail_hist',
            'base_amount' => 2000,
            'total_amount' => 2000,
            'currency' => 'INR',
            'status' => 'failed',
            'failure_reason' => 'Card declined',
        ]);
        $this->assertSame(0, Receipt::where('invoice_id', $invoice->id)->count());

        // Partial verified payment 1 (₹1,000) -> generates Receipt 1
        $calc = app(FinancialCalculationService::class);
        $p1 = $calc->recordPayment($invoice, $this->admin, [
            'amount' => 1000,
            'payment_method' => 'upi',
            'transaction_reference' => 'UPI-PART-1',
            'payment_date' => now()->toDateString(),
            'verify_now' => true,
        ]);
        $receipt1 = $p1->receipt()->firstOrFail();

        // Partner & Client service details show history, timeline, and partial payment
        $this->actingAs($this->partnerUser)
            ->get(route('partner.services.show', [$this->customer->id, 'domain', $domain->id]))
            ->assertOk()
            ->assertSee('Payment &amp; Renewal History', false)
            ->assertSee('Service Lifecycle Timeline')
            ->assertSee('INV-HIST-01')
            ->assertSee('REN-HIST-01')
            ->assertSee($receipt1->receipt_number);

        $this->actingAs($this->clientUser)
            ->get(route('client.renewals.index'))
            ->assertOk()
            ->assertSee('history.in');

        $this->actingAs($this->clientUser)
            ->get(route('client.services.show', ['domain', $domain->id]))
            ->assertOk()
            ->assertSee('INV-HIST-01')
            ->assertSee($receipt1->receipt_number);

        // Partner & Client PDF downloads work
        $this->actingAs($this->partnerUser)->get(route('partner.invoices.pdf', $invoice))->assertOk();
        $this->actingAs($this->partnerUser)->get(route('partner.receipts.pdf', $receipt1))->assertOk();
        $this->actingAs($this->clientUser)->get(route('client.invoices.pdf', $invoice))->assertOk();
        $this->actingAs($this->clientUser)->get(route('client.receipts.pdf', $receipt1))->assertOk();

        // Cross-partner and cross-customer access blocked (IDOR)
        $this->actingAs($this->otherPartnerUser)->get(route('partner.services.show', [$this->customer->id, 'domain', $domain->id]))->assertForbidden();
        $this->actingAs($this->otherPartnerUser)->get(route('partner.invoices.pdf', $invoice))->assertForbidden();
        $this->actingAs($this->otherPartnerUser)->get(route('partner.receipts.pdf', $receipt1))->assertForbidden();

        $this->actingAs($this->otherClientUser)->get(route('client.services.show', ['domain', $domain->id]))->assertNotFound();
        $this->actingAs($this->otherClientUser)->get(route('client.invoices.pdf', $invoice))->assertForbidden();
        $this->actingAs($this->otherClientUser)->get(route('client.receipts.pdf', $receipt1))->assertForbidden();
    }

    public function test_partner_upcoming_renewals_hides_pay_renewal_before_60_day_window_and_shows_when_eligible(): void
    {
        $expiry = Carbon::create(2027, 12, 26, 0, 0, 0, config('app.timezone'));
        $domain = Domain::create([
            'customer_id' => $this->customer->id,
            'domain_name' => 'upcoming-test.com',
            'expiry_date' => $expiry->toDateString(),
            'billing_cycle' => 'yearly',
            'renewal_price' => 1999,
            'currency' => 'INR',
            'status' => 'active',
        ]);
        $renewal = ServiceRenewal::create([
            'renewal_number' => 'REN-UP-01',
            'customer_id' => $this->customer->id,
            'renewable_type' => $domain->getMorphClass(),
            'renewable_id' => $domain->id,
            'service_category' => 'domain_renewal',
            'service_name' => 'upcoming-test.com',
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

        // 61 days before expiry: Upcoming Renewals shows Renewal Not Yet Open, NO Pay Renewal button
        Carbon::setTestNow($expiry->copy()->subDays(61));
        try {
            $this->actingAs($this->partnerUser)
                ->get(route('partner.services.renewals', ['filter' => 'upcoming']))
                ->assertOk()
                ->assertSee('Renewal Not Yet Open')
                ->assertSee('Renewal opens 27 Oct 2027')
                ->assertDontSee('Pay Renewal');

            // Direct POST to partner.renewals.pay is rejected server-side
            $this->actingAs($this->partnerUser)
                ->post(route('partner.renewals.pay', $renewal))
                ->assertSessionHasErrors('renewal');
        } finally {
            Carbon::setTestNow();
        }

        // Exactly 60 days before expiry: Upcoming Renewals shows Renewal Available + Pay Renewal
        Carbon::setTestNow($expiry->copy()->subDays(60));
        try {
            $this->actingAs($this->partnerUser)
                ->get(route('partner.services.renewals', ['filter' => 'upcoming']))
                ->assertOk()
                ->assertSee('Renewal Available')
                ->assertSee('Pay Renewal');
        } finally {
            Carbon::setTestNow();
        }
    }
}
