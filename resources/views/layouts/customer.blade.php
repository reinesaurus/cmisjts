<!DOCTYPE html>
<html lang="id">

<head>
    <title>Customer - PT. Jaya Teknik Sejahtera</title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="{{ asset('css/customer/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/customer/menu.css') }}">
    <link rel="stylesheet" href="{{ asset('css/customer/components.css') }}">

    @stack('styles')
</head>

<body>

    <div class="customer-mobile-shell">

        <header class="customer-topbar">
            <div class="customer-logo">
                <div class="customer-logo-box">
                    <img src="{{ asset('images/logo-jts-icon-512.png') }}" alt="JTS">
                </div>

                <span>PT. Jaya Teknik Sejahtera</span>
            </div>
            @php
                $customerHasUnreadNotifications = false;

                if (auth()->check() && auth()->user()->role === 'CUSTOMER' && auth()->user()->customer) {
                    $customer = auth()->user()->customer;

                    $customerRedemptionKeys = \App\Models\Redemption::where('customer_id', $customer->id)
                        ->latest('redeem_timestamp')
                        ->limit(10)
                        ->pluck('id')
                        ->map(fn($id) => 'customer-redeem-' . $id);

                    $customerTransactionKeys = \App\Models\Transaction::where('customer_id', $customer->id)
                        ->where('status', 'VALID')
                        ->latest('transaction_date')
                        ->limit(10)
                        ->pluck('id')
                        ->map(fn($id) => 'customer-transaction-' . $id);

                    $customerRewardKeys = \App\Models\Reward::with('eligibleTiers')
                        ->where('reward_status', 'ACTIVE')
                        ->where(function ($query) {
                            $query->whereNull('redeem_start_at')->orWhere('redeem_start_at', '<=', now());
                        })
                        ->where(function ($query) {
                            $query->whereNull('redeem_end_at')->orWhere('redeem_end_at', '>=', now());
                        })
                        ->latest('created_at')
                        ->limit(8)
                        ->get()
                        ->filter(function ($reward) use ($customer) {
                            $eligibleTierIds = $reward->eligibleTiers->pluck('id')->toArray();

                            $isTierEligible =
                                empty($eligibleTierIds) || in_array($customer->membership_tier_id, $eligibleTierIds);

                            $hasEnoughPoints = ($customer->points_balance ?? 0) >= ($reward->point_costs ?? 0);

                            return $isTierEligible && $hasEnoughPoints;
                        })
                        ->pluck('id')
                        ->map(fn($id) => 'customer-reward-' . $id);

                    $customerNotificationKeys = collect()
                        ->merge($customerRedemptionKeys)
                        ->merge($customerTransactionKeys)
                        ->merge($customerRewardKeys)
                        ->values();

                    if ($customerNotificationKeys->count() > 0) {
                        $readOrDeletedKeys = \App\Models\NotificationState::where('user_id', auth()->id())
                            ->whereIn('notification_key', $customerNotificationKeys)
                            ->where(function ($query) {
                                $query->whereNotNull('read_at')->orWhereNotNull('deleted_at');
                            })
                            ->pluck('notification_key');

                        $customerHasUnreadNotifications =
                            $customerNotificationKeys->diff($readOrDeletedKeys)->count() > 0;
                    }
                }
            @endphp

            <a href="{{ route('customer.notifications.index') }}" class="customer-notification-link">
                🔔

                @if ($customerHasUnreadNotifications)
                    <span class="customer-notification-dot"></span>
                @endif
            </a>
        </header>

        <main class="customer-content">

            @if (session('success'))
                <div class="customer-alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="customer-alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </main>

        <nav class="customer-bottom-nav">

            <a href="{{ route('customer.home') }}"
                class="customer-nav-item {{ request()->routeIs('customer.home') ? 'active' : '' }}">
                <span class="customer-nav-icon">⌂</span>
                <small>Home</small>
            </a>

            <a href="{{ route('customer.transactions.index') }}"
                class="customer-nav-item {{ request()->routeIs('customer.transactions.*') ? 'active' : '' }}">
                <span class="customer-nav-icon">$</span>
                <small>Transaksi</small>
            </a>

            <a href="{{ route('customer.rewards.index') }}"
                class="customer-nav-item {{ request()->routeIs('customer.rewards.*') ? 'active' : '' }}">
                <span class="customer-nav-icon">🎁</span>
                <small>Reward</small>
            </a>

            <a href="{{ route('customer.profile.show') }}"
                class="customer-nav-item {{ request()->routeIs('customer.profile.*') ? 'active' : '' }}">
                <span class="customer-nav-icon">👤</span>
                <small>Profil</small>
            </a>

        </nav>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('[data-filter-toggle]').forEach(function(button) {
                button.addEventListener('click', function() {
                    const targetId = button.getAttribute('data-filter-toggle');
                    const panel = document.getElementById(targetId);

                    if (panel) {
                        panel.classList.toggle('is-open');
                    }
                });
            });

            document.querySelectorAll('.customer-date-range-select').forEach(function(select) {
                const form = select.closest('form');
                const customDateFields = form ? form.querySelector('.customer-custom-date-fields') : null;

                function toggleCustomDateFields() {
                    if (!customDateFields) return;

                    customDateFields.style.display = select.value === 'custom' ? 'block' : 'none';
                }

                select.addEventListener('change', toggleCustomDateFields);
                toggleCustomDateFields();
            });
        });
    </script>

    @stack('scripts')

</body>

</html>
