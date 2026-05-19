@extends('layouts.customer')

@section('content')
    <div class="customer-detail-header">
        <a href="{{ route('customer.rewards.index') }}" class="customer-back-link">
            ←
        </a>

        <div class="customer-detail-heading">
            <h1 class="customer-detail-title">Detail Reward</h1>
            <p class="customer-detail-subtitle">Informasi reward dan ketentuan klaim.</p>
        </div>
    </div>

    <div class="customer-reward-hero">
        @if ($reward->image_path)
            <img src="{{ asset('storage/' . $reward->image_path) }}" alt="{{ $reward->reward_name }}">
        @else
            <div class="customer-reward-hero-placeholder">
                🎁
            </div>
        @endif
    </div>

    <div class="customer-card">
        <div class="customer-reward-detail-header">
            <div>
                <span class="customer-reward-type">
                    {{ match ($reward->reward_type) {
                        'PROMO' => 'Promo',
                        'DISCOUNT' => 'Diskon',
                        'CASHBACK' => 'Cashback',
                        'FREEBIE' => 'Freebie',
                        default => 'Lainnya',
                    } }}
                </span>

                <h2>{{ $reward->reward_name }}</h2>
            </div>

            <div class="customer-reward-point-box">
                <strong>{{ number_format($reward->point_costs ?? 0, 2, ',', '.') }}</strong>
                <span>Poin</span>
            </div>
        </div>

        <p class="customer-reward-description">
            {{ $reward->description ?? 'Tidak ada deskripsi reward.' }}
        </p>
    </div>

    <div class="customer-detail-list">
        <div class="customer-detail-row">
            <div class="customer-detail-label">Status</div>
            <div class="customer-detail-value">
                <span class="customer-badge customer-badge-success">Aktif</span>
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Tingkat Membership</div>
            <div class="customer-detail-value">
                {{ $reward->eligibleTiers->pluck('tier_name')->join(', ') ?: 'Semua Membership' }}
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Membership Anda</div>
            <div class="customer-detail-value">
                {{ $customer->membershipTier->tier_name ?? '-' }}
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Poin Anda</div>
            <div class="customer-detail-value">
                {{ number_format($customer->points_balance ?? 0, 2, ',', '.') }} poin
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Kuota Total</div>
            <div class="customer-detail-value">
                {{ $reward->redeem_amount_limit ?? 'Tidak dibatasi' }}
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Batas per Pelanggan</div>
            <div class="customer-detail-value">
                {{ $reward->per_customer_redeem_limit ?? 'Tidak dibatasi' }}
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Periode Klaim</div>
            <div class="customer-detail-value">
                {{ $reward->redeem_start_at ? $reward->redeem_start_at->format('d M Y H:i') : '-' }}
                -
                {{ $reward->redeem_end_at ? $reward->redeem_end_at->format('d M Y H:i') : '-' }}
            </div>
        </div>
    </div>

    <div class="customer-card">
        <h3 class="customer-section-title">Status Klaim</h3>

        <div class="customer-claim-check-list">
            <div class="customer-claim-check-item {{ $isTierEligible ? 'valid' : 'invalid' }}">
                <span>{{ $isTierEligible ? '✓' : '!' }}</span>
                <p>
                    {{ $isTierEligible ? 'Membership Anda memenuhi syarat.' : 'Membership Anda belum memenuhi syarat.' }}
                </p>
            </div>

            <div class="customer-claim-check-item {{ $hasEnoughPoints ? 'valid' : 'invalid' }}">
                <span>{{ $hasEnoughPoints ? '✓' : '!' }}</span>
                <p>
                    {{ $hasEnoughPoints ? 'Poin Anda cukup untuk klaim reward.' : 'Poin Anda belum cukup untuk klaim reward.' }}
                </p>
            </div>

            <div class="customer-claim-check-item {{ $isInPeriod ? 'valid' : 'invalid' }}">
                <span>{{ $isInPeriod ? '✓' : '!' }}</span>
                <p>
                    {{ $isInPeriod ? 'Reward berada dalam periode klaim.' : 'Reward tidak berada dalam periode klaim.' }}
                </p>
            </div>

            @if ($pendingRedemption)
                <div class="customer-claim-check-item invalid">
                    <span>!</span>
                    <p>Anda sudah memiliki klaim yang menunggu validasi.</p>
                </div>
            @endif

            @if ($hasReachedCustomerLimit)
                <div class="customer-claim-check-item invalid">
                    <span>!</span>
                    <p>Anda sudah mencapai batas klaim reward ini.</p>
                </div>
            @endif

            @if ($hasReachedTotalLimit)
                <div class="customer-claim-check-item invalid">
                    <span>!</span>
                    <p>Kuota klaim reward ini sudah habis.</p>
                </div>
            @endif
        </div>

        @if ($canRedeem)
            <form method="POST" action="{{ route('customer.rewards.redeem', $reward->id) }}"
                onsubmit="return confirm('Ajukan klaim reward ini?')" class="customer-claim-form">
                @csrf
                <button type="submit" class="customer-btn-primary customer-full-button">
                    Klaim Reward
                </button>
            </form>
        @elseif($pendingRedemption)
            <button type="button" class="customer-btn-soft customer-full-button" disabled>
                Menunggu Validasi
            </button>
        @else
            <button type="button" class="customer-btn-soft customer-full-button" disabled>
                Tidak Dapat Diklaim
            </button>
        @endif
    </div>
@endsection
