@php
    // Mock data untuk demo - dalam produksi, $module dikirim dari controller
    $mockModules = [
        1 => [
            'id' => 1, 'name' => 'Akademik', 'code' => 'siakad',
            'wajib' => 3, 'opsional' => 1, 'override' => false,
            'cycle' => 'quarterly', 'window' => 14,
            'status' => 'active',
            'roles' => [
                ['role' => 'Mahasiswa', 'enabled' => true, 'override' => false],
                ['role' => 'Dosen', 'enabled' => true, 'override' => false],
                ['role' => 'Admin PT', 'enabled' => false, 'override' => false],
            ],
            'next_cycle' => '1 - 14 Apr 2026',
        ],
        2 => [
            'id' => 2, 'name' => 'SPMI', 'code' => 'spmi',
            'wajib' => 2, 'opsional' => 0, 'override' => true,
            'cycle' => 'quarterly', 'window' => 14,
            'status' => 'active',
            'roles' => [
                ['role' => 'Mahasiswa', 'enabled' => true, 'override' => true],
                ['role' => 'Dosen', 'enabled' => false, 'override' => false],
                ['role' => 'Admin PT', 'enabled' => false, 'override' => false],
            ],
            'next_cycle' => '1 - 14 Mei 2026',
        ],
    ];

    $moduleData = isset($module)
        ? ['id' => $module->id, 'name' => $module->name, 'code' => $module->module_code,
           'wajib' => 3, 'opsional' => 0, 'override' => false,
           'cycle' => 'monthly', 'window' => 7, 'status' => 'active',
           'roles' => [
               ['role' => 'Mahasiswa', 'enabled' => false, 'override' => false],
               ['role' => 'Dosen', 'enabled' => false, 'override' => false],
           ],
           'next_cycle' => null]
        : ($mockModules[$id] ?? $mockModules[1]);
@endphp

<x-layout.admin>
    <x-slot:title>Konfigurasi Rating – {{ $moduleData['name'] }}</x-slot:title>
    <x-slot:subtitle>Atur pertanyaan, role penerima rating, dan siklus untuk modul ini</x-slot:subtitle>
    <x-slot:paths>
        {{ [
            ['label' => 'Manajemen Modul & Siklus', 'route' => 'apps/rating-module-cycles'],
            ['label' => $moduleData['name']],
        ] }}
    </x-slot:paths>

    @push('head')
        <style>
            .config-section { margin-bottom: 20px; }
            .config-section h3 { font-size: 15px; font-weight: 600; margin-bottom: 12px; color: #1e293b; }
            .role-row { display: flex; align-items: center; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f1f5f9; }
            .role-row:last-child { border-bottom: none; }
            .status-indicator { width: 8px; height: 8px; border-radius: 50%; display: inline-block; margin-right: 6px; }
            .status-on { background: #22c55e; }
            .status-off { background: #94a3b8; }
            .cycle-option label { font-size: 14px; cursor: pointer; }
            .preview-question { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px 14px; margin-bottom: 8px; }
            .scale-preview-small { display: flex; gap: 4px; margin-top: 8px; }
            .scale-btn-sm { width: 32px; height: 32px; border: 1.5px solid #e2e8f0; border-radius: 6px; font-size: 12px; font-weight: 600; display: flex; align-items: center; justify-content: center; cursor: default; }
            .info-callout { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 12px 14px; font-size: 13px; color: #1d4ed8; margin-bottom: 16px; }
            .warning-callout { background: #fefce8; border: 1px solid #fde68a; border-radius: 8px; padding: 12px 14px; font-size: 13px; color: #854d0e; margin-bottom: 16px; }
        </style>
    @endpush

    <x-quantum-alert />

    <form method="POST" action="{{ route('apps.rating-module-cycles.update', $id) }}">
        @csrf @method('PUT')
        <div class="row">
            <div class="col-lg-8">

                <!-- ===================== PERTANYAAN ===================== -->
                <div class="card config-section">
                    <div class="card__body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="icon icon-question-mark-circle" style="color: #3b82f6;"></span>
                                <h3 style="margin: 0;">Ringkasan Pertanyaan</h3>
                            </div>
                            <span style="font-size: 12px; color: #94a3b8;">{{ $moduleData['wajib'] + $moduleData['opsional'] }}/7 pertanyaan</span>
                        </div>

                        <div class="d-flex align-items-center gap-4 mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <span style="background: #dbeafe; color: #1d4ed8; font-size: 14px; font-weight: 600; padding: 2px 10px; border-radius: 6px;">{{ $moduleData['wajib'] }}</span>
                                <span style="font-size: 13px; color: #475569;">Pertanyaan Wajib</span>
                                @if ($moduleData['override'])
                                    <span style="font-size: 11px; color: #f97316;">(Override)</span>
                                @endif
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span style="background: #dcfce7; color: #166534; font-size: 14px; font-weight: 600; padding: 2px 10px; border-radius: 6px;">{{ $moduleData['opsional'] }}</span>
                                <span style="font-size: 13px; color: #475569;">Pertanyaan Opsional</span>
                            </div>
                        </div>

                        @if ($moduleData['wajib'] == 0 && $moduleData['opsional'] == 0)
                            <div class="warning-callout">
                                <span class="icon icon-exclamation-triangle"></span>
                                <strong>Belum ada pertanyaan yang dikonfigurasi.</strong> Pertanyaan wajib ditambahkan secara otomatis saat role diaktifkan.
                            </div>
                        @endif

                        <!-- Preview pertanyaan wajib -->
                        <div class="preview-question">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="icon icon-lock-closed" style="color: #94a3b8; font-size: 12px;"></span>
                                <span style="font-size: 12px; font-weight: 600; color: #475569;">Kemudahan Penggunaan</span>
                                <span style="font-size: 10px; background: #dbeafe; color: #1d4ed8; padding: 1px 6px; border-radius: 4px;">CES</span>
                            </div>
                            <div class="scale-preview-small">
                                @for ($s = 1; $s <= 5; $s++)
                                    <div class="scale-btn-sm" style="@if($s == 3) border-color: #3b82f6; background: #3b82f6; color: white; @endif">{{ $s }}</div>
                                @endfor
                            </div>
                        </div>
                        <div class="preview-question">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="icon icon-lock-closed" style="color: #94a3b8; font-size: 12px;"></span>
                                <span style="font-size: 12px; font-weight: 600; color: #475569;">Kesediaan Merekomendasikan</span>
                                <span style="font-size: 10px; background: #ede9fe; color: #6d28d9; padding: 1px 6px; border-radius: 4px;">NPS</span>
                            </div>
                            <div class="scale-preview-small">
                                @for ($s = 1; $s <= 10; $s++)
                                    <div class="scale-btn-sm" style="@if($s == 5) border-color: #3b82f6; background: #3b82f6; color: white; @endif">{{ $s }}</div>
                                @endfor
                            </div>
                        </div>
                        <div class="preview-question">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="icon icon-lock-closed" style="color: #94a3b8; font-size: 12px;"></span>
                                <span style="font-size: 12px; font-weight: 600; color: #475569;">Kualitas Layanan Tim Sevima</span>
                                <span style="font-size: 10px; background: #dbeafe; color: #1d4ed8; padding: 1px 6px; border-radius: 4px;">Service</span>
                            </div>
                            <div class="scale-preview-small">
                                @for ($s = 1; $s <= 5; $s++)
                                    <div class="scale-btn-sm" style="@if($s == 3) border-color: #3b82f6; background: #3b82f6; color: white; @endif">{{ $s }}</div>
                                @endfor
                            </div>
                        </div>

                        <div class="mt-3">
                            <p style="font-size: 12px; color: #94a3b8;">
                                <span class="icon icon-information-circle" style="color: #3b82f6;"></span>
                                Kelola pertanyaan opsional di <a href="{{ route('apps.rating-questions.index') }}" style="color: #3b82f6;">Manajemen Pertanyaan</a>.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- ===================== ROLE PENERIMA RATING ===================== -->
                <div class="card config-section">
                    <div class="card__body">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="icon icon-users" style="color: #3b82f6;"></span>
                            <h3 style="margin: 0;">Role Penerima Rating</h3>
                        </div>

                        @if (count($moduleData['roles']) == 0 || collect($moduleData['roles'])->where('enabled', true)->count() == 0)
                            <div class="warning-callout">
                                <span class="icon icon-exclamation-triangle"></span>
                                <strong>Belum ada role yang diaktifkan.</strong> Aktifkan setidaknya satu role agar form rating muncul untuk pengguna.
                            </div>
                        @endif

                        @foreach ($moduleData['roles'] as $role)
                            <div class="role-row">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="status-indicator @if($role['enabled']) status-on @else status-off @endif"></span>
                                    <span style="font-size: 14px; font-weight: 500;">{{ $role['role'] }}</span>
                                    @if ($role['override'])
                                        <span style="font-size: 11px; background: #ffedd5; color: #c2410c; padding: 1px 6px; border-radius: 4px;">
                                            <span class="icon icon-exclamation-circle"></span> Override
                                        </span>
                                    @endif
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    @if ($role['override'])
                                        <button type="button" class="btn btn_link" style="font-size: 12px; color: #f97316;" data-toggle="modal" data-target="#modal-override-role">
                                            <span class="icon icon-cog-6-tooth"></span> Ubah Override
                                        </button>
                                    @else
                                        <button type="button" class="btn btn_link" style="font-size: 12px;" data-toggle="modal" data-target="#modal-override-role">
                                            <span class="icon icon-cog-6-tooth"></span> Atur
                                        </button>
                                    @endif
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $role['role'] }}" @checked($role['enabled'])>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <div class="mt-3">
                            <p style="font-size: 12px; color: #94a3b8;">
                                <span class="icon icon-information-circle" style="color: #3b82f6;"></span>
                                Role yang diaktifkan akan menerima form rating saat siklus berjalan.
                                Gunakan "Atur" untuk mengkonfigurasi pertanyaan opsional per role.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- ===================== SIKLUS RATING ===================== -->
                <div class="card config-section">
                    <div class="card__body">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="icon icon-calendar-days" style="color: #3b82f6;"></span>
                            <h3 style="margin: 0;">Siklus Rating</h3>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Frekuensi Siklus <span class="text-danger">*</span></label>
                            <div class="row" style="gap: 0;">
                                @foreach ([
                                    ['value' => 'monthly', 'label' => 'Bulanan', 'desc' => 'Rating muncul setiap bulan'],
                                    ['value' => 'quarterly', 'label' => 'Per 3 Bulan', 'desc' => 'Rating muncul tiap 3 bulan'],
                                    ['value' => 'semester', 'label' => 'Per Semester', 'desc' => 'Rating muncul tiap 6 bulan'],
                                ] as $opt)
                                    <div class="col-md-4 mb-2">
                                        <label class="d-flex align-items-start gap-2 p-3 rounded" style="border: 2px solid @if($moduleData['cycle'] == $opt['value']) #3b82f6; background: #eff6ff; @else #e2e8f0; @endif cursor: pointer;">
                                            <input type="radio" name="cycle" value="{{ $opt['value'] }}" @checked($moduleData['cycle'] == $opt['value'])" class="mt-1">
                                            <div>
                                                <div style="font-size: 13px; font-weight: 500;">{{ $opt['label'] }}</div>
                                                <div style="font-size: 11px; color: #64748b;">{{ $opt['desc'] }}</div>
                                            </div>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Window Pengisian (hari) <span class="text-danger">*</span></label>
                                <input type="number" name="window" class="form-control" value="{{ $moduleData['window'] }}" min="1" max="30" placeholder="7">
                                <p class="form-text text-muted" style="font-size: 12px;">Berapa hari form rating terbuka dalam satu siklus.</p>
                            </div>
                        </div>

                        @if ($moduleData['next_cycle'])
                            <div class="info-callout">
                                <span class="icon icon-calendar-days"></span>
                                <strong>Siklus terdekat:</strong> {{ $moduleData['next_cycle'] }}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <x-quantum.button color="default" href="{{ route('apps.rating-module-cycles.index') }}" outline>
                        <span class="icon icon-arrow-left"></span> Kembali
                    </x-quantum.button>
                    <x-quantum.button type="submit" color="primary">
                        <span class="icon icon-check"></span> Simpan Konfigurasi
                    </x-quantum.button>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Info Modul -->
                <div class="card mb-3">
                    <div class="card__body">
                        <h3 style="font-size: 14px; font-weight: 600; margin-bottom: 10px; color: #475569;">
                            <span class="icon icon-cube" style="color: #3b82f6;"></span> Info Modul
                        </h3>
                        <div class="mb-2" style="font-size: 13px;">
                            <span class="text-muted">Nama:</span>
                            <span style="font-weight: 500; margin-left: 4px;">{{ $moduleData['name'] }}</span>
                        </div>
                        <div class="mb-2" style="font-size: 13px;">
                            <span class="text-muted">Kode:</span>
                            <code style="font-size: 12px; margin-left: 4px; background: #f1f5f9; padding: 1px 6px; border-radius: 4px;">{{ $moduleData['code'] }}</code>
                        </div>
                        <div class="mb-2" style="font-size: 13px;">
                            <span class="text-muted">Status:</span>
                            @if ($moduleData['status'] === 'active')
                                <span style="font-size: 12px; background: #dcfce7; color: #166534; padding: 2px 8px; border-radius: 4px; margin-left: 4px;">Aktif</span>
                            @else
                                <span style="font-size: 12px; background: #fef9c3; color: #854d0e; padding: 2px 8px; border-radius: 4px; margin-left: 4px;">Belum Dikonfigurasi</span>
                            @endif
                        </div>
                        <div style="font-size: 13px;">
                            <span class="text-muted">Total Pertanyaan:</span>
                            <span style="font-weight: 500; margin-left: 4px;">{{ $moduleData['wajib'] + $moduleData['opsional'] }}/7</span>
                        </div>
                    </div>
                </div>

                <!-- Tips -->
                <div class="card" style="background: #f0fdf4; border: 1px solid #bbf7d0;">
                    <div class="card__body">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="icon icon-light-bulb" style="color: #16a34a;"></span>
                            <h3 style="font-size: 14px; font-weight: 600; margin: 0; color: #166534;">Tips Konfigurasi</h3>
                        </div>
                        <ul style="font-size: 12px; color: #166534; margin: 0; padding-left: 16px; line-height: 1.8;">
                            <li>Aktifkan role sebelum mengatur siklus.</li>
                            <li>Gunakan window 7-14 hari untuk respons optimal.</li>
                            <li>Override pertanyaan Service Rating untuk modul spesifik.</li>
                            <li>Pertanyaan wajib selalu 3 kecuali ada override nonaktif.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- ===================== MODAL: Override Role ===================== -->
    <x-quantum.modal id="modal-override-role" color="primary" title="Atur Override Role"
        subtitle="Konfigurasi pertanyaan opsional khusus untuk role ini di modul ini.">
        <div class="mb-3">
            <label class="form-label">Role</label>
            <div style="background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px 12px; color: #64748b; font-size: 14px;">Mahasiswa</div>
        </div>
        <div class="mb-3">
            <label class="form-label">Pertanyaan Opsional untuk Role Ini</label>
            <p class="form-text text-muted" style="font-size: 12px; margin-bottom: 8px;">Centang pertanyaan opsional yang ingin ditampilkan untuk role Mahasiswa di modul ini. Kosongkan untuk menggunakan template default.</p>
            @foreach (['Kecepatan Respon (1-10)', 'Kelengkapan Fitur (1-5)', 'Kejelasan Informasi (1-5)', 'Kepuasan Keseluruhan (1-10)', 'Kemudahan Navigasi (1-5)'] as $q)
                <div class="form-check mb-1">
                    <input class="form-check-input" type="checkbox" id="override-q-{{ $loop->index }}" @checked($loop->first)>
                    <label class="form-check-label" for="override-q-{{ $loop->index }}" style="font-size: 14px;">{{ $q }}</label>
                </div>
            @endforeach
        </div>
        <x-slot:footer>
            <x-quantum.button color="default" outline data-dismiss="modal">Batal</x-quantum.button>
            <x-quantum.button type="button" color="primary" data-dismiss="modal">Simpan Override</x-quantum.button>
        </x-slot:footer>
    </x-quantum.modal>
</x-layout.admin>
