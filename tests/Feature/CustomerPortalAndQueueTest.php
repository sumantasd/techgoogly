<?php

namespace Tests\Feature;

use App\Jobs\SendZohoCpaasEmailJob;
use App\Models\Customer;
use App\Models\EmailLog;
use App\Models\Role;
use App\Models\User;
use App\Models\UserInvitation;
use App\Services\Email\ZohoCpaasEmailService;
use Database\Seeders\EmailSystemSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CustomerPortalAndQueueTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RbacSeeder::class);
        $this->seed(EmailSystemSeeder::class);
    }

    private function adminUser(): User
    {
        $role = Role::where('slug', 'admin')->firstOrFail();
        $user = User::create([
            'name' => 'CRM Admin',
            'email' => 'crm-admin@techgoogly.test',
            'role' => $role->name,
            'status' => 'active',
            'is_active' => true,
            'password' => Hash::make('Secret123!'),
        ]);
        $user->roles()->sync([$role->id]);
        return $user;
    }

    public function test_customer_creation_without_and_with_portal_login_invitation_and_password_setup(): void
    {
        config([
            'zoho_cpaas.enabled' => true,
            'zoho_cpaas.api_url' => 'https://cpaas.zoho.in/v1.1/email',
            'zoho_cpaas.api_token' => 'fake-test-token',
            'zoho_cpaas.from_email' => 'notifications@techgoogly.com',
            'queue.default' => 'sync',
        ]);

        Http::fake([
            'https://cpaas.zoho.in/v1.1/email' => Http::response([
                'data' => [['code' => 'EM_104', 'message' => 'Email request received']],
                'request_id' => 'req-cust-001',
            ], 201),
        ]);

        $admin = $this->adminUser();

        // 1. Customer created WITHOUT portal access
        $this->actingAs($admin)->post(route('admin.customers.store'), [
            'company_name' => 'NoPortal Co',
            'contact_name' => 'Rohan Das',
            'email' => 'rohan@noportal.test',
            'phone' => '+91 9830011001',
            'alternate_phone' => '+91 9830011002',
            'country' => 'India',
        ])->assertRedirect();

        $noPortalCust = Customer::where('email', 'rohan@noportal.test')->firstOrFail();
        $this->assertNull($noPortalCust->user_id);
        $this->assertSame('none', $noPortalCust->login_status);
        $this->assertSame('+91 9830011002', $noPortalCust->alternate_phone);

        // 2. Weak password or missing mobile rejected when enable_login=1
        $this->actingAs($admin)->post(route('admin.customers.store'), [
            'company_name' => 'Portal Org Pvt Ltd',
            'contact_name' => 'Meera Roy',
            'email' => 'meera@portalorg.test',
            'phone' => '',
            'enable_login' => '1',
            'login_email' => 'meera.portal@portalorg.test',
            'portal_password' => 'weak',
            'portal_password_confirmation' => 'mismatch',
        ])->assertSessionHasErrors(['phone', 'portal_password']);

        // 3. Customer created WITH portal access + strong temp password
        $tempPassword = 'TempPass#2026Strong';
        $this->actingAs($admin)->post(route('admin.customers.store'), [
            'company_name' => 'Portal Org Pvt Ltd',
            'industry' => 'FinTech',
            'contact_name' => 'Meera Roy',
            'email' => 'meera@portalorg.test',
            'phone' => '+91 9830022001',
            'city' => 'Kolkata',
            'state' => 'West Bengal',
            'country' => 'India',
            'enable_login' => '1',
            'login_email' => 'meera.portal@portalorg.test',
            'portal_password' => $tempPassword,
            'portal_password_confirmation' => $tempPassword,
        ])->assertRedirect();

        $portalCust = Customer::where('email', 'meera@portalorg.test')->firstOrFail();
        $this->assertNotNull($portalCust->user_id);
        $this->assertSame('active', $portalCust->login_status);

        $portalUser = User::findOrFail($portalCust->user_id);
        $this->assertSame('meera.portal@portalorg.test', $portalUser->email);
        $this->assertTrue(Hash::check($tempPassword, $portalUser->password));
        $this->assertNotSame($tempPassword, $portalUser->password);

        // 4. Verify credential email dispatched, then issue invitation token & test setup-password flow
        $credLog = EmailLog::where('event_key', 'account_credentials')
            ->where('recipient_email', 'meera.portal@portalorg.test')
            ->firstOrFail();
        $this->assertSame('accepted', $credLog->status);

        $inv = app(\App\Services\PortalInvitationService::class)->createAndSend($portalUser)['invitation'];
        $this->assertNull($inv->accepted_at);

        $inviteLog = EmailLog::where('event_key', 'account_invitation')
            ->where('recipient_email', 'meera.portal@portalorg.test')
            ->firstOrFail();

        $this->assertSame('accepted', $inviteLog->status);
        $this->assertStringNotContainsString($tempPassword, (string) $inviteLog->html_body);
        $this->assertStringNotContainsString($tempPassword, (string) $inviteLog->text_body);
        $this->assertStringContainsString('/portal/setup-password/', (string) $inviteLog->html_body);
        $this->assertStringContainsString('Portal Org Pvt Ltd', (string) $inviteLog->html_body);

        // 5. Extract setup token from CTA URL in email and complete password setup
        preg_match('#/portal/setup-password/([A-Za-z0-9]+)#', (string) $inviteLog->html_body, $m);
        $this->assertNotEmpty($m[1]);
        $token = $m[1];

        $this->get(route('portal.setup-password', ['token' => $token]))
            ->assertOk()
            ->assertSee('20220630-181216-3-1787769225.webp', false)
            ->assertSee('data-password-toggle="password"', false)
            ->assertSee('data-password-toggle="password_confirmation"', false)
            ->assertSee('aria-label="Show password"', false);

        $customerChosenPassword = 'MyOwnSecurePassword99!';
        $this->post(route('portal.setup-password.submit'), [
            'token' => $token,
            'password' => $customerChosenPassword,
            'password_confirmation' => $customerChosenPassword,
        ])->assertRedirect(route('login'));

        $portalUser->refresh();
        $portalCust->refresh();
        $this->assertSame('active', $portalCust->login_status);
        $this->assertTrue(Hash::check($customerChosenPassword, $portalUser->password));
        $this->assertNotNull($inv->fresh()->accepted_at);

        // 6. Reused invitation rejected
        $this->post(route('portal.setup-password.submit'), [
            'token' => $token,
            'password' => 'AnotherPass123!',
            'password_confirmation' => 'AnotherPass123!',
        ])->assertSessionHasErrors(['token']);

        // 7. Customer can log in with their newly set password
        $this->post('/login', [
            'email' => 'meera.portal@portalorg.test',
            'password' => $customerChosenPassword,
        ])->assertRedirect('/client/dashboard');

        // 8. Existing no-portal customer remained completely unaffected
        $this->assertNull($noPortalCust->fresh()->user_id);
        $this->assertSame('none', $noPortalCust->fresh()->login_status);
    }

    public function test_expired_invitation_is_rejected(): void
    {
        $role = Role::where('slug', 'customer')->firstOrFail();
        $user = User::create([
            'name' => 'Expired User',
            'email' => 'expired@techgoogly.test',
            'role' => $role->name,
            'status' => 'invited',
            'is_active' => true,
            'password' => Hash::make('InitPass123!'),
        ]);
        $user->roles()->sync([$role->id]);

        $plain = 'ExpiredToken1234567890';
        UserInvitation::create([
            'user_id' => $user->id,
            'email' => $user->email,
            'token_hash' => hash('sha256', $plain),
            'purpose' => 'customer_invite',
            'expires_at' => now()->subHour(),
        ]);

        $this->get(route('portal.setup-password', ['token' => $plain]))
            ->assertOk()
            ->assertSee('invalid, expired, or has already been used', false);

        $this->post(route('portal.setup-password.submit'), [
            'token' => $plain,
            'password' => 'NewPass123!',
            'password_confirmation' => 'NewPass123!',
        ])->assertSessionHasErrors(['token']);
    }

    public function test_email_queue_status_transitions_and_failure_reporting(): void
    {
        config([
            'zoho_cpaas.enabled' => true,
            'zoho_cpaas.api_url' => 'https://cpaas.zoho.in/v1.1/email',
            'zoho_cpaas.api_token' => 'fake-test-token',
            'zoho_cpaas.from_email' => 'notifications@techgoogly.com',
        ]);

        Http::fake([
            'https://cpaas.zoho.in/v1.1/email' => Http::response([
                'error' => ['code' => 'AUTH_FAILED', 'message' => 'Access Denied'],
            ], 401),
        ]);

        $admin = $this->adminUser();

        $queuedLog = EmailLog::create([
            'event_key' => 'account_invitation',
            'recipient_email' => 'fail@example.test',
            'recipient_name' => 'Fail User',
            'subject' => 'Test Failure',
            'html_body' => '<p>Test</p>',
            'text_body' => 'Test',
            'status' => 'queued',
            'attempts' => 0,
            'provider' => 'zoho_cpaas',
            'queued_at' => now(),
        ]);

        // Before job runs, dashboard shows Queued = 1, Processing = 0, Failed = 0
        $this->actingAs($admin)->get(route('admin.communications.index'))
            ->assertOk()
            ->assertSee('Queued')
            ->assertSee('Processing');

        // Run job synchronously against fake 401 response
        (new SendZohoCpaasEmailJob($queuedLog->id))->handle(app(ZohoCpaasEmailService::class));

        $queuedLog->refresh();
        $this->assertSame('failed', $queuedLog->status);
        $this->assertSame(1, $queuedLog->attempts);
        $this->assertNotNull($queuedLog->failed_at);
    }
}
