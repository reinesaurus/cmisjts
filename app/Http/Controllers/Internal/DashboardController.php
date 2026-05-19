<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\Reward;
use App\Models\RewardChangeRequest;
use App\Models\Redemption;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    private function authorizeRoles(array $roles): void
    {
        if (!auth()->check() || !in_array(auth()->user()->role, $roles)) {
            abort(403, 'Akses ditolak.');
        }
    }

    public function index(Request $request)
    {
        $role = auth()->user()->role;

        $dashboardPerPage = $request->get('dashboard_per_page', 5);
        $allowedPerPage = [5, 10, 25];

        if (!in_array((int) $dashboardPerPage, $allowedPerPage)) {
            $dashboardPerPage = 5;
        }

        $totalUsers = User::whereIn('role', ['SPV', 'ADMIN', 'SALES'])->count();
        $totalCustomers = Customer::count();
        $activeCustomers = Customer::where('status', 'ACTIVE')->count();

        $todayTransactions = Transaction::whereDate('transaction_date', today())->count();

        $pendingRedeem = Redemption::where('status', 'PENDING')->count();

        $activeRewards = Reward::where('reward_status', 'ACTIVE')->count();

        $pendingRewardChanges = RewardChangeRequest::where('status', 'PENDING')->count();

        $latestUsers = User::whereIn('role', ['SPV', 'ADMIN', 'SALES'])
            ->latest()
            ->limit(5)
            ->get();

        $latestCustomers = Customer::with(['user', 'membershipTier'])
            ->latest()
            ->limit(5)
            ->get();

        $latestRewardChanges = collect();
        $latestRedemptions = collect();
        $latestTransactions = collect();

        if ($role === 'SPV') {
            $latestRewardChanges = RewardChangeRequest::with(['reward', 'requester'])
                ->latest('requested_at')
                ->paginate((int) $dashboardPerPage, ['*'], 'reward_page')
                ->withQueryString();
        }

        if ($role === 'ADMIN') {
            $latestRedemptions = Redemption::with(['customer.user', 'reward'])
                ->where('status', 'PENDING')
                ->latest('redeem_timestamp')
                ->paginate((int) $dashboardPerPage, ['*'], 'redeem_page')
                ->withQueryString();
        }

        if ($role === 'SALES') {
            $latestTransactions = Transaction::with(['customer.user', 'creator'])
                ->where('status', 'VALID')
                ->latest('transaction_date')
                ->paginate((int) $dashboardPerPage, ['*'], 'transaction_page')
                ->withQueryString();
        }

        return view('internal.dashboard', compact(
            'role',
            'dashboardPerPage',
            'totalUsers',
            'totalCustomers',
            'activeCustomers',
            'todayTransactions',
            'pendingRedeem',
            'activeRewards',
            'pendingRewardChanges',
            'latestUsers',
            'latestCustomers',
            'latestRewardChanges',
            'latestRedemptions',
            'latestTransactions'
        ));
    }
}
