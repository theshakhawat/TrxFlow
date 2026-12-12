<?php

namespace Tests\Feature;

use App\Enums\PaymentStatus;
use App\Models\Device;
use App\Models\Merchant;
use App\Models\Payment;
use App\Models\SmsMessage;
use App\Models\WebhookDelivery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CheckoutVerificationTest extends TestCase
{
    use RefreshDatabase;

    private Merchant $merchant;

    private int $webhookResponseStatus = 200;

    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
        Http::fake(['shop.test/*' => fn () => Http::response('ok', $this->webhookResponseStatus)]);
        $this->merchant = Merchant::factory()->create();
    }

    public function test_a_matching_trx_id_marks_the_payment_paid_and_sends_a_signed_webhook(): void
    {
        $payment = Payment::factory()->for($this->merchant)->create(['amount' => '500.00']);
        $sms = SmsMessage::factory()->for($this->merchant)->create(['trx_id' => 'BLA2K3M4N5', 'amount' => '500.00']);

        $this->post(route('checkout.verify', $payment->uuid), ['trx_id' => 'bla2k3m4n5'])
            ->assertRedirect($payment->fresh()->redirectUrlWithStatus());

        $payment->refresh();
        $this->assertSame(PaymentStatus::Paid, $payment->status);
        $this->assertSame($sms->id, $payment->sms_message_id);
        $this->assertTrue($sms->fresh()->is_used);

        Http::assertSent(function (Request $request) use ($payment): bool {
            $expected = hash_hmac('sha256', $request->header('X-TrxFlow-Timestamp')[0].'.'.$request->body(), $this->merchant->secret_key);

            return $request->url() === $payment->webhook_url
                && $request->header('X-TrxFlow-Signature')[0] === $expected
                && $request['order_id'] === $payment->order_id
                && $request['trx_id'] === 'BLA2K3M4N5';
        });
        $this->assertTrue(WebhookDelivery::sole()->wasSuccessful());
    }

    public function test_a_trx_id_can_only_settle_one_payment(): void
    {
        SmsMessage::factory()->for($this->merchant)->create(['trx_id' => 'BLA2K3M4N5', 'amount' => '500.00']);
        $firstPayment = Payment::factory()->for($this->merchant)->create();
        $secondPayment = Payment::factory()->for($this->merchant)->create();

        $this->post(route('checkout.verify', $firstPayment->uuid), ['trx_id' => 'BLA2K3M4N5']);
        $this->post(route('checkout.verify', $secondPayment->uuid), ['trx_id' => 'BLA2K3M4N5'])
            ->assertSessionHas('verification_result', 'already_used');

        $this->assertSame(PaymentStatus::Paid, $firstPayment->fresh()->status);
        $this->assertSame(PaymentStatus::Pending, $secondPayment->fresh()->status);
    }

    public function test_an_sms_from_another_merchant_cannot_settle_the_payment(): void
    {
        SmsMessage::factory()->create(['trx_id' => 'BLA2K3M4N5', 'amount' => '500.00']);
        $payment = Payment::factory()->for($this->merchant)->create();

        $this->post(route('checkout.verify', $payment->uuid), ['trx_id' => 'BLA2K3M4N5'])
            ->assertSessionHas('verification_result', 'not_found');

        $this->assertSame(PaymentStatus::Pending, $payment->fresh()->status);
    }

    public function test_an_underpaid_amount_is_rejected(): void
    {
        SmsMessage::factory()->for($this->merchant)->create(['trx_id' => 'BLA2K3M4N5', 'amount' => '499.99']);
        $payment = Payment::factory()->for($this->merchant)->create(['amount' => '500.00']);

        $this->post(route('checkout.verify', $payment->uuid), ['trx_id' => 'BLA2K3M4N5'])
            ->assertSessionHas('verification_result', 'amount_mismatch');

        $this->assertSame(PaymentStatus::Pending, $payment->fresh()->status);
        $this->assertSame(1, $payment->fresh()->failed_attempts);
    }

    public function test_an_sms_received_long_before_the_checkout_cannot_be_reused(): void
    {
        SmsMessage::factory()->for($this->merchant)->create(['trx_id' => 'BLA2K3M4N5', 'received_at' => now()->subDays(3)]);
        $payment = Payment::factory()->for($this->merchant)->create();

        $this->post(route('checkout.verify', $payment->uuid), ['trx_id' => 'BLA2K3M4N5']);

        $this->assertSame(PaymentStatus::Pending, $payment->fresh()->status);
    }

    public function test_an_expired_checkout_cannot_be_paid(): void
    {
        SmsMessage::factory()->for($this->merchant)->create(['trx_id' => 'BLA2K3M4N5']);
        $payment = Payment::factory()->for($this->merchant)->create(['expires_at' => now()->subMinute()]);

        $this->post(route('checkout.verify', $payment->uuid), ['trx_id' => 'BLA2K3M4N5'])
            ->assertSessionHas('verification_result', 'expired');

        $this->assertSame(PaymentStatus::Expired, $payment->fresh()->status);
    }

    public function test_verification_is_locked_after_too_many_failed_attempts(): void
    {
        $payment = Payment::factory()->for($this->merchant)->create(['failed_attempts' => config('trxflow.checkout_max_failed_attempts')]);
        SmsMessage::factory()->for($this->merchant)->create(['trx_id' => 'BLA2K3M4N5']);

        $this->post(route('checkout.verify', $payment->uuid), ['trx_id' => 'BLA2K3M4N5'])
            ->assertSessionHas('verification_result', 'too_many_attempts');

        $this->assertSame(PaymentStatus::Pending, $payment->fresh()->status);
    }

    public function test_a_payment_is_settled_automatically_when_the_sms_arrives_after_the_customer_submitted(): void
    {
        $payment = Payment::factory()->for($this->merchant)->create();
        Device::factory()->for($this->merchant)->withToken('tf_dev_token')->create();

        $this->post(route('checkout.verify', $payment->uuid), ['trx_id' => 'BLA2K3M4N5'])
            ->assertSessionHas('verification_result', 'not_found');

        $this->withToken('tf_dev_token')->postJson('/api/v1/device/sms', [
            'sender' => 'bKash',
            'message' => 'You have received Tk 500.00 from 01712345678. Fee Tk 0.00. Balance Tk 1,500.00. TrxID BLA2K3M4N5 at 11/12/2026 10:30',
            'received_at' => now()->toIso8601String(),
        ])->assertCreated();

        $this->assertSame(PaymentStatus::Paid, $payment->fresh()->status);
        $this->getJson(route('checkout.status', $payment->uuid))
            ->assertJson(['status' => 'paid', 'redirect_url' => $payment->fresh()->redirectUrlWithStatus()]);
    }

    public function test_failed_webhook_deliveries_are_logged(): void
    {
        $this->webhookResponseStatus = 500;
        SmsMessage::factory()->for($this->merchant)->create(['trx_id' => 'BLA2K3M4N5']);
        $payment = Payment::factory()->for($this->merchant)->create();

        $this->post(route('checkout.verify', $payment->uuid), ['trx_id' => 'BLA2K3M4N5']);

        $delivery = WebhookDelivery::sole();
        $this->assertFalse($delivery->wasSuccessful());
        $this->assertSame(500, $delivery->response_status);
        $this->assertSame(PaymentStatus::Paid, $payment->fresh()->status);
    }
}
