@props(['type', 'columns' => [], 'statusOptions' => [], 'dateLabel' => 'Tanggal Data'])

<details class="export-dropdown">
    <summary class="btn-export">
        <span class="btn-export-icon">⬇</span>
        <span>Download CSV</span>
    </summary>

    <form method="GET" action="{{ route('internal.export.csv', $type) }}" class="export-panel">
        <div class="export-panel-header">
            <strong>Atur Data Export</strong>
            <span>Pilih filter dan kolom data yang ingin diunduh.</span>
        </div>

        <div class="export-filter-grid">
            <div class="form-group export-full">
                <label>Rentang {{ $dateLabel }}</label>
                <select name="date_range" class="form-control export-date-range">
                    <option value="last_7_days">7 Hari Terakhir</option>
                    <option value="last_30_days" selected>30 Hari Terakhir</option>
                    <option value="custom">Pilih Tanggal Tertentu</option>
                </select>
            </div>

            <div class="form-group export-custom-date">
                <label>Dari {{ $dateLabel }}</label>
                <input type="date" name="start_date" class="form-control">
            </div>

            <div class="form-group export-custom-date">
                <label>Sampai {{ $dateLabel }}</label>
                <input type="date" name="end_date" class="form-control" value="{{ now()->format('Y-m-d') }}">
            </div>

            @if (!empty($statusOptions))
                <div class="form-group export-full">
                    <label>Filter Status</label>
                    <select name="status" class="form-control">
                        <option value="">Semua Status</option>

                        @foreach ($statusOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
        </div>

        <div class="export-panel-header export-column-header">
            <strong>Pilih Kolom</strong>
            <span>Centang kolom yang ingin masuk ke file CSV.</span>
        </div>

        <div class="export-checkbox-list">
            @foreach ($columns as $key => $label)
                <label class="export-checkbox-item">
                    <input type="checkbox" name="columns[]" value="{{ $key }}" checked>
                    <span>{{ $label }}</span>
                </label>
            @endforeach
        </div>

        <div class="export-actions">
            <button type="submit" class="btn-primary">
                Download
            </button>
        </div>
    </form>
</details>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.export-dropdown').forEach(function(dropdown) {
            const rangeSelect = dropdown.querySelector('.export-date-range');
            const customDateFields = dropdown.querySelectorAll('.export-custom-date');

            function toggleCustomDate() {
                if (!rangeSelect) return;

                const isCustom = rangeSelect.value === 'custom';

                customDateFields.forEach(function(field) {
                    field.style.display = isCustom ? 'block' : 'none';
                });
            }

            if (rangeSelect) {
                rangeSelect.addEventListener('change', toggleCustomDate);
                toggleCustomDate();
            }
        });
    });
</script>
