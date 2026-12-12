<?php

namespace App\Services\Payments;

class WebhookSigner
{
    /**
     * Signature = hex(HMAC-SHA256("{timestamp}.{body}", secret_key)).
     */
    public function sign(string $body, int $timestamp, string $secretKey): string
    {
        return hash_hmac('sha256', $timestamp.'.'.$body, $secretKey);
    }

    public function signRequestBody(string $body, string $secretKey): string
    {
        return hash_hmac('sha256', $body, $secretKey);
    }
}
