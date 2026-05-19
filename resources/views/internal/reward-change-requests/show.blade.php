@extends('layouts.internal')

@section('content')

    @php
        $changeBadge =
            [
                'CREATE' => 'badge-success',
                'UPDATE' => 'badge-info',
                'ARCHIVE' => 'badge-danger',
            ][$changeRequest->change_type] ?? 'badge-info';

        $statusBadge =
            [
                'PENDING' => 'badge-warning',
                'APPROVED' => 'badge-success',
                'REJECTED' => 'badge-danger',
            ][$changeRequest->status] ?? 'badge-info';

        $typeNames = [
            'PROMO' => 'Promo',
            'DISCOUNT' => 'Diskon',
            'CASHBACK' => 'Cashback',
            'FREEBIE' => 'Freebie',
            'OTHER' => 'Lainnya',
        ];

        $rewardStatusNames = [
            'ACTIVE' => 'Aktif',
            'INACTIVE' => 'Tidak Aktif',
        ];
    @endphp

    <h2 class="page-title">Detail Pengajuan Reward</h2>

    <div class="card">
        <div class="action-buttons" style="justify-content:space-between; margin-bottom:16px;">
            <h3 class="card-title" style="margin-bottom:0;">Ringkasan Pengajuan</h3>

            <div class="action-buttons">
                <span class="badge {{ $changeBadge }}">{{ $changeRequest->change_type_name }}</span>
                <span class="badge {{ $statusBadge }}">{{ $changeRequest->status_name }}</span>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="data-table">
                <tbody>
                    <tr>
                        <th>Jenis Pengajuan</th>
                        <td>{{ $changeRequest->change_type_name }}</td>
                    </tr>
                    <tr>
                        <th>Status Pengajuan</th>
                        <td>{{ $changeRequest->status_name }}</td>
                    </tr>
                    <tr>
                        <th>Diajukan Oleh</th>
                        <td>{{ $changeRequest->requester->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Pengajuan</th>
                        <td>{{ $changeRequest->requested_at ? $changeRequest->requested_at->format('d M Y H:i') : '-' }}
                        </td>
                    </tr>
                    <tr>
                        <th>Diputuskan Oleh</th>
                        <td>{{ $changeRequest->decider->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Keputusan</th>
                        <td>{{ $changeRequest->decided_at ? $changeRequest->decided_at->format('d M Y H:i') : '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    @if ($changeRequest->reward)
        <div class="card">
            <h3 class="card-title">Reward Terkait</h3>

            <div class="table-wrapper">
                <table class="data-table">
                    <tbody>
                        <tr>
                            <th>Nama Reward</th>
                            <td>{{ $changeRequest->reward->reward_name }}</td>
                        </tr>
                        <tr>
                            <th>Tipe</th>
                            <td>{{ $typeNames[$changeRequest->reward->reward_type] ?? $changeRequest->reward->reward_type }}
                            </td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>{{ $rewardStatusNames[$changeRequest->reward->reward_status] ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tingkat Membership</th>
                            <td>{{ $changeRequest->reward->eligibleTiers?->pluck('tier_name')->implode(', ') ?: '-' }}
                            </td>
                        </tr>
                        <tr>
                            <th>Deskripsi</th>
                            <td>{{ $changeRequest->reward->description ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Lampiran Gambar</th>
                            <td>
                                @if ($changeRequest->reward->image_path)
                                    <a href="{{ asset('storage/' . $changeRequest->reward->image_path) }}" target="_blank"
                                        class="btn-secondary">
                                        Lihat Gambar
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Harga Poin</th>
                            <td>{{ number_format($changeRequest->reward->point_costs) }}</td>
                        </tr>
                        <tr>
                            <th>Kuota Total Redeem</th>
                            <td>{{ $changeRequest->reward->redeem_amount_limit !== null ? number_format($changeRequest->reward->redeem_amount_limit) : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <th>Batas Redeem per Pelanggan</th>
                            <td>{{ $changeRequest->reward->per_customer_redeem_limit !== null ? number_format($changeRequest->reward->per_customer_redeem_limit) : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <th>Periode Redeem</th>
                            <td>
                                {{ $changeRequest->reward->redeem_start_at ? $changeRequest->reward->redeem_start_at->format('d M Y H:i') : '-' }}
                                -
                                {{ $changeRequest->reward->redeem_end_at ? $changeRequest->reward->redeem_end_at->format('d M Y H:i') : '-' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card">
            <h3 class="card-title">Data Usulan</h3>

            <div class="detail-list">
                <div class="detail-row">
                    <div class="detail-label">Nama Reward</div>
                    <div class="detail-value">{{ $changeRequest->reward_name ?? '-' }}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Tipe</div>
                    <div class="detail-value">
                        {{ $typeNames[$changeRequest->reward_type] ?? ($changeRequest->reward_type ?? '-') }}
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Status Reward</div>
                    <div class="detail-value">
                        {{ $rewardStatusNames[$changeRequest->reward_status] ?? '-' }}
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Tingkat Membership</div>
                    <div class="detail-value">
                        {{ $membershipTierNames ?: '-' }}
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Deskripsi</div>
                    <div class="detail-value detail-description">
                        {{ $changeRequest->description ?? '-' }}
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Lampiran Gambar</div>
                    <div class="detail-value">
                        @if ($changeRequest->image_path)
                            <div class="reward-image-preview">
                                <a href="{{ asset('storage/' . $changeRequest->image_path) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $changeRequest->image_path) }}"
                                        alt="Gambar reward {{ $changeRequest->reward_name }}">
                                </a>

                                <a href="{{ asset('storage/' . $changeRequest->image_path) }}" target="_blank"
                                    class="btn-soft">
                                    Lihat Gambar
                                </a>
                            </div>
                        @else
                            -
                        @endif
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Harga Poin</div>
                    <div class="detail-value">
                        {{ $changeRequest->point_costs !== null ? number_format($changeRequest->point_costs, 2, ',', '.') : '-' }}
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Kuota Total Redeem</div>
                    <div class="detail-value">
                        {{ $changeRequest->redeem_amount_limit !== null ? number_format($changeRequest->redeem_amount_limit) : '-' }}
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Batas Redeem per Pelanggan</div>
                    <div class="detail-value">
                        {{ $changeRequest->per_customer_redeem_limit !== null ? number_format($changeRequest->per_customer_redeem_limit) : '-' }}
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Periode Redeem</div>
                    <div class="detail-value">
                        {{ $changeRequest->redeem_start_at ? $changeRequest->redeem_start_at->format('d M Y H:i') : '-' }}
                        -
                        {{ $changeRequest->redeem_end_at ? $changeRequest->redeem_end_at->format('d M Y H:i') : '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="action-buttons">
        <a href="#" class="btn-soft">Kembali</a>

        @if (auth()->user()->role === 'SPV' && $changeRequest->status === 'PENDING')
            <form method="POST" action="{{ route('internal.reward-change-requests.reject', $changeRequest->id) }}"
                onsubmit="return confirm('Tolak pengajuan reward ini?')">
                @csrf
                <button type="submit" class="btn-secondary">Tolak</button>
            </form>

            <form method="POST" action="{{ route('internal.reward-change-requests.approve', $changeRequest->id) }}"
                onsubmit="return confirm('Setujui pengajuan reward ini?')">
                @csrf
                <button type="submit" class="btn-primary">Setujui</button>
            </form>
        @endif
    </div>

@endsection
