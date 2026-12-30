<?php

namespace Tests\Feature;

use App\Models\PaymentGatewayConfig;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PhaseDPaymentGatewaySeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Encryption\Encrypter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PaymentGatewaySettingsDecryptionResilienceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RbacSeeder::class);
        $this->seed(PhaseDPaymentGatewaySeeder::class);

        $adminRole = Role::where('slug', 'admin')->firstOrFail();
        $this->admin = User::factory()->create(['is_active' => true]);
        $this->admin->roles()->sync([$adminRole->id]);
    }

    public function test_valid_encrypted_gateway_settings_render_masked_without_exposing_secrets(): void
    {
        $rzp = PaymentGatewayConfig::where('gateway_code', 'razorpay')->firstOrFail();
        $rzp->update([
            'is_active' => true,
            'is_enabled' => true,
            'mode' => 'test',
            'credentials' => ['key_id' => 'rzp_test_12345678', 'key_secret' => 'super_secret_rzp_key'],
            'webhook_secret' => 'whsec_valid_999',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.payment-gateway.settings'))
            ->assertOk()
            ->assertSee(PaymentGatewayConfig::maskValue('rzp_test_12345678'))
            ->assertDontSee('super_secret_rzp_key')
            ->assertDontSee('whsec_valid_999');
    }

    public function test_undecryptable_gateway_row_does_not_crash_settings_page_and_is_not_overwritten_when_saving_other_gateway(): void
    {
        $rzp = PaymentGatewayConfig::where('gateway_code', 'razorpay')->firstOrFail();
        $rzp->update([
            'is_active' => true,
            'is_enabled' => true,
            'mode' => 'test',
            'credentials' => ['key_id' => 'rzp_test_keep_me', 'key_secret' => 'rzp_secret_keep_me'],
            'webhook_secret' => 'whsec_keep_me',
        ]);

        // Encrypt PhonePe using a different key to simulate production APP_KEY mismatch
        $otherEncrypter = new Encrypter(random_bytes(32), 'AES-256-CBC');
        $foreignCreds = $otherEncrypter->encryptString(json_encode(['merchant_id' => 'OLD_M', 'salt_key' => 'OLD_S']));
        $foreignWebhook = $otherEncrypter->encryptString('old_wh_secret');

        DB::table('payment_gateway_configs')
            ->where('gateway_code', 'phonepe')
            ->update([
                'credentials' => $foreignCreds,
                'webhook_secret' => $foreignWebhook,
            ]);

        // 1. Settings page renders HTTP 200 and identifies PhonePe as requiring re-entry
        $this->actingAs($this->admin)
            ->get(route('admin.payment-gateway.settings'))
            ->assertOk()
            ->assertSee('PhonePe: Stored API credentials and webhook secret could not be decrypted')
            ->assertSee('Re-entry required')
            ->assertSee(PaymentGatewayConfig::maskValue('rzp_test_keep_me'));

        // 2. Testing PhonePe returns clean error instead of 500
        $phonepe = PaymentGatewayConfig::where('gateway_code', 'phonepe')->firstOrFail();
        $this->actingAs($this->admin)
            ->post(route('admin.payment-gateway.settings.test', $phonepe))
            ->assertRedirect()
            ->assertSessionHas('error');

        // 3. Updating Razorpay does NOT overwrite PhonePe's undecryptable raw values or Razorpay's key_secret
        $this->actingAs($this->admin)
            ->post(route('admin.payment-gateway.settings.update'), [
                'active_gateway' => 'razorpay',
                'online_payments_enabled' => '1',
                'gateways' => [
                    'razorpay' => [
                        'mode' => 'test',
                        'credentials' => ['key_id' => 'rzp_test_updated1', 'key_secret' => ''],
                        'webhook_secret' => '',
                    ],
                    'phonepe' => [
                        'mode' => 'test',
                        'credentials' => ['merchant_id' => '', 'salt_key' => '', 'salt_index' => ''],
                        'webhook_secret' => '',
                    ],
                ],
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $rzpFresh = $rzp->fresh();
        $this->assertSame('rzp_test_updated1', $rzpFresh->credentials['key_id']);
        $this->assertSame('rzp_secret_keep_me', $rzpFresh->credentials['key_secret']);
        $this->assertSame('whsec_keep_me', $rzpFresh->webhook_secret);

        $rawPhonePe = DB::table('payment_gateway_configs')->where('gateway_code', 'phonepe')->first();
        $this->assertSame($foreignCreds, $rawPhonePe->credentials);
        $this->assertSame($foreignWebhook, $rawPhonePe->webhook_secret);

        // 3b. Partial re-entry on undecryptable PhonePe (merchant_id only, missing salt_key) is rejected and preserves raw payload
        $this->actingAs($this->admin)
            ->post(route('admin.payment-gateway.settings.update'), [
                'active_gateway' => 'razorpay',
                'online_payments_enabled' => '1',
                'gateways' => [
                    'razorpay' => ['mode' => 'test'],
                    'phonepe' => [
                        'mode' => 'test',
                        'credentials' => ['merchant_id' => 'ONLY_MERCHANT', 'salt_key' => ''],
                    ],
                ],
            ])
            ->assertSessionHasErrors('gateways.phonepe.credentials');

        $rawPhonePeAfterPartial = DB::table('payment_gateway_configs')->where('gateway_code', 'phonepe')->first();
        $this->assertSame($foreignCreds, $rawPhonePeAfterPartial->credentials);
        $this->assertSame($foreignWebhook, $rawPhonePeAfterPartial->webhook_secret);

        // 4. Re-entering complete PhonePe credentials replaces only PhonePe cleanly and preserves Razorpay
        $this->actingAs($this->admin)
            ->post(route('admin.payment-gateway.settings.update'), [
                'active_gateway' => 'razorpay',
                'online_payments_enabled' => '1',
                'gateways' => [
                    'razorpay' => ['mode' => 'test'],
                    'phonepe' => [
                        'mode' => 'test',
                        'credentials' => ['merchant_id' => 'M_NEW_1234', 'salt_key' => 'S_NEW_5678', 'salt_index' => '1'],
                        'webhook_secret' => 'whsec_phonepe_new',
                    ],
                ],
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $phonepeFresh = $phonepe->fresh();
        $this->assertFalse($phonepeFresh->hasUndecryptableCredentials());
        $this->assertFalse($phonepeFresh->hasUndecryptableWebhookSecret());
        $this->assertSame('M_NEW_1234', $phonepeFresh->credentials['merchant_id']);
        $this->assertSame('whsec_phonepe_new', $phonepeFresh->webhook_secret);
        $this->assertSame('rzp_test_updated1', $rzp->fresh()->credentials['key_id']);
    }
}
