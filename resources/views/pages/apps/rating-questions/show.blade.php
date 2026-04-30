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
        <div class="col-12 col-md-8">
            <div class="card mb-3">
                <div class="card__body">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <h3 class="mb-0" style="margin-left: 5px;">
                            Detail Pertanyaan
                        </h3>
                        <span class="badge badge_secondary-helper badge_small" style="margin-left: 5px;">
                            Customer Effort Score
                        </span>
                        <span class="badge badge_secondary-default badge_small" style="margin-left: 5px;">
                            Tidak dapat diubah
                        </span>
                    </div>

                    <form style="margin-top: 16px;">
                        <div class="form-control mb-3">
                            <label class="form-control__label">Judul Pertanyaan</label>
                            <input type="text" class="form-control__input fw-medium mb-0"
                                value="{{ $question->question }}" readonly disabled />
                        </div>
                        @if($question->question_description)
                            <div class="form-control mb-3">
                                <label class="form-control__label">Deskripsi</label>
                                <textarea class="form-control__input mb-0" style="font-weight: 400;" rows="2" readonly
                                    disabled>{{ $question->question_description }}</textarea>
                            </div>
                        @endif
                        <div class="card mb-0" style="background: #f4f6f8;">
                            <div class="card__body">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h4 class="mb-0">Pengaturan Skala</h4>
                                    <span class="badge badge_secondary-default">
                                        <span class="icon icon-lock-closed"></span>
                                        Tidak dapat diubah
                                    </span>
                                </div>
                                <div class="grid mb-3">
                                    <div class="col-6">
                                        <div class="form-control">
                                            <label class="form-control__label">Nilai Minimum</label>
                                            <input type="number" class="form-control__input fw-bold mb-0"
                                                value="{{ $question->scale_min }}" readonly disabled />
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-control">
                                            <label class="form-control__label">Nilai Maksimum</label>
                                            <input type="number" class="form-control__input fw-bold mb-0"
                                                value="{{ $question->scale_max }}" readonly disabled />
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-control">
                                            <label class="form-control__label">Label Skor Terendah
                                                ({{ $question->scale_min }})</label>
                                            <input type="text" class="form-control__input mb-0"
                                                style="font-weight: 400;" value="{{ $question->label_min ?? '-' }}"
                                                readonly disabled />
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-control">
                                            <label class="form-control__label">Label Skor Tertinggi
                                                ({{ $question->scale_max }})</label>
                                            <input type="text" class="form-control__input mb-0"
                                                style="font-weight: 400;" value="{{ $question->label_max ?? '-' }}"
                                                readonly disabled />
                                        </div>
                                    </div>
                                </div>
                                <!-- <div class="card mb-0" style="margin-top: 16px;">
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
                                </div> -->
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <x-quantum.alert color="warning" title="Pertanyaan Wajib" class="mb-3 alert--no-close">
                Pertanyaan ini adalah pertanyaan standar sistem. Konten, skala, dan label tidak dapat diubah untuk
                menjaga konsistensi data rating.
            </x-quantum.alert>

            <x-quantum.alert color="info" title="Pengaturan Modul" class="mb-3 alert--no-close"
                style="margin-top: 16px;">
                Untuk mengatur modul mana yang menggunakan pertanyaan ini, gunakan tombol <strong>"Atur Template
                    Role"</strong> di
                halaman Manajemen Pertanyaan, lalu aktifkan role di <strong>Manajemen Modul & Siklus</strong>.
            </x-quantum.alert>
        </div>
    </div>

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