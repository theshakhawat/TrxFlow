<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\PairingToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class DevicePairingController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pairing_token' => ['required', 'string', 'max:100'],
            'device_name' => ['required', 'string', 'max:100'],
            'app_version' => ['nullable', 'string', 'max:20'],
        ]);

        $plainDeviceToken = Device::generatePlainToken();

        $device = DB::transaction(function () use ($validated, $plainDeviceToken): Device {
            $pairingToken = PairingToken::withoutGlobalScope('merchant')
                ->with('merchant.plan')
                ->where('token_hash', hash('sha256', $validated['pairing_token']))
                ->lockForUpdate()
                ->first();

            if ($pairingToken === null || ! $pairingToken->isUsable()) {
                throw ValidationException::withMessages(['pairing_token' => 'Pairing code is invalid or expired. Generate a new QR code from the dashboard.']);
            }

            if (! $pairingToken->merchant->canPairAnotherDevice()) {
                throw ValidationException::withMessages(['pairing_token' => 'Your plan\'s device limit has been reached.']);
            }

            $pairingToken->update(['used_at' => now()]);

            return $pairingToken->merchant->devices()->create([
                'name' => $validated['device_name'],
                'app_version' => $validated['app_version'] ?? null,
                'token_hash' => Device::hashToken($plainDeviceToken),
                'paired_at' => now(),
                'last_seen_at' => now(),
            ]);
        });

        return response()->json([
            'device_id' => $device->getKey(),
            'device_token' => $plainDeviceToken,
            'merchant_name' => $device->merchant->name,
            'allowed_senders' => config('trxflow.allowed_senders'),
            'heartbeat_interval_seconds' => 60,
        ], Response::HTTP_CREATED);
    }
}
