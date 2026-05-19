@extends('layouts.internal')

@section('content')
    <div class="app-form-breadcrumb">
        <a href="{{ route('internal.rewards.index') }}">Rewards</a>
        <span>&gt;</span>
        <span>Detail Reward</span>
    </div>

    <div class="app-form-card">
        <div class="app-form-header">
            <a href="{{ route('internal.rewards.index') }}" class="app-form-back" aria-label="Kembali">&larr;</a>

            <div>
                <h2>Detail Reward</h2>
                <p>Menampilkan informasi reward yang tersedia pada sistem.</p>
            </div>

            @if ($reward->reward_status === 'ACTIVE')
                <span class="badge badge-success">Aktif</span>
            @else
                <span class="badge badge-danger">Tidak Aktif</span>
            @endif
        </div>

        <div class="detail-list">
            <div class="detail-row">
                <div class="detail-label">ID Reward</div>
                <div class="detail-value">RWD-{{ str_pad($reward->id, 4, '0', STR_PAD_LEFT) }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Nama Reward</div>
                <div class="detail-value">{{ $reward->reward_name ?? '-' }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Tipe</div>
                <div class="detail-value">
                    @php
                        $typeLabels = [
                            'PROMO' => 'Promo',
                            'DISCOUNT' => 'Diskon',
                            'CASHBACK' => 'Cashback',
                            'FREEBIE' => 'Freebie',
                            'OTHER' => 'Lainnya',
                        ];
                    @endphp

                    {{ $typeLabels[$reward->reward_type] ?? ($reward->reward_type ?? '-') }}
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Status Reward</div>
                <div class="detail-value">
                    {{ $reward->reward_status === 'ACTIVE' ? 'Aktif' : 'Tidak Aktif' }}
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Tingkat Membership</div>
                <div class="detail-value">
                    @if ($reward->eligibleTiers && $reward->eligibleTiers->count())
                        {{ $reward->eligibleTiers->pluck('tier_name')->join(', ') }}
                    @else
                        -
                    @endif
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Deskripsi</div>
                <div class="detail-value detail-description">{{ $reward->description ?? '-' }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Lampiran Gambar</div>
                <div class="detail-value">
                    @if ($reward->image_path)
                        <div class="reward-image-preview">
                            <a href="{{ asset('storage/' . $reward->image_path) }}" target="_blank">
                                <img src="{{ asset('storage/' . $reward->image_path) }}"
                                    alt="Gambar reward {{ $reward->reward_name }}">
                            </a>

                            <a href="{{ asset('storage/' . $reward->image_path) }}" target="_blank" class="btn-soft">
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
                <div class="detail-value">{{ number_format($reward->point_costs ?? 0, 2, ',', '.') }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Kuota Total Redeem</div>
                <div class="detail-value">
                    {{ $reward->redeem_amount_limit ? number_format($reward->redeem_amount_limit) : '-' }}
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Batas Redeem per Customer</div>
                <div class="detail-value">
                    {{ $reward->per_customer_redeem_limit ? number_format($reward->per_customer_redeem_limit) : '-' }}
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Periode Redeem</div>
                <div class="detail-value">
                    @if ($reward->redeem_start_at && $reward->redeem_end_at)
                        {{ $reward->redeem_start_at->format('d M Y H:i') }}
                        -
                        {{ $reward->redeem_end_at->format('d M Y H:i') }}
                    @else
                        -
                    @endif
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Dibuat Oleh</div>
                <div class="detail-value">{{ $reward->creator->name ?? '-' }}</div>
            </div>
        </div>

        <div class="app-form-actions">
            <a href="{{ route('internal.rewards.index') }}" class="btn-soft">Kembali</a>

            @if (auth()->user()->role === 'ADMIN')
                <a href="{{ route('internal.reward-change-requests.create', ['change_type' => 'UPDATE', 'reward_id' => $reward->id]) }}"
                    class="btn-secondary">
                    Ajukan Perubahan
                </a>

                <a href="{{ route('internal.reward-change-requests.create', ['change_type' => 'ARCHIVE', 'reward_id' => $reward->id]) }}"
                    class="btn-warning">
                    Ajukan Arsip
                </a>
            @endif
        </div>
    </div>
@endsection
