<?php

namespace Tests\Feature;

use App\Models\ChannelPartner;
use App\Models\Customer;
use App\Models\Partner;
use App\Models\Permission;
use App\Models\PortfolioProject;
use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use App\Models\UserInvitation;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class Phase2CustomerPartnerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RbacSeeder::class);
    }

    private function makeUser(string $roleSlug, string $email, string $legacy = ''): User
    {
        $role = Role::where('slug', $roleSlug)->firstOrFail();
        $user = User::create([
            'name' => ucfirst($roleSlug) . ' Account',
            'email' => $email,
            'role' => $legacy ?: $role->name,
            'status' => 'active',
            'is_active' => true,
            'password' => Hash::make('SecretPass123!'),
        ]);
        $user->roles()->sync([$role->id]);
        return $user;
    }

    public function test_admin_customer_crud_and_invitation_flow(): void
    {
        Notification::fake();
        $admin = $this->makeUser('admin', 'admin@techgoogly.com', 'Super Admin');
        $this->actingAs($admin);

        // Create customer without login
        $this->post('/admin/customers', [
            'company_name' => 'Bengal Tech Labs',
            'contact_name' => 'Arjun Sen',
            'email' => 'arjun@example.test',
            'phone' => '+91 9830000001',
            'city' => 'Kolkata',
        ])->assertRedirect();

        $customer = Customer::where('email', 'arjun@example.test')->firstOrFail();
        $this->assertNull($customer->user_id);
        $this->assertSame('none', $customer->login_status);

        // View & Edit
        $this->get("/admin/customers/{$customer->id}")->assertStatus(200)->assertSee('Bengal Tech Labs');
        $this->put("/admin/customers/{$customer->id}", [
            'company_name' => 'Bengal Tech Labs Pvt Ltd',
            'contact_name' => 'Arjun Sen',
            'email' => 'arjun@example.test',
        ])->assertRedirect();
        $this->assertSame('Bengal Tech Labs Pvt Ltd', $customer->fresh()->company_name);

        // Toggle status
        $this->post("/admin/customers/{$customer->id}/toggle-status")->assertRedirect();
        $this->assertSame('inactive', $customer->fresh()->status);
        $this->post("/admin/customers/{$customer->id}/toggle-status")->assertRedirect();
        $this->assertSame('active', $customer->fresh()->status);

        // Send invitation & prevent duplicate active invitation
        $this->post("/admin/customers/{$customer->id}/invite")->assertRedirect();
        $customer->refresh();
        $this->assertNotNull($customer->user_id);
        $this->assertSame('invited', $customer->login_status);
        $this->assertSame(1, UserInvitation::where('user_id', $customer->user_id)->whereNull('accepted_at')->count());

        // Duplicate invite without resend=1 is blocked
        $this->post("/admin/customers/{$customer->id}/invite")->assertSessionHas('error');
    }

    public function test_admin_partner_crud_and_invitation_flow(): void
    {
        Notification::fake();
        $admin = $this->makeUser('admin', 'admin@techgoogly.com', 'Super Admin');
        $this->actingAs($admin);

        $this->post('/admin/partners', [
            'company_name' => 'Eastern Digital Partners',
            'contact_name' => 'Rohan Roy',
            'email' => 'rohan@example.test',
            'can_request_customer_login' => 1,
            'send_invite' => 1,
        ])->assertRedirect();

        $partner = ChannelPartner::where('email', 'rohan@example.test')->firstOrFail();
        $this->assertNotNull($partner->user_id);
        $this->assertTrue($partner->can_request_customer_login);

        $this->get("/admin/partners/{$partner->id}")->assertStatus(200)->assertSee('Eastern Digital Partners');

        $this->put("/admin/partners/{$partner->id}", [
            'company_name' => 'Eastern Digital Solutions',
            'contact_name' => 'Rohan Roy',
            'email' => 'rohan@example.test',
        ])->assertRedirect();
        $this->assertSame('Eastern Digital Solutions', $partner->fresh()->company_name);

        $this->post("/admin/partners/{$partner->id}/toggle-status")->assertRedirect();
        $this->assertSame('inactive', $partner->fresh()->status);
    }

    public function test_customer_partner_assignment_reassignment_history_and_multiple_partners(): void
    {
        $admin = $this->makeUser('admin', 'admin@techgoogly.com', 'Super Admin');
        $this->actingAs($admin);

        $partner1 = ChannelPartner::create(['partner_code' => 'PRT-0001', 'company_name' => 'Partner One', 'contact_name' => 'P1', 'email' => 'p1@test.com']);
        $partner2 = ChannelPartner::create(['partner_code' => 'PRT-0002', 'company_name' => 'Partner Two', 'contact_name' => 'P2', 'email' => 'p2@test.com']);
        $partner3 = ChannelPartner::create(['partner_code' => 'PRT-0003', 'company_name' => 'Partner Three', 'contact_name' => 'P3', 'email' => 'p3@test.com']);

        $customer = Customer::create(['customer_code' => 'CUST-0001', 'company_name' => 'Master Client', 'contact_name' => 'Client', 'email' => 'c@test.com']);
        $project = Project::create(['project_code' => 'PRJ-0001', 'customer_id' => $customer->id, 'title' => 'Core ERP', 'status' => 'active']);

        // Assign Partner 1 as primary
        $this->post("/admin/customers/{$customer->id}/assign-partner", [
            'partner_id' => $partner1->id,
            'mode' => 'replace_primary',
        ])->assertRedirect();
        $this->assertTrue($customer->isAssignedToPartner($partner1->id));

        // Reassign primary to Partner 2 -> Partner 1 becomes historical, Partner 2 active, project & customer intact
        $this->post("/admin/customers/{$customer->id}/assign-partner", [
            'partner_id' => $partner2->id,
            'mode' => 'replace_primary',
        ])->assertRedirect();
        $this->assertFalse($customer->isAssignedToPartner($partner1->id));
        $this->assertTrue($customer->isAssignedToPartner($partner2->id));
        $this->assertSame(2, DB::table('partner_customer')->where('customer_id', $customer->id)->count());
        $this->assertNotNull(Project::find($project->id));

        // Authorize additional Partner 3
        $this->post("/admin/customers/{$customer->id}/assign-partner", [
            'partner_id' => $partner3->id,
            'mode' => 'add_authorized',
        ])->assertRedirect();
        $this->assertTrue($customer->isAssignedToPartner($partner2->id));
        $this->assertTrue($customer->isAssignedToPartner($partner3->id));
    }

    public function test_partner_customer_isolation_and_submission_workflow(): void
    {
        $pUserA = $this->makeUser('partner', 'pa@test.com');
        $pUserB = $this->makeUser('partner', 'pb@test.com');
        $partnerA = ChannelPartner::create(['user_id' => $pUserA->id, 'partner_code' => 'PRT-A', 'company_name' => 'Alpha', 'contact_name' => 'A', 'email' => 'pa@test.com', 'can_request_customer_login' => true]);
        $partnerB = ChannelPartner::create(['user_id' => $pUserB->id, 'partner_code' => 'PRT-B', 'company_name' => 'Beta', 'contact_name' => 'B', 'email' => 'pb@test.com']);

        $custB = Customer::create(['customer_code' => 'CUST-B', 'company_name' => 'Beta Client', 'contact_name' => 'BC', 'email' => 'bc@test.com']);
        $custB->partners()->attach($partnerB->id, ['relationship_type' => 'primary', 'is_active' => true, 'assigned_at' => now()]);

        $this->actingAs($pUserA);
        $this->get('/partner/dashboard')->assertStatus(200);
        $this->get('/partner/customers')->assertStatus(200)->assertDontSee('Beta Client');
        $this->get("/partner/customers/{$custB->id}")->assertStatus(403);

        // Partner A submits new customer (pending Admin approval)
        $this->post('/partner/customers', [
            'company_name' => 'Partner A Prospect',
            'contact_name' => 'Suman Das',
            'email' => 'suman@prospect.in',
            'request_login' => 1,
        ])->assertRedirect();

        $submitted = Customer::where('email', 'suman@prospect.in')->firstOrFail();
        $this->assertSame('pending_approval', $submitted->approval_status);
        $this->assertSame('pending', $submitted->status);
        $this->assertTrue($submitted->login_requested_by_partner);
        $this->assertNull($submitted->user_id);
        $this->assertTrue($submitted->isAssignedToPartner($partnerA->id));
    }

    public function test_customer_self_data_isolation_and_profile_update(): void
    {
        $cUser = $this->makeUser('customer', 'client@test.com');
        $customer = Customer::create(['user_id' => $cUser->id, 'customer_code' => 'CUST-100', 'company_name' => 'Client Co', 'contact_name' => 'Client', 'email' => 'client@test.com', 'login_status' => 'active']);
        Project::create(['project_code' => 'PRJ-100', 'customer_id' => $customer->id, 'title' => 'Client Website', 'status' => 'active', 'progress_percent' => 45]);

        $this->actingAs($cUser);
        $this->get('/client/dashboard')->assertStatus(200)->assertSee('Client Website');
        $this->get('/client/profile')->assertStatus(200);
        $this->post('/client/profile', ['name' => 'Client Updated', 'city' => 'Bengaluru'])->assertRedirect();
        $this->assertSame('Bengaluru', $customer->fresh()->city);

        // Cannot access Admin or Partner routes
        $this->get('/admin/customers')->assertStatus(403);
        $this->get('/admin/partners')->assertStatus(403);
        $this->get('/partner/customers')->assertStatus(403);
    }

    public function test_staff_permission_restrictions_and_website_regression(): void
    {
        $staff = $this->makeUser('staff', 'staff@techgoogly.com');
        $perm = Permission::where('slug', 'customers.view')->firstOrFail();
        $staff->directPermissions()->sync([$perm->id => ['is_granted' => true]]);

        $this->actingAs($staff);
        $this->get('/admin/customers')->assertStatus(200);
        $this->get('/admin/customers/create')->assertStatus(403);
        $this->get('/admin/partners')->assertStatus(403);

        // Public website & admin login regression
        Partner::create(['name' => 'Razorpay', 'category' => 'official', 'is_active' => true, 'sort_order' => 1]);
        PortfolioProject::create(['title' => 'Demo Work', 'slug' => 'demo-work', 'status' => 'published', 'show_on_portfolio' => true, 'sort_order' => 1]);

        $this->get('/')->assertStatus(200);
        $this->get('/company/partners')->assertStatus(200);
        $this->get('/work/portfolio')->assertStatus(200);
        auth()->logout();
        $this->get(route('admin.login'))->assertStatus(200);
        $this->get('/admin/login')->assertStatus(404);
    }
}
