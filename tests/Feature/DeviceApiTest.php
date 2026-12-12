<?php

namespace Tests\Feature;

use App\Enums\ParseStatus;
use App\Models\Device;
use App\Models\Merchant;
use App\Models\PairingToken;
use App\Models\Plan;
use App\Models\SmsMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeviceApiTest extends TestCase
{
    use RefreshDatabase;

    private const DEVICE_TOKEN = 'tf_dev_test_token_1234567890';

    private const BKASH_SMS = 'You have received Tk 500.00 from 01712345678. Fee Tk 0.00. Balance Tk 1,500.00. TrxID BLA2K3M4N5 at 11/12/2026 10:30';

    public function test_a_valid_pairing_token_links_a_device_and_returns_a_device_token(): void
    {
        $merchant = Merchant::factory()->create();
        $pairingToken = PairingToken::issueFor($merchant);

        $response = $this->postJson('/api/v1/device/pair', [
            'pairing_token' => $pairingToken,
            'device_name' => 'Samsung A15',
            'app_version' => '1.0.0',
        ]);

        $response->assertCreated()->assertJsonPath('merchant_name', $merchant->name);

        $device = $merchant->devices()->sole();
        $this->assertSame(Device::hashToken($response->json('device_token')), $device->token_hash);
        $this->assertNotNull($merchant->pairingTokens()->sole()->used_at);
    }

    public function test_a_pairing_token_cannot_be_used_twice(): void
    {
        $pairingToken = PairingToken::issueFor(Merchant::factory()->create());
        $payload = ['pairing_token' => $pairingToken, 'device_name' => 'Phone'];

        $this->postJson('/api/v1/device/pair', $payload)->assertCreated();
        $this->postJson('/api/v1/device/pair', $payload)->assertUnprocessable()->assertJsonValidationErrors('pairing_token');
    }

    public function test_an_expired_pairing_token_is_rejected(): void
    {
        $pairingToken = PairingToken::issueFor(Merchant::factory()->create());
        $this->travel(config('trxflow.pairing_token_ttl_minutes') + 1)->minutes();

        $this->postJson('/api/v1/device/pair', ['pairing_token' => $pairingToken, 'device_name' => 'Phone'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('pairing_token');
    }

    public function test_pairing_respects_the_plan_device_limit(): void
    {
        $merchant = Merchant::factory()->for(Plan::factory()->state(['max_devices' => 1]))->create();
        Device::factory()->for($merchant)->create();

        $this->postJson('/api/v1/device/pair', ['pairing_token' => PairingToken::issueFor($merchant), 'device_name' => 'Phone'])
            ->assertUnprocessable();

        $this->assertSame(1, $merchant->devices()->count());
    }

    public function test_sms_upload_requires_a_valid_device_token(): void
    {
        $this->postJson('/api/v1/device/sms', ['sender' => 'bKash', 'message' => self::BKASH_SMS, 'received_at' => now()->toIso8601String()])
            ->assertUnauthorized();

        Device::factory()->withToken(self::DEVICE_TOKEN)->revoked()->create();

        $this->withToken(self::DEVICE_TOKEN)
            ->postJson('/api/v1/device/sms', ['sender' => 'bKash', 'message' => self::BKASH_SMS, 'received_at' => now()->toIso8601String()])
            ->assertUnauthorized();
    }

    public function test_a_payment_sms_is_parsed_and_stored_for_the_devices_merchant(): void
    {
        $device = Device::factory()->withToken(self::DEVICE_TOKEN)->create(['last_seen_at' => now()->subHour()]);

        $this->withToken(self::DEVICE_TOKEN)
            ->postJson('/api/v1/device/sms', ['sender' => 'bKash', 'message' => self::BKASH_SMS, 'received_at' => now()->toIso8601String()])
            ->assertCreated()
            ->assertJson(['parse_status' => 'parsed', 'trx_id' => 'BLA2K3M4N5', 'duplicate' => false]);

        $sms = SmsMessage::sole();
        $this->assertSame($device->merchant_id, $sms->merchant_id);
        $this->assertSame($device->id, $sms->device_id);
        $this->assertSame('500.00', $sms->amount);
        $this->assertSame('01712345678', $sms->customer_number);
        $this->assertFalse($sms->is_used);
        $this->assertTrue($device->fresh()->isOnline());
    }

    public function test_re_uploading_the_same_sms_is_idempotent(): void
    {
        Device::factory()->withToken(self::DEVICE_TOKEN)->create();
        $payload = ['sender' => 'bKash', 'message' => self::BKASH_SMS, 'received_at' => now()->toIso8601String()];

        $this->withToken(self::DEVICE_TOKEN)->postJson('/api/v1/device/sms', $payload)->assertCreated();
        $this->withToken(self::DEVICE_TOKEN)->postJson('/api/v1/device/sms', $payload)->assertOk()->assertJson(['duplicate' => true]);

        $this->assertSame(1, SmsMessage::count());
    }

    public function test_an_unparseable_sms_is_kept_for_manual_review(): void
    {
        Device::factory()->withToken(self::DEVICE_TOKEN)->create();

        $this->withToken(self::DEVICE_TOKEN)
            ->postJson('/api/v1/device/sms', ['sender' => 'bKash', 'message' => 'A brand new bKash format TrxID?', 'received_at' => now()->toIso8601String()])
            ->assertCreated()
            ->assertJson(['parse_status' => 'failed']);

        $this->assertSame(ParseStatus::Failed, SmsMessage::sole()->parse_status);
    }

    public function test_sms_from_non_payment_senders_is_rejected(): void
    {
        Device::factory()->withToken(self::DEVICE_TOKEN)->create();

        $this->withToken(self::DEVICE_TOKEN)
            ->postJson('/api/v1/device/sms', ['sender' => '+8801711111111', 'message' => 'private message', 'received_at' => now()->toIso8601String()])
            ->assertUnprocessable();

        $this->assertSame(0, SmsMessage::count());
    }

    public function test_heartbeat_marks_the_device_online(): void
    {
        $device = Device::factory()->withToken(self::DEVICE_TOKEN)->create(['last_seen_at' => now()->subHour()]);
        $this->assertFalse($device->isOnline());

        $this->withToken(self::DEVICE_TOKEN)
            ->postJson('/api/v1/device/heartbeat', ['battery_level' => 77, 'app_version' => '1.0.1'])
            ->assertOk();

        $device->refresh();
        $this->assertTrue($device->isOnline());
        $this->assertSame(77, $device->battery_level);
        $this->assertSame('1.0.1', $device->app_version);
    }
}
