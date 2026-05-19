@extends('layouts.customer')

@section('content')
    <h1 class="customer-page-title">Profil</h1>
    <p class="customer-page-subtitle">
        Kelola informasi akun, membership, dan pengaturan customer.
    </p>

    <div class="customer-profile-card">
        <div class="customer-profile-avatar">
            {{ strtoupper(substr($user->name ?? 'C', 0, 1)) }}
        </div>

        <div class="customer-profile-info">
            <h2>{{ $user->name }}</h2>
            <p>{{ $user->email }}</p>

            <span class="customer-badge customer-badge-success">
                {{ $customer->status === 'ACTIVE' ? 'Aktif' : 'Tidak Aktif' }}
            </span>
        </div>
    </div>

    <div class="customer-detail-list">
        <div class="customer-detail-row">
            <div class="customer-detail-label">ID Customer</div>
            <div class="customer-detail-value">
                CUS-{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Nama</div>
            <div class="customer-detail-value">{{ $user->name }}</div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Email</div>
            <div class="customer-detail-value">{{ $user->email }}</div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">No. Telepon</div>
            <div class="customer-detail-value">{{ $customer->phone_number ?? '-' }}</div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Kategori</div>
            <div class="customer-detail-value">
                {{ $customer->category === 'BADAN_USAHA' ? 'Badan Usaha' : 'Individu' }}
            </div>
        </div>

        <div class="customer-detail-row">
            <div class="customer-detail-label">Alamat</div>
            <div class="customer-detail-value">{{ $customer->address ?? '-' }}</div>
        </div>
    </div>
    
    <div class="customer-card">
        <h2 class="customer-section-title">Status Membership</h2>

        <div class="customer-membership-box">
            <div>
                <span>Membership</span>
                <strong>{{ $customer->membershipTier->tier_name ?? '-' }}</strong>
            </div>

            <div>
                <span>Total Poin</span>
                <strong>{{ number_format($customer->points_balance ?? 0, 2, ',', '.') }}</strong>
            </div>
        </div>
    </div>

    <div class="customer-card">
        <h2 class="customer-section-title">Progress Membership</h2>

        <div class="customer-tier-profile-box">
            <div class="customer-tier-profile-row">
                <span>Tier Saat Ini</span>
                <strong>{{ $currentTier->tier_name ?? '-' }}</strong>
            </div>

            @if ($nextTier)
                <div class="customer-tier-profile-row">
                    <span>Tier Selanjutnya</span>
                    <strong>{{ $nextTier->tier_name }}</strong>
                </div>

                <div class="customer-progress-track">
                    <div class="customer-progress-fill" style="width: {{ $membershipProgress }}%;"></div>
                </div>

                <p>
                    Total pembelian valid Anda:
                    <strong>Rp {{ number_format($totalValidPurchase ?? 0, 0, ',', '.') }}</strong>
                </p>

                <p>
                    Butuh pembelian sebesar
                    <strong>Rp {{ number_format($remainingPurchase ?? 0, 0, ',', '.') }}</strong>
                    untuk naik ke tier {{ $nextTier->tier_name }}.
                </p>
            @else
                <div class="customer-progress-track">
                    <div class="customer-progress-fill" style="width: 100%;"></div>
                </div>

                <p>
                    Anda sudah berada di tier membership tertinggi.
                </p>
            @endif
        </div>
    </div>

    <div class="customer-card">
        <h2 class="customer-section-title">Pengaturan Akun</h2>

        <div class="customer-setting-list">
            <a href="{{ route('customer.profile.edit') }}" class="customer-setting-item">
                <div>
                    <strong>Edit Profil</strong>
                    <span>Ubah nama, email, no. telepon, alamat, dan password akun.</span>
                </div>
                <span>›</span>
            </a>
        </div>
    </div>

    <div class="customer-card">
        <h2 class="customer-section-title">Bantuan</h2>

        <div class="customer-support-box">
            <div class="customer-support-icon">?</div>

            <div class="customer-support-content">
                <strong>Butuh bantuan admin?</strong>
                <p>
                    Hubungi admin jika ada kendala terkait transaksi, poin, membership, atau klaim reward.
                </p>

                <div class="customer-support-actions">
                    <a href="mailto:admin@jts.com" class="customer-btn-primary">
                        Email Admin
                    </a>

                    <a href="tel:02112345678" class="customer-btn-soft">
                        Telepon
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="customer-card">
        <h2 class="customer-section-title">Informasi Akun</h2>

        <div class="customer-info-list">
            <div class="customer-info-item">
                <span>Status Akun</span>
                <strong>{{ $customer->status === 'ACTIVE' ? 'Aktif' : 'Tidak Aktif' }}</strong>
            </div>

            <div class="customer-info-item">
                <span>Tingkat Membership</span>
                <strong>{{ $customer->membershipTier->tier_name ?? '-' }}</strong>
            </div>

            <div class="customer-info-item">
                <span>Kategori Customer</span>
                <strong>{{ $customer->category === 'BADAN_USAHA' ? 'Badan Usaha' : 'Individu' }}</strong>
            </div>

            <div class="customer-info-item">
                <span>Terdaftar Sejak</span>
                <strong>{{ $customer->created_at ? $customer->created_at->format('d M Y') : '-' }}</strong>
            </div>
        </div>
    </div>

    <div class="customer-card">
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="customer-btn-danger customer-full-button">
                Logout
            </button>
        </form>
    </div>
@endsection
