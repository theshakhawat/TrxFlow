<?php

namespace App\Jobs;

use App\Models\Payment;
use App\Models\WebhookDelivery;
use App\Services\Payments\WebhookSigner;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SendPaymentWebhook implements ShouldQueue
{
    use Queueable;

    public int $tries;

    public function __construct(public Payment $payment)
    {
        $this->tries = count(config('trxflow.webhook_backoff_seconds')) + 1;
    }

    public function handle(WebhookSigner $signer): void
    {
        $payment = Payment::withoutGlobalScope('merchant')
            ->with(['merchant', 'smsMessage'])
            ->findOrFail($this->payment->getKey());

        $payload = [
            'event' => 'payment.completed',
            'payment_id' => $payment->uuid,
            'order_id' => $payment->order_id,
            'amount' => $payment->amount,
            'currency' => $payment->currency,
            'status' => $payment->status->value,
            'trx_id' => $payment->submitted_trx_id,
            'gateway' => $payment->smsMessage?->gateway?->value,
            'customer_number' => $payment->smsMessage?->customer_number,
            'manually_approved' => $payment->approved_by !== null,
            'paid_at' => $payment->paid_at?->toIso8601String(),
            'metadata' => $payment->metadata,
        ];

        $body = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        $timestamp = now()->timestamp;
        $signature = $signer->sign($body, $timestamp, $payment->merchant->secret_key);

        $delivery = WebhookDelivery::withoutGlobalScope('merchant')->create([
            'merchant_id' => $payment->merchant_id,
            'payment_id' => $payment->getKey(),
            'event' => $payload['event'],
            'url' => $payment->webhook_url,
            'payload' => $payload,
            'signature' => $signature,
            'attempt' => $this->attempts(),
        ]);

        try {
            $response = Http::timeout(config('trxflow.webhook_timeout_seconds'))
                ->withHeaders([
                    'User-Agent' => 'TrxFlow-Webhook/1.0',
                    'X-TrxFlow-Event' => $payload['event'],
                    'X-TrxFlow-Timestamp' => (string) $timestamp,
                    'X-TrxFlow-Signature' => $signature,
                    'X-TrxFlow-Delivery' => (string) $delivery->getKey(),
                ])
                ->withBody($body, 'application/json')
                ->post($payment->webhook_url);

            $delivery->update([
                'response_status' => $response->status(),
                'response_body' => Str::limit($response->body(), 2000),
                'delivered_at' => $response->successful() ? now() : null,
            ]);

            if ($response->successful()) {
                return;
            }
        } catch (ConnectionException $exception) {
            $delivery->update(['error' => Str::limit($exception->getMessage(), 250)]);
        }

        $this->retryLater();
    }

    private function retryLater(): void
    {
        $backoff = config('trxflow.webhook_backoff_seconds');

        if ($this->attempts() > count($backoff)) {
            return;
        }

        $this->release($backoff[$this->attempts() - 1]);
    }
}
