@extends('layouts.internal')

@section('content')
    <h2 class="page-title">Reward</h2>

    <div class="card filter-card">
        <form method="GET" action="{{ route('internal.rewards.index') }}">
            <div class="form-grid">
                <div class="form-group">
                    <label>Cari Reward</label>
                    <input type="text" name="search" class="form-control" value="{{ $search ?? '' }}"
                        placeholder="Cari nama reward, tipe, status, deskripsi, tier">
                </div>

                <div class="form-group">
                    <label>Urutkan Nama</label>
                    <select name="name_sort" class="form-control">
                        <option value="">Tidak Diurutkan</option>
                        <option value="asc" @selected(($nameSort ?? '') === 'asc')>Nama A-Z</option>
                        <option value="desc" @selected(($nameSort ?? '') === 'desc')>Nama Z-A</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Urutkan Tanggal</label>
                    <select name="date_sort" class="form-control">
                        <option value="latest" @selected(($dateSort ?? 'latest') === 'latest')>Terbaru</option>
                        <option value="oldest" @selected(($dateSort ?? '') === 'oldest')>Terlama</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Filter Tipe</label>

                    <details class="app-multiselect">
                        <summary class="app-multiselect-summary">
                            Pilih Tipe
                        </summary>

                        <div class="app-multiselect-panel">
                            @php
                                $typeOptions = [
                                    'PROMO' => 'Promo',
                                    'DISCOUNT' => 'Diskon',
                                    'CASHBACK' => 'Cashback',
                                    'FREEBIE' => 'Freebie',
                                    'OTHER' => 'Lainnya',
                                ];
                            @endphp

                            @foreach ($typeOptions as $typeValue => $typeLabel)
                                <label class="app-checkbox-item">
                                    <input type="checkbox" name="reward_types[]" value="{{ $typeValue }}"
                                        @checked(in_array($typeValue, $rewardTypes ?? []))>
                                    <span>{{ $typeLabel }}</span>
                                </label>
                            @endforeach
                        </div>
                    </details>
                </div>

                <div class="form-group">
                    <label>Filter Status</label>
                    <select name="status" class="form-control">
                        <option value="ACTIVE" @selected(($status ?? 'ACTIVE') === 'ACTIVE')>Aktif</option>
                        <option value="INACTIVE" @selected(($status ?? '') === 'INACTIVE')>Tidak Aktif</option>
                        <option value="ALL" @selected(($status ?? '') === 'ALL')>Semua Status</option>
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
                    <a href="{{ route('internal.rewards.index') }}" class="btn-soft">Atur Ulang</a>
                </div>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-header-row">
            <h3 class="card-title">Daftar Reward</h3>

            <div class="action-buttons">
                @include('internal.components.export-button', [
                    'type' => 'rewards',
                    'dateLabel' => 'Tanggal Dibuat',
                    'statusOptions' => [
                        'ACTIVE' => 'Aktif',
                        'INACTIVE' => 'Tidak Aktif',
                    ],
                    'columns' => [
                        'id' => 'ID Reward',
                        'reward_name' => 'Nama Reward',
                        'reward_type' => 'Tipe',
                        'reward_status' => 'Status',
                        'description' => 'Deskripsi',
                        'point_costs' => 'Harga Poin',
                        'redeem_amount_limit' => 'Kuota Total Redeem',
                        'per_customer_redeem_limit' => 'Batas Redeem per Pelanggan',
                        'redeem_start_at' => 'Mulai Redeem',
                        'redeem_end_at' => 'Selesai Redeem',
                        'eligible_tiers' => 'Tingkat Membership',
                        'created_by' => 'Dibuat Oleh',
                    ],
                ])

                @if (auth()->user()->role === 'ADMIN')
                    <a href="{{ route('internal.reward-change-requests.create', ['change_type' => 'CREATE']) }}"
                        class="btn-primary">
                        Tambah Reward Usulan
                    </a>
                @endif
            </div>
        </div>



        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Reward</th>
                        <th>Tipe</th>
                        <th>Harga Poin</th>
                        <th>Kuota Total</th>
                        <th>Batas per Pelanggan</th>
                        <th>Periode Redeem</th>
                        <th>Tingkat Berlaku</th>
                        <th>Status</th>
                        <th>Dibuat Oleh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($rewards as $reward)
                        <tr>
                            <td>{{ $rewards->firstItem() + $loop->index }}</td>
                            <td>{{ $reward->reward_name ?? '-' }}</td>
                            <td>{{ $typeOptions[$reward->reward_type] ?? $reward->reward_type }}</td>
                            <td>{{ number_format($reward->point_costs ?? 0, 2, ',', '.') }}</td>
                            <td>{{ $reward->redeem_amount_limit !== null ? number_format($reward->redeem_amount_limit) : '-' }}
                            </td>
                            <td>{{ $reward->per_customer_redeem_limit !== null ? number_format($reward->per_customer_redeem_limit) : '-' }}
                            </td>
                            <td>
                                {{ $reward->redeem_start_at ? $reward->redeem_start_at->format('d M Y') : '-' }}
                                -
                                {{ $reward->redeem_end_at ? $reward->redeem_end_at->format('d M Y') : '-' }}
                            </td>
                            <td>
                                {{ $reward->eligibleTiers->pluck('tier_name')->join(', ') ?: '-' }}
                            </td>
                            <td>
                                @if ($reward->reward_status === 'ACTIVE')
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-danger">Tidak Aktif</span>
                                @endif
                            </td>
                            <td>{{ $reward->creator->name ?? '-' }}</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('internal.rewards.show', $reward->id) }}" class="btn-soft">
                                        Detail
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="empty-state">Data reward tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $rewards->links('vendor.pagination.app') }}
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.app-multiselect').forEach(function(multiselect) {
                const summary = multiselect.querySelector('.app-multiselect-summary');
                const checkboxes = multiselect.querySelectorAll('input[type="checkbox"]');

                function updateSummary() {
                    const selected = Array.from(checkboxes)
                        .filter(checkbox => checkbox.checked)
                        .map(checkbox => checkbox.nextElementSibling.textContent.trim());

                    summary.textContent = selected.length > 0 ?
                        selected.join(', ') :
                        summary.dataset.placeholder || 'Pilih Tipe';
                }

                checkboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', updateSummary);
                });

                updateSummary();
            });
        });
    </script>
@endsection
