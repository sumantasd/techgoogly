<?php

namespace Tests\Feature;

use App\Models\ChannelPartner;
use App\Models\Customer;
use App\Models\Domain;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Payment;
use App\Models\PaymentGatewayConfig;
use App\Models\PaymentGatewayTransaction;
use App\Models\PlatformFeeSetting;
use App\Models\Receipt;
use App\Models\Role;
use App\Models\ServiceRenewal;
use App\Models\User;
use App\Services\Payments\CentralPaymentService;
use Database\Seeders\PhaseDPaymentGatewaySeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class RazorpayConfirmationAndReconciliationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $partnerUser;
    private User $otherPartnerUser;
    private ChannelPartner $partner;
    private Customer $customer;
    private Domain $domain;
    private PaymentGatewayConfig $rzpConfig;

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
            'partner_code' => 'PRT-TEST-01',
            'company_name' => 'Alpha Partner',
            'contact_name' => 'Partner One',
            'email' => 'partner1@example.test',
            'status' => 'active',
        ]);

        $this->otherPartnerUser = User::factory()->create(['is_active' => true]);
        $this->otherPartnerUser->roles()->sync([$partnerRole->id]);
        ChannelPartner::create([
            'user_id' => $this->otherPartnerUser->id,
            'partner_code' => 'PRT-TEST-02',
            'company_name' => 'Beta Partner',
            'contact_name' => 'Partner Two',
            'email' => 'partner2@example.test',
            'status' => 'active',
        ]);

        $this->customer = Customer::create([
            'customer_code' => 'CUST-TEST-01',
            'company_name' => 'Bong Food',
            'contact_name' => 'Bong Owner',
            'email' => 'client@example.test',
            'phone' => '9876543210',
            'primary_partner_id' => $this->partner->id,
            'status' => 'active',
        ]);
        $this->partner->customers()->attach($this->customer->id, [
            'relationship_type' => 'primary',
            'is_active' => true,
            'assigned_at' => now(),
        ]);

        $this->domain = Domain::create([
            'customer_id' => $this->customer->id,
            'domain_name' => 'bongfood.com',
            'registrar' => 'GoDaddy',
            'registered_at' => now()->subYear()->toDateString(),
            'expiry_date' => now()->addDays(10)->toDateString(),
            'billing_cycle' => 'yearly',
            'renewal_price' => 1999.00,
            'currency' => 'INR',
            'status' => 'active',
        ]);

        $this->rzpConfig = PaymentGatewayConfig::where('gateway_code', 'razorpay')->firstOrFail();
        $this->rzpConfig->update([
            'is_active' => true,
            'is_enabled' => true,
            'mode' => 'test',
            'credentials' => ['key_id' => 'rzp_test_key_001', 'key_secret' => 'rzp_test_secret_001'],
            'webhook_secret' => 'whsec_test_001',
        ]);
    }

    public function test_partner_renewal_reuses_active_pending_order_and_settles_with_server_verification(): void
    {
        $orderCalls = 0;
        Http::fake([
            'https://api.razorpay.com/v1/orders' => function () use (&$orderCalls) {
                $orderCalls++;
                return Http::response(['id' => 'order_test_100', 'amount' => 199900], 200);
            },
            'https://api.razorpay.com/v1/payments/pay_test_100' => Http::response([
                'id' => 'pay_test_100',
                'order_id' => 'order_test_100',
                'status' => 'captured',
                'amount' => 199900,
                'currency' => 'INR',
            ], 200),
        ]);

        // First click creates order
        $resp1 = $this->actingAs($this->partnerUser)
            ->post(route('partner.services.renew', [$this->customer->id, 'domain', $this->domain->id]));
        $txn1 = PaymentGatewayTransaction::firstOrFail();
        $resp1->assertRedirect(route('partner.payments.checkout', $txn1));

        // Second rapid click reuses same pending transaction without creating a duplicate Razorpay order
        $resp2 = $this->actingAs($this->partnerUser)
            ->post(route('partner.services.renew', [$this->customer->id, 'domain', $this->domain->id]));
        $resp2->assertRedirect(route('partner.payments.checkout', $txn1));
        $this->assertSame(1, $orderCalls);
        $this->assertSame(1, PaymentGatewayTransaction::count());

        // Callback with valid signature + captured gateway payment settles everything
        $sig = hash_hmac('sha256', 'order_test_100|pay_test_100', 'rzp_test_secret_001');
        $cb = $this->actingAs($this->partnerUser)
            ->post(route('partner.payments.callback', $txn1), [
                'razorpay_order_id' => 'order_test_100',
                'razorpay_payment_id' => 'pay_test_100',
                'razorpay_signature' => $sig,
            ]);
        $cb->assertRedirect(route('partner.services.renewals', ['filter' => 'history']));

        $txn1->refresh();
        $invoice = $txn1->invoice->fresh();
        $renewal = $txn1->serviceRenewal->fresh();
        $this->domain->refresh();

        $this->assertSame('captured', $txn1->status);
        $this->assertTrue((bool) $txn1->verified_server_side);
        $this->assertSame('paid', $invoice->status);
        $this->assertEquals(0.0, (float) $invoice->balance_due);
        $this->assertSame('paid', $renewal->payment_status);
        $this->assertSame('renewed', $renewal->status);
        $this->assertSame(1, Payment::where('invoice_id', $invoice->id)->where('status', 'verified')->count());
        $this->assertSame(1, Receipt::where('invoice_id', $invoice->id)->count());

        // Checkout page now shows Paid in Full and hides Razorpay pay button
        $this->actingAs($this->partnerUser)
            ->get(route('partner.payments.checkout', $txn1))
            ->assertOk()
            ->assertSee('Paid in Full')
            ->assertDontSee('id="partner-rzp-pay-btn"', false);
    }

    public function test_invalid_signature_and_mismatched_gateway_payment_are_rejected(): void
    {
        Http::fake([
            'https://api.razorpay.com/v1/orders' => Http::sequence()
                ->push(['id' => 'order_test_200', 'amount' => 199900], 200)
                ->push(['id' => 'order_test_201', 'amount' => 199900], 200),
            'https://api.razorpay.com/v1/payments/pay_wrong_amt' => Http::response([
                'id' => 'pay_wrong_amt',
                'order_id' => 'order_test_201',
                'status' => 'captured',
                'amount' => 50000,
                'currency' => 'INR',
            ], 200),
        ]);

        $service = app(CentralPaymentService::class);
        $renewal = ServiceRenewal::create([
            'renewal_number' => 'REN-TEST-200',
            'customer_id' => $this->customer->id,
            'renewable_type' => $this->domain->getMorphClass(),
            'renewable_id' => $this->domain->id,
            'service_category' => 'domain_renewal',
            'service_name' => 'bongfood.com',
            'billing_cycle' => 'yearly',
            'period_start_date' => now()->toDateString(),
            'period_end_date' => now()->addYear()->toDateString(),
            'due_date' => now()->toDateString(),
            'next_expiry_date' => now()->addYear()->toDateString(),
            'amount' => 1999.00,
            'currency' => 'INR',
            'status' => 'upcoming',
            'payment_status' => 'unpaid',
        ]);

        $txn = $service->initiateRenewalPayment($renewal, $this->partnerUser);

        // 1. Tampered signature rejected
        try {
            $service->verifyAndSettleCallback($txn->fresh(), [
                'razorpay_order_id' => 'order_test_200',
                'razorpay_payment_id' => 'pay_wrong_amt',
                'razorpay_signature' => 'bad_sig',
            ], $this->partnerUser);
            $this->fail('Expected ValidationException for invalid signature');
        } catch (ValidationException $e) {
            $this->assertSame('failed', $txn->fresh()->status);
        }

        // 2. Retry creates a new order, and amount mismatch at Razorpay API is rejected
        $txn2 = $service->initiateRenewalPayment($renewal->fresh(), $this->partnerUser);
        $this->assertNotSame($txn->id, $txn2->id);
        $validSig = hash_hmac('sha256', 'order_test_201|pay_wrong_amt', 'rzp_test_secret_001');

        try {
            $service->verifyAndSettleCallback($txn2->fresh(), [
                'razorpay_order_id' => 'order_test_201',
                'razorpay_payment_id' => 'pay_wrong_amt',
                'razorpay_signature' => $validSig,
            ], $this->partnerUser);
            $this->fail('Expected ValidationException for amount mismatch');
        } catch (ValidationException $e) {
            $this->assertSame('pending', $txn2->fresh()->status);
            $this->assertNotSame('paid', $txn2->invoice->fresh()->status);
        }
    }

    public function test_webhooks_settle_missed_callback_and_never_overwrite_captured_transaction(): void
    {
        Http::fake([
            'https://api.razorpay.com/v1/orders' => Http::response(['id' => 'order_wh_300', 'amount' => 199900], 200),
        ]);

        $service = app(CentralPaymentService::class);
        $renewal = ServiceRenewal::create([
            'renewal_number' => 'REN-TEST-300',
            'customer_id' => $this->customer->id,
            'renewable_type' => $this->domain->getMorphClass(),
            'renewable_id' => $this->domain->id,
            'service_category' => 'domain_renewal',
            'service_name' => 'bongfood.com',
            'billing_cycle' => 'yearly',
            'period_start_date' => now()->toDateString(),
            'period_end_date' => now()->addYear()->toDateString(),
            'due_date' => now()->toDateString(),
            'next_expiry_date' => now()->addYear()->toDateString(),
            'amount' => 1999.00,
            'currency' => 'INR',
            'status' => 'upcoming',
            'payment_status' => 'unpaid',
        ]);

        $txn = $service->initiateRenewalPayment($renewal, $this->partnerUser);

        // order.paid webhook where order_id is on payload.order.entity.id
        $orderPaidBody = json_encode([
            'event' => 'order.paid',
            'payload' => [
                'order' => ['entity' => ['id' => 'order_wh_300', 'amount_paid' => 199900, 'status' => 'paid']],
                'payment' => ['entity' => ['id' => 'pay_wh_300', 'amount' => 199900, 'status' => 'captured']],
            ],
        ]);
        $sig = hash_hmac('sha256', $orderPaidBody, 'whsec_test_001');

        $this->withHeaders(['X-Razorpay-Signature' => $sig])
            ->postJson('/webhooks/payments/razorpay', json_decode($orderPaidBody, true))
            ->assertOk()
            ->assertJson(['status' => 'settled']);

        $this->assertSame('captured', $txn->fresh()->status);
        $this->assertSame('paid', $txn->invoice->fresh()->status);

        // Late payment.failed webhook must NOT overwrite captured transaction
        $failedBody = json_encode([
            'event' => 'payment.failed',
            'payload' => [
                'payment' => ['entity' => ['id' => 'pay_wh_fail', 'order_id' => 'order_wh_300', 'status' => 'failed']],
            ],
        ]);
        $failSig = hash_hmac('sha256', $failedBody, 'whsec_test_001');
        $this->withHeaders(['X-Razorpay-Signature' => $failSig])
            ->postJson('/webhooks/payments/razorpay', json_decode($failedBody, true))
            ->assertOk();

        $this->assertSame('captured', $txn->fresh()->status);
        $this->assertSame(1, Payment::where('invoice_id', $txn->invoice_id)->where('status', 'verified')->count());
    }

    public function test_partner_and_admin_reconciliation_settles_stuck_pending_transaction_and_supersedes_stale_ones(): void
    {
        Http::fake([
            'https://api.razorpay.com/v1/orders' => Http::response(['id' => 'order_rec_400', 'amount' => 199900], 200),
            'https://api.razorpay.com/v1/orders/order_rec_400/payments' => Http::response([
                'items' => [
                    ['id' => 'pay_rec_fail', 'order_id' => 'order_rec_400', 'status' => 'failed', 'amount' => 199900, 'currency' => 'INR'],
                    ['id' => 'pay_rec_ok', 'order_id' => 'order_rec_400', 'status' => 'captured', 'amount' => 199900, 'currency' => 'INR'],
                ],
            ], 200),
        ]);

        $service = app(CentralPaymentService::class);
        $renewal = ServiceRenewal::create([
            'renewal_number' => 'REN-TEST-400',
            'customer_id' => $this->customer->id,
            'renewable_type' => $this->domain->getMorphClass(),
            'renewable_id' => $this->domain->id,
            'service_category' => 'domain_renewal',
            'service_name' => 'bongfood.com',
            'billing_cycle' => 'yearly',
            'period_start_date' => now()->toDateString(),
            'period_end_date' => now()->addYear()->toDateString(),
            'due_date' => now()->toDateString(),
            'next_expiry_date' => now()->addYear()->toDateString(),
            'amount' => 1999.00,
            'currency' => 'INR',
            'status' => 'upcoming',
            'payment_status' => 'unpaid',
        ]);

        $txn = $service->initiateRenewalPayment($renewal, $this->partnerUser);

        // Create a second stale pending transaction for the same invoice to verify superseding
        $staleTxn = PaymentGatewayTransaction::create([
            'transaction_uid' => PaymentGatewayTransaction::generateUid(),
            'customer_id' => $this->customer->id,
            'invoice_id' => $txn->invoice_id,
            'service_renewal_id' => $renewal->id,
            'initiated_by' => $this->partnerUser->id,
            'gateway_code' => 'razorpay',
            'mode' => 'test',
            'payment_category' => 'domain_renewal',
            'idempotency_key' => 'stale_key_400',
            'gateway_order_id' => 'order_stale_400',
            'base_amount' => 1999.00,
            'platform_fee_amount' => 0,
            'platform_fee_gst_amount' => 0,
            'total_amount' => 1999.00,
            'currency' => 'INR',
            'status' => 'pending',
        ]);

        // Other partner cannot reconcile (IDOR protection)
        $this->actingAs($this->otherPartnerUser)
            ->post(route('partner.payments.reconcile', $txn))
            ->assertForbidden();

        // Admin reconciles pending transaction via Razorpay order payments API
        $this->actingAs($this->admin)
            ->post(route('admin.payment-gateway.transactions.reconcile', $txn))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame('captured', $txn->fresh()->status);
        $this->assertSame('pay_rec_ok', $txn->fresh()->gateway_payment_id);
        $this->assertSame('abandoned', $staleTxn->fresh()->status);
        $this->assertSame('paid', $txn->invoice->fresh()->status);
    }

    public function test_partial_payment_uses_remaining_balance_and_platform_fee_math_matches_paise(): void
    {
        PlatformFeeSetting::current()->update([
            'is_enabled' => true,
            'fee_type' => 'percentage',
            'percentage_value' => 3.0,
            'gst_rate' => 18.0,
            'rounding_mode' => 'nearest',
            'enabled_categories' => ['domain_renewal', 'other'],
        ]);

        $invoice = Invoice::create([
            'invoice_number' => 'INV-PART-500',
            'customer_id' => $this->customer->id,
            'created_by' => $this->admin->id,
            'title' => 'Partial Test Invoice',
            'currency' => 'INR',
            'subtotal' => 1999.00,
            'grand_total' => 1999.00,
            'paid_amount' => 999.00,
            'balance_due' => 1000.00,
            'invoice_date' => now()->toDateString(),
            'due_date' => now()->addDays(5)->toDateString(),
            'status' => 'partially_paid',
            'payment_category' => 'domain_renewal',
        ]);
        InvoiceItem::create([
            'invoice_id' => $invoice->id,
            'item_name' => 'Domain Renewal',
            'quantity' => 1,
            'unit_price' => 1999.00,
            'line_total' => 1999.00,
        ]);

        // 1000 + 3% (30) + 18% GST on 30 (5.40) = 1035.40 -> 103540 paise
        Http::fake([
            'https://api.razorpay.com/v1/orders' => function ($request) {
                $this->assertSame(103540, $request->data()['amount']);
                return Http::response(['id' => 'order_part_500', 'amount' => 103540], 200);
            },
        ]);

        $txn = app(CentralPaymentService::class)->initiateInvoicePayment($invoice, $this->partnerUser);
        $this->assertEquals(1000.00, (float) $txn->base_amount);
        $this->assertEquals(30.00, (float) $txn->platform_fee_amount);
        $this->assertEquals(5.40, (float) $txn->platform_fee_gst_amount);
        $this->assertEquals(1035.40, (float) $txn->total_amount);

        $this->actingAs($this->partnerUser)
            ->get(route('partner.payments.checkout', $txn))
            ->assertOk()
            ->assertSee('Partially Paid')
            ->assertSee('Pay Remaining INR 1,035.40 Now');
    }

    public function test_expired_pending_order_allows_new_order_and_paid_invoice_rejects_further_payment(): void
    {
        $orderCalls = 0;
        Http::fake([
            'https://api.razorpay.com/v1/orders' => function () use (&$orderCalls) {
                $orderCalls++;
                return Http::response(['id' => 'order_exp_' . $orderCalls, 'amount' => 150000], 200);
            },
        ]);

        $invoice = Invoice::create([
            'invoice_number' => 'INV-EXP-600',
            'customer_id' => $this->customer->id,
            'created_by' => $this->admin->id,
            'title' => 'Project Invoice',
            'currency' => 'INR',
            'subtotal' => 1500.00,
            'grand_total' => 1500.00,
            'paid_amount' => 0,
            'balance_due' => 1500.00,
            'invoice_date' => now()->toDateString(),
            'due_date' => now()->addDays(5)->toDateString(),
            'status' => 'issued',
            'payment_category' => 'project_invoice',
        ]);

        $service = app(CentralPaymentService::class);
        $txn1 = $service->initiateInvoicePayment($invoice, $this->partnerUser);
        $this->assertSame(1, $orderCalls);

        // Expire txn1
        $txn1->update(['expires_at' => now()->subMinute()]);

        // Next initiation marks txn1 abandoned and creates a new order
        $txn2 = $service->initiateInvoicePayment($invoice->fresh(), $this->partnerUser);
        $this->assertSame(2, $orderCalls);
        $this->assertSame('abandoned', $txn1->fresh()->status);
        $this->assertSame('pending', $txn2->status);
        $this->assertSame(1, PaymentGatewayTransaction::where('invoice_id', $invoice->id)->where('status', 'pending')->count());

        // Mark invoice paid -> further payment initiation must be rejected
        $invoice->update(['status' => 'paid', 'paid_amount' => 1500.00, 'balance_due' => 0]);
        $this->expectException(ValidationException::class);
        $service->initiateInvoicePayment($invoice->fresh(), $this->partnerUser);
    }

    public function test_all_payment_categories_enforce_single_active_pending_order(): void
    {
        $orderCalls = 0;
        Http::fake([
            'https://api.razorpay.com/v1/orders' => function () use (&$orderCalls) {
                $orderCalls++;
                return Http::response(['id' => 'order_cat_' . $orderCalls, 'amount' => 100000], 200);
            },
        ]);

        $service = app(CentralPaymentService::class);
        $categories = ['domain_renewal', 'hosting_renewal', 'ssl_renewal', 'api_integration', 'maintenance_amc', 'project_invoice', 'other'];

        foreach ($categories as $idx => $cat) {
            $inv = Invoice::create([
                'invoice_number' => 'INV-CAT-' . ($idx + 1),
                'customer_id' => $this->customer->id,
                'created_by' => $this->admin->id,
                'title' => "Category {$cat}",
                'currency' => 'INR',
                'subtotal' => 1000.00,
                'grand_total' => 1000.00,
                'paid_amount' => 0,
                'balance_due' => 1000.00,
                'invoice_date' => now()->toDateString(),
                'due_date' => now()->addDays(5)->toDateString(),
                'status' => 'issued',
                'payment_category' => $cat,
            ]);

            $first = $service->initiateInvoicePayment($inv, $this->partnerUser);
            $second = $service->initiateInvoicePayment($inv, $this->partnerUser);
            $this->assertSame($first->id, $second->id);
            $this->assertSame(1, PaymentGatewayTransaction::where('invoice_id', $inv->id)->where('status', 'pending')->count());
        }

        $this->assertSame(count($categories), $orderCalls);
    }
}
