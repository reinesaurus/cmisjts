<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Redemption;
use Illuminate\Http\Request;

class CustomerTransactionController extends Controller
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

        $type = $request->get('type', 'financial');

        $search = $request->get('search');
        $dateSort = $request->get('date_sort', 'latest');
        $dateRange = $request->get('date_range', 'last_30_days');

        $startDate = now()->subDays(29)->format('Y-m-d');
        $endDate = now()->format('Y-m-d');

        if ($dateRange === 'last_7_days') {
            $startDate = now()->subDays(6)->format('Y-m-d');
            $endDate = now()->format('Y-m-d');
        }

        if ($dateRange === 'last_30_days') {
            $startDate = now()->subDays(29)->format('Y-m-d');
            $endDate = now()->format('Y-m-d');
        }

        if ($dateRange === 'custom') {
            $startDate = $request->get('start_date') ?: now()->subDays(29)->format('Y-m-d');
            $endDate = $request->get('end_date') ?: now()->format('Y-m-d');
        }


        if (!in_array($type, ['financial', 'points'])) {
            $type = 'financial';
        }

        if ($type === 'points') {
            $query = Redemption::with(['reward', 'decider'])
                ->where('customer_id', $customer->id)
                ->whereDate('redeem_timestamp', '>=', $startDate)
                ->whereDate('redeem_timestamp', '<=', $endDate);

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('status', 'like', '%' . $search . '%')
                        ->orWhere('point_cost', 'like', '%' . $search . '%')
                        ->orWhereHas('reward', function ($rewardQuery) use ($search) {
                            $rewardQuery->where('reward_name', 'like', '%' . $search . '%')
                                ->orWhere('reward_type', 'like', '%' . $search . '%');
                        });
                });
            }

            if ($dateSort === 'oldest') {
                $query->oldest('redeem_timestamp');
            } else {
                $query->latest('redeem_timestamp');
            }

            $pointTransactions = $query->paginate(10)->withQueryString();

            return view('customer.transactions.index', compact(
                'customer',
                'search',
                'type',
                'dateSort',
                'pointTransactions'
            ));
        }

        $query = Transaction::with(['handler', 'creator'])
            ->where('customer_id', $customer->id)
            ->where('status', 'VALID')
            ->whereDate('transaction_date', '>=', $startDate)
            ->whereDate('transaction_date', '<=', $endDate);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', '%' . $search . '%')
                    ->orWhere('notes', 'like', '%' . $search . '%')
                    ->orWhere('total_purchased', 'like', '%' . $search . '%')
                    ->orWhere('points_earned', 'like', '%' . $search . '%');
            });
        }

        if ($dateSort === 'oldest') {
            $query->oldest('transaction_date');
        } else {
            $query->latest('transaction_date');
        }

        $transactions = $query->paginate(10)->withQueryString();

        return view('customer.transactions.index', compact(
            'customer',
            'search',
            'type',
            'dateSort',
            'transactions'
        ));
    }

    public function show($id)
    {
        $this->authorizeCustomer();

        $customer = $this->currentCustomer();

        $transaction = Transaction::with(['handler', 'creator'])
            ->where('customer_id', $customer->id)
            ->where('status', 'VALID')
            ->findOrFail($id);

        return view('customer.transactions.show', compact(
            'customer',
            'transaction'
        ));
    }

    public function showRedeem($id)
    {
        $this->authorizeCustomer();

        $customer = $this->currentCustomer();

        $redemption = Redemption::with(['reward', 'decider'])
            ->where('customer_id', $customer->id)
            ->findOrFail($id);

        return view('customer.transactions.redeem-show', compact(
            'customer',
            'redemption'
        ));
    }
}
