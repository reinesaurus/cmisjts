@extends('layouts.internal')

@section('content')

    <div class="app-form-breadcrumb">
        <a href="{{ route('internal.customers.index') }}">Customers</a>
        <span>&gt;</span>
        <span>Tambah Customer</span>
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
            <a href="{{ route('internal.customers.index') }}" class="app-form-back" aria-label="Kembali">&larr;</a>

            <div>
                <h2>Tambah Customer Baru</h2>
                <p>Masukkan data customer baru untuk mendukung pengelolaan customer.</p>
            </div>

            <span class="badge badge-info">Customer Baru</span>
        </div>

        <form method="POST" action="{{ route('internal.customers.store') }}">
            @csrf

            <div class="app-form-grid">
                <div class="app-form-column">
                    <div class="app-form-field">
                        <label>Nama</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                            placeholder="Masukkan nama customer" maxlength="100" required>
                    </div>

                    <div class="app-form-field">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                            placeholder="Masukkan email customer" maxlength="150" required>
                    </div>

                    <div class="app-form-field">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password"
                            minlength="6" required>
                    </div>

                    <div class="app-form-field">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control"
                            placeholder="Masukkan ulang password" minlength="6" required>
                    </div>
                </div>

                <div class="app-form-column">
                    <div class="app-form-field">
                        <label>Kategori</label>
                        <select name="category" class="form-control" required>
                            <option value="">Pilih kategori customer</option>
                            <option value="INDIVIDU" @selected(old('category') === 'INDIVIDU')>Individu</option>
                            <option value="BADAN_USAHA" @selected(old('category') === 'BADAN_USAHA')>Badan Usaha</option>
                        </select>
                    </div>

                    <div class="app-form-field">
                        <label>No. Telp</label>
                        <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number') }}"
                            placeholder="Masukkan nomor telepon" maxlength="30">
                    </div>

                    <div class="app-form-field">
                        <label>Alamat</label>
                        <textarea name="address" class="form-control" placeholder="Masukkan alamat customer">{{ old('address') }}</textarea>
                    </div>

                    <div class="app-form-field">
                        <label>Catatan</label>
                        <textarea name="notes" class="form-control" placeholder="Masukkan catatan tambahan">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="app-form-actions">
                <a href="{{ route('internal.customers.index') }}" class="btn-soft">Batal</a>
                <button type="submit" class="btn-primary">Simpan Data</button>
            </div>
        </form>
    </div>

@endsection
