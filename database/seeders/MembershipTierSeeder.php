<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MembershipTierSeeder extends Seeder
{
    public function run(): void
    {
        $tiers = [
            [
                'tier_name' => 'Bronze',
                'tier_rank' => 1,
                'minimum_annual_purchase' => 0,
            ],
            [
                'tier_name' => 'Silver',
                'tier_rank' => 2,
                'minimum_annual_purchase' => 100000000,
            ],
            [
                'tier_name' => 'Gold',
                'tier_rank' => 3,
                'minimum_annual_purchase' => 500000000,
            ],
            [
                'tier_name' => 'Platinum',
                'tier_rank' => 4,
                'minimum_annual_purchase' => 1000000000,
            ],
            [
                'tier_name' => 'Diamond',
                'tier_rank' => 5,
                'minimum_annual_purchase' => 2000000000,
            ],
            [
                'tier_name' => 'Diamond VIP',
                'tier_rank' => 6,
                'minimum_annual_purchase' => 5000000001,
            ],
        ];

        foreach ($tiers as $tier) {
            DB::table('membership_tiers')->updateOrInsert(
                ['tier_name' => $tier['tier_name']],
                [
                    'tier_rank' => $tier['tier_rank'],
                    'minimum_annual_purchase' => $tier['minimum_annual_purchase'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}