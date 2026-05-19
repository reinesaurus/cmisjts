@extends('layouts.customer')

@section('content')

    <h1 class="customer-page-title">Transaksi</h1>
    <p class="customer-page-subtitle">
        Lihat riwayat transaksi pembelian dan transaksi poin reward Anda.
    </p>

    <div class="customer-card">
        <div class="customer-tab-menu">
            <a href="{{ route('customer.transactions.index', array_merge(request()->except('page'), ['type' => 'financial'])) }}"
                class="customer-tab-item {{ ($type ?? 'financial') === 'financial' ? 'active' : '' }}">
                Riwayat Transaksi
            </a>

            <a href="{{ route('customer.transactions.index', array_merge(request()->except('page'), ['type' => 'points'])) }}"
                class="customer-tab-item {{ ($type ?? 'financial') === 'points' ? 'active' : '' }}">
                Riwayat Redeem
            </a>
        </div>
    </div>

    <div class="customer-card customer-search-card">
        <form method="GET" action="{{ route('customer.transactions.index') }}" id="transactionSearchForm">
            <input type="hidden" name="type" value="{{ $type ?? 'financial' }}">

            <div class="customer-search-row">
                <button type="button" class="customer-filter-toggle" data-filter-toggle="transactionFilterPanel">
                    ☰
                </button>

                <div class="customer-search-input-wrap">
                    <input type="text" name="search" class="customer-search-input" value="{{ $search ?? '' }}"
                        placeholder="{{ ($type ?? 'financial') === 'points' ? 'Cari reward, status, atau poin' : 'Cari invoice, catatan, total, atau poin' }}"
                        autocomplete="off">
                </div>
            </div>

            <p class="customer-filter-hint">
                Ketik lalu tekan Enter untuk mencari, atau buka filter untuk opsi tambahan.
            </p>
            <div id="transactionFilterPanel"
                class="customer-filter-panel {{ ($dateRange ?? 'last_30_days') !== 'last_30_days' || request()->has('date_sort') ? 'is-open' : '' }}">
                <div class="customer-filter-panel-grid">
                    <div class="customer-form-group">
                        <label>Rentang Tanggal</label>
                        <select name="date_range" class="customer-form-control customer-date-range-select">
                            <option value="last_7_days" @selected(($dateRange ?? '') === 'last_7_days')>
                                7 Hari Terakhir
                            </option>
                            <option value="last_30_days" @selected(($dateRange ?? 'last_30_days') === 'last_30_days')>
                                30 Hari Terakhir
                            </option>
                            <option value="custom" @selected(($dateRange ?? '') === 'custom')>
                                Pilih Tanggal
                            </option>
                        </select>
                    </div>

                    <div class="customer-custom-date-fields">
                        <div class="customer-filter-two-column">
                            <div class="customer-form-group">
                                <label>Tanggal Mulai</label>
                                <input type="date" name="start_date" class="customer-form-control"
                                    value="{{ request('start_date', $startDate ?? now()->subDays(29)->format('Y-m-d')) }}">
                            </div>

                            <div class="customer-form-group">
                                <label>Tanggal Akhir</label>
                                <input type="date" name="end_date" class="customer-form-control"
                                    value="{{ request('end_date', $endDate ?? now()->format('Y-m-d')) }}">
                            </div>
                        </div>
                    </div>
                    <div class="customer-form-group">
                        <label>Urutkan Tanggal</label>
                        <select name="date_sort" class="customer-form-control">
                            <option value="latest" @selected(($dateSort ?? 'latest') === 'latest')>Terbaru</option>
                            <option value="oldest" @selected(($dateSort ?? '') === 'oldest')>Terlama</option>
                        </select>
                    </div>
                </div>

                <div class="customer-filter-panel-actions">
                    <button type="submit" class="customer-btn-primary">
                        Terapkan
                    </button>

                    <a href="{{ route('customer.transactions.index', ['type' => $type ?? 'financial']) }}"
                        class="customer-btn-soft">
                        Atur Ulang
                    </a>
                </div>
            </div>
        </form>
    </div>

    @if (($type ?? 'financial') === 'points')
        <div class="customer-card">
            <h2 class="customer-section-title">Transaksi Poin</h2>

            <div class="customer-transaction-list">
                @forelse($pointTransactions as $redemption)
                    <a href="{{ route('customer.transactions.redeem.show', $redemption->id) }}"
                        class="customer-transaction-item">
                        <div class="customer-transaction-main">
                            <strong>{{ $redemption->reward->reward_name ?? '-' }}</strong>

                            <span>
                                {{ $redemption->redeem_timestamp ? $redemption->redeem_timestamp->format('d M Y H:i') : '-' }}
                            </span>

                            <small>
                                Status:
                                {{ match ($redemption->status) {
                                    'PENDING' => 'Menunggu Validasi',
                                    'APPROVED' => 'Disetujui',
                                    'REJECTED' => 'Ditolak',
                                    default => $redemption->status ?? '-',
                                } }}
                            </small>
                        </div>

                        <div class="customer-transaction-side">
                            <strong>-{{ number_format($redemption->point_cost ?? 0, 2, ',', '.') }} poin</strong>
                            <span>Detail</span>
                        </div>
                    </a>
                @empty
                    <div class="customer-empty-state">
                        Belum ada transaksi poin.
                    </div>
                @endforelse
            </div>

            @if ($pointTransactions->hasPages())
                <div class="customer-pagination">
                    {{ $pointTransactions->links('vendor.pagination.app') }}
                </div>
            @endif
        </div>
    @else
        <div class="customer-card">
            <h2 class="customer-section-title">Transaksi Keuangan</h2>

            <div class="customer-transaction-list">
                @forelse($transactions as $transaction)
                    <a href="{{ route('customer.transactions.show', $transaction->id) }}"
                        class="customer-transaction-item">
                        <div class="customer-transaction-main">
                            <strong>{{ $transaction->invoice_number ?? '-' }}</strong>

                            <span>
                                {{ $transaction->transaction_date ? $transaction->transaction_date->format('d M Y H:i') : '-' }}
                            </span>

                            <small>
                                Total transaksi:
                                Rp {{ number_format($transaction->total_purchased ?? 0, 0, ',', '.') }}
                            </small>
                        </div>

                        <div class="customer-transaction-side">
                            <strong class="customer-point-in">
                                +{{ number_format($transaction->points_earned ?? 0, 2, ',', '.') }} poin
                            </strong>

                            <span>Detail</span>
                        </div>
                    </a>
                @empty
                    <div class="customer-empty-state">
                        Belum ada transaksi keuangan.
                    </div>
                @endforelse
            </div>

            @if ($transactions->hasPages())
                <div class="customer-pagination">
                    {{ $transactions->links('vendor.pagination.app') }}
                </div>
            @endif
        </div>
    @endif

@endsection
