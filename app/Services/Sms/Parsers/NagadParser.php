<?php

namespace App\Services\Sms\Parsers;

use App\Enums\Gateway;

/**
 * Examples:
 *  "Money Received. Amount: Tk 500.00 Sender: 01712345678 Ref: N/A TxnID: 73KD9QWE Balance: Tk 1,500.00 11/12/2026 10:30"
 *  "Cash In Received. Amount: Tk 1000 Uddokta: 01912345678 TxnID: 71ZX45PL Balance: Tk 2,500.00 11/12/2026 10:31"
 */
class NagadParser extends SmsParser
{
    public function gateway(): Gateway
    {
        return Gateway::Nagad;
    }

    protected function senders(): array
    {
        return ['NAGAD'];
    }

    protected function receivedPattern(): string
    {
        return '/(?:Money|Cash In) Received\.?\s+Amount\s*:\s*Tk\s?(?<amount>[\d,]+(?:\.\d{1,2})?)\s+(?:Sender|Uddokta)\s*:\s*(?<number>\+?\d{11,13})/i';
    }

    protected function trxIdPattern(): string
    {
        return '/TxnID\s*:\s*(?<trx>[A-Z0-9]{6,12})\b/i';
    }
}
