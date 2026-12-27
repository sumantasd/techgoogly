<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\CustomerKycDocument;
use App\Models\CustomerKycProfile;
use App\Models\EmailLog;
use App\Models\Role;
use App\Models\SupportTicket;
use App\Models\SupportTicketAttachment;
use App\Models\SupportTicketMessage;
use App\Models\User;
use Database\Seeders\EmailSystemSeeder;
use Database\Seeders\KycAndSupportSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KycAndSupportTicketTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        Http::fake(['*' => Http::response(['message' => 'OK'], 200)]);
        $this->seed(RbacSeeder::class);
        $this->seed(EmailSystemSeeder::class);
        $this->seed(KycAndSupportSeeder::class);
    }

    private function makeAdmin(string $email = 'admin-kyc@techgoogly.test'): User
    {
        $user = User::create([
            'name' => 'Test Admin',
            'email' => $email,
            'password' => Hash::make('Password!123'),
            'is_active' => true,
        ]);
        $user->roles()->attach(Role::where('slug', 'admin')->firstOrFail()->id);
        return $user;
    }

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

    public function test_customer_can_submit_kyc_with_private_document_and_masked_pan(): void
    {
        Storage::fake('local');
        [$userA, $custA] = $this->makeCustomer('client-a@techgoogly.test');
        [$userB] = $this->makeCustomer('client-b@techgoogly.test');

        $this->actingAs($userA)->post(route('client.kyc.save'), [
            'action' => 'submit',
            'kyc_type' => 'individual',
            'full_legal_name' => 'Aarav Sharma',
            'contact_email' => 'client-a@techgoogly.test',
            'mobile_number' => '9876543210',
            'identity_proof_type' => 'pan_card',
            'pan_number' => 'ABCDE1234F',
            'residential_address' => '12 MG Road, Kolkata',
            'documents' => [
                'pan_document' => UploadedFile::fake()->create('pan.pdf', 120, 'application/pdf'),
            ],
        ])->assertRedirect();

        $profile = CustomerKycProfile::where('customer_id', $custA->id)->firstOrFail();
        $this->assertSame('submitted', $profile->status);
        $this->assertSame('AB******4F', $profile->pan_masked);
        $this->assertSame('ABCDE1234F', $profile->pan_number);
        $this->assertArrayNotHasKey('pan_number', $profile->toArray());

        $doc = CustomerKycDocument::where('kyc_profile_id', $profile->id)->firstOrFail();
        Storage::disk('local')->assertExists($doc->file_path);

        // Customer A can download; Customer B is forbidden (403)
        $this->actingAs($userA)->get(route('client.kyc.documents.download', $doc))->assertOk();
        $this->actingAs($userB)->get(route('client.kyc.documents.download', $doc))->assertForbidden();

        // Raw PAN is never exposed on Customer KYC page
        $this->actingAs($userA)->get(route('client.kyc.index'))
            ->assertOk()
            ->assertSee('AB******4F')
            ->assertDontSee('ABCDE1234F');
    }

    public function test_admin_kyc_review_lifecycle_hides_internal_notes_and_triggers_reverification(): void
    {
        Storage::fake('local');
        $admin = $this->makeAdmin();
        [$userA, $custA] = $this->makeCustomer('kyc-flow@techgoogly.test');

        $this->actingAs($userA)->post(route('client.kyc.save'), [
            'action' => 'submit',
            'kyc_type' => 'business',
            'business_name' => 'TechFlow Pvt Ltd',
            'gstin' => '19ABCDE1234F1Z5',
            'registered_office_address' => 'Salt Lake Sector V, Kolkata',
        ])->assertRedirect();

        $profile = CustomerKycProfile::where('customer_id', $custA->id)->firstOrFail();

        // Reject without reason fails validation
        $this->actingAs($admin)->post(route('admin.kyc.review', $profile), [
            'action' => 'reject',
            'rejection_reason' => '',
        ])->assertSessionHasErrors('rejection_reason');

        // Request more info + internal notes
        $this->actingAs($admin)->post(route('admin.kyc.review', $profile), [
            'action' => 'request_info',
            'info_request_message' => 'Please upload GST certificate.',
            'internal_notes' => 'SECRET_ADMIN_COMPLIANCE_FLAG',
        ])->assertRedirect();

        $profile->refresh();
        $this->assertSame('more_info_required', $profile->status);

        // Customer sees info request message, NEVER internal_notes
        $this->actingAs($userA)->get(route('client.kyc.index'))
            ->assertOk()
            ->assertSee('Please upload GST certificate.')
            ->assertDontSee('SECRET_ADMIN_COMPLIANCE_FLAG');

        // Admin verifies
        $this->actingAs($admin)->post(route('admin.kyc.review', $profile), [
            'action' => 'verify',
            'review_notes' => 'All documents verified.',
        ])->assertRedirect();

        $this->assertSame('verified', $profile->fresh()->status);

        // Material edit by customer triggers re-verification
        $this->actingAs($userA)->post(route('client.kyc.save'), [
            'action' => 'submit',
            'kyc_type' => 'business',
            'business_name' => 'TechFlow Global Pvt Ltd',
            'gstin' => '19ABCDE1234F1Z5',
            'registered_office_address' => 'Salt Lake Sector V, Kolkata',
        ])->assertRedirect();

        $this->assertSame('submitted', $profile->fresh()->status);
    }

    public function test_support_ticket_full_lifecycle_and_internal_note_isolation(): void
    {
        Storage::fake('local');
        $admin = $this->makeAdmin();
        [$userA, $custA] = $this->makeCustomer('ticket-a@techgoogly.test');
        [$userB] = $this->makeCustomer('ticket-b@techgoogly.test');

        // Customer A creates ticket
        $this->actingAs($userA)->post(route('client.tickets.store'), [
            'subject' => 'SSL Certificate Renewal Error',
            'category' => 'domain_hosting',
            'priority' => 'high',
            'description' => 'HTTPS shows expired cert on portal.',
            'attachments' => [UploadedFile::fake()->create('error.png', 80, 'image/png')],
        ])->assertRedirect();

        $ticket = SupportTicket::where('customer_id', $custA->id)->firstOrFail();
        $this->assertMatchesRegularExpression('/^TG-TKT-\d{4}-\d{5}$/', $ticket->ticket_number);
        $this->assertSame('open', $ticket->status);

        // Admin assigns ticket
        $this->actingAs($admin)->post(route('admin.tickets.assign', $ticket), [
            'assigned_to_user_id' => $admin->id,
        ])->assertRedirect();
        $this->assertSame('assigned', $ticket->fresh()->status);

        // Admin posts internal note with attachment
        $this->actingAs($admin)->post(route('admin.tickets.reply', $ticket), [
            'message' => 'INTERNAL_ONLY_ESCALATION_NOTE',
            'is_internal_note' => 1,
            'attachments' => [UploadedFile::fake()->create('internal-trace.txt', 10, 'text/plain')],
        ])->assertRedirect();

        $internalAtt = SupportTicketAttachment::where('ticket_id', $ticket->id)->where('is_internal', true)->firstOrFail();

        // Customer A cannot see internal note or download internal attachment
        $this->actingAs($userA)->get(route('client.tickets.show', $ticket))
            ->assertOk()
            ->assertSee('SSL Certificate Renewal Error')
            ->assertDontSee('INTERNAL_ONLY_ESCALATION_NOTE');
        $this->actingAs($userA)->get(route('client.tickets.attachments.download', $internalAtt))->assertForbidden();

        // Customer B cannot view Customer A's ticket
        $this->actingAs($userB)->get(route('client.tickets.show', $ticket))->assertForbidden();

        // Admin posts public reply
        $this->actingAs($admin)->post(route('admin.tickets.reply', $ticket), [
            'message' => 'We have renewed your SSL certificate.',
            'is_internal_note' => 0,
        ])->assertRedirect();

        $ticket->refresh();
        $this->assertNotNull($ticket->first_response_at);
        $this->assertSame('in_progress', $ticket->status);

        // Admin closes ticket; Customer A reopens it
        $this->actingAs($admin)->post(route('admin.tickets.status', $ticket), [
            'status' => 'closed',
        ])->assertRedirect();
        $this->assertSame('closed', $ticket->fresh()->status);

        $this->actingAs($userA)->post(route('client.tickets.reopen', $ticket))->assertRedirect();
        $this->assertSame('open', $ticket->fresh()->status);

        // Email logs queued (never sent live)
        $this->assertGreaterThanOrEqual(2, EmailLog::count());

        // Verify all UI pages render HTTP 200
        $this->actingAs($userA)->get(route('client.tickets.index'))->assertOk()->assertSee($ticket->ticket_number);
        $this->actingAs($userA)->get(route('client.tickets.create'))->assertOk()->assertSee('Create Support Ticket');
        $this->actingAs($admin)->get(route('admin.kyc.dashboard'))->assertOk()->assertSee('KYC Management Dashboard');
        $this->actingAs($admin)->get(route('admin.kyc.index'))->assertOk()->assertSee('Customer KYC Management');
        $this->actingAs($admin)->get(route('admin.tickets.dashboard'))->assertOk()->assertSee('Support Management Dashboard');
        $this->actingAs($admin)->get(route('admin.tickets.index'))->assertOk()->assertSee($ticket->ticket_number);
        $this->actingAs($admin)->get(route('admin.tickets.show', $ticket))->assertOk()->assertSee('INTERNAL_ONLY_ESCALATION_NOTE');
    }
}
