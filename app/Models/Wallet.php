<?php

namespace App\Models;

use App\Enums\Gateway;
use App\Models\Concerns\BelongsToMerchant;
use Database\Factories\WalletFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['merchant_id', 'gateway', 'number', 'label', 'is_active'])]
class Wallet extends Model
{
    /** @use HasFactory<WalletFactory> */
    use BelongsToMerchant, HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'gateway' => Gateway::class,
            'is_active' => 'boolean',
        ];
    }
}
