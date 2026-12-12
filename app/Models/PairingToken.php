<?php

namespace App\Models;

use App\Models\Concerns\BelongsToMerchant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['merchant_id', 'token_hash', 'expires_at', 'used_at'])]
class PairingToken extends Model
{
    use BelongsToMerchant;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'used_at' => 'datetime',
        ];
    }

    /**
     * Create a token for the merchant and return the plain value (shown once in the QR code).
     */
    public static function issueFor(Merchant $merchant): string
    {
        $plainToken = 'tf_pair_'.Str::random(40);

        $merchant->pairingTokens()->create([
            'token_hash' => hash('sha256', $plainToken),
            'expires_at' => now()->addMinutes(config('trxflow.pairing_token_ttl_minutes')),
        ]);

        return $plainToken;
    }

    public function isUsable(): bool
    {
        return $this->used_at === null && $this->expires_at->isFuture();
    }
}
