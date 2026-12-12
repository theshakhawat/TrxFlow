<?php

namespace Database\Factories;

use App\Enums\PaymentStatus;
use App\Models\Merchant;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'merchant_id' => Merchant::factory(),
            'uuid' => (string) Str::uuid(),
            'order_id' => 'INV-'.fake()->unique()->numerify('#####'),
            'amount' => '500.00',
            'currency' => 'BDT',
            'status' => PaymentStatus::Pending,
            'webhook_url' => 'https://shop.test/webhook',
            'redirect_url' => 'https://shop.test/thanks',
            'expires_at' => now()->addMinutes(30),
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PaymentStatus::Paid,
            'paid_at' => now(),
        ]);
    }
}
