@extends('layouts.customer')

@section('content')
    <div class="customer-detail-header">
        <a href="{{ route('customer.transactions.index', ['type' => 'points']) }}" class="customer-back-link">
            ←
        </a>

        <div class="customer-detail-heading">
            <h1 class="customer-detail-title">Detail Transaksi Poin</h1>
            <p class="customer-detail-subtitle">Informasi klaim reward dan penggunaan poin.</p>
        </div>
    </div>

    <div class="customer-transaction-summary-card">
        <span>Poin Digunakan</span>
        <strong>-{{ number_format($redemption->point_cost ?? 0, 2, ',', '.') }} poin</strong>
        <small>
            {{ match ($redemption->status) {
                'PENDING' => 'Menunggu Validasi',
                'APPROVED' => 'Disetujui',
                'REJECTED' => 'Ditolak',
                default => $redemption->status ?? '-',
            } }}
        </small>
    </div>

    <div class="customer-detail-list">
        <div class="customer-detail-row">
            <div class="customer-detail-label">ID Redeem</div>
            <div class="customer-detail-value">
                RDM-{{ str_pad($redemption->id, 4, '0', STR_PAD_LEFT) }}
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Reward</div>
            <div class="customer-detail-value">
                {{ $redemption->reward->reward_name ?? '-' }}
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Tipe Reward</div>
            <div class="customer-detail-value">
                {{ match ($redemption->reward->reward_type ?? '-') {
                    'PROMO' => 'Promo',
                    'DISCOUNT' => 'Diskon',
                    'CASHBACK' => 'Cashback',
                    'FREEBIE' => 'Freebie',
                    'OTHER' => 'Lainnya',
                    default => '-',
                } }}
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Tanggal Pengajuan</div>
            <div class="customer-detail-value">
                {{ $redemption->redeem_timestamp ? $redemption->redeem_timestamp->format('d M Y H:i') : '-' }}
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Poin Digunakan</div>
            <div class="customer-detail-value">
                {{ number_format($redemption->point_cost ?? 0, 2, ',', '.') }} poin
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Status</div>
            <div class="customer-detail-value">
                @if ($redemption->status === 'APPROVED')
                    <span class="customer-badge customer-badge-success">Disetujui</span>
                @elseif($redemption->status === 'REJECTED')
                    <span class="customer-badge customer-badge-danger">Ditolak</span>
                @else
                    <span class="customer-badge customer-badge-warning">Menunggu Validasi</span>
                @endif
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Diputuskan Oleh</div>
            <div class="customer-detail-value">
                {{ $redemption->decider->name ?? '-' }}
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Tanggal Keputusan</div>
            <div class="customer-detail-value">
                {{ $redemption->decided_at ? $redemption->decided_at->format('d M Y H:i') : '-' }}
            </div>
        </div>
    </div>
@endsection
