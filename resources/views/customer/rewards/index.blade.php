@extends('layouts.customer')

@section('content')
    <h1 class="customer-page-title">Reward</h1>
    <p class="customer-page-subtitle">
        Pilih reward yang tersedia sesuai poin dan tingkat membership Anda.
    </p>

    <div class="customer-card customer-search-card">
        <form method="GET" action="{{ route('customer.rewards.index') }}" id="rewardSearchForm">
            <div class="customer-search-row">
                <button type="button" class="customer-filter-toggle" data-filter-toggle="rewardFilterPanel">
                    ☰
                </button>

                <div class="customer-search-input-wrap">
                    <input type="text" name="search" class="customer-search-input" value="{{ $search ?? '' }}"
                        placeholder="Cari nama reward, tipe, atau deskripsi" autocomplete="off">
                </div>
            </div>

            <p class="customer-filter-hint">
                Ketik lalu tekan Enter untuk mencari, atau buka filter untuk kategori reward.
            </p>

            <div id="rewardFilterPanel"
                class="customer-filter-panel {{ ($type ?? 'ALL') !== 'ALL' || ($sort ?? 'latest') !== 'latest' ? 'is-open' : '' }}">
                <div class="customer-filter-panel-grid">
                    <div class="customer-filter-two-column">
                        <div class="customer-form-group">
                            <label>Kategori</label>
                            <select name="type" class="customer-form-control">
                                <option value="ALL" @selected(($type ?? 'ALL') === 'ALL')>Semua</option>
                                <option value="PROMO" @selected(($type ?? '') === 'PROMO')>Promo</option>
                                <option value="DISCOUNT" @selected(($type ?? '') === 'DISCOUNT')>Diskon</option>
                                <option value="CASHBACK" @selected(($type ?? '') === 'CASHBACK')>Cashback</option>
                                <option value="FREEBIE" @selected(($type ?? '') === 'FREEBIE')>Freebie</option>
                                <option value="OTHER" @selected(($type ?? '') === 'OTHER')>Lainnya</option>
                            </select>
                        </div>

                        <div class="customer-form-group">
                            <label>Urutkan</label>
                            <select name="sort" class="customer-form-control">
                                <option value="latest" @selected(($sort ?? 'latest') === 'latest')>Terbaru</option>
                                <option value="oldest" @selected(($sort ?? '') === 'oldest')>Terlama</option>
                                <option value="point_low" @selected(($sort ?? '') === 'point_low')>Poin Terendah</option>
                                <option value="point_high" @selected(($sort ?? '') === 'point_high')>Poin Tertinggi</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="customer-filter-panel-actions">
                    <button type="submit" class="customer-btn-primary">
                        Terapkan
                    </button>

                    <a href="{{ route('customer.rewards.index') }}" class="customer-btn-soft">
                        Atur Ulang
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="customer-card">
        <h2 class="customer-section-title">Reward Tersedia</h2>

        <div class="customer-reward-list-grid">
            @forelse($rewards as $reward)
                @php
                    $eligibleTierIds = $reward->eligibleTiers->pluck('id')->toArray();
                    $isTierEligible =
                        empty($eligibleTierIds) || in_array($customer->membership_tier_id, $eligibleTierIds);
                    $hasEnoughPoints = ($customer->points_balance ?? 0) >= ($reward->point_costs ?? 0);
                @endphp

                <a href="{{ route('customer.rewards.show', $reward->id) }}" class="customer-reward-list-card">
                    <div class="customer-reward-list-image">
                        @if ($reward->image_path)
                            <img src="{{ asset('storage/' . $reward->image_path) }}" alt="{{ $reward->reward_name }}">
                        @endif
                    </div>

                    <div class="customer-reward-list-body">
                        <div class="customer-reward-list-top">
                            <span class="customer-reward-type">
                                {{ match ($reward->reward_type) {
                                    'PROMO' => 'Promo',
                                    'DISCOUNT' => 'Diskon',
                                    'CASHBACK' => 'Cashback',
                                    'FREEBIE' => 'Freebie',
                                    default => 'Lainnya',
                                } }}
                            </span>

                            @if ($isTierEligible && $hasEnoughPoints)
                                <span class="customer-badge customer-badge-success">Bisa Klaim</span>
                            @elseif(!$isTierEligible)
                                <span class="customer-badge customer-badge-warning">Tidak Eligible</span>
                            @else
                                <span class="customer-badge customer-badge-info">Poin Kurang</span>
                            @endif
                        </div>

                        <strong>{{ $reward->reward_name }}</strong>

                        <span class="customer-reward-point">
                            {{ number_format($reward->point_costs ?? 0, 2, ',', '.') }} poin
                        </span>

                        <p>
                            {{ \Illuminate\Support\Str::limit($reward->description ?? 'Tidak ada deskripsi.', 70) }}
                        </p>
                    </div>
                </a>
            @empty
                <div class="customer-empty-state">
                    Reward belum tersedia.
                </div>
            @endforelse
        </div>

        @if ($rewards->hasPages())
            <div class="customer-pagination">
                {{ $rewards->links('vendor.pagination.app') }}
            </div>
        @endif
    </div>
@endsection