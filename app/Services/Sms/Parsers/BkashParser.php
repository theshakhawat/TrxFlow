<?php

namespace App\Services\Sms\Parsers;

use App\Enums\Gateway;

/**
 * Examples:
 *  "You have received Tk 500.00 from 01712345678. Ref 12. Fee Tk 0.00. Balance Tk 1,500.00. TrxID BLA2K3M4N5 at 11/12/2026 10:30"
 *  "Cash In Tk 1,000.00 from 01712345678 successful. Fee Tk 0.00. Balance Tk 2,500.00. TrxID BLB1C2D3E4 at 11/12/2026 10:31"
 *  "You have received payment Tk 250.00 from 01812345678. Fee Tk 0.00. Balance Tk 2,750.00. TrxID BLC9X8Y7Z6 at 11/12/2026 10:32"
 */
class BkashParser extends SmsParser
{
    public function gateway(): Gateway
    {
        return Gateway::Bkash;
    }

    protected function senders(): array
    {
        return ['bKash'];
    }

    protected function receivedPattern(): string
    {
        return '/(?:You have received(?: payment)?|Cash In)\s+Tk\s?(?<amount>[\d,]+(?:\.\d{1,2})?)\s+from\s+(?<number>\+?\d{11,13})/i';
    }

    protected function trxIdPattern(): string
    {
        return '/TrxID\s*:?\s*(?<trx>[A-Z0-9]{8,12})\b/i';
    }
}
