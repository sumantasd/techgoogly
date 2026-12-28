<?php

namespace Tests\Feature;

use App\Models\ChannelPartner;
use App\Models\Customer;
use App\Models\Domain;
use App\Models\HostingService;
use App\Models\Invoice;
use App\Models\PartnerCommission;
use App\Models\PartnerPayout;
use App\Models\PaymentGatewayConfig;
use App\Models\PaymentGatewayTransaction;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\Role;
use App\Models\ServiceRenewal;
use App\Models\SupportTicket;
use App\Models\User;
use Database\Seeders\PhaseDPaymentGatewaySeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PartnerPortalCompleteUpgradeTest extends TestCase
{
    use RefreshDatabase;

    private function createPartnerUser(string $email, string $code = 'PTR-001'): array
    {
        $user = User::create([
            'name' => 'Partner ' . $code,
            'email' => $email,
            'password' => Hash::make('PartnerPass!123'),
            'is_active' => true,
        ]);
        $role = Role::where('slug', 'partner')->firstOrFail();
        $user->roles()->attach($role->id);

        $partner = ChannelPartner::create([
            'user_id' => $user->id,
            'partner_code' => $code,
            'company_name' => 'Partner Co ' . $code,
            'contact_name' => 'Partner ' . $code,
            'email' => $email,
            'phone' => '9876543210',
            'status' => 'active',
            'commission_type' => 'percentage',
            'default_commission_rate' => 15.00,
        ]);

        return [$user, $partner];
    }

    private function createCustomerForPartner(ChannelPartner $partner, string $email, string $approvalStatus = 'approved'): Customer
    {
        $customer = Customer::create([
            'customer_code' => Customer::generateCode(),
            'company_name' => 'Client ' . uniqid(),
            'contact_name' => 'Client Contact',
            'email' => $email,
            'phone' => '9123456780',
            'status' => 'active',
            'primary_partner_id' => $partner->id,
            'approval_status' => $approvalStatus,
        ]);

        $partner->customers()->attach($customer->id, [
            'relationship_type' => 'referred',
            'assigned_at' => now(),
        ]);

        return $customer;
    }

    public function test_partner_dashboard_sidebar_and_customer_filters(): void
    {
        Http::preventStrayRequests();
        $this->seed(RbacSeeder::class);

        [$partnerUser, $partner] = $this->createPartnerUser('partner1@techgoogly.test', 'PTR-101');
        $activeCust = $this->createCustomerForPartner($partner, 'active-cust@techgoogly.test', 'approved');
        $pendingCust = $this->createCustomerForPartner($partner, 'pending-cust@techgoogly.test', 'pending');

        $this->actingAs($partnerUser)
            ->get(route('partner.dashboard'))
            ->assertOk()
            ->assertSee('Total Customers')
            ->assertSee('Active Customers')
            ->assertSee('Pending Approvals')
            ->assertSee('Upcoming Renewals')
            ->assertSee('Overdue Renewals')
            ->assertSee('Pending Commission')
            ->assertSee('Approved Commission')
            ->assertSee('Paid Commission')
            ->assertSee('Services')
            ->assertSee('Support Tickets')
            ->assertSee('Notifications');

        $this->actingAs($partnerUser)
            ->get(route('partner.customers.index', ['approval_status' => 'pending']))
            ->assertOk()
            ->assertSee($pendingCust->company_name)
            ->assertDontSee($activeCust->company_name);

        $this->actingAs($partnerUser)
            ->get(route('partner.customers.index', ['approval_status' => 'approved']))
            ->assertOk()
            ->assertSee($activeCust->company_name)
            ->assertDontSee($pendingCust->company_name);
    }

    public function test_partner_services_isolation_and_verified_renewal_payment_lifecycle(): void
    {
        Http::preventStrayRequests();
        $this->seed(RbacSeeder::class);
        $this->seed(PhaseDPaymentGatewaySeeder::class);

        $rzpConfig = PaymentGatewayConfig::where('gateway_code', 'razorpay')->firstOrFail();
        $rzpConfig->update([
            'is_active' => true,
            'is_enabled' => true,
            'mode' => 'test',
            'credentials' => ['key_id' => 'rzp_test_123456', 'key_secret' => 'rzp_secret_partner_test'],
            'webhook_secret' => 'whsec_partner_test',
        ]);

        [$partnerUser1, $partner1] = $this->createPartnerUser('partner-a@techgoogly.test', 'PTR-201');
        [$partnerUser2, $partner2] = $this->createPartnerUser('partner-b@techgoogly.test', 'PTR-202');

        $cust1 = $this->createCustomerForPartner($partner1, 'cust1@techgoogly.test', 'approved');
        $cust2 = $this->createCustomerForPartner($partner2, 'cust2@techgoogly.test', 'approved');

        $domain1 = Domain::create([
            'customer_id' => $cust1->id,
            'domain_name' => 'clientone.in',
            'registrar' => 'GoDaddy',
            'registration_date' => now()->subYear()->toDateString(),
            'expiry_date' => now()->addDays(10)->toDateString(),
            'billing_cycle' => 'yearly',
            'renewal_price' => 1499.00,
            'currency' => 'INR',
            'status' => 'active',
        ]);

        $hosting2 = HostingService::create([
            'customer_id' => $cust2->id,
            'service_name' => 'ClientTwo VPS',
            'service_category' => 'hosting',
            'provider' => 'DigitalOcean',
            'billing_cycle' => 'yearly',
            'expiry_date' => now()->addDays(5)->toDateString(),
            'renewal_price' => 9999.00,
            'currency' => 'INR',
            'status' => 'active',
        ]);

        // Partner 1 sees own customer's service, never Partner 2's
        $this->actingAs($partnerUser1)
            ->get(route('partner.services.index', ['category' => 'domain']))
            ->assertOk()
            ->assertSee('clientone.in')
            ->assertDontSee('ClientTwo VPS');

        // Cross-partner service detail and renewal initiation blocked with 403
        $this->actingAs($partnerUser1)
            ->get(route('partner.services.show', [$cust2->id, 'hosting', $hosting2->id]))
            ->assertForbidden();

        $this->actingAs($partnerUser1)
            ->post(route('partner.services.renew', [$cust2->id, 'hosting', $hosting2->id]))
            ->assertForbidden();

        // Partner 1 initiates renewal for clientone.in
        Http::fake([
            'https://api.razorpay.com/v1/orders' => Http::sequence()
                ->push(['id' => 'order_ptr_001', 'amount' => 149900], 200)
                ->push(['id' => 'order_ptr_001b', 'amount' => 149900], 200)
                ->push(['id' => 'order_ptr_002', 'amount' => 149900], 200),
        ]);

        $initRes = $this->actingAs($partnerUser1)
            ->post(route('partner.services.renew', [$cust1->id, 'domain', $domain1->id]));
        $initRes->assertRedirect();

        $txn = PaymentGatewayTransaction::latest('id')->firstOrFail();
        $this->assertSame('order_ptr_001', $txn->gateway_order_id);
        $this->assertSame(1499.0, (float) $txn->total_amount);

        // Checkout page loads with Razorpay SDK, Key ID, Order ID, and Pay button
        $this->actingAs($partnerUser1)
            ->get(route('partner.payments.checkout', $txn))
            ->assertOk()
            ->assertSee('Complete Customer Renewal')
            ->assertSee('https://checkout.razorpay.com/v1/checkout.js', false)
            ->assertSee('partner-rzp-pay-btn', false)
            ->assertSee('rzp_test_123456')
            ->assertSee('order_ptr_001')
            ->assertSee('1,499.00');

        // Partner can cancel a pending checkout cleanly
        $this->actingAs($partnerUser1)
            ->post(route('partner.payments.cancel', $txn))
            ->assertRedirect(route('partner.services.renewals'));
        $this->assertSame('abandoned', $txn->fresh()->status);

        // Fresh order for signature tests
        $this->actingAs($partnerUser1)
            ->post(route('partner.services.renew', [$cust1->id, 'domain', $domain1->id]))
            ->assertRedirect();
        $txn = PaymentGatewayTransaction::latest('id')->firstOrFail();

        // Invalid signature must fail and NOT renew domain
        $originalExpiry = $domain1->expiry_date->toDateString();
        $this->actingAs($partnerUser1)
            ->post(route('partner.payments.callback', $txn), [
                'razorpay_order_id' => 'order_ptr_001',
                'razorpay_payment_id' => 'pay_ptr_001',
                'razorpay_signature' => 'tampered_signature',
            ])
            ->assertRedirect(route('partner.services.renewals'));

        $this->assertSame('failed', $txn->fresh()->status);
        $this->assertSame($originalExpiry, $domain1->fresh()->expiry_date->toDateString());

        // Valid signature via fresh transaction settles renewal & extends expiry date
        $this->actingAs($partnerUser1)
            ->post(route('partner.services.renew', [$cust1->id, 'domain', $domain1->id]))
            ->assertRedirect();

        $txn2 = PaymentGatewayTransaction::latest('id')->firstOrFail();
        $validSig = hash_hmac('sha256', 'order_ptr_002|pay_ptr_002', 'rzp_secret_partner_test');

        $this->actingAs($partnerUser1)
            ->post(route('partner.payments.callback', $txn2), [
                'razorpay_order_id' => 'order_ptr_002',
                'razorpay_payment_id' => 'pay_ptr_002',
                'razorpay_signature' => $validSig,
            ])
            ->assertRedirect(route('partner.services.renewals', ['filter' => 'history']))
            ->assertSessionHas('success');

        $this->assertSame('captured', $txn2->fresh()->status);
        $this->assertSame('paid', $txn2->serviceRenewal->fresh()->payment_status);
        $this->assertTrue($domain1->fresh()->expiry_date->gt($domain1->expiry_date->copy()->subDays(1)));
        $this->assertNotSame($originalExpiry, $domain1->fresh()->expiry_date->toDateString());
    }

    public function test_partner_projects_milestones_commissions_tickets_and_notifications(): void
    {
        Http::preventStrayRequests();
        $this->seed(RbacSeeder::class);

        [$partnerUser, $partner] = $this->createPartnerUser('partner-full@techgoogly.test', 'PTR-301');
        [$otherUser, $otherPartner] = $this->createPartnerUser('partner-other@techgoogly.test', 'PTR-302');

        $customer = $this->createCustomerForPartner($partner, 'cust-proj@techgoogly.test', 'approved');

        $project = Project::create([
            'project_code' => 'PRJ-2026-801',
            'title' => 'Partner Client Portal Build',
            'customer_id' => $customer->id,
            'partner_id' => $partner->id,
            'status' => 'in_progress',
            'priority' => 'high',
            'progress_percent' => 65,
            'internal_notes' => 'CONFIDENTIAL_INTERNAL_MARGIN_NOTE',
        ]);

        ProjectMilestone::create([
            'project_id' => $project->id,
            'title' => 'Phase 1 Advance',
            'sequence_order' => 1,
            'billing_type' => 'percentage',
            'percentage' => 40,
            'amount' => 40000,
            'status' => 'paid',
            'due_date' => now()->addDays(5)->toDateString(),
        ]);

        $invoice = Invoice::create([
            'invoice_number' => 'INV-2026-801',
            'customer_id' => $customer->id,
            'project_id' => $project->id,
            'title' => 'Phase 1 Invoice',
            'currency' => 'INR',
            'subtotal' => 40000,
            'grand_total' => 40000,
            'paid_amount' => 40000,
            'balance_due' => 0,
            'invoice_date' => now()->toDateString(),
            'due_date' => now()->toDateString(),
            'status' => 'paid',
        ]);

        PartnerCommission::create([
            'commission_code' => 'COM-PTR-801',
            'partner_id' => $partner->id,
            'project_id' => $project->id,
            'customer_id' => $customer->id,
            'invoice_id' => $invoice->id,
            'commission_type' => 'percentage',
            'commission_rate' => 15,
            'base_amount' => 40000,
            'commission_amount' => 6000,
            'paid_amount' => 2000,
            'balance_amount' => 4000,
            'status' => 'approved',
        ]);

        PartnerPayout::create([
            'payout_code' => 'PAY-PTR-001',
            'partner_id' => $partner->id,
            'amount' => 2000,
            'payment_method' => 'bank_transfer',
            'payment_reference' => 'NEFT123456',
            'payout_date' => now()->toDateString(),
        ]);

        // Projects, milestones, progress — internal notes must never leak
        $this->actingAs($partnerUser)
            ->get(route('partner.projects.show', $project))
            ->assertOk()
            ->assertSee('Partner Client Portal Build')
            ->assertDontSee('CONFIDENTIAL_INTERNAL_MARGIN_NOTE');

        $this->actingAs($partnerUser)
            ->get(route('partner.milestones.index'))
            ->assertOk()
            ->assertSee('Phase 1 Advance');

        $this->actingAs($partnerUser)
            ->get(route('partner.projects.progress'))
            ->assertOk()
            ->assertSee('65%');

        // Commissions, payouts, outstanding
        $this->actingAs($partnerUser)
            ->get(route('partner.commissions.index'))
            ->assertOk()
            ->assertSee('COM-PTR-801');

        $this->actingAs($partnerUser)
            ->get(route('partner.commissions.payouts'))
            ->assertOk()
            ->assertSee('PAY-PTR-001');

        $this->actingAs($partnerUser)
            ->get(route('partner.commissions.outstanding'))
            ->assertOk()
            ->assertSee('4,000.00');

        // Support tickets create, show, reply, and isolation
        $this->actingAs($partnerUser)
            ->post(route('partner.tickets.store'), [
                'subject' => 'Need SSL renewal help',
                'category' => 'payment_invoice',
                'priority' => 'high',
                'customer_id' => $customer->id,
                'project_id' => $project->id,
                'description' => 'Please assist with client SSL renewal.',
            ])
            ->assertRedirect();

        $ticket = SupportTicket::latest('id')->firstOrFail();
        $this->assertSame($partner->id, $ticket->partner_id);

        $this->actingAs($partnerUser)
            ->post(route('partner.tickets.reply', $ticket), [
                'message' => 'Follow up on ticket.',
            ])
            ->assertRedirect();

        $this->actingAs($otherUser)
            ->get(route('partner.tickets.show', $ticket))
            ->assertForbidden();

        // Notifications page
        $this->actingAs($partnerUser)
            ->get(route('partner.notifications.index'))
            ->assertOk()
            ->assertSee('Notifications');
    }

    public function test_partner_kyc_submission_isolation_and_history(): void
    {
        Http::preventStrayRequests();
        $this->seed(RbacSeeder::class);

        [$partnerUser1, $partner1] = $this->createPartnerUser('partner-kyc1@techgoogly.test', 'PTR-401');
        [$partnerUser2, $partner2] = $this->createPartnerUser('partner-kyc2@techgoogly.test', 'PTR-402');

        $this->actingAs($partnerUser1)
            ->get(route('partner.kyc.index'))
            ->assertOk()
            ->assertSee('Partner KYC Dashboard')
            ->assertSee('Not Submitted');

        $this->actingAs($partnerUser1)
            ->get(route('partner.kyc.submit'))
            ->assertOk()
            ->assertSee('Submit Partner KYC');

        \Illuminate\Support\Facades\Storage::fake('local');
        $file = \Illuminate\Http\UploadedFile::fake()->create('pan.pdf', 120, 'application/pdf');

        $this->actingAs($partnerUser1)
            ->post(route('partner.kyc.save'), [
                'kyc_type' => 'business',
                'full_legal_name' => 'Partner Legal',
                'business_name' => 'Partner Co PTR-401',
                'pan_number' => 'ABCDE1234F',
                'gstin' => '19ABCDE1234F1Z5',
                'action' => 'submit',
                'documents' => ['pan_document' => $file],
            ])
            ->assertRedirect(route('partner.kyc.index'));

        $this->actingAs($partnerUser1)
            ->get(route('partner.kyc.index'))
            ->assertOk()
            ->assertSee('Pending Review')
            ->assertSee('AB******4F');

        $this->actingAs($partnerUser1)
            ->get(route('partner.kyc.history'))
            ->assertOk()
            ->assertSee('Partner submitted KYC for verification.');

        $doc = \App\Models\CustomerKycDocument::latest('id')->firstOrFail();
        $this->actingAs($partnerUser1)
            ->get(route('partner.kyc.documents.download', $doc))
            ->assertOk();

        // Cross-partner document download must be blocked with 403
        $this->actingAs($partnerUser2)
            ->get(route('partner.kyc.documents.download', $doc))
            ->assertForbidden();
    }

    public function test_partner_renewal_filters_upcoming_overdue_history_and_isolation(): void
    {
        Http::preventStrayRequests();
        $this->seed(RbacSeeder::class);

        [$partnerUser1, $partner1] = $this->createPartnerUser('partner-ren1@techgoogly.test', 'PTR-501');
        [$partnerUser2, $partner2] = $this->createPartnerUser('partner-ren2@techgoogly.test', 'PTR-502');

        $cust1 = $this->createCustomerForPartner($partner1, 'cust-ren1@techgoogly.test', 'approved');
        $cust2 = $this->createCustomerForPartner($partner2, 'cust-ren2@techgoogly.test', 'approved');

        $domain1 = Domain::create([
            'customer_id' => $cust1->id,
            'domain_name' => 'ren-test1.in',
            'expiry_date' => now()->addDays(10)->toDateString(),
            'billing_cycle' => 'yearly',
            'renewal_price' => 1200,
            'currency' => 'INR',
            'status' => 'active',
        ]);

        $domain2 = Domain::create([
            'customer_id' => $cust2->id,
            'domain_name' => 'ren-other.in',
            'expiry_date' => now()->addDays(10)->toDateString(),
            'billing_cycle' => 'yearly',
            'renewal_price' => 1200,
            'currency' => 'INR',
            'status' => 'active',
        ]);

        $upcoming = ServiceRenewal::create([
            'renewal_number' => 'REN-2026-9001',
            'customer_id' => $cust1->id,
            'renewable_type' => $domain1->getMorphClass(),
            'renewable_id' => $domain1->id,
            'service_category' => 'domain_renewal',
            'billing_cycle' => 'yearly',
            'period_start_date' => now()->toDateString(),
            'period_end_date' => now()->addYear()->toDateString(),
            'due_date' => now()->addDays(10)->toDateString(),
            'next_expiry_date' => now()->addYear()->toDateString(),
            'amount' => 1200,
            'currency' => 'INR',
            'status' => 'upcoming',
            'payment_status' => 'unpaid',
        ]);

        $overdue = ServiceRenewal::create([
            'renewal_number' => 'REN-2026-9002',
            'customer_id' => $cust1->id,
            'renewable_type' => $domain1->getMorphClass(),
            'renewable_id' => $domain1->id,
            'service_category' => 'domain_renewal',
            'billing_cycle' => 'yearly',
            'period_start_date' => now()->subDays(15)->toDateString(),
            'period_end_date' => now()->addYear()->toDateString(),
            'due_date' => now()->subDays(5)->toDateString(),
            'next_expiry_date' => now()->addYear()->toDateString(),
            'amount' => 1200,
            'currency' => 'INR',
            'status' => 'overdue',
            'payment_status' => 'unpaid',
        ]);

        $completed = ServiceRenewal::create([
            'renewal_number' => 'REN-2026-9003',
            'customer_id' => $cust1->id,
            'renewable_type' => $domain1->getMorphClass(),
            'renewable_id' => $domain1->id,
            'service_category' => 'domain_renewal',
            'billing_cycle' => 'yearly',
            'period_start_date' => now()->subYear()->toDateString(),
            'period_end_date' => now()->toDateString(),
            'due_date' => now()->subYear()->toDateString(),
            'next_expiry_date' => now()->toDateString(),
            'amount' => 1200,
            'currency' => 'INR',
            'status' => 'renewed',
            'payment_status' => 'paid',
            'renewed_at' => now()->subDays(2),
        ]);

        $otherCompleted = ServiceRenewal::create([
            'renewal_number' => 'REN-2026-9004',
            'customer_id' => $cust2->id,
            'renewable_type' => $domain2->getMorphClass(),
            'renewable_id' => $domain2->id,
            'service_category' => 'domain_renewal',
            'billing_cycle' => 'yearly',
            'period_start_date' => now()->subYear()->toDateString(),
            'period_end_date' => now()->toDateString(),
            'due_date' => now()->subYear()->toDateString(),
            'next_expiry_date' => now()->toDateString(),
            'amount' => 1200,
            'currency' => 'INR',
            'status' => 'renewed',
            'payment_status' => 'paid',
        ]);

        // History filter returns 200, shows paid/renewed, excludes unpaid and other partner's
        $this->actingAs($partnerUser1)
            ->get(route('partner.services.renewals', ['filter' => 'history']))
            ->assertOk()
            ->assertSee($completed->renewal_number)
            ->assertDontSee($upcoming->renewal_number)
            ->assertDontSee($overdue->renewal_number)
            ->assertDontSee($otherCompleted->renewal_number);

        // Upcoming filter
        $this->actingAs($partnerUser1)
            ->get(route('partner.services.renewals', ['filter' => 'upcoming']))
            ->assertOk()
            ->assertSee($upcoming->renewal_number)
            ->assertDontSee($overdue->renewal_number)
            ->assertDontSee($completed->renewal_number);

        // Overdue filter
        $this->actingAs($partnerUser1)
            ->get(route('partner.services.renewals', ['filter' => 'overdue']))
            ->assertOk()
            ->assertSee($overdue->renewal_number)
            ->assertDontSee($upcoming->renewal_number)
            ->assertDontSee($completed->renewal_number);

        // Cross-partner renewal pay blocked
        $this->actingAs($partnerUser1)
            ->post(route('partner.renewals.pay', $otherCompleted))
            ->assertForbidden();
    }

    public function test_partner_customer_financial_history_and_cross_partner_isolation(): void
    {
        Http::preventStrayRequests();
        $this->seed(RbacSeeder::class);

        [$partnerUser1, $partner1] = $this->createPartnerUser('partner-fin1@techgoogly.test', 'PTR-601');
        [$partnerUser2, $partner2] = $this->createPartnerUser('partner-fin2@techgoogly.test', 'PTR-602');

        $cust1 = $this->createCustomerForPartner($partner1, 'cust-fin1@techgoogly.test', 'approved');
        $cust2 = $this->createCustomerForPartner($partner2, 'cust-fin2@techgoogly.test', 'approved');

        $paidInvoice = Invoice::create([
            'invoice_number' => 'INV-2026-6001',
            'customer_id' => $cust1->id,
            'title' => 'Paid Web Project',
            'currency' => 'INR',
            'subtotal' => 10000,
            'grand_total' => 10000,
            'paid_amount' => 10000,
            'balance_due' => 0,
            'invoice_date' => now()->subDays(10)->toDateString(),
            'due_date' => now()->subDays(3)->toDateString(),
            'status' => 'paid',
        ]);

        $partialInvoice = Invoice::create([
            'invoice_number' => 'INV-2026-6002',
            'customer_id' => $cust1->id,
            'title' => 'Partial App Build',
            'currency' => 'INR',
            'subtotal' => 20000,
            'grand_total' => 20000,
            'paid_amount' => 5000,
            'balance_due' => 15000,
            'invoice_date' => now()->subDays(5)->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
            'status' => 'partially_paid',
        ]);

        $draftInvoice = Invoice::create([
            'invoice_number' => 'INV-2026-6003-DRAFT',
            'customer_id' => $cust1->id,
            'title' => 'Draft Hidden Invoice',
            'currency' => 'INR',
            'subtotal' => 5000,
            'grand_total' => 5000,
            'paid_amount' => 0,
            'balance_due' => 5000,
            'invoice_date' => now()->toDateString(),
            'due_date' => now()->addDays(15)->toDateString(),
            'status' => 'draft',
        ]);

        $payment = \App\Models\Payment::create([
            'payment_reference' => 'PAY-FIN-6001',
            'invoice_id' => $paidInvoice->id,
            'customer_id' => $cust1->id,
            'amount' => 10000,
            'payment_method' => 'bank_transfer',
            'transaction_reference' => 'UTR998877',
            'payment_date' => now()->subDays(9)->toDateString(),
            'status' => 'verified',
        ]);

        $receipt = \App\Models\Receipt::create([
            'receipt_number' => 'RCPT-2026-6001',
            'payment_id' => $payment->id,
            'invoice_id' => $paidInvoice->id,
            'customer_id' => $cust1->id,
            'amount_received' => 10000,
            'payment_method' => 'bank_transfer',
            'payment_date' => now()->subDays(9)->toDateString(),
            'issued_at' => now()->subDays(9),
        ]);

        // Partner 1 sees Financial History tabs, invoices, payment ref, receipt, and outstanding balance
        $this->actingAs($partnerUser1)
            ->get(route('partner.customers.show', $cust1))
            ->assertOk()
            ->assertSee('Financial History')
            ->assertSee('INV-2026-6001')
            ->assertSee('INV-2026-6002')
            ->assertDontSee('INV-2026-6003-DRAFT')
            ->assertSee('UTR998877')
            ->assertSee('RCPT-2026-6001')
            ->assertSee('15,000.00');

        // Partner 1 can view invoice details & download invoice PDF
        $this->actingAs($partnerUser1)
            ->get(route('partner.invoices.show', $paidInvoice))
            ->assertOk()
            ->assertSee('INV-2026-6001');

        $this->actingAs($partnerUser1)
            ->get(route('partner.invoices.pdf', $paidInvoice))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        // Partner 1 cannot view draft invoice
        $this->actingAs($partnerUser1)
            ->get(route('partner.invoices.show', $draftInvoice))
            ->assertForbidden();

        // Partner 1 can view receipt & download receipt PDF
        $this->actingAs($partnerUser1)
            ->get(route('partner.receipts.show', $receipt))
            ->assertOk()
            ->assertSee('RCPT-2026-6001');

        $this->actingAs($partnerUser1)
            ->get(route('partner.receipts.pdf', $receipt))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        // Partner 2 cannot access Partner 1's customer, invoice, invoice PDF, receipt, or receipt PDF
        $this->actingAs($partnerUser2)->get(route('partner.customers.show', $cust1))->assertForbidden();
        $this->actingAs($partnerUser2)->get(route('partner.invoices.show', $paidInvoice))->assertForbidden();
        $this->actingAs($partnerUser2)->get(route('partner.invoices.pdf', $paidInvoice))->assertForbidden();
        $this->actingAs($partnerUser2)->get(route('partner.receipts.show', $receipt))->assertForbidden();
        $this->actingAs($partnerUser2)->get(route('partner.receipts.pdf', $receipt))->assertForbidden();
    }
}
