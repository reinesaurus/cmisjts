@extends('layouts.internal')

@section('content')

<div class="app-form-breadcrumb">
    <a href="{{ route('internal.users.index') }}">Users</a>
    <span>&gt;</span>
    <span>Tambah User</span>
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
        <a href="{{ route('internal.users.index') }}" class="app-form-back" aria-label="Kembali">&larr;</a>

        <div>
            <h2>Tambah User Internal</h2>
            <p>Masukkan data user internal yang akan diberikan akses ke sistem CMIS.</p>
        </div>

        <span class="badge badge-info">User Baru</span>
    </div>

    <form method="POST" action="{{ route('internal.users.store') }}">
        @csrf

        <div class="app-form-grid">
            <div class="app-form-column">
                <div class="app-form-field">
                    <label>Nama</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama user"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="app-form-field">
                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email user"
                        maxlength="150"
                        required
                    >
                </div>

                <div class="app-form-field">
                    <label>Peran</label>
                    <select name="role" class="form-control" required>
                        <option value="">Pilih peran user</option>
                        @foreach($roles as $role)
                            <option value="{{ $role }}" @selected(old('role') === $role)>
                                {{ $role }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="app-form-column">
                <div class="app-form-field">
                    <label>Password</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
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
                        placeholder="Masukkan ulang password"
                        minlength="6"
                        required
                    >
                </div>
            </div>
        </div>

        <div class="app-form-actions">
            <a href="{{ route('internal.users.index') }}" class="btn-soft">Batal</a>
            <button type="submit" class="btn-primary">Simpan Data</button>
        </div>
    </form>
</div>

@endsection