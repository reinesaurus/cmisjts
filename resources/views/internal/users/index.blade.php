@extends('layouts.internal')

@section('content')
    <h2 class="page-title">Users</h2>

    <div class="card filter-card">
        <form method="GET" action="{{ route('internal.users.index') }}">
            <div class="form-grid">
                <div class="form-group">
                    <label>Cari User</label>
                    <input type="text" name="search" class="form-control" value="{{ $search ?? '' }}"
                        placeholder="Cari berdasarkan nama, email, atau peran">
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
                    <label>Filter Peran</label>

                    <details class="app-multiselect">
                        <summary class="app-multiselect-summary">
                            Pilih Peran
                        </summary>

                        <div class="app-multiselect-panel">
                            @foreach (['SPV', 'ADMIN', 'SALES'] as $roleOption)
                                <label class="app-checkbox-item">
                                    <input type="checkbox" name="roles[]" value="{{ $roleOption }}"
                                        @checked(in_array($roleOption, $roles ?? []))>
                                    <span>{{ $roleOption }}</span>
                                </label>
                            @endforeach
                        </div>
                    </details>
                </div>

                <div class="form-group">
                    <label>Filter Status</label>
                    <select name="status" class="form-control">
                        <option value="ACTIVE" @selected(($status ?? 'ACTIVE') === 'ACTIVE')>
                            Aktif
                        </option>
                        <option value="INACTIVE" @selected(($status ?? '') === 'INACTIVE')>
                            Tidak Aktif
                        </option>
                        <option value="ALL" @selected(($status ?? '') === 'ALL')>
                            Semua Status
                        </option>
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
                    <a href="{{ route('internal.users.index') }}" class="btn-soft">Atur Ulang</a>
                </div>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-header-row">
            <h3 class="card-title">Daftar User Internal</h3>

            <div class="action-buttons">
                {{-- @include('internal.components.export-button', [
                    'type' => 'users',
                    'dateLabel' => 'Tanggal Dibuat',
                    'statusOptions' => [
                        'ACTIVE' => 'Aktif',
                        'INACTIVE' => 'Tidak Aktif',
                    ],
                    'columns' => [
                        'id' => 'ID User',
                        'name' => 'Nama',
                        'email' => 'Email',
                        'role' => 'Peran',
                        'status' => 'Status',
                        'created_at' => 'Tanggal Dibuat',
                        'updated_at' => 'Terakhir Diperbarui',
                    ],
                ]) --}}

                <a href="{{ route('internal.users.create') }}" class="btn-primary">
                    Tambah User
                </a>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>Tanggal Dibuat</th>
                        <th>Terakhir Diperbarui</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $users->firstItem() + $loop->index }}</td>
                            <td>{{ $user->name ?? '-' }}</td>
                            <td>{{ $user->email ?? '-' }}</td>
                            <td>
                                @if ($user->role === 'SPV')
                                    <span class="badge badge-info">SPV</span>
                                @elseif ($user->role === 'ADMIN')
                                    <span class="badge badge-success">ADMIN</span>
                                @elseif ($user->role === 'SALES')
                                    <span class="badge badge-warning">SALES</span>
                                @else
                                    <span class="badge badge-info">{{ $user->role }}</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at ? $user->created_at->format('d M Y H:i') : '-' }}</td>
                            <td>{{ $user->updated_at ? $user->updated_at->format('d M Y H:i') : '-' }}</td>
                            <td>
                                @if ($user->status === 'ACTIVE')
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-danger">Tidak Aktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('internal.users.show', $user->id) }}" class="btn-soft">
                                        Detail
                                    </a>

                                    <a href="{{ route('internal.users.edit', $user->id) }}" class="btn-secondary">
                                        Ubah
                                    </a>

                                    @if ($user->status === 'ACTIVE')
                                        <form method="POST" action="{{ route('internal.users.archive', $user->id) }}"
                                            onsubmit="return confirm('Arsipkan user ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-warning">Arsip</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('internal.users.restore', $user->id) }}"
                                            onsubmit="return confirm('Aktifkan kembali user ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-secondary">Aktifkan</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-state">
                                Data user internal tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper">
            {{ $users->links('vendor.pagination.app') }}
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
                    'Pilih Peran';
            }

            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateSummary);
            });

            updateSummary();
        });
    </script>
@endsection
