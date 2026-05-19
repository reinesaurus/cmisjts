@extends('layouts.internal')

@section('content')

    @php
        $role = $role ?? (auth()->user()->role ?? '-');

        $roleLabel = match ($role) {
            'SPV' => 'SPV Ops',
            'ADMIN' => 'Admin Ops',
            'SALES' => 'Sales',
            default => $role,
        };

        $dashboardPerPage = $dashboardPerPage ?? 5;

        $changeTypeLabels = [
            'CREATE' => 'Tambah',
            'UPDATE' => 'Ubah',
            'ARCHIVE' => 'Arsip',
        ];

        $statusLabels = [
            'PENDING' => 'Menunggu Validasi',
            'APPROVED' => 'Disetujui',
            'REJECTED' => 'Ditolak',
            'ACTIVE' => 'Aktif',
            'INACTIVE' => 'Tidak Aktif',
            'VALID' => 'Valid',
            'ARCHIVED' => 'Diarsipkan',
        ];
    @endphp

    <h2 class="page-title">Dasbord {{ $roleLabel }}</h2>


    @if ($role === 'SPV')
        <h3 class="section-title">Ringkasan Data</h3>

        <div class="stats-grid">
            <div class="stat-card">
                <p>Total Users</p>
                <h2>{{ $totalUsers }}</h2>
            </div>

            <div class="stat-card">
                <p>Total Customer</p>
                <h2>{{ $totalCustomers }}</h2>
            </div>

            <div class="stat-card">
                <p>Reward Usulan Pending</p>
                <h2>{{ $pendingRewardChanges }}</h2>
            </div>

            <div class="stat-card">
                <p>Redeem Pending</p>
                <h2>{{ $pendingRedeem }}</h2>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="card dashboard-info-card">
                <h3 class="card-title">Perlu Diproses</h3>

                <div class="dashboard-info-list">
                    <div class="dashboard-info-item">
                        <span>Reward Usulan Pending</span>
                        <strong>{{ $pendingRewardChanges }}</strong>
                    </div>

                    <div class="dashboard-info-item">
                        <span>User Internal Terbaru</span>
                        <strong>{{ $latestUsers->count() }}</strong>
                    </div>

                    <div class="dashboard-info-item">
                        <span>Ringkasan Aktivitas Sistem</span>
                        <strong>{{ $latestRewardChanges->count() }}</strong>
                    </div>
                </div>
            </div>

            <div class="card dashboard-info-card">
                <h3 class="card-title">User Internal Terbaru</h3>

                <div class="dashboard-mini-list">
                    @forelse ($latestUsers as $user)
                        <div class="dashboard-mini-item">
                            <div>
                                <strong>{{ $user->name ?? '-' }}</strong>
                                <span>{{ $user->email ?? '-' }}</span>
                            </div>

                            <span class="badge badge-info">{{ $user->role ?? '-' }}</span>
                        </div>
                    @empty
                        <div class="empty-state">Data user internal belum tersedia.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header-row">
                <h3 class="card-title">Reward Usulan Terbaru</h3>

                <form method="GET" action="{{ route('internal.dashboard') }}" class="dashboard-page-size-form">
                    <label>Tampilkan</label>
                    <select name="dashboard_per_page" class="form-control" onchange="this.form.submit()">
                        <option value="5" @selected((int) $dashboardPerPage === 5)>5 data</option>
                        <option value="10" @selected((int) $dashboardPerPage === 10)>10 data</option>
                        <option value="25" @selected((int) $dashboardPerPage === 25)>25 data</option>
                    </select>
                </form>
            </div>

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Reward</th>
                            <th>Jenis Usulan</th>
                            <th>Diajukan Oleh</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($latestRewardChanges as $request)
                            <tr>
                                <td>{{ $latestRewardChanges->firstItem() + $loop->index }}</td>
                                <td>{{ $request->reward_name ?? ($request->reward->reward_name ?? '-') }}</td>
                                <td>{{ $changeTypeLabels[$request->change_type] ?? $request->change_type }}</td>
                                <td>{{ $request->requester->name ?? '-' }}</td>
                                <td>{{ $request->requested_at ? $request->requested_at->format('d M Y H:i') : '-' }}</td>
                                <td>
                                    <span class="badge badge-warning">
                                        {{ $statusLabels[$request->status] ?? $request->status }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('internal.reward-change-requests.show', $request->id) }}"
                                        class="btn-soft">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty-state">Tidak ada reward usulan terbaru.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($latestRewardChanges instanceof \Illuminate\Contracts\Pagination\Paginator)
                <div class="pagination-wrapper">
                    {{ $latestRewardChanges->links('vendor.pagination.app') }}
                </div>
            @endif
        </div>
    @endif


    @if ($role === 'ADMIN')
        <h3 class="section-title">Ringkasan Data</h3>

        <div class="stats-grid">
            <div class="stat-card">
                <p>Total Customer</p>
                <h2>{{ $totalCustomers }}</h2>
            </div>

            <div class="stat-card">
                <p>Transaksi Hari Ini</p>
                <h2>{{ $todayTransactions }}</h2>
            </div>

            <div class="stat-card">
                <p>Redeem Pending</p>
                <h2>{{ $pendingRedeem }}</h2>
            </div>

            <div class="stat-card">
                <p>Reward Aktif</p>
                <h2>{{ $activeRewards }}</h2>
            </div>
        </div>

        <div class="card dashboard-action-card">
            <div class="card-header-row">
                <div>
                    <h3 class="card-title">Aksi Cepat</h3>
                    <p class="card-subtitle">Akses cepat untuk pekerjaan operasional Admin Ops.</p>
                </div>
            </div>

            <div class="dashboard-action-list">
                <a href="{{ route('internal.customers.create') }}" class="dashboard-action-item">
                    <span class="dashboard-action-icon">＋</span>
                    <div>
                        <strong>Tambah Customer</strong>
                        <p>Menambahkan data customer baru ke dalam sistem.</p>
                    </div>
                </a>

                <a href="{{ route('internal.transactions.create') }}" class="dashboard-action-item">
                    <span class="dashboard-action-icon">＋</span>
                    <div>
                        <strong>Tambah Transaksi</strong>
                        <p>Mencatat transaksi ringkas customer.</p>
                    </div>
                </a>

                <a href="{{ route('internal.redemption.index') }}" class="dashboard-action-item">
                    <span class="dashboard-action-icon">✓</span>
                    <div>
                        <strong>Lihat Antrean Redeem</strong>
                        <p>Memproses pengajuan redeem yang menunggu validasi.</p>
                    </div>
                </a>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="card dashboard-info-card">
                <h3 class="card-title">Perlu Diproses</h3>

                <div class="dashboard-info-list">
                    <div class="dashboard-info-item">
                        <span>Pengajuan Redeem Pending</span>
                        <strong>{{ $pendingRedeem }}</strong>
                    </div>

                    <div class="dashboard-info-item">
                        <span>Reward Aktif</span>
                        <strong>{{ $activeRewards }}</strong>
                    </div>

                    <div class="dashboard-info-item">
                        <span>Customer Baru / Transaksi Terbaru</span>
                        <strong>{{ $latestCustomers->count() }} / {{ $latestTransactions->count() }}</strong>
                    </div>
                </div>
            </div>

            <div class="card dashboard-info-card">
                <h3 class="card-title">Customer Terbaru</h3>

                <div class="dashboard-mini-list">
                    @forelse ($latestCustomers as $customer)
                        <div class="dashboard-mini-item">
                            <div>
                                <strong>{{ $customer->user->name ?? '-' }}</strong>
                                <span>{{ $customer->user->email ?? '-' }}</span>
                            </div>

                            @if (($customer->status ?? '-') === 'ACTIVE')
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-danger">Tidak Aktif</span>
                            @endif
                        </div>
                    @empty
                        <div class="empty-state">Data customer belum tersedia.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card">
                <div class="card-header-row">
                    <h3 class="card-title">Antrean Redeem Terbaru</h3>

                    <form method="GET" action="{{ route('internal.dashboard') }}" class="dashboard-page-size-form">
                        <label>Tampilkan</label>
                        <select name="dashboard_per_page" class="form-control" onchange="this.form.submit()">
                            <option value="5" @selected((int) $dashboardPerPage === 5)>5 data</option>
                            <option value="10" @selected((int) $dashboardPerPage === 10)>10 data</option>
                            <option value="25" @selected((int) $dashboardPerPage === 25)>25 data</option>
                        </select>
                    </form>
                </div>

                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Customer</th>
                                <th>Reward</th>
                                <th>Tanggal Pengajuan</th>
                                <th>Poin Digunakan</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($latestRedemptions as $redemption)
                                <tr>
                                    <td>{{ $latestRedemptions->firstItem() + $loop->index }}</td>
                                    <td>{{ $redemption->customer->user->name ?? '-' }}</td>
                                    <td>{{ $redemption->reward->reward_name ?? '-' }}</td>
                                    <td>
                                        {{ $redemption->redeem_timestamp ? $redemption->redeem_timestamp->format('d M Y H:i') : '-' }}
                                    </td>
                                    <td>{{ number_format($redemption->point_cost ?? 0) }}</td>
                                    <td>
                                        <span class="badge badge-warning">
                                            {{ $statusLabels[$redemption->status] ?? $redemption->status }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('internal.redemption.show', $redemption->id) }}"
                                            class="btn-soft">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="empty-state">Tidak ada antrean redeem terbaru.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($latestRedemptions instanceof \Illuminate\Contracts\Pagination\Paginator)
                    <div class="pagination-wrapper">
                        {{ $latestRedemptions->links('vendor.pagination.app') }}
                    </div>
                @endif
            </div>
    @endif


    @if ($role === 'SALES')
        <h3 class="section-title">Ringkasan Data</h3>

        <div class="stats-grid">
            <div class="stat-card">
                <p>Total Customer</p>
                <h2>{{ $totalCustomers }}</h2>
            </div>

            <div class="stat-card">
                <p>Customer Aktif</p>
                <h2>{{ $activeCustomers }}</h2>
            </div>

            <div class="stat-card">
                <p>Transaksi Hari Ini</p>
                <h2>{{ $todayTransactions }}</h2>
            </div>

            <div class="stat-card">
                <p>Reward Aktif</p>
                <h2>{{ $activeRewards }}</h2>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="card dashboard-info-card">
                <h3 class="card-title">Informasi Pendukung</h3>

                <div class="dashboard-info-list">
                    <div class="dashboard-info-item">
                        <span>Transaksi Terbaru</span>
                        <strong>{{ $latestTransactions->count() }}</strong>
                    </div>

                    <div class="dashboard-info-item">
                        <span>Customer dengan Aktivitas Terbaru</span>
                        <strong>{{ $latestCustomers->count() }}</strong>
                    </div>

                    <div class="dashboard-info-item">
                        <span>Reward Aktif yang Dapat Diinformasikan</span>
                        <strong>{{ $activeRewards }}</strong>
                    </div>
                </div>
            </div>

            <div class="card dashboard-info-card">
                <h3 class="card-title">Customer Terbaru</h3>

                <div class="dashboard-mini-list">
                    @forelse ($latestCustomers as $customer)
                        <div class="dashboard-mini-item">
                            <div>
                                <strong>{{ $customer->user->name ?? '-' }}</strong>
                                <span>{{ $customer->user->email ?? '-' }}</span>
                            </div>

                            <span class="badge badge-info">
                                {{ $customer->membershipTier->tier_name ?? '-' }}
                            </span>
                        </div>
                    @empty
                        <div class="empty-state">Data customer belum tersedia.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header-row">
                <h3 class="card-title">Transaksi Terbaru</h3>

                <form method="GET" action="{{ route('internal.dashboard') }}" class="dashboard-page-size-form">
                    <label>Tampilkan</label>
                    <select name="dashboard_per_page" class="form-control" onchange="this.form.submit()">
                        <option value="5" @selected((int) $dashboardPerPage === 5)>5 data</option>
                        <option value="10" @selected((int) $dashboardPerPage === 10)>10 data</option>
                        <option value="25" @selected((int) $dashboardPerPage === 25)>25 data</option>
                    </select>
                </form>
            </div>

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Customer</th>
                            <th>Tanggal Transaksi</th>
                            <th>Total Pembelian</th>
                            <th>Poin Diperoleh</th>
                            <th>Dibuat Oleh</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($latestTransactions as $transaction)
                            <tr>
                                <td>{{ $latestTransactions->firstItem() + $loop->index }}</td>
                                <td>{{ $transaction->customer->user->name ?? '-' }}</td>
                                <td>{{ $transaction->transaction_date ? $transaction->transaction_date->format('d M Y') : '-' }}
                                </td>
                                <td>Rp {{ number_format($transaction->total_purchased ?? 0, 0, ',', '.') }}</td>
                                <td>{{ number_format($transaction->points_earned ?? 0) }}</td>
                                <td>{{ $transaction->creator->name ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('internal.transactions.show', $transaction->id) }}"
                                        class="btn-soft">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty-state">Tidak ada transaksi terbaru.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($latestTransactions instanceof \Illuminate\Contracts\Pagination\Paginator)
                <div class="pagination-wrapper">
                    {{ $latestTransactions->links('vendor.pagination.app') }}
                </div>
            @endif
        </div>
    @endif

@endsection
