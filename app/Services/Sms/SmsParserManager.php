<?php

namespace App\Services\Sms;

use App\Services\Sms\Parsers\BkashParser;
use App\Services\Sms\Parsers\NagadParser;
use App\Services\Sms\Parsers\RocketParser;
use App\Services\Sms\Parsers\SmsParser;

class SmsParserManager
{
    /**
     * @var list<SmsParser>
     */
    private array $parsers;

    public function __construct()
    {
        $this->parsers = [new BkashParser, new NagadParser, new RocketParser];
    }

    public function parserFor(string $sender): ?SmsParser
    {
        foreach ($this->parsers as $parser) {
            if ($parser->supports($sender)) {
                return $parser;
            }
        }

        return null;
    }

    public function parse(string $sender, string $body): ?ParsedSms
    {
        return $this->parserFor($sender)?->parse($body);
    }

    public function isAllowedSender(string $sender): bool
    {
        $normalizedSender = strtolower(trim($sender));

        foreach (config('trxflow.allowed_senders') as $allowedSender) {
            if ($normalizedSender === strtolower($allowedSender)) {
                return true;
            }
        }

        return false;
    }
}
