@extends('layouts.customer')

@section('content')
    <div class="customer-detail-header">
        <a href="{{ route('customer.transactions.index') }}" class="customer-back-link">
            ←
        </a>

        <div class="customer-detail-heading">
            <h1 class="customer-detail-title">Detail Transaksi</h1>
            <p class="customer-detail-subtitle">Informasi detail transaksi customer.</p>
        </div>
    </div>

    <div class="customer-transaction-summary-card">
        <span>Total Pembelian</span>
        <strong>Rp {{ number_format($transaction->total_purchased ?? 0, 0, ',', '.') }}</strong>
        <small>
            Poin diperoleh:
            {{ number_format($transaction->points_earned ?? 0, 2, ',', '.') }}
        </small>
    </div>

    <div class="customer-detail-list">
        <div class="customer-detail-row">
            <div class="customer-detail-label">ID Transaksi</div>
            <div class="customer-detail-value">
                TRX-{{ str_pad($transaction->id, 4, '0', STR_PAD_LEFT) }}
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">ID Invoice</div>
            <div class="customer-detail-value">
                {{ $transaction->invoice_number ?? '-' }}
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Tanggal Transaksi</div>
            <div class="customer-detail-value">
                {{ $transaction->transaction_date ? $transaction->transaction_date->format('d M Y H:i') : '-' }}
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Customer</div>
            <div class="customer-detail-value">
                {{ auth()->user()->name }}
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Email</div>
            <div class="customer-detail-value">
                {{ auth()->user()->email }}
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Ditangani Oleh</div>
            <div class="customer-detail-value">
                {{ $transaction->handler->name ?? '-' }}
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Dibuat Oleh</div>
            <div class="customer-detail-value">
                {{ $transaction->creator->name ?? '-' }}
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Total Pembelian</div>
            <div class="customer-detail-value">
                Rp {{ number_format($transaction->total_purchased ?? 0, 0, ',', '.') }}
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Poin Diperoleh</div>
            <div class="customer-detail-value">
                {{ number_format($transaction->points_earned ?? 0, 2, ',', '.') }}
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Status</div>
            <div class="customer-detail-value">
                <span class="customer-badge customer-badge-success">Valid</span>
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Catatan</div>
            <div class="customer-detail-value">
                {{ $transaction->notes ?? '-' }}
            </div>
        </div>
    </div>

    <div class="customer-help-card">
        <p>Butuh bantuan terkait transaksi ini?</p>
        <a href="mailto:admin@jts.com?subject=Bantuan%20Transaksi%20{{ $transaction->invoice_number }}"
            class="customer-btn-soft">
            Hubungi Admin
        </a>
    </div>
@endsection
