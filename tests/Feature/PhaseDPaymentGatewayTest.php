<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Domain;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentGatewayConfig;
use App\Models\PaymentGatewayTransaction;
use App\Models\PlatformFeeSetting;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\Role;
use App\Models\ServiceRenewal;
use App\Models\User;
use App\Services\Payments\CentralPaymentService;
use App\Services\Payments\PlatformFeeCalculator;
use App\Services\Payments\ProjectMilestoneBillingService;
use Database\Seeders\PhaseDPaymentGatewaySeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class PhaseDPaymentGatewayTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithRole(string $roleSlug, string $email): User
    {
        $user = User::create([
            'name' => ucfirst($roleSlug) . ' User',
            'email' => $email,
            'password' => Hash::make('Password!123'),
            'is_active' => true,
        ]);
        $role = Role::where('slug', $roleSlug)->firstOrFail();
        $user->roles()->attach($role->id);
        return $user;
    }

    private function createCustomerWithUser(string $email): array
    {
        $user = $this->createUserWithRole('customer', $email);
        $customer = Customer::create([
            'customer_code' => Customer::generateCode(),
            'user_id' => $user->id,
            'company_name' => 'Test Corp ' . $user->id,
            'contact_name' => $user->name,
            'email' => $email,
            'phone' => '9876543210',
            'status' => 'active',
        ]);
        return [$user, $customer];
    }

    public function test_razorpay_order_signature_webhook_idempotency_and_refund(): void
    {
        Http::preventStrayRequests();
        $this->seed(RbacSeeder::class);
        $this->seed(PhaseDPaymentGatewaySeeder::class);

        $admin = $this->createUserWithRole('admin', 'admin@techgoogly.test');
        [$custUser, $customer] = $this->createCustomerWithUser('client1@techgoogly.test');

        $rzpConfig = PaymentGatewayConfig::where('gateway_code', 'razorpay')->firstOrFail();
        $rzpConfig->update([
            'is_active' => true,
            'is_enabled' => true,
            'mode' => 'test',
            'credentials' => ['key_id' => 'rzp_test_123456', 'key_secret' => 'rzp_secret_abc'],
            'webhook_secret' => 'whsec_test_999',
        ]);

        // Verify credentials are encrypted in DB (not stored as plaintext)
        $rawCreds = DB::table('payment_gateway_configs')->where('id', $rzpConfig->id)->value('credentials');
        $this->assertStringNotContainsString('rzp_secret_abc', (string) $rawCreds);

        $invoice = Invoice::create([
            'invoice_number' => 'INV-2026-9001',
            'customer_id' => $customer->id,
            'created_by' => $admin->id,
            'title' => 'Website Build Invoice',
            'currency' => 'INR',
            'subtotal' => 10000,
            'grand_total' => 10000,
            'paid_amount' => 0,
            'balance_due' => 10000,
            'invoice_date' => now()->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
            'status' => 'sent',
        ]);

        Http::fake([
            'https://api.razorpay.com/v1/orders' => Http::response(['id' => 'order_rzp_001', 'amount' => 1000000], 200),
            'https://api.razorpay.com/v1/payments/pay_rzp_001' => Http::response([
                'id' => 'pay_rzp_001',
                'order_id' => 'order_rzp_001',
                'status' => 'captured',
                'amount' => 1000000,
                'currency' => 'INR',
            ], 200),
            'https://api.razorpay.com/v1/payments/pay_rzp_001/refund' => Http::response(['id' => 'rfnd_001', 'status' => 'processed'], 200),
        ]);

        $service = app(CentralPaymentService::class);
        $txn = $service->initiateInvoicePayment($invoice, $custUser, 'idem-rzp-1');

        $this->assertSame('order_rzp_001', $txn->gateway_order_id);
        $this->assertSame('pending', $txn->status);
        $this->assertArrayNotHasKey('key_secret', $txn->checkout_payload);

        // Invalid callback signature must be rejected
        try {
            $service->verifyAndSettleCallback($txn->fresh(), [
                'razorpay_order_id' => 'order_rzp_001',
                'razorpay_payment_id' => 'pay_rzp_001',
                'razorpay_signature' => 'invalid_sig',
            ], $custUser);
            $this->fail('Expected ValidationException for invalid Razorpay signature');
        } catch (ValidationException $e) {
            $this->assertSame('failed', $txn->fresh()->status);
        }

        // Valid callback signature settles invoice & issues receipt
        $validSig = hash_hmac('sha256', 'order_rzp_001|pay_rzp_001', 'rzp_secret_abc');
        $settled = $service->verifyAndSettleCallback($txn->fresh(), [
            'razorpay_order_id' => 'order_rzp_001',
            'razorpay_payment_id' => 'pay_rzp_001',
            'razorpay_signature' => $validSig,
        ], $custUser);

        $this->assertSame('captured', $settled->status);
        $this->assertTrue($settled->verified_server_side);
        $this->assertSame('paid', $invoice->fresh()->status);
        $this->assertNotNull($settled->payment?->receipt);

        // Invalid webhook signature rejected with 403
        $webhookBody = json_encode([
            'event' => 'payment.captured',
            'payload' => ['payment' => ['entity' => ['id' => 'pay_rzp_001', 'order_id' => 'order_rzp_001', 'amount' => 1000000]]],
        ]);
        $this->postJson('/webhooks/payments/razorpay', json_decode($webhookBody, true), [
            'X-Razorpay-Signature' => 'bad_webhook_sig',
        ])->assertStatus(403);

        // Duplicate valid webhook is idempotent (does not create duplicate Payment)
        $whSig = hash_hmac('sha256', $webhookBody, 'whsec_test_999');
        $this->withHeaders(['X-Razorpay-Signature' => $whSig])
            ->postJson('/webhooks/payments/razorpay', json_decode($webhookBody, true))
            ->assertOk()
            ->assertJson(['status' => 'settled']);

        $this->assertSame(1, Payment::where('invoice_id', $invoice->id)->count());

        // Partial & full refund transitions
        $payment = $settled->payment;
        $r1 = $service->initiateRefund($payment, 4000.00, 'Partial scope adjustment', $admin);
        $this->assertSame('processed', $r1->status);
        $this->assertSame('partially_refunded', $payment->fresh()->gateway_status);

        $r2 = $service->initiateRefund($payment->fresh(), 6000.00, 'Full cancellation', $admin);
        $this->assertSame('processed', $r2->status);
        $this->assertSame('refunded', $payment->fresh()->gateway_status);
    }

    public function test_phonepe_renewal_settlement_and_webhook_verification(): void
    {
        Http::preventStrayRequests();
        $this->seed(RbacSeeder::class);
        $this->seed(PhaseDPaymentGatewaySeeder::class);

        $admin = $this->createUserWithRole('admin', 'admin2@techgoogly.test');
        [$custUser, $customer] = $this->createCustomerWithUser('client2@techgoogly.test');

        PaymentGatewayConfig::where('gateway_code', 'razorpay')->firstOrFail()->update(['is_active' => false, 'is_enabled' => false]);
        PaymentGatewayConfig::where('gateway_code', 'phonepe')->firstOrFail()->update([
            'is_active' => true,
            'is_enabled' => true,
            'mode' => 'test',
            'credentials' => ['merchant_id' => 'PGTESTPAYUAT', 'salt_key' => 'salt_secret_123', 'salt_index' => '1'],
        ]);

        $domain = Domain::create([
            'customer_id' => $customer->id,
            'domain_name' => 'example-client.in',
            'expiry_date' => '2027-01-10',
            'renewal_amount' => 1500,
            'currency' => 'INR',
            'status' => 'active',
        ]);

        $renewal = ServiceRenewal::create([
            'renewal_number' => 'REN-2026-9001',
            'customer_id' => $customer->id,
            'renewable_type' => Domain::class,
            'renewable_id' => $domain->id,
            'service_category' => 'domain',
            'service_name' => 'example-client.in',
            'period_start_date' => '2027-01-10',
            'period_end_date' => '2028-01-10',
            'due_date' => '2027-01-10',
            'next_expiry_date' => '2028-01-10',
            'amount' => 1500,
            'currency' => 'INR',
            'status' => 'upcoming',
            'payment_status' => 'unpaid',
        ]);

        Http::fake([
            'https://api-preprod.phonepe.com/apis/pg-sandbox/pg/v1/pay' => Http::response([
                'success' => true,
                'data' => ['instrumentResponse' => ['redirectInfo' => ['url' => 'https://sandbox.phonepe.com/pay/mock']]],
            ], 200),
            'https://api-preprod.phonepe.com/apis/pg-sandbox/pg/v1/status/*' => Http::response([
                'success' => true,
                'code' => 'PAYMENT_SUCCESS',
            ], 200),
        ]);

        $service = app(CentralPaymentService::class);
        $txn = $service->initiateRenewalPayment($renewal, $custUser, 'idem-pp-1');

        $this->assertSame('phonepe', $txn->gateway_code);
        $this->assertSame('https://sandbox.phonepe.com/pay/mock', $txn->checkout_payload['redirect_url']);

        // Valid PhonePe webhook settles renewal and advances domain expiry
        $inner = base64_encode((string) json_encode([
            'code' => 'PAYMENT_SUCCESS',
            'data' => [
                'merchantTransactionId' => $txn->gateway_order_id,
                'transactionId' => 'PP_TXN_9988',
                'amount' => 150000,
            ],
        ]));
        $xVerify = hash('sha256', $inner . 'salt_secret_123') . '###1';

        $this->withHeaders(['X-VERIFY' => $xVerify])
            ->postJson('/webhooks/payments/phonepe', ['response' => $inner])
            ->assertOk()
            ->assertJson(['status' => 'settled']);

        $this->assertSame('paid', $renewal->fresh()->payment_status);
        $this->assertSame('renewed', $renewal->fresh()->status);
        $this->assertSame('2028-01-10', $domain->fresh()->expiry_date->toDateString());

        // Duplicate renewal payment attempt blocked
        $this->expectException(ValidationException::class);
        $service->initiateRenewalPayment($renewal->fresh(), $custUser, 'idem-pp-2');
    }

    public function test_project_milestones_percentage_fixed_partial_and_fee_calculator(): void
    {
        Http::preventStrayRequests();
        $this->seed(RbacSeeder::class);
        $this->seed(PhaseDPaymentGatewaySeeder::class);

        $admin = $this->createUserWithRole('admin', 'admin3@techgoogly.test');
        [$custUser, $customer] = $this->createCustomerWithUser('client3@techgoogly.test');

        $project = Project::create([
            'project_code' => 'PRJ-9001',
            'customer_id' => $customer->id,
            'title' => 'Enterprise Portal',
            'status' => 'active',
            'budget' => 100000,
            'currency' => 'INR',
            'created_by' => $admin->id,
        ]);

        $msBilling = app(ProjectMilestoneBillingService::class);

        // Percentage milestones must total 100%
        try {
            $msBilling->syncMilestonesForProject($project, [
                ['title' => 'M1', 'billing_type' => 'percentage', 'billing_percentage' => 40],
                ['title' => 'M2', 'billing_type' => 'percentage', 'billing_percentage' => 40],
            ], $admin);
            $this->fail('Expected ValidationException when percentage != 100%');
        } catch (ValidationException $e) {
            $this->assertTrue(true);
        }

        // Valid 40 + 30 + 30 percentage milestones
        $msBilling->syncMilestonesForProject($project, [
            ['title' => 'Kickoff', 'billing_type' => 'percentage', 'billing_percentage' => 40, 'due_date' => '2027-01-15'],
            ['title' => 'Beta', 'billing_type' => 'percentage', 'billing_percentage' => 30, 'due_date' => '2027-02-15'],
            ['title' => 'Launch', 'billing_type' => 'percentage', 'billing_percentage' => 30, 'due_date' => '2027-03-15'],
        ], $admin);

        $milestones = $project->milestones()->orderBy('sort_order')->get();
        $this->assertCount(3, $milestones);
        $this->assertSame(40000.00, $msBilling->resolveMilestoneAmount($milestones[0]));

        // Fixed milestones exceeding budget must be rejected
        $project2 = Project::create([
            'project_code' => 'PRJ-9002',
            'customer_id' => $customer->id,
            'title' => 'Fixed Cap Project',
            'status' => 'active',
            'budget' => 30000,
            'currency' => 'INR',
            'created_by' => $admin->id,
        ]);
        try {
            $msBilling->syncMilestonesForProject($project2, [
                ['title' => 'F1', 'billing_type' => 'fixed', 'billing_amount' => 20000],
                ['title' => 'F2', 'billing_type' => 'fixed', 'billing_amount' => 15000],
            ], $admin);
            $this->fail('Expected ValidationException when fixed sum > budget');
        } catch (ValidationException $e) {
            $this->assertTrue(true);
        }

        // Platform fee calculator: disabled by default
        $feeCalc = app(PlatformFeeCalculator::class);
        $disabledBreakdown = $feeCalc->calculate(10000, 'milestone');
        $this->assertFalse($disabledBreakdown['fee_applied']);
        $this->assertSame(10000.00, $disabledBreakdown['total_payable_amount']);

        // Enabled percentage fee + 18% GST
        $setting = PlatformFeeSetting::current();
        $setting->update([
            'is_enabled' => true,
            'fee_type' => 'percentage',
            'percentage_value' => 3.00,
            'gst_rate' => 18.00,
            'rounding_mode' => 'nearest',
            'enabled_categories' => ['milestone'],
        ]);
        $enabledBreakdown = $feeCalc->calculate(10000, 'milestone', $setting);
        $this->assertTrue($enabledBreakdown['fee_applied']);
        $this->assertSame(300.00, $enabledBreakdown['platform_fee_amount']);
        $this->assertSame(54.00, $enabledBreakdown['platform_fee_gst_amount']);
        $this->assertSame(10354.00, $enabledBreakdown['total_payable_amount']);
    }

    public function test_customer_ownership_idor_and_admin_ui_security(): void
    {
        Http::preventStrayRequests();
        $this->seed(RbacSeeder::class);
        $this->seed(PhaseDPaymentGatewaySeeder::class);

        $admin = $this->createUserWithRole('admin', 'admin4@techgoogly.test');
        [$custUser1, $customer1] = $this->createCustomerWithUser('owner@techgoogly.test');
        [$custUser2, $customer2] = $this->createCustomerWithUser('other@techgoogly.test');

        $invoice1 = Invoice::create([
            'invoice_number' => 'INV-2026-9901',
            'customer_id' => $customer1->id,
            'created_by' => $admin->id,
            'title' => 'Private Invoice',
            'currency' => 'INR',
            'subtotal' => 5000,
            'grand_total' => 5000,
            'paid_amount' => 0,
            'balance_due' => 5000,
            'invoice_date' => now()->toDateString(),
            'due_date' => now()->addDays(5)->toDateString(),
            'status' => 'sent',
        ]);

        // Customer 2 cannot preview or initiate payment for Customer 1's invoice
        $this->actingAs($custUser2)->get(route('client.pay.invoice.preview', $invoice1))->assertForbidden();
        $this->actingAs($custUser2)->post(route('client.pay.invoice.initiate', $invoice1))->assertForbidden();

        // Customer 2 cannot access Admin payment gateway settings
        $this->actingAs($custUser2)->get(route('admin.payment-gateway.settings'))->assertForbidden();

        // Admin settings page masks credentials and never exposes raw secret
        PaymentGatewayConfig::where('gateway_code', 'razorpay')->firstOrFail()->update([
            'credentials' => ['key_id' => 'rzp_test_99887766', 'key_secret' => 'super_secret_do_not_leak'],
        ]);
        $this->actingAs($admin)->get(route('admin.payment-gateway.settings'))
            ->assertOk()
            ->assertDontSee('super_secret_do_not_leak');
    }
}
