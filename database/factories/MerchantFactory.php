<?php

namespace Database\Factories;

use App\Models\Merchant;
use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Merchant>
 */
class MerchantFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'plan_id' => Plan::factory(),
            'name' => fake()->company(),
            'status' => 'active',
            'api_key' => Merchant::generateApiKey(),
            'secret_key' => Merchant::generateSecretKey(),
            'subscription_renews_at' => now()->addMonth(),
        ];
    }
}
