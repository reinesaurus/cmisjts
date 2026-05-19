@extends('layouts.internal')

@section('content')
    <h2 class="page-title">Antrean Pending</h2>

    <div class="card filter-card">
        <form method="GET" action="{{ route('internal.redemption.index') }}">
            <div class="form-grid">
                <div class="form-group">
                    <label>Cari Redeem</label>
                    <input type="text" name="search" class="form-control" value="{{ $search ?? '' }}"
                        placeholder="Cari customer, email, reward, atau status">
                </div>

                <div class="form-group">
                    <label>Urutkan Tanggal</label>
                    <select name="date_sort" class="form-control">
                        <option value="latest" @selected(($dateSort ?? 'latest') === 'latest')>Terbaru</option>
                        <option value="oldest" @selected(($dateSort ?? '') === 'oldest')>Terlama</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tampilkan</label>
                    <select name="per_page" class="form-control">
                        <option value="5" @selected((int) ($perPage ?? 10) === 5)>5 data</option>
                        <option value="10" @selected((int) ($perPage ?? 10) === 10)>10 data</option>
                        <option value="25" @selected((int) ($perPage ?? 10) === 25)>25 data</option>
                        <option value="50" @selected((int) ($perPage ?? 10) === 50)>50 data</option>
                    </select>
                </div>

                <div class="form-group" style="display:flex; align-items:end; gap:8px;">
                    <button type="submit" class="btn-primary">Cari</button>
                    <a href="{{ route('internal.redemption.index') }}" class="btn-soft">Atur Ulang</a>
                </div>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-header-row">
            <h3 class="card-title">Daftar Antrean Redeem</h3>

            @include('internal.components.export-button', [
                'type' => 'redemption-pending',
                'dateLabel' => 'Tanggal Pengajuan',
                'columns' => [
                    'id' => 'ID Redeem',
                    'customer' => 'Customer',
                    'customer_email' => 'Email Customer',
                    'reward' => 'Reward',
                    'redeem_timestamp' => 'Tanggal Pengajuan',
                    'point_cost' => 'Poin Digunakan',
                    'status' => 'Status',
                ],
            ])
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
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($redemptions as $redemption)
                        <tr>
                            <td>{{ $redemptions->firstItem() + $loop->index }}</td>
                            <td>
                                <strong>{{ $redemption->customer->user->name ?? '-' }}</strong><br>
                                <span class="table-muted">{{ $redemption->customer->user->email ?? '-' }}</span>
                            </td>
                            <td>{{ $redemption->reward->reward_name ?? '-' }}</td>
                            <td>{{ $redemption->redeem_timestamp ? $redemption->redeem_timestamp->format('d M Y H:i') : '-' }}
                            </td>
                            <td>{{ number_format($redemption->point_cost ?? 0, 2, ',', '.') }}</td>
                            <td>
                                <span class="badge badge-warning">Menunggu Validasi</span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('internal.redemption.show', $redemption->id) }}" class="btn-soft">
                                        Detail
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">Tidak ada antrean redeem pending.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $redemptions->links('vendor.pagination.app') }}
        </div>
    </div>
@endsection
