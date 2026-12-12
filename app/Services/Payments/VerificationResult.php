<?php

namespace App\Services\Payments;

enum VerificationResult: string
{
    case Verified = 'verified';
    case AlreadyPaid = 'already_paid';
    case NotFound = 'not_found';
    case AlreadyUsed = 'already_used';
    case AmountMismatch = 'amount_mismatch';
    case Expired = 'expired';
    case TooManyAttempts = 'too_many_attempts';

    public function isSuccessful(): bool
    {
        return $this === self::Verified || $this === self::AlreadyPaid;
    }

    public function message(): string
    {
        return match ($this) {
            self::Verified, self::AlreadyPaid => __('Payment confirmed.'),
            self::NotFound => __('This TrxID has not been received yet. The SMS can take a moment — please wait, this page updates automatically.'),
            self::AlreadyUsed => __('This TrxID has already been used.'),
            self::AmountMismatch => __('The amount sent is less than the order amount.'),
            self::Expired => __('This checkout has expired.'),
            self::TooManyAttempts => __('Too many failed attempts. Please contact the merchant.'),
        };
    }
}
