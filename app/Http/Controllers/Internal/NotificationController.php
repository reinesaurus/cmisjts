<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\NotificationState;
use App\Models\Redemption;
use App\Models\RewardChangeRequest;
use App\Models\Transaction;
use Illuminate\Http\Request;

class NotificationController extends Controller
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

        $role = auth()->user()->role;

        $notifications = $this->buildNotifications()
            ->filter(fn($notification) => !$notification['is_deleted'])
            ->values();

        return view('internal.notifications.index', compact('notifications', 'role'));
    }

    public function open(string $key)
    {
        $this->authorizeRoles(['SPV', 'ADMIN', 'SALES']);

        $notification = $this->buildNotifications()->firstWhere('key', $key);

        if (!$notification || $notification['is_deleted']) {
            return redirect()
                ->route('internal.notifications.index')
                ->with('error', 'Notifikasi tidak ditemukan.');
        }

        NotificationState::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'notification_key' => $notification['key'],
            ],
            [
                'notification_type' => $notification['type'],
                'reference_id' => $notification['reference_id'],
                'read_at' => now(),
                'deleted_at' => null,
            ]
        );

        return redirect($notification['url']);
    }

    public function markAllAsRead()
    {
        $this->authorizeRoles(['SPV', 'ADMIN', 'SALES']);

        $notifications = $this->buildNotifications()
            ->filter(fn($notification) => !$notification['is_deleted']);

        foreach ($notifications as $notification) {
            NotificationState::updateOrCreate(
                [
                    'user_id' => auth()->id(),
                    'notification_key' => $notification['key'],
                ],
                [
                    'notification_type' => $notification['type'],
                    'reference_id' => $notification['reference_id'],
                    'read_at' => now(),
                    'deleted_at' => null,
                ]
            );
        }

        return redirect()
            ->route('internal.notifications.index')
            ->with('success', 'Semua notifikasi berhasil ditandai sebagai dibaca.');
    }

    public function destroy(string $key)
    {
        $this->authorizeRoles(['SPV', 'ADMIN', 'SALES']);

        $notification = $this->buildNotifications()->firstWhere('key', $key);

        if (!$notification) {
            return redirect()
                ->route('internal.notifications.index')
                ->with('error', 'Notifikasi tidak ditemukan.');
        }

        NotificationState::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'notification_key' => $notification['key'],
            ],
            [
                'notification_type' => $notification['type'],
                'reference_id' => $notification['reference_id'],
                'read_at' => $notification['is_read'] ? now() : null,
                'deleted_at' => now(),
            ]
        );

        return redirect()
            ->route('internal.notifications.index')
            ->with('success', 'Notifikasi berhasil dihapus.');
    }

    private function buildNotifications()
    {
        $role = auth()->user()->role;

        $notifications = collect();

        if ($role === 'SPV') {
            $rewardChanges = RewardChangeRequest::with(['requester'])
                ->where('status', 'PENDING')
                ->latest('requested_at')
                ->limit(20)
                ->get();

            foreach ($rewardChanges as $item) {
                $notifications->push([
                    'key' => 'internal-reward-change-' . $item->id,
                    'type' => 'reward_change',
                    'reference_id' => $item->id,
                    'title' => 'Reward usulan menunggu validasi',
                    'description' => ($item->reward_name ?? 'Reward') . ' diajukan oleh ' . ($item->requester->name ?? '-'),
                    'time' => $item->requested_at,
                    'time_label' => $item->requested_at ? $item->requested_at->format('d M Y H:i') : '-',
                    'badge' => 'Menunggu Validasi',
                    'badge_class' => 'badge-warning',
                    'url' => route('internal.reward-change-requests.show', $item->id),
                ]);
            }
        }

        if ($role === 'ADMIN') {
            $redemptions = Redemption::with(['customer.user', 'reward'])
                ->where('status', 'PENDING')
                ->latest('redeem_timestamp')
                ->limit(20)
                ->get();

            foreach ($redemptions as $item) {
                $notifications->push([
                    'key' => 'internal-redemption-' . $item->id,
                    'type' => 'redemption',
                    'reference_id' => $item->id,
                    'title' => 'Pengajuan redeem baru',
                    'description' => ($item->customer->user->name ?? '-') . ' mengajukan redeem ' . ($item->reward->reward_name ?? '-'),
                    'time' => $item->redeem_timestamp,
                    'time_label' => $item->redeem_timestamp ? $item->redeem_timestamp->format('d M Y H:i') : '-',
                    'badge' => 'Perlu Diproses',
                    'badge_class' => 'badge-warning',
                    'url' => route('internal.redemption.show', $item->id),
                ]);
            }
        }

        if ($role === 'SALES') {
            $transactions = Transaction::with(['customer.user', 'creator'])
                ->where('status', 'VALID')
                ->latest('transaction_date')
                ->limit(20)
                ->get();

            foreach ($transactions as $item) {
                $notifications->push([
                    'key' => 'internal-transaction-' . $item->id,
                    'type' => 'transaction',
                    'reference_id' => $item->id,
                    'title' => 'Transaksi customer tercatat',
                    'description' => ($item->customer->user->name ?? '-') . ' memiliki transaksi terbaru dengan invoice ' . ($item->invoice_number ?? '-'),
                    'time' => $item->transaction_date,
                    'time_label' => $item->transaction_date ? $item->transaction_date->format('d M Y H:i') : '-',
                    'badge' => 'Informasi',
                    'badge_class' => 'badge-info',
                    'url' => route('internal.transactions.show', $item->id),
                ]);
            }
        }

        $states = NotificationState::where('user_id', auth()->id())
            ->get()
            ->keyBy('notification_key');

        return $notifications
            ->sortByDesc('time')
            ->values()
            ->map(function ($notification) use ($states) {
                $state = $states->get($notification['key']);

                $notification['is_read'] = $state && $state->read_at !== null;
                $notification['is_deleted'] = $state && $state->deleted_at !== null;

                return $notification;
            });
    }

    public function destroyAll()
    {
        $this->authorizeRoles(['SPV', 'ADMIN', 'SALES']);

        $notifications = $this->buildNotifications()
            ->filter(fn($notification) => !$notification['is_deleted']);

        foreach ($notifications as $notification) {
            NotificationState::updateOrCreate(
                [
                    'user_id' => auth()->id(),
                    'notification_key' => $notification['key'],
                ],
                [
                    'notification_type' => $notification['type'],
                    'reference_id' => $notification['reference_id'],
                    'read_at' => $notification['is_read'] ? now() : null,
                    'deleted_at' => now(),
                ]
            );
        }

        return redirect()
            ->route('internal.notifications.index')
            ->with('success', 'Semua notifikasi berhasil dihapus.');
    }
}
