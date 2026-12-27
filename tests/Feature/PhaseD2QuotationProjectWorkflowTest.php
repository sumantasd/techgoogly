<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\Quotation;
use App\Models\Role;
use App\Models\User;
use App\Services\Payments\ProjectMilestoneBillingService;
use Database\Seeders\PhaseDPaymentGatewaySeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PhaseD2QuotationProjectWorkflowTest extends TestCase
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
            'company_name' => 'Test Client ' . $user->id,
            'contact_name' => $user->name,
            'email' => $email,
            'phone' => '9876543210',
            'status' => 'active',
        ]);
        return [$user, $customer];
    }

    private function makeQuotation(Customer $customer, User $admin, string $status = 'sent', float $total = 100000): Quotation
    {
        return Quotation::create([
            'quotation_number' => Quotation::generateNumber(),
            'customer_id' => $customer->id,
            'created_by' => $admin->id,
            'title' => 'Enterprise Web Build',
            'currency' => 'INR',
            'subtotal' => $total,
            'grand_total' => $total,
            'status' => $status,
            'sent_at' => $status !== 'draft' ? now() : null,
        ]);
    }

    public function test_customer_accept_reject_pending_and_admin_manual_approval_history(): void
    {
        Http::preventStrayRequests();
        $this->seed(RbacSeeder::class);
        $this->seed(PhaseDPaymentGatewaySeeder::class);

        $admin = $this->makeUser('admin', 'admin-d2a@techgoogly.test');
        [$custUser, $customer] = $this->makeCustomer('client-d2a@techgoogly.test');

        // 1. Customer accepts quotation & approval history records customer
        $q1 = $this->makeQuotation($customer, $admin, 'sent');
        $this->actingAs($custUser)->post(route('client.quotations.respond', $q1), ['decision' => 'accepted'])
            ->assertSessionHas('success');
        $q1->refresh();
        $this->assertSame('accepted', $q1->status);
        $this->assertSame('customer', $q1->approval_method);
        $this->assertSame($custUser->id, $q1->approved_by_user_id);
        $this->assertNotNull($q1->approved_at);

        // 2. Customer rejects quotation & rejected quotation cannot be converted
        $q2 = $this->makeQuotation($customer, $admin, 'sent');
        $this->actingAs($custUser)->post(route('client.quotations.respond', $q2), [
            'decision' => 'rejected',
            'rejection_reason' => 'Budget mismatch',
        ])->assertSessionHas('success');
        $q2->refresh();
        $this->assertSame('rejected', $q2->status);
        $this->actingAs($admin)->get(route('admin.quotations.convert-project.form', $q2))->assertForbidden();

        // 3. Pending quotation remains pending when not responded, until Admin manually approves
        $q3 = $this->makeQuotation($customer, $admin, 'sent');
        $this->assertTrue($q3->isPendingApproval());
        $this->actingAs($admin)->post(route('admin.quotations.approve', $q3), [
            'confirm_approval' => '1',
            'approval_notes' => 'Confirmed via signed PO email',
        ])->assertSessionHas('success');

        $q3->refresh();
        $this->assertSame('admin_approved', $q3->status);
        $this->assertSame('admin', $q3->approval_method);
        $this->assertSame($admin->id, $q3->approved_by_user_id);
        $this->assertSame('Confirmed via signed PO email', $q3->approval_notes);
    }

    public function test_quotation_to_project_conversion_schedules_duplicate_prevention_and_invoices(): void
    {
        Http::preventStrayRequests();
        $this->seed(RbacSeeder::class);
        $this->seed(PhaseDPaymentGatewaySeeder::class);

        $admin = $this->makeUser('admin', 'admin-d2b@techgoogly.test');
        [$custUser, $customer] = $this->makeCustomer('client-d2b@techgoogly.test');

        // 4. Invalid percentage total rejected & invalid fixed amount rejected
        $q1 = $this->makeQuotation($customer, $admin, 'accepted', 100000);
        $this->actingAs($admin)->post(route('admin.quotations.convert-project.store', $q1), [
            'title' => 'Bad Pct Project',
            'budget' => 100000,
            'billing_mode' => 'percentage',
            'milestones' => [
                ['title' => 'M1', 'billing_percentage' => 40],
                ['title' => 'M2', 'billing_percentage' => 40],
            ],
        ])->assertSessionHasErrors('milestones');
        $this->assertSame(0, Project::count());

        $this->actingAs($admin)->post(route('admin.quotations.convert-project.store', $q1), [
            'title' => 'Bad Fixed Project',
            'budget' => 100000,
            'billing_mode' => 'fixed',
            'milestones' => [
                ['title' => 'M1', 'billing_amount' => 70000],
                ['title' => 'M2', 'billing_amount' => 50000],
            ],
        ])->assertSessionHasErrors('milestones');
        $this->assertSame(0, Project::count());

        // 5. Conversion with 40/30/30 schedule + immediate milestone invoices
        $this->actingAs($admin)->post(route('admin.quotations.convert-project.store', $q1), [
            'title' => 'Converted 40/30/30 Project',
            'budget' => 100000,
            'billing_mode' => 'percentage',
            'generate_invoices_now' => '1',
            'milestones' => [
                ['title' => 'Advance', 'billing_percentage' => 40, 'due_date' => '2027-01-10'],
                ['title' => 'Dev Completion', 'billing_percentage' => 30, 'due_date' => '2027-02-10'],
                ['title' => 'Final Delivery', 'billing_percentage' => 30, 'due_date' => '2027-03-10'],
            ],
        ])->assertRedirect();

        $q1->refresh();
        $this->assertSame('converted_to_project', $q1->status);
        $this->assertNotNull($q1->project_id);
        $this->assertSame(1, Project::where('quotation_id', $q1->id)->count());
        $this->assertSame(3, Invoice::where('quotation_id', $q1->id)->count());

        // 6. Duplicate conversion prevented
        $this->actingAs($admin)->post(route('admin.quotations.convert-project.store', $q1), [
            'title' => 'Duplicate Attempt',
            'budget' => 100000,
            'billing_mode' => 'percentage',
            'milestones' => [['title' => 'Full', 'billing_percentage' => 100]],
        ])->assertSessionHasErrors('quotation');
        $this->assertSame(1, Project::where('quotation_id', $q1->id)->count());

        // 7. Duplicate milestone invoice prevented
        $firstMs = $q1->convertedProject->milestones()->first();
        app(ProjectMilestoneBillingService::class)->ensureInvoiceForMilestone($firstMs, $admin);
        $this->assertSame(1, Invoice::where('project_milestone_id', $firstMs->id)->count());

        // 8. Customer Portal sees milestone & invoice with Pay Now
        $this->actingAs($custUser)->get(route('client.milestones.index'))
            ->assertOk()
            ->assertSee('Advance');
        $this->actingAs($custUser)->get(route('client.invoices.show', $firstMs->invoice))
            ->assertOk()
            ->assertSee('Pay Now');

        // 9. Custom 50/25/25 conversion with deferred invoices
        $q2 = $this->makeQuotation($customer, $admin, 'admin_approved', 80000);
        $this->actingAs($admin)->post(route('admin.quotations.convert-project.store', $q2), [
            'title' => 'Custom 50/25/25 Project',
            'budget' => 80000,
            'billing_mode' => 'percentage',
            'generate_invoices_now' => '0',
            'milestones' => [
                ['title' => 'M1', 'billing_percentage' => 50],
                ['title' => 'M2', 'billing_percentage' => 25],
                ['title' => 'M3', 'billing_percentage' => 25],
            ],
        ])->assertRedirect();
        $this->assertSame(0, Invoice::where('quotation_id', $q2->id)->count());
        $this->assertSame(3, $q2->fresh()->convertedProject->milestones()->count());

        // 10. Fixed-amount milestone conversion
        $q3 = $this->makeQuotation($customer, $admin, 'accepted', 50000);
        $this->actingAs($admin)->post(route('admin.quotations.convert-project.store', $q3), [
            'title' => 'Fixed Milestone Project',
            'budget' => 50000,
            'billing_mode' => 'fixed',
            'milestones' => [
                ['title' => 'Deposit', 'billing_amount' => 20000],
                ['title' => 'Handover', 'billing_amount' => 30000],
            ],
        ])->assertRedirect();
        $this->assertSame('20000.00', (string) $q3->fresh()->convertedProject->milestones()->first()->billing_amount);

        // 11. Direct Admin project creation remains functional without quotation
        $this->actingAs($admin)->post(route('admin.projects.store'), [
            'title' => 'Direct Standalone Project',
            'customer_id' => $customer->id,
            'status' => 'planning',
            'budget' => 40000,
            'currency' => 'INR',
            'payment_schedule_enabled' => '1',
            'billing_mode' => 'percentage',
            'milestones' => [
                ['title' => 'Start', 'billing_percentage' => 50],
                ['title' => 'End', 'billing_percentage' => 50],
            ],
        ])->assertRedirect();
        $this->assertDatabaseHas('projects', ['title' => 'Direct Standalone Project', 'quotation_id' => null]);
    }
}
