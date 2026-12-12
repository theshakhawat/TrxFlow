<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreateCheckoutRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Merchant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class CheckoutController extends Controller
{
    public function store(CreateCheckoutRequest $request): JsonResponse
    {
        /** @var Merchant $merchant */
        $merchant = $request->attributes->get('merchant');

        $existingPayment = $merchant->payments()->where('order_id', $request->validated('order_id'))->first();

        if ($existingPayment !== null) {
            return (new PaymentResource($existingPayment))->response()->setStatusCode(Response::HTTP_OK);
        }

        if ($merchant->hasReachedMonthlyQuota()) {
            return response()->json([
                'message' => 'Monthly transaction quota reached. Upgrade your TrxFlow plan.',
            ], Response::HTTP_PAYMENT_REQUIRED);
        }

        if (! $merchant->wallets()->where('is_active', true)->exists()) {
            return response()->json([
                'message' => 'Add at least one active wallet number in the TrxFlow dashboard.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $payment = $merchant->payments()->create([
            ...$request->safe()->only(['order_id', 'amount', 'webhook_url', 'redirect_url', 'metadata']),
            'uuid' => (string) Str::uuid(),
            'status' => PaymentStatus::Pending,
            'expires_at' => now()->addMinutes(config('trxflow.checkout_ttl_minutes')),
        ]);

        return (new PaymentResource($payment))->response()->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Request $request, string $paymentId): PaymentResource
    {
        /** @var Merchant $merchant */
        $merchant = $request->attributes->get('merchant');

        return new PaymentResource($merchant->payments()->where('uuid', $paymentId)->firstOrFail());
    }
}
