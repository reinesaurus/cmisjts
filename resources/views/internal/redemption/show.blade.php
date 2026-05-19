@extends('layouts.internal')

@section('content')
    @php
        $statusLabel = [
            'PENDING' => 'Menunggu Validasi',
            'APPROVED' => 'Disetujui',
            'REJECTED' => 'Ditolak',
        ];

        $statusBadge = [
            'PENDING' => 'badge-warning',
            'APPROVED' => 'badge-success',
            'REJECTED' => 'badge-danger',
        ];

        $rewardTypeLabels = [
            'PROMO' => 'Promo',
            'DISCOUNT' => 'Diskon',
            'CASHBACK' => 'Cashback',
            'FREEBIE' => 'Freebie',
            'OTHER' => 'Lainnya',
        ];
    @endphp

    <div class="app-form-breadcrumb">
        <a href="{{ route('internal.redemption.index') }}">Redeem</a>
        <span>&gt;</span>
        <span>Detail Redeem</span>
    </div>

    <div class="app-form-card">
        <div class="app-form-header">
            <a href="{{ $redemption->status === 'PENDING' ? route('internal.redemption.index') : route('internal.redemption.history') }}"
                class="app-form-back" aria-label="Kembali">
                &larr;
            </a>

            <div>
                <h2>Detail Pengajuan Redeem</h2>
                <p>Menampilkan informasi pengajuan penukaran reward customer.</p>
            </div>

            <span class="badge {{ $statusBadge[$redemption->status] ?? 'badge-info' }}">
                {{ $statusLabel[$redemption->status] ?? $redemption->status }}
            </span>
        </div>

        <div class="detail-list">
            <div class="detail-row">
                <div class="detail-label">ID Redeem</div>
                <div class="detail-value">RDM-{{ str_pad($redemption->id, 4, '0', STR_PAD_LEFT) }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Customer</div>
                <div class="detail-value">{{ $redemption->customer->user->name ?? '-' }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Email Customer</div>
                <div class="detail-value">{{ $redemption->customer->user->email ?? '-' }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">No. Telepon</div>
                <div class="detail-value">{{ $redemption->customer->phone_number ?? '-' }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Membership</div>
                <div class="detail-value">{{ $redemption->customer->membershipTier->tier_name ?? '-' }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Reward</div>
                <div class="detail-value">{{ $redemption->reward->reward_name ?? '-' }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Tipe Reward</div>
                <div class="detail-value">
                    {{ $rewardTypeLabels[$redemption->reward->reward_type ?? ''] ?? ($redemption->reward->reward_type ?? '-') }}
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Poin Digunakan</div>
                <div class="detail-value">{{ number_format($redemption->point_cost ?? 0, 2, ',', '.') }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Tanggal Pengajuan</div>
                <div class="detail-value">
                    {{ $redemption->redeem_timestamp ? $redemption->redeem_timestamp->format('d M Y H:i') : '-' }}
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Status</div>
                <div class="detail-value">
                    <span class="badge {{ $statusBadge[$redemption->status] ?? 'badge-info' }}">
                        {{ $statusLabel[$redemption->status] ?? $redemption->status }}
                    </span>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Diputuskan Oleh</div>
                <div class="detail-value">{{ $redemption->decider->name ?? '-' }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Tanggal Keputusan</div>
                <div class="detail-value">
                    {{ $redemption->decided_at ? $redemption->decided_at->format('d M Y H:i') : '-' }}
                </div>
            </div>
        </div>

        <div class="app-form-actions">
            <a href="{{ $redemption->status === 'PENDING' ? route('internal.redemption.index') : route('internal.redemption.history') }}"
                class="btn-soft">
                Kembali
            </a>

            @if (auth()->user()->role === 'ADMIN' && $redemption->status === 'PENDING')
                <form method="POST" action="{{ route('internal.redemption.reject', $redemption->id) }}"
                    onsubmit="return confirm('Tolak pengajuan redeem ini?')">
                    @csrf
                    <button type="submit" class="btn-secondary">Tolak</button>
                </form>

                <form method="POST" action="{{ route('internal.redemption.approve', $redemption->id) }}"
                    onsubmit="return confirm('Setujui pengajuan redeem ini?')">
                    @csrf
                    <button type="submit" class="btn-primary">Setujui</button>
                </form>
            @endif
        </div>
    </div>
@endsection
