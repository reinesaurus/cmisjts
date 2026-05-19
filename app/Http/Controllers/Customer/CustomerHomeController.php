<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\MembershipTier;
use App\Models\Redemption;
use App\Models\Reward;
use App\Models\Transaction;

class CustomerHomeController extends Controller
{
    private function authorizeCustomer(): void
    {
        if (!auth()->check() || auth()->user()->role !== 'CUSTOMER') {
            abort(403, 'Akses ditolak.');
        }
    }

    public function index()
    {
        $this->authorizeCustomer();

        $customer = auth()->user()->customer;

        if (!$customer) {
            abort(403, 'Data customer tidak ditemukan.');
        }

        $customer->load(['membershipTier']);

        $currentTier = $customer->membershipTier;

        $totalValidPurchase = Transaction::where('customer_id', $customer->id)
            ->where('status', 'VALID')
            ->sum('total_purchased');

        $nextTier = null;

        if ($currentTier) {
            $nextTier = MembershipTier::where('tier_rank', '>', $currentTier->tier_rank)
                ->orderBy('tier_rank', 'asc')
                ->first();
        }

        $nextTierTarget = $nextTier?->minimum_annual_purchase ?? null;

        $remainingPurchase = $nextTierTarget !== null
            ? max($nextTierTarget - $totalValidPurchase, 0)
            : null;

        $membershipProgress = 100;

        if ($nextTierTarget && $nextTierTarget > 0) {
            $membershipProgress = min(($totalValidPurchase / $nextTierTarget) * 100, 100);
        }

        $latestTransactions = Transaction::where('customer_id', $customer->id)
            ->where('status', 'VALID')
            ->latest('transaction_date')
            ->limit(5)
            ->get();

        $availableRewards = Reward::with('eligibleTiers')
            ->where('reward_status', 'ACTIVE')
            ->where(function ($query) {
                $query->whereNull('redeem_start_at')
                    ->orWhere('redeem_start_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('redeem_end_at')
                    ->orWhere('redeem_end_at', '>=', now());
            })
            ->latest('created_at')
            ->limit(5)
            ->get();

        $latestRedemptions = Redemption::with('reward')
            ->where('customer_id', $customer->id)
            ->latest('redeem_timestamp')
            ->limit(5)
            ->get();

        return view('customer.home', compact(
            'customer',
            'currentTier',
            'nextTier',
            'totalValidPurchase',
            'remainingPurchase',
            'membershipProgress',
            'latestTransactions',
            'availableRewards',
            'latestRedemptions'
        ));
    }
}
