@extends('layouts.customer')

@section('content')
    <div class="customer-home-hero">
        <p class="customer-home-greeting">
            Halo, {{ auth()->user()->name }}
        </p>

        <div class="customer-membership-progress-card">
            <div class="customer-point-mini-card">
                <span>Poin</span>
                <strong>{{ number_format($customer->points_balance ?? 0, 2, ',', '.') }}</strong>
            </div>

            <div class="customer-tier-progress-content">
                <div class="customer-tier-progress-header">
                    <span>Membership Saat Ini</span>
                    <strong>{{ $currentTier->tier_name ?? '-' }}</strong>
                </div>

                @if ($nextTier)
                    <h3>Ke Tier {{ $nextTier->tier_name }} Selanjutnya</h3>

                    <p>
                        Rp {{ number_format($totalValidPurchase ?? 0, 0, ',', '.') }}
                        /
                        Rp {{ number_format($nextTier->minimum_annual_purchase ?? 0, 0, ',', '.') }}
                    </p>

                    <div class="customer-progress-track">
                        <div class="customer-progress-fill" style="width: {{ $membershipProgress }}%;"></div>
                    </div>

                    <small>
                        Lakukan pembelian sebesar
                        <strong>Rp {{ number_format($remainingPurchase ?? 0, 0, ',', '.') }}</strong>
                        untuk naik ke tier selanjutnya.
                    </small>
                @else
                    <h3>Tier Membership Tertinggi</h3>

                    <p>
                        Total pembelian valid:
                        Rp {{ number_format($totalValidPurchase ?? 0, 0, ',', '.') }}
                    </p>

                    <div class="customer-progress-track">
                        <div class="customer-progress-fill" style="width: 100%;"></div>
                    </div>

                    <small>
                        Anda sudah berada di tier membership tertinggi.
                    </small>
                @endif
            </div>
        </div>
    </div>

    <div class="customer-card">
        <div class="customer-section-header">
            <h3 class="customer-section-title">Reward Tersedia</h3>

            <a href="{{ route('customer.rewards.index') }}" class="customer-view-more-link">
                Lihat Semua
            </a>
        </div>

        <div class="customer-reward-carousel">
            @forelse($availableRewards as $reward)
                <a href="{{ route('customer.rewards.show', $reward->id) }}" class="customer-reward-carousel-card">
                    <div class="customer-reward-carousel-image">
                        @if ($reward->image_path)
                            <img src="{{ asset('storage/' . $reward->image_path) }}" alt="{{ $reward->reward_name }}">
                        @else
                            <span>🎁</span>
                        @endif
                    </div>

                    <div class="customer-reward-carousel-body">
                        <strong>{{ $reward->reward_name }}</strong>
                        <span>{{ number_format($reward->point_costs ?? 0, 2, ',', '.') }} poin</span>
                    </div>
                </a>
            @empty
                <p class="customer-muted">Belum ada reward tersedia.</p>
            @endforelse
        </div>
    </div>

    <div class="customer-card">
        <h3 class="customer-section-title">Transaksi Terbaru</h3>

        @forelse($latestTransactions as $transaction)
            <a href="{{ route('customer.transactions.show', $transaction->id) }}" class="customer-list-item">
                <div>
                    <strong>{{ $transaction->invoice_number }}</strong>
                    <span>{{ $transaction->transaction_date ? $transaction->transaction_date->format('d M Y') : '-' }}</span>
                </div>
                <span>Rp {{ number_format($transaction->total_purchased ?? 0, 0, ',', '.') }}</span>
            </a>
        @empty
            <p class="customer-muted">Belum ada transaksi.</p>
        @endforelse
    </div>

    <div class="customer-card">
        <h3 class="customer-section-title">Riwayat Redeem</h3>

        @forelse($latestRedemptions as $redeem)
            <a href="{{ route('customer.transactions.redeem.show', $redeem->id) }}" class="customer-list-item">
                <div>
                    <strong>{{ $redeem->reward->reward_name ?? '-' }}</strong>
                    <span>{{ $redeem->redeem_timestamp ? $redeem->redeem_timestamp->format('d M Y') : '-' }}</span>
                </div>

                <span>
                    {{ match ($redeem->status) {
                        'PENDING' => 'Menunggu',
                        'APPROVED' => 'Disetujui',
                        'REJECTED' => 'Ditolak',
                        default => $redeem->status ?? '-',
                    } }}
                </span>
            </a>
        @empty
            <p class="customer-muted">Belum ada riwayat redeem.</p>
        @endforelse
    </div>
@endsection
