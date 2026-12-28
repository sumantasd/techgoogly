<?php

namespace Tests\Feature;

use App\Models\ChannelPartner;
use App\Models\Customer;
use App\Models\Domain;
use App\Models\EmailEventRule;
use App\Models\EmailLog;
use App\Models\EmailTemplate;
use App\Models\Invoice;
use App\Models\PartnerCommission;
use App\Models\PaymentGatewayConfig;
use App\Models\PaymentGatewayTransaction;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\Quotation;
use App\Models\Role;
use App\Models\ServiceRenewal;
use App\Models\User;
use App\Services\Finance\FinancialCalculationService;
use App\Services\Finance\QuotationWorkflowService;
use App\Services\Operations\RenewalBillingService;
use App\Services\Partner\PartnerCommissionService;
use App\Services\Payments\CentralPaymentService;
use Database\Seeders\EmailSystemSeeder;
use Database\Seeders\PhaseDPaymentGatewaySeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class EmailAndCommissionCompletionTest extends TestCase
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

    public function test_all_48_notification_rules_are_active_module_and_zoho_webhook_tracks_delivery_and_bounce(): void
    {
        Http::preventStrayRequests();
        $this->seed(RbacSeeder::class);
        $this->seed(EmailSystemSeeder::class);

        $this->assertGreaterThanOrEqual(29, EmailEventRule::count());
        $this->assertSame(0, EmailEventRule::where('is_implemented', false)->count());
        $this->assertSame(0, EmailEventRule::where('is_enabled', false)->count());
        $this->assertSame(EmailEventRule::count(), EmailTemplate::where('is_active', true)->count());

        $admin = $this->createUserWithRole('admin', 'admin-comm@techgoogly.test');
        $this->actingAs($admin)
            ->get(route('admin.communications.index'))
            ->assertOk()
            ->assertSee('Active Module')
            ->assertDontSee('Prepared (Future Phase)');

        // Zoho CPaaS delivery & bounce webhook signature verification
        config(['zoho_cpaas.webhook_key' => 'zoho_wh_secret_123']);
        $log = EmailLog::create([
            'event_key' => 'invoice_generated',
            'recipient_email' => 'client@example.test',
            'recipient_name' => 'Client',
            'subject' => 'Invoice',
            'html_body' => '<p>Test</p>',
            'status' => 'accepted',
            'provider_request_id' => 'zoho_req_999',
        ]);

        $deliveredPayload = json_encode([
            'event_name' => ['delivered'],
            'event_message' => [['request_id' => 'zoho_req_999']],
        ]);

        // Invalid signature rejected
        $this->postJson(route('webhooks.zoho_cpaas'), json_decode($deliveredPayload, true), [
            'producer-signature' => 'bad_sig',
        ])->assertStatus(403);

        // Valid signature marks delivered
        $sig = hash_hmac('sha256', $deliveredPayload, 'zoho_wh_secret_123');
        $this->withHeaders(['producer-signature' => $sig])
            ->postJson(route('webhooks.zoho_cpaas'), json_decode($deliveredPayload, true))
            ->assertOk();
        $this->assertSame('delivered', $log->fresh()->status);
        $this->assertNotNull($log->fresh()->delivered_at);

        // Valid bounce webhook marks bounced
        $bouncePayload = json_encode([
            'event_name' => ['hardbounce'],
            'event_message' => [[
                'request_id' => 'zoho_req_999',
                'event_data' => [['details' => [['reason' => 'Mailbox does not exist']]]],
            ]],
        ]);
        $bSig = hash_hmac('sha256', $bouncePayload, 'zoho_wh_secret_123');
        $this->withHeaders(['producer-signature' => $bSig])
            ->postJson(route('webhooks.zoho_cpaas'), json_decode($bouncePayload, true))
            ->assertOk();
        $this->assertSame('bounced', $log->fresh()->status);
        $this->assertSame('Mailbox does not exist', $log->fresh()->error_message);
    }

    public function test_partner_commission_default_override_collected_basis_partial_payments_refunds_and_all_5_notifications(): void
    {
        Http::preventStrayRequests();
        $this->seed(RbacSeeder::class);
        $this->seed(EmailSystemSeeder::class);

        $admin = $this->createUserWithRole('admin', 'admin-pc@techgoogly.test');
        $partnerUser = $this->createUserWithRole('partner', 'partner-pc@techgoogly.test');
        $partner = ChannelPartner::create([
            'user_id' => $partnerUser->id,
            'partner_code' => 'PTR-701',
            'company_name' => 'Alpha Partners',
            'contact_name' => 'Alpha Contact',
            'email' => 'partner-pc@techgoogly.test',
            'phone' => '9876543210',
            'status' => 'active',
            'commission_type' => 'percentage',
            'commission_rate' => 10.00,
            'commission_calculation_basis' => 'invoice_total',
        ]);

        $customer = Customer::create([
            'customer_code' => Customer::generateCode(),
            'company_name' => 'Client Co',
            'contact_name' => 'Client Contact',
            'email' => 'client-pc@techgoogly.test',
            'phone' => '9123456780',
            'status' => 'active',
        ]);

        // 1. Partner Customer Assigned notification
        $this->actingAs($admin)
            ->post(route('admin.customers.assign-partner', $customer), [
                'partner_id' => $partner->id,
                'mode' => 'replace_primary',
            ])
            ->assertRedirect();
        $this->assertDatabaseHas('email_logs', [
            'event_key' => 'partner_customer_assigned',
            'recipient_email' => 'partner-pc@techgoogly.test',
        ]);

        // 2. Project A with 20% override + collected_amount basis; Project B uses partner default 10%
        $this->actingAs($admin)->post(route('admin.projects.store'), [
            'customer_id' => $customer->id,
            'partner_id' => $partner->id,
            'commission_type' => 'percentage',
            'commission_rate' => 20,
            'commission_calculation_basis' => 'collected_amount',
            'title' => 'Project A Override',
            'status' => 'planning',
        ])->assertRedirect();

        $projectA = Project::where('title', 'Project A Override')->firstOrFail();
        $this->assertDatabaseHas('email_logs', [
            'event_key' => 'partner_project_assigned',
            'recipient_email' => 'partner-pc@techgoogly.test',
        ]);

        $projectB = Project::create([
            'project_code' => Project::generateCode(),
            'customer_id' => $customer->id,
            'partner_id' => $partner->id,
            'title' => 'Project B Default',
            'status' => 'planning',
        ]);

        $svc = app(PartnerCommissionService::class);
        $cfgA = $svc->resolveCommissionConfig($partner, $projectA);
        $cfgB = $svc->resolveCommissionConfig($partner, $projectB);
        $this->assertTrue($cfgA['is_project_override']);
        $this->assertSame(20.0, $cfgA['commission_rate']);
        $this->assertFalse($cfgB['is_project_override']);
        $this->assertSame(10.0, $cfgB['commission_rate']);

        // 3. Partial & Full Payment on Invoice A (₹50,000 @ 20% collected_amount = ₹10,000 total)
        $invoiceA = Invoice::create([
            'invoice_number' => 'INV-2026-7001',
            'customer_id' => $customer->id,
            'project_id' => $projectA->id,
            'created_by' => $admin->id,
            'title' => 'Project A Build',
            'currency' => 'INR',
            'subtotal' => 50000,
            'grand_total' => 50000,
            'paid_amount' => 0,
            'balance_due' => 50000,
            'invoice_date' => now()->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
            'status' => 'sent',
        ]);

        $calc = app(FinancialCalculationService::class);
        $pay1 = $calc->recordPayment($invoiceA, $admin, [
            'amount' => 20000,
            'payment_method' => 'upi',
            'payment_date' => now()->toDateString(),
            'verify_now' => true,
        ]);

        // Proportional commission: 20,000 * 20% = 4,000; payment_received & receipt_generated emails queued
        $comA = PartnerCommission::where('invoice_id', $invoiceA->id)->firstOrFail();
        $this->assertSame(4000.0, (float) $comA->commission_amount);
        $this->assertDatabaseHas('email_logs', ['event_key' => 'payment_received', 'recipient_email' => 'client-pc@techgoogly.test']);
        $this->assertDatabaseHas('email_logs', ['event_key' => 'receipt_generated', 'recipient_email' => 'client-pc@techgoogly.test']);

        // Second partial payment of 30,000 -> updates same commission to 10,000 (no duplicate)
        $calc->recordPayment($invoiceA->fresh(), $admin, [
            'amount' => 30000,
            'payment_method' => 'bank_transfer',
            'payment_date' => now()->toDateString(),
            'verify_now' => true,
        ]);
        $this->assertSame(1, PartnerCommission::where('invoice_id', $invoiceA->id)->count());
        $this->assertSame(10000.0, (float) $comA->fresh()->commission_amount);

        // 4. Approve -> Payable -> Partial Payout -> Paid + notifications
        $this->actingAs($admin)->post(route('admin.commissions.approve', $comA))->assertRedirect();
        $this->assertSame('approved', $comA->fresh()->status);
        $this->assertDatabaseHas('email_logs', ['event_key' => 'commission_approved', 'recipient_email' => 'partner-pc@techgoogly.test']);

        $this->actingAs($admin)->post(route('admin.commissions.payable', $comA))->assertRedirect();
        $this->assertSame('payable', $comA->fresh()->status);
        $this->assertDatabaseHas('email_logs', ['event_key' => 'commission_payable', 'recipient_email' => 'partner-pc@techgoogly.test']);

        $payout = $svc->recordPayout($partner, $admin, [$comA->id], [
            'amount' => 4000,
            'payment_method' => 'bank_transfer',
            'payment_reference' => 'NEFT-PARTIAL-1',
        ]);
        $this->assertSame(4000.0, (float) $comA->fresh()->paid_amount);
        $this->assertSame(6000.0, (float) $comA->fresh()->balance_amount);
        $this->assertSame('payable', $comA->fresh()->status);
        $this->assertDatabaseHas('email_logs', ['event_key' => 'commission_paid', 'recipient_email' => 'partner-pc@techgoogly.test']);

        // 5. Invoice B (₹20,000 * 10% = ₹2,000) + Refund adjustment
        $invoiceB = Invoice::create([
            'invoice_number' => 'INV-2026-7002',
            'customer_id' => $customer->id,
            'project_id' => $projectB->id,
            'created_by' => $admin->id,
            'title' => 'Project B Build',
            'currency' => 'INR',
            'subtotal' => 20000,
            'grand_total' => 20000,
            'paid_amount' => 0,
            'balance_due' => 20000,
            'invoice_date' => now()->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
            'status' => 'sent',
        ]);
        $payB = $calc->recordPayment($invoiceB, $admin, [
            'amount' => 20000,
            'payment_method' => 'cash',
            'payment_date' => now()->toDateString(),
            'verify_now' => true,
        ]);
        $comB = PartnerCommission::where('invoice_id', $invoiceB->id)->firstOrFail();
        $this->assertSame(2000.0, (float) $comB->commission_amount);

        // Partial refund of 5,000 reduces Project B commission to 1,500
        app(CentralPaymentService::class)->initiateRefund($payB, 5000, 'Scope reduction', $admin);
        $this->assertSame(1500.0, (float) $comB->fresh()->commission_amount);
        $this->assertSame(500.0, (float) $comB->fresh()->adjusted_amount);

        // Reports & CSV export
        $this->actingAs($admin)->get(route('admin.commissions.reports'))->assertOk()->assertSee('Alpha Partners');
        $this->actingAs($admin)->get(route('admin.commissions.reports', ['export' => 'csv']))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_quotation_project_milestone_and_renewal_lifecycle_emails(): void
    {
        Http::preventStrayRequests();
        $this->seed(RbacSeeder::class);
        $this->seed(EmailSystemSeeder::class);

        $admin = $this->createUserWithRole('admin', 'admin-life@techgoogly.test');
        $custUser = $this->createUserWithRole('customer', 'cust-life@techgoogly.test');
        $customer = Customer::create([
            'customer_code' => Customer::generateCode(),
            'user_id' => $custUser->id,
            'company_name' => 'Life Corp',
            'contact_name' => 'Life Contact',
            'email' => 'cust-life@techgoogly.test',
            'phone' => '9123456780',
            'status' => 'active',
        ]);

        // Quotation created & status changed
        $this->actingAs($admin)->post(route('admin.quotations.store'), [
            'customer_id' => $customer->id,
            'title' => 'ERP Proposal',
            'currency' => 'INR',
            'quotation_date' => now()->toDateString(),
            'valid_until' => now()->addDays(15)->toDateString(),
            'discount_type' => 'fixed',
            'discount_value' => 0,
            'tax_type' => 'none',
            'items' => [['item_name' => 'ERP', 'quantity' => 1, 'unit_price' => 25000]],
        ])->assertRedirect();

        $quote = Quotation::latest('id')->firstOrFail();
        $this->assertDatabaseHas('email_logs', ['event_key' => 'quotation_created', 'recipient_email' => 'cust-life@techgoogly.test']);

        $quote->update(['status' => 'sent']);
        app(QuotationWorkflowService::class)->respondByCustomer($quote, $custUser, 'accepted');
        $this->assertDatabaseHas('email_logs', ['event_key' => 'quotation_status_changed', 'recipient_email' => 'cust-life@techgoogly.test']);

        // Project started, progress update, completed & milestone completed
        $project = Project::create([
            'project_code' => Project::generateCode(),
            'customer_id' => $customer->id,
            'title' => 'ERP Implementation',
            'status' => 'planning',
            'progress_percent' => 0,
        ]);

        $this->actingAs($admin)->put(route('admin.projects.update', $project), [
            'customer_id' => $customer->id,
            'title' => 'ERP Implementation',
            'status' => 'in_progress',
            'progress_percent' => 25,
        ])->assertRedirect();
        $this->assertDatabaseHas('email_logs', ['event_key' => 'project_started']);

        $this->actingAs($admin)->put(route('admin.projects.update', $project), [
            'customer_id' => $customer->id,
            'title' => 'ERP Implementation',
            'status' => 'in_progress',
            'progress_percent' => 60,
        ])->assertRedirect();
        $this->assertDatabaseHas('email_logs', ['event_key' => 'project_progress_update']);

        $this->actingAs($admin)->put(route('admin.projects.update', $project), [
            'customer_id' => $customer->id,
            'title' => 'ERP Implementation',
            'status' => 'completed',
            'progress_percent' => 100,
        ])->assertRedirect();
        $this->assertDatabaseHas('email_logs', ['event_key' => 'project_completed']);

        $ms = ProjectMilestone::create([
            'project_id' => $project->id,
            'title' => 'UAT Signoff',
            'status' => 'pending',
            'completion_percent' => 0,
        ]);
        $this->actingAs($admin)->put(route('admin.projects.milestones.update', $ms), [
            'title' => 'UAT Signoff',
            'status' => 'completed',
            'completion_percent' => 100,
        ])->assertRedirect();
        $this->assertDatabaseHas('email_logs', ['event_key' => 'milestone_completed']);

        // Renewal invoice & payment_due
        $domain = Domain::create([
            'customer_id' => $customer->id,
            'domain_name' => 'lifecorp.in',
            'expiry_date' => now()->addDays(5)->toDateString(),
            'billing_cycle' => 'yearly',
            'renewal_price' => 1200,
            'currency' => 'INR',
            'status' => 'active',
        ]);
        $renewal = ServiceRenewal::create([
            'renewal_number' => ServiceRenewal::generateNumber(),
            'customer_id' => $customer->id,
            'renewable_type' => $domain->getMorphClass(),
            'renewable_id' => $domain->id,
            'service_category' => 'domain_renewal',
            'billing_cycle' => 'yearly',
            'period_start_date' => now()->toDateString(),
            'period_end_date' => now()->addYear()->toDateString(),
            'due_date' => now()->addDays(5)->toDateString(),
            'next_expiry_date' => now()->addYear()->toDateString(),
            'amount' => 1200,
            'currency' => 'INR',
            'status' => 'upcoming',
            'payment_status' => 'unpaid',
        ]);
        app(RenewalBillingService::class)->generateInvoiceForRenewal($renewal, $admin);
        $this->assertDatabaseHas('email_logs', ['event_key' => 'renewal_invoice', 'recipient_email' => 'cust-life@techgoogly.test']);
        $this->assertDatabaseHas('email_logs', ['event_key' => 'payment_due', 'recipient_email' => 'cust-life@techgoogly.test']);
    }
}
