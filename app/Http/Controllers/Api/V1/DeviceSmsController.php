<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Services\Sms\SmsIngestionService;
use App\Services\Sms\SmsParserManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;

class DeviceSmsController extends Controller
{
    public function __invoke(Request $request, SmsParserManager $parsers, SmsIngestionService $ingestion): JsonResponse
    {
        /** @var Device $device */
        $device = $request->attributes->get('device');

        $validated = $request->validate([
            'sender' => ['required', 'string', 'max:50'],
            'message' => ['required', 'string', 'max:2000'],
            'received_at' => ['required', 'date'],
        ]);

        $device->update(['last_seen_at' => now()]);

        if (! $parsers->isAllowedSender($validated['sender'])) {
            return response()->json(['message' => 'Sender is not a supported payment provider.'], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $result = $ingestion->ingest(
            $device,
            $validated['sender'],
            $validated['message'],
            Carbon::parse($validated['received_at']),
        );

        return response()->json([
            'id' => $result['sms']->getKey(),
            'parse_status' => $result['sms']->parse_status->value,
            'trx_id' => $result['sms']->trx_id,
            'duplicate' => $result['duplicate'],
        ], $result['duplicate'] ? Response::HTTP_OK : Response::HTTP_CREATED);
    }
}
