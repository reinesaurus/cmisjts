@extends('layouts.internal')

@section('content')

<div class="app-form-breadcrumb">
    <a href="{{ route('internal.users.index') }}">Users</a>
    <span>&gt;</span>
    <span>Detail User</span>
</div>

<div class="app-form-card">
    <div class="app-form-header">
        <a href="{{ route('internal.users.index') }}" class="app-form-back" aria-label="Kembali">&larr;</a>

        <div>
            <h2>Detail User Internal</h2>
            <p>Menampilkan informasi akun user internal yang terdaftar pada sistem.</p>
        </div>

        @if($user->status === 'ACTIVE')
            <span class="badge badge-success">Aktif</span>
        @else
            <span class="badge badge-danger">Tidak Aktif</span>
        @endif
    </div>

    <div class="detail-list">
        <div class="detail-row">
            <div class="detail-label">ID User</div>
            <div class="detail-value">USR-{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Nama</div>
            <div class="detail-value">{{ $user->name ?? '-' }}</div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Email</div>
            <div class="detail-value">{{ $user->email ?? '-' }}</div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Peran</div>
            <div class="detail-value">{{ $user->role ?? '-' }}</div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Status</div>
            <div class="detail-value">
                {{ $user->status === 'ACTIVE' ? 'Aktif' : 'Tidak Aktif' }}
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Tanggal Dibuat</div>
            <div class="detail-value">
                {{ $user->created_at ? $user->created_at->format('d M Y H:i') : '-' }}
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Terakhir Diperbarui</div>
            <div class="detail-value">
                {{ $user->updated_at ? $user->updated_at->format('d M Y H:i') : '-' }}
            </div>
        </div>
    </div>

    <div class="app-form-actions">
        <a href="{{ route('internal.users.index') }}" class="btn-soft">Kembali</a>
        <a href="{{ route('internal.users.edit', $user->id) }}" class="btn-secondary">Ubah Data</a>
        <a href="{{ route('internal.users.change-password', $user->id) }}" class="btn-primary">Ganti Password</a>
    </div>
</div>

@endsection