<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\Role;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LeadFormValidationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RbacSeeder::class);
    }

    private function adminUser(): User
    {
        $role = Role::where('slug', 'admin')->firstOrFail();
        $user = User::create([
            'name' => 'Lead Admin',
            'email' => 'lead-admin@techgoogly.test',
            'role' => $role->name,
            'status' => 'active',
            'is_active' => true,
            'password' => Hash::make('Secret123!'),
        ]);
        $user->roles()->sync([$role->id]);
        return $user;
    }

    public function test_lead_validation_rules_for_name_indian_mobile_and_optional_email(): void
    {
        $admin = $this->adminUser();

        // 1. Both empty
        $this->actingAs($admin)->post(route('admin.leads.store'), [])
            ->assertSessionHasErrors(['name', 'phone']);

        // 2. Empty name rejected
        $this->actingAs($admin)->post(route('admin.leads.store'), [
            'name' => '   ',
            'phone' => '9876543210',
        ])->assertSessionHasErrors(['name']);

        // 3. Empty mobile rejected
        $this->actingAs($admin)->post(route('admin.leads.store'), [
            'name' => 'Rajesh Sharma',
            'phone' => '',
        ])->assertSessionHasErrors(['phone']);

        // 4. Invalid mobile numbers & alphabetic characters rejected
        foreach (['12345', 'abcdefghij', '987654321a', '5123456789', '+19876543210'] as $badPhone) {
            $this->actingAs($admin)->post(route('admin.leads.store'), [
                'name' => 'Rajesh Sharma',
                'phone' => $badPhone,
            ])->assertSessionHasErrors(['phone']);
        }

        // 5. Invalid optional email rejected
        $this->actingAs($admin)->post(route('admin.leads.store'), [
            'name' => 'Rajesh Sharma',
            'phone' => '9876543210',
            'email' => 'not-an-email',
        ])->assertSessionHasErrors(['email']);

        // 6. Valid 10-digit mobile without email succeeds & trims spaces
        $this->actingAs($admin)->post(route('admin.leads.store'), [
            'name' => '  Rajesh Sharma  ',
            'phone' => '9876543210',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('leads', [
            'name' => 'Rajesh Sharma',
            'phone' => '9876543210',
            'email' => null,
        ]);

        // 7. Valid +91 mobile with optional email & service succeeds
        $this->actingAs($admin)->post(route('admin.leads.store'), [
            'name' => 'Anita Verma',
            'phone' => '+91 9876543211',
            'email' => 'anita@example.com',
            'company' => 'Verma Tech',
            'service_interest' => 'Custom Software Engineering',
            'message' => 'Need ERP consultation',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('leads', [
            'name' => 'Anita Verma',
            'phone' => '+91 9876543211',
            'email' => 'anita@example.com',
            'service_interest' => 'Custom Software Engineering',
        ]);
    }

    public function test_leads_dropdown_contains_exact_four_categories_and_twenty_services(): void
    {
        $admin = $this->adminUser();

        $res = $this->actingAs($admin)->get(route('admin.leads.index'))->assertOk();

        $expectedGroups = [
            'Development' => [
                'Website Development',
                'Mobile App Development',
                'Custom Software Engineering',
                'SaaS Platform Development',
                'API & Backend Development',
            ],
            'AI & Automation' => [
                'AI Development',
                'Autonomous AI Agents',
                'RAG & Knowledge Systems',
                'AI Chatbots',
                'Workflow Automation',
            ],
            'Business Systems' => [
                'CRM Development',
                'ERP Development',
                'Business Management Software',
                'Finance & Accounting Systems',
                'Inventory & POS Systems',
            ],
            'Design & Growth' => [
                'UI/UX Design',
                'Product Design',
                'Digital Marketing',
                'Technical SEO',
                'Brand & Growth Strategy',
            ],
        ];

        $html = $res->getContent();
        foreach ($expectedGroups as $cat => $items) {
            $this->assertStringContainsString('<optgroup label="' . e($cat) . '">', $html);
            foreach ($items as $srvName) {
                $this->assertStringContainsString('>' . e($srvName) . '</option>', $html);
            }
        }

        // Test saving without a selected service and updating existing lead status
        $this->actingAs($admin)->post(route('admin.leads.store'), [
            'name' => 'Priya Nair',
            'phone' => '9876543212',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $lead = Lead::where('phone', '9876543212')->firstOrFail();
        $this->assertNull($lead->service_interest);

        $this->actingAs($admin)->post(route('admin.leads.status', $lead), [
            'status' => 'Qualified',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertSame('Qualified', $lead->fresh()->status);

        // Test editing an existing lead's details & validation
        $this->actingAs($admin)->put(route('admin.leads.update', $lead), [
            'name' => '',
            'phone' => 'bad-phone',
        ])->assertSessionHasErrors(['name', 'phone']);

        $this->actingAs($admin)->put(route('admin.leads.update', $lead), [
            'name' => 'Priya Nair Updated',
            'phone' => '+919876543212',
            'email' => '',
            'company' => 'Nair Systems',
            'service_interest' => 'RAG & Knowledge Systems',
            'message' => 'Updated notes',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('leads', [
            'id' => $lead->id,
            'name' => 'Priya Nair Updated',
            'phone' => '+919876543212',
            'email' => null,
            'company' => 'Nair Systems',
            'service_interest' => 'RAG & Knowledge Systems',
            'message' => 'Updated notes',
            'status' => 'Qualified',
        ]);
    }
}
