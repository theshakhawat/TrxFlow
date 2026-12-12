<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use App\Models\Concerns\BelongsToMerchant;
use Database\Factories\PaymentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['merchant_id', 'uuid', 'order_id', 'amount', 'currency', 'status', 'submitted_trx_id', 'sms_message_id', 'failed_attempts', 'webhook_url', 'redirect_url', 'metadata', 'approved_by', 'approval_note', 'paid_at', 'expires_at'])]
#[RouteKey('uuid')]
class Payment extends Model
{
    /** @use HasFactory<PaymentFactory> */
    use BelongsToMerchant, HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'status' => PaymentStatus::class,
            'metadata' => 'array',
            'failed_attempts' => 'integer',
            'paid_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<SmsMessage, $this>
     */
    public function smsMessage(): BelongsTo
    {
        return $this->belongsTo(SmsMessage::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * @return HasMany<WebhookDelivery, $this>
     */
    public function webhookDeliveries(): HasMany
    {
        return $this->hasMany(WebhookDelivery::class);
    }

    public function isPending(): bool
    {
        return $this->status === PaymentStatus::Pending && ! $this->isExpired();
    }

    public function isPaid(): bool
    {
        return $this->status === PaymentStatus::Paid;
    }

    public function isExpired(): bool
    {
        return $this->status === PaymentStatus::Expired
            || ($this->status === PaymentStatus::Pending && $this->expires_at->isPast());
    }

    public function amountInPaisa(): int
    {
        return (int) round(((float) $this->amount) * 100);
    }

    public function redirectUrlWithStatus(): string
    {
        $separator = str_contains($this->redirect_url, '?') ? '&' : '?';

        return $this->redirect_url.$separator.http_build_query([
            'order_id' => $this->order_id,
            'payment_id' => $this->uuid,
            'status' => $this->isExpired() ? PaymentStatus::Expired->value : $this->status->value,
        ]);
    }
}
