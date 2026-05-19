<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Redemption;
use App\Models\Reward;
use Illuminate\Http\Request;

class CustomerRewardController extends Controller
{
    private function authorizeCustomer(): void
    {
        if (!auth()->check() || auth()->user()->role !== 'CUSTOMER') {
            abort(403, 'Akses ditolak.');
        }
    }

    private function currentCustomer()
    {
        $customer = auth()->user()->customer;

        if (!$customer) {
            abort(403, 'Data customer tidak ditemukan.');
        }

        return $customer;
    }

    public function index(Request $request)
    {
        $this->authorizeCustomer();

        $customer = $this->currentCustomer();

        $search = $request->get('search');
        $type = $request->get('type', 'ALL');
        $sort = $request->get('sort', 'latest');

        $allowedTypes = ['ALL', 'PROMO', 'DISCOUNT', 'CASHBACK', 'FREEBIE', 'OTHER'];
        $allowedSorts = ['latest', 'oldest', 'point_low', 'point_high'];

        if (!in_array($type, $allowedTypes)) {
            $type = 'ALL';
        }

        if (!in_array($sort, $allowedSorts)) {
            $sort = 'latest';
        }

        $query = Reward::with(['eligibleTiers'])
            ->where('reward_status', 'ACTIVE')
            ->where(function ($q) {
                $q->whereNull('redeem_start_at')
                    ->orWhere('redeem_start_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('redeem_end_at')
                    ->orWhere('redeem_end_at', '>=', now());
            });

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('reward_name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('reward_type', 'like', '%' . $search . '%');
            });
        }

        if ($type !== 'ALL') {
            $query->where('reward_type', $type);
        }

        match ($sort) {
            'oldest' => $query->oldest('created_at'),
            'point_low' => $query->orderBy('point_costs', 'asc'),
            'point_high' => $query->orderBy('point_costs', 'desc'),
            default => $query->latest('created_at'),
        };

        $rewards = $query->paginate(10)->withQueryString();

        return view('customer.rewards.index', compact(
            'customer',
            'rewards',
            'search',
            'type',
            'sort'
        ));
    }

    public function show($id)
    {
        $this->authorizeCustomer();

        $customer = $this->currentCustomer();

        $reward = Reward::with(['eligibleTiers'])
            ->where('reward_status', 'ACTIVE')
            ->findOrFail($id);

        $eligibleTierIds = $reward->eligibleTiers->pluck('id')->toArray();

        $isTierEligible = empty($eligibleTierIds)
            || in_array($customer->membership_tier_id, $eligibleTierIds);

        $hasEnoughPoints = ($customer->points_balance ?? 0) >= ($reward->point_costs ?? 0);

        $isInPeriod = true;

        if ($reward->redeem_start_at && $reward->redeem_start_at->gt(now())) {
            $isInPeriod = false;
        }

        if ($reward->redeem_end_at && $reward->redeem_end_at->lt(now())) {
            $isInPeriod = false;
        }

        $pendingRedemption = Redemption::where('customer_id', $customer->id)
            ->where('reward_id', $reward->id)
            ->where('status', 'PENDING')
            ->first();

        $customerRedeemCount = Redemption::where('customer_id', $customer->id)
            ->where('reward_id', $reward->id)
            ->whereIn('status', ['PENDING', 'APPROVED'])
            ->count();

        $hasReachedCustomerLimit = false;

        if ($reward->per_customer_redeem_limit !== null) {
            $hasReachedCustomerLimit = $customerRedeemCount >= $reward->per_customer_redeem_limit;
        }

        $totalRedeemCount = Redemption::where('reward_id', $reward->id)
            ->whereIn('status', ['PENDING', 'APPROVED'])
            ->count();

        $hasReachedTotalLimit = false;

        if ($reward->redeem_amount_limit !== null) {
            $hasReachedTotalLimit = $totalRedeemCount >= $reward->redeem_amount_limit;
        }

        $canRedeem = $isTierEligible
            && $hasEnoughPoints
            && $isInPeriod
            && !$pendingRedemption
            && !$hasReachedCustomerLimit
            && !$hasReachedTotalLimit;

        return view('customer.rewards.show', compact(
            'customer',
            'reward',
            'isTierEligible',
            'hasEnoughPoints',
            'isInPeriod',
            'pendingRedemption',
            'hasReachedCustomerLimit',
            'hasReachedTotalLimit',
            'canRedeem'
        ));
    }

    public function redeem($id)
    {
        $this->authorizeCustomer();

        $customer = $this->currentCustomer();

        $reward = Reward::with(['eligibleTiers'])
            ->where('reward_status', 'ACTIVE')
            ->findOrFail($id);

        $eligibleTierIds = $reward->eligibleTiers->pluck('id')->toArray();

        $isTierEligible = empty($eligibleTierIds)
            || in_array($customer->membership_tier_id, $eligibleTierIds);

        if (!$isTierEligible) {
            return redirect()
                ->route('customer.rewards.show', $reward->id)
                ->with('error', 'Reward tidak tersedia untuk tingkat membership Anda.');
        }

        if (($customer->points_balance ?? 0) < ($reward->point_costs ?? 0)) {
            return redirect()
                ->route('customer.rewards.show', $reward->id)
                ->with('error', 'Poin Anda belum cukup untuk klaim reward ini.');
        }

        if ($reward->redeem_start_at && $reward->redeem_start_at->gt(now())) {
            return redirect()
                ->route('customer.rewards.show', $reward->id)
                ->with('error', 'Periode klaim reward belum dimulai.');
        }

        if ($reward->redeem_end_at && $reward->redeem_end_at->lt(now())) {
            return redirect()
                ->route('customer.rewards.show', $reward->id)
                ->with('error', 'Periode klaim reward sudah berakhir.');
        }

        $pendingRedemption = Redemption::where('customer_id', $customer->id)
            ->where('reward_id', $reward->id)
            ->where('status', 'PENDING')
            ->first();

        if ($pendingRedemption) {
            return redirect()
                ->route('customer.rewards.show', $reward->id)
                ->with('error', 'Anda sudah memiliki pengajuan klaim reward ini yang masih menunggu validasi.');
        }

        $customerRedeemCount = Redemption::where('customer_id', $customer->id)
            ->where('reward_id', $reward->id)
            ->whereIn('status', ['PENDING', 'APPROVED'])
            ->count();

        if ($reward->per_customer_redeem_limit !== null && $customerRedeemCount >= $reward->per_customer_redeem_limit) {
            return redirect()
                ->route('customer.rewards.show', $reward->id)
                ->with('error', 'Anda sudah mencapai batas klaim untuk reward ini.');
        }

        $totalRedeemCount = Redemption::where('reward_id', $reward->id)
            ->whereIn('status', ['PENDING', 'APPROVED'])
            ->count();

        if ($reward->redeem_amount_limit !== null && $totalRedeemCount >= $reward->redeem_amount_limit) {
            return redirect()
                ->route('customer.rewards.show', $reward->id)
                ->with('error', 'Kuota klaim reward ini sudah habis.');
        }

        Redemption::create([
            'customer_id' => $customer->id,
            'reward_id' => $reward->id,
            'point_cost' => $reward->point_costs ?? 0,
            'status' => 'PENDING',
            'redeem_timestamp' => now(),
            'decided_by' => null,
            'decided_at' => null,
        ]);

        return redirect()
            ->route('customer.rewards.show', $reward->id)
            ->with('success', 'Pengajuan klaim reward berhasil dikirim dan menunggu validasi admin.');
    }
}
