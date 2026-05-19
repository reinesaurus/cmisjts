@extends('layouts.internal')

@section('content')

<div class="app-form-breadcrumb">
    <a href="{{ route('internal.users.index') }}">Users</a>
    <span>&gt;</span>
    <a href="{{ route('internal.users.show', $user->id) }}">Detail User</a>
    <span>&gt;</span>
    <span>Ganti Password</span>
</div>

@if($errors->any())
    <div class="alert-error">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="app-form-card">
    <div class="app-form-header">
        <a href="{{ route('internal.users.show', $user->id) }}" class="app-form-back" aria-label="Kembali">&larr;</a>

        <div>
            <h2>Ganti Password User</h2>
            <p>Perbarui password untuk akun user internal yang dipilih.</p>
        </div>

        <span class="badge badge-warning">Password</span>
    </div>

    <form method="POST" action="{{ route('internal.users.update-password', $user->id) }}">
        @csrf
        @method('PATCH')

        <div class="app-form-grid">
            <div class="app-form-column">
                <div class="app-form-field">
                    <label>Nama</label>
                    <div class="app-form-readonly app-form-id-preview">
                        {{ $user->name }}
                    </div>
                </div>

                <div class="app-form-field">
                    <label>Email</label>
                    <div class="app-form-readonly app-form-id-preview">
                        {{ $user->email }}
                    </div>
                </div>
            </div>

            <div class="app-form-column">
                <div class="app-form-field">
                    <label>Password Baru</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password baru"
                        minlength="6"
                        required
                    >
                </div>

                <div class="app-form-field">
                    <label>Konfirmasi Password</label>
                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Masukkan ulang password baru"
                        minlength="6"
                        required
                    >
                </div>
            </div>
        </div>

        <div class="app-form-actions">
            <a href="{{ route('internal.users.show', $user->id) }}" class="btn-soft">Batal</a>
            <button type="submit" class="btn-primary">Simpan Password</button>
        </div>
    </form>
</div>

@endsection