<?php

namespace Database\Seeders;

use App\Models\MembershipTier;
use App\Models\Reward;
use App\Models\RewardChangeRequest;
use App\Models\User;
use Illuminate\Database\Seeder;

class RewardChangeRequestSeeder extends Seeder
{
    public function run(): void
    {
        RewardChangeRequest::query()->delete();

        $adminUsers = User::where('role', 'ADMIN')
            ->orderBy('id')
            ->get();

        $spv = User::where('role', 'SPV')->first();

        $rewards = Reward::with('eligibleTiers')
            ->orderBy('id')
            ->get();

        $tiers = MembershipTier::orderBy('tier_rank')
            ->pluck('id')
            ->toArray();

        if ($adminUsers->isEmpty() || !$spv || $rewards->isEmpty() || empty($tiers)) {
            return;
        }

        $newRewardRequests = [
            [
                'reward_name' => 'Promo Bundling Service Bulanan',
                'reward_type' => 'PROMO',
                'reward_status' => 'ACTIVE',
                'description' => 'Pengajuan promo bundling service bulanan untuk customer aktif.',
                'point_costs' => 7,
                'redeem_amount_limit' => 30,
                'per_customer_redeem_limit' => 1,
                'membership_tier_ids' => array_slice($tiers, 0, 3),
            ],
            [
                'reward_name' => 'Voucher Diskon Instalasi',
                'reward_type' => 'DISCOUNT',
                'reward_status' => 'ACTIVE',
                'description' => 'Pengajuan voucher diskon jasa instalasi untuk periode promosi.',
                'point_costs' => 11,
                'redeem_amount_limit' => 20,
                'per_customer_redeem_limit' => 1,
                'membership_tier_ids' => array_slice($tiers, 1, 3),
            ],
            [
                'reward_name' => 'Cashback Pembelian Unit Baru',
                'reward_type' => 'CASHBACK',
                'reward_status' => 'ACTIVE',
                'description' => 'Cashback khusus untuk pembelian unit baru dengan minimal transaksi tertentu.',
                'point_costs' => 16,
                'redeem_amount_limit' => 15,
                'per_customer_redeem_limit' => 1,
                'membership_tier_ids' => array_slice($tiers, 2, 3),
            ],
            [
                'reward_name' => 'Freebie Kalender dan Merchandise',
                'reward_type' => 'FREEBIE',
                'reward_status' => 'ACTIVE',
                'description' => 'Hadiah merchandise untuk customer loyal selama periode tertentu.',
                'point_costs' => 4,
                'redeem_amount_limit' => 100,
                'per_customer_redeem_limit' => 2,
                'membership_tier_ids' => array_slice($tiers, 0, 4),
            ],
        ];

        $requests = [];

        foreach ($newRewardRequests as $index => $requestData) {
            $requests[] = array_merge($requestData, [
                'reward_id' => null,
                'requested_by' => $adminUsers[$index % $adminUsers->count()]->id,
                'decided_by' => null,
                'redeem_start_at' => now()->addDays($index + 1),
                'redeem_end_at' => now()->addDays(30 + $index),
                'requested_at' => now()->subHours($index + 1),
                'decided_at' => null,
                'change_type' => 'CREATE',
                'status' => 'PENDING',
                'image_path' => null,
            ]);
        }

        for ($i = 0; $i < 4; $i++) {
            $reward = $rewards[$i % $rewards->count()];

            $requests[] = [
                'reward_id' => $reward->id,
                'requested_by' => $adminUsers[$i % $adminUsers->count()]->id,
                'decided_by' => $i % 2 === 0 ? $spv->id : null,
                'reward_name' => $reward->reward_name . ' Revisi',
                'reward_type' => $reward->reward_type,
                'reward_status' => $reward->reward_status,
                'description' => ($reward->description ?? '-') . ' Pengajuan revisi data reward untuk kebutuhan program terbaru.',
                'image_path' => $reward->image_path,
                'point_costs' => ($reward->point_costs ?? 0) + 1,
                'redeem_amount_limit' => $reward->redeem_amount_limit,
                'per_customer_redeem_limit' => $reward->per_customer_redeem_limit,
                'membership_tier_ids' => $reward->eligibleTiers->pluck('id')->toArray() ?: array_slice($tiers, 0, 2),
                'redeem_start_at' => $reward->redeem_start_at ?? now(),
                'redeem_end_at' => $reward->redeem_end_at ?? now()->addDays(30),
                'requested_at' => now()->subDays($i + 1),
                'decided_at' => $i % 2 === 0 ? now()->subHours($i + 2) : null,
                'change_type' => 'UPDATE',
                'status' => $i % 2 === 0 ? 'APPROVED' : 'PENDING',
            ];
        }

        for ($i = 0; $i < 4; $i++) {
            $reward = $rewards[($i + 4) % $rewards->count()];

            $requests[] = [
                'reward_id' => $reward->id,
                'requested_by' => $adminUsers[$i % $adminUsers->count()]->id,
                'decided_by' => $i % 2 === 0 ? $spv->id : null,
                'reward_name' => $reward->reward_name,
                'reward_type' => $reward->reward_type,
                'reward_status' => 'INACTIVE',
                'description' => $reward->description,
                'image_path' => $reward->image_path,
                'point_costs' => $reward->point_costs,
                'redeem_amount_limit' => $reward->redeem_amount_limit,
                'per_customer_redeem_limit' => $reward->per_customer_redeem_limit,
                'membership_tier_ids' => $reward->eligibleTiers->pluck('id')->toArray() ?: array_slice($tiers, 0, 2),
                'redeem_start_at' => $reward->redeem_start_at ?? now(),
                'redeem_end_at' => $reward->redeem_end_at ?? now()->addDays(30),
                'requested_at' => now()->subDays($i + 5),
                'decided_at' => $i % 2 === 0 ? now()->subDays($i + 1) : null,
                'change_type' => 'ARCHIVE',
                'status' => $i % 2 === 0 ? 'REJECTED' : 'PENDING',
            ];
        }

        foreach ($requests as $requestData) {
            RewardChangeRequest::create($requestData);
        }
    }
}
