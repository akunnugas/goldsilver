@php
    $rows = $list['data']->items();
    $threshold = $summary['threshold'] ?? 3.0;

    foreach ($rows as $i => $row) {
        $avg = round(
            ((float) $row['avg_rating_fitur'] + (float) $row['avg_rating_kemudahan'] + (float) $row['avg_rating_kenyamanan']) / 3,
            2
        );
        $rows[$i]['avg_overall'] = $avg;
        $rows[$i]['is_low_score'] = $avg < $threshold;
    }
@endphp

<x-layout.admin>
    <x-slot:title>
        Kualitas Modul
    </x-slot:title>
    <x-slot:subtitle>
        Monitoring kualitas modul berdasarkan rating user
    </x-slot:subtitle>

    <x-quantum-alert />

    {{-- Filter Section --}}
    <div class="card">
        <div class="card__body">
            <form id="filter-rating-quality" method="GET" action="{{ route('apps.rating-quality.index') }}">
                <div class="d-flex align-items-end" style="gap: 12px;">
                    <span
                        style="font-size: 13px; font-weight: 500; color: #64748b; white-space: nowrap; padding-bottom: 0.75rem;">Filter:</span>
                    <div class="grid" style="align-items: end; flex: 1;">
                        <div class="col-12 col-sm-6 col-md-3">
                            <div class="form-control">
                                <x-quantum.form.dropdown type="select" id="filter-module" name="module"
                                    placeholder="Semua Modul" :options="[
                                        ['value' => '', 'label' => 'Semua Modul'],
                                        ['value' => 'krs', 'label' => 'KRS'],
                                        ['value' => 'nilai', 'label' => 'Nilai'],
                                        ['value' => 'absensi', 'label' => 'Absensi'],
                                        ['value' => 'pembayaran', 'label' => 'Pembayaran'],
                                    ]" value="{{ $list['module'] ?? '' }}" />
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <div class="form-control">
                                <x-quantum.form.dropdown type="select" id="filter-tenant" name="tenant"
                                    placeholder="Semua Perguruan Tinggi" :options="[
                                        ['value' => '', 'label' => 'Semua Perguruan Tinggi'],
                                        ['value' => '1', 'label' => 'Universitas A'],
                                        ['value' => '2', 'label' => 'Universitas B'],
                                        ['value' => '3', 'label' => 'Universitas C'],
                                    ]" value="{{ $list['tenant'] ?? '' }}" />
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <div class="form-control">
                                <x-quantum.form.dropdown type="select" id="filter-role" name="role"
                                    placeholder="Semua Role" :options="[
                                        ['value' => '', 'label' => 'Semua Role'],
                                        ['value' => 'mahasiswa', 'label' => 'Mahasiswa'],
                                        ['value' => 'dosen', 'label' => 'Dosen'],
                                        ['value' => 'staff', 'label' => 'Staff'],
                                    ]" value="{{ $list['role'] ?? '' }}" />
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <button type="submit" class="btn btn_primary" style="width: 100%;">
                                <span class="icon icon-magnifying-glass"></span>
                                Terapkan
                            </button>
                        </div>
                    </div>
                </div>
                <p class="text-muted mb-0" style="font-size: 12px; margin-top: 10px;">
                    <span class="icon icon-information-circle"></span>
                    Filter akan mempengaruhi data pada kartu ringkasan dan tabel di bawah
                </p>
            </form>
        </div>
    </div>

    {{-- Dashboard Cards --}}
    <div class="grid mb-2">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="card h-100 mb-0">
                <div class="card__body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1" style="font-size: 13px;">Total Modul</p>
                            <p class="mb-0 fw-bold" style="font-size: 26px; color: #1e293b;">
                                {{ $summary['total_modul'] }}
                            </p>
                        </div>
                        <div
                            style="width: 48px; height: 48px; background: #dbeafe; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <span class="icon icon-cube-transparent" style="color: #3b82f6; font-size: 22px;"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="card h-100 mb-0">
                <div class="card__body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1" style="font-size: 13px;">Total Responden</p>
                            <p class="mb-0 fw-bold" style="font-size: 26px; color: #1e293b;">
                                {{ $summary['total_responden'] }}
                            </p>
                        </div>
                        <div
                            style="width: 48px; height: 48px; background: #dcfce7; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <span class="icon icon-user-group" style="color: #22c55e; font-size: 22px;"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="card h-100 mb-0">
                <div class="card__body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1" style="font-size: 13px;">Rata-rata Skor</p>
                            <p class="mb-0 fw-bold" style="font-size: 26px; color: #1e293b;">{{ $summary['avg_skor'] }}
                            </p>
                        </div>
                        <div
                            style="width: 48px; height: 48px; background: #fef9c3; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <span class="icon icon-star" style="color: #f59e0b; font-size: 22px;"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="card h-100 mb-0">
                <div class="card__body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1" style="font-size: 13px;">Skor Rendah</p>
                            <p class="mb-0 fw-bold" style="font-size: 26px; color: #dc2626;">
                                {{ $summary['low_score_count'] }}
                            </p>
                        </div>
                        <div
                            style="width: 48px; height: 48px; background: #fee2e2; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <span class="icon icon-exclamation-triangle"
                                style="color: #ef4444; font-size: 22px;"></span>
                        </div>
                    </div>
                    <p class="text-muted mb-0 mt-2" style="font-size: 11px;">Modul dengan skor &lt;
                        {{ $summary['threshold'] }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <x-quantum.alert color="warning">
        Modul dengan skor &lt; <strong>{{ $summary['threshold'] }}</strong> ditandai badge <strong>Skor Rendah</strong>
    </x-quantum.alert>

    {{-- Data Table --}}
    <div class="card card_table">
        <div class="card__body">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 40px;"></th>
                        <th>Modul</th>
                        <th>Perguruan Tinggi / Klien</th>
                        <th class="text-center">Rata-rata</th>
                        <th class="text-center">Responden</th>
                        <th style="width: 100px;"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $i => $row)
                        @php $rowId = 'expand-row-' . $i; @endphp
                        <tr class="cursor-pointer {{ $row['is_low_score'] ? 'table-danger' : '' }}"
                            onclick="toggleExpandRow('{{ $rowId }}', this)">
                            <td>
                                <span class="icon icon-chevron-right text-muted rq-expand-icon"
                                    style="transition: transform 0.2s; display: inline-block;"></span>
                            </td>
                            <td>
                                <span class="fw-medium">{{ $row['module_display'] }}</span>
                                @if ($row['is_low_score'])
                                    <span class="badge badge_outline-danger ms-2"
                                        style="font-size: 11px; vertical-align: middle;">
                                        <span class="icon icon-exclamation-circle" style="font-size: 10px;"></span>
                                        Skor Rendah
                                    </span>
                                @endif
                            </td>
                            <td class="text-muted">{{ $row['client_name'] }}</td>
                            <td class="text-center fw-medium {{ $row['is_low_score'] ? 'text-danger' : 'text-success' }}">
                                {{ number_format($row['avg_overall'], 2) }}
                            </td>
                            <td class="text-center">{{ $row['jumlah_responden'] }}</td>
                            <td>
                                <a href="{{ route('apps.ratings.show', $row['client_id']) }}"
                                    class="btn btn_outline-primary btn_small" onclick="event.stopPropagation()">
                                    <span class="icon icon-eye"></span>
                                    Detail
                                </a>
                            </td>
                        </tr>
                        <tr id="{{ $rowId }}"
                            class="rq-expand-detail {{ $row['is_low_score'] ? 'table-danger' : 'bg-light' }}"
                            style="display: none;">
                            <td colspan="6" class="px-4 py-3">
                                <div class="fw-medium mb-2" style="font-size: 13px; color: #374151;">
                                    <span class="icon icon-chart-bar text-primary"
                                        style="font-size: 14px; margin-right: 6px;"></span>
                                    Breakdown per Dimensi
                                </div>
                                <table class="table table-sm table-bordered mb-0"
                                    style="max-width: 420px; background: white; border-radius: 6px; overflow: hidden;">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Dimensi</th>
                                            <th class="text-center">Rata-rata</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Fitur</td>
                                            <td class="text-center">{{ $row['avg_rating_fitur'] }}</td>
                                        </tr>
                                        <tr>
                                            <td>Kemudahan</td>
                                            <td class="text-center">{{ $row['avg_rating_kemudahan'] }}</td>
                                        </tr>
                                        <tr>
                                            <td>Kenyamanan</td>
                                            <td class="text-center">{{ $row['avg_rating_kenyamanan'] }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                                @if ($row['is_low_score'])
                                    <div class="mt-3 p-3 rounded"
                                        style="background: #fef3c7; font-size: 13px; color: #92400e; max-width: 420px;">
                                        <span class="icon icon-light-bulb" style="margin-right: 4px;"></span>
                                        <strong>Insight:</strong> Skor modul ini di bawah threshold {{ $summary['threshold'] }}.
                                        Tinjau feedback untuk meningkatkan kualitas.
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Tidak ada data rating. Coba ubah kata kunci pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function () {
                $('#filter-rating-quality').on('click', '.dropdown__option', function () {
                    $('#filter-rating-quality').submit();
                });

                $('span[data-clear="input"]').on('click', function () {
                    $(this).closest('form').find('input[name="search"]').val('');
                    $(this).closest('form').submit();
                });
            });

            function toggleExpandRow(rowId, triggerRow) {
                const detailRow = document.getElementById(rowId);
                const icon = triggerRow.querySelector('.rq-expand-icon');
                const isVisible = detailRow.style.display !== 'none' && detailRow.style.display !== '';

                if (isVisible) {
                    detailRow.style.display = 'none';
                    icon.style.transform = 'rotate(0deg)';
                } else {
                    detailRow.style.display = 'table-row';
                    icon.style.transform = 'rotate(90deg)';
                }
            }
        </script>
    @endpush
</x-layout.admin>