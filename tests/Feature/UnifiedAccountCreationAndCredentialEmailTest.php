<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\ChannelPartner;
use App\Models\Customer;
use App\Models\EmailLog;
use App\Models\Role;
use App\Models\StaffProfile;
use App\Models\User;
use App\Services\Email\AccountCredentialEmailService;
use Database\Seeders\EmailSystemSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class UnifiedAccountCreationAndCredentialEmailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        Http::fake(['*' => Http::response(['request_id' => 'zoho-req-123', 'message' => 'OK'], 200)]);
        config([
            'zoho_cpaas.enabled' => true,
            'zoho_cpaas.api_token' => 'test-token-for-mock',
            'zoho_cpaas.api_url' => 'https://cpaas.zoho.in',
        ]);
        $this->seed(RbacSeeder::class);
        $this->seed(EmailSystemSeeder::class);
    }

    private function makeAdmin(): User
    {
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin-cred@techgoogly.test',
            'password' => Hash::make('AdminPass!123'),
            'role' => 'admin',
            'status' => 'active',
            'is_active' => true,
        ]);
        $admin->roles()->attach(Role::where('slug', 'admin')->firstOrFail()->id);
        return $admin;
    }

    public function test_customer_creation_sends_encrypted_credential_email_and_allows_immediate_login(): void
    {
        $admin = $this->makeAdmin();
        $initialPwd = 'CustPass!2026';

        $this->actingAs($admin)->post(route('admin.customers.store'), [
            'company_name' => 'Nimbus Retail',
            'contact_name' => 'Arjun Sen',
            'email' => 'arjun-cust@techgoogly.test',
            'phone' => '9876543210',
            'enable_login' => 1,
            'login_email' => 'arjun-login@techgoogly.test',
            'portal_password' => $initialPwd,
            'portal_password_confirmation' => $initialPwd,
        ])->assertRedirect();

        $user = User::where('email', 'arjun-login@techgoogly.test')->firstOrFail();
        $this->assertTrue(Hash::check($initialPwd, $user->password));
        $this->assertSame('active', $user->status);

        // Plaintext password never stored in email_logs or activity_logs
        $log = EmailLog::where('event_key', 'account_credentials')->where('recipient_email', $user->email)->firstOrFail();
        $this->assertStringNotContainsString($initialPwd, (string) $log->html_body);
        $this->assertStringNotContainsString($initialPwd, (string) $log->text_body);
        $this->assertNull($log->encrypted_credential_payload); // Cleared after delivery

        $this->assertSame(0, ActivityLog::where('description', 'like', "%{$initialPwd}%")->count());

        // Zoho HTTP payload received initial password & public /login URL (never secret admin URL)
        Http::assertSent(function ($request) use ($user, $initialPwd) {
            $body = json_encode($request->data(), JSON_UNESCAPED_SLASHES);
            return str_contains($body, $user->email)
                && str_contains($body, $initialPwd)
                && str_contains($body, route('login'))
                && !str_contains($body, route('admin.login'));
        });

        // Duplicate credential email prevented by idempotency key
        $dup = app(AccountCredentialEmailService::class)->queueCredentialEmail($user, 'Customer', $initialPwd);
        $this->assertSame($log->id, $dup->id);

        // Customer logs in immediately and can optionally change password
        $this->post(route('logout'));
        $this->post(route('login.attempt'), ['email' => $user->email, 'password' => $initialPwd])
            ->assertRedirect(route('client.dashboard'));

        $this->actingAs($user)->post(route('client.profile.password'), [
            'current_password' => $initialPwd,
            'password' => 'NewCustPass!2026',
            'password_confirmation' => 'NewCustPass!2026',
        ])->assertRedirect();
        $this->assertTrue(Hash::check('NewCustPass!2026', $user->fresh()->password));

        // Forgot Password page renders cleanly
        $this->post(route('logout'));
        $this->get(route('admin.password.request'))->assertOk();
    }

    public function test_partner_creation_sends_credential_email_and_allows_immediate_login(): void
    {
        $admin = $this->makeAdmin();
        $initialPwd = 'PartnerPass!2026';

        $this->actingAs($admin)->post(route('admin.partners.store'), [
            'company_name' => 'Apex Partner Agency',
            'contact_name' => 'Riya Sen',
            'email' => 'riya-partner@techgoogly.test',
            'phone' => '9876543211',
            'address_line_1' => '14 Park Street',
            'address_line_2' => 'Suite 4B',
            'pin_code' => '700016',
            'city' => 'Kolkata',
            'state' => 'West Bengal',
            'country' => 'India',
            'enable_login' => 1,
            'login_email' => 'riya-portal@techgoogly.test',
            'portal_password' => $initialPwd,
            'portal_password_confirmation' => $initialPwd,
        ])->assertRedirect();

        $partner = ChannelPartner::where('email', 'riya-partner@techgoogly.test')->firstOrFail();
        $this->assertStringContainsString('14 Park Street', (string) $partner->address);
        $this->assertStringContainsString('PIN: 700016', (string) $partner->address);

        $user = $partner->user;
        $this->assertNotNull($user);
        $this->assertTrue(Hash::check($initialPwd, $user->password));
        $this->assertTrue($user->isPartner());

        Http::assertSent(function ($request) use ($user, $initialPwd) {
            $body = json_encode($request->data(), JSON_UNESCAPED_SLASHES);
            return str_contains($body, $user->email)
                && str_contains($body, 'Channel Partner')
                && str_contains($body, $initialPwd)
                && str_contains($body, route('login'));
        });

        // Partner logs in immediately
        $this->post(route('logout'));
        $this->post(route('login.attempt'), ['email' => $user->email, 'password' => $initialPwd])
            ->assertRedirect(route('partner.dashboard'));
    }

    public function test_staff_creation_sends_credential_email_and_preserves_rbac_and_duplicate_checks(): void
    {
        $admin = $this->makeAdmin();
        $initialPwd = 'StaffPass!2026';

        $this->actingAs($admin)->post(route('admin.staff.store'), [
            'name' => 'Devansh Support',
            'email' => 'devansh@techgoogly.test',
            'login_email' => 'devansh@techgoogly.test',
            'phone' => '9876543212',
            'role_slug' => 'support_executive',
            'department' => 'Support',
            'designation' => 'Support Specialist',
            'employment_status' => 'active',
            'enable_login' => 1,
            'portal_password' => $initialPwd,
            'portal_password_confirmation' => $initialPwd,
        ])->assertRedirect();

        $user = User::where('email', 'devansh@techgoogly.test')->firstOrFail();
        $staff = StaffProfile::where('user_id', $user->id)->firstOrFail();
        $this->assertTrue(Hash::check($initialPwd, $user->password));
        $this->assertTrue($user->hasPermission('tickets.view'));
        $this->assertFalse($user->isAdmin());

        // Duplicate email validation on create
        $this->actingAs($admin)->post(route('admin.staff.store'), [
            'name' => 'Duplicate User',
            'email' => 'devansh@techgoogly.test',
            'role_slug' => 'support_executive',
            'employment_status' => 'active',
            'enable_login' => 1,
            'portal_password' => $initialPwd,
            'portal_password_confirmation' => $initialPwd,
        ])->assertSessionHasErrors('email');

        // Staff logs in immediately via /login -> admin.dashboard (Staff Workspace)
        $this->post(route('logout'));
        $this->post(route('login.attempt'), ['email' => $user->email, 'password' => $initialPwd])
            ->assertRedirect(route('admin.dashboard'));

        // All 3 Create Forms render HTTP 200 for Admin
        $this->actingAs($admin)->get(route('admin.customers.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.partners.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.staff.create'))->assertOk();
    }
}
