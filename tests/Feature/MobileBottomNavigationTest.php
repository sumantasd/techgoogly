<?php

namespace Tests\Feature;

use App\Models\ChannelPartner;
use App\Models\Customer;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MobileBottomNavigationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        Http::fake(['*' => Http::response(['message' => 'OK'], 200)]);
        $this->seed(RbacSeeder::class);
    }

    private function makeUser(string $roleSlug, string $email): User
    {
        $user = User::create([
            'name' => ucfirst($roleSlug) . ' Tester',
            'email' => $email,
            'password' => Hash::make('Password!123'),
            'is_active' => true,
        ]);
        $user->roles()->attach(Role::where('slug', $roleSlug)->firstOrFail()->id);
        return $user;
    }

    public function test_admin_portal_renders_admin_mobile_bottom_nav_and_isolates_roles(): void
    {
        $admin = $this->makeUser('admin', 'mob-admin@techgoogly.test');

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Admin Mobile Navigation')
            ->assertSee('Dashboard')
            ->assertSee('Projects')
            ->assertSee('Tasks')
            ->assertSee('Finance')
            ->assertSee('More')
            ->assertDontSee('Partner Mobile Navigation')
            ->assertDontSee('Client Mobile Navigation');
    }

    public function test_customer_portal_renders_client_mobile_bottom_nav_and_blocks_other_portals(): void
    {
        $user = $this->makeUser('customer', 'mob-client@techgoogly.test');
        Customer::create([
            'customer_code' => Customer::generateCode(),
            'user_id' => $user->id,
            'company_name' => 'Mobile Client Co',
            'contact_name' => $user->name,
            'email' => $user->email,
            'phone' => '9876543210',
            'status' => 'active',
        ]);

        $this->actingAs($user)->get(route('client.dashboard'))
            ->assertOk()
            ->assertSee('Client Mobile Navigation')
            ->assertSee('Home')
            ->assertSee('Projects')
            ->assertSee('Invoices')
            ->assertSee('Support')
            ->assertSee('More')
            ->assertDontSee('Admin Mobile Navigation')
            ->assertDontSee('Partner Mobile Navigation');

        $this->actingAs($user)->get(route('partner.dashboard'))->assertStatus(403);
    }

    public function test_partner_portal_renders_partner_mobile_bottom_nav_and_blocks_other_portals(): void
    {
        $user = $this->makeUser('partner', 'mob-partner@techgoogly.test');
        ChannelPartner::create([
            'partner_code' => ChannelPartner::generateCode(),
            'user_id' => $user->id,
            'company_name' => 'Mobile Partner Co',
            'contact_name' => $user->name,
            'email' => $user->email,
            'phone' => '9876543211',
            'status' => 'active',
        ]);

        $this->actingAs($user)->get(route('partner.dashboard'))
            ->assertOk()
            ->assertSee('Partner Mobile Navigation')
            ->assertSee('Home')
            ->assertSee('Customers')
            ->assertSee('Services')
            ->assertSee('Commission')
            ->assertSee('More')
            ->assertSee('KYC')
            ->assertDontSee('Admin Mobile Navigation')
            ->assertDontSee('Client Mobile Navigation');

        $this->actingAs($user)->get(route('client.dashboard'))->assertStatus(403);
    }
}
