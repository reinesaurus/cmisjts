@extends('layouts.internal')

@section('content')

    <div class="app-form-breadcrumb">
        <a href="{{ route('internal.users.index') }}">Users</a>
        <span>&gt;</span>
        <span>Ubah User</span>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="app-form-card">
        <div class="app-form-header">
            <a href="{{ route('internal.users.index') }}" class="app-form-back" aria-label="Kembali">&larr;</a>

            <div>
                <h2>Ubah Data User</h2>
                <p>Perbarui data akun user internal sesuai kebutuhan sistem.</p>
            </div>

            <span class="badge badge-info">Edit User</span>
        </div>

        <form method="POST" action="{{ route('internal.users.update', $user->id) }}">
            @csrf
            @method('PUT')

            <div class="app-form-grid">
                <div class="app-form-column">
                    <div class="app-form-field">
                        <label>ID User</label>
                        <div class="app-form-readonly app-form-id-preview">
                            USR-{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}
                        </div>
                    </div>

                    <div class="app-form-field">
                        <label>Nama</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}"
                            placeholder="Masukkan nama user" maxlength="100" required>
                    </div>

                    <div class="app-form-field">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}"
                            placeholder="Masukkan email user" maxlength="150" required>
                    </div>
                </div>

                <div class="app-form-column">
                    <div class="app-form-field">
                        <label>Peran</label>
                        <select name="role" class="form-control" required>
                            <option value="">Pilih peran user</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role }}" @selected(old('role', $user->role) === $role)>
                                    {{ $role }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="app-form-field">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="ACTIVE" @selected(old('status', $user->status) === 'ACTIVE')>
                                Aktif
                            </option>
                            <option value="INACTIVE" @selected(old('status', $user->status) === 'INACTIVE')>
                                Tidak Aktif
                            </option>
                        </select>
                    </div>

                    <div class="app-form-field">
                        <label>Password</label>
                        <div>
                            <a href="{{ route('internal.users.change-password', $user->id) }}" class="btn-soft">
                                Ganti Password
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-form-actions">
                <a href="{{ route('internal.users.index') }}" class="btn-soft">Batal</a>
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>

@endsection
