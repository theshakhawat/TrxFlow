<?php

namespace App\Models;

use App\Models\Concerns\BelongsToMerchant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['merchant_id', 'payment_id', 'event', 'url', 'payload', 'signature', 'attempt', 'response_status', 'response_body', 'error', 'delivered_at'])]
class WebhookDelivery extends Model
{
    use BelongsToMerchant;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'delivered_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Payment, $this>
     */
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function wasSuccessful(): bool
    {
        return $this->delivered_at !== null;
    }
}
