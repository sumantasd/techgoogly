<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PhaseDPaymentGatewaySeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PhaseD1MilestoneBuilderTest extends TestCase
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
            'company_name' => 'Client ' . $user->id . ' Pvt Ltd',
            'contact_name' => $user->name,
            'email' => $email,
            'phone' => '9876543210',
            'status' => 'active',
        ]);
        return [$user, $customer];
    }

    public function test_project_create_with_40_30_30_milestones_and_percentage_validation(): void
    {
        Http::preventStrayRequests();
        $this->seed(RbacSeeder::class);
        $this->seed(PhaseDPaymentGatewaySeeder::class);

        $admin = $this->createUserWithRole('admin', 'admin@techgoogly.test');
        [, $customer] = $this->createCustomerWithUser('c1@techgoogly.test');

        // Below 100% rejected
        $this->actingAs($admin)->post(route('admin.projects.store'), [
            'title' => 'Invalid Below 100',
            'customer_id' => $customer->id,
            'status' => 'planning',
            'budget' => 100000,
            'currency' => 'INR',
            'payment_schedule_enabled' => '1',
            'billing_mode' => 'percentage',
            'milestones' => [
                ['title' => 'M1', 'billing_percentage' => 40],
                ['title' => 'M2', 'billing_percentage' => 30],
            ],
        ])->assertSessionHasErrors('milestones');

        // Above 100% rejected
        $this->actingAs($admin)->post(route('admin.projects.store'), [
            'title' => 'Invalid Above 100',
            'customer_id' => $customer->id,
            'status' => 'planning',
            'budget' => 100000,
            'currency' => 'INR',
            'payment_schedule_enabled' => '1',
            'billing_mode' => 'percentage',
            'milestones' => [
                ['title' => 'M1', 'billing_percentage' => 60],
                ['title' => 'M2', 'billing_percentage' => 50],
            ],
        ])->assertSessionHasErrors('milestones');

        // Valid 40% + 30% + 30%
        $this->actingAs($admin)->post(route('admin.projects.store'), [
            'title' => 'Valid 40-30-30 Project',
            'customer_id' => $customer->id,
            'status' => 'in_progress',
            'budget' => 100000,
            'currency' => 'INR',
            'payment_schedule_enabled' => '1',
            'billing_mode' => 'percentage',
            'milestones' => [
                ['title' => 'Advance', 'billing_percentage' => 40, 'due_date' => '2027-01-10', 'description' => 'Kickoff'],
                ['title' => 'Dev Completion', 'billing_percentage' => 30, 'due_date' => '2027-02-10', 'description' => 'Beta'],
                ['title' => 'Final Delivery', 'billing_percentage' => 30, 'due_date' => '2027-03-10', 'description' => 'Go-live'],
            ],
        ])->assertRedirect();

        $project = Project::where('title', 'Valid 40-30-30 Project')->firstOrFail();
        $this->assertCount(3, $project->milestones);
        $this->assertSame('40000.00', (string) $project->milestones[0]->billing_amount);
    }

    public function test_fixed_budget_cap_add_edit_delete_paid_immutability_and_no_duplicate_invoices(): void
    {
        Http::preventStrayRequests();
        $this->seed(RbacSeeder::class);
        $this->seed(PhaseDPaymentGatewaySeeder::class);

        $admin = $this->createUserWithRole('admin', 'admin2@techgoogly.test');
        [$custUser1, $customer1] = $this->createCustomerWithUser('c2@techgoogly.test');
        [$custUser2] = $this->createCustomerWithUser('c3@techgoogly.test');

        $project = Project::create([
            'project_code' => 'PRJ-D101',
            'customer_id' => $customer1->id,
            'title' => 'Fixed Milestone Project',
            'status' => 'in_progress',
            'budget' => 50000,
            'currency' => 'INR',
            'created_by' => $admin->id,
        ]);

        // Fixed exceeding budget rejected
        $this->actingAs($admin)->post(route('admin.payment-gateway.milestones.sync', $project), [
            'billing_mode' => 'fixed',
            'milestones' => [
                ['title' => 'Phase 1', 'billing_amount' => 30000],
                ['title' => 'Phase 2', 'billing_amount' => 25000],
            ],
        ])->assertSessionHasErrors('milestones');

        // Valid fixed milestones saved
        $this->actingAs($admin)->post(route('admin.payment-gateway.milestones.sync', $project), [
            'billing_mode' => 'fixed',
            'milestones' => [
                ['title' => 'Phase 1', 'billing_amount' => 20000, 'due_date' => '2027-01-15'],
                ['title' => 'Phase 2', 'billing_amount' => 30000, 'due_date' => '2027-02-15'],
            ],
        ])->assertRedirect();

        $m1 = $project->milestones()->orderBy('sort_order')->first();
        $m2 = $project->milestones()->orderBy('sort_order')->skip(1)->first();

        // Generate invoice once; second attempt must NOT create a duplicate invoice
        $this->actingAs($admin)->post(route('admin.payment-gateway.milestones.invoice', $m1))->assertRedirect();
        $this->actingAs($admin)->post(route('admin.payment-gateway.milestones.invoice', $m1))->assertRedirect();
        $this->assertSame(1, Invoice::where('project_milestone_id', $m1->id)->count());

        // Mark m1 as paid and verify immutability (cannot edit via sync or delete)
        $m1->update(['payment_status' => 'paid', 'paid_at' => now()]);
        $this->actingAs($admin)->delete(route('admin.payment-gateway.milestones.destroy', $m1))
            ->assertSessionHasErrors('milestone');
        $this->assertDatabaseHas('project_milestones', ['id' => $m1->id, 'payment_status' => 'paid']);

        // Sync attempting to change m1 title/amount keeps m1 immutable while editing m2
        $this->actingAs($admin)->post(route('admin.payment-gateway.milestones.sync', $project), [
            'billing_mode' => 'fixed',
            'milestones' => [
                ['id' => $m1->id, 'title' => 'Tampered Title', 'billing_amount' => 1000],
                ['id' => $m2->id, 'title' => 'Phase 2 Updated', 'billing_amount' => 25000],
            ],
        ])->assertRedirect();

        $this->assertSame('Phase 1', $m1->fresh()->title);
        $this->assertSame('20000.00', (string) $m1->fresh()->billing_amount);
        $this->assertSame('Phase 2 Updated', $m2->fresh()->title);

        // Delete eligible unpaid milestone m2
        $this->actingAs($admin)->delete(route('admin.payment-gateway.milestones.destroy', $m2))->assertRedirect();
        $this->assertDatabaseMissing('project_milestones', ['id' => $m2->id]);

        // Unauthorized access & customer data isolation
        $this->actingAs($custUser2)->get(route('admin.payment-gateway.milestones'))->assertForbidden();
        $this->actingAs($custUser2)->post(route('client.pay.milestone.initiate', $m1))->assertForbidden();
        $this->actingAs($custUser1)->get(route('client.milestones.index'))->assertOk();
    }
}
