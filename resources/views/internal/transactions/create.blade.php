@extends('layouts.internal')

@section('content')

    <div class="app-form-breadcrumb">
        <a href="{{ route('internal.transactions.index') }}">Transaksi</a>
        <span>&gt;</span>
        <span>Tambah Transaksi</span>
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
            <a href="{{ route('internal.transactions.index') }}" class="app-form-back" aria-label="Kembali">&larr;</a>

            <div>
                <h2>Tambah Transaksi</h2>
                <p>Input transaksi customer untuk menghitung poin customer.</p>
            </div>

            <span class="badge badge-info">Transaksi Baru</span>
        </div>

        <form method="POST" action="{{ route('internal.transactions.store') }}">
            @csrf

            <div class="app-form-grid">
                <div class="app-form-column">
                    <div class="app-form-field">
                        <label>ID</label>
                        <div class="app-form-readonly app-form-id-preview">
                            TRX-{{ str_pad($nextTransactionId, 4, '0', STR_PAD_LEFT) }}
                        </div>
                    </div>

                    <div class="app-form-field">
                        <label>ID Invoice</label>
                        <input type="text" name="invoice_number" class="form-control" value="{{ old('invoice_number') }}"
                            placeholder="Masukkan ID invoice" maxlength="100" required>
                    </div>

                    <div class="app-form-field align-start">
                        <label>Customer</label>

                        <div class="customer-search-wrapper">
                            <input type="text" id="customerSearch" class="form-control"
                                placeholder="Ketik nama, email, atau nomor telepon customer" autocomplete="off" required>

                            <input type="hidden" name="customer_id" id="customerId" value="{{ old('customer_id') }}">

                            <div id="customerSuggestions" class="customer-suggestions"></div>

                            <div class="customer-selected-card" id="customerSelectedCard" style="display:none;">
                                <div>
                                    <p id="selectedCustomerEmail">Email: -</p>
                                    <p id="selectedCustomerPhone">No. Telp: -</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="app-form-field align-start">
                        <label>Ditangani Oleh</label>

                        <div class="customer-search-wrapper">
                            <input type="text" id="handlerSearch" class="form-control"
                                placeholder="Ketik nama atau email sales" autocomplete="off">

                            <input type="hidden" name="handled_by" id="handlerId" value="{{ old('handled_by') }}">

                            <div id="handlerSuggestions" class="customer-suggestions"></div>
                        </div>
                    </div>

                    <div class="app-form-field">
                        <label>Catatan</label>
                        <textarea name="notes" class="form-control" placeholder="Tulis keterangan/catatan transaksi">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="app-form-column">
                    <div class="app-form-field">
                        <label>Dibuat Oleh</label>
                        <div class="app-form-readonly app-form-id-preview">
                            {{ auth()->user()->name ?? '-' }}
                        </div>
                    </div>

                    <div class="app-form-field">
                        <label>Tanggal Transaksi</label>
                        <input type="datetime-local" name="transaction_date" class="form-control"
                            value="{{ old('transaction_date') }}" required>
                    </div>

                    <div class="app-form-field">
                        <label>Total Pembelian</label>
                        <div>
                            <input type="number" name="total_purchased" id="totalPurchased" class="form-control"
                                value="{{ old('total_purchased') }}" placeholder="Masukkan total pembelian" min="0"
                                required>

                            <div class="app-form-note" style="margin-top:6px;">
                                Konversi poin: Rp 1.000.000 = 1 poin
                            </div>
                        </div>
                    </div>

                    <div class="app-form-field">
                        <label>Poin Diperoleh</label>
                        <input type="number" name="points_earned" id="pointsEarned" class="form-control"
                            value="{{ old('points_earned') }}" placeholder="Poin dihitung otomatis" min="0"
                            step="0.01" readonly required>
                    </div>
                </div>
            </div>

            <div class="app-form-actions">
                <a href="{{ route('internal.transactions.index') }}" class="btn-soft">Batal</a>
                <button type="submit" class="btn-primary">Simpan Data</button>
            </div>
        </form>
    </div>

    @php
        $customerOptions = $customers
            ->map(function ($customer) {
                return [
                    'id' => $customer->id,
                    'name' => $customer->user->name ?? '-',
                    'email' => $customer->user->email ?? '-',
                    'phone' => $customer->phone_number ?? '-',
                ];
            })
            ->values();

        $handlerOptions = $internalUsers
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name ?? '-',
                    'email' => $user->email ?? '-',
                ];
            })
            ->values();
    @endphp

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const customers = @json($customerOptions);
            const handlers = @json($handlerOptions);

            const POINT_RATE = 1000000;

            function normalize(value) {
                return String(value || '').toLowerCase();
            }

            function setupSearch(config) {
                const searchInput = document.getElementById(config.searchInputId);
                const hiddenInput = document.getElementById(config.hiddenInputId);
                const suggestionsBox = document.getElementById(config.suggestionsBoxId);

                if (!searchInput || !hiddenInput || !suggestionsBox) return;

                function renderSuggestions(keyword) {
                    const query = normalize(keyword).trim();

                    suggestionsBox.innerHTML = '';

                    if (query.length < 1) {
                        suggestionsBox.classList.remove('active');
                        return;
                    }

                    const results = config.items.filter(item => {
                        return normalize(item.name).includes(query) ||
                            normalize(item.email).includes(query) ||
                            normalize(item.phone).includes(query);
                    }).slice(0, 3);

                    if (results.length === 0) {
                        suggestionsBox.innerHTML = `
                        <div class="customer-suggestion-empty">
                            <strong>${config.emptyTitle}</strong>
                            <span>Coba gunakan kata kunci lain.</span>
                        </div>
                    `;
                        suggestionsBox.classList.add('active');
                        return;
                    }

                    results.forEach(item => {
                        const button = document.createElement('button');
                        button.type = 'button';
                        button.className = 'customer-suggestion-item';

                        button.innerHTML = `
                        <strong>${item.name}</strong>
                        <span>${item.email}${item.phone ? ' • ' + item.phone : ''}</span>
                    `;

                        button.addEventListener('click', function() {
                            hiddenInput.value = item.id;
                            searchInput.value = item.name;

                            suggestionsBox.classList.remove('active');

                            if (typeof config.onSelect === 'function') {
                                config.onSelect(item);
                            }
                        });

                        suggestionsBox.appendChild(button);
                    });

                    suggestionsBox.classList.add('active');
                }

                searchInput.addEventListener('input', function() {
                    hiddenInput.value = '';

                    if (typeof config.onClear === 'function') {
                        config.onClear();
                    }

                    renderSuggestions(this.value);
                });

                searchInput.addEventListener('focus', function() {
                    renderSuggestions(this.value);
                });

                const oldId = hiddenInput.value;

                if (oldId) {
                    const oldItem = config.items.find(item => String(item.id) === String(oldId));

                    if (oldItem) {
                        hiddenInput.value = oldItem.id;
                        searchInput.value = oldItem.name;

                        if (typeof config.onSelect === 'function') {
                            config.onSelect(oldItem);
                        }
                    }
                }
            }

            setupSearch({
                items: customers,
                searchInputId: 'customerSearch',
                hiddenInputId: 'customerId',
                suggestionsBoxId: 'customerSuggestions',
                emptyTitle: 'Customer tidak ditemukan',
                onSelect: function(customer) {
                    const selectedCard = document.getElementById('customerSelectedCard');
                    const selectedEmail = document.getElementById('selectedCustomerEmail');
                    const selectedPhone = document.getElementById('selectedCustomerPhone');

                    selectedEmail.textContent = 'Email: ' + customer.email;
                    selectedPhone.textContent = 'No. Telp: ' + (customer.phone || '-');

                    selectedCard.style.display = 'block';
                },
                onClear: function() {
                    const selectedCard = document.getElementById('customerSelectedCard');

                    if (selectedCard) {
                        selectedCard.style.display = 'none';
                    }
                }
            });

            setupSearch({
                items: handlers,
                searchInputId: 'handlerSearch',
                hiddenInputId: 'handlerId',
                suggestionsBoxId: 'handlerSuggestions',
                emptyTitle: 'Sales tidak ditemukan'
            });

            const totalPurchasedInput = document.getElementById('totalPurchased');
            const pointsEarnedInput = document.getElementById('pointsEarned');

            function calculatePoints() {
                const totalPurchased = Number(totalPurchasedInput.value || 0);
                const points = totalPurchased / POINT_RATE;

                pointsEarnedInput.value = points.toFixed(2);
            }

            if (totalPurchasedInput && pointsEarnedInput) {
                totalPurchasedInput.addEventListener('input', calculatePoints);
                calculatePoints();
            }

            document.addEventListener('click', function(event) {
                if (!event.target.closest('.customer-search-wrapper')) {
                    document.querySelectorAll('.customer-suggestions').forEach(function(box) {
                        box.classList.remove('active');
                    });
                }
            });
        });
    </script>

@endsection
