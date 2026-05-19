<!DOCTYPE html>
<html>

<head>
    <title>CMIS - PT. Jaya Teknik Sejahtera</title>

    <link rel="stylesheet" href="{{ asset('css/internal/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/internal/menu.css') }}">
    <link rel="stylesheet" href="{{ asset('css/internal/components.css') }}">

    @stack('styles')
</head>

<body>

    <div class="topbar">
        <div class="logo">
            <div class="logo-box">
                <img src="{{ asset('images/logo-jts-icon-512.png') }}" alt="JTS">
            </div>

            <span>PT. Jaya Teknik Sejahtera</span>
        </div>

        <div class="top-icons">
            @php
                $internalHasUnreadNotifications = false;
                $internalNotificationKeys = collect();

                if (auth()->check() && in_array(auth()->user()->role, ['SPV', 'ADMIN', 'SALES'])) {
                    $role = auth()->user()->role;

                    if ($role === 'SPV') {
                        $rewardChangeKeys = \App\Models\RewardChangeRequest::where('status', 'PENDING')
                            ->latest('requested_at')
                            ->limit(20)
                            ->pluck('id')
                            ->map(fn($id) => 'internal-reward-change-' . $id);

                        $internalNotificationKeys = $internalNotificationKeys->merge($rewardChangeKeys);
                    }

                    if ($role === 'ADMIN') {
                        $redemptionKeys = \App\Models\Redemption::where('status', 'PENDING')
                            ->latest('redeem_timestamp')
                            ->limit(20)
                            ->pluck('id')
                            ->map(fn($id) => 'internal-redemption-' . $id);

                        $internalNotificationKeys = $internalNotificationKeys->merge($redemptionKeys);
                    }

                    if ($role === 'SALES') {
                        $transactionKeys = \App\Models\Transaction::where('status', 'VALID')
                            ->latest('transaction_date')
                            ->limit(20)
                            ->pluck('id')
                            ->map(fn($id) => 'internal-transaction-' . $id);

                        $internalNotificationKeys = $internalNotificationKeys->merge($transactionKeys);
                    }

                    $internalNotificationKeys = $internalNotificationKeys->values();

                    if ($internalNotificationKeys->count() > 0) {
                        $readOrDeletedKeys = \App\Models\NotificationState::where('user_id', auth()->id())
                            ->whereIn('notification_key', $internalNotificationKeys)
                            ->where(function ($query) {
                                $query->whereNotNull('read_at')->orWhereNotNull('deleted_at');
                            })
                            ->pluck('notification_key');

                        $internalHasUnreadNotifications =
                            $internalNotificationKeys->diff($readOrDeletedKeys)->count() > 0;
                    }
                }
            @endphp

            <div class="notification-menu">
                <span class="notif-icon" id="notificationTrigger">
                    🔔

                    @if ($internalHasUnreadNotifications)
                        <span class="internal-notification-pin"></span>
                    @endif
                </span>

                <div id="notificationDropdown" class="notification-dropdown">
                    <div class="notification-header">
                        <strong>Notifikasi</strong>
                        <a href="{{ route('internal.notifications.index') }}">Lihat Semua</a>
                    </div>

                    <div class="notification-list">
                        @if (auth()->user()->role === 'SPV')
                            <a href="{{ route('internal.notifications.index') }}" class="notification-item">
                                <div>
                                    <strong>Reward usulan menunggu validasi</strong>
                                    <p>Terdapat pengajuan reward yang perlu ditinjau.</p>
                                    <span>Lihat notifikasi</span>
                                </div>
                            </a>
                        @elseif(auth()->user()->role === 'ADMIN')
                            <a href="{{ route('internal.notifications.index') }}" class="notification-item">
                                <div>
                                    <strong>Pengajuan redeem pending</strong>
                                    <p>Terdapat pengajuan redeem customer yang perlu diproses.</p>
                                    <span>Lihat notifikasi</span>
                                </div>
                            </a>
                        @elseif(auth()->user()->role === 'SALES')
                            <a href="{{ route('internal.notifications.index') }}" class="notification-item">
                                <div>
                                    <strong>Aktivitas transaksi customer</strong>
                                    <p>Pantau transaksi customer terbaru.</p>
                                    <span>Lihat notifikasi</span>
                                </div>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="user-menu">
                <button type="button" class="user-menu-trigger" id="userMenuTrigger">
                    👤
                </button>

                <div id="userDropdown" class="user-dropdown">
                    <div class="user-info">
                        <div class="user-avatar">👤</div>

                        <strong>{{ auth()->user()->name ?? '-' }}</strong>
                        <p>{{ auth()->user()->email ?? '-' }}</p>

                        <p class="user-role">
                            Masuk sebagai: {{ auth()->user()->role ?? '-' }}
                        </p>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn-secondary">Log out</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="layout">
        <aside class="sidebar">
            <nav class="sidebar-menu">

                <a href="{{ route('internal.dashboard') }}"
                    class="sidebar-link {{ request()->routeIs('internal.dashboard') ? 'active' : '' }}">
                    <span class="sidebar-icon">▦</span>
                    <span>Dashboard</span>
                </a>

                <div class="sidebar-divider">Master</div>

                @if (auth()->user()->role === 'SPV')
                    <a href="{{ route('internal.users.index') }}"
                        class="sidebar-link {{ request()->routeIs('internal.users.*') ? 'active' : '' }}">
                        <span class="sidebar-icon">👤</span>
                        <span>Users</span>
                    </a>
                @endif

                <a href="{{ route('internal.customers.index') }}"
                    class="sidebar-link {{ request()->routeIs('internal.customers.*') ? 'active' : '' }}">
                    <span class="sidebar-icon">👥</span>
                    <span>Customers</span>
                </a>

                <div class="sidebar-divider">Transaksi</div>

                <a href="{{ route('internal.transactions.index') }}"
                    class="sidebar-link {{ request()->routeIs('internal.transactions.*') ? 'active' : '' }}">
                    <span class="sidebar-icon">↔</span>
                    <span>Transaksi Ringkas</span>
                </a>

                <div class="sidebar-divider">Reward</div>

                <a href="{{ route('internal.rewards.index') }}"
                    class="sidebar-link {{ request()->routeIs('internal.rewards.*') ? 'active' : '' }}">
                    <span class="sidebar-icon">♙</span>
                    <span>Rewards</span>
                </a>

                @if (in_array(auth()->user()->role, ['SPV', 'ADMIN']))
                    <a href="{{ route('internal.reward-change-requests.index') }}"
                        class="sidebar-link {{ request()->routeIs('internal.reward-change-requests.*') ? 'active' : '' }}">
                        <span class="sidebar-icon">✓</span>
                        <span>Reward Usulan</span>
                    </a>
                @endif

                <div class="sidebar-divider">Redeem</div>

                <a href="{{ route('internal.redemption.index') }}"
                    class="sidebar-link {{ request()->routeIs('internal.redemption.index') ? 'active' : '' }}">
                    <span class="sidebar-icon">▣</span>
                    <span>Antrean Redeem</span>
                </a>

                <a href="{{ route('internal.redemption.history') }}"
                    class="sidebar-link {{ request()->routeIs('internal.redemption.history') ? 'active' : '' }}">
                    <span class="sidebar-icon">◴</span>
                    <span>Riwayat Redeem</span>
                </a>

            </nav>
        </aside>

        <div class="content-area">
            <div class="page-container">

                @if (session('success'))
                    <div class="alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert-error">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')

            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const userTrigger = document.getElementById("userMenuTrigger");
            const userDropdown = document.getElementById("userDropdown");

            const notificationTrigger = document.getElementById("notificationTrigger");
            const notificationDropdown = document.getElementById("notificationDropdown");

            if (userTrigger && userDropdown) {
                userTrigger.addEventListener("click", function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    userDropdown.classList.toggle("active");

                    if (notificationDropdown) {
                        notificationDropdown.classList.remove("active");
                    }
                });
            }

            if (notificationTrigger && notificationDropdown) {
                notificationTrigger.addEventListener("click", function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    notificationDropdown.classList.toggle("active");

                    if (userDropdown) {
                        userDropdown.classList.remove("active");
                    }
                });
            }

            if (userDropdown) {
                userDropdown.addEventListener("click", function(e) {
                    e.stopPropagation();
                });
            }

            if (notificationDropdown) {
                notificationDropdown.addEventListener("click", function(e) {
                    e.stopPropagation();
                });
            }

            document.addEventListener("click", function() {
                if (userDropdown) {
                    userDropdown.classList.remove("active");
                }

                if (notificationDropdown) {
                    notificationDropdown.classList.remove("active");
                }
            });
        });
    </script>

</body>

</html>
