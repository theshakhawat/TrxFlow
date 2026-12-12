<?php

namespace App\Enums;

enum Gateway: string
{
    case Bkash = 'bkash';
    case Nagad = 'nagad';
    case Rocket = 'rocket';

    public function label(): string
    {
        return match ($this) {
            self::Bkash => 'bKash',
            self::Nagad => 'Nagad',
            self::Rocket => 'Rocket',
        };
    }

    /**
     * USSD / app hint shown on the checkout page.
     */
    public function sendMoneyHint(): string
    {
        return match ($this) {
            self::Bkash => __('bKash app or *247# → Send Money'),
            self::Nagad => __('Nagad app or *167# → Send Money'),
            self::Rocket => __('Rocket app or *322# → Send Money'),
        };
    }
}
