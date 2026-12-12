<?php

namespace Tests\Feature;

use App\Models\Merchant;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class CheckoutApiTest extends TestCase
{
    use RefreshDatabase;

    private Merchant $merchant;

    protected function setUp(): void
    {
        parent::setUp();

        $this->merchant = Merchant::factory()->create();
        Wallet::factory()->for($this->merchant)->create();
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function createCheckout(array $payload, ?string $signature = null): TestResponse
    {
        $body = json_encode($payload);

        return $this->call('POST', '/api/v1/checkout/create', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_X_API_KEY' => $this->merchant->api_key,
            'HTTP_X_SIGNATURE' => $signature ?? hash_hmac('sha256', $body, $this->merchant->secret_key),
        ], $body);
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayload(): array
    {
        return [
            'amount' => 500,
            'order_id' => 'INV-1001',
            'webhook_url' => 'https://shop.test/webhook',
            'redirect_url' => 'https://shop.test/thanks',
        ];
    }

    public function test_a_signed_request_creates_a_hosted_checkout(): void
    {
        $response = $this->createCheckout($this->validPayload());

        $payment = $this->merchant->payments()->sole();
        $response->assertCreated()
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.amount', '500.00')
            ->assertJsonPath('data.checkout_url', route('checkout.show', $payment->uuid));

        $this->get($response->json('data.checkout_url'))
            ->assertOk()
            ->assertSee($this->merchant->wallets()->sole()->number);
    }

    public function test_requests_with_an_invalid_signature_are_rejected(): void
    {
        $this->createCheckout($this->validPayload(), signature: str_repeat('a', 64))->assertUnauthorized();

        $this->postJson('/api/v1/checkout/create', $this->validPayload())->assertUnauthorized();

        $this->assertSame(0, Payment::count());
    }

    public function test_reusing_an_order_id_returns_the_existing_checkout(): void
    {
        $first = $this->createCheckout($this->validPayload())->assertCreated();
        $second = $this->createCheckout($this->validPayload())->assertOk();

        $this->assertSame($first->json('data.payment_id'), $second->json('data.payment_id'));
        $this->assertSame(1, Payment::count());
    }

    public function test_checkout_creation_is_blocked_when_the_monthly_quota_is_used_up(): void
    {
        $this->merchant->update(['plan_id' => Plan::factory()->create(['monthly_trx_limit' => 1])->id]);
        Payment::factory()->for($this->merchant)->paid()->create();

        $this->createCheckout($this->validPayload())->assertStatus(402);
    }

    public function test_checkout_creation_requires_an_active_wallet(): void
    {
        $this->merchant->wallets()->update(['is_active' => false]);

        $this->createCheckout($this->validPayload())->assertUnprocessable();
    }

    public function test_https_urls_are_required_when_https_is_enforced(): void
    {
        config(['trxflow.enforce_https' => true]);

        $this->createCheckout($this->validPayload())->assertForbidden();
    }

    public function test_a_merchant_can_only_read_its_own_payments(): void
    {
        $ownPayment = Payment::factory()->for($this->merchant)->create();
        $otherPayment = Payment::factory()->create();

        $headers = ['X-Api-Key' => $this->merchant->api_key, 'X-Signature' => hash_hmac('sha256', '', $this->merchant->secret_key)];

        $this->getJson("/api/v1/checkout/{$ownPayment->uuid}", $headers)->assertOk()->assertJsonPath('data.order_id', $ownPayment->order_id);
        $this->getJson("/api/v1/checkout/{$otherPayment->uuid}", $headers)->assertNotFound();
    }
}
