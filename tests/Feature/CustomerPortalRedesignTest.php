<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Domain;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\Quotation;
use App\Models\Receipt;
use App\Models\Role;
use App\Models\ServiceRenewal;
use App\Models\User;
use Database\Seeders\PhaseDPaymentGatewaySeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CustomerPortalRedesignTest extends TestCase
{
    use RefreshDatabase;

    private function makeCustomer(string $email): array
    {
        $user = User::create([
            'name' => 'Portal Client ' . $email,
            'email' => $email,
            'password' => Hash::make('Password!123'),
            'is_active' => true,
        ]);
        $user->roles()->attach(Role::where('slug', 'customer')->firstOrFail()->id);

        $customer = Customer::create([
            'customer_code' => Customer::generateCode(),
            'user_id' => $user->id,
            'company_name' => 'Client Co ' . $user->id,
            'contact_name' => $user->name,
            'email' => $email,
            'phone' => '9876543210',
            'status' => 'active',
        ]);

        return [$user, $customer];
    }

    public function test_all_redesigned_customer_portal_pages_and_ownership_isolation(): void
    {
        Http::preventStrayRequests();
        $this->seed(RbacSeeder::class);
        $this->seed(PhaseDPaymentGatewaySeeder::class);

        [$user1, $cust1] = $this->makeCustomer('portal1@techgoogly.test');
        [$user2] = $this->makeCustomer('portal2@techgoogly.test');

        $quotation = Quotation::create([
            'quotation_number' => 'QTN-2026-7001',
            'customer_id' => $cust1->id,
            'title' => 'Portal Web Build',
            'currency' => 'INR',
            'subtotal' => 50000,
            'grand_total' => 50000,
            'status' => 'sent',
            'sent_at' => now(),
        ]);

        $project = Project::create([
            'project_code' => 'PRJ-7001',
            'customer_id' => $cust1->id,
            'title' => 'Portal Delivery Project',
            'status' => 'in_progress',
            'progress_percent' => 65,
            'budget' => 50000,
            'currency' => 'INR',
        ]);

        $milestone = ProjectMilestone::create([
            'project_id' => $project->id,
            'title' => 'Kickoff Advance',
            'billing_type' => 'percentage',
            'billing_percentage' => 40,
            'billing_amount' => 20000,
            'payment_status' => 'unpaid',
            'due_date' => '2027-01-15',
            'is_client_visible' => true,
            'sort_order' => 1,
        ]);

        $invoice = Invoice::create([
            'invoice_number' => 'INV-2026-7001',
            'customer_id' => $cust1->id,
            'project_id' => $project->id,
            'title' => 'Kickoff Invoice',
            'currency' => 'INR',
            'subtotal' => 20000,
            'grand_total' => 20000,
            'paid_amount' => 0,
            'balance_due' => 20000,
            'invoice_date' => now()->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
            'status' => 'sent',
        ]);

        $payment = Payment::create([
            'payment_reference' => 'PAY-2026-7001',
            'invoice_id' => $invoice->id,
            'customer_id' => $cust1->id,
            'amount' => 5000,
            'currency' => 'INR',
            'payment_method' => 'upi',
            'payment_date' => now()->toDateString(),
            'status' => 'verified',
        ]);

        $receipt = Receipt::create([
            'receipt_number' => 'RCP-2026-7001',
            'payment_id' => $payment->id,
            'invoice_id' => $invoice->id,
            'customer_id' => $cust1->id,
            'amount_received' => 5000,
            'currency' => 'INR',
            'payment_method' => 'upi',
            'payment_date' => now()->toDateString(),
        ]);

        $domain = Domain::create([
            'customer_id' => $cust1->id,
            'domain_name' => 'portal-client.in',
            'expiry_date' => '2027-02-01',
            'renewal_amount' => 1200,
            'currency' => 'INR',
            'status' => 'active',
        ]);

        $renewal = ServiceRenewal::create([
            'renewal_number' => 'REN-2026-7001',
            'customer_id' => $cust1->id,
            'renewable_type' => Domain::class,
            'renewable_id' => $domain->id,
            'service_category' => 'domain',
            'service_name' => 'portal-client.in',
            'period_start_date' => '2026-02-01',
            'period_end_date' => '2027-02-01',
            'due_date' => '2027-02-01',
            'next_expiry_date' => '2028-02-01',
            'amount' => 1200,
            'currency' => 'INR',
            'status' => 'upcoming',
            'payment_status' => 'unpaid',
        ]);

        // All 10 sidebar pages & detail routes render HTTP 200 for owning customer
        $this->actingAs($user1)->get(route('client.dashboard'))
            ->assertOk()
            ->assertSee('My Projects')
            ->assertSee('My Renewals')
            ->assertDontSee('Service Renewals');

        $this->actingAs($user1)->get(route('client.quotations.index'))->assertOk()->assertSee('QTN-2026-7001');
        $this->actingAs($user1)->get(route('client.quotations.show', $quotation))->assertOk()->assertSee('Accept Quotation');
        $this->actingAs($user1)->get(route('client.projects.index'))->assertOk()->assertSee('Portal Delivery Project');
        $this->actingAs($user1)->get(route('client.projects.show', $project))->assertOk()->assertSee('Kickoff Advance');
        $this->actingAs($user1)->get(route('client.invoices.index'))->assertOk()->assertSee('INV-2026-7001');
        $this->actingAs($user1)->get(route('client.invoices.show', $invoice))->assertOk()->assertSee('Pay Now');
        $this->actingAs($user1)->get(route('client.payments.index'))->assertOk()->assertSee('PAY-2026-7001');
        $this->actingAs($user1)->get(route('client.receipts.index'))->assertOk()->assertSee('RCP-2026-7001');
        $this->actingAs($user1)->get(route('client.receipts.show', $receipt))->assertOk()->assertSee('RCP-2026-7001');
        $this->actingAs($user1)->get(route('client.dues.index'))->assertOk()->assertSee('INV-2026-7001');
        $this->actingAs($user1)->get(route('client.milestones.index'))->assertOk()->assertSee('Kickoff Advance');
        $this->actingAs($user1)->get(route('client.renewals.index'))->assertOk()->assertSee('portal-client.in');
        $this->actingAs($user1)->get(route('client.renewals.show', $renewal))->assertOk()->assertSee('portal-client.in');
        $this->actingAs($user1)->get(route('client.profile.edit'))->assertOk()->assertSee('Security & Password');

        // Strict customer ownership isolation (Customer 2 blocked from Customer 1's records)
        $this->actingAs($user2)->get(route('client.quotations.show', $quotation))->assertForbidden();
        $this->actingAs($user2)->get(route('client.projects.show', $project))->assertForbidden();
        $this->actingAs($user2)->get(route('client.invoices.show', $invoice))->assertForbidden();
        $this->actingAs($user2)->get(route('client.receipts.show', $receipt))->assertForbidden();
        $this->actingAs($user2)->get(route('client.renewals.show', $renewal))->assertForbidden();
    }
}
