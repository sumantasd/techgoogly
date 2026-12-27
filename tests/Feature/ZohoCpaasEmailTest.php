<?php

namespace Tests\Feature;

use App\Jobs\SendZohoCpaasEmailJob;
use App\Models\EmailLog;
use App\Models\Role;
use App\Models\User;
use App\Services\Email\TransactionalEmailService;
use App\Services\Email\ZohoCpaasEmailService;
use App\Services\PortalInvitationService;
use Database\Seeders\EmailSystemSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ZohoCpaasEmailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RbacSeeder::class);
        $this->seed(EmailSystemSeeder::class);

        Config::set('zoho_cpaas.enabled', true);
        Config::set('zoho_cpaas.api_url', 'https://api.zoho.example/v1.1/email');
        Config::set('zoho_cpaas.api_token', 'test-secret-token-xyz');
        Config::set('zoho_cpaas.from_email', 'notifications@techgoogly.com');
        Config::set('zoho_cpaas.from_name', 'Tech Googly Notifications');
        Config::set('zoho_cpaas.reply_to', 'info@techgoogly.com');
    }

    private function makeUser(string $roleSlug, string $email, string $legacy = ''): User
    {
        $role = Role::where('slug', $roleSlug)->firstOrFail();
        $user = User::create([
            'name' => ucfirst($roleSlug) . ' Tester',
            'email' => $email,
            'role' => $legacy ?: $role->name,
            'status' => 'active',
            'is_active' => true,
            'password' => Hash::make('SecretPass123!'),
        ]);
        $user->roles()->sync([$role->id]);
        return $user;
    }

    public function test_zoho_api_authentication_and_successful_test_email(): void
    {
        Http::fake([
            'https://api.zoho.example/v1.1/email' => Http::response([
                'request_id' => 'req-zoho-12345',
                'message' => 'OK',
            ], 200),
        ]);

        $admin = $this->makeUser('admin', 'admin@techgoogly.com', 'Super Admin');
        $this->actingAs($admin);

        $this->post('/admin/communications/test', [
            'test_email' => 'qa@techgoogly.com',
            'subject' => 'Controlled Test',
        ])->assertRedirect()->assertSessionHas('success');

        Http::assertSent(function ($request) {
            return $request->hasHeader('Authorization', 'Zoho-enczapikey test-secret-token-xyz')
                && $request['from']['address'] === 'notifications@techgoogly.com'
                && $request['reply_to'][0]['address'] === 'info@techgoogly.com'
                && $request['to'][0]['email_address']['address'] === 'qa@techgoogly.com';
        });

        $log = EmailLog::where('event_key', 'admin_test_email')->firstOrFail();
        $this->assertSame('accepted', $log->status);
        $this->assertSame('req-zoho-12345', $log->provider_request_id);
    }

    public function test_invalid_token_handling_marks_failed_and_does_not_retry(): void
    {
        Http::fake([
            'https://api.zoho.example/v1.1/email' => Http::response([
                'message' => 'Invalid API Token',
            ], 401),
        ]);

        $service = app(ZohoCpaasEmailService::class);
        $res = $service->send([
            'to' => [['email' => 'qa@techgoogly.com', 'name' => 'QA']],
            'subject' => 'Auth Fail Test',
            'html_body' => '<p>Test</p>',
        ]);

        $this->assertFalse($res['accepted']);
        $this->assertFalse($res['retryable']);
        $this->assertSame(401, $res['http_status']);
        $this->assertStringNotContainsString('test-secret-token-xyz', (string) $res['error']);
    }

    public function test_api_timeout_is_marked_retryable_and_job_throws_for_backoff(): void
    {
        Http::fake(function () {
            throw new ConnectionException('Connection timed out');
        });

        $log = EmailLog::create([
            'event_key' => 'admin_test_email',
            'recipient_email' => 'qa@techgoogly.com',
            'recipient_name' => 'QA',
            'subject' => 'Timeout Test',
            'html_body' => '<p>Test</p>',
            'status' => 'queued',
            'provider' => 'zoho_cpaas',
        ]);

        $this->expectException(\RuntimeException::class);
        (new SendZohoCpaasEmailJob($log->id))->handle(app(ZohoCpaasEmailService::class));
    }

    public function test_queue_processing_duplicate_idempotency_and_retry(): void
    {
        Queue::fake();
        $svc = app(TransactionalEmailService::class);

        $first = $svc->queueEventEmail('customer_created', 'c@test.com', 'Client', ['company_name' => 'Acme', 'customer_code' => 'CUST-1'], 'idem-cust-1');
        $second = $svc->queueEventEmail('customer_created', 'c@test.com', 'Client', ['company_name' => 'Acme', 'customer_code' => 'CUST-1'], 'idem-cust-1');

        $this->assertSame($first->id, $second->id);
        $this->assertSame(1, EmailLog::where('idempotency_key', 'idem-cust-1')->count());
        Queue::assertPushed(SendZohoCpaasEmailJob::class, 1);

        // Retry failed log
        $first->update(['status' => 'failed', 'error_message' => 'Temp error']);
        $admin = $this->makeUser('admin', 'admin@techgoogly.com', 'Super Admin');
        $this->actingAs($admin);

        $this->post("/admin/communications/logs/{$first->id}/retry")->assertRedirect();
        $this->assertSame('queued', $first->fresh()->status);
        Queue::assertPushed(SendZohoCpaasEmailJob::class, 2);
    }

    public function test_invitation_and_password_reset_queue_zoho_cpaas_emails(): void
    {
        Queue::fake();
        $customer = $this->makeUser('customer', 'client@test.com');

        app(PortalInvitationService::class)->createAndSend($customer, 'customer_invite');
        $this->assertSame(1, EmailLog::where('event_key', 'account_invitation')->where('recipient_email', 'client@test.com')->count());

        $this->post('/admin/forgot-password', ['email' => 'client@test.com'])->assertRedirect();
        $this->assertSame(1, EmailLog::where('event_key', 'password_reset_requested')->where('recipient_email', 'client@test.com')->count());
    }

    public function test_payment_notification_requires_server_verification_and_is_idempotent(): void
    {
        Queue::fake();
        \App\Models\EmailEventRule::where('event_key', 'payment_received')->update(['is_enabled' => true]);
        $svc = app(TransactionalEmailService::class);

        $blocked = $svc->queueVerifiedPaymentNotification('payment_received', 99, false, 'client@test.com', 'Client');
        $this->assertNull($blocked);

        $ok1 = $svc->queueVerifiedPaymentNotification('payment_received', 99, true, 'client@test.com', 'Client', ['receipt_number' => 'RCP-99', 'invoice_number' => 'INV-99']);
        $ok2 = $svc->queueVerifiedPaymentNotification('payment_received', 99, true, 'client@test.com', 'Client', ['receipt_number' => 'RCP-99', 'invoice_number' => 'INV-99']);

        $this->assertNotNull($ok1);
        $this->assertSame($ok1->id, $ok2->id);
        $this->assertSame(1, EmailLog::where('event_key', 'payment_received')->count());
    }

    public function test_communication_center_restricted_to_admin_only(): void
    {
        $staff = $this->makeUser('staff', 'staff@techgoogly.com');
        $partner = $this->makeUser('partner', 'partner@techgoogly.com');
        $customer = $this->makeUser('customer', 'customer@techgoogly.com');

        $this->actingAs($staff)->get('/admin/communications')->assertStatus(403);
        $this->actingAs($partner)->get('/admin/communications')->assertStatus(403);
        $this->actingAs($customer)->get('/admin/communications')->assertStatus(403);
    }

    public function test_endpoint_normalization_and_token_prefix_hardening(): void
    {
        $svc = app(ZohoCpaasEmailService::class);

        $this->assertSame('https://cpaas.zoho.in/v1.1/email', $svc->resolveEndpoint('https://cpaas.zoho.in'));
        $this->assertSame('https://cpaas.zoho.in/v1.1/email', $svc->resolveEndpoint('https://cpaas.zoho.in/'));
        $this->assertSame('https://cpaas.zoho.in/v1.1/email', $svc->resolveEndpoint('https://cpaas.zoho.in/v1.1/email'));
        $this->assertSame('https://cpaas.zoho.in/v1.1/email', $svc->resolveEndpoint(' https://cpaas.zoho.in/v1.1/email/ '));

        $this->assertSame('Zoho-enczapikey raw-key-123', $svc->buildAuthHeader('  raw-key-123  '));
        $this->assertSame('Zoho-enczapikey raw-key-123', $svc->buildAuthHeader('Zoho-enczapikey raw-key-123'));
        $this->assertSame('Zoho-enczapikey raw-key-123', $svc->buildAuthHeader('  zoho-enczapikey   raw-key-123 '));

        Config::set('zoho_cpaas.api_url', 'https://cpaas.zoho.in/');
        Config::set('zoho_cpaas.api_token', 'Zoho-enczapikey   test-secret-token-xyz  ');

        Http::fake([
            'https://cpaas.zoho.in/v1.1/email' => Http::response(['request_id' => 'req-india-01'], 200),
        ]);

        $res = $svc->send([
            'to' => [['email' => 'info@techgoogly.com', 'name' => 'Tech Googly']],
            'subject' => 'Endpoint Normalization Test',
            'html_body' => '<p>Normalized</p>',
        ]);

        $this->assertTrue($res['accepted']);
        $this->assertSame('req-india-01', $res['request_id']);

        Http::assertSent(function ($request) {
            return $request->url() === 'https://cpaas.zoho.in/v1.1/email'
                && $request->hasHeader('Authorization', 'Zoho-enczapikey test-secret-token-xyz')
                && $request['from']['address'] === 'notifications@techgoogly.com';
        });
    }

    public function test_stray_external_zoho_requests_are_blocked_in_testing_environment(): void
    {
        $this->assertFalse(filter_var(env('ZOHO_CPAAS_ENABLED'), FILTER_VALIDATE_BOOLEAN));
        $this->assertSame('', (string) env('ZOHO_CPAAS_API_TOKEN'));

        $svc = app(ZohoCpaasEmailService::class);
        Config::set('zoho_cpaas.enabled', true);
        Config::set('zoho_cpaas.api_url', 'https://cpaas.zoho.in/v1.1/email');
        Config::set('zoho_cpaas.api_token', 'accidental-token');

        $res = $svc->send([
            'to' => [['email' => 'stray@example.test', 'name' => 'Stray']],
            'subject' => 'Should Be Blocked',
            'html_body' => '<p>Blocked</p>',
        ]);

        $this->assertFalse($res['accepted']);
        $this->assertStringContainsString('without a matching fake', (string) $res['error']);
        Http::assertNothingSent();
    }

    public function test_all_transactional_email_events_and_duplicate_send_protection(): void
    {
        Config::set('zoho_cpaas.enabled', true);
        Config::set('zoho_cpaas.api_url', 'https://cpaas.zoho.in');
        Config::set('zoho_cpaas.api_token', 'fake-token-all-events');
        Config::set('queue.default', 'sync');

        Http::fake([
            'https://cpaas.zoho.in/v1.1/email' => Http::response([
                'data' => [['code' => 'EM_104', 'message' => 'Email request received']],
                'request_id' => 'req-all-events',
            ], 201),
        ]);

        \App\Models\EmailEventRule::whereIn('event_key', [
            'customer_created',
            'admin_new_customer',
            'account_invitation',
            'admin_new_enquiry',
            'quotation_sent',
            'invoice_created',
            'password_setup_completed',
        ])->update(['is_enabled' => true]);

        $svc = app(TransactionalEmailService::class);
        $events = [
            'customer_created' => ['company_name' => 'Test Co', 'customer_code' => 'CUST-1'],
            'admin_new_customer' => ['company_name' => 'Test Co', 'customer_code' => 'CUST-1', 'contact_name' => 'Arjun'],
            'account_invitation' => ['role_label' => 'Client', 'expires_hours' => 48, 'cta_url' => 'https://techgoogly.test/portal/setup-password/abc'],
            'admin_new_enquiry' => ['lead_name' => 'Lead One'],
            'quotation_sent' => ['quote_number' => 'QTN-2026-0001'],
            'invoice_created' => ['invoice_number' => 'INV-2026-0001'],
            'password_setup_completed' => ['cta_url' => 'https://techgoogly.test/login'],
        ];

        foreach ($events as $key => $vars) {
            $log = $svc->queueEventEmail($key, "{$key}@example.test", 'Test Recipient', $vars, "evt-test:{$key}");
            $this->assertNotNull($log, "Event {$key} should create EmailLog");
            $this->assertSame('accepted', $log->fresh()->status, "Event {$key} should transition to accepted");

            // Duplicate-send guard: re-running SendZohoCpaasEmailJob on accepted log must be a no-op
            $attemptsBefore = $log->fresh()->attempts;
            (new SendZohoCpaasEmailJob($log->id))->handle(app(ZohoCpaasEmailService::class));
            $this->assertSame($attemptsBefore, $log->fresh()->attempts);
        }

        Http::assertSentCount(count($events));

        $admin = $this->makeUser('admin', 'comm-admin@techgoogly.test');
        $this->actingAs($admin)->get(route('admin.communications.index'))
            ->assertOk()
            ->assertSee('API Accepted')
            ->assertSee('Delivered')
            ->assertSee('Bounced');
    }
}
