<?php

namespace Tests\Feature;

use App\Models\ChannelPartner;
use App\Models\Customer;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SidebarAndRbacAuditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RbacSeeder::class);
    }

    private function createUserWithRole(string $slug): User
    {
        $role = Role::where('slug', $slug)->firstOrFail();
        $user = User::create([
            'name' => $role->name . ' Tester',
            'email' => "{$slug}@techgoogly.test",
            'role' => $role->name,
            'status' => 'active',
            'is_active' => true,
            'password' => Hash::make('Secret123!'),
        ]);
        $user->roles()->sync([$role->id]);
        return $user;
    }

    public function test_super_admin_and_admin_see_full_13_group_sidebar_and_access_all_modules(): void
    {
        foreach (['super_admin', 'admin'] as $slug) {
            $user = $this->createUserWithRole($slug);
            $this->actingAs($user)
                ->get('/admin')
                ->assertOk()
                ->assertSee('Client Logos')
                ->assertSee('Team Members')
                ->assertSee('Careers &amp; Openings', false)
                ->assertSee('Job Applications')
                ->assertSee('Channel Partners')
                ->assertSee('Public Ecosystem Partners');

            $this->actingAs($user)->get('/admin/cms/client-logos')->assertOk();
            $this->actingAs($user)->get('/admin/cms/team-members')->assertOk();
            $this->actingAs($user)->get('/admin/cms/careers')->assertOk();
            $this->actingAs($user)->get('/admin/cms/careers/applications')->assertOk();
            $this->actingAs($user)->get('/admin/projects')->assertOk();
            $this->actingAs($user)->get('/admin/staff')->assertOk();
            $this->actingAs($user)->get('/admin/communications')->assertOk();
            $this->actingAs($user)->get('/admin/access/roles')->assertOk();
        }
    }

    public function test_internal_staff_roles_have_strict_sidebar_and_url_enforcement(): void
    {
        // Manager
        $manager = $this->createUserWithRole('manager');
        $this->actingAs($manager)->get('/admin')->assertOk()->assertSee('Staff Directory')->assertDontSee('Communication Center');
        $this->actingAs($manager)->get('/admin/customers')->assertOk();
        $this->actingAs($manager)->get('/admin/partners')->assertOk();
        $this->actingAs($manager)->get('/admin/staff')->assertOk();
        $this->actingAs($manager)->get('/admin/communications')->assertForbidden();
        $this->actingAs($manager)->get('/admin/access/roles')->assertForbidden();

        // Project Manager
        $pm = $this->createUserWithRole('project_manager');
        $this->actingAs($pm)->get('/admin')->assertOk()->assertSee('Projects')->assertDontSee('Staff Directory');
        $this->actingAs($pm)->get('/admin/projects')->assertOk();
        $this->actingAs($pm)->get('/admin/staff')->assertForbidden();
        $this->actingAs($pm)->get('/admin/partners')->assertForbidden();

        // Developer
        $dev = $this->createUserWithRole('developer');
        $this->actingAs($dev)->get('/admin')->assertOk()->assertSee('Kanban Board')->assertDontSee('<span>Customers</span>', false);
        $this->actingAs($dev)->get('/admin/projects')->assertOk();
        $this->actingAs($dev)->get('/admin/customers')->assertForbidden();
        $this->actingAs($dev)->get('/admin/staff')->assertForbidden();

        // Designer
        $designer = $this->createUserWithRole('designer');
        $this->actingAs($designer)->get('/admin')->assertOk()->assertSee('Projects')->assertSee('Website Management');
        $this->actingAs($designer)->get('/admin/projects')->assertOk();
        $this->actingAs($designer)->get('/admin/customers')->assertForbidden();

        // Marketing Executive
        $mkt = $this->createUserWithRole('marketing_executive');
        $this->actingAs($mkt)->get('/admin')->assertOk()->assertSee('Public Ecosystem Partners')->assertDontSee('Channel Partners');
        $this->actingAs($mkt)->get('/admin/leads')->assertOk();
        $this->actingAs($mkt)->get('/admin/cms/partners')->assertOk();
        $this->actingAs($mkt)->get('/admin/partners')->assertForbidden();
        $this->actingAs($mkt)->get('/admin/customers')->assertForbidden();

        // Accountant
        $acc = $this->createUserWithRole('accountant');
        $this->actingAs($acc)->get('/admin')->assertOk()->assertSee('Finance &amp; Accounting', false)->assertSee('Channel Partners');
        $this->actingAs($acc)->get('/admin/customers')->assertOk();
        $this->actingAs($acc)->get('/admin/partners')->assertOk();
        $this->actingAs($acc)->get('/admin/projects')->assertForbidden();
        $this->actingAs($acc)->get('/admin/staff')->assertForbidden();

        // Support Executive
        $sup = $this->createUserWithRole('support_executive');
        $this->actingAs($sup)->get('/admin')->assertOk()->assertSee('Support Tickets')->assertDontSee('<span>Projects</span>', false);
        $this->actingAs($sup)->get('/admin/customers')->assertOk();
        $this->actingAs($sup)->get('/admin/projects')->assertForbidden();

        // Bare Staff (no permissions)
        $staff = $this->createUserWithRole('staff');
        $this->actingAs($staff)->get('/admin')->assertOk()->assertDontSee('<span>Customers</span>', false)->assertDontSee('<span>Projects</span>', false);
        $this->actingAs($staff)->get('/admin/customers')->assertForbidden();
        $this->actingAs($staff)->get('/admin/projects')->assertForbidden();
        $this->actingAs($staff)->get('/admin/staff')->assertForbidden();
    }

    public function test_partner_and_customer_stay_isolated_in_their_own_portals(): void
    {
        $partnerUser = $this->createUserWithRole('partner');
        ChannelPartner::create([
            'user_id' => $partnerUser->id,
            'partner_code' => 'PRT-8001',
            'company_name' => 'Partner Co',
            'contact_name' => 'Partner Tester',
            'email' => $partnerUser->email,
            'status' => 'active',
        ]);

        $this->actingAs($partnerUser)->get('/admin')->assertForbidden();
        $this->actingAs($partnerUser)->get('/partner/dashboard')->assertOk();

        $custUser = $this->createUserWithRole('customer');
        Customer::create([
            'customer_code' => 'CUST-8001',
            'user_id' => $custUser->id,
            'company_name' => 'Customer Co',
            'contact_name' => 'Customer Tester',
            'email' => $custUser->email,
            'status' => 'active',
            'approval_status' => 'approved',
        ]);

        $this->actingAs($custUser)->get('/admin')->assertForbidden();
        $this->actingAs($custUser)->get('/client/dashboard')->assertOk();
    }
}
