<?php

namespace Tests\Feature;

use App\Models\ChannelPartner;
use App\Models\Customer;
use App\Models\Domain;
use App\Models\Invoice;
use App\Models\PartnerCommission;
use App\Models\Payment;
use App\Models\PaymentGatewayConfig;
use App\Models\PaymentGatewayTransaction;
use App\Models\Receipt;
use App\Models\Role;
use App\Models\User;
use App\Services\Operations\ServiceBillingService;
use App\Services\Payments\CentralPaymentService;
use Database\Seeders\PhaseDPaymentGatewaySeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ServiceInitialBillingAndDocumentUxTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $partnerUser;
    private User $clientUser;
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
            'partner_code' => 'PRT-INIT-01',
            'company_name' => 'Init Partner',
            'contact_name' => 'Partner Init',
            'email' => 'pinit@example.test',
            'commission_type' => 'percentage',
            'commission_rate' => 10.0,
            'commission_calculation_basis' => 'collected_amount',
            'status' => 'active',
        ]);

        $custRole = Role::where('slug', 'customer')->firstOrFail();
        $this->clientUser = User::factory()->create(['is_active' => true]);
        $this->clientUser->roles()->sync([$custRole->id]);
        $this->customer = Customer::create([
            'user_id' => $this->clientUser->id,
            'customer_code' => 'CUST-INIT-01',
            'company_name' => 'Init Client Co',
            'contact_name' => 'Client Init',
            'email' => 'cinit@example.test',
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
            'credentials' => ['key_id' => 'rzp_test_init', 'key_secret' => 'rzp_secret_init'],
        ]);
    }

    public function test_service_creation_with_customer_online_payment_activates_service_and_syncs_commission_only_after_verification(): void
    {
        $this->actingAs($this->admin)->post(route('admin.domains.store'), [
            'customer_id' => $this->customer->id,
            'domain_name' => 'onlineinit.in',
            'registered_at' => now()->toDateString(),
            'expiry_date' => now()->addYear()->toDateString(),
            'billing_cycle' => 'yearly',
            'renewal_price' => 2500,
            'currency' => 'INR',
            'status' => 'active',
            'payment_collection_method' => 'online',
            'initial_payment_amount' => 2500,
            'tax_type' => 'none',
            'payment_due_date' => now()->addDays(7)->toDateString(),
        ])->assertRedirect();

        $domain = Domain::where('domain_name', 'onlineinit.in')->firstOrFail();
        $invoice = Invoice::where('billable_id', $domain->id)->firstOrFail();

        $this->assertSame('pending_payment', $domain->status);
        $this->assertSame('sent', $invoice->status);
        $this->assertSame(0, Receipt::where('invoice_id', $invoice->id)->count());
        $this->assertSame(0, PartnerCommission::where('invoice_id', $invoice->id)->count());

        // Customer initiates online payment -> pending transaction has no receipt yet
        Http::fake([
            'https://api.razorpay.com/v1/orders' => Http::response(['id' => 'order_init_1', 'amount' => 250000], 200),
            'https://api.razorpay.com/v1/payments/pay_init_1' => Http::response([
                'id' => 'pay_init_1',
                'order_id' => 'order_init_1',
                'status' => 'captured',
                'amount' => 250000,
                'currency' => 'INR',
            ], 200),
        ]);

        $this->actingAs($this->clientUser)
            ->post(route('client.pay.invoice.initiate', $invoice))
            ->assertRedirect();

        $txn = PaymentGatewayTransaction::where('invoice_id', $invoice->id)->firstOrFail();
        $this->assertSame('pending', $txn->status);
        $this->assertSame(0, Receipt::where('invoice_id', $invoice->id)->count());

        // Reuse existing online checkout on repeated initiate
        $this->actingAs($this->clientUser)
            ->post(route('client.pay.invoice.initiate', $invoice))
            ->assertRedirect(route('client.payments.checkout', $txn));
        $this->assertSame(1, PaymentGatewayTransaction::where('invoice_id', $invoice->id)->count());

        // Verified callback activates service and creates receipt, while Domain initial billing generates ZERO commission
        $sig = hash_hmac('sha256', 'order_init_1|pay_init_1', 'rzp_secret_init');
        $this->actingAs($this->clientUser)
            ->post(route('client.payments.callback', $txn), [
                'razorpay_order_id' => 'order_init_1',
                'razorpay_payment_id' => 'pay_init_1',
                'razorpay_signature' => $sig,
            ])
            ->assertRedirect();

        $this->assertSame('active', $domain->fresh()->status);
        $this->assertSame('paid', $invoice->fresh()->status);
        $this->assertSame(1, Receipt::where('invoice_id', $invoice->id)->count());
        $this->assertSame(0, PartnerCommission::where('invoice_id', $invoice->id)->count());
    }

    public function test_manual_partial_and_full_payments_with_proof_and_overpayment_guard(): void
    {
        Storage::fake('local');
        $serviceBilling = app(ServiceBillingService::class);

        $domain = Domain::create([
            'customer_id' => $this->customer->id,
            'domain_name' => 'manualinit.in',
            'expiry_date' => now()->addYear()->toDateString(),
            'billing_cycle' => 'yearly',
            'renewal_price' => 3000,
            'currency' => 'INR',
            'status' => 'active',
        ]);

        // 1. Overpayment is rejected
        try {
            $serviceBilling->createInitialBillingForService($domain, [
                'payment_collection_method' => 'manual',
                'initial_payment_amount' => 3000,
                'manual_amount_received' => 3500,
                'confirm_manual_payment' => '1',
            ], $this->admin);
            $this->fail('Expected ValidationException for overpayment');
        } catch (ValidationException $e) {
            $this->assertSame(0, Invoice::where('billable_id', $domain->id)->count());
        }

        // 2. Partial confirmed manual payment (₹1,000 of ₹3,000) with proof upload
        $proof = UploadedFile::fake()->create('utr-proof.pdf', 120, 'application/pdf');
        $invoice = $serviceBilling->createInitialBillingForService($domain, [
            'payment_collection_method' => 'manual',
            'initial_payment_amount' => 3000,
            'manual_amount_received' => 1000,
            'manual_payment_method' => 'upi',
            'manual_transaction_reference' => 'UTR-PART-1',
            'confirm_manual_payment' => '1',
        ], $this->admin, $proof);

        $this->assertNotNull($invoice);
        $this->assertSame('partially_paid', $invoice->status);
        $this->assertEquals(1000.00, (float) $invoice->paid_amount);
        $this->assertEquals(2000.00, (float) $invoice->balance_due);
        $this->assertSame(1, Receipt::where('invoice_id', $invoice->id)->count());

        // Commission is prohibited on Domain initial billing (Project Quotations / Projects only)
        $this->assertSame(0, PartnerCommission::where('invoice_id', $invoice->id)->count());

        // 3. Admin show page displays Record Manual Payment & Send Customer Payment Link for remaining ₹2,000
        $this->actingAs($this->admin)
            ->get(route('admin.domains.show', $domain))
            ->assertOk()
            ->assertSee('Record Manual Payment')
            ->assertSee('Send Customer Payment Link')
            ->assertSee($invoice->invoice_number);

        // 4. Second manual payment via Admin endpoint clears remaining ₹2,000 and issues a 2nd separate receipt
        $this->actingAs($this->admin)
            ->post(route('admin.invoices.payments.store', $invoice), [
                'amount' => 2000,
                'payment_date' => now()->toDateString(),
                'payment_method' => 'bank_transfer',
                'transaction_reference' => 'NEFT-FINAL-2',
                'verify_now' => '1',
            ])
            ->assertRedirect();

        $invoice->refresh();
        $this->assertSame('paid', $invoice->status);
        $this->assertEquals(0.00, (float) $invoice->balance_due);
        $this->assertSame(2, Receipt::where('invoice_id', $invoice->id)->count());

        // Service details show both receipts and structured status badges
        $this->actingAs($this->partnerUser)
            ->get(route('partner.services.index'))
            ->assertOk()
            ->assertSee('Service Status')
            ->assertSee('Renewal Status');

        $this->actingAs($this->partnerUser)
            ->get(route('partner.services.show', [$this->customer->id, 'domain', $domain->id]))
            ->assertOk()
            ->assertSee('Download Invoice PDF')
            ->assertSee('Download Receipt PDF');
    }
}
