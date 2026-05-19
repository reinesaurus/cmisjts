@extends('layouts.internal')

@section('content')

    <h2 class="page-title">Customers</h2>

    <div class="card filter-card">
        <form method="GET" action="{{ route('internal.customers.index') }}">
            <div class="form-grid">
                <div class="form-group">
                    <label>Cari Customer</label>
                    <input type="text" name="search" class="form-control" value="{{ $search ?? '' }}"
                        placeholder="Cari berdasarkan nama, email, nomor telepon, kategori, atau status">
                </div>

                <div class="form-group">
                    <label>Urutkan Nama</label>
                    <select name="name_sort" class="form-control">
                        <option value="">Tidak Diurutkan</option>
                        <option value="asc" @selected(($nameSort ?? '') === 'asc')>Nama A-Z</option>
                        <option value="desc" @selected(($nameSort ?? '') === 'desc')>Nama Z-A</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Urutkan Tanggal</label>
                    <select name="date_sort" class="form-control">
                        <option value="latest" @selected(($dateSort ?? 'latest') === 'latest')>Terbaru</option>
                        <option value="oldest" @selected(($dateSort ?? '') === 'oldest')>Terlama</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Filter Kategori</label>

                    <details class="app-multiselect">
                        <summary class="app-multiselect-summary">
                            Pilih Kategori
                        </summary>

                        <div class="app-multiselect-panel">
                            @foreach (['INDIVIDU', 'BADAN_USAHA'] as $categoryOption)
                                <label class="app-checkbox-item">
                                    <input type="checkbox" name="categories[]" value="{{ $categoryOption }}"
                                        @checked(in_array($categoryOption, $categories ?? []))>
                                    <span>{{ $categoryOption === 'INDIVIDU' ? 'Individu' : 'Badan Usaha' }}</span>
                                </label>
                            @endforeach
                        </div>
                    </details>
                </div>

                <div class="form-group">
                    <label>Filter Status</label>
                    <select name="status" class="form-control">
                        <option value="ACTIVE" @selected(($status ?? 'ACTIVE') === 'ACTIVE')>Aktif</option>
                        <option value="INACTIVE" @selected(($status ?? '') === 'INACTIVE')>Tidak Aktif</option>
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
                    <a href="{{ route('internal.customers.index') }}" class="btn-soft">Atur Ulang</a>
                </div>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-header-row">
            <h3 class="card-title">Daftar Customer</h3>

            <div class="action-buttons">
                @include('internal.components.export-button', [
                    'type' => 'customers',
                    'dateLabel' => 'Tanggal Dibuat',
                    'statusOptions' => [
                        'ACTIVE' => 'Aktif',
                        'INACTIVE' => 'Tidak Aktif',
                    ],
                    'columns' => [
                        'id' => 'ID Customer',
                        'name' => 'Nama',
                        'email' => 'Email',
                        'phone_number' => 'No Telepon',
                        'category' => 'Kategori',
                        'address' => 'Alamat',
                        'membership' => 'Membership',
                        'points_balance' => 'Poin',
                        'status' => 'Status',
                        'created_at' => 'Tanggal Dibuat',
                    ],
                ])

                @if (auth()->user()->role === 'ADMIN')
                    <a href="{{ route('internal.customers.create') }}" class="btn-primary">
                        Tambah Customer
                    </a>
                @endif
            </div>
        </div>



        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. Telp</th>
                        <th>Kategori</th>
                        <th>Membership</th>
                        <th>Poin</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td>{{ $customers->firstItem() + $loop->index }}</td>
                            <td>{{ $customer->user->name ?? '-' }}</td>
                            <td>{{ $customer->user->email ?? '-' }}</td>
                            <td>{{ $customer->phone_number ?? '-' }}</td>
                            <td>{{ $customer->category === 'INDIVIDU' ? 'Individu' : 'Badan Usaha' }}</td>
                            <td>{{ $customer->membershipTier->tier_name ?? '-' }}</td>
                            <td>{{ number_format($customer->points_balance ?? 0) }}</td>
                            <td>
                                @if ($customer->status === 'ACTIVE')
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-danger">Tidak Aktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('internal.customers.show', $customer->id) }}" class="btn-soft">
                                        Detail
                                    </a>

                                    @if (auth()->user()->role === 'ADMIN')
                                        <a href="{{ route('internal.customers.edit', $customer->id) }}"
                                            class="btn-secondary">
                                            Ubah
                                        </a>

                                        @if ($customer->status === 'ACTIVE')
                                            <form method="POST"
                                                action="{{ route('internal.customers.archive', $customer->id) }}"
                                                onsubmit="return confirm('Arsipkan customer ini?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn-warning">Arsip</button>
                                            </form>
                                        @else
                                            <form method="POST"
                                                action="{{ route('internal.customers.restore', $customer->id) }}"
                                                onsubmit="return confirm('Aktifkan kembali customer ini?')">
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
                            <td colspan="9" class="empty-state">Data customer tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper">
            {{ $customers->links('vendor.pagination.app') }}
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const multiselect = document.querySelector('.app-multiselect');

            if (!multiselect) return;

            const summary = multiselect.querySelector('.app-multiselect-summary');
            const checkboxes = multiselect.querySelectorAll('input[type="checkbox"]');

            function updateSummary() {
                const selected = Array.from(checkboxes)
                    .filter(checkbox => checkbox.checked)
                    .map(checkbox => checkbox.nextElementSibling.textContent.trim());

                summary.textContent = selected.length > 0 ?
                    selected.join(', ') :
                    'Pilih Kategori';
            }

            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateSummary);
            });

            updateSummary();
        });
    </script>

@endsection
