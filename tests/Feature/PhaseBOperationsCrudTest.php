<?php

namespace Tests\Feature;

use App\Models\ApiIntegration;
use App\Models\Contract;
use App\Models\Customer;
use App\Models\Domain;
use App\Models\HostingService;
use App\Models\MaintenanceContract;
use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhaseBOperationsCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RbacSeeder::class);
    }

    private function makeUser(string $roleSlug, string $email): User
    {
        $role = Role::where('slug', $roleSlug)->firstOrFail();
        $user = User::create([
            'name' => ucfirst($roleSlug) . ' User',
            'email' => $email,
            'role' => $role->name,
            'status' => 'active',
            'is_active' => true,
            'password' => Hash::make('Secret123!'),
        ]);
        $user->roles()->sync([$role->id]);
        return $user;
    }

    public function test_admin_can_crud_all_five_business_operations_modules(): void
    {
        Storage::fake('local');
        $admin = $this->makeUser('admin', 'ops-admin@techgoogly.test');
        $customer = Customer::create([
            'customer_code' => 'CUST-8001',
            'company_name' => 'Ops Client Ltd',
            'contact_name' => 'Amit Roy',
            'email' => 'amit@opsclient.test',
            'phone' => '+91 9830099887',
            'status' => 'active',
            'approval_status' => 'approved',
        ]);
        $project = Project::create([
            'project_code' => 'PRJ-8001',
            'customer_id' => $customer->id,
            'title' => 'Portal Modernization',
            'status' => 'active',
        ]);

        $this->actingAs($admin);

        // 1. Domains CRUD
        $this->post(route('admin.domains.store'), [
            'customer_id' => $customer->id,
            'project_id' => $project->id,
            'domain_name' => 'opsclient.in',
            'registrar' => 'GoDaddy',
            'expiry_date' => '2027-06-01',
            'billing_cycle' => 'yearly',
            'renewal_price' => 1499,
            'currency' => 'INR',
            'status' => 'active',
            'reminders_enabled' => '1',
        ])->assertRedirect();

        $domain = Domain::where('domain_name', 'opsclient.in')->firstOrFail();
        $this->get(route('admin.domains.index'))->assertOk()->assertSee('opsclient.in');
        $this->get(route('admin.domains.show', $domain))->assertOk();
        $this->put(route('admin.domains.update', $domain), [
            'customer_id' => $customer->id,
            'domain_name' => 'opsclient.in',
            'registrar' => 'Cloudflare',
            'expiry_date' => '2027-06-01',
            'billing_cycle' => 'yearly',
            'renewal_price' => 1299,
            'currency' => 'INR',
            'status' => 'active',
        ])->assertRedirect();
        $this->assertSame('Cloudflare', $domain->fresh()->registrar);

        // 2. Hosting CRUD
        $this->post(route('admin.hosting.store'), [
            'customer_id' => $customer->id,
            'project_id' => $project->id,
            'service_name' => 'AWS Mumbai VPS',
            'service_category' => 'vps',
            'provider' => 'AWS',
            'server_type' => 'vps',
            'server_ip' => '13.232.10.10',
            'billing_cycle' => 'monthly',
            'renewal_price' => 3500,
            'currency' => 'INR',
            'expiry_date' => '2027-01-31',
            'status' => 'active',
        ])->assertRedirect();

        $hosting = HostingService::where('service_name', 'AWS Mumbai VPS')->firstOrFail();
        $this->get(route('admin.hosting.show', $hosting))->assertOk()->assertSee('13.232.10.10');

        // 3. API Integrations CRUD + Encrypted Credentials
        $this->post(route('admin.integrations.store'), [
            'customer_id' => $customer->id,
            'integration_name' => 'MSG91 SMS',
            'service_category' => 'sms_gateway',
            'provider' => 'MSG91',
            'environment' => 'production',
            'api_key' => 'MSG91_KEY_ABCDEF9876',
            'billing_cycle' => 'monthly',
            'renewal_price' => 1000,
            'currency' => 'INR',
            'status' => 'active',
        ])->assertRedirect();

        $int = ApiIntegration::where('integration_name', 'MSG91 SMS')->firstOrFail();
        $this->assertSame('9876', $int->credential_hint);
        $this->assertSame('MSG91_KEY_ABCDEF9876', $int->encrypted_credentials['api_key']);
        $this->get(route('admin.integrations.show', $int))
            ->assertOk()
            ->assertSee('9876')
            ->assertDontSee('MSG91_KEY_ABCDEF9876');

        // Updating without new api_key preserves existing encrypted credentials
        $this->put(route('admin.integrations.update', $int), [
            'customer_id' => $customer->id,
            'integration_name' => 'MSG91 SMS Updated',
            'service_category' => 'sms_gateway',
            'environment' => 'production',
            'billing_cycle' => 'monthly',
            'renewal_price' => 1200,
            'currency' => 'INR',
            'status' => 'active',
        ])->assertRedirect();
        $this->assertSame('MSG91_KEY_ABCDEF9876', $int->fresh()->encrypted_credentials['api_key']);

        // 4. Maintenance & AMC CRUD
        $this->post(route('admin.amc.store'), [
            'customer_id' => $customer->id,
            'project_id' => $project->id,
            'title' => 'Monthly Portal Care',
            'sla_response_hours' => 12,
            'billing_cycle' => 'monthly',
            'contract_amount' => 2000,
            'currency' => 'INR',
            'start_date' => '2026-12-01',
            'status' => 'active',
        ])->assertRedirect();

        $amc = MaintenanceContract::where('title', 'Monthly Portal Care')->firstOrFail();
        $this->get(route('admin.amc.show', $amc))->assertOk()->assertSee($amc->contract_code);

        // 5. Contracts & Agreements + Private Upload & Download
        $file = UploadedFile::fake()->create('msa.pdf', 120, 'application/pdf');
        $this->post(route('admin.contracts.store'), [
            'customer_id' => $customer->id,
            'project_id' => $project->id,
            'title' => 'Master Services Agreement',
            'contract_type' => 'msa',
            'contract_value' => 120000,
            'currency' => 'INR',
            'status' => 'signed',
            'document' => $file,
        ])->assertRedirect();

        $ctr = Contract::where('title', 'Master Services Agreement')->firstOrFail();
        $this->assertNotNull($ctr->document_path);
        Storage::disk('local')->assertExists($ctr->document_path);
        $this->get(route('admin.contracts.download', $ctr))->assertOk();

        // Delete Domain
        $this->delete(route('admin.domains.destroy', $domain))->assertRedirect(route('admin.domains.index'));
        $this->assertSoftDeleted('domains', ['id' => $domain->id]);
    }

    public function test_rbac_and_customer_isolation_policies_are_enforced(): void
    {
        $custUser = $this->makeUser('customer', 'cust-iso@techgoogly.test');
        $otherCustUser = $this->makeUser('customer', 'other-iso@techgoogly.test');

        $c1 = Customer::create([
            'customer_code' => 'CUST-8101',
            'user_id' => $custUser->id,
            'company_name' => 'C1 Ltd',
            'contact_name' => 'C1',
            'email' => 'cust-iso@techgoogly.test',
            'status' => 'active',
            'approval_status' => 'approved',
        ]);
        $c2 = Customer::create([
            'customer_code' => 'CUST-8102',
            'user_id' => $otherCustUser->id,
            'company_name' => 'C2 Ltd',
            'contact_name' => 'C2',
            'email' => 'other-iso@techgoogly.test',
            'status' => 'active',
            'approval_status' => 'approved',
        ]);

        $domain1 = Domain::create([
            'customer_id' => $c1->id,
            'domain_name' => 'c1.test',
            'expiry_date' => '2027-01-01',
        ]);
        $integration1 = ApiIntegration::create([
            'customer_id' => $c1->id,
            'integration_name' => 'Private API',
            'encrypted_credentials' => ['api_key' => 'SECRET'],
        ]);

        // Customers cannot access Admin routes
        $this->actingAs($custUser)->get('/admin/domains')->assertForbidden();
        $this->actingAs($custUser)->get('/admin/integrations')->assertForbidden();

        // Policy isolation
        $this->assertTrue($custUser->can('view', $domain1));
        $this->assertFalse($otherCustUser->can('view', $domain1));
        $this->assertFalse($custUser->can('view', $integration1));
    }
}
