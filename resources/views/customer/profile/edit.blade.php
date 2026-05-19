@extends('layouts.customer')

@section('content')
    <div class="customer-detail-header">
        <a href="{{ route('customer.profile.show') }}" class="customer-back-link">
            ←
        </a>

        <div class="customer-detail-heading">
            <h1 class="customer-detail-title">Edit Profil</h1>
            <p class="customer-detail-subtitle">Perbarui informasi akun customer Anda.</p>
        </div>
    </div>

    <div class="customer-card">
        <form method="POST" action="{{ route('customer.profile.update') }}" class="customer-profile-form">
            @csrf
            @method('PUT')

            <div class="customer-form-group">
                <label>Nama</label>
                <input type="text" name="name" class="customer-form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $user->name) }}" placeholder="Masukkan nama">
                @error('name')
                    <small class="customer-form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="customer-form-group">
                <label>Email</label>
                <input type="email" name="email" class="customer-form-control @error('email') is-invalid @enderror"
                    value="{{ old('email', $user->email) }}" placeholder="Masukkan email">
                @error('email')
                    <small class="customer-form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="customer-form-group">
                <label>No. Telepon</label>
                <input type="text" name="phone_number"
                    class="customer-form-control @error('phone_number') is-invalid @enderror"
                    value="{{ old('phone_number', $customer->phone_number) }}" placeholder="Masukkan no. telepon">
                @error('phone_number')
                    <small class="customer-form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="customer-form-group">
                <label>Alamat</label>
                <textarea name="address" class="customer-form-control @error('address') is-invalid @enderror"
                    placeholder="Masukkan alamat">{{ old('address', $customer->address) }}</textarea>
                @error('address')
                    <small class="customer-form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="customer-form-divider"></div>

            <h2 class="customer-section-title">Ganti Password</h2>
            <p class="customer-muted">
                Kosongkan bagian ini jika tidak ingin mengganti password.
            </p>

            <div class="customer-form-group">
                <label>Password Saat Ini</label>
                <input type="password" name="current_password"
                    class="customer-form-control @error('current_password') is-invalid @enderror"
                    placeholder="Masukkan password saat ini">
                @error('current_password')
                    <small class="customer-form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="customer-form-group">
                <label>Password Baru</label>
                <input type="password" name="new_password"
                    class="customer-form-control @error('new_password') is-invalid @enderror"
                    placeholder="Masukkan password baru">
                @error('new_password')
                    <small class="customer-form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="customer-form-group">
                <label>Konfirmasi Password Baru</label>
                <input type="password" name="new_password_confirmation" class="customer-form-control"
                    placeholder="Ulangi password baru">
            </div>

            <div class="customer-form-actions">
                <a href="{{ route('customer.profile.show') }}" class="customer-btn-soft">
                    Batal
                </a>

                <button type="submit" class="customer-btn-primary">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
