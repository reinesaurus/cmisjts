<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Redemption;
use App\Models\Reward;
use App\Models\RewardChangeRequest;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    private function authorizeRoles(array $roles): void
    {
        if (!auth()->check() || !in_array(auth()->user()->role, $roles)) {
            abort(403, 'Akses ditolak.');
        }
    }

    public function csv(Request $request, string $type)
    {
        $configs = $this->configs();

        if (!isset($configs[$type])) {
            abort(404, 'Data export tidak ditemukan.');
        }

        $config = $configs[$type];

        $this->authorizeRoles($config['roles']);

        $selectedColumns = $request->get('columns', []);

        if (!is_array($selectedColumns) || empty($selectedColumns)) {
            $selectedColumns = array_keys($config['columns']);
        }

        $selectedColumns = array_values(array_intersect(
            $selectedColumns,
            array_keys($config['columns'])
        ));

        if (empty($selectedColumns)) {
            $selectedColumns = array_keys($config['columns']);
        }

        $dateRange = $request->get('date_range', 'last_30_days');

        $startDate = null;
        $endDate = now()->format('Y-m-d');

        if ($dateRange === 'last_7_days') {
            $startDate = now()->subDays(6)->format('Y-m-d');
        }

        if ($dateRange === 'last_30_days') {
            $startDate = now()->subDays(29)->format('Y-m-d');
        }

        if ($dateRange === 'custom') {
            $startDate = $request->get('start_date');
            $endDate = $request->get('end_date') ?: now()->format('Y-m-d');
        }

        $filters = [
            'date_range' => $dateRange,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => $request->get('status'),
        ];

        $rows = $config['query']($filters);

        $fileName = $config['file_name'] . '-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows, $selectedColumns, $config) {
            $handle = fopen('php://output', 'w');

            // BOM UTF-8 supaya CSV lebih aman dibaca Excel
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            $headers = [];

            foreach ($selectedColumns as $columnKey) {
                $headers[] = $config['columns'][$columnKey]['label'];
            }

            fputcsv($handle, $headers);

            foreach ($rows as $row) {
                $data = [];

                foreach ($selectedColumns as $columnKey) {
                    $data[] = $config['columns'][$columnKey]['value']($row);
                }

                fputcsv($handle, $data);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function configs(): array
    {
        return [
            'users' => [
                'roles' => ['SPV'],
                'file_name' => 'data-user-internal',
                'query' => function ($filters) {
                    $query = User::whereIn('role', ['SPV', 'ADMIN', 'SALES']);

                    if (!empty($filters['start_date'])) {
                        $query->whereDate('created_at', '>=', $filters['start_date']);
                    }

                    if (!empty($filters['end_date'])) {
                        $query->whereDate('created_at', '<=', $filters['end_date']);
                    }

                    if (!empty($filters['status'])) {
                        $query->where('status', $filters['status']);
                    }

                    return $query->orderBy('created_at', 'desc')->get();
                },
                'columns' => [
                    'id' => [
                        'label' => 'ID User',
                        'value' => fn($user) => 'USR-' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                    ],
                    'name' => [
                        'label' => 'Nama',
                        'value' => fn($user) => $user->name ?? '-',
                    ],
                    'email' => [
                        'label' => 'Email',
                        'value' => fn($user) => $user->email ?? '-',
                    ],
                    'role' => [
                        'label' => 'Peran',
                        'value' => fn($user) => $user->role ?? '-',
                    ],
                    'status' => [
                        'label' => 'Status',
                        'value' => fn($user) => $user->status === 'ACTIVE' ? 'Aktif' : 'Tidak Aktif',
                    ],
                    'created_at' => [
                        'label' => 'Tanggal Dibuat',
                        'value' => fn($user) => $user->created_at ? $user->created_at->format('d/m/Y H:i') : '-',
                    ],
                    'updated_at' => [
                        'label' => 'Terakhir Diperbarui',
                        'value' => fn($user) => $user->updated_at ? $user->updated_at->format('d/m/Y H:i') : '-',
                    ],
                ],
            ],

            'customers' => [
                'roles' => ['SPV', 'ADMIN', 'SALES'],
                'file_name' => 'data-customer',
                'query' => function ($filters) {
                    $query = Customer::with(['user', 'membershipTier']);

                    if (!empty($filters['start_date'])) {
                        $query->whereDate('created_at', '>=', $filters['start_date']);
                    }

                    if (!empty($filters['end_date'])) {
                        $query->whereDate('created_at', '<=', $filters['end_date']);
                    }

                    if (!empty($filters['status'])) {
                        $query->where('status', $filters['status']);
                    }

                    return $query->orderBy('created_at', 'desc')->get();
                },
                'columns' => [
                    'id' => [
                        'label' => 'ID Customer',
                        'value' => fn($customer) => 'CUS-' . str_pad($customer->id, 4, '0', STR_PAD_LEFT),
                    ],
                    'name' => [
                        'label' => 'Nama',
                        'value' => fn($customer) => $customer->user->name ?? '-',
                    ],
                    'email' => [
                        'label' => 'Email',
                        'value' => fn($customer) => $customer->user->email ?? '-',
                    ],
                    'phone_number' => [
                        'label' => 'No Telepon',
                        'value' => fn($customer) => $customer->phone_number ?? '-',
                    ],
                    'category' => [
                        'label' => 'Kategori',
                        'value' => fn($customer) => $customer->category === 'BADAN_USAHA' ? 'Badan Usaha' : 'Individu',
                    ],
                    'address' => [
                        'label' => 'Alamat',
                        'value' => fn($customer) => $customer->address ?? '-',
                    ],
                    'membership' => [
                        'label' => 'Membership',
                        'value' => fn($customer) => $customer->membershipTier->tier_name ?? '-',
                    ],
                    'points_balance' => [
                        'label' => 'Poin',
                        'value' => fn($customer) => $customer->points_balance ?? 0,
                    ],
                    'status' => [
                        'label' => 'Status',
                        'value' => fn($customer) => $customer->status === 'ACTIVE' ? 'Aktif' : 'Tidak Aktif',
                    ],
                    'created_at' => [
                        'label' => 'Tanggal Dibuat',
                        'value' => fn($customer) => $customer->created_at ? $customer->created_at->format('d/m/Y H:i') : '-',
                    ],
                ],
            ],

            'transactions' => [
                'roles' => ['SPV', 'ADMIN', 'SALES'],
                'file_name' => 'data-transaksi',
                'query' => function ($filters) {
                    $query = Transaction::with(['customer.user', 'creator', 'handler']);

                    if (!empty($filters['start_date'])) {
                        $query->whereDate('transaction_date', '>=', $filters['start_date']);
                    }

                    if (!empty($filters['end_date'])) {
                        $query->whereDate('transaction_date', '<=', $filters['end_date']);
                    }

                    if (!empty($filters['status'])) {
                        $query->where('status', $filters['status']);
                    }

                    return $query->orderBy('transaction_date', 'desc')->get();
                },
                'columns' => [
                    'id' => [
                        'label' => 'ID Transaksi',
                        'value' => fn($transaction) => 'TRX-' . str_pad($transaction->id, 4, '0', STR_PAD_LEFT),
                    ],
                    'invoice_number' => [
                        'label' => 'ID Invoice',
                        'value' => fn($transaction) => $transaction->invoice_number ?? '-',
                    ],
                    'customer' => [
                        'label' => 'Customer',
                        'value' => fn($transaction) => $transaction->customer->user->name ?? '-',
                    ],
                    'customer_email' => [
                        'label' => 'Email Customer',
                        'value' => fn($transaction) => $transaction->customer->user->email ?? '-',
                    ],
                    'handled_by' => [
                        'label' => 'Handled By',
                        'value' => fn($transaction) => $transaction->handler->name ?? '-',
                    ],
                    'created_by' => [
                        'label' => 'Created By',
                        'value' => fn($transaction) => $transaction->creator->name ?? '-',
                    ],
                    'transaction_date' => [
                        'label' => 'Tanggal Transaksi',
                        'value' => fn($transaction) => $transaction->transaction_date ? $transaction->transaction_date->format('d/m/Y H:i') : '-',
                    ],
                    'total_purchased' => [
                        'label' => 'Total Pembelian',
                        'value' => fn($transaction) => $transaction->total_purchased ?? 0,
                    ],
                    'points_earned' => [
                        'label' => 'Poin Diperoleh',
                        'value' => fn($transaction) => $transaction->points_earned ?? 0,
                    ],
                    'status' => [
                        'label' => 'Status',
                        'value' => fn($transaction) => $transaction->status === 'VALID' ? 'Valid' : 'Diarsipkan',
                    ],
                    'notes' => [
                        'label' => 'Catatan',
                        'value' => fn($transaction) => $transaction->notes ?? '-',
                    ],
                ],
            ],

            'rewards' => [
                'roles' => ['SPV', 'ADMIN', 'SALES'],
                'file_name' => 'data-reward',
                'query' => function ($filters) {
                    $query = Reward::with(['creator', 'eligibleTiers']);

                    if (!empty($filters['start_date'])) {
                        $query->whereDate('created_at', '>=', $filters['start_date']);
                    }

                    if (!empty($filters['end_date'])) {
                        $query->whereDate('created_at', '<=', $filters['end_date']);
                    }

                    if (!empty($filters['status'])) {
                        $query->where('reward_status', $filters['status']);
                    }

                    return $query->orderBy('created_at', 'desc')->get();
                },
                'columns' => [
                    'id' => [
                        'label' => 'ID Reward',
                        'value' => fn($reward) => 'RWD-' . str_pad($reward->id, 4, '0', STR_PAD_LEFT),
                    ],
                    'reward_name' => [
                        'label' => 'Nama Reward',
                        'value' => fn($reward) => $reward->reward_name ?? '-',
                    ],
                    'reward_type' => [
                        'label' => 'Tipe',
                        'value' => fn($reward) => $reward->reward_type ?? '-',
                    ],
                    'reward_status' => [
                        'label' => 'Status',
                        'value' => fn($reward) => $reward->reward_status === 'ACTIVE' ? 'Aktif' : 'Tidak Aktif',
                    ],
                    'description' => [
                        'label' => 'Deskripsi',
                        'value' => fn($reward) => $reward->description ?? '-',
                    ],
                    'point_costs' => [
                        'label' => 'Harga Poin',
                        'value' => fn($reward) => $reward->point_costs ?? 0,
                    ],
                    'redeem_amount_limit' => [
                        'label' => 'Kuota Total Redeem',
                        'value' => fn($reward) => $reward->redeem_amount_limit ?? '-',
                    ],
                    'per_customer_redeem_limit' => [
                        'label' => 'Batas Redeem per Pelanggan',
                        'value' => fn($reward) => $reward->per_customer_redeem_limit ?? '-',
                    ],
                    'redeem_start_at' => [
                        'label' => 'Mulai Redeem',
                        'value' => fn($reward) => $reward->redeem_start_at ? $reward->redeem_start_at->format('d/m/Y H:i') : '-',
                    ],
                    'redeem_end_at' => [
                        'label' => 'Selesai Redeem',
                        'value' => fn($reward) => $reward->redeem_end_at ? $reward->redeem_end_at->format('d/m/Y H:i') : '-',
                    ],
                    'eligible_tiers' => [
                        'label' => 'Tingkat Membership',
                        'value' => fn($reward) => $reward->eligibleTiers->pluck('tier_name')->join(', ') ?: '-',
                    ],
                    'created_by' => [
                        'label' => 'Dibuat Oleh',
                        'value' => fn($reward) => $reward->creator->name ?? '-',
                    ],
                ],
            ],

            'reward-change-requests' => [
                'roles' => ['SPV', 'ADMIN'],
                'file_name' => 'data-reward-usulan',
                'query' => function ($filters) {
                    $query = RewardChangeRequest::with(['requester', 'decider']);

                    if (!empty($filters['start_date'])) {
                        $query->whereDate('requested_at', '>=', $filters['start_date']);
                    }

                    if (!empty($filters['end_date'])) {
                        $query->whereDate('requested_at', '<=', $filters['end_date']);
                    }

                    if (!empty($filters['status'])) {
                        $query->where('status', $filters['status']);
                    }

                    return $query->orderBy('requested_at', 'desc')->get();
                },
                'columns' => [
                    'id' => [
                        'label' => 'ID Pengajuan',
                        'value' => fn($item) => 'RCR-' . str_pad($item->id, 4, '0', STR_PAD_LEFT),
                    ],
                    'reward_name' => [
                        'label' => 'Nama Reward',
                        'value' => fn($item) => $item->reward_name ?? '-',
                    ],
                    'change_type' => [
                        'label' => 'Jenis Usulan',
                        'value' => fn($item) => match ($item->change_type) {
                            'CREATE' => 'Tambah',
                            'UPDATE' => 'Ubah',
                            'ARCHIVE' => 'Arsip',
                            default => $item->change_type ?? '-',
                        },
                    ],
                    'reward_type' => [
                        'label' => 'Tipe Reward',
                        'value' => fn($item) => $item->reward_type ?? '-',
                    ],
                    'reward_status' => [
                        'label' => 'Status Reward',
                        'value' => fn($item) => $item->reward_status === 'ACTIVE' ? 'Aktif' : 'Tidak Aktif',
                    ],
                    'status' => [
                        'label' => 'Status Pengajuan',
                        'value' => fn($item) => match ($item->status) {
                            'PENDING' => 'Menunggu Validasi',
                            'APPROVED' => 'Disetujui',
                            'REJECTED' => 'Ditolak',
                            default => $item->status ?? '-',
                        },
                    ],
                    'requested_by' => [
                        'label' => 'Diajukan Oleh',
                        'value' => fn($item) => $item->requester->name ?? '-',
                    ],
                    'requested_at' => [
                        'label' => 'Tanggal Pengajuan',
                        'value' => fn($item) => $item->requested_at ? $item->requested_at->format('d/m/Y H:i') : '-',
                    ],
                    'decided_by' => [
                        'label' => 'Diputuskan Oleh',
                        'value' => fn($item) => $item->decider->name ?? '-',
                    ],
                    'decided_at' => [
                        'label' => 'Tanggal Keputusan',
                        'value' => fn($item) => $item->decided_at ? $item->decided_at->format('d/m/Y H:i') : '-',
                    ],
                    'point_costs' => [
                        'label' => 'Harga Poin',
                        'value' => fn($item) => $item->point_costs ?? 0,
                    ],
                ],
            ],

            'redemption-pending' => [
                'roles' => ['SPV', 'ADMIN', 'SALES'],
                'file_name' => 'data-antrean-redeem',
                'query' => function ($filters) {
                    $query = Redemption::with(['customer.user', 'reward'])
                        ->where('status', 'PENDING');

                    if (!empty($filters['start_date'])) {
                        $query->whereDate('redeem_timestamp', '>=', $filters['start_date']);
                    }

                    if (!empty($filters['end_date'])) {
                        $query->whereDate('redeem_timestamp', '<=', $filters['end_date']);
                    }

                    return $query->orderBy('redeem_timestamp', 'desc')->get();
                },
                'columns' => [
                    'id' => [
                        'label' => 'ID Redeem',
                        'value' => fn($item) => 'RDM-' . str_pad($item->id, 4, '0', STR_PAD_LEFT),
                    ],
                    'customer' => [
                        'label' => 'Customer',
                        'value' => fn($item) => $item->customer->user->name ?? '-',
                    ],
                    'customer_email' => [
                        'label' => 'Email Customer',
                        'value' => fn($item) => $item->customer->user->email ?? '-',
                    ],
                    'reward' => [
                        'label' => 'Reward',
                        'value' => fn($item) => $item->reward->reward_name ?? '-',
                    ],
                    'redeem_timestamp' => [
                        'label' => 'Tanggal Pengajuan',
                        'value' => fn($item) => $item->redeem_timestamp ? $item->redeem_timestamp->format('d/m/Y H:i') : '-',
                    ],
                    'point_cost' => [
                        'label' => 'Poin Digunakan',
                        'value' => fn($item) => $item->point_cost ?? 0,
                    ],
                    'status' => [
                        'label' => 'Status',
                        'value' => fn() => 'Menunggu Validasi',
                    ],
                ],
            ],

            'redemption-history' => [
                'roles' => ['SPV', 'ADMIN', 'SALES'],
                'file_name' => 'data-riwayat-redeem',
                'query' => function ($filters) {
                    $query = Redemption::with(['customer.user', 'reward', 'decider'])
                        ->where('status', '!=', 'PENDING');

                    if (!empty($filters['start_date'])) {
                        $query->whereDate('redeem_timestamp', '>=', $filters['start_date']);
                    }

                    if (!empty($filters['end_date'])) {
                        $query->whereDate('redeem_timestamp', '<=', $filters['end_date']);
                    }

                    if (!empty($filters['status'])) {
                        $query->where('status', $filters['status']);
                    }

                    return $query->orderBy('redeem_timestamp', 'desc')->get();
                },
                'columns' => [
                    'id' => [
                        'label' => 'ID Redeem',
                        'value' => fn($item) => 'RDM-' . str_pad($item->id, 4, '0', STR_PAD_LEFT),
                    ],
                    'customer' => [
                        'label' => 'Customer',
                        'value' => fn($item) => $item->customer->user->name ?? '-',
                    ],
                    'customer_email' => [
                        'label' => 'Email Customer',
                        'value' => fn($item) => $item->customer->user->email ?? '-',
                    ],
                    'reward' => [
                        'label' => 'Reward',
                        'value' => fn($item) => $item->reward->reward_name ?? '-',
                    ],
                    'redeem_timestamp' => [
                        'label' => 'Tanggal Pengajuan',
                        'value' => fn($item) => $item->redeem_timestamp ? $item->redeem_timestamp->format('d/m/Y H:i') : '-',
                    ],
                    'decided_at' => [
                        'label' => 'Tanggal Keputusan',
                        'value' => fn($item) => $item->decided_at ? $item->decided_at->format('d/m/Y H:i') : '-',
                    ],
                    'point_cost' => [
                        'label' => 'Poin Digunakan',
                        'value' => fn($item) => $item->point_cost ?? 0,
                    ],
                    'status' => [
                        'label' => 'Status',
                        'value' => fn($item) => match ($item->status) {
                            'APPROVED' => 'Disetujui',
                            'REJECTED' => 'Ditolak',
                            default => $item->status ?? '-',
                        },
                    ],
                    'decided_by' => [
                        'label' => 'Diputuskan Oleh',
                        'value' => fn($item) => $item->decider->name ?? '-',
                    ],
                ],
            ],
        ];
    }
}
