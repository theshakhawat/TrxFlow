<?php

namespace App\Models\Concerns;

use App\Models\Merchant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

/**
 * Tenant isolation: when a dashboard user is authenticated, every query on the
 * model is constrained to that user's merchant and new records inherit it.
 * API contexts (device / merchant API keys) have no web user and must scope
 * explicitly through the merchant's relationships.
 */
trait BelongsToMerchant
{
    public static function bootBelongsToMerchant(): void
    {
        static::addGlobalScope('merchant', function (Builder $builder): void {
            $merchantId = static::currentMerchantId();

            if ($merchantId !== null) {
                $builder->where($builder->qualifyColumn('merchant_id'), $merchantId);
            }
        });

        static::creating(function (Model $model): void {
            if ($model->getAttribute('merchant_id') === null) {
                $model->setAttribute('merchant_id', static::currentMerchantId());
            }
        });
    }

    protected static function currentMerchantId(): ?int
    {
        if (! Auth::guard('web')->hasUser()) {
            return null;
        }

        return Auth::guard('web')->user()?->merchant_id;
    }

    /**
     * @return BelongsTo<Merchant, $this>
     */
    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }
}
