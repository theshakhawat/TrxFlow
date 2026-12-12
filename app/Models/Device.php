<?php

namespace App\Models;

use App\Models\Concerns\BelongsToMerchant;
use Database\Factories\DeviceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['merchant_id', 'name', 'token_hash', 'app_version', 'battery_level', 'last_seen_at', 'paired_at', 'revoked_at'])]
#[Hidden(['token_hash'])]
class Device extends Model
{
    /** @use HasFactory<DeviceFactory> */
    use BelongsToMerchant, HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'last_seen_at' => 'datetime',
            'paired_at' => 'datetime',
            'revoked_at' => 'datetime',
            'battery_level' => 'integer',
        ];
    }

    public static function generatePlainToken(): string
    {
        return 'tf_dev_'.Str::random(56);
    }

    public static function hashToken(string $plainToken): string
    {
        return hash('sha256', $plainToken);
    }

    /**
     * @return HasMany<SmsMessage, $this>
     */
    public function smsMessages(): HasMany
    {
        return $this->hasMany(SmsMessage::class);
    }

    public function isOnline(): bool
    {
        return $this->revoked_at === null
            && $this->last_seen_at !== null
            && $this->last_seen_at->gt(now()->subSeconds(config('trxflow.device_online_threshold_seconds')));
    }

    public function isRevoked(): bool
    {
        return $this->revoked_at !== null;
    }
}
