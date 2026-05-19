@extends('layouts.internal')

@section('content')

    <div class="app-form-breadcrumb">
        <a href="{{ route('internal.customers.index') }}">Customers</a>
        <span>&gt;</span>
        <span>Detail Customer</span>
    </div>

    <div class="app-form-card">
        <div class="app-form-header">
            <a href="{{ route('internal.customers.index') }}" class="app-form-back" aria-label="Kembali">&larr;</a>

            <div>
                <h2>Detail Customer</h2>
                <p>Menampilkan informasi customer yang terdaftar pada sistem.</p>
            </div>

            @if ($customer->status === 'ACTIVE')
                <span class="badge badge-success">Aktif</span>
            @else
                <span class="badge badge-danger">Tidak Aktif</span>
            @endif
        </div>

        <div class="detail-list">
            <div class="detail-row">
                <div class="detail-label">ID Customer</div>
                <div class="detail-value">CUS-{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Nama</div>
                <div class="detail-value">{{ $customer->user->name ?? '-' }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Email</div>
                <div class="detail-value">{{ $customer->user->email ?? '-' }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Kategori</div>
                <div class="detail-value">
                    {{ $customer->category === 'INDIVIDU' ? 'Individu' : 'Badan Usaha' }}
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">No. Telp</div>
                <div class="detail-value">{{ $customer->phone_number ?? '-' }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Tingkat Membership</div>
                <div class="detail-value">{{ $customer->membershipTier->tier_name ?? '-' }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Poin Terkumpul</div>
                <div class="detail-value">{{ number_format($customer->points_balance ?? 0) }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Total Transaksi</div>
                <div class="detail-value">
                    {{ method_exists($customer, 'transactions') ? $customer->transactions->count() : 0 }}
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Alamat</div>
                <div class="detail-value detail-description">{{ $customer->address ?? '-' }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Catatan</div>
                <div class="detail-value detail-description">{{ $customer->notes ?? '-' }}</div>
            </div>
        </div>

        <div class="app-form-actions">
            <a href="{{ route('internal.customers.index') }}" class="btn-soft">Kembali</a>

            @if (auth()->user()->role === 'ADMIN')
                <a href="{{ route('internal.customers.edit', $customer->id) }}" class="btn-secondary">Ubah Data</a>

                @if ($customer->status === 'ACTIVE')
                    <form method="POST" action="{{ route('internal.customers.archive', $customer->id) }}"
                        onsubmit="return confirm('Arsipkan customer ini?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn-warning">Arsip</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('internal.customers.restore', $customer->id) }}"
                        onsubmit="return confirm('Aktifkan kembali customer ini?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn-primary">Aktifkan</button>
                    </form>
                @endif
            @endif
        </div>
    </div>

@endsection
