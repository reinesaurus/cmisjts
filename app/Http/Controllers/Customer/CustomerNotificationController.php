<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\NotificationState;
use App\Models\Redemption;
use App\Models\Reward;
use App\Models\Transaction;

class CustomerNotificationController extends Controller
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

    public function index()
    {
        $this->authorizeCustomer();

        $customer = $this->currentCustomer();

        $notifications = $this->buildNotifications($customer)
            ->filter(fn($notification) => !$notification['is_deleted'])
            ->values();

        return view('customer.notifications.index', compact(
            'customer',
            'notifications'
        ));
    }

    public function open(string $key)
    {
        $this->authorizeCustomer();

        $customer = $this->currentCustomer();

        $notification = $this->buildNotifications($customer)->firstWhere('key', $key);

        if (!$notification || $notification['is_deleted']) {
            return redirect()
                ->route('customer.notifications.index')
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
        $this->authorizeCustomer();

        $customer = $this->currentCustomer();

        $notifications = $this->buildNotifications($customer)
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
            ->route('customer.notifications.index')
            ->with('success', 'Semua notifikasi berhasil ditandai sebagai dibaca.');
    }

    public function destroy(string $key)
    {
        $this->authorizeCustomer();

        $customer = $this->currentCustomer();

        $notification = $this->buildNotifications($customer)->firstWhere('key', $key);

        if (!$notification) {
            return redirect()
                ->route('customer.notifications.index')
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
            ->route('customer.notifications.index')
            ->with('success', 'Notifikasi berhasil dihapus.');
    }

    private function buildNotifications($customer)
    {
        $notifications = collect();

        $redemptions = Redemption::with(['reward'])
            ->where('customer_id', $customer->id)
            ->latest('redeem_timestamp')
            ->limit(10)
            ->get();

        foreach ($redemptions as $redemption) {
            $statusLabel = match ($redemption->status) {
                'PENDING' => 'Menunggu Validasi',
                'APPROVED' => 'Disetujui',
                'REJECTED' => 'Ditolak',
                default => $redemption->status ?? '-',
            };

            $badgeClass = match ($redemption->status) {
                'PENDING' => 'customer-badge-warning',
                'APPROVED' => 'customer-badge-success',
                'REJECTED' => 'customer-badge-danger',
                default => 'customer-badge-info',
            };

            $title = match ($redemption->status) {
                'PENDING' => 'Pengajuan reward menunggu validasi',
                'APPROVED' => 'Pengajuan reward disetujui',
                'REJECTED' => 'Pengajuan reward ditolak',
                default => 'Update pengajuan reward',
            };

            $notifications->push([
                'key' => 'customer-redeem-' . $redemption->id,
                'type' => 'redeem',
                'reference_id' => $redemption->id,
                'title' => $title,
                'description' => 'Reward ' . ($redemption->reward->reward_name ?? '-') . ' dengan penggunaan ' . number_format($redemption->point_cost ?? 0, 2, ',', '.') . ' poin.',
                'time' => $redemption->redeem_timestamp,
                'time_label' => $redemption->redeem_timestamp ? $redemption->redeem_timestamp->format('d M Y H:i') : '-',
                'badge' => $statusLabel,
                'badge_class' => $badgeClass,
                'url' => route('customer.transactions.redeem.show', $redemption->id),
            ]);
        }

        $transactions = Transaction::where('customer_id', $customer->id)
            ->where('status', 'VALID')
            ->latest('transaction_date')
            ->limit(10)
            ->get();

        foreach ($transactions as $transaction) {
            $notifications->push([
                'key' => 'customer-transaction-' . $transaction->id,
                'type' => 'transaction',
                'reference_id' => $transaction->id,
                'title' => 'Transaksi baru tercatat',
                'description' => 'Invoice ' . ($transaction->invoice_number ?? '-') . ' dengan total Rp ' . number_format($transaction->total_purchased ?? 0, 0, ',', '.') . '. Poin masuk +' . number_format($transaction->points_earned ?? 0, 2, ',', '.') . '.',
                'time' => $transaction->transaction_date,
                'time_label' => $transaction->transaction_date ? $transaction->transaction_date->format('d M Y H:i') : '-',
                'badge' => 'Transaksi',
                'badge_class' => 'customer-badge-info',
                'url' => route('customer.transactions.show', $transaction->id),
            ]);
        }

        $eligibleRewards = Reward::with(['eligibleTiers'])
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
            ->limit(8)
            ->get()
            ->filter(function ($reward) use ($customer) {
                $eligibleTierIds = $reward->eligibleTiers->pluck('id')->toArray();

                $isTierEligible = empty($eligibleTierIds)
                    || in_array($customer->membership_tier_id, $eligibleTierIds);

                $hasEnoughPoints = ($customer->points_balance ?? 0) >= ($reward->point_costs ?? 0);

                return $isTierEligible && $hasEnoughPoints;
            });

        foreach ($eligibleRewards as $reward) {
            $notifications->push([
                'key' => 'customer-reward-' . $reward->id,
                'type' => 'reward',
                'reference_id' => $reward->id,
                'title' => 'Reward tersedia untuk Anda',
                'description' => ($reward->reward_name ?? '-') . ' dapat diklaim dengan ' . number_format($reward->point_costs ?? 0, 2, ',', '.') . ' poin.',
                'time' => $reward->created_at,
                'time_label' => $reward->created_at ? $reward->created_at->format('d M Y H:i') : '-',
                'badge' => 'Reward',
                'badge_class' => 'customer-badge-success',
                'url' => route('customer.rewards.show', $reward->id),
            ]);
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
        $this->authorizeCustomer();

        $customer = $this->currentCustomer();

        $notifications = $this->buildNotifications($customer)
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
            ->route('customer.notifications.index')
            ->with('success', 'Semua notifikasi berhasil dihapus.');
    }
}
