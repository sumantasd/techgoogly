<?php

namespace Tests\Feature;

use App\Models\ChannelPartner;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\PartnerCommission;
use App\Models\PartnerPayout;
use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminPartnerCommissionTest extends TestCase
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
            'name' => ucfirst($roleSlug) . ' ' . $email,
            'email' => $email,
            'password' => Hash::make('Password!123'),
            'role' => $legacyRole,
            'status' => 'active',
            'is_active' => true,
        ]);
        $user->roles()->attach(Role::where('slug', $roleSlug)->firstOrFail()->id);
        return $user;
    }

    public function test_admin_commission_lifecycle_partial_full_payout_and_isolation(): void
    {
        $admin = $this->makeUser('admin', 'adm-com@techgoogly.test', 'admin');
        $accountant = $this->makeUser('accountant', 'acc-com@techgoogly.test', 'staff');
        $accountant->roles()->syncWithoutDetaching([Role::where('slug', 'staff')->firstOrFail()->id]);

        $userA = $this->makeUser('partner', 'prt-a-com@techgoogly.test', 'partner');
        $partnerA = ChannelPartner::create([
            'partner_code' => ChannelPartner::generateCode(),
            'user_id' => $userA->id,
            'company_name' => 'Alpha Agency',
            'contact_name' => 'Alpha',
            'email' => $userA->email,
            'status' => 'active',
            'commission_type' => 'percentage',
            'commission_rate' => 10,
        ]);

        $userB = $this->makeUser('partner', 'prt-b-com@techgoogly.test', 'partner');
        $partnerB = ChannelPartner::create([
            'partner_code' => ChannelPartner::generateCode(),
            'user_id' => $userB->id,
            'company_name' => 'Beta Agency',
            'contact_name' => 'Beta',
            'email' => $userB->email,
            'status' => 'active',
            'commission_type' => 'percentage',
            'commission_rate' => 15,
        ]);

        $cust = Customer::create([
            'customer_code' => Customer::generateCode(),
            'company_name' => 'Com Client',
            'contact_name' => 'Com Client',
            'email' => 'com-client@techgoogly.test',
            'status' => 'active',
        ]);
        $project = Project::create([
            'project_code' => Project::generateCode(),
            'customer_id' => $cust->id,
            'partner_id' => $partnerA->id,
            'title' => 'Portal Revamp',
            'status' => 'in_progress',
        ]);
        $invoice = Invoice::create([
            'invoice_number' => 'INV-COM-001',
            'title' => 'Portal Revamp Invoice',
            'customer_id' => $cust->id,
            'project_id' => $project->id,
            'invoice_date' => now()->toDateString(),
            'due_date' => now()->addDays(15)->toDateString(),
            'subtotal' => 10000,
            'grand_total' => 10000,
            'balance_due' => 0,
            'status' => 'paid',
            'currency' => 'INR',
        ]);

        // 1. Admin creates commission (10% of 10,000 = 1,000)
        $this->actingAs($admin)->post(route('admin.commissions.store'), [
            'partner_id' => $partnerA->id,
            'customer_id' => $cust->id,
            'project_id' => $project->id,
            'invoice_id' => $invoice->id,
            'commission_type' => 'percentage',
            'commission_rate' => 10,
            'base_amount' => 10000,
        ])->assertRedirect();

        $comA = PartnerCommission::where('partner_id', $partnerA->id)->firstOrFail();
        $this->assertEquals(1000.00, (float) $comA->commission_amount);
        $this->assertEquals(1000.00, (float) $comA->balance_amount);
        $this->assertSame('pending', $comA->status);

        // 2. Duplicate commission for same partner + invoice is prevented
        $this->actingAs($admin)->post(route('admin.commissions.store'), [
            'partner_id' => $partnerA->id,
            'invoice_id' => $invoice->id,
            'commission_type' => 'percentage',
            'commission_rate' => 10,
            'base_amount' => 10000,
        ])->assertSessionHasErrors('invoice_id');

        // 3. Rejection requires mandatory reason, and non-admin cannot approve/reject
        $this->actingAs($accountant)->post(route('admin.commissions.approve', $comA))->assertForbidden();
        $this->actingAs($admin)->post(route('admin.commissions.reject', $comA), ['rejection_reason' => ''])
            ->assertSessionHasErrors('rejection_reason');

        // Create second commission for Partner B and reject it
        $this->actingAs($admin)->post(route('admin.commissions.store'), [
            'partner_id' => $partnerB->id,
            'commission_type' => 'fixed',
            'commission_rate' => 500,
            'base_amount' => 0,
        ])->assertRedirect();
        $comB = PartnerCommission::where('partner_id', $partnerB->id)->firstOrFail();
        $this->actingAs($admin)->post(route('admin.commissions.reject', $comB), [
            'rejection_reason' => 'Invoice cancelled',
        ])->assertRedirect();
        $this->assertSame('rejected', $comB->fresh()->status);

        // 4. Admin approves comA
        $this->actingAs($admin)->post(route('admin.commissions.approve', $comA))->assertRedirect();
        $this->assertSame('approved', $comA->fresh()->status);

        // 5. Partial payout of 400 -> balance becomes 600, status remains approved
        $this->actingAs($admin)->post(route('admin.commissions.payouts.store'), [
            'partner_id' => $partnerA->id,
            'commission_ids' => [$comA->id],
            'amount' => 400,
            'payment_method' => 'bank_transfer',
            'payment_reference' => 'UTR-COM-1',
            'payout_date' => now()->toDateString(),
        ])->assertRedirect();

        $comA->refresh();
        $this->assertEquals(400.00, (float) $comA->paid_amount);
        $this->assertEquals(600.00, (float) $comA->balance_amount);
        $this->assertSame('approved', $comA->status);

        // 6. Duplicate payment reference prevented
        $this->actingAs($admin)->post(route('admin.commissions.payouts.store'), [
            'partner_id' => $partnerA->id,
            'commission_ids' => [$comA->id],
            'amount' => 100,
            'payment_method' => 'bank_transfer',
            'payment_reference' => 'UTR-COM-1',
            'payout_date' => now()->toDateString(),
        ])->assertSessionHasErrors('payment_reference');

        // 7. Full remaining payout of 600 -> balance becomes 0, status becomes paid
        $this->actingAs($admin)->post(route('admin.commissions.payouts.store'), [
            'partner_id' => $partnerA->id,
            'commission_ids' => [$comA->id],
            'amount' => 600,
            'payment_method' => 'upi',
            'payment_reference' => 'UPI-COM-2',
            'payout_date' => now()->toDateString(),
        ])->assertRedirect();

        $comA->refresh();
        $this->assertEquals(1000.00, (float) $comA->paid_amount);
        $this->assertEquals(0.00, (float) $comA->balance_amount);
        $this->assertSame('paid', $comA->status);

        $payout = PartnerPayout::where('payment_reference', 'UPI-COM-2')->firstOrFail();

        // 8. Partner A sees own commissions/payouts, never Partner B's
        $this->actingAs($userA)->get(route('partner.commissions.index'))
            ->assertOk()
            ->assertSee($comA->commission_code)
            ->assertSee($payout->payout_code)
            ->assertDontSee($comB->commission_code);

        // 9. Admin Commission UI pages return HTTP 200
        $this->actingAs($admin)->get(route('admin.commissions.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.commissions.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.commissions.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.commissions.show', $comA))->assertOk();
        $this->actingAs($admin)->get(route('admin.commissions.payouts'))->assertOk();
        $this->actingAs($admin)->get(route('admin.commissions.payouts.show', $payout))->assertOk();
    }
}
