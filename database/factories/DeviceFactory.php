<?php

namespace Database\Factories;

use App\Models\Device;
use App\Models\Merchant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Device>
 */
class DeviceFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'merchant_id' => Merchant::factory(),
            'name' => fake()->randomElement(['Samsung A15', 'Redmi Note 13', 'Realme C55']),
            'token_hash' => Device::hashToken(Device::generatePlainToken()),
            'app_version' => '1.0.0',
            'last_seen_at' => now(),
            'paired_at' => now(),
        ];
    }

    /**
     * Use a known plain token so tests can authenticate as the device.
     */
    public function withToken(string $plainToken): static
    {
        return $this->state(fn (array $attributes) => ['token_hash' => Device::hashToken($plainToken)]);
    }

    public function revoked(): static
    {
        return $this->state(fn (array $attributes) => ['revoked_at' => now()]);
    }
}
