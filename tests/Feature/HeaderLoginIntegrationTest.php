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

class HeaderLoginIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        Http::fake(['*' => Http::response(['message' => 'OK'], 200)]);
        $this->seed(RbacSeeder::class);
    }

    private function makeUser(string $roleSlug, string $email, string $legacyRole): User
    {
        $user = User::create([
            'name' => ucfirst($roleSlug) . ' User',
            'email' => $email,
            'password' => Hash::make('Password!123'),
            'role' => $legacyRole,
            'status' => 'active',
            'is_active' => true,
        ]);
        $user->roles()->attach(Role::where('slug', $roleSlug)->firstOrFail()->id);
        return $user;
    }

    public function test_public_header_links_to_login_and_never_exposes_admin_secret_path(): void
    {
        $adminLoginUrl = route('admin.login');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('aria-label="Sign In to Portal"', false)
            ->assertSee('href="' . route('login') . '"', false)
            ->assertDontSee($adminLoginUrl, false);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Sign in to your Customer, Staff or Partner account.');
    }

    public function test_customer_staff_and_partner_login_redirects_and_cross_role_isolation(): void
    {
        $customerUser = $this->makeUser('customer', 'hdr-cust@techgoogly.test', 'customer');
        Customer::create([
            'customer_code' => Customer::generateCode(),
            'user_id' => $customerUser->id,
            'company_name' => 'Header Client',
            'contact_name' => $customerUser->name,
            'email' => $customerUser->email,
            'phone' => '9876543210',
            'status' => 'active',
        ]);

        $partnerUser = $this->makeUser('partner', 'hdr-partner@techgoogly.test', 'partner');
        ChannelPartner::create([
            'partner_code' => ChannelPartner::generateCode(),
            'user_id' => $partnerUser->id,
            'company_name' => 'Header Partner',
            'contact_name' => $partnerUser->name,
            'email' => $partnerUser->email,
            'phone' => '9876543211',
            'status' => 'active',
        ]);

        $staffUser = $this->makeUser('staff', 'hdr-staff@techgoogly.test', 'staff');

        // 1. Customer login -> client.dashboard + authenticated header
        $this->post(route('login.attempt'), ['email' => $customerUser->email, 'password' => 'Password!123'])
            ->assertRedirect(route('client.dashboard'));
        $this->get(route('home'))->assertOk()->assertSee('href="' . route('client.dashboard') . '"', false);
        $this->get(route('partner.dashboard'))->assertForbidden();
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->post(route('logout'));

        // 2. Partner login -> partner.dashboard + authenticated header
        $this->post(route('login.attempt'), ['email' => $partnerUser->email, 'password' => 'Password!123'])
            ->assertRedirect(route('partner.dashboard'));
        $this->get(route('home'))->assertOk()->assertSee('href="' . route('partner.dashboard') . '"', false);
        $this->get(route('client.dashboard'))->assertForbidden();
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->post(route('logout'));

        // 3. Staff login -> admin.dashboard + authenticated header
        $this->post(route('login.attempt'), ['email' => $staffUser->email, 'password' => 'Password!123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->get(route('home'))->assertOk()->assertSee('href="' . route('admin.dashboard') . '"', false);
        $this->post(route('logout'));

        // 4. Invalid credentials rejected
        $this->post(route('login.attempt'), ['email' => $customerUser->email, 'password' => 'WrongPassword'])
            ->assertSessionHasErrors('email');

        // 5. Predictable /admin/login remains 404 while secret admin login route stays intact
        $this->get('/admin/login')->assertNotFound();
        $this->get(route('admin.login'))->assertOk();
    }
}
