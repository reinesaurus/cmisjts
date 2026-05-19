<?php

namespace App\Http\Controllers\Internal;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Reward;

class RewardController extends Controller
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
        $rewardTypes = $request->get('reward_types', []);
        $status = $request->get('status', 'ACTIVE');
        $nameSort = $request->get('name_sort');
        $dateSort = $request->get('date_sort', 'latest');
        $perPage = $request->get('per_page', 10);

        if (!is_array($rewardTypes)) {
            $rewardTypes = [];
        }

        $allowedTypes = ['PROMO', 'DISCOUNT', 'CASHBACK', 'FREEBIE', 'OTHER'];
        $allowedStatuses = ['ACTIVE', 'INACTIVE', 'ALL'];
        $allowedPerPage = [5, 10, 25, 50];

        if (!in_array($status, $allowedStatuses)) {
            $status = 'ACTIVE';
        }

        if (!in_array((int) $perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query = Reward::with(['creator', 'eligibleTiers']);

        if ($status !== 'ALL') {
            $query->where('reward_status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('reward_name', 'like', '%' . $search . '%')
                    ->orWhere('reward_type', 'like', '%' . $search . '%')
                    ->orWhere('reward_status', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhereHas('creator', function ($creatorQuery) use ($search) {
                        $creatorQuery->where('name', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('eligibleTiers', function ($tierQuery) use ($search) {
                        $tierQuery->where('tier_name', 'like', '%' . $search . '%');
                    });
            });
        }

        if (!empty($rewardTypes)) {
            $filteredTypes = array_intersect($rewardTypes, $allowedTypes);

            if (!empty($filteredTypes)) {
                $query->whereIn('reward_type', $filteredTypes);
            }
        }

        if ($nameSort === 'asc') {
            $query->orderBy('reward_name', 'asc');
        } elseif ($nameSort === 'desc') {
            $query->orderBy('reward_name', 'desc');
        } else {
            if ($dateSort === 'oldest') {
                $query->oldest();
            } else {
                $query->latest();
            }
        }

        $rewards = $query->paginate((int) $perPage)->withQueryString();

        return view('internal.rewards.index', compact(
            'rewards',
            'search',
            'rewardTypes',
            'status',
            'nameSort',
            'dateSort',
            'perPage'
        ));
    }

    public function show(Request $request, $id)
    {
        $this->authorizeRoles(['SPV', 'ADMIN', 'SALES']);

        $reward = Reward::with([
            'eligibleTiers',
            'creator',
            'changeRequests',
            'redemptions',
        ])->findOrFail($id);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Detail reward berhasil diambil.',
                'data' => $reward,
            ]);
        }

        return view('internal.rewards.show', compact('reward'));
    }
}
