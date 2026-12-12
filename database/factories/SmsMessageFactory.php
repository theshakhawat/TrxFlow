<?php

namespace Database\Factories;

use App\Enums\Gateway;
use App\Enums\ParseStatus;
use App\Models\Merchant;
use App\Models\SmsMessage;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<SmsMessage>
 */
class SmsMessageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $trxId = strtoupper(Str::random(10));

        return [
            'merchant_id' => Merchant::factory(),
            'device_id' => null,
            'sender' => 'bKash',
            'raw_message' => "You have received Tk 500.00 from 01712345678. Fee Tk 0.00. Balance Tk 1,500.00. TrxID {$trxId} at ".now()->format('d/m/Y H:i'),
            'received_at' => now(),
            'gateway' => Gateway::Bkash,
            'parse_status' => ParseStatus::Parsed,
            'amount' => '500.00',
            'customer_number' => '01712345678',
            'trx_id' => $trxId,
            'is_used' => false,
        ];
    }
}
