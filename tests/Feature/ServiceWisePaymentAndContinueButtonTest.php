<?php

namespace Tests\Feature;

use App\Models\ChannelPartner;
use App\Models\Customer;
use App\Models\Domain;
use App\Models\HostingService;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\PaymentGatewayConfig;
use App\Models\PaymentGatewayTransaction;
use App\Models\Role;
use App\Models\ServiceRenewal;
use App\Models\User;
use App\Services\Finance\FinancialCalculationService;
use App\Services\Payments\CentralPaymentService;
use Database\Seeders\PhaseDPaymentGatewaySeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ServiceWisePaymentAndContinueButtonTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $partnerUser;
    private User $otherPartnerUser;
    private User $clientUser;
    private User $otherClientUser;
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
            'partner_code' => 'PRT-SW-01',
            'company_name' => 'ServiceWise Partner',
            'contact_name' => 'Partner SW',
            'email' => 'psw1@example.test',
            'status' => 'active',
        ]);

        $this->otherPartnerUser = User::factory()->create(['is_active' => true]);
        $this->otherPartnerUser->roles()->sync([$partnerRole->id]);
        ChannelPartner::create([
            'user_id' => $this->otherPartnerUser->id,
            'partner_code' => 'PRT-SW-02',
            'company_name' => 'Other SW Partner',
            'contact_name' => 'Partner SW2',
            'email' => 'psw2@example.test',
            'status' => 'active',
        ]);

        $custRole = Role::where('slug', 'customer')->firstOrFail();
        $this->clientUser = User::factory()->create(['is_active' => true]);
        $this->clientUser->roles()->sync([$custRole->id]);
        $this->customer = Customer::create([
            'user_id' => $this->clientUser->id,
            'customer_code' => 'CUST-SW-01',
            'company_name' => 'SW Client',
            'contact_name' => 'Client SW',
            'email' => 'csw1@example.test',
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
        Customer::create([
            'user_id' => $this->otherClientUser->id,
            'customer_code' => 'CUST-SW-02',
            'company_name' => 'Other SW Client',
            'contact_name' => 'Client SW2',
            'email' => 'csw2@example.test',
            'phone' => '9876543211',
            'status' => 'active',
        ]);

        PaymentGatewayConfig::where('gateway_code', 'razorpay')->firstOrFail()->update([
            'is_active' => true,
            'is_enabled' => true,
            'mode' => 'test',
            'credentials' => ['key_id' => 'rzp_test_sw', 'key_secret' => 'rzp_secret_sw'],
        ]);
    }

    public function test_domain_paid_keeps_hosting_unpaid_and_hosting_pending_order_shows_continue_payment(): void
    {
        $domain = Domain::create([
            'customer_id' => $this->customer->id,
            'domain_name' => 'paid-domain.in',
            'expiry_date' => now()->addYear()->toDateString(),
            'billing_cycle' => 'yearly',
            'renewal_price' => 1999,
            'currency' => 'INR',
            'status' => 'pending_payment',
        ]);
        $hosting = HostingService::create([
            'customer_id' => $this->customer->id,
            'service_name' => 'Hostinger Cloud Hosting',
            'service_category' => 'hosting',
            'expiry_date' => now()->addYear()->toDateString(),
            'billing_cycle' => 'yearly',
            'renewal_price' => 2999,
            'currency' => 'INR',
            'status' => 'pending_payment',
        ]);

        $domInv = Invoice::create([
            'invoice_number' => 'INV-DOM-SW1',
            'customer_id' => $this->customer->id,
            'billable_type' => $domain->getMorphClass(),
            'billable_id' => $domain->id,
            'created_by' => $this->admin->id,
            'title' => 'Domain Initial',
            'currency' => 'INR',
            'subtotal' => 1999,
            'grand_total' => 1999,
            'paid_amount' => 0,
            'balance_due' => 1999,
            'invoice_date' => now()->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
            'status' => 'sent',
        ]);

        $hostInv = Invoice::create([
            'invoice_number' => 'INV-HOST-SW1',
            'customer_id' => $this->customer->id,
            'billable_type' => $hosting->getMorphClass(),
            'billable_id' => $hosting->id,
            'created_by' => $this->admin->id,
            'title' => 'Hosting Initial',
            'currency' => 'INR',
            'subtotal' => 2999,
            'grand_total' => 2999,
            'paid_amount' => 0,
            'balance_due' => 2999,
            'invoice_date' => now()->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
            'status' => 'issued',
        ]);

        // Pending Razorpay order on Hosting invoice
        $hostTxn = PaymentGatewayTransaction::create([
            'transaction_uid' => 'TXN-HOST-SW1',
            'customer_id' => $this->customer->id,
            'invoice_id' => $hostInv->id,
            'initiated_by' => $this->partnerUser->id,
            'gateway_code' => 'razorpay',
            'mode' => 'test',
            'payment_category' => 'hosting_renewal',
            'idempotency_key' => 'idem_host_sw1',
            'gateway_order_id' => 'order_host_sw1',
            'base_amount' => 2999,
            'total_amount' => 2999,
            'currency' => 'INR',
            'status' => 'pending',
            'expires_at' => now()->addMinutes(20),
        ]);

        // Pay Domain invoice only -> Domain becomes active & paid, Hosting stays pending_payment & unpaid
        app(FinancialCalculationService::class)->recordPayment($domInv, $this->admin, [
            'amount' => 1999,
            'payment_method' => 'upi',
            'transaction_reference' => 'UPI-DOM-1',
            'payment_date' => now()->toDateString(),
            'verify_now' => true,
        ]);

        $this->assertSame('active', $domain->fresh()->status);
        $this->assertSame('paid', $domInv->fresh()->status);
        $this->assertSame('pending_payment', $hosting->fresh()->status);
        $this->assertSame('issued', $hostInv->fresh()->status);
        $this->assertEquals(2999.00, (float) $hostInv->fresh()->balance_due);

        // Paid Domain service details must NOT show Pay Now
        $this->actingAs($this->partnerUser)
            ->get(route('partner.services.show', [$this->customer->id, 'domain', $domain->id]))
            ->assertOk()
            ->assertDontSee('Pay Now')
            ->assertDontSee('Continue Payment');

        // Unpaid Hosting service details show Continue Payment on Partner & Client portals
        $this->actingAs($this->partnerUser)
            ->get(route('partner.services.show', [$this->customer->id, 'hosting', $hosting->id]))
            ->assertOk()
            ->assertSee('Continue Payment');

        $this->actingAs($this->clientUser)
            ->get(route('client.services.show', ['hosting', $hosting->id]))
            ->assertOk()
            ->assertSee('Continue Payment');

        // Clicking Continue Payment reuses existing active order (0 new Razorpay API calls)
        Http::fake([
            'https://api.razorpay.com/v1/orders' => Http::response(['id' => 'order_host_sw2', 'amount' => 299900], 200),
        ]);
        $this->actingAs($this->partnerUser)
            ->post(route('partner.invoices.pay', $hostInv))
            ->assertRedirect(route('partner.payments.checkout', $hostTxn));
        Http::assertNothingSent();

        // Ownership checks: other partner & other customer get 403
        $this->actingAs($this->otherPartnerUser)
            ->post(route('partner.invoices.pay', $hostInv))
            ->assertForbidden();
        $this->actingAs($this->otherClientUser)
            ->post(route('client.pay.invoice.initiate', $hostInv))
            ->assertForbidden();

        // Expired pending order allows safe retry
        $hostTxn->update(['expires_at' => now()->subMinute()]);

        $this->actingAs($this->partnerUser)
            ->post(route('partner.invoices.pay', $hostInv))
            ->assertRedirect();

        $this->assertSame('abandoned', $hostTxn->fresh()->status);
        $this->assertSame(1, PaymentGatewayTransaction::where('invoice_id', $hostInv->id)->where('status', 'pending')->count());
    }

    public function test_initial_hosting_creation_does_not_generate_future_renewal_invoice_and_partial_payment_shows_remaining_balance(): void
    {
        $this->actingAs($this->admin)->post(route('admin.hosting.store'), [
            'customer_id' => $this->customer->id,
            'service_name' => 'Initial Hosting Plan',
            'service_category' => 'hosting',
            'server_type' => 'cloud',
            'expiry_date' => now()->addYear()->toDateString(),
            'billing_cycle' => 'yearly',
            'renewal_price' => 2999,
            'currency' => 'INR',
            'status' => 'active',
            'payment_collection_method' => 'online',
            'initial_payment_amount' => 2999,
            'tax_type' => 'none',
            'payment_due_date' => now()->addDays(7)->toDateString(),
        ])->assertRedirect();

        $hosting = HostingService::where('service_name', 'Initial Hosting Plan')->firstOrFail();
        $invoice = Invoice::where('billable_type', $hosting->getMorphClass())->where('billable_id', $hosting->id)->firstOrFail();

        // Initial invoice is NOT a future renewal invoice
        $this->assertNull($invoice->service_renewal_id);
        $this->assertSame(0, ServiceRenewal::where('renewable_id', $hosting->id)->count());

        // Partial payment ₹1,000 leaves ₹1,999 remaining balance
        app(FinancialCalculationService::class)->recordPayment($invoice, $this->admin, [
            'amount' => 1000,
            'payment_method' => 'upi',
            'transaction_reference' => 'UPI-HOST-PART',
            'payment_date' => now()->toDateString(),
            'verify_now' => true,
        ]);

        Http::fake([
            'https://api.razorpay.com/v1/orders' => function ($request) {
                $this->assertSame(199900, $request->data()['amount']);
                return Http::response(['id' => 'order_rem_1999', 'amount' => 199900], 200);
            },
        ]);

        $this->actingAs($this->partnerUser)
            ->get(route('partner.services.show', [$this->customer->id, 'hosting', $hosting->id]))
            ->assertOk()
            ->assertSee('1,999.00')
            ->assertSee('Continue Payment');

        $this->actingAs($this->partnerUser)
            ->post(route('partner.invoices.pay', $invoice))
            ->assertRedirect();
    }
}
