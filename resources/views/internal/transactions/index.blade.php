@extends('layouts.internal')

@section('content')

    <h2 class="page-title">Transaksi</h2>

    <div class="card filter-card">
        <form method="GET" action="{{ route('internal.transactions.index') }}">
            <div class="form-grid">
                <div class="form-group">
                    <label>Cari Transaksi</label>
                    <input type="text" name="search" class="form-control" value="{{ $search ?? '' }}"
                        placeholder="Cari invoice, customer, catatan, dibuat oleh, atau ditangani oleh">
                </div>

                <div class="form-group">
                    <label>Urutkan Tanggal</label>
                    <select name="date_sort" class="form-control">
                        <option value="latest" @selected(($dateSort ?? 'latest') === 'latest')>Terbaru</option>
                        <option value="oldest" @selected(($dateSort ?? '') === 'oldest')>Terlama</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Filter Status</label>
                    <select name="status" class="form-control">
                        <option value="VALID" @selected(($status ?? 'VALID') === 'VALID')>Valid</option>
                        <option value="ARCHIVED" @selected(($status ?? '') === 'ARCHIVED')>Diarsipkan</option>
                        <option value="ALL" @selected(($status ?? '') === 'ALL')>Semua Status</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tampilkan</label>
                    <select name="per_page" class="form-control">
                        <option value="5" @selected((int) ($perPage ?? 10) === 5)>5 data</option>
                        <option value="10" @selected((int) ($perPage ?? 10) === 10)>10 data</option>
                        <option value="25" @selected((int) ($perPage ?? 10) === 25)>25 data</option>
                        <option value="50" @selected((int) ($perPage ?? 10) === 50)>50 data</option>
                    </select>
                </div>

                <div class="form-group" style="display:flex; align-items:end; gap:8px;">
                    <button type="submit" class="btn-primary">Cari</button>
                    <a href="{{ route('internal.transactions.index') }}" class="btn-soft">Atur Ulang</a>
                </div>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-header-row">
            <h3 class="card-title">Daftar Transaksi</h3>

            <div class="action-buttons">
                @include('internal.components.export-button', [
                    'type' => 'transactions',
                    'dateLabel' => 'Tanggal Transaksi',
                    'statusOptions' => [
                        'VALID' => 'Valid',
                        'ARCHIVED' => 'Diarsipkan',
                    ],
                    'columns' => [
                        'id' => 'ID Transaksi',
                        'invoice_number' => 'ID Invoice',
                        'customer' => 'Customer',
                        'customer_email' => 'Email Customer',
                        'handled_by' => 'Handled By',
                        'created_by' => 'Created By',
                        'transaction_date' => 'Tanggal Transaksi',
                        'total_purchased' => 'Total Pembelian',
                        'points_earned' => 'Poin Diperoleh',
                        'status' => 'Status',
                        'notes' => 'Catatan',
                    ],
                ])

                @if (auth()->user()->role === 'ADMIN')
                    <a href="{{ route('internal.transactions.create') }}" class="btn-primary">
                        Tambah Transaksi
                    </a>
                @endif
            </div>
        </div>



        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Invoice</th>
                        <th>Customer</th>
                        <th>Tanggal Transaksi</th>
                        <th>Total Pembelian</th>
                        <th>Poin Diperoleh</th>
                        <th>Dibuat Oleh</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transactions as $transaction)
                        <tr>
                            <td>{{ $transactions->firstItem() + $loop->index }}</td>
                            <td>{{ $transaction->invoice_number ?? '-' }}</td>
                            <td>{{ $transaction->customer->user->name ?? '-' }}</td>
                            <td>
                                {{ $transaction->transaction_date ? $transaction->transaction_date->format('d M Y H:i') : '-' }}
                            </td>
                            <td>
                                Rp {{ number_format($transaction->total_purchased ?? 0, 0, ',', '.') }}
                            </td>
                            <td>{{ number_format($transaction->points_earned ?? 0, 2, ',', '.') }}</td>
                            <td>{{ $transaction->creator->name ?? '-' }}</td>
                            <td>
                                @if ($transaction->status === 'VALID')
                                    <span class="badge badge-success">Valid</span>
                                @else
                                    <span class="badge badge-danger">Diarsipkan</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('internal.transactions.show', $transaction->id) }}" class="btn-soft">
                                        Detail
                                    </a>

                                    @if (auth()->user()->role === 'ADMIN')
                                        @if ($transaction->status === 'VALID')
                                            <form method="POST"
                                                action="{{ route('internal.transactions.archive', $transaction->id) }}"
                                                onsubmit="return confirm('Arsipkan transaksi ini?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn-warning">Arsip</button>
                                            </form>
                                        @else
                                            <form method="POST"
                                                action="{{ route('internal.transactions.restore', $transaction->id) }}"
                                                onsubmit="return confirm('Aktifkan kembali transaksi ini?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn-primary">Aktifkan</button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="empty-state">Data transaksi tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper">
            {{ $transactions->links('vendor.pagination.app') }}
        </div>
    </div>

@endsection
