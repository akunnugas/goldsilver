<x-layout.admin>
    <x-slot:title>
        Manajemen Pertanyaan Rating
    </x-slot:title>
    <x-slot:subtitle>
        Kelola daftar pertanyaan rating yang tersedia
    </x-slot:subtitle>
    <x-slot:buttons>
        <x-quantum.button color="primary" size="small" data-toggle="modal" data-target="#modal-tambah">
            <span class="icon icon-plus-circle"></span> Tambah Pertanyaan
        </x-quantum.button>
    </x-slot:buttons>

    <x-quantum-alert />

    {{-- Info Box --}}
    <x-quantum.alert color="info" class="alert--no-close">
        <div class="d-flex" style="gap: 24px; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 200px;">
                <span class="icon icon-lock-closed"></span>
                <strong>Pertanyaan Wajib:</strong> Konten, skala, dan label sudah ditentukan sistem — tidak dapat
                diubah.
            </div>
            <div style="flex: 1; min-width: 200px;">
                <span class="icon icon-pencil-square"></span>
                <strong>Pertanyaan Opsional:</strong> Admin bisa membuat dan mengedit konten pertanyaan sesuai
                kebutuhan.
            </div>
        </div>
    </x-quantum.alert>

    {{-- PERTANYAAN WAJIB --}}
    <div class="card card-details">
        <div class="card-header">
            <div>
                <h2 class="card-title">Pertanyaan Wajib</h2>
                <p class="card-subtitle">Pertanyaan standar sistem. Konten, skala, dan label tidak dapat diubah untuk
                    menjaga konsistensi data rating.</p>
            </div>
        </div>
        <div class="card-body">
            <div class="card-table">
                <div class="card-table__content">
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th scope="col" class="cell-sorting">
                                        No.
                                    </th>
                                    <th scope="col" class="cell-sorting cell-sorting_active-asc">
                                        Pertanyaan
                                    </th>
                                    <th scope="col" class="cell-sorting">
                                        Skala
                                    </th>
                                    <th scope="col" class="cell-sorting">
                                        Dipasang di
                                    </th>
                                    <th scope="col" class="cell__action">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($mandatory as $i => $q)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>
                                            <h3 class="list-item__label">
                                                {{ $q['question'] }}
                                            </h3>
                                            <p class="list-item__value">
                                                {{ $q['question_description'] }}
                                            </p>
                                            <p class="list-item__value">
                                                {{ $q['label_min'] }} ({{ $q['scale_min'] }})
                                                <span class="icon icon-arrows-right-left"></span>
                                                {{ $q['label_max'] }} ({{ $q['scale_max'] }})
                                            </p>
                                        </td>
                                        <td>
                                            <span class="badge badge_secondary-default">
                                                {{ $q['scale_min'] }}-{{ $q['scale_max'] }}
                                            </span>
                                        </td>
                                        <td scope="row" class="cell__action">
                                            <span class="badge badge_secondary-success">
                                                @if($q['attached_count'] > 0)
                                                    <span class="fw-medium text-primary">{{ $q['attached_count'] }} modul</span>
                                                @else
                                                    <span class="text-muted">0 modul</span>
                                                @endif
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('apps.rating-questions.show', $q['id']) }}"
                                                class="btn btn_outline-default btn_small" fdprocessedid="ruw0m"
                                                title="Lihat Detail">
                                                <span class="icon icon-eye"></span>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted" style="padding: 24px;">
                                            Belum ada pertanyaan wajib.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-table__footer">
                    <div class="card-table__footer-left">
                        <p class="show-result">
                            Menampilkan <b>1-10</b> dari Total 235 data
                        </p>
                    </div>
                    <div class="card-table__footer-right">
                        <div id="paginate-2"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-quantum.alert color="warning" class="alert--no-close">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <strong>Batas Skor Rendah (Threshold)</strong><br>
                Modul dengan rata-rata skor pertanyaan wajib di bawah <strong>3.0</strong> akan ditandai sebagai "Perlu
                Perhatian" di halaman Kualitas Modul.<br>
                Catatan: Semua skor dinormalisasi ke skala 1-5 sebelum dihitung rata-ratanya.
            </div>
            <x-quantum.button color="warning" size="small" data-toggle="modal" data-target="#modal-threshold" outline>
                <span class="icon icon-cog-6-tooth"></span> Ubah Threshold
            </x-quantum.button>
        </div>
    </x-quantum.alert>

    {{-- PERTANYAAN OPSIONAL --}}
    <div class="card card-details">
        <div class="card-header">
            <div>
                <h2 class="card-title">Pertanyaan Opsional</h2>
                <p class="card-subtitle">Pertanyaan tambahan yang bisa dibuat dan diedit
                    sesuai kebutuhan. Bersifat opsional untuk user.</p>
            </div>
            <x-quantum.button color="primary" size="small" data-toggle="modal" data-target="#modal-tambah-pertanyaan">
                <span class="icon icon-plus-circle"></span> Tambah Pertanyaan
            </x-quantum.button>
        </div>
        <div class="card-body">
            <div class="card-table">
                <div class="card-table__content">
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th scope="col" class="cell-sorting">
                                        No.
                                    </th>
                                    <th scope="col" class="cell-sorting cell-sorting_active-asc">
                                        Pertanyaan
                                    </th>
                                    <th scope="col" class="cell-sorting">
                                        Skala
                                    </th>
                                    <th scope="col" class="cell-sorting">
                                        Dipasang di
                                    </th>
                                    <th scope="col" class="cell__action">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($optional as $i => $q)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>
                                            <h3 class="list-item__label">
                                                {{ $q['question'] }}
                                            </h3>
                                            <p class="list-item__value">
                                                {{ $q['question_description'] }}
                                            </p>
                                        </td>
                                        <td>
                                            <span class="badge badge_secondary-default">
                                                {{ $q['scale_min'] }}-{{ $q['scale_max'] }}
                                            </span>
                                        </td>
                                        <td scope="row" class="cell__action">
                                            <span class="badge badge_secondary-success">
                                                @if($q['attached_count'] > 0)
                                                    <span class="fw-medium text-primary">{{ $q['attached_count'] }} modul</span>
                                                @else
                                                    <span class="text-muted">0 modul</span>
                                                @endif
                                            </span>
                                        </td>
                                        <td>
                                            <div class="list-item__action">
                                                <button class="btn btn_outline-default btn_small" fdprocessedid="ruw0m">
                                                    <span class="icon icon-eye-solid"></span>
                                                </button>
                                                <button class="btn btn_outline-default btn_small" fdprocessedid="venee">
                                                    <span class="icon icon-ellipsis-vertical-solid"></span>
                                                </button>
                                            </div>

                                            <!-- <a href="{{ route('apps.rating-questions.show', $q['id']) }}"
                                                            class="btn btn_outline-default btn_small" fdprocessedid="ruw0m"
                                                            title="Lihat Detail">
                                                            <span class="icon icon-eye"></span>
                                                        </a>
                                                        <a href="{{ route('apps.rating-questions.show', $q['id']) }}"
                                                                    class="btn btn_outline-default btn_small-icon-only" title="Lihat Detail">
                                                                    <span class="icon icon-eye"></span>
                                                                </a>
                                                        <a href="#" class="btn btn_outline-default btn_small-icon-only" title="Edit"
                                                            data-toggle="modal" data-target="#modal-edit-{{ $q['id'] }}">
                                                            <span class="icon icon-pencil-square"></span>
                                                        </a>
                                                        <a href="#" class="btn btn_outline-default btn_small-icon-only text-danger"
                                                            title="Arsipkan" data-toggle="modal"
                                                            data-target="#modal-arsip-{{ $q['id'] }}">
                                                            <span class="icon icon-archive-box"></span>
                                                        </a> -->
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted" style="padding: 24px;">
                                            Belum ada pertanyaan wajib.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-table__footer">
                    <div class="card-table__footer-left">
                        <p class="show-result">
                            Menampilkan <b>1-10</b> dari Total 235 data
                        </p>
                    </div>
                    <div class="card-table__footer-right">
                        <div id="paginate-2"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- PERTANYAAN DIARSIPKAN --}}
    @if($archivedList->count() > 0)
        <div class="card card-details">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Pertanyaan Diarsipkan</h2>
                    <p class="card-subtitle">Pertanyaan yang sudah diarsipkan. Data historis
                        rating tet
                </div>
            </div>
            <div class="card-body">
                <div class="card-table">
                    <div class="card-table__content">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th scope="col" class="cell-sorting">
                                            No.
                                        </th>
                                        <th scope="col" class="cell-sorting cell-sorting_active-asc">
                                            Pertanyaan
                                        </th>
                                        <th scope="col" class="cell-sorting">
                                            Skala
                                        </th>
                                        <th scope="col" class="cell-sorting">
                                            Diarsipkan
                                        </th>
                                        <th scope="col" class="cell__action">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($archivedList as $i => $q)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>
                                                <h3 class="list-item__label">
                                                    {{ $q['question'] }}
                                                </h3>
                                                <p class="list-item__value">
                                                    {{ $q['question_description'] }}
                                                </p>
                                            </td>
                                            <td>
                                                <span class="badge badge_secondary-default">
                                                    {{ $q['scale_min'] }}-{{ $q['scale_max'] }}
                                                </span>
                                            </td>
                                            <td scope="row" class="cell__action">
                                                @if(!empty($q['deleted_at']))
                                                    <h4 class="list-item__label">
                                                        <span class="icon icon-clock"></span>
                                                        {{ \Carbon\Carbon::parse($q['deleted_at'])->format('d M Y') }}
                                                    </h4>
                                                    <p class="list-item__value">
                                                        oleh {{ $q['deleted_by'] }}
                                                    </p>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="#" class="btn btn_outline-default btn_small-icon-only text-success"
                                                    title="Restore" data-toggle="modal"
                                                    data-target="#modal-restore-{{ $q['id'] }}">
                                                    <span class="icon icon-arrow-uturn-left"></span>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted" style="padding: 24px;">
                                                Belum ada pertanyaan wajib.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-table__footer">
                        <div class="card-table__footer-left">
                            <p class="show-result">
                                Menampilkan <b>1-10</b> dari Total 235 data
                            </p>
                        </div>
                        <div class="card-table__footer-right">
                            <div id="paginate-2"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL TAMBAH --}}
    <x-quantum.modal id="modal-tambah" color="primary" title="Tambah Pertanyaan Opsional"
        form-action="{{ route('apps.rating-questions.store') }}" form-method="POST"
        subtitle="Buat pertanyaan opsional baru untuk digunakan di modul rating">
        @csrf
        <div style="display: flex; flex-direction: column;">
            <div class="form-control">
                <label class="form-control__label">Judul Pertanyaan <span class="important">*</span></label>
                <input type="text" name="question" class="form-control__input"
                    placeholder="Contoh: Kecepatan Respon Sistem" value="{{ old('question') }}" maxlength="255"
                    required />
                @error('question')<span class="form-control__helper error">{{ $message }}</span>@enderror
            </div>
            <div class="form-control">
                <label class="form-control__label">Deskripsi</label>
                <textarea name="question_description" class="form-control__input" rows="2" maxlength="500"
                    placeholder="Penjelasan tambahan untuk membantu user memahami pertanyaan">{{ old('question_description') }}</textarea>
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
                                <option value="{{ $v }}" {{ old('scale_max', 5) == $v ? 'selected' : '' }}>{{ $v }}</option>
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
                            placeholder="Contoh: Sangat Tidak Puas" value="{{ old('label_min') }}" maxlength="100"
                            required />
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-control">
                        <label class="form-control__label">Label Skor Tertinggi <span class="important">*</span></label>
                        <input type="text" name="label_max" class="form-control__input"
                            placeholder="Contoh: Sangat Puas" value="{{ old('label_max') }}" maxlength="100" required />
                    </div>
                </div>
            </div>
        </div>
        <x-slot:footer>
            <x-quantum.button color="default" outline data-dismiss="modal">Batal</x-quantum.button>
            <x-quantum.button type="submit" color="primary">
                <span class="icon icon-check"></span> Simpan
            </x-quantum.button>
        </x-slot:footer>
    </x-quantum.modal>

    {{-- MODAL EDIT PER OPSIONAL --}}
    @foreach($optional as $q)
        <x-quantum.modal id="modal-edit-{{ $q['id'] }}" color="primary" title="Edit Pertanyaan"
            form-action="{{ route('apps.rating-questions.update', $q['id']) }}" form-method="PUT"
            subtitle="{{ $q['question'] }}">
            @csrf
            <div style="display: flex; flex-direction: column;">
                <div class="form-control">
                    <label class="form-control__label">Judul Pertanyaan <span class="important">*</span></label>
                    <input type="text" name="question" class="form-control__input" value="{{ $q['question'] }}"
                        maxlength="255" required />
                </div>
                <div class="form-control">
                    <label class="form-control__label">Deskripsi</label>
                    <textarea name="question_description" class="form-control__input" rows="2"
                        maxlength="500">{{ $q['question_description'] }}</textarea>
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
                                    <option value="{{ $v }}" {{ $q['scale_max'] == $v ? 'selected' : '' }}>{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="grid">
                    <div class="col-6">
                        <div class="form-control">
                            <label class="form-control__label">Label Skor Terendah <span class="important">*</span></label>
                            <input type="text" name="label_min" class="form-control__input" value="{{ $q['label_min'] }}"
                                maxlength="100" required />
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-control">
                            <label class="form-control__label">Label Skor Tertinggi <span class="important">*</span></label>
                            <input type="text" name="label_max" class="form-control__input" value="{{ $q['label_max'] }}"
                                maxlength="100" required />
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

        <x-quantum.modal id="modal-arsip-{{ $q['id'] }}" color="warning" title="Arsipkan Pertanyaan"
            form-action="{{ route('apps.rating-questions.archive', $q['id']) }}" form-method="PUT"
            subtitle="{{ $q['question'] }}">
            @csrf

            <div style="display: flex; flex-direction: column; gap: 12px;">
                <p style="margin: 0;">Apakah Anda yakin ingin mengarsipkan pertanyaan ini?</p>

                <div class="card" style="background-color: #f5f6f8; box-shadow: none;">
                    <div class="card__body">
                        <strong>{{ $q['question'] }}</strong>
                        @if(!empty($q['question_description']))
                            <div class="text-muted" style="font-size: 13px;">{{ $q['question_description'] }}</div>
                        @endif
                    </div>
                </div>

                <x-quantum.alert color="warning" class="alert--no-close">
                    <strong>Catatan:</strong><br>
                    <ul>
                        <li>Pertanyaan akan diarsipkan dari semua modul yang menggunakannya</li>
                        <li>Data rating historis tetap tersimpan</li>
                        <li>Pertanyaan dapat di-restore kapan saja</li>
                    </ul>
                </x-quantum.alert>
            </div>

            <x-slot:footer>
                <x-quantum.button color="default" outline data-dismiss="modal">Batal</x-quantum.button>
                <x-quantum.button type="submit" color="warning">
                    <span class="icon icon-archive-box"></span> Ya, Arsipkan
                </x-quantum.button>
            </x-slot:footer>
        </x-quantum.modal>
    @endforeach

    {{-- MODAL RESTORE PER ARSIP --}}
    @foreach($archivedList as $q)
        <x-quantum.modal id="modal-restore-{{ $q['id'] }}" color="success" title="Restore Pertanyaan"
            form-action="{{ route('apps.rating-questions.restore', $q['id']) }}" form-method="PUT"
            subtitle="{{ $q['question'] }}">
            @csrf
            <div style="display: flex; flex-direction: column; gap: 12px;">
                <p style="margin: 0;">Apakah Anda yakin ingin mengembalikan pertanyaan ini?</p>

                <div class="card" style="background-color: #f5f6f8; box-shadow: none;">
                    <div class="card__body">
                        <strong>{{ $q['question'] }}</strong>
                        @if(!empty($q['question_description']))
                            <div class="text-muted" style="font-size: 13px;">{{ $q['question_description'] }}</div>
                        @endif
                    </div>
                </div>

                <x-quantum.alert color="success" class="alert--no-close">
                    <strong>Catatan:</strong><br>
                    <ul>
                        <li>Pertanyaan akan kembali aktif dan tersedia untuk dipasang ke role</li>
                        <li>Gunakan tombol "Atur Template Role" untuk mengatur role mana yang menggunakan pertanyaan ini
                        </li>
                    </ul>
                </x-quantum.alert>
            </div>

            <x-slot:footer>
                <x-quantum.button color="default" outline data-dismiss="modal">Batal</x-quantum.button>
                <x-quantum.button type="submit" color="success">
                    <span class="icon icon-arrow-uturn-left"></span> Ya, Restore
                </x-quantum.button>
            </x-slot:footer>
        </x-quantum.modal>
    @endforeach

</x-layout.admin>