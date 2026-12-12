<?php

namespace App\Services\Sms;

use App\Enums\ParseStatus;
use App\Models\Device;
use App\Models\SmsMessage;
use App\Services\Payments\PaymentVerifier;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Carbon;

class SmsIngestionService
{
    public function __construct(
        private SmsParserManager $parsers,
        private PaymentVerifier $verifier,
    ) {}

    /**
     * Store an SMS uploaded by a device. Idempotent: re-uploading the same
     * message (app retry) returns the existing row.
     *
     * @return array{sms: SmsMessage, duplicate: bool}
     */
    public function ingest(Device $device, string $sender, string $body, Carbon $receivedAt): array
    {
        $parsed = $this->parsers->parse($sender, $body);

        $existing = $this->findExisting($device, $sender, $body, $receivedAt, $parsed);

        if ($existing !== null) {
            return ['sms' => $existing, 'duplicate' => true];
        }

        try {
            $smsMessage = SmsMessage::withoutGlobalScope('merchant')->create([
                'merchant_id' => $device->merchant_id,
                'device_id' => $device->getKey(),
                'sender' => $sender,
                'raw_message' => $body,
                'received_at' => $receivedAt,
                'gateway' => $parsed?->gateway ?? $this->parsers->parserFor($sender)?->gateway(),
                'parse_status' => $parsed !== null ? ParseStatus::Parsed : ParseStatus::Failed,
                'amount' => $parsed?->amount,
                'customer_number' => $parsed?->customerNumber,
                'trx_id' => $parsed?->trxId,
            ]);
        } catch (UniqueConstraintViolationException) {
            return [
                'sms' => $this->findExisting($device, $sender, $body, $receivedAt, $parsed),
                'duplicate' => true,
            ];
        }

        $this->verifier->matchIncomingSms($smsMessage);

        return ['sms' => $smsMessage->refresh(), 'duplicate' => false];
    }

    private function findExisting(Device $device, string $sender, string $body, Carbon $receivedAt, ?ParsedSms $parsed): ?SmsMessage
    {
        $query = SmsMessage::withoutGlobalScope('merchant')->where('merchant_id', $device->merchant_id);

        if ($parsed !== null) {
            return $query->where('trx_id', $parsed->trxId)->first();
        }

        return $query
            ->where('sender', $sender)
            ->where('raw_message', $body)
            ->where('received_at', $receivedAt)
            ->first();
    }
}
