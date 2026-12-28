<?php

namespace Tests\Feature;

use App\Models\ChannelPartner;
use App\Models\Customer;
use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use App\Services\Partner\PartnerCommissionService;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PartnerAndStaffPortalCompletionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        Http::fake(['*' => Http::response(['message' => 'OK'], 200)]);
        $this->seed(RbacSeeder::class);
    }

    private function makeUser(string $roleSlug, string $email, string $legacyRole): User
    {
        $user = User::create([
            'name' => ucfirst($roleSlug) . ' ' . $email,
            'email' => $email,
            'password' => Hash::make('Password!123'),
            'role' => $legacyRole,
            'status' => 'active',
            'is_active' => true,
        ]);
        $user->roles()->attach(Role::where('slug', $roleSlug)->firstOrFail()->id);
        return $user;
    }

    public function test_staff_dashboard_and_profile_do_not_leak_global_admin_data_or_users(): void
    {
        $admin = $this->makeUser('admin', 'admin-p3@techgoogly.test', 'admin');
        $staff = $this->makeUser('support_executive', 'support-p3@techgoogly.test', 'staff');
        $staff->roles()->syncWithoutDetaching([Role::where('slug', 'staff')->firstOrFail()->id]);

        $otherUser = $this->makeUser('customer', 'secret-other-user@techgoogly.test', 'customer');

        // Staff sees Staff Workspace, never Admin KPIs or other users
        $this->actingAs($staff)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('STAFF WORKSPACE')
            ->assertSee('Tickets') // Staff mobile nav includes permitted Tickets
            ->assertDontSee('Total Partners')
            ->assertDontSee('LIVE CONTROL PANEL');

        $this->actingAs($staff)->get(route('admin.profile'))
            ->assertOk()
            ->assertDontSee('Registered Administrator Users')
            ->assertDontSee('secret-other-user@techgoogly.test');

        // Admin retains full dashboard and all-users directory
        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('LIVE CONTROL PANEL')
            ->assertSee('Total Partners');

        $this->actingAs($admin)->get(route('admin.profile'))
            ->assertOk()
            ->assertSee('Registered Administrator Users')
            ->assertSee('secret-other-user@techgoogly.test');
    }

    public function test_partner_projects_commissions_and_profile_isolation(): void
    {
        $admin = $this->makeUser('admin', 'admin-prt@techgoogly.test', 'admin');

        $userA = $this->makeUser('partner', 'partner-a@techgoogly.test', 'partner');
        $partnerA = ChannelPartner::create([
            'partner_code' => ChannelPartner::generateCode(),
            'user_id' => $userA->id,
            'company_name' => 'Alpha Partners',
            'contact_name' => 'Partner A',
            'email' => $userA->email,
            'status' => 'active',
            'verification_status' => 'verified',
            'commission_type' => 'percentage',
            'commission_rate' => 10.00,
        ]);

        $userB = $this->makeUser('partner', 'partner-b@techgoogly.test', 'partner');
        $partnerB = ChannelPartner::create([
            'partner_code' => ChannelPartner::generateCode(),
            'user_id' => $userB->id,
            'company_name' => 'Beta Partners',
            'contact_name' => 'Partner B',
            'email' => $userB->email,
            'status' => 'active',
            'verification_status' => 'verified',
            'commission_type' => 'percentage',
            'commission_rate' => 15.00,
        ]);

        $custA = Customer::create([
            'customer_code' => Customer::generateCode(),
            'company_name' => 'Client A Corp',
            'contact_name' => 'Client A',
            'email' => 'client-a-prt@techgoogly.test',
            'status' => 'active',
        ]);
        $custA->partners()->attach($partnerA->id, ['relationship_type' => 'primary', 'is_active' => true, 'assigned_at' => now()]);

        $projA = Project::create([
            'project_code' => Project::generateCode(),
            'customer_id' => $custA->id,
            'partner_id' => $partnerA->id,
            'title' => 'Alpha Website Build',
            'status' => 'in_progress',
            'progress_percent' => 45,
        ]);

        $custB = Customer::create([
            'customer_code' => Customer::generateCode(),
            'company_name' => 'Client B Corp',
            'contact_name' => 'Client B',
            'email' => 'client-b-prt@techgoogly.test',
            'status' => 'active',
        ]);
        $projB = Project::create([
            'project_code' => Project::generateCode(),
            'customer_id' => $custB->id,
            'partner_id' => $partnerB->id,
            'title' => 'Beta Secret Project',
            'status' => 'in_progress',
            'progress_percent' => 80,
        ]);

        // Projects isolation
        $this->actingAs($userA)->get(route('partner.projects.index'))
            ->assertOk()
            ->assertSee('Alpha Website Build')
            ->assertDontSee('Beta Secret Project');
        $this->actingAs($userA)->get(route('partner.projects.show', $projA))->assertOk();
        $this->actingAs($userA)->get(route('partner.projects.show', $projB))->assertForbidden();

        // Commissions & payouts isolation
        $service = app(PartnerCommissionService::class);
        $comA = $service->createCommission($partnerA, $admin, [
            'customer_id' => $custA->id,
            'project_id' => $projA->id,
            'base_amount' => 20000,
        ]);
        $service->approveCommission($comA, $admin);
        $payoutA = $service->recordPayout($partnerA, $admin, [$comA->id], [
            'payment_method' => 'bank_transfer',
            'payment_reference' => 'UTR-PRT-1',
        ]);

        $comB = $service->createCommission($partnerB, $admin, [
            'customer_id' => $custB->id,
            'project_id' => $projB->id,
            'base_amount' => 50000,
        ]);

        $this->actingAs($userA)->get(route('partner.commissions.index'))
            ->assertOk()
            ->assertSee($comA->commission_code)
            ->assertSee($payoutA->payout_code)
            ->assertDontSee($comB->commission_code);

        // Partner profile update & protected fields immutability
        $this->actingAs($userA)->post(route('partner.profile.update'), [
            'name' => 'Partner A Updated',
            'company_name' => 'Alpha Partners LLP',
            'phone' => '9988776655',
            'role' => 'admin',
            'status' => 'suspended',
            'commission_rate' => 99.00,
        ])->assertRedirect();

        $userA->refresh();
        $partnerA->refresh();
        $this->assertSame('Partner A Updated', $userA->name);
        $this->assertSame('partner', $userA->role);
        $this->assertSame('Alpha Partners LLP', $partnerA->company_name);
        $this->assertSame('active', $partnerA->status);
        $this->assertEquals(10.00, (float) $partnerA->commission_rate);

        // Partner password change requires valid current_password
        $this->actingAs($userA)->post(route('partner.profile.password'), [
            'current_password' => 'WrongPassword',
            'password' => 'NewPass!123',
            'password_confirmation' => 'NewPass!123',
        ])->assertSessionHasErrors('current_password');

        $this->actingAs($userA)->post(route('partner.profile.password'), [
            'current_password' => 'Password!123',
            'password' => 'NewPass!123',
            'password_confirmation' => 'NewPass!123',
        ])->assertRedirect();
        $this->assertTrue(Hash::check('NewPass!123', $userA->fresh()->password));
    }
}
