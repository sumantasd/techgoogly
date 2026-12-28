<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Domain;
use App\Models\HostingService;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Receipt;
use App\Models\Role;
use App\Models\User;
use App\Services\Operations\ServiceBillingService;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ServiceOnlineAndManualPaymentTest extends TestCase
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
            'company_name' => 'Billing Corp ' . $user->id,
            'contact_name' => $user->name,
            'email' => $email,
            'phone' => '9876543210',
            'status' => 'active',
        ]);
        return [$user, $customer];
    }

    public function test_online_service_assignment_then_partial_and_full_manual_approval_activates_service_and_generates_receipt(): void
    {
        Http::preventStrayRequests();
        $this->seed(RbacSeeder::class);

        $admin = $this->createUserWithRole('admin', 'admin@techgoogly.test');
        [$custUser, $customer] = $this->createCustomerWithUser('cust-pay@techgoogly.test');
        [$otherUser, $otherCustomer] = $this->createCustomerWithUser('other-pay@techgoogly.test');

        $hosting = HostingService::create([
            'customer_id' => $customer->id,
            'service_name' => 'Managed Cloud VPS',
            'service_category' => 'hosting',
            'provider' => 'AWS',
            'billing_cycle' => 'yearly',
            'expiry_date' => now()->addYear()->toDateString(),
            'renewal_price' => 10000,
            'currency' => 'INR',
            'status' => 'active',
        ]);

        // 1. Admin assigns service with Online Payment
        $billing = app(ServiceBillingService::class);
        $invoice = $billing->createInitialBillingForService($hosting, [
            'payment_collection_method' => 'online',
            'initial_payment_amount' => 10000,
        ], $admin);

        $this->assertNotNull($invoice);
        $this->assertSame('sent', $invoice->status);
        $this->assertSame(10000.0, (float) $invoice->balance_due);
        $this->assertSame('pending_payment', $hosting->fresh()->status);

        // Customer sees invoice & Pay Now option in Customer Portal
        $this->actingAs($custUser)
            ->get(route('client.invoices.show', $invoice))
            ->assertOk()
            ->assertSee($invoice->invoice_number);

        // Another customer cannot view this invoice (403)
        $this->actingAs($otherUser)
            ->get(route('client.invoices.show', $invoice))
            ->assertForbidden();

        // 2. Customer pays 4000 via UPI offline; Admin records partial manual payment on the SAME online invoice
        Storage::fake('local');
        $proof = UploadedFile::fake()->create('upi-slip.png', 100, 'image/png');

        $this->actingAs($admin)
            ->post(route('admin.invoices.payments.store', $invoice), [
                'amount' => 4000,
                'payment_method' => 'upi',
                'transaction_reference' => 'UPI-4000-REF',
                'payment_date' => now()->toDateString(),
                'proof_file' => $proof,
                'verify_now' => false,
            ])
            ->assertRedirect();

        $payment1 = Payment::latest('id')->firstOrFail();
        $this->assertSame('pending', $payment1->status);
        $this->assertNotNull($payment1->proof_path);

        // Unauthorized user (customer) cannot approve manual payment
        $this->actingAs($custUser)
            ->post(route('admin.payments.verify', $payment1))
            ->assertForbidden();

        // Admin approves partial manual payment -> invoice partially_paid, service still pending_payment, receipt generated
        $this->actingAs($admin)
            ->post(route('admin.payments.verify', $payment1))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame('verified', $payment1->fresh()->status);
        $this->assertSame('partially_paid', $invoice->fresh()->status);
        $this->assertSame(4000.0, (float) $invoice->fresh()->paid_amount);
        $this->assertSame(6000.0, (float) $invoice->fresh()->balance_due);
        $this->assertSame('pending_payment', $hosting->fresh()->status);
        $this->assertNotNull($payment1->fresh()->receipt);

        // Duplicate approval prevented
        $receiptCountBefore = Receipt::count();
        $this->actingAs($admin)
            ->post(route('admin.payments.verify', $payment1))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertSame($receiptCountBefore, Receipt::count());

        // Overpayment prevented
        try {
            $this->withoutExceptionHandling()
                ->actingAs($admin)
                ->post(route('admin.invoices.payments.store', $invoice), [
                    'amount' => 7000,
                    'payment_method' => 'cash',
                    'payment_date' => now()->toDateString(),
                ]);
            $this->fail('Expected ValidationException on overpayment.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('amount', $e->errors());
        } finally {
            $this->withExceptionHandling();
        }

        // 3. Admin records & approves remaining 6000 via Cash -> invoice paid, service activated, 2nd receipt generated
        $this->actingAs($admin)
            ->post(route('admin.invoices.payments.store', $invoice), [
                'amount' => 6000,
                'payment_method' => 'cash',
                'transaction_reference' => 'CASH-RCPT-02',
                'payment_date' => now()->toDateString(),
                'verify_now' => true,
            ])
            ->assertRedirect();

        $payment2 = Payment::latest('id')->firstOrFail();
        $this->assertSame('verified', $payment2->status);
        $this->assertSame('paid', $invoice->fresh()->status);
        $this->assertSame(10000.0, (float) $invoice->fresh()->paid_amount);
        $this->assertSame(0.0, (float) $invoice->fresh()->balance_due);
        $this->assertSame('active', $hosting->fresh()->status);
        $this->assertNotNull($payment2->receipt);

        // Customer sees receipt in Customer Portal and another customer cannot access it
        $this->actingAs($custUser)
            ->get(route('client.receipts.show', $payment2->receipt))
            ->assertOk()
            ->assertSee($payment2->receipt->receipt_number);

        $this->actingAs($otherUser)
            ->get(route('client.receipts.show', $payment2->receipt))
            ->assertForbidden();
    }

    public function test_manual_service_assignment_rejection_and_gateway_payment_manual_verify_blocked(): void
    {
        Http::preventStrayRequests();
        $this->seed(RbacSeeder::class);

        $admin = $this->createUserWithRole('admin', 'admin2@techgoogly.test');
        [$custUser, $customer] = $this->createCustomerWithUser('cust-man@techgoogly.test');

        $domain = Domain::create([
            'customer_id' => $customer->id,
            'domain_name' => 'manual-test.in',
            'expiry_date' => now()->addYear()->toDateString(),
            'billing_cycle' => 'yearly',
            'renewal_price' => 1500,
            'currency' => 'INR',
            'status' => 'active',
        ]);

        $billing = app(ServiceBillingService::class);
        $invoice = $billing->createInitialBillingForService($domain, [
            'payment_collection_method' => 'manual',
            'initial_payment_amount' => 1500,
            'manual_payment_method' => 'bank_transfer',
            'manual_transaction_reference' => 'NEFT-FAKE-01',
            'confirm_manual_payment' => false,
        ], $admin);

        $pendingPayment = Payment::where('invoice_id', $invoice->id)->firstOrFail();
        $this->assertSame('pending', $pendingPayment->status);
        $this->assertSame('pending_payment', $domain->fresh()->status);

        // Admin rejects manual payment with reason
        $this->actingAs($admin)
            ->post(route('admin.payments.reject', $pendingPayment), [
                'rejection_reason' => 'UTR not received in bank statement',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame('rejected', $pendingPayment->fresh()->status);
        $this->assertSame('UTR not received in bank statement', $pendingPayment->fresh()->rejection_reason);
        $this->assertSame('pending_payment', $domain->fresh()->status);

        // Gateway payment without verified gateway confirmation cannot be manually approved by Admin
        $gatewayPayment = Payment::create([
            'payment_reference' => 'PAY-GW-999',
            'invoice_id' => $invoice->id,
            'customer_id' => $customer->id,
            'amount' => 1500,
            'currency' => 'INR',
            'payment_method' => 'razorpay',
            'gateway_code' => 'razorpay',
            'gateway_order_id' => 'order_unconfirmed_1',
            'payment_date' => now()->toDateString(),
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.payments.verify', $gatewayPayment))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertSame('pending', $gatewayPayment->fresh()->status);
    }
}
