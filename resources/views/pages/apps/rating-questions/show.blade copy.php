<x-layout.admin>
    <x-slot:title>
        {{ $question->is_mandatory ? 'Detail Pertanyaan Wajib' : ($question->trashed() ? 'Detail Pertanyaan Diarsipkan' : 'Detail Pertanyaan Opsional') }}
    </x-slot:title>
    <x-slot:subtitle>
        {{ $question->question }}
    </x-slot:subtitle>
    <x-slot:buttons>
        <x-quantum.button color="default" :href="route('apps.rating-questions.index')" outline size="small">
            <span class="icon icon-arrow-left"></span> Kembali
        </x-quantum.button>
        @if(!$question->is_mandatory && !$question->trashed())
            <x-quantum.button color="primary" size="small" data-toggle="modal" data-target="#modal-edit">
                <span class="icon icon-pencil-square"></span> Edit
            </x-quantum.button>
            <x-quantum.button color="warning" size="small" data-toggle="modal" data-target="#modal-arsip">
                <span class="icon icon-archive-box"></span> Arsipkan
            </x-quantum.button>
        @endif
        @if(!$question->is_mandatory && $question->trashed())
            <x-quantum.button color="success" size="small" data-toggle="modal" data-target="#modal-restore">
                <span class="icon icon-arrow-uturn-left"></span> Restore
            </x-quantum.button>
        @endif
    </x-slot:buttons>

    <x-quantum-alert />

    @push('head')
        <style>
            .scale-btn {
                width: 36px;
                height: 36px;
                border: 2px solid #e0e3e7;
                border-radius: 6px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 13px;
                font-weight: 600;
                color: #40516b;
            }
        </style>
    @endpush

    <div class="grid" style="align-items: start;">
        {{-- DETAIL PERTANYAAN (2/3) --}}
        <div class="col-12 col-md-8">
            <div class="card mb-3">
                <div class="card__body">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        @if($question->is_mandatory)
                            <span class="icon icon-lock-closed text-muted"></span>
                            <h3 class="mb-0">Detail Pertanyaan</h3>
                            <x-quantum.badge color="primary">Tidak dapat diubah</x-quantum.badge>
                        @else
                            <h3 class="mb-0">Detail Pertanyaan</h3>
                            @if($question->trashed())
                                <x-quantum.badge>Diarsipkan</x-quantum.badge>
                            @else
                                <x-quantum.badge color="success">Aktif</x-quantum.badge>
                            @endif
                        @endif
                    </div>

                    <div class="form-control mb-3">
                        <label class="form-control__label">Judul Pertanyaan</label>
                        <p class="form-control__label fw-medium mb-0">{{ $question->question }}</p>
                    </div>

                    @if($question->question_description)
                        <div class="form-control mb-3">
                            <label class="form-control__label">Deskripsi</label>
                            <p class="form-control__label mb-0" style="font-weight: 400;">
                                {{ $question->question_description }}</p>
                        </div>
                    @endif

                    {{-- Pengaturan Skala --}}
                    <div class="card mb-0" style="background: #f4f6f8;">
                        <div class="card__body">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h4 class="mb-0">Pengaturan Skala</h4>
                                @if($question->is_mandatory)
                                    <x-quantum.badge>
                                        <span class="icon icon-lock-closed"></span> Tidak dapat diubah
                                    </x-quantum.badge>
                                @endif
                            </div>
                            <div class="grid mb-3">
                                <div class="col-6">
                                    <div class="form-control">
                                        <label class="form-control__label">Nilai Minimum</label>
                                        <p class="form-control__label fw-bold mb-0">{{ $question->scale_min }}</p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-control">
                                        <label class="form-control__label">Nilai Maksimum</label>
                                        <p class="form-control__label fw-bold mb-0">{{ $question->scale_max }}</p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-control">
                                        <label class="form-control__label">Label Skor Terendah
                                            ({{ $question->scale_min }})</label>
                                        <p class="form-control__label mb-0" style="font-weight: 400;">
                                            {{ $question->label_min ?? '-' }}</p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-control">
                                        <label class="form-control__label">Label Skor Tertinggi
                                            ({{ $question->scale_max }})</label>
                                        <p class="form-control__label mb-0" style="font-weight: 400;">
                                            {{ $question->label_max ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>
                            {{-- Preview Skala --}}
                            <div class="card mb-0">
                                <div class="card__body">
                                    <p class="text-muted mb-2" style="font-size: 12px;">Preview skala:</p>
                                    <div class="d-flex align-items-center gap-2" style="flex-wrap: wrap;">
                                        @if($question->label_min)
                                            <span class="text-muted" style="font-size: 12px; white-space: nowrap;">
                                                {{ $question->label_min }}
                                            </span>
                                        @endif
                                        <div class="d-flex gap-1" style="flex-wrap: wrap;">
                                            @for($v = $question->scale_min; $v <= $question->scale_max; $v++)
                                                <span class="scale-btn">{{ $v }}</span>
                                            @endfor
                                        </div>
                                        @if($question->label_max)
                                            <span class="text-muted" style="font-size: 12px; white-space: nowrap;">
                                                {{ $question->label_max }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- PANEL INFO (1/3) --}}
        <div class="col-12 col-md-4">
            {{-- Status --}}
            @if($question->is_mandatory)
                <x-quantum.alert color="warning" title="Pertanyaan Wajib" class="mb-3">
                    <span class="icon icon-lock-closed"></span>
                    Pertanyaan ini adalah standar sistem. Konten, skala, dan label tidak dapat diubah untuk menjaga
                    konsistensi data rating.
                </x-quantum.alert>
            @elseif($question->trashed())
                <x-quantum.alert color="default" title="Status: Diarsipkan" class="mb-3">
                    Pertanyaan ini tidak aktif. Gunakan <strong>Restore</strong> untuk mengaktifkan kembali.
                </x-quantum.alert>
            @else
                <x-quantum.alert color="success" title="Status: Aktif" class="mb-3">
                    Pertanyaan ini tersedia untuk dipasang ke role/modul.
                </x-quantum.alert>
            @endif

            {{-- Dipasang di --}}
            <div class="card mb-3">
                <div class="card__body">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="icon icon-link text-muted"></span>
                        <h4 class="mb-0">Dipasang di</h4>
                    </div>
                    @if($attachedCount > 0)
                        <p class="fw-bold text-primary mb-0" style="font-size: 24px;">{{ $attachedCount }}</p>
                        <p class="text-muted mb-0" style="font-size: 12px;">modul menggunakan pertanyaan ini</p>
                    @else
                        <p class="text-muted mb-0" style="font-size: 13px;">Belum dipasang ke modul manapun</p>
                    @endif
                </div>
            </div>

            {{-- Riwayat --}}
            <div class="card mb-0">
                <div class="card__body">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="icon icon-clock text-muted"></span>
                        <h4 class="mb-0">Riwayat</h4>
                    </div>
                    <div class="text-muted" style="font-size: 12px; display: flex; flex-direction: column; gap: 4px;">
                        <div>Dibuat:
                            <strong>{{ $question->created_at ? $question->created_at->format('d M Y') : '-' }}</strong>
                        </div>
                        @if($question->created_by)
                            <div>Oleh: <strong>{{ $question->created_by }}</strong></div>
                        @endif
                        <div>Diperbarui:
                            <strong>{{ $question->updated_at ? $question->updated_at->format('d M Y') : '-' }}</strong>
                        </div>
                        @if(!$question->is_mandatory && $question->trashed() && $question->deleted_at)
                            <div>Diarsipkan: <strong>{{ $question->deleted_at->format('d M Y') }}</strong></div>
                            @if($question->deleted_by)
                                <div>Oleh: <strong>{{ $question->deleted_by }}</strong></div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL EDIT --}}
    @if(!$question->is_mandatory && !$question->trashed())
        <x-quantum.modal id="modal-edit" color="primary" title="Edit Pertanyaan"
            form-action="{{ route('apps.rating-questions.update', $question->id) }}" form-method="PUT"
            subtitle="{{ $question->question }}">
            @csrf
            <div style="display: flex; flex-direction: column; gap: 16px;">
                <div class="form-control">
                    <label class="form-control__label">Judul Pertanyaan <span class="important">*</span></label>
                    <input type="text" name="question" class="form-control__input" value="{{ $question->question }}"
                        maxlength="255" required />
                </div>
                <div class="form-control">
                    <label class="form-control__label">Deskripsi</label>
                    <textarea name="question_description" class="form-control__input" rows="2"
                        maxlength="500">{{ $question->question_description }}</textarea>
                </div>
                <div class="grid">
                    <div class="col-6">
                        <div class="form-control">
                            <label class="form-control__label">Skala Minimum</label>
                            <input type="number" value="1" class="form-control__input" readonly disabled />
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-control">
                            <label class="form-control__label">Skala Maksimum <span class="important">*</span></label>
                            <select name="scale_max" class="form-control__input" required>
                                @foreach(range(5, 10) as $v)
                                    <option value="{{ $v }}" {{ $question->scale_max == $v ? 'selected' : '' }}>{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="grid">
                    <div class="col-6">
                        <div class="form-control">
                            <label class="form-control__label">Label Skor Terendah <span class="important">*</span></label>
                            <input type="text" name="label_min" class="form-control__input"
                                value="{{ $question->label_min }}" maxlength="100" required />
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-control">
                            <label class="form-control__label">Label Skor Tertinggi <span class="important">*</span></label>
                            <input type="text" name="label_max" class="form-control__input"
                                value="{{ $question->label_max }}" maxlength="100" required />
                        </div>
                    </div>
                </div>
            </div>
            <x-slot:footer>
                <x-quantum.button color="default" outline data-dismiss="modal">Batal</x-quantum.button>
                <x-quantum.button type="submit" color="primary">
                    <span class="icon icon-check"></span> Simpan Perubahan
                </x-quantum.button>
            </x-slot:footer>
        </x-quantum.modal>

        <x-quantum.modal id="modal-arsip" color="warning" title="Arsipkan Pertanyaan"
            form-action="{{ route('apps.rating-questions.archive', $question->id) }}" form-method="PUT"
            subtitle="{{ $question->question }}">
            @csrf
            <x-quantum.alert color="warning">
                Pertanyaan akan diarsipkan. Data rating historis tetap tersimpan. Bisa di-restore kapan saja.
            </x-quantum.alert>
            <x-slot:footer>
                <x-quantum.button color="default" outline data-dismiss="modal">Batal</x-quantum.button>
                <x-quantum.button type="submit" color="warning">
                    <span class="icon icon-archive-box"></span> Ya, Arsipkan
                </x-quantum.button>
            </x-slot:footer>
        </x-quantum.modal>
    @endif

    @if(!$question->is_mandatory && $question->trashed())
        <x-quantum.modal id="modal-restore" color="success" title="Restore Pertanyaan"
            form-action="{{ route('apps.rating-questions.restore', $question->id) }}" form-method="PUT"
            subtitle="{{ $question->question }}">
            @csrf
            <x-quantum.alert color="success">
                Pertanyaan akan kembali aktif dan tersedia untuk dipasang ke role/modul.
            </x-quantum.alert>
            <x-slot:footer>
                <x-quantum.button color="default" outline data-dismiss="modal">Batal</x-quantum.button>
                <x-quantum.button type="submit" color="success">
                    <span class="icon icon-arrow-uturn-left"></span> Ya, Restore
                </x-quantum.button>
            </x-slot:footer>
        </x-quantum.modal>
    @endif

</x-layout.admin>