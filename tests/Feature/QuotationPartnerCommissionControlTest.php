<?php

namespace Tests\Feature;

use App\Models\ChannelPartner;
use App\Models\Customer;
use App\Models\PartnerCommission;
use App\Models\PartnerPayout;
use App\Models\Project;
use App\Models\Quotation;
use App\Models\Role;
use App\Models\User;
use App\Services\Finance\FinancialCalculationService;
use App\Services\Finance\QuotationWorkflowService;
use App\Services\Partner\PartnerCommissionService;
use App\Services\Payments\ProjectMilestoneBillingService;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class QuotationPartnerCommissionControlTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $partnerAUser;
    private User $partnerBUser;
    private ChannelPartner $partnerA;
    private ChannelPartner $partnerB;
    private Customer $customerWithPartnerA;
    private Customer $customerWithoutPartner;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RbacSeeder::class);

        $adminRole = Role::where('slug', 'admin')->firstOrFail();
        $this->admin = User::factory()->create(['is_active' => true]);
        $this->admin->roles()->sync([$adminRole->id]);

        $partnerRole = Role::where('slug', 'partner')->firstOrFail();
        $this->partnerAUser = User::factory()->create(['is_active' => true]);
        $this->partnerAUser->roles()->sync([$partnerRole->id]);
        $this->partnerA = ChannelPartner::create([
            'user_id' => $this->partnerAUser->id,
            'partner_code' => 'PRT-A-01',
            'company_name' => 'Partner Alpha',
            'contact_name' => 'Alpha',
            'email' => 'alpha@example.test',
            'commission_type' => 'percentage',
            'commission_rate' => 15.0,
            'commission_calculation_basis' => 'invoice_total',
            'status' => 'active',
        ]);

        $this->partnerBUser = User::factory()->create(['is_active' => true]);
        $this->partnerBUser->roles()->sync([$partnerRole->id]);
        $this->partnerB = ChannelPartner::create([
            'user_id' => $this->partnerBUser->id,
            'partner_code' => 'PRT-B-02',
            'company_name' => 'Partner Beta',
            'contact_name' => 'Beta',
            'email' => 'beta@example.test',
            'commission_type' => 'percentage',
            'commission_rate' => 10.0,
            'commission_calculation_basis' => 'collected_amount',
            'status' => 'active',
        ]);

        $this->customerWithPartnerA = Customer::create([
            'customer_code' => 'CUST-PA-01',
            'company_name' => 'Assigned Client',
            'contact_name' => 'Assigned Owner',
            'email' => 'assigned@example.test',
            'phone' => '9876543210',
            'primary_partner_id' => $this->partnerA->id,
            'status' => 'active',
        ]);
        $this->partnerA->customers()->attach($this->customerWithPartnerA->id, [
            'relationship_type' => 'primary',
            'is_active' => true,
            'assigned_at' => now(),
        ]);

        $this->customerWithoutPartner = Customer::create([
            'customer_code' => 'CUST-NP-02',
            'company_name' => 'Direct Client',
            'contact_name' => 'Direct Owner',
            'email' => 'direct@example.test',
            'phone' => '9876543211',
            'status' => 'active',
        ]);
    }

    public function test_scenario_a_and_d_customer_assigned_to_partner_a_with_commission_disabled_generates_zero_commission(): void
    {
        $this->actingAs($this->admin)->post(route('admin.quotations.store'), [
            'customer_id' => $this->customerWithPartnerA->id,
            'title' => 'No Commission Project Quote',
            'currency' => 'INR',
            'discount_type' => 'none',
            'tax_type' => 'none',
            'partner_commission_enabled' => '0',
            'items' => [['item_name' => 'Web App', 'quantity' => 1, 'unit_price' => 50000]],
        ])->assertRedirect();

        $quotation = Quotation::firstOrFail();
        $this->assertFalse((bool) $quotation->partner_commission_enabled);
        $this->assertNull($quotation->commission_partner_id);

        $quotation->update(['status' => 'admin_approved', 'approved_by_user_id' => $this->admin->id, 'approved_at' => now()]);
        $project = app(QuotationWorkflowService::class)->convertToProject($quotation, $this->admin, [
            'title' => 'No Commission Project',
            'budget' => 50000,
        ], [
            ['title' => 'Advance', 'billing_type' => 'percentage', 'billing_percentage' => 100],
        ], true);

        $this->assertFalse((bool) $project->partner_commission_enabled);
        $this->assertNull($project->partner_id);

        $invoice = $project->milestones->first()->invoice;
        app(FinancialCalculationService::class)->recordPayment($invoice, $this->admin, [
            'amount' => 50000,
            'payment_method' => 'upi',
            'transaction_reference' => 'UPI-NOCOMM-1',
            'payment_date' => now()->toDateString(),
            'verify_now' => true,
        ]);

        // Even though customer belongs to Partner A, NO commission is generated
        $this->assertSame(0, PartnerCommission::count());
        $this->actingAs($this->partnerAUser)
            ->get(route('partner.commissions.index'))
            ->assertOk()
            ->assertDontSee('No Commission Project');
    }

    public function test_scenario_b_e_f_explicit_partner_b_selection_partial_payments_and_full_payout(): void
    {
        // Customer belongs to Partner A, Admin explicitly selects Partner B (10% Collected Amount)
        $this->actingAs($this->admin)->post(route('admin.quotations.store'), [
            'customer_id' => $this->customerWithPartnerA->id,
            'title' => 'Partner B Commission Quote',
            'currency' => 'INR',
            'discount_type' => 'none',
            'tax_type' => 'none',
            'partner_commission_enabled' => '1',
            'commission_partner_id' => $this->partnerB->id,
            'commission_type' => 'percentage',
            'commission_value' => 10,
            'commission_basis' => 'collected_amount',
            'commission_notes' => 'Special partner commission approved for this project.',
            'items' => [['item_name' => 'Enterprise Platform', 'quantity' => 1, 'unit_price' => 50000]],
        ])->assertRedirect();

        $quotation = Quotation::firstOrFail();
        $this->assertTrue((bool) $quotation->partner_commission_enabled);
        $this->assertSame($this->partnerB->id, (int) $quotation->commission_partner_id);

        $quotation->update(['status' => 'admin_approved', 'approved_by_user_id' => $this->admin->id, 'approved_at' => now()]);
        $project = app(QuotationWorkflowService::class)->convertToProject($quotation, $this->admin, [
            'title' => 'Partner B Project',
            'budget' => 50000,
        ], [
            ['title' => 'Full Schedule', 'billing_type' => 'percentage', 'billing_percentage' => 100],
        ], true);

        $this->assertSame($this->partnerB->id, (int) $project->partner_id);
        $this->assertTrue((bool) $project->partner_commission_enabled);

        $invoice = $project->milestones->first()->invoice;
        $calc = app(FinancialCalculationService::class);
        $commSvc = app(PartnerCommissionService::class);

        // Partial payment ₹10,000 -> Partner B gets ₹1,000, Partner A gets ₹0
        $p1 = $calc->recordPayment($invoice, $this->admin, [
            'amount' => 10000,
            'payment_method' => 'bank_transfer',
            'transaction_reference' => 'NEFT-10K',
            'payment_date' => now()->toDateString(),
            'verify_now' => true,
        ]);

        // Duplicate sync call must not duplicate commission
        $commSvc->syncCommissionForVerifiedPayment($p1, $this->admin);

        $this->assertSame(1, PartnerCommission::count());
        $this->assertSame(0, PartnerCommission::where('partner_id', $this->partnerA->id)->count());
        $comm = PartnerCommission::where('partner_id', $this->partnerB->id)->firstOrFail();
        $this->assertSame($quotation->id, (int) $comm->quotation_id);
        $this->assertEquals(1000.00, (float) $comm->commission_amount);

        // Second partial payment ₹20,000 -> total collected ₹30,000 -> commission ₹3,000
        $calc->recordPayment($invoice->fresh(), $this->admin, [
            'amount' => 20000,
            'payment_method' => 'upi',
            'transaction_reference' => 'UPI-20K',
            'payment_date' => now()->toDateString(),
            'verify_now' => true,
        ]);
        $this->assertEquals(3000.00, (float) $comm->fresh()->commission_amount);

        // Partner B sees commission; Partner A sees nothing
        $this->actingAs($this->partnerBUser)
            ->get(route('partner.commissions.index'))
            ->assertOk()
            ->assertSee($comm->commission_code)
            ->assertSee('3,000.00');
        $this->actingAs($this->partnerAUser)
            ->get(route('partner.commissions.index'))
            ->assertOk()
            ->assertDontSee($comm->commission_code);

        // Approve & mark payable, then partial payout ₹1,200, then final payout ₹1,800, then reject overpayment
        $commSvc->approveCommission($comm->fresh(), $this->admin, true);
        $payout1 = $commSvc->recordPayout($this->partnerB, $this->admin, [$comm->id], [
            'amount' => 1200,
            'payment_method' => 'bank_transfer',
            'transaction_reference' => 'PAYOUT-1',
            'payout_date' => now()->toDateString(),
        ]);
        $this->assertEquals(1800.00, (float) $comm->fresh()->balance_amount);

        $commSvc->recordPayout($this->partnerB, $this->admin, [$comm->id], [
            'amount' => 1800,
            'payment_method' => 'bank_transfer',
            'transaction_reference' => 'PAYOUT-2',
            'payout_date' => now()->toDateString(),
        ]);
        $this->assertSame('paid', $comm->fresh()->status);
        $this->assertEquals(0.00, (float) $comm->fresh()->balance_amount);
        $this->assertSame(2, PartnerPayout::where('partner_id', $this->partnerB->id)->count());

        // Duplicate payout on already paid commission rejected
        $this->expectException(ValidationException::class);
        $commSvc->recordPayout($this->partnerB, $this->admin, [$comm->id], [
            'amount' => 100,
            'payment_method' => 'bank_transfer',
            'transaction_reference' => 'PAYOUT-DUP',
            'payout_date' => now()->toDateString(),
        ]);
    }

    public function test_scenario_c_direct_customer_without_partner_can_assign_partner_b_fixed_invoice_total(): void
    {
        $this->actingAs($this->admin)->post(route('admin.quotations.store'), [
            'customer_id' => $this->customerWithoutPartner->id,
            'title' => 'Direct Customer Fixed Commission',
            'currency' => 'INR',
            'discount_type' => 'none',
            'tax_type' => 'none',
            'partner_commission_enabled' => '1',
            'commission_partner_id' => $this->partnerB->id,
            'commission_type' => 'fixed',
            'commission_value' => 2500,
            'commission_basis' => 'invoice_total',
            'items' => [['item_name' => 'Custom CRM', 'quantity' => 1, 'unit_price' => 40000]],
        ])->assertRedirect();

        $quotation = Quotation::firstOrFail();
        $quotation->update(['status' => 'admin_approved', 'approved_by_user_id' => $this->admin->id, 'approved_at' => now()]);
        $project = app(QuotationWorkflowService::class)->convertToProject($quotation, $this->admin, [
            'title' => 'Direct CRM Project',
            'budget' => 40000,
        ], [
            ['title' => 'Milestone 1', 'billing_type' => 'percentage', 'billing_percentage' => 100],
        ], true);

        $invoice = $project->milestones->first()->invoice;
        app(FinancialCalculationService::class)->recordPayment($invoice, $this->admin, [
            'amount' => 40000,
            'payment_method' => 'upi',
            'transaction_reference' => 'UPI-FIXED-1',
            'payment_date' => now()->toDateString(),
            'verify_now' => true,
        ]);

        $comm = PartnerCommission::where('partner_id', $this->partnerB->id)->firstOrFail();
        $this->assertEquals(2500.00, (float) $comm->commission_amount);
    }

    public function test_domain_hosting_ssl_api_amc_renewals_and_extra_services_generate_zero_commission(): void
    {
        $calc = app(FinancialCalculationService::class);

        // Even if customer has an approved Project with Partner B commission enabled,
        // standalone Domain/Hosting/SSL/API/AMC/Renewal/Extra-Service invoices MUST generate ZERO commission.
        $project = Project::create([
            'project_code' => 'PRJ-SVC-ZERO',
            'customer_id' => $this->customerWithPartnerA->id,
            'partner_id' => $this->partnerB->id,
            'partner_commission_enabled' => true,
            'commission_type' => 'percentage',
            'commission_rate' => 10,
            'commission_calculation_basis' => 'collected_amount',
            'title' => 'Approved Project',
            'budget' => 50000,
            'currency' => 'INR',
            'status' => 'in_progress',
        ]);

        $domain = \App\Models\Domain::create([
            'customer_id' => $this->customerWithPartnerA->id,
            'project_id' => $project->id,
            'domain_name' => 'nocomm.in',
            'expiry_date' => now()->addDays(15)->toDateString(),
            'billing_cycle' => 'yearly',
            'renewal_price' => 1999,
            'currency' => 'INR',
            'status' => 'active',
        ]);
        $hosting = \App\Models\HostingService::create([
            'customer_id' => $this->customerWithPartnerA->id,
            'project_id' => $project->id,
            'service_name' => 'Cloud Host',
            'service_category' => 'hosting',
            'expiry_date' => now()->addDays(15)->toDateString(),
            'billing_cycle' => 'yearly',
            'renewal_price' => 2999,
            'currency' => 'INR',
            'status' => 'active',
        ]);
        $ssl = \App\Models\HostingService::create([
            'customer_id' => $this->customerWithPartnerA->id,
            'project_id' => $project->id,
            'service_name' => 'Wildcard SSL',
            'service_category' => 'ssl',
            'expiry_date' => now()->addDays(15)->toDateString(),
            'billing_cycle' => 'yearly',
            'renewal_price' => 1499,
            'currency' => 'INR',
            'status' => 'active',
        ]);
        $api = \App\Models\ApiIntegration::create([
            'customer_id' => $this->customerWithPartnerA->id,
            'project_id' => $project->id,
            'integration_name' => 'SMS API',
            'service_category' => 'sms_gateway',
            'expiry_date' => now()->addDays(15)->toDateString(),
            'billing_cycle' => 'yearly',
            'renewal_price' => 2499,
            'currency' => 'INR',
            'status' => 'active',
        ]);
        $amc = \App\Models\MaintenanceContract::create([
            'customer_id' => $this->customerWithPartnerA->id,
            'project_id' => $project->id,
            'contract_code' => 'AMC-ZERO-1',
            'title' => 'Yearly AMC',
            'start_date' => now()->subYear()->toDateString(),
            'end_date' => now()->addDays(15)->toDateString(),
            'next_billing_date' => now()->addDays(15)->toDateString(),
            'billing_cycle' => 'yearly',
            'contract_amount' => 12000,
            'currency' => 'INR',
            'status' => 'active',
        ]);

        $prohibitedCases = [
            ['billable_type' => $domain->getMorphClass(), 'billable_id' => $domain->id, 'payment_category' => 'domain_renewal', 'title' => 'Domain Registration'],
            ['billable_type' => $hosting->getMorphClass(), 'billable_id' => $hosting->id, 'payment_category' => 'hosting_renewal', 'title' => 'Hosting Initial'],
            ['billable_type' => $ssl->getMorphClass(), 'billable_id' => $ssl->id, 'payment_category' => 'ssl_renewal', 'title' => 'SSL Certificate'],
            ['billable_type' => $api->getMorphClass(), 'billable_id' => $api->id, 'payment_category' => 'api_integration', 'title' => 'API Integration'],
            ['billable_type' => $amc->getMorphClass(), 'billable_id' => $amc->id, 'payment_category' => 'maintenance_amc', 'title' => 'AMC Contract'],
            ['billable_type' => null, 'billable_id' => null, 'payment_category' => 'extra_service', 'title' => 'Extra Add-on Service'],
        ];

        foreach ($prohibitedCases as $idx => $case) {
            $inv = \App\Models\Invoice::create([
                'invoice_number' => 'INV-PROH-' . ($idx + 1),
                'customer_id' => $this->customerWithPartnerA->id,
                'project_id' => $project->id,
                'billable_type' => $case['billable_type'],
                'billable_id' => $case['billable_id'],
                'payment_category' => $case['payment_category'],
                'created_by' => $this->admin->id,
                'title' => $case['title'],
                'currency' => 'INR',
                'subtotal' => 2000,
                'grand_total' => 2000,
                'paid_amount' => 0,
                'balance_due' => 2000,
                'invoice_date' => now()->toDateString(),
                'due_date' => now()->addDays(7)->toDateString(),
                'status' => 'issued',
            ]);
            $calc->recordPayment($inv, $this->admin, [
                'amount' => 2000,
                'payment_method' => 'upi',
                'transaction_reference' => 'UPI-PROH-' . ($idx + 1),
                'payment_date' => now()->toDateString(),
                'verify_now' => true,
            ]);
        }

        // Renewal invoice also generates ZERO commission
        $ren = \App\Models\ServiceRenewal::create([
            'renewal_number' => 'REN-PROH-1',
            'customer_id' => $this->customerWithPartnerA->id,
            'project_id' => $project->id,
            'renewable_type' => $domain->getMorphClass(),
            'renewable_id' => $domain->id,
            'service_category' => 'domain_renewal',
            'service_name' => 'nocomm.in',
            'billing_cycle' => 'yearly',
            'period_start_date' => now()->toDateString(),
            'period_end_date' => now()->addYear()->toDateString(),
            'due_date' => now()->toDateString(),
            'next_expiry_date' => now()->addYear()->toDateString(),
            'amount' => 1999,
            'currency' => 'INR',
            'status' => 'upcoming',
            'payment_status' => 'invoiced',
        ]);
        $renInv = \App\Models\Invoice::create([
            'invoice_number' => 'INV-PROH-REN',
            'customer_id' => $this->customerWithPartnerA->id,
            'project_id' => $project->id,
            'service_renewal_id' => $ren->id,
            'payment_category' => 'domain_renewal',
            'created_by' => $this->admin->id,
            'title' => 'Domain Renewal',
            'currency' => 'INR',
            'subtotal' => 1999,
            'grand_total' => 1999,
            'paid_amount' => 0,
            'balance_due' => 1999,
            'invoice_date' => now()->toDateString(),
            'due_date' => now()->toDateString(),
            'status' => 'issued',
        ]);
        $calc->recordPayment($renInv, $this->admin, [
            'amount' => 1999,
            'payment_method' => 'upi',
            'transaction_reference' => 'UPI-PROH-REN',
            'payment_date' => now()->toDateString(),
            'verify_now' => true,
        ]);

        // ZERO commission records generated across all prohibited categories
        $this->assertSame(0, PartnerCommission::count());
    }
}
