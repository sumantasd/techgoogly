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
use App\Services\PortalInvitationService;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Tests\TestCase;

class Phase1PortalSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RbacSeeder::class);
    }

    private function makeUserWithRole(string $roleSlug, string $email, string $legacyRole = ''): User
    {
        $role = Role::where('slug', $roleSlug)->firstOrFail();
        $user = User::create([
            'name' => ucfirst($roleSlug) . ' User',
            'email' => $email,
            'role' => $legacyRole ?: $role->name,
            'status' => 'active',
            'is_active' => true,
            'password' => Hash::make('SecretPass123!'),
        ]);
        $user->roles()->sync([$role->id]);
        return $user;
    }

    public function test_existing_admin_can_login_and_access_admin_and_management_areas(): void
    {
        $admin = $this->makeUserWithRole('admin', 'admin@techgoogly.com', 'Super Admin');

        $response = $this->post('/login', [
            'email' => 'admin@techgoogly.com',
            'password' => 'SecretPass123!',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->get('/admin')->assertStatus(200);
        $this->get('/admin/leads')->assertStatus(200);
        $this->get('/admin/access/users')->assertStatus(200);
        $this->get('/admin/access/roles')->assertStatus(200);
        $this->get('/admin/access/activity-logs')->assertStatus(200);
    }

    public function test_staff_without_admin_permission_cannot_access_restricted_admin_routes(): void
    {
        $staff = $this->makeUserWithRole('staff', 'staff@techgoogly.com', 'Staff');
        $leadsView = Permission::where('slug', 'leads.view')->firstOrFail();
        $staff->directPermissions()->sync([$leadsView->id => ['is_granted' => true]]);

        $this->actingAs($staff);

        // Staff can reach dashboard and permitted Leads route
        $this->get('/admin')->assertStatus(200);
        $this->get('/admin/leads')->assertStatus(200);

        // Staff denied Admin-only RBAC and unpermitted CMS routes
        $this->get('/admin/access/users')->assertStatus(403);
        $this->get('/admin/access/roles')->assertStatus(403);
        $this->get('/admin/cms/services')->assertStatus(403);
    }

    public function test_partner_login_redirects_to_partner_dashboard_and_blocks_admin_and_client(): void
    {
        $partner = $this->makeUserWithRole('partner', 'partner@example.com', 'Partner');

        $this->post('/login', [
            'email' => 'partner@example.com',
            'password' => 'SecretPass123!',
        ])->assertRedirect(route('partner.dashboard'));

        $this->get('/partner/dashboard')->assertStatus(200);
        $this->get('/admin')->assertStatus(403);
        $this->get('/admin/leads')->assertStatus(403);
        $this->get('/admin/access/users')->assertStatus(403);
        $this->get('/client/dashboard')->assertStatus(403);
    }

    public function test_customer_login_redirects_to_client_dashboard_and_blocks_admin_and_partner(): void
    {
        $customer = $this->makeUserWithRole('customer', 'client@example.com', 'Customer');

        $this->post('/login', [
            'email' => 'client@example.com',
            'password' => 'SecretPass123!',
        ])->assertRedirect(route('client.dashboard'));

        $this->get('/client/dashboard')->assertStatus(200);
        $this->get('/admin')->assertStatus(403);
        $this->get('/admin/access/users')->assertStatus(403);
        $this->get('/partner/dashboard')->assertStatus(403);
    }

    public function test_unauthenticated_users_cannot_access_protected_dashboards(): void
    {
        $this->get('/admin')->assertStatus(404);
        $this->get('/admin/dashboard')->assertStatus(404);
        $this->get('/admin/access/users')->assertStatus(404);
        $this->get('/partner/dashboard')->assertRedirect('/login');
        $this->get('/client/dashboard')->assertRedirect('/login');
    }

    public function test_partner_and_customer_data_ownership_policies_isolate_records(): void
    {
        $partnerUserA = $this->makeUserWithRole('partner', 'pa@example.com');
        $partnerUserB = $this->makeUserWithRole('partner', 'pb@example.com');

        $partnerA = ChannelPartner::create([
            'user_id' => $partnerUserA->id,
            'partner_code' => 'PRT-A',
            'company_name' => 'Alpha Partners',
            'contact_name' => 'Partner A',
            'email' => 'pa@example.com',
        ]);
        $partnerB = ChannelPartner::create([
            'user_id' => $partnerUserB->id,
            'partner_code' => 'PRT-B',
            'company_name' => 'Beta Partners',
            'contact_name' => 'Partner B',
            'email' => 'pb@example.com',
        ]);

        $custUserA = $this->makeUserWithRole('customer', 'ca@example.com');
        $custUserB = $this->makeUserWithRole('customer', 'cb@example.com');

        $customerA = Customer::create([
            'user_id' => $custUserA->id,
            'company_name' => 'Acme India Pvt Ltd',
            'contact_name' => 'Customer A',
            'email' => 'ca@example.com',
            'login_status' => 'active',
        ]);
        $customerB = Customer::create([
            'user_id' => $custUserB->id,
            'company_name' => 'Zenith Corp',
            'contact_name' => 'Customer B',
            'email' => 'cb@example.com',
            'login_status' => 'active',
        ]);

        // Assign Customer A to Partner A only
        $customerA->partners()->attach($partnerA->id, ['relationship_type' => 'primary', 'is_active' => true, 'assigned_at' => now()]);
        $customerB->partners()->attach($partnerB->id, ['relationship_type' => 'primary', 'is_active' => true, 'assigned_at' => now()]);

        $projectA = Project::create([
            'project_code' => 'PRJ-001',
            'customer_id' => $customerA->id,
            'partner_id' => $partnerA->id,
            'title' => 'Acme ERP',
            'status' => 'active',
        ]);
        $projectB = Project::create([
            'project_code' => 'PRJ-002',
            'customer_id' => $customerB->id,
            'partner_id' => $partnerB->id,
            'title' => 'Zenith SaaS',
            'status' => 'active',
        ]);

        // Partner A isolation
        $this->assertTrue($partnerUserA->can('view', $customerA));
        $this->assertFalse($partnerUserA->can('view', $customerB));
        $this->assertTrue($partnerUserA->can('view', $projectA));
        $this->assertFalse($partnerUserA->can('view', $projectB));
        $this->assertFalse($partnerUserA->can('viewInternalFinancials', $projectA));

        // Customer A isolation
        $this->assertTrue($custUserA->can('view', $customerA));
        $this->assertFalse($custUserA->can('view', $customerB));
        $this->assertTrue($custUserA->can('view', $projectA));
        $this->assertFalse($custUserA->can('view', $projectB));
    }

    public function test_invalid_login_attempts_are_rate_limited(): void
    {
        $this->makeUserWithRole('admin', 'admin@techgoogly.com', 'Super Admin');

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'admin@techgoogly.com',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $this->post('/login', [
            'email' => 'admin@techgoogly.com',
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }

    public function test_logout_invalidates_authenticated_session(): void
    {
        $admin = $this->makeUserWithRole('admin', 'admin@techgoogly.com', 'Super Admin');
        $this->actingAs($admin);

        $this->post('/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
        $this->get('/admin')->assertStatus(404);
        $this->get('/admin/dashboard')->assertStatus(404);
    }

    public function test_invitation_and_password_reset_tokens_expire_and_cannot_be_reused(): void
    {
        Notification::fake();

        $customerUser = $this->makeUserWithRole('customer', 'invited@example.test');
        $service = app(PortalInvitationService::class);

        $res = $service->createAndSend($customerUser, 'customer_invite', 48);
        $token = $res['token'];

        $this->get('/portal/setup-password/' . $token)->assertStatus(200);

        $this->post('/portal/setup-password', [
            'token' => $token,
            'password' => 'NewSecurePass123!',
            'password_confirmation' => 'NewSecurePass123!',
        ])->assertRedirect('/login');

        // Token cannot be reused
        $this->post('/portal/setup-password', [
            'token' => $token,
            'password' => 'AnotherPass123!',
            'password_confirmation' => 'AnotherPass123!',
        ])->assertSessionHasErrors('token');

        // Expired password reset token rejected
        $resetToken = Str::random(64);
        DB::table('password_reset_tokens')->insert([
            'email' => 'invited@example.test',
            'token' => Hash::make($resetToken),
            'created_at' => now()->subMinutes(65),
        ]);

        $this->post('/admin/reset-password', [
            'token' => $resetToken,
            'email' => 'invited@example.test',
            'password' => 'ResetPass123!',
            'password_confirmation' => 'ResetPass123!',
        ])->assertSessionHasErrors('email');
    }

    public function test_existing_public_partner_portfolio_and_admin_login_remain_intact(): void
    {
        Partner::create([
            'name' => 'AWS',
            'category' => 'official',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        PortfolioProject::create([
            'title' => 'Sample Portfolio',
            'slug' => 'sample-portfolio',
            'status' => 'published',
            'show_on_portfolio' => true,
            'sort_order' => 1,
        ]);

        $this->get('/')->assertStatus(200);
        $this->get('/company/partners')->assertStatus(200);
        $this->get('/work/portfolio')->assertStatus(200);
        $this->get(route('admin.login'))->assertStatus(200);
        $this->get('/admin/login')->assertStatus(404);
        $this->get('/admin/sign-in')->assertStatus(404);
    }

    public function test_unauthenticated_admin_routes_return_404_without_disclosing_secret_url(): void
    {
        $secretPath = config('admin.login_path');

        foreach (['/admin', '/admin/dashboard', '/admin/login', '/admin/sign-in'] as $probePath) {
            $res = $this->get($probePath);
            $res->assertStatus(404);
            $this->assertNull($res->headers->get('Location'));
            $this->assertStringNotContainsString($secretPath, $res->getContent());
        }
    }

    public function test_failed_login_and_invalid_user_id_activity_logging_never_cause_500(): void
    {
        // Failed login when no users exist or wrong credentials must redirect with errors, never 500
        $res = $this->post(route('admin.login.attempt'), [
            'email' => 'missing@techgoogly.com',
            'password' => 'WrongPassword123!',
        ]);
        $res->assertSessionHasErrors('email');

        $failedLog = \App\Models\ActivityLog::where('action', 'login_failed')->latest('id')->first();
        $this->assertNotNull($failedLog);
        $this->assertNull($failedLog->user_id);

        // Invalid user_id passed to ActivityLog::record() must not throw FK 1452
        $sanitized = \App\Models\ActivityLog::record('test_invalid_uid', 'security', 'Testing nonexistent user', null, ['password' => 'secret'], 999999);
        $this->assertNotNull($sanitized);
        $this->assertNull($sanitized->user_id);
        $this->assertNull($sanitized->metadata);

        // Successful login records verified user_id
        $admin = $this->makeUserWithRole('admin', 'admin@techgoogly.com', 'Super Admin');
        $this->post(route('admin.login.attempt'), [
            'email' => 'admin@techgoogly.com',
            'password' => 'SecretPass123!',
        ])->assertRedirect(route('admin.dashboard'));

        $successLog = \App\Models\ActivityLog::where('action', 'login_success')->latest('id')->first();
        $this->assertNotNull($successLog);
        $this->assertSame($admin->id, $successLog->user_id);
    }
}
