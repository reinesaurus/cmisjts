<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Redemption;
use Illuminate\Http\Request;

class RedemptionController extends Controller
{
    private function authorizeRoles(array $roles): void
    {
        if (!auth()->check() || !in_array(auth()->user()->role, $roles)) {
            abort(403, 'Akses ditolak.');
        }
    }

    public function index(Request $request)
    {
        $this->authorizeRoles(['SPV', 'ADMIN', 'SALES']);

        $search = $request->get('search');
        $dateSort = $request->get('date_sort', 'latest');
        $perPage = $request->get('per_page', 10);

        $allowedPerPage = [5, 10, 25, 50];

        if (!in_array((int) $perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query = Redemption::with(['customer.user', 'reward'])
            ->where('status', 'PENDING');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('status', 'like', '%' . $search . '%')
                    ->orWhereHas('customer.user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    })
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

        $redemptions = $query->paginate((int) $perPage)->withQueryString();

        return view('internal.redemption.index', compact(
            'redemptions',
            'search',
            'dateSort',
            'perPage'
        ));
    }

    public function show($id)
    {
        $this->authorizeRoles(['SPV', 'ADMIN', 'SALES']);

        $redemption = Redemption::with([
            'customer.user',
            'customer.membershipTier',
            'reward.eligibleTiers',
            'decider',
        ])->findOrFail($id);

        return view('internal.redemption.show', compact('redemption'));
    }

    public function history(Request $request)
    {
        $this->authorizeRoles(['SPV', 'ADMIN', 'SALES']);

        $search = $request->get('search');
        $status = $request->get('status', 'APPROVED');
        $dateSort = $request->get('date_sort', 'latest');
        $perPage = $request->get('per_page', 10);

        $allowedStatuses = ['APPROVED', 'REJECTED', 'ALL'];
        $allowedPerPage = [5, 10, 25, 50];

        if (!in_array($status, $allowedStatuses)) {
            $status = 'APPROVED';
        }

        if (!in_array((int) $perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query = Redemption::with(['customer.user', 'reward', 'decider'])
            ->where('status', '!=', 'PENDING');

        if ($status !== 'ALL') {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('status', 'like', '%' . $search . '%')
                    ->orWhereHas('customer.user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('reward', function ($rewardQuery) use ($search) {
                        $rewardQuery->where('reward_name', 'like', '%' . $search . '%')
                            ->orWhere('reward_type', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('decider', function ($deciderQuery) use ($search) {
                        $deciderQuery->where('name', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    });
            });
        }

        if ($dateSort === 'oldest') {
            $query->oldest('redeem_timestamp');
        } else {
            $query->latest('redeem_timestamp');
        }

        $redemptions = $query->paginate((int) $perPage)->withQueryString();

        return view('internal.redemption.history', compact(
            'redemptions',
            'search',
            'status',
            'dateSort',
            'perPage'
        ));
    }

    public function approve($id)
    {
        $this->authorizeRoles(['ADMIN']);

        $redemption = Redemption::with('customer')->findOrFail($id);

        if ($redemption->status !== 'PENDING') {
            return redirect()
                ->route('internal.redemption.show', $redemption->id)
                ->with('error', 'Pengajuan redeem ini sudah diproses.');
        }

        $customer = $redemption->customer;

        if (($customer->points_balance ?? 0) < ($redemption->point_cost ?? 0)) {
            return redirect()
                ->route('internal.redemption.show', $redemption->id)
                ->with('error', 'Poin customer tidak cukup untuk menyetujui redeem ini.');
        }

        $customer->update([
            'points_balance' => ($customer->points_balance ?? 0) - ($redemption->point_cost ?? 0),
        ]);

        $redemption->update([
            'status' => 'APPROVED',
            'decided_by' => auth()->id(),
            'decided_at' => now(),
        ]);

        return redirect()
            ->route('internal.redemption.index')
            ->with('success', 'Pengajuan redeem berhasil disetujui.');
    }

    public function reject($id)
    {
        $this->authorizeRoles(['ADMIN']);

        $redemption = Redemption::findOrFail($id);

        if ($redemption->status !== 'PENDING') {
            return redirect()
                ->route('internal.redemption.show', $redemption->id)
                ->with('error', 'Pengajuan redeem ini sudah diproses.');
        }

        $redemption->update([
            'status' => 'REJECTED',
            'decided_by' => auth()->id(),
            'decided_at' => now(),
        ]);

        return redirect()
            ->route('internal.redemption.index')
            ->with('success', 'Pengajuan redeem berhasil ditolak.');
    }

    public function decider()
    {
        return $this->belongsTo(User::class, 'decided_by');
    }
}
