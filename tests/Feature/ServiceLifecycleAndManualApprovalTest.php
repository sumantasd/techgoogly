<?php

namespace Tests\Feature;

use App\Models\ApiIntegration;
use App\Models\Customer;
use App\Models\Domain;
use App\Models\HostingService;
use App\Models\Invoice;
use App\Models\MaintenanceContract;
use App\Models\Payment;
use App\Models\PaymentGatewayConfig;
use App\Models\Role;
use App\Models\ServiceRenewal;
use App\Models\User;
use App\Services\Operations\RenewalLifecycleService;
use Database\Seeders\PhaseDPaymentGatewaySeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ServiceLifecycleAndManualApprovalTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $roleSlug, string $email): User
    {
        $user = User::create([
            'name' => ucfirst($roleSlug) . ' User',
            'email' => $email,
            'password' => Hash::make('Password!123'),
            'is_active' => true,
        ]);
        $user->roles()->attach(Role::where('slug', $roleSlug)->firstOrFail()->id);
        return $user;
    }

    private function makeCustomer(string $email): array
    {
        $user = $this->makeUser('customer', $email);
        $customer = Customer::create([
            'customer_code' => Customer::generateCode(),
            'user_id' => $user->id,
            'company_name' => 'Service Client ' . $user->id,
            'contact_name' => $user->name,
            'email' => $email,
            'phone' => '9876543210',
            'status' => 'active',
        ]);
        return [$user, $customer];
    }

    public function test_all_four_service_types_initial_online_and_manual_payment_lifecycle(): void
    {
        Http::preventStrayRequests();
        $this->seed(RbacSeeder::class);
        $this->seed(PhaseDPaymentGatewaySeeder::class);

        $admin = $this->makeUser('admin', 'admin-svc@techgoogly.test');
        [$custUser1, $cust1] = $this->makeCustomer('svc-c1@techgoogly.test');
        [$custUser2] = $this->makeCustomer('svc-c2@techgoogly.test');

        PaymentGatewayConfig::where('gateway_code', 'razorpay')->firstOrFail()->update([
            'is_active' => true,
            'is_enabled' => true,
            'mode' => 'test',
            'credentials' => ['key_id' => 'rzp_test_svc', 'key_secret' => 'rzp_secret_svc'],
        ]);

        // 1. Domain created with Online Payment Request
        $this->actingAs($admin)->post(route('admin.domains.store'), [
            'customer_id' => $cust1->id,
            'domain_name' => 'client-brand.in',
            'registrar' => 'GoDaddy',
            'expiry_date' => '2027-06-01',
            'billing_cycle' => 'yearly',
            'renewal_price' => 1500,
            'currency' => 'INR',
            'status' => 'active',
            'payment_collection_method' => 'online',
            'initial_payment_amount' => 1500,
            'payment_due_date' => '2027-01-10',
        ])->assertRedirect();

        $domain = Domain::where('domain_name', 'client-brand.in')->firstOrFail();
        $this->assertSame('pending_payment', $domain->status);
        $domainInv = $domain->invoices()->firstOrFail();
        $this->assertSame(1500.00, (float) $domainInv->balance_due);

        // 2. Hosting created with Online Payment Request
        $this->actingAs($admin)->post(route('admin.hosting.store'), [
            'customer_id' => $cust1->id,
            'service_name' => 'Cloud VPS Pro',
            'service_category' => 'vps',
            'server_type' => 'vps',
            'provider' => 'DigitalOcean',
            'billing_cycle' => 'yearly',
            'renewal_price' => 12000,
            'currency' => 'INR',
            'expiry_date' => '2027-06-01',
            'status' => 'active',
            'payment_collection_method' => 'online',
            'initial_payment_amount' => 12000,
        ])->assertRedirect();
        $hosting = HostingService::where('service_name', 'Cloud VPS Pro')->firstOrFail();
        $this->assertSame('pending_payment', $hosting->status);

        // 3. API Integration created with Pending Manual Payment
        $this->actingAs($admin)->post(route('admin.integrations.store'), [
            'customer_id' => $cust1->id,
            'integration_name' => 'WhatsApp Business API',
            'service_category' => 'whatsapp_api',
            'environment' => 'production',
            'provider' => 'Meta',
            'billing_cycle' => 'monthly',
            'renewal_price' => 2500,
            'currency' => 'INR',
            'expiry_date' => '2027-02-01',
            'status' => 'active',
            'payment_collection_method' => 'manual',
            'initial_payment_amount' => 2500,
            'manual_payment_method' => 'bank_transfer',
            'manual_transaction_reference' => 'UTR998877',
            'confirm_manual_payment' => '0',
        ])->assertRedirect();
        $api = ApiIntegration::where('integration_name', 'WhatsApp Business API')->firstOrFail();
        $apiPayment = $api->invoices()->firstOrFail()->payments()->firstOrFail();
        $this->assertSame('pending', $apiPayment->status);
        $this->assertSame('pending_payment', $api->status);
        $this->assertSame(2500.00, (float) $api->invoices()->first()->balance_due);

        // 4. Maintenance Contract created with Initial Invoice (None/Online)
        $this->actingAs($admin)->post(route('admin.amc.store'), [
            'customer_id' => $cust1->id,
            'title' => 'Annual Website AMC',
            'sla_response_hours' => 24,
            'billing_cycle' => 'yearly',
            'contract_amount' => 18000,
            'currency' => 'INR',
            'start_date' => '2027-01-01',
            'end_date' => '2027-12-31',
            'status' => 'active',
            'payment_collection_method' => 'online',
            'initial_payment_amount' => 18000,
        ])->assertRedirect();
        $amc = MaintenanceContract::where('title', 'Annual Website AMC')->firstOrFail();

        // 5. Customer sees all 4 services in My Renewals (even without ServiceRenewal rows!) & can view detail
        $this->actingAs($custUser1)->get(route('client.renewals.index'))
            ->assertOk()
            ->assertSee('client-brand.in')
            ->assertSee('Cloud VPS Pro')
            ->assertSee('WhatsApp Business API')
            ->assertSee('Annual Website AMC')
            ->assertSee('Payment Submitted — Awaiting Verification')
            ->assertSee('Pay Now');

        $this->actingAs($custUser1)->get(route('client.services.show', ['domain', $domain->id]))
            ->assertOk()
            ->assertSee('client-brand.in')
            ->assertSee($domainInv->invoice_number);

        // 6. Customer 2 cannot access Customer 1's services or approve payments
        $this->actingAs($custUser2)->get(route('client.services.show', ['domain', $domain->id]))->assertNotFound();
        $this->actingAs($custUser2)->post(route('admin.payments.verify', $apiPayment))->assertForbidden();

        // 7. Verified online payment settles Domain invoice & activates Domain
        Http::fake([
            'https://api.razorpay.com/v1/orders' => Http::response(['id' => 'order_svc_1', 'amount' => 150000], 200),
        ]);
        $this->actingAs($custUser1)->post(route('client.pay.invoice.initiate', $domainInv))->assertRedirect();
        $txn = \App\Models\PaymentGatewayTransaction::where('invoice_id', $domainInv->id)->firstOrFail();
        $sig = hash_hmac('sha256', 'order_svc_1|pay_svc_1', 'rzp_secret_svc');
        $this->actingAs($custUser1)->post(route('client.payments.callback', $txn), [
            'razorpay_order_id' => 'order_svc_1',
            'razorpay_payment_id' => 'pay_svc_1',
            'razorpay_signature' => $sig,
        ])->assertRedirect(route('client.payments.index'));

        $this->assertSame('paid', $domainInv->fresh()->status);
        $this->assertSame('active', $domain->fresh()->status);

        // 8. Admin approves manual API payment -> updates balance, creates Receipt, activates API service, prevents duplicate approval
        $this->actingAs($admin)->post(route('admin.payments.verify', $apiPayment))->assertSessionHas('success');
        $this->assertSame('verified', $apiPayment->fresh()->status);
        $this->assertSame(0.00, (float) $api->invoices()->first()->balance_due);
        $this->assertNotNull($apiPayment->fresh()->receipt);
        $this->assertSame('active', $api->fresh()->status);

        // Duplicate approval prevented
        $this->actingAs($admin)->post(route('admin.payments.verify', $apiPayment))->assertSessionHas('error');
        $this->assertSame(1, \App\Models\Receipt::where('payment_id', $apiPayment->id)->count());

        // 9. Admin rejects a manual payment -> invoice remains unpaid
        $hostingInv = $hosting->invoices()->firstOrFail();
        $pendingHostingPay = app(\App\Services\Finance\FinancialCalculationService::class)->recordPayment($hostingInv, $admin, [
            'amount' => 12000,
            'payment_method' => 'cheque',
            'transaction_reference' => 'CHQ-101',
            'payment_date' => now()->toDateString(),
            'verify_now' => false,
        ]);
        $this->actingAs($admin)->post(route('admin.payments.reject', $pendingHostingPay), [
            'rejection_reason' => 'Cheque bounced',
        ])->assertSessionHas('success');
        $this->assertSame('rejected', $pendingHostingPay->fresh()->status);
        $this->assertSame(12000.00, (float) $hostingInv->fresh()->balance_due);

        // 10. Initial billing and future renewal billing remain separate
        $domain->update(['expiry_date' => now()->addDays(15)->toDateString()]);
        app(RenewalLifecycleService::class)->syncUpcomingRenewals();
        $this->assertSame(1, ServiceRenewal::where('renewable_type', Domain::class)->where('renewable_id', $domain->id)->count());
        $this->assertNotSame($domainInv->id, ServiceRenewal::where('renewable_id', $domain->id)->first()->invoice_id);
    }
}
