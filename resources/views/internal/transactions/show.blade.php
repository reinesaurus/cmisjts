@extends('layouts.internal')

@section('content')
    <div class="app-form-breadcrumb">
        <a href="{{ route('internal.transactions.index') }}">Transaksi</a>
        <span>&gt;</span>
        <span>Detail Transaksi</span>
    </div>

    <div class="app-form-card">
        <div class="app-form-header">
            <a href="{{ route('internal.transactions.index') }}" class="app-form-back" aria-label="Kembali">&larr;</a>

            <div>
                <h2>Detail Transaksi Customer</h2>
                <p>Menampilkan rincian transaksi customer dan poin yang diperoleh.</p>
            </div>

            @if ($transaction->status === 'VALID')
                <span class="badge badge-success">Valid</span>
            @else
                <span class="badge badge-danger">Diarsipkan</span>
            @endif

        </div>

        <div class="detail-list">
            <div class="detail-row">
                <div class="detail-label">ID</div>
                <div class="detail-value">TRX-{{ str_pad($transaction->id, 4, '0', STR_PAD_LEFT) }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">ID Invoice</div>
                <div class="detail-value">{{ $transaction->invoice_number ?? '-' }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Customer</div>
                <div class="detail-value">{{ $transaction->customer->user->name ?? '-' }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Ditangani Oleh</div>
                <div class="detail-value">{{ $transaction->handler->name ?? '-' }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Catatan</div>
                <div class="detail-value detail-description">{{ $transaction->notes ?? '-' }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Dibuat Oleh</div>
                <div class="detail-value">{{ $transaction->creator->name ?? '-' }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Tanggal Transaksi</div>
                <div class="detail-value">
                    {{ $transaction->transaction_date ? $transaction->transaction_date->format('d M Y H:i') : '-' }}
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Total Pembelian</div>
                <div class="detail-value">
                    Rp {{ number_format($transaction->total_purchased ?? 0, 0, ',', '.') }}
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Poin Diperoleh</div>
                <div class="detail-value">{{ number_format($transaction->points_earned ?? 0) }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Status</div>
                <div class="detail-value">
                    {{ $transaction->status === 'VALID' ? 'Valid' : 'Diarsipkan' }}
                </div>
            </div>

            <div class="app-form-actions">
                <a href="{{ route('internal.transactions.index') }}" class="btn-soft">Kembali</a>

                @if (auth()->user()->role === 'ADMIN')
                    @if ($transaction->status === 'VALID')
                        <form method="POST" action="{{ route('internal.transactions.archive', $transaction->id) }}"
                            onsubmit="return confirm('Arsipkan transaksi ini?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-warning">Arsip</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('internal.transactions.restore', $transaction->id) }}"
                            onsubmit="return confirm('Aktifkan kembali transaksi ini?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-primary">Aktifkan</button>
                        </form>
                    @endif
                @endif
            </div>
        </div>
    @endsection
