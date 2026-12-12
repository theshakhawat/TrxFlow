<?php

namespace App\Services\Sms\Parsers;

use App\Enums\Gateway;
use App\Services\Sms\ParsedSms;

abstract class SmsParser
{
    abstract public function gateway(): Gateway;

    /**
     * Sender IDs (case-insensitive) this parser handles.
     *
     * @return list<string>
     */
    abstract protected function senders(): array;

    /**
     * Pattern that captures the received amount and the payer number.
     * Named groups: amount, number.
     */
    abstract protected function receivedPattern(): string;

    /**
     * Pattern that captures the transaction id. Named group: trx.
     */
    abstract protected function trxIdPattern(): string;

    public function supports(string $sender): bool
    {
        $normalizedSender = strtolower(trim($sender));

        foreach ($this->senders() as $knownSender) {
            if ($normalizedSender === strtolower($knownSender)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Parse an incoming-money SMS. Returns null when the body is not a
     * recognised "money received" message (e.g. outgoing, OTP, promo).
     */
    public function parse(string $body): ?ParsedSms
    {
        $body = preg_replace('/\s+/u', ' ', trim($body));

        if (! preg_match($this->receivedPattern(), $body, $received)) {
            return null;
        }

        if (! preg_match($this->trxIdPattern(), $body, $trx)) {
            return null;
        }

        return new ParsedSms(
            gateway: $this->gateway(),
            amount: $this->normalizeAmount($received['amount']),
            customerNumber: $this->normalizeNumber($received['number'] ?? null),
            trxId: strtoupper($trx['trx']),
        );
    }

    protected function normalizeAmount(string $amount): string
    {
        return number_format((float) str_replace(',', '', $amount), 2, '.', '');
    }

    protected function normalizeNumber(?string $number): ?string
    {
        if ($number === null || $number === '') {
            return null;
        }

        $digits = preg_replace('/\D/', '', $number);

        if (str_starts_with($digits, '880')) {
            $digits = substr($digits, 2);
        }

        if (preg_match('/^01\d{9}/', $digits, $match)) {
            return $match[0];
        }

        return $number;
    }
}
