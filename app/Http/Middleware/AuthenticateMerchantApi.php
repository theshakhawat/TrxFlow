<?php

namespace App\Http\Middleware;

use App\Models\Merchant;
use App\Services\Payments\WebhookSigner;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Merchant server-to-server auth: X-Api-Key identifies the merchant and
 * X-Signature = hex(HMAC-SHA256(raw request body, secret_key)) proves it.
 * GET requests sign the empty string.
 */
class AuthenticateMerchantApi
{
    public function __construct(private WebhookSigner $signer) {}

    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = (string) $request->header('X-Api-Key');
        $signature = (string) $request->header('X-Signature');

        $merchant = $apiKey === '' ? null : Merchant::with('plan')->where('api_key', $apiKey)->first();

        if ($merchant === null || $signature === '') {
            return response()->json(['message' => 'Invalid API credentials.'], Response::HTTP_UNAUTHORIZED);
        }

        $signedBody = $request->isMethod('GET') ? '' : $request->getContent();
        $expectedSignature = $this->signer->signRequestBody($signedBody, $merchant->secret_key);

        if (! hash_equals($expectedSignature, $signature)) {
            return response()->json(['message' => 'Invalid request signature.'], Response::HTTP_UNAUTHORIZED);
        }

        if ($merchant->status !== 'active') {
            return response()->json(['message' => 'Merchant account is not active.'], Response::HTTP_FORBIDDEN);
        }

        $request->attributes->set('merchant', $merchant);

        return $next($request);
    }
}
