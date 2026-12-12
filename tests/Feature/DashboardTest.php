<?php

namespace Tests\Feature;

use App\Enums\PaymentStatus;
use App\Models\Device;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\SmsMessage;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_merchant_with_api_credentials(): void
    {
        $plan = Plan::factory()->create();

        $this->post('/register', [
            'name' => 'Rahim',
            'business_name' => 'Rahim Store',
            'email' => 'rahim@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'plan_id' => $plan->id,
        ])->assertRedirect(route('dashboard'));

        $user = User::sole();
        $this->assertAuthenticatedAs($user);
        $this->assertTrue($user->isOwner());
        $this->assertSame('Rahim Store', $user->merchant->name);
        $this->assertStringStartsWith('tf_pk_', $user->merchant->api_key);
    }

    public function test_dashboard_pages_render_for_a_merchant(): void
    {
        $user = User::factory()->create();
        $payment = Payment::factory()->for($user->merchant)->create();

        foreach (['dashboard', 'wallets.index', 'devices.index', 'sms.index', 'payments.index', 'developers.keys', 'developers.webhooks'] as $route) {
            $this->actingAs($user)->get(route($route))->assertOk();
        }

        $this->actingAs($user)->get(route('payments.show', $payment))->assertOk();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_merchants_only_see_their_own_records(): void
    {
        $user = User::factory()->create();
        $otherPayment = Payment::factory()->create(['order_id' => 'OTHER-ORDER']);
        $ownPayment = Payment::factory()->for($user->merchant)->create(['order_id' => 'OWN-ORDER']);

        $this->actingAs($user)->get(route('payments.index'))->assertSee('OWN-ORDER')->assertDontSee('OTHER-ORDER');
        $this->actingAs($user)->get(route('payments.show', $otherPayment))->assertNotFound();
        $this->actingAs($user)->get(route('payments.show', $ownPayment))->assertOk();
    }

    public function test_a_merchant_cannot_modify_another_merchants_device_or_wallet(): void
    {
        $user = User::factory()->create();
        $otherDevice = Device::factory()->create();
        $otherWallet = Wallet::factory()->create();

        $this->actingAs($user)->delete(route('devices.destroy', $otherDevice))->assertNotFound();
        $this->actingAs($user)->delete(route('wallets.destroy', $otherWallet))->assertNotFound();

        $this->assertNull($otherDevice->fresh()->revoked_at);
        $this->assertNotNull($otherWallet->fresh());
    }

    public function test_a_wallet_is_added_to_the_logged_in_merchant(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('wallets.store'), ['gateway' => 'nagad', 'number' => '01812345678'])
            ->assertSessionHasNoErrors();

        $this->assertSame($user->merchant_id, Wallet::sole()->merchant_id);
    }

    public function test_generating_a_pairing_code_shows_a_qr_code(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->followingRedirects()->post(route('devices.pairing'))
            ->assertOk()
            ->assertSee('<svg', false)
            ->assertSee('tf_pair_');

        $this->assertSame(1, $user->merchant->pairingTokens()->count());
    }

    public function test_a_payment_can_be_approved_manually_with_an_sms(): void
    {
        Http::fake();
        $user = User::factory()->create();
        $payment = Payment::factory()->for($user->merchant)->create();
        $sms = SmsMessage::factory()->for($user->merchant)->create();

        $this->actingAs($user)->post(route('payments.approve', $payment), ['sms_message_id' => $sms->id])
            ->assertSessionHasNoErrors();

        $payment->refresh();
        $this->assertSame(PaymentStatus::Paid, $payment->status);
        $this->assertSame($user->id, $payment->approved_by);
        $this->assertTrue($sms->fresh()->is_used);
        Http::assertSentCount(1);
    }

    public function test_manual_approval_cannot_use_another_merchants_sms(): void
    {
        $user = User::factory()->create();
        $payment = Payment::factory()->for($user->merchant)->create();
        $foreignSms = SmsMessage::factory()->create();

        $this->actingAs($user)->post(route('payments.approve', $payment), ['sms_message_id' => $foreignSms->id])
            ->assertNotFound();

        $this->assertSame(PaymentStatus::Pending, $payment->fresh()->status);
        $this->assertFalse($foreignSms->fresh()->is_used);
    }

    public function test_only_owners_can_regenerate_the_secret_key(): void
    {
        $owner = User::factory()->create();
        $staff = User::factory()->staff()->for($owner->merchant)->create();
        $originalSecret = $owner->merchant->secret_key;

        $this->actingAs($staff)->post(route('developers.secret'))->assertForbidden();
        $this->assertSame($originalSecret, $owner->merchant->fresh()->secret_key);

        $this->actingAs($owner)->post(route('developers.secret'))->assertRedirect(route('developers.keys'));
        $this->assertNotSame($originalSecret, $owner->merchant->fresh()->secret_key);
    }
}
