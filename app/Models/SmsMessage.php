<?php

namespace App\Models;

use App\Enums\Gateway;
use App\Enums\ParseStatus;
use App\Models\Concerns\BelongsToMerchant;
use Database\Factories\SmsMessageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['merchant_id', 'device_id', 'sender', 'raw_message', 'received_at', 'gateway', 'parse_status', 'amount', 'customer_number', 'trx_id', 'is_used', 'payment_id'])]
class SmsMessage extends Model
{
    /** @use HasFactory<SmsMessageFactory> */
    use BelongsToMerchant, HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'received_at' => 'datetime',
            'gateway' => Gateway::class,
            'parse_status' => ParseStatus::class,
            'amount' => 'decimal:2',
            'is_used' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Device, $this>
     */
    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    /**
     * @return BelongsTo<Payment, $this>
     */
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
}
