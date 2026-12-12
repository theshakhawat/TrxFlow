<?php

namespace App\Http\Middleware;

use App\Models\Device;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateDevice
{
    public function handle(Request $request, Closure $next): Response
    {
        $plainToken = $request->bearerToken();

        $device = $plainToken === null ? null : Device::withoutGlobalScope('merchant')
            ->with('merchant')
            ->where('token_hash', Device::hashToken($plainToken))
            ->whereNull('revoked_at')
            ->first();

        if ($device === null || $device->merchant->status !== 'active') {
            return response()->json(['message' => 'Invalid or revoked device token.'], Response::HTTP_UNAUTHORIZED);
        }

        $request->attributes->set('device', $device);

        return $next($request);
    }
}
