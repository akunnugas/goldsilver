<x-layout.admin>
    <x-slot:title>Manajemen Modul &amp; Siklus</x-slot:title>
    <x-slot:subtitle>Kelola konfigurasi pertanyaan dan siklus rating per modul</x-slot:subtitle>

    @push('head')
        <style>
            .module-table th,
            .module-table td {
                padding: 10px 14px;
                vertical-align: middle;
            }

            .module-table tbody tr:hover {
                background: #f8fafc;
            }

            .status-badge {
                font-size: 11px;
                padding: 3px 10px;
                border-radius: 4px;
                font-weight: 500;
            }

            .status-aktif {
                background: #dcfce7;
                color: #166534;
            }

            .status-unconfigured {
                background: #fef9c3;
                color: #854d0e;
            }

            .status-role-belum {
                background: #fef9c3;
                color: #854d0e;
            }

            .cycle-badge {
                font-size: 11px;
                padding: 3px 8px;
                border-radius: 4px;
            }

            .cycle-monthly {
                background: #dbeafe;
                color: #1d4ed8;
            }

            .cycle-3month {
                background: #ede9fe;
                color: #6d28d9;
            }

            .info-box {
                background: #eff6ff;
                border: 1px solid #bfdbfe;
                border-radius: 8px;
                padding: 16px;
                margin-bottom: 20px;
            }

            .info-box p {
                color: #1d4ed8;
                font-size: 13px;
                margin: 0;
            }
        </style>
    @endpush

    <x-quantum.alert color="info">
        <strong>Pertanyaan:</strong> Maksimal 7 pertanyaan per modul (wajib + opsional). Kelola pertanyaan di
        menu <a href="{{ route('apps.rating-questions.index') }}" class="text-primary">Manajemen
            Pertanyaan</a>.<br>
        <strong>Siklus:</strong> Rating muncul sesuai frekuensi. User hanya bisa submit 1x per siklus per
        modul (cooldown).
    </x-quantum.alert>

    <div class="card card_table">
        <div class="card__body">
            <table class="table module-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Modul</th>
                        <th>Pertanyaan</th>
                        <th>Frekuensi</th>
                        <th>Siklus Terdekat</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $moduleList = [
                            [
                                'id' => 1,
                                'name' => 'Akademik',
                                'code' => 'siakad',
                                'wajib' => 3,
                                'opsional' => 1,
                                'override' => false,
                                'cycle' => 'Per 3 Bulan',
                                'cycle_class' => 'cycle-3month',
                                'window' => '14 hari',
                                'next_cycle' => '1 - 14 Apr 2026',
                                'next_color' => '#16a34a',
                                'status' => 'Aktif',
                                'status_class' => 'status-aktif',
                                'config_type' => 'detail',
                            ],
                            [
                                'id' => 2,
                                'name' => 'Keuangan',
                                'code' => 'keuangan',
                                'wajib' => 3,
                                'opsional' => 0,
                                'override' => false,
                                'cycle' => 'Bulanan',
                                'cycle_class' => 'cycle-monthly',
                                'window' => '7 hari',
                                'next_cycle' => '1 - 7 Mei 2026',
                                'next_color' => '#16a34a',
                                'status' => 'Aktif',
                                'status_class' => 'status-aktif',
                                'config_type' => 'detail',
                            ],
                            [
                                'id' => 3,
                                'name' => 'PMB',
                                'code' => 'spmb',
                                'wajib' => 0,
                                'opsional' => 0,
                                'override' => false,
                                'cycle' => null,
                                'cycle_class' => null,
                                'window' => null,
                                'next_cycle' => null,
                                'next_color' => null,
                                'status' => 'Belum dikonfigurasi',
                                'status_class' => 'status-unconfigured',
                                'config_type' => 'siklus-only',
                                'row_class' => 'bg-warning-subtle',
                            ],
                            [
                                'id' => 4,
                                'name' => 'SPMI',
                                'code' => 'spmi',
                                'wajib' => 2,
                                'opsional' => 0,
                                'override' => true,
                                'cycle' => 'Per 3 Bulan',
                                'cycle_class' => 'cycle-3month',
                                'window' => '14 hari',
                                'next_cycle' => '1 - 14 Mei 2026',
                                'next_color' => '#16a34a',
                                'status' => 'Aktif',
                                'status_class' => 'status-aktif',
                                'config_type' => 'detail',
                            ],
                            [
                                'id' => 5,
                                'name' => 'Perpustakaan',
                                'code' => 'perpustakaan',
                                'wajib' => 0,
                                'opsional' => 0,
                                'override' => false,
                                'cycle' => 'Bulanan',
                                'cycle_class' => 'cycle-monthly',
                                'window' => '7 hari',
                                'next_cycle' => '1 - 7 Mei 2026',
                                'next_color' => '#64748b',
                                'status' => 'Role belum diatur',
                                'status_class' => 'status-role-belum',
                                'config_type' => 'no-question',
                                'row_class' => 'bg-warning-subtle',
                            ],
                        ];
                    @endphp

                    @foreach ($moduleList as $i => $m)
                        <tr @if(!empty($m['row_class'])) style="background: #fefce8;" @endif>
                            <td>{{ $i + 1 }}</td>
                            <td>
                                <div class="fw-medium">{{ $m['name'] }}</div>
                                <div class="text-muted" style="font-size: 12px;">{{ $m['code'] }}</div>
                            </td>
                            <td>
                                <div style="font-size: 13px;">
                                    @if ($m['wajib'] > 0)
                                        <span style="color: #1d4ed8; font-weight: 500;">{{ $m['wajib'] }} Wajib</span>
                                    @else
                                        <span style="color: #94a3b8;">0 Wajib</span>
                                    @endif
                                    <span style="color: #cbd5e1; margin: 0 4px;">•</span>
                                    @if ($m['opsional'] > 0)
                                        <span style="color: #166534;">{{ $m['opsional'] }} Opsional</span>
                                    @else
                                        <span style="color: #94a3b8;">0 Opsional</span>
                                    @endif
                                </div>
                                <div style="font-size: 11px; color: #94a3b8;">Total: {{ $m['wajib'] + $m['opsional'] }}/7
                                </div>
                                @if ($m['override'])
                                    <div style="font-size: 11px; color: #f97316;">
                                        <span class="icon icon-exclamation-circle"></span> Override aktif
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if ($m['cycle'])
                                    <span class="cycle-badge {{ $m['cycle_class'] }}">{{ $m['cycle'] }}</span>
                                    <div style="font-size: 11px; color: #64748b; margin-top: 3px;">Window: {{ $m['window'] }}
                                    </div>
                                @else
                                    <span style="color: #94a3b8;">—</span>
                                @endif
                            </td>
                            <td>
                                @if ($m['next_cycle'])
                                    <div style="font-size: 13px; font-weight: 500; color: {{ $m['next_color'] }};">
                                        {{ $m['next_cycle'] }}
                                    </div>
                                    @if ($m['next_color'] === '#64748b')
                                        <div style="font-size: 11px; color: #f97316;">
                                            <span class="icon icon-exclamation-circle"></span> Tidak aktif
                                        </div>
                                    @endif
                                @else
                                    <span style="color: #94a3b8;">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="status-badge {{ $m['status_class'] }}">{{ $m['status'] }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2" style="white-space: nowrap;">
                                    <a href="{{ route('apps.rating-module-cycles.show', $m['id']) }}" class="btn btn_link"
                                        style="font-size: 13px;">
                                        <span class="icon icon-cog-6-tooth"></span> Konfigurasi
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-layout.admin>