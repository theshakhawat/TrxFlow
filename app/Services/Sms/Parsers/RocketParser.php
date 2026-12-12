<?php

namespace App\Services\Sms\Parsers;

use App\Enums\Gateway;

/**
 * Rocket (DBBL) sends from short code 16216. Account numbers carry a trailing check digit.
 * Example:
 *  "Tk500.00 received from A/C:017123456781 Fee:Tk0, Your A/C Balance: Tk1,500.00 TxnId:3912345678 Date:11-DEC-26 10:30:00 am. Download https://bit.ly/nexuspay"
 */
class RocketParser extends SmsParser
{
    public function gateway(): Gateway
    {
        return Gateway::Rocket;
    }

    protected function senders(): array
    {
        return ['16216', 'Rocket'];
    }

    protected function receivedPattern(): string
    {
        return '/Tk\s?(?<amount>[\d,]+(?:\.\d{1,2})?)\s+received\s+from\s+A\/C\s*:?\s*(?<number>\+?\d{11,13})/i';
    }

    protected function trxIdPattern(): string
    {
        return '/TxnId\s*:\s*(?<trx>[A-Z0-9]{6,15})\b/i';
    }
}
