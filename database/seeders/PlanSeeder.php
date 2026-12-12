<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            ['slug' => 'starter', 'name' => 'Starter', 'monthly_trx_limit' => 500, 'max_devices' => 1, 'price' => 499],
            ['slug' => 'growth', 'name' => 'Growth', 'monthly_trx_limit' => 3000, 'max_devices' => 3, 'price' => 1499],
            ['slug' => 'pro', 'name' => 'Pro', 'monthly_trx_limit' => null, 'max_devices' => 10, 'price' => 3999],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }
    }
}
