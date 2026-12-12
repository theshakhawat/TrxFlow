<?php

namespace Database\Seeders;

use App\Enums\Gateway;
use App\Models\Merchant;
use App\Models\Plan;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(PlanSeeder::class);

        $merchant = Merchant::factory()->create([
            'plan_id' => Plan::where('slug', 'growth')->value('id'),
            'name' => 'Demo Shop',
        ]);

        User::factory()->create([
            'merchant_id' => $merchant->id,
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Wallet::factory()->create(['merchant_id' => $merchant->id, 'gateway' => Gateway::Bkash, 'number' => '01712345678']);
        Wallet::factory()->create(['merchant_id' => $merchant->id, 'gateway' => Gateway::Nagad, 'number' => '01812345678']);
    }
}
