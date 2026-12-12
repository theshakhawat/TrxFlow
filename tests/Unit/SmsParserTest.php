<?php

namespace Tests\Unit;

use App\Enums\Gateway;
use App\Services\Sms\SmsParserManager;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class SmsParserTest extends TestCase
{
    /**
     * @return array<string, array{string, string, Gateway, string, ?string, string}>
     */
    public static function incomingMessages(): array
    {
        return [
            'bKash send money' => [
                'bKash',
                'You have received Tk 500.00 from 01712345678. Ref 12. Fee Tk 0.00. Balance Tk 1,500.00. TrxID BLA2K3M4N5 at 11/12/2026 10:30',
                Gateway::Bkash, '500.00', '01712345678', 'BLA2K3M4N5',
            ],
            'bKash cash in with thousands separator' => [
                'bKash',
                'Cash In Tk 1,250.50 from 01712345678 successful. Fee Tk 0.00. Balance Tk 2,500.00. TrxID BLB1C2D3E4 at 11/12/2026 10:31',
                Gateway::Bkash, '1250.50', '01712345678', 'BLB1C2D3E4',
            ],
            'bKash payment received' => [
                'bKash',
                'You have received payment Tk 250.00 from 01812345678. Fee Tk 0.00. Balance Tk 2,750.00. TrxID BLC9X8Y7Z6 at 11/12/2026 10:32',
                Gateway::Bkash, '250.00', '01812345678', 'BLC9X8Y7Z6',
            ],
            'Nagad money received multi-line' => [
                'NAGAD',
                "Money Received.\nAmount: Tk 500.00\nSender: 01712345678\nRef: N/A\nTxnID: 73KD9QWE\nBalance: Tk 1,500.00\n11/12/2026 10:30",
                Gateway::Nagad, '500.00', '01712345678', '73KD9QWE',
            ],
            'Nagad cash in' => [
                'Nagad',
                'Cash In Received. Amount: Tk 1000 Uddokta: 01912345678 TxnID: 71ZX45PL Balance: Tk 2,500.00 11/12/2026 10:31',
                Gateway::Nagad, '1000.00', '01912345678', '71ZX45PL',
            ],
            'Rocket received with check digit' => [
                '16216',
                'Tk500.00 received from A/C:017123456781 Fee:Tk0, Your A/C Balance: Tk1,500.00 TxnId:3912345678 Date:11-DEC-26 10:30:00 am.',
                Gateway::Rocket, '500.00', '01712345678', '3912345678',
            ],
        ];
    }

    #[DataProvider('incomingMessages')]
    public function test_it_parses_incoming_money_messages(string $sender, string $body, Gateway $gateway, string $amount, ?string $customerNumber, string $trxId): void
    {
        $parsed = (new SmsParserManager)->parse($sender, $body);

        $this->assertNotNull($parsed);
        $this->assertSame($gateway, $parsed->gateway);
        $this->assertSame($amount, $parsed->amount);
        $this->assertSame($customerNumber, $parsed->customerNumber);
        $this->assertSame($trxId, $parsed->trxId);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function nonIncomingMessages(): array
    {
        return [
            'bKash outgoing send money' => ['bKash', 'Send Money Tk 500.00 to 01712345678 successful. Fee Tk 5.00. Balance Tk 1,000.00. TrxID BLA2K3M4N5 at 11/12/2026 10:30'],
            'bKash OTP' => ['bKash', 'Your bKash verification code is 123456. Never share this code.'],
            'Nagad promo' => ['NAGAD', 'Get 10% cashback on Nagad recharge today!'],
            'unknown sender' => ['GP', 'You have received Tk 500.00 from 01712345678. TrxID BLA2K3M4N5'],
        ];
    }

    #[DataProvider('nonIncomingMessages')]
    public function test_it_ignores_messages_that_are_not_incoming_money(string $sender, string $body): void
    {
        $this->assertNull((new SmsParserManager)->parse($sender, $body));
    }
}
