@extends('layouts.internal')

@section('content')

    <div class="app-form-breadcrumb">
        <a href="{{ route('internal.customers.index') }}">Customers</a>
        <span>&gt;</span>
        <span>Ubah Customer</span>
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
                <h2>Ubah Data Customer</h2>
                <p>Perbarui data customer sesuai kebutuhan sistem.</p>
            </div>

            <span class="badge badge-info">Edit Customer</span>
        </div>

        <form method="POST" action="{{ route('internal.customers.update', $customer->id) }}">
            @csrf
            @method('PUT')

            <div class="app-form-grid">
                <div class="app-form-column">
                    <div class="app-form-field">
                        <label>ID Customer</label>
                        <div class="app-form-readonly app-form-id-preview">
                            CUS-{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}
                        </div>
                    </div>

                    <div class="app-form-field">
                        <label>Nama</label>
                        <input type="text" name="name" class="form-control"
                            value="{{ old('name', $customer->user->name ?? '') }}" placeholder="Masukkan nama customer"
                            maxlength="100" required>
                    </div>

                    <div class="app-form-field">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control"
                            value="{{ old('email', $customer->user->email ?? '') }}" placeholder="Masukkan email customer"
                            maxlength="150" required>
                    </div>

                    <div class="app-form-field">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="ACTIVE" @selected(old('status', $customer->status) === 'ACTIVE')>Aktif</option>
                            <option value="INACTIVE" @selected(old('status', $customer->status) === 'INACTIVE')>Tidak Aktif</option>
                        </select>
                    </div>
                </div>

                <div class="app-form-column">
                    <div class="app-form-field">
                        <label>Kategori</label>
                        <select name="category" class="form-control" required>
                            <option value="">Pilih kategori customer</option>
                            <option value="INDIVIDU" @selected(old('category', $customer->category) === 'INDIVIDU')>Individu</option>
                            <option value="BADAN_USAHA" @selected(old('category', $customer->category) === 'BADAN_USAHA')>Badan Usaha</option>
                        </select>
                    </div>

                    <div class="app-form-field">
                        <label>No. Telp</label>
                        <input type="text" name="phone_number" class="form-control"
                            value="{{ old('phone_number', $customer->phone_number) }}" placeholder="Masukkan nomor telepon"
                            maxlength="30">
                    </div>

                    <div class="app-form-field">
                        <label>Alamat</label>
                        <textarea name="address" class="form-control" placeholder="Masukkan alamat customer">{{ old('address', $customer->address) }}</textarea>
                    </div>

                    <div class="app-form-field">
                        <label>Catatan</label>
                        <textarea name="notes" class="form-control" placeholder="Masukkan catatan tambahan">{{ old('notes', $customer->notes) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="app-form-actions">
                <a href="{{ route('internal.customers.index') }}" class="btn-soft">Batal</a>
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>

@endsection
