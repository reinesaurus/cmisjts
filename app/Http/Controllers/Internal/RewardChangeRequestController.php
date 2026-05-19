<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\MembershipTier;
use App\Models\Reward;
use App\Models\RewardChangeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RewardChangeRequestController extends Controller
{
    private function authorizeRoles(array $roles): void
    {
        if (!auth()->check() || !in_array(auth()->user()->role, $roles)) {
            abort(403, 'Akses ditolak.');
        }
    }

    public function index(Request $request)
    {
        $this->authorizeRoles(['SPV', 'ADMIN']);

        $search = $request->get('search');
        $changeTypes = $request->get('change_types', []);
        $rewardTypes = $request->get('reward_types', []);
        $status = $request->get('status', 'PENDING');
        $dateSort = $request->get('date_sort', 'latest');
        $perPage = $request->get('per_page', 10);

        if (!is_array($changeTypes)) {
            $changeTypes = [];
        }

        if (!is_array($rewardTypes)) {
            $rewardTypes = [];
        }

        $allowedChangeTypes = ['CREATE', 'UPDATE', 'ARCHIVE'];
        $allowedRewardTypes = ['PROMO', 'DISCOUNT', 'CASHBACK', 'FREEBIE', 'OTHER'];
        $allowedStatuses = ['PENDING', 'APPROVED', 'REJECTED', 'ALL'];
        $allowedPerPage = [5, 10, 25, 50];

        if (!in_array($status, $allowedStatuses)) {
            $status = 'PENDING';
        }

        if (!in_array((int) $perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query = RewardChangeRequest::with(['reward', 'requester', 'decider']);

        if ($status !== 'ALL') {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('reward_name', 'like', '%' . $search . '%')
                    ->orWhere('reward_type', 'like', '%' . $search . '%')
                    ->orWhere('change_type', 'like', '%' . $search . '%')
                    ->orWhere('status', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhereHas('requester', function ($requesterQuery) use ($search) {
                        $requesterQuery->where('name', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('decider', function ($deciderQuery) use ($search) {
                        $deciderQuery->where('name', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    });
            });
        }

        if (!empty($changeTypes)) {
            $filteredChangeTypes = array_intersect($changeTypes, $allowedChangeTypes);

            if (!empty($filteredChangeTypes)) {
                $query->whereIn('change_type', $filteredChangeTypes);
            }
        }

        if (!empty($rewardTypes)) {
            $filteredRewardTypes = array_intersect($rewardTypes, $allowedRewardTypes);

            if (!empty($filteredRewardTypes)) {
                $query->whereIn('reward_type', $filteredRewardTypes);
            }
        }

        if ($dateSort === 'oldest') {
            $query->oldest('requested_at');
        } else {
            $query->latest('requested_at');
        }

        $changeRequests = $query->paginate((int) $perPage)->withQueryString();

        return view('internal.reward-change-requests.index', compact(
            'changeRequests',
            'search',
            'changeTypes',
            'rewardTypes',
            'status',
            'dateSort',
            'perPage'
        ));
    }

    public function create(Request $request)
    {
        $this->authorizeRoles(['ADMIN']);

        $nextRewardId = (Reward::max('id') ?? 0) + 1;

        $allowedChangeTypes = ['CREATE', 'UPDATE', 'ARCHIVE'];
        $changeType = $request->get('change_type', 'CREATE');

        if (!in_array($changeType, $allowedChangeTypes)) {
            $changeType = 'CREATE';
        }

        $selectedRewardId = $request->get('reward_id');
        $selectedReward = null;
        $pendingRequest = null;

        if (in_array($changeType, ['UPDATE', 'ARCHIVE'])) {
            if (!$selectedRewardId) {
                return redirect()
                    ->route('internal.rewards.index')
                    ->with('error', 'Pilih reward dari daftar reward untuk membuat pengajuan ubah atau arsip.');
            }

            $selectedReward = Reward::with('membershipTiers')->findOrFail($selectedRewardId);

            if ($changeType === 'ARCHIVE' && $selectedReward->reward_status !== 'ACTIVE') {
                return redirect()
                    ->route('internal.rewards.index')
                    ->with('error', 'Hanya reward aktif yang bisa diajukan untuk arsip.');
            }

            $pendingRequest = RewardChangeRequest::where('reward_id', $selectedReward->id)
                ->where('change_type', $changeType)
                ->where('status', 'PENDING')
                ->latest()
                ->first();
        }

        $rewards = Reward::orderBy('reward_name')->get();

        $rewardOptions = $rewards->map(function ($reward) {
            return [
                'id' => $reward->id,
                'reward_name' => $reward->reward_name,
                'reward_type' => $reward->reward_type,
                'reward_status' => $reward->reward_status,
                'description' => $reward->description,
                'image_path' => $reward->image_path,
                'point_costs' => $reward->point_costs,
                'redeem_amount_limit' => $reward->redeem_amount_limit,
                'per_customer_redeem_limit' => $reward->per_customer_redeem_limit,
                'redeem_start_at' => $reward->redeem_start_at
                    ? $reward->redeem_start_at->format('Y-m-d\TH:i')
                    : '',
                'redeem_end_at' => $reward->redeem_end_at
                    ? $reward->redeem_end_at->format('Y-m-d\TH:i')
                    : '',
            ];
        })->values();

        $membershipTiers = MembershipTier::orderBy('tier_rank')->get();

        $pendingMembershipTierIds = $pendingRequest?->membership_tier_ids ?? [];

        $selectedRewardMembershipTierIds = $selectedReward
            ? $selectedReward->membershipTiers()
            ->pluck('membership_tiers.id')
            ->map(fn($id) => (int) $id)
            ->values()
            ->all()
            : [];

        $selectedMembershipTierIds = old(
            'membership_tier_ids',
            !empty($pendingMembershipTierIds)
                ? $pendingMembershipTierIds
                : $selectedRewardMembershipTierIds
        );

        return view('internal.reward-change-requests.create', compact(
            'rewards',
            'rewardOptions',
            'changeType',
            'selectedRewardId',
            'selectedReward',
            'pendingRequest',
            'membershipTiers',
            'selectedMembershipTierIds',
            'nextRewardId'
        ));
    }

    public function show(Request $request, $id)
    {
        $this->authorizeRoles(['SPV', 'ADMIN']);

        $changeRequest = RewardChangeRequest::with([
            'reward.membershipTiers',
            'requester',
            'decider',
        ])->findOrFail($id);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Detail pengajuan perubahan reward berhasil diambil.',
                'data' => $changeRequest,
            ]);
        }

        $membershipTierNames = MembershipTier::whereIn(
            'id',
            $changeRequest->membership_tier_ids ?? []
        )
            ->orderBy('tier_rank')
            ->pluck('tier_name')
            ->implode(', ');

        return view('internal.reward-change-requests.show', compact(
            'changeRequest',
            'membershipTierNames'
        ));
    }

    public function store(Request $request)
    {
        $this->authorizeRoles(['ADMIN']);

        $changeType = $request->input('change_type');

        $validated = $request->validate([
            'change_type' => [
                'required',
                Rule::in(['CREATE', 'UPDATE', 'ARCHIVE']),
            ],
            'reward_id' => [
                Rule::requiredIf(in_array($changeType, ['UPDATE', 'ARCHIVE'])),
                'nullable',
                'exists:rewards,id',
            ],
            'reward_name' => [
                Rule::requiredIf(in_array($changeType, ['CREATE', 'UPDATE'])),
                'nullable',
                'string',
                'max:150',
            ],
            'reward_type' => [
                Rule::requiredIf(in_array($changeType, ['CREATE', 'UPDATE'])),
                'nullable',
                Rule::in(['PROMO', 'DISCOUNT', 'CASHBACK', 'FREEBIE', 'OTHER']),
            ],
            'reward_status' => [
                Rule::requiredIf(in_array($changeType, ['CREATE', 'UPDATE'])),
                'nullable',
                Rule::in(['ACTIVE', 'INACTIVE']),
            ],
            'description' => [
                Rule::requiredIf(in_array($changeType, ['CREATE', 'UPDATE'])),
                'nullable',
                'string',
            ],
            'image_file' => ['nullable', 'image', 'max:2048'],
            'membership_tier_ids' => [
                Rule::requiredIf(in_array($changeType, ['CREATE', 'UPDATE'])),
                'nullable',
                'array',
                'min:1',
            ],
            'membership_tier_ids.*' => [
                'integer',
                'exists:membership_tiers,id',
            ],
            'point_costs' => [
                Rule::requiredIf(in_array($changeType, ['CREATE', 'UPDATE'])),
                'nullable',
                'integer',
                'min:0',
            ],
            'redeem_amount_limit' => ['nullable', 'integer', 'min:1'],
            'per_customer_redeem_limit' => ['nullable', 'integer', 'min:1'],
            'redeem_start_at' => ['nullable', 'date'],
            'redeem_end_at' => ['nullable', 'date', 'after_or_equal:redeem_start_at'],
        ]);

        $sourceReward = null;

        $pendingRequest = null;

        if ($validated['change_type'] !== 'CREATE') {
            $sourceReward = Reward::findOrFail($validated['reward_id']);

            if ($validated['change_type'] === 'ARCHIVE' && $sourceReward->reward_status !== 'ACTIVE') {
                $message = 'Hanya reward aktif yang bisa diajukan untuk arsip.';

                if ($request->expectsJson()) {
                    return response()->json(['message' => $message], 422);
                }

                return back()
                    ->withInput()
                    ->with('error', $message);
            }

            $pendingDifferentType = RewardChangeRequest::where('reward_id', $sourceReward->id)
                ->where('status', 'PENDING')
                ->where('change_type', '!=', $validated['change_type'])
                ->exists();

            if ($pendingDifferentType) {
                $message = 'Reward ini masih memiliki pengajuan lain yang menunggu keputusan SPV.';

                if ($request->expectsJson()) {
                    return response()->json(['message' => $message], 422);
                }

                return back()
                    ->withInput()
                    ->with('error', $message);
            }

            $pendingRequest = RewardChangeRequest::where('reward_id', $sourceReward->id)
                ->where('change_type', $validated['change_type'])
                ->where('status', 'PENDING')
                ->latest()
                ->first();
        }

        $imagePath = $pendingRequest->image_path
            ?? $sourceReward?->image_path
            ?? null;

        if ($request->hasFile('image_file')) {
            $imagePath = $request->file('image_file')->store('reward-images', 'public');
        }

        $rewardData = $validated['change_type'] === 'ARCHIVE'
            ? [
                'reward_name' => $sourceReward->reward_name,
                'reward_type' => $sourceReward->reward_type,
                'reward_status' => 'INACTIVE',
                'description' => $sourceReward->description,
                'image_path' => $sourceReward->image_path,
                'point_costs' => $sourceReward->point_costs,
                'redeem_amount_limit' => $sourceReward->redeem_amount_limit,
                'per_customer_redeem_limit' => $sourceReward->per_customer_redeem_limit,
                'membership_tier_ids' => $sourceReward->membershipTiers()
                    ->pluck('membership_tiers.id')
                    ->map(fn($id) => (int) $id)
                    ->values()
                    ->all(),
                'redeem_start_at' => $sourceReward->redeem_start_at,
                'redeem_end_at' => $sourceReward->redeem_end_at,
            ]
            : [
                'reward_name' => $validated['reward_name'],
                'reward_type' => $validated['reward_type'],
                'reward_status' => $validated['reward_status'],
                'description' => $validated['description'],
                'image_path' => $imagePath,
                'point_costs' => $validated['point_costs'],
                'redeem_amount_limit' => $validated['redeem_amount_limit'] ?? null,
                'per_customer_redeem_limit' => $validated['per_customer_redeem_limit'] ?? null,
                'membership_tier_ids' => array_map('intval', $validated['membership_tier_ids'] ?? []),
                'redeem_start_at' => $validated['redeem_start_at'] ?? null,
                'redeem_end_at' => $validated['redeem_end_at'] ?? null,
            ];

        $changeRequestData = [
            'reward_id' => $validated['change_type'] === 'CREATE'
                ? null
                : $sourceReward->id,
            'requested_by' => auth()->id(),
            'decided_by' => null,
            'reward_name' => $rewardData['reward_name'],
            'reward_type' => $rewardData['reward_type'],
            'reward_status' => $rewardData['reward_status'],
            'description' => $rewardData['description'],
            'image_path' => $rewardData['image_path'],
            'point_costs' => $rewardData['point_costs'],
            'redeem_amount_limit' => $rewardData['redeem_amount_limit'],
            'per_customer_redeem_limit' => $rewardData['per_customer_redeem_limit'],
            'membership_tier_ids' => $rewardData['membership_tier_ids'],
            'redeem_start_at' => $rewardData['redeem_start_at'],
            'redeem_end_at' => $rewardData['redeem_end_at'],
            'requested_at' => now(),
            'decided_at' => null,
            'change_type' => $validated['change_type'],
            'status' => 'PENDING',
        ];

        if ($pendingRequest) {
            $pendingRequest->update($changeRequestData);
            $changeRequest = $pendingRequest->fresh();
        } else {
            $changeRequest = RewardChangeRequest::create($changeRequestData);
        }

        $changeRequest->load(['reward', 'requester', 'decider']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $pendingRequest
                    ? 'Pengajuan reward yang masih menunggu berhasil diperbarui.'
                    : 'Pengajuan perubahan reward berhasil dibuat.',
                'data' => $changeRequest,
            ], $pendingRequest ? 200 : 201);
        }

        return redirect()
            ->route('internal.reward-change-requests.show', $changeRequest->id)
            ->with(
                'success',
                $pendingRequest
                    ? 'Pengajuan reward yang masih menunggu berhasil diperbarui.'
                    : 'Pengajuan reward berhasil dibuat dan menunggu validasi SPV.'
            );
    }

    public function approve(Request $request, $id)
    {
        $this->authorizeRoles(['SPV']);

        $changeRequest = RewardChangeRequest::where('status', 'PENDING')
            ->findOrFail($id);

        DB::beginTransaction();

        try {
            if ($changeRequest->change_type === 'CREATE') {
                $reward = Reward::create([
                    'reward_name' => $changeRequest->reward_name,
                    'reward_type' => $changeRequest->reward_type,
                    'reward_status' => $changeRequest->reward_status,
                    'description' => $changeRequest->description,
                    'image_path' => $changeRequest->image_path,
                    'point_costs' => $changeRequest->point_costs,
                    'redeem_amount_limit' => $changeRequest->redeem_amount_limit,
                    'per_customer_redeem_limit' => $changeRequest->per_customer_redeem_limit,
                    'redeem_start_at' => $changeRequest->redeem_start_at,
                    'redeem_end_at' => $changeRequest->redeem_end_at,
                    'created_by' => $changeRequest->requested_by,
                ]);

                $reward->membershipTiers()->sync($changeRequest->membership_tier_ids ?? []);

                $changeRequest->reward_id = $reward->id;
                $changeRequest->save();
            }

            if ($changeRequest->change_type === 'UPDATE') {
                $reward = Reward::findOrFail($changeRequest->reward_id);

                $reward->update([
                    'reward_name' => $changeRequest->reward_name,
                    'reward_type' => $changeRequest->reward_type,
                    'reward_status' => $changeRequest->reward_status,
                    'description' => $changeRequest->description,
                    'image_path' => $changeRequest->image_path,
                    'point_costs' => $changeRequest->point_costs,
                    'redeem_amount_limit' => $changeRequest->redeem_amount_limit,
                    'per_customer_redeem_limit' => $changeRequest->per_customer_redeem_limit,
                    'redeem_start_at' => $changeRequest->redeem_start_at,
                    'redeem_end_at' => $changeRequest->redeem_end_at,
                ]);

                $reward->membershipTiers()->sync($changeRequest->membership_tier_ids ?? []);
            }

            if ($changeRequest->change_type === 'ARCHIVE') {
                $reward = Reward::findOrFail($changeRequest->reward_id);

                $reward->update([
                    'reward_status' => 'INACTIVE',
                ]);
            }

            $changeRequest->update([
                'decided_by' => auth()->id(),
                'decided_at' => now(),
                'status' => 'APPROVED',
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Pengajuan reward gagal disetujui.',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return back()->with('error', 'Pengajuan reward gagal disetujui.');
        }

        $changeRequest = $changeRequest->fresh([
            'reward.membershipTiers',
            'requester',
            'decider',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pengajuan reward berhasil disetujui.',
                'data' => $changeRequest,
            ]);
        }

        return redirect()
            ->route('internal.reward-change-requests.show', $changeRequest->id)
            ->with('success', 'Pengajuan reward berhasil disetujui.');
    }

    public function reject(Request $request, $id)
    {
        $this->authorizeRoles(['SPV']);

        $changeRequest = RewardChangeRequest::where('status', 'PENDING')
            ->findOrFail($id);

        $changeRequest->update([
            'decided_by' => auth()->id(),
            'decided_at' => now(),
            'status' => 'REJECTED',
        ]);

        $changeRequest = $changeRequest->fresh([
            'reward.membershipTiers',
            'requester',
            'decider',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pengajuan reward berhasil ditolak.',
                'data' => $changeRequest,
            ]);
        }

        return redirect()
            ->route('internal.reward-change-requests.show', $changeRequest->id)
            ->with('success', 'Pengajuan reward berhasil ditolak.');
    }
}
