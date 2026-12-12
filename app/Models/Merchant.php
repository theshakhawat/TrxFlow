<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Database\Factories\MerchantFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['plan_id', 'name', 'status', 'api_key', 'secret_key', 'subscription_renews_at'])]
#[Hidden(['secret_key'])]
class Merchant extends Model
{
    /** @use HasFactory<MerchantFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'secret_key' => 'encrypted',
            'subscription_renews_at' => 'datetime',
        ];
    }

    public static function generateApiKey(): string
    {
        return 'tf_pk_'.Str::random(32);
    }

    public static function generateSecretKey(): string
    {
        return 'tf_sk_'.Str::random(48);
    }

    /**
     * @return BelongsTo<Plan, $this>
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    /**
     * @return HasMany<User, $this>
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * @return HasMany<Wallet, $this>
     */
    public function wallets(): HasMany
    {
        return $this->hasMany(Wallet::class);
    }

    /**
     * @return HasMany<Device, $this>
     */
    public function devices(): HasMany
    {
        return $this->hasMany(Device::class);
    }

    /**
     * @return HasMany<PairingToken, $this>
     */
    public function pairingTokens(): HasMany
    {
        return $this->hasMany(PairingToken::class);
    }

    /**
     * @return HasMany<SmsMessage, $this>
     */
    public function smsMessages(): HasMany
    {
        return $this->hasMany(SmsMessage::class);
    }

    /**
     * @return HasMany<Payment, $this>
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * @return HasMany<WebhookDelivery, $this>
     */
    public function webhookDeliveries(): HasMany
    {
        return $this->hasMany(WebhookDelivery::class);
    }

    public function paidTransactionsThisMonth(): int
    {
        return $this->payments()
            ->withoutGlobalScope('merchant')
            ->where('status', PaymentStatus::Paid)
            ->where('paid_at', '>=', now()->startOfMonth())
            ->count();
    }

    public function hasReachedMonthlyQuota(): bool
    {
        if ($this->plan->hasUnlimitedTransactions()) {
            return false;
        }

        return $this->paidTransactionsThisMonth() >= $this->plan->monthly_trx_limit;
    }

    public function activeDeviceCount(): int
    {
        return $this->devices()->withoutGlobalScope('merchant')->whereNull('revoked_at')->count();
    }

    public function canPairAnotherDevice(): bool
    {
        return $this->activeDeviceCount() < $this->plan->max_devices;
    }
}
