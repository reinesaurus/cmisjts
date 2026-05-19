<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            MembershipTierSeeder::class,
            CustomerSeeder::class,
            RewardSeeder::class,
            TransactionSeeder::class,
            RedemptionSeeder::class,
            RewardChangeRequestSeeder::class,
        ]);
    }
}
