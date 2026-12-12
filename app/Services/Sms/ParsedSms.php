<?php

namespace App\Services\Sms;

use App\Enums\Gateway;

final readonly class ParsedSms
{
    public function __construct(
        public Gateway $gateway,
        public string $amount,
        public ?string $customerNumber,
        public string $trxId,
    ) {}
}
