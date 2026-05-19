@extends('layouts.internal')

@section('content')

    @php
        $typeLabels = [
            'CREATE' => 'Reward Baru',
            'UPDATE' => 'Ubah Reward',
            'ARCHIVE' => 'Arsip Reward',
        ];

        $typeBadge =
            [
                'CREATE' => 'badge-success',
                'UPDATE' => 'badge-info',
                'ARCHIVE' => 'badge-danger',
            ][$changeType] ?? 'badge-info';

        $isArchive = $changeType === 'ARCHIVE';
        $draft = $pendingRequest ?? $selectedReward;
        $draftStartAt = $draft && $draft->redeem_start_at ? $draft->redeem_start_at->format('Y-m-d\TH:i') : '';
        $draftEndAt = $draft && $draft->redeem_end_at ? $draft->redeem_end_at->format('Y-m-d\TH:i') : '';
        $currentImagePath = $draft->image_path ?? null;

        $displayRewardId = $selectedReward
            ? 'RW-' . str_pad($selectedReward->id, 4, '0', STR_PAD_LEFT)
            : 'RW-' . str_pad($nextRewardId ?? 1, 4, '0', STR_PAD_LEFT);
    @endphp

    <div class="app-form-breadcrumb">
        <a href="{{ route('internal.rewards.index') }}">Reward</a>
        <span>&gt;</span>
        <span>{{ $typeLabels[$changeType] }}</span>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if ($pendingRequest)
        <div class="alert-success">
            Pengajuan {{ strtolower($typeLabels[$changeType]) }} untuk reward ini masih menunggu approval SPV. Jika
            disimpan, data usulan lama akan diganti dengan data terbaru.
        </div>
    @endif

    <div class="app-form-card">
        <div class="app-form-header">
            <a href="{{ route('internal.rewards.index') }}" class="app-form-back" aria-label="Kembali">&larr;</a>

            <div>
                <h2>{{ $typeLabels[$changeType] === 'Reward Baru' ? 'Tambah Reward Usulan Baru' : 'Tambah Pengajuan ' . $typeLabels[$changeType] }}
                </h2>
                <p>Masukkan data reward dan ketentuannya sebelum diajukan untuk persetujuan SPV.</p>
            </div>

            <span class="badge {{ $typeBadge }}">{{ $typeLabels[$changeType] }}</span>
        </div>

        <form method="POST" action="{{ route('internal.reward-change-requests.store') }}" enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="change_type" value="{{ $changeType }}">

            @if ($selectedReward)
                <input type="hidden" name="reward_id" value="{{ $selectedReward->id }}">
            @endif

            <div class="app-form-grid">
                <div class="app-form-column">
                    <div class="app-form-field">
                        <label>ID</label>
                        <div class="app-form-readonly app-form-id-preview">
                            {{ $displayRewardId }}
                        </div>
                    </div>

                    <div class="app-form-field">
                        <label>Nama Reward</label>
                        <input type="text" name="reward_name" class="form-control"
                            value="{{ old('reward_name', $draft->reward_name ?? '') }}" placeholder="Masukkan nama reward"
                            maxlength="150" @disabled($isArchive) @required(!$isArchive)>
                    </div>

                    <div class="app-form-field">
                        <label>Harga Poin</label>
                        <input type="number" name="point_costs" class="form-control"
                            value="{{ old('point_costs', $draft->point_costs ?? '') }}"
                            placeholder="Masukkan nominal harga poin" min="0" @disabled($isArchive)
                            @required(!$isArchive)>
                    </div>

                    <div class="app-form-field">
                        <label>Kuota Redeem Perorangan</label>
                        <input type="number" name="per_customer_redeem_limit" class="form-control"
                            value="{{ old('per_customer_redeem_limit', $draft->per_customer_redeem_limit ?? '') }}"
                            placeholder="Masukkan batas redeem per pelanggan" min="1" @disabled($isArchive)>
                    </div>

                    <div class="app-form-field">
                        <label>Limit Waktu Redeem</label>

                        <div class="app-form-date-pair">
                            <div class="app-form-date-group">
                                <span>Mulai</span>
                                <input type="datetime-local" name="redeem_start_at" class="form-control"
                                    value="{{ old('redeem_start_at', $draftStartAt) }}" @disabled($isArchive)>
                            </div>

                            <div class="app-form-date-group">
                                <span>Hingga</span>
                                <input type="datetime-local" name="redeem_end_at" class="form-control"
                                    value="{{ old('redeem_end_at', $draftEndAt) }}" @disabled($isArchive)>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="app-form-column">
                    <div class="app-form-field">
                        <label>Membership yang Berlaku</label>

                        <div>
                            <details class="app-multiselect">
                                <summary class="app-multiselect-summary">
                                    Pilih membership
                                </summary>

                                <div class="app-multiselect-panel">
                                    @foreach ($membershipTiers as $tier)
                                        <label class="app-checkbox-item">
                                            <input type="checkbox" name="membership_tier_ids[]" value="{{ $tier->id }}"
                                                @checked(in_array((string) $tier->id, array_map('strval', old('membership_tier_ids', $selectedMembershipTierIds ?? [])))) @disabled($isArchive)>

                                            <span>{{ $tier->tier_name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </details>

                            <div class="app-form-note" style="margin-top:6px;">
                                Pilih satu atau lebih tingkat membership yang berhak menggunakan reward ini.
                            </div>
                        </div>
                    </div>

                    <div class="app-form-field">
                        <label>Kategori Reward</label>
                        <select name="reward_type" class="form-control" @disabled($isArchive) @required(!$isArchive)>
                            <option value="">Pilih kategori reward</option>
                            <option value="PROMO" @selected(old('reward_type', $draft->reward_type ?? '') === 'PROMO')>Promo</option>
                            <option value="DISCOUNT" @selected(old('reward_type', $draft->reward_type ?? '') === 'DISCOUNT')>Diskon</option>
                            <option value="CASHBACK" @selected(old('reward_type', $draft->reward_type ?? '') === 'CASHBACK')>Cashback</option>
                            <option value="FREEBIE" @selected(old('reward_type', $draft->reward_type ?? '') === 'FREEBIE')>Freebie</option>
                            <option value="OTHER" @selected(old('reward_type', $draft->reward_type ?? '') === 'OTHER')>Lainnya</option>
                        </select>
                    </div>

                    <div class="app-form-field">
                        <label>Kuota Redeem Keseluruhan</label>
                        <input type="number" name="redeem_amount_limit" class="form-control"
                            value="{{ old('redeem_amount_limit', $draft->redeem_amount_limit ?? '') }}"
                            placeholder="Masukkan total kuota redeem" min="1" @disabled($isArchive)>
                    </div>

                    <div class="app-form-field">
                        <label>Lampiran Gambar</label>
                        <div>
                            <input type="file" name="image_file" class="form-control" accept="image/*"
                                @disabled($isArchive)>

                            @if ($currentImagePath)
                                <a href="{{ asset('storage/' . $currentImagePath) }}" target="_blank"
                                    class="app-form-file-link">
                                    Lihat lampiran saat ini
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="app-form-field">
                        <label>Deskripsi</label>
                        <textarea name="description" class="form-control" placeholder="Masukkan deskripsi reward" @disabled($isArchive)
                            @required(!$isArchive)>{{ old('description', $draft->description ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            <input type="hidden" name="reward_status"
                value="{{ old('reward_status', $draft->reward_status ?? 'ACTIVE') }}">

            @if ($isArchive)
                <p class="app-form-note">
                    Pengajuan arsip hanya bisa dibuat dari reward aktif. Setelah disetujui SPV, reward akan menjadi tidak
                    aktif.
                </p>
            @endif

            <div class="app-form-actions">
                <a href="{{ route('internal.reward-change-requests.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Simpan Data</button>
            </div>
        </form>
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
                    'Pilih membership';
            }

            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateSummary);
            });

            updateSummary();
        });
    </script>
@endsection
