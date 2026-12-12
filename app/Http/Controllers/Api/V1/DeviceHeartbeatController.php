<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeviceHeartbeatController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        /** @var Device $device */
        $device = $request->attributes->get('device');

        $validated = $request->validate([
            'battery_level' => ['nullable', 'integer', 'between:0,100'],
            'app_version' => ['nullable', 'string', 'max:20'],
        ]);

        $device->update([
            'last_seen_at' => now(),
            'battery_level' => $validated['battery_level'] ?? $device->battery_level,
            'app_version' => $validated['app_version'] ?? $device->app_version,
        ]);

        return response()->json([
            'status' => 'ok',
            'server_time' => now()->toIso8601String(),
        ]);
    }
}
