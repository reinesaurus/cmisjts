@extends('layouts.internal')

@section('content')
    <h2 class="page-title">Reward Usulan</h2>

    <div class="card filter-card">
        <form method="GET" action="{{ route('internal.reward-change-requests.index') }}">
            <div class="form-grid">
                <div class="form-group">
                    <label>Cari Pengajuan</label>
                    <input type="text" name="search" class="form-control" value="{{ $search ?? '' }}"
                        placeholder="Cari reward, tipe, status, pengaju, atau deskripsi">
                </div>

                <div class="form-group">
                    <label>Urutkan Tanggal Pengajuan</label>
                    <select name="date_sort" class="form-control">
                        <option value="latest" @selected(($dateSort ?? 'latest') === 'latest')>Terbaru</option>
                        <option value="oldest" @selected(($dateSort ?? '') === 'oldest')>Terlama</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Jenis Pengajuan</label>

                    <details class="app-multiselect">
                        <summary class="app-multiselect-summary" data-placeholder="Pilih Jenis">
                            Pilih Jenis
                        </summary>

                        <div class="app-multiselect-panel">
                            @php
                                $changeTypeOptions = [
                                    'CREATE' => 'Tambah',
                                    'UPDATE' => 'Ubah',
                                    'ARCHIVE' => 'Arsip',
                                ];
                            @endphp

                            @foreach ($changeTypeOptions as $changeValue => $changeLabel)
                                <label class="app-checkbox-item">
                                    <input type="checkbox" name="change_types[]" value="{{ $changeValue }}"
                                        @checked(in_array($changeValue, $changeTypes ?? []))>
                                    <span>{{ $changeLabel }}</span>
                                </label>
                            @endforeach
                        </div>
                    </details>
                </div>

                <div class="form-group">
                    <label>Tipe Reward</label>

                    <details class="app-multiselect">
                        <summary class="app-multiselect-summary" data-placeholder="Pilih Tipe">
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
                    <label>Status Pengajuan</label>
                    <select name="status" class="form-control">
                        <option value="PENDING" @selected(($status ?? 'PENDING') === 'PENDING')>Menunggu Validasi</option>
                        <option value="APPROVED" @selected(($status ?? '') === 'APPROVED')>Disetujui</option>
                        <option value="REJECTED" @selected(($status ?? '') === 'REJECTED')>Ditolak</option>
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
                    <a href="{{ route('internal.reward-change-requests.index') }}" class="btn-soft">Atur Ulang</a>
                </div>
            </div>
        </form>
    </div>
    <div class="card">
        <div class="card-header-row">
            <h3 class="card-title">Daftar Reward Usulan</h3>

            <div class="action-buttons">
                @include('internal.components.export-button', [
                    'type' => 'reward-change-requests',
                    'dateLabel' => 'Tanggal Pengajuan',
                    'statusOptions' => [
                        'PENDING' => 'Menunggu Validasi',
                        'APPROVED' => 'Disetujui',
                        'REJECTED' => 'Ditolak',
                    ],
                    'columns' => [
                        'id' => 'ID Pengajuan',
                        'reward_name' => 'Nama Reward',
                        'change_type' => 'Jenis Usulan',
                        'reward_type' => 'Tipe Reward',
                        'reward_status' => 'Status Reward',
                        'status' => 'Status Pengajuan',
                        'requested_by' => 'Diajukan Oleh',
                        'requested_at' => 'Tanggal Pengajuan',
                        'decided_by' => 'Diputuskan Oleh',
                        'decided_at' => 'Tanggal Keputusan',
                        'point_costs' => 'Harga Poin',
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
                        <th>Reward</th>
                        <th>Jenis Usulan</th>
                        <th>Tipe</th>
                        <th>Diajukan Oleh</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($changeRequests as $changeRequest)
                        <tr>
                            <td>{{ $changeRequests->firstItem() + $loop->index }}</td>
                            <td>{{ $changeRequest->reward_name ?? ($changeRequest->reward->reward_name ?? '-') }}</td>
                            <td>{{ $changeTypeOptions[$changeRequest->change_type] ?? $changeRequest->change_type }}</td>
                            <td>{{ $typeOptions[$changeRequest->reward_type] ?? ($changeRequest->reward_type ?? '-') }}
                            </td>
                            <td>{{ $changeRequest->requester->name ?? '-' }}</td>
                            <td>
                                {{ $changeRequest->requested_at ? $changeRequest->requested_at->format('d M Y H:i') : '-' }}
                            </td>
                            <td>
                                @if ($changeRequest->status === 'PENDING')
                                    <span class="badge badge-warning">Menunggu Validasi</span>
                                @elseif($changeRequest->status === 'APPROVED')
                                    <span class="badge badge-success">Disetujui</span>
                                @else
                                    <span class="badge badge-danger">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('internal.reward-change-requests.show', $changeRequest->id) }}"
                                        class="btn-soft">
                                        Detail
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-state">Data pengajuan reward tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $changeRequests->links('vendor.pagination.app') }}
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
                        summary.dataset.placeholder || 'Pilih';
                }

                checkboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', updateSummary);
                });

                updateSummary();
            });
        });
    </script>
@endsection
