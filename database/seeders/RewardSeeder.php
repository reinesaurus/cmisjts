<?php

namespace Database\Seeders;

use App\Models\MembershipTier;
use App\Models\Reward;
use App\Models\User;
use Illuminate\Database\Seeder;

class RewardSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'ADMIN')->first();

        if (!$admin) {
            return;
        }

        $rewards = [
            [
                'reward_name' => 'Diskon 10% Pembelian Unit A',
                'reward_type' => 'DISCOUNT',
                'reward_status' => 'ACTIVE',
                'description' => 'Dapatkan potongan harga 10% untuk pembelian unit A sesuai syarat dan ketentuan yang berlaku.',
                'point_costs' => 5,
                'redeem_amount_limit' => 50,
                'per_customer_redeem_limit' => 1,
                'redeem_start_at' => now()->subDays(5),
                'redeem_end_at' => now()->addDays(30),
                'tier_names' => ['Bronze', 'Silver', 'Gold'],
            ],
            [
                'reward_name' => 'Cashback Pembelian Sparepart',
                'reward_type' => 'CASHBACK',
                'reward_status' => 'ACTIVE',
                'description' => 'Reward cashback untuk customer yang melakukan pembelian sparepart tertentu.',
                'point_costs' => 8,
                'redeem_amount_limit' => 30,
                'per_customer_redeem_limit' => 1,
                'redeem_start_at' => now()->subDays(3),
                'redeem_end_at' => now()->addDays(45),
                'tier_names' => ['Silver', 'Gold', 'Platinum'],
            ],
            [
                'reward_name' => 'Free Service Check',
                'reward_type' => 'FREEBIE',
                'reward_status' => 'ACTIVE',
                'description' => 'Gratis pengecekan/service ringan untuk customer dengan poin tertentu.',
                'point_costs' => 10,
                'redeem_amount_limit' => 20,
                'per_customer_redeem_limit' => 1,
                'redeem_start_at' => now(),
                'redeem_end_at' => now()->addDays(60),
                'tier_names' => ['Gold', 'Platinum', 'Diamond'],
            ],
            [
                'reward_name' => 'Voucher Merchandise Platinum',
                'reward_type' => 'OTHER',
                'reward_status' => 'ACTIVE',
                'description' => 'Voucher merchandise khusus untuk customer dengan membership Platinum ke atas.',
                'point_costs' => 15,
                'redeem_amount_limit' => 15,
                'per_customer_redeem_limit' => 1,
                'redeem_start_at' => now(),
                'redeem_end_at' => now()->addDays(75),
                'tier_names' => ['Platinum', 'Diamond', 'Diamond VIP'],
            ],
            [
                'reward_name' => 'Priority Service Diamond',
                'reward_type' => 'FREEBIE',
                'reward_status' => 'ACTIVE',
                'description' => 'Layanan prioritas khusus untuk customer Diamond dan Diamond VIP.',
                'point_costs' => 20,
                'redeem_amount_limit' => 10,
                'per_customer_redeem_limit' => 1,
                'redeem_start_at' => now(),
                'redeem_end_at' => now()->addDays(90),
                'tier_names' => ['Diamond', 'Diamond VIP'],
            ],
            [
                'reward_name' => 'Promo Gratis Ongkir Area Jabodetabek',
                'reward_type' => 'PROMO',
                'reward_status' => 'ACTIVE',
                'description' => 'Promo gratis ongkir untuk customer area Jabodetabek pada pembelian tertentu.',
                'point_costs' => 6,
                'redeem_amount_limit' => 40,
                'per_customer_redeem_limit' => 2,
                'redeem_start_at' => now()->subDays(2),
                'redeem_end_at' => now()->addDays(25),
                'tier_names' => ['Bronze', 'Silver', 'Gold', 'Platinum'],
            ],
            [
                'reward_name' => 'Diskon 15% Produk Pompa Pilihan',
                'reward_type' => 'DISCOUNT',
                'reward_status' => 'ACTIVE',
                'description' => 'Diskon khusus untuk pembelian produk pompa pilihan sesuai periode program.',
                'point_costs' => 12,
                'redeem_amount_limit' => 25,
                'per_customer_redeem_limit' => 1,
                'redeem_start_at' => now()->subDays(1),
                'redeem_end_at' => now()->addDays(40),
                'tier_names' => ['Silver', 'Gold', 'Platinum', 'Diamond'],
            ],
            [
                'reward_name' => 'Cashback Service Pompa',
                'reward_type' => 'CASHBACK',
                'reward_status' => 'ACTIVE',
                'description' => 'Cashback untuk customer yang menggunakan layanan service pompa.',
                'point_costs' => 9,
                'redeem_amount_limit' => 35,
                'per_customer_redeem_limit' => 1,
                'redeem_start_at' => now(),
                'redeem_end_at' => now()->addDays(55),
                'tier_names' => ['Bronze', 'Silver', 'Gold'],
            ],
            [
                'reward_name' => 'Freebie Paket Aksesoris Pompa',
                'reward_type' => 'FREEBIE',
                'reward_status' => 'ACTIVE',
                'description' => 'Hadiah paket aksesoris pompa untuk customer yang memenuhi ketentuan poin.',
                'point_costs' => 18,
                'redeem_amount_limit' => 12,
                'per_customer_redeem_limit' => 1,
                'redeem_start_at' => now()->subDays(4),
                'redeem_end_at' => now()->addDays(65),
                'tier_names' => ['Gold', 'Platinum', 'Diamond', 'Diamond VIP'],
            ],
            [
                'reward_name' => 'Voucher Kunjungan Teknisi',
                'reward_type' => 'OTHER',
                'reward_status' => 'ACTIVE',
                'description' => 'Voucher kunjungan teknisi untuk customer loyal sesuai ketentuan program.',
                'point_costs' => 25,
                'redeem_amount_limit' => 8,
                'per_customer_redeem_limit' => 1,
                'redeem_start_at' => now(),
                'redeem_end_at' => now()->addDays(80),
                'tier_names' => ['Platinum', 'Diamond', 'Diamond VIP'],
            ],
        ];

        foreach ($rewards as $rewardData) {
            $tierNames = $rewardData['tier_names'];
            unset($rewardData['tier_names']);

            $reward = Reward::updateOrCreate(
                ['reward_name' => $rewardData['reward_name']],
                array_merge($rewardData, [
                    'image_path' => null,
                    'created_by' => $admin->id,
                ])
            );

            $tierIds = MembershipTier::whereIn('tier_name', $tierNames)
                ->pluck('id')
                ->toArray();

            $reward->eligibleTiers()->sync($tierIds);
        }
    }
}
