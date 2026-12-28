<?php

namespace Tests\Feature;

use App\Models\BusinessDocument;
use App\Models\ChannelPartner;
use App\Models\Customer;
use App\Models\Partner;
use App\Models\Role;
use App\Models\StaffProfile;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Phase3BusinessFoundationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RbacSeeder::class);
    }

    private function createAdmin(): User
    {
        $adminRole = Role::where('slug', 'admin')->firstOrFail();
        $user = User::create([
            'name' => 'Phase3 Admin',
            'email' => 'admin-p3@techgoogly.com',
            'role' => 'Admin',
            'status' => 'active',
            'is_active' => true,
            'password' => Hash::make('Secret123!'),
        ]);
        $user->roles()->sync([$adminRole->id]);
        return $user;
    }

    public function test_rbac_seeder_provides_configurable_enterprise_roles(): void
    {
        foreach (['super_admin', 'admin', 'manager', 'project_manager', 'developer', 'designer', 'marketing_executive', 'accountant', 'support_executive', 'staff', 'partner', 'customer'] as $slug) {
            $this->assertDatabaseHas('roles', ['slug' => $slug]);
        }
        $this->assertDatabaseHas('permissions', ['slug' => 'staff.view']);
        $this->assertDatabaseHas('permissions', ['slug' => 'staff.create']);
    }

    public function test_admin_can_manage_staff_profiles_and_roles(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post('/admin/staff', [
                'name' => 'Aarav Sen',
                'email' => 'aarav@techgoogly.com',
                'phone' => '9876543210',
                'role_slug' => 'developer',
                'department' => 'Engineering',
                'designation' => 'Senior Laravel Engineer',
                'joining_date' => '2026-01-15',
                'employment_status' => 'active',
                'responsibilities' => 'Backend APIs & Laravel architecture',
                'portal_password' => 'StaffPass!123',
                'portal_password_confirmation' => 'StaffPass!123',
                'send_invite' => false,
            ])
            ->assertRedirect();

        $staff = StaffProfile::firstOrFail();
        $this->assertSame('Engineering', $staff->department);
        $this->assertSame('active', $staff->employment_status);
        $this->assertTrue($staff->user->isStaff());
        $this->assertTrue($staff->user->hasRole('developer'));

        $this->actingAs($admin)->get('/admin/staff/' . $staff->id)->assertOk();
    }

    public function test_staff_permission_restrictions_and_idor_protection_on_private_documents(): void
    {
        Storage::fake('local');
        $admin = $this->createAdmin();

        // Developer role has projects.view & documents.view, NOT customers.view or staff.create
        $devRole = Role::where('slug', 'developer')->firstOrFail();
        $dev = User::create([
            'name' => 'Dev User',
            'email' => 'dev@techgoogly.com',
            'role' => 'Developer',
            'status' => 'active',
            'is_active' => true,
            'password' => Hash::make('Secret123!'),
        ]);
        $dev->roles()->sync([$devRole->id]);

        $customer = Customer::create([
            'customer_code' => 'CUST-9001',
            'company_name' => 'Acme Corp',
            'contact_name' => 'John Doe',
            'email' => 'john@acme.test',
            'status' => 'active',
            'lifecycle_stage' => 'onboarding',
            'approval_status' => 'approved',
        ]);

        // Admin uploads a private document for Acme Corp
        $this->actingAs($admin)
            ->post('/admin/business-documents', [
                'documentable_type' => 'customer',
                'documentable_id' => $customer->id,
                'title' => 'Master Service Agreement',
                'category' => 'agreement',
                'file' => UploadedFile::fake()->create('msa.pdf', 120, 'application/pdf'),
            ])
            ->assertRedirect();

        $doc = BusinessDocument::firstOrFail();

        // Admin can download it
        $this->actingAs($admin)->get('/admin/business-documents/' . $doc->id . '/download')->assertOk();

        // Developer without customers.view cannot view customer or download customer's private document (IDOR blocked)
        $this->actingAs($dev)->get('/admin/customers/' . $customer->id)->assertForbidden();
        $this->actingAs($dev)->get('/admin/business-documents/' . $doc->id . '/download')->assertForbidden();
        $this->actingAs($dev)->get('/admin/staff/create')->assertForbidden();
    }

    public function test_partner_verification_commission_config_and_public_cms_isolation(): void
    {
        $admin = $this->createAdmin();

        // Public CMS partner remains untouched
        Partner::create([
            'name' => 'AWS',
            'slug' => 'aws',
            'category' => 'official',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $partner = ChannelPartner::create([
            'partner_code' => 'PRT-9001',
            'company_name' => 'Growth Channel LLP',
            'contact_name' => 'Riya Verma',
            'email' => 'riya@growthchannel.test',
            'status' => 'active',
            'verification_status' => 'pending',
            'commission_type' => 'percentage',
            'commission_rate' => 12.50,
        ]);

        $this->actingAs($admin)->post('/admin/partners/' . $partner->id . '/verify')->assertRedirect();

        $partner->refresh();
        $this->assertSame('verified', $partner->verification_status);
        $this->assertNotNull($partner->referral_code);
        $this->assertSame(1, Partner::count());
        $this->assertSame(1, ChannelPartner::count());
    }

    public function test_business_dashboard_displays_real_database_metrics(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Total Customers')
            ->assertSee('Active Customers')
            ->assertSee('Total Partners')
            ->assertSee('Total Staff')
            ->assertSee('Pending Approvals');
    }
}
