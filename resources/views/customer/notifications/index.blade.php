@extends('layouts.customer')

@section('content')
    <div class="customer-detail-header">
        <a href="{{ route('customer.home') }}" class="customer-back-link">
            ←
        </a>

        <div class="customer-detail-heading">
            <h1 class="customer-detail-title">Notifikasi</h1>
            <p class="customer-detail-subtitle">
                Informasi terbaru terkait transaksi, reward, dan redeem Anda.
            </p>
        </div>
    </div>

    <div class="customer-card">
        <div class="customer-section-header">
            <h2 class="customer-section-title">Daftar Notifikasi</h2>

            @if ($notifications->count() > 0)
                <div class="customer-notification-header-actions">
                    <form method="POST" action="{{ route('customer.notifications.mark-all-read') }}">
                        @csrf

                        <button type="submit" class="customer-text-button">
                            Tandai Semua Dibaca
                        </button>
                    </form>

                    <form method="POST" action="{{ route('customer.notifications.destroy-all') }}"
                        onsubmit="return confirm('Hapus semua notifikasi?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="customer-text-button customer-text-danger">
                            Hapus Semua
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <div class="customer-notification-list">
            @forelse($notifications as $notification)
                <div class="customer-notification-wrapper">
                    <a href="{{ route('customer.notifications.open', $notification['key']) }}"
                        class="customer-notification-item {{ $notification['is_read'] ? 'is-read' : 'is-unread' }}">
                        <div class="customer-notification-icon {{ $notification['type'] }}">
                            @if ($notification['type'] === 'redeem')
                                ✓
                            @elseif($notification['type'] === 'transaction')
                                $
                            @else
                                🎁
                            @endif
                        </div>

                        <div class="customer-notification-content">
                            <div class="customer-notification-top">
                                <strong>{{ $notification['title'] }}</strong>

                                <span class="customer-badge {{ $notification['badge_class'] }}">
                                    {{ $notification['badge'] }}
                                </span>
                            </div>

                            <p>{{ $notification['description'] }}</p>

                            <small>{{ $notification['time_label'] }}</small>
                        </div>

                        @if (!$notification['is_read'])
                            <span class="customer-notification-dot"></span>
                        @endif
                    </a>

                    <form method="POST" action="{{ route('customer.notifications.destroy', $notification['key']) }}"
                        class="customer-notification-delete-form" onsubmit="return confirm('Hapus notifikasi ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="customer-notification-delete-button">
                            Hapus
                        </button>
                    </form>
                </div>
            @empty
                <div class="customer-empty-state">
                    Belum ada notifikasi untuk saat ini.
                </div>
            @endforelse
        </div>
    </div>
@endsection
