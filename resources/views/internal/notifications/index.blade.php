@extends('layouts.internal')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Notifikasi</h1>
            <p class="page-subtitle">
                Daftar informasi yang perlu ditangani sesuai peran Anda.
            </p>
        </div>
    </div>

    <div class="card">
        <div class="card-header-row">
            <div>
                <h2 class="card-title">Daftar Notifikasi</h2>
                <p class="card-subtitle">
                    Notifikasi yang sudah dibuka akan otomatis ditandai sebagai dibaca.
                </p>
            </div>

            @if ($notifications->count() > 0)
                <div class="notification-header-actions">
                    <form method="POST" action="{{ route('internal.notifications.mark-all-read') }}">
                        @csrf

                        <button type="submit" class="btn-soft">
                            Tandai Semua Dibaca
                        </button>
                    </form>

                    <form method="POST" action="{{ route('internal.notifications.destroy-all') }}"
                        onsubmit="return confirm('Hapus semua notifikasi?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn-secondary">
                            Hapus Semua
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <div class="internal-notification-list">
            @forelse($notifications as $notification)
                <div class="internal-notification-wrapper">
                    <a href="{{ route('internal.notifications.open', $notification['key']) }}"
                        class="internal-notification-item {{ $notification['is_read'] ? 'is-read' : 'is-unread' }}">
                        <div class="internal-notification-icon {{ $notification['type'] }}">
                            @if ($notification['type'] === 'redemption')
                                R
                            @elseif($notification['type'] === 'reward_change')
                                W
                            @else
                                T
                            @endif
                        </div>

                        <div class="internal-notification-content">
                            <div class="internal-notification-top">
                                <strong>{{ $notification['title'] }}</strong>

                                <span class="status-badge {{ $notification['badge_class'] }}">
                                    {{ $notification['badge'] }}
                                </span>
                            </div>

                            <p>{{ $notification['description'] }}</p>

                            <small>{{ $notification['time_label'] }}</small>
                        </div>

                        @if (!$notification['is_read'])
                            <span class="internal-notification-dot"></span>
                        @endif
                    </a>

                    <form method="POST" action="{{ route('internal.notifications.destroy', $notification['key']) }}"
                        class="internal-notification-delete-form" onsubmit="return confirm('Hapus notifikasi ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="internal-notification-delete-button">
                            Hapus
                        </button>
                    </form>
                </div>
            @empty
                <div class="empty-state">
                    Tidak ada notifikasi untuk saat ini.
                </div>
            @endforelse
        </div>
    </div>
@endsection
