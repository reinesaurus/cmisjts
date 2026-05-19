<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Redemption;
use App\Models\Reward;
use App\Models\User;
use Illuminate\Database\Seeder;

class RedemptionSeeder extends Seeder
{
    public function run(): void
    {
        Redemption::query()->delete();

        $customers = Customer::with('user')
            ->where('status', 'ACTIVE')
            ->orderBy('id')
            ->get();

        $rewards = Reward::where('reward_status', 'ACTIVE')
            ->orderBy('id')
            ->get();

        $adminUsers = User::where('role', 'ADMIN')
            ->orderBy('id')
            ->get();

        if ($customers->count() < 10 || $rewards->count() < 10 || $adminUsers->isEmpty()) {
            return;
        }

        $pendingRedemptions = [];
        $historyRedemptions = [];

        for ($i = 0; $i < 10; $i++) {
            $customer = $customers[$i % $customers->count()];
            $reward = $rewards[$i % $rewards->count()];

            $pendingRedemptions[] = [
                'customer_id' => $customer->id,
                'reward_id' => $reward->id,
                'point_cost' => $reward->point_costs ?? 0,
                'status' => 'PENDING',
                'redeem_timestamp' => now()->subHours($i + 1),
                'decided_by' => null,
                'decided_at' => null,
            ];
        }

        for ($i = 0; $i < 10; $i++) {
            $customer = $customers[($i + 2) % $customers->count()];
            $reward = $rewards[($i + 3) % $rewards->count()];
            $admin = $adminUsers[$i % $adminUsers->count()];

            $historyRedemptions[] = [
                'customer_id' => $customer->id,
                'reward_id' => $reward->id,
                'point_cost' => $reward->point_costs ?? 0,
                'status' => $i % 2 === 0 ? 'APPROVED' : 'REJECTED',
                'redeem_timestamp' => now()->subDays($i + 2),
                'decided_by' => $admin->id,
                'decided_at' => now()->subDays($i + 1),
            ];
        }

        foreach (array_merge($pendingRedemptions, $historyRedemptions) as $redemption) {
            Redemption::create($redemption);
        }
    }
}
