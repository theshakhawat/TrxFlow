<?php

namespace Database\Factories;

use App\Enums\Gateway;
use App\Models\Merchant;
use App\Models\Wallet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Wallet>
 */
class WalletFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'merchant_id' => Merchant::factory(),
            'gateway' => Gateway::Bkash,
            'number' => '017'.fake()->unique()->numerify('########'),
            'label' => null,
            'is_active' => true,
        ];
    }
}
