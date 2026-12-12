<?php

namespace Database\Factories;

use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Plan>
 */
class PlanFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->word();

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'monthly_trx_limit' => 500,
            'max_devices' => 1,
            'price' => 499,
        ];
    }

    public function unlimited(): static
    {
        return $this->state(fn (array $attributes) => ['monthly_trx_limit' => null]);
    }
}
