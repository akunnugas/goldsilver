# SIMKERMA — Kiro Development Spec
## Iterasi Pengembangan: Compliance Regulasi & Pelaporan IKU
**Berdasarkan:** UU No. 12 Tahun 2012, Permendikbud No. 14 Tahun 2014, Kepmendikti No. 358/M/KEP/2025  
**Output:** HTML murni (tanpa framework)  
**Sifat:** Tambahan/modifikasi di atas mockup existing yang sudah kamu buat sebelumnya

---

## Konteks

SIMKERMA (Sistem Informasi Manajemen Kerjasama) adalah platform perguruan tinggi untuk mencatat, mengelola, dan melaporkan kerjasama institusional. Mockup yang sudah ada mencerminkan kondisi sistem saat ini. Tugas kamu adalah **mengembangkan iterasi berikutnya** dengan menambahkan lima fitur baru yang menutup gap kepatuhan regulasi dan mendukung pelaporan IKU Kepmendikti No. 358/M/KEP/2025.

---

## Fitur 1 — Checklist 8 Elemen Wajib Perjanjian (Pasal 47)

### Latar belakang
Permendikbud No. 14 Tahun 2014 Pasal 47 mewajibkan setiap perjanjian kerjasama memuat 8 elemen. Saat ini SIMKERMA hanya mengakomodir 4 elemen secara digital; 4 elemen lainnya hanya tersimpan di dalam file PDF yang diunggah — tidak bisa dicari atau diaudit.

### Yang perlu dibangun
Tambahkan **section "Kelengkapan Perjanjian"** di dalam form input/edit perjanjian kerjasama, berisi checklist interaktif 8 elemen wajib berikut:

| # | Elemen | Status existing |
|---|--------|-----------------|
| a | Waktu penandatanganan kerjasama | Sudah ada (field tanggal MoU) |
| b | Identitas para pihak | Sudah ada (modul Mitra) |
| c | Ruang lingkup kerjasama | Sudah ada (modul Kegiatan) |
| d | Hak dan kewajiban masing-masing pihak | **Belum ada — perlu checkbox baru** |
| e | Jangka waktu kerjasama | Sudah ada (tanggal mulai–selesai) |
| f | Keadaan kahar (force majeur) | **Belum ada — perlu checkbox baru** |
| g | Penyelesaian sengketa para pihak | **Belum ada — perlu checkbox baru** |
| h | Sanksi atas pelanggaran kerjasama | **Belum ada — perlu checkbox baru** |

### Spesifikasi UI
- Elemen a, b, c, e tampil sebagai **checkbox disabled + checked** dengan label "Otomatis terisi dari data sistem" — menunjukkan bahwa data sudah ada di sistem
- Elemen d, f, g, h tampil sebagai **checkbox aktif** yang harus dicentang pengguna, masing-masing dilengkapi:
  - Checkbox: "Klausul ini termuat dalam dokumen perjanjian"
  - Textarea ringkasan opsional (placeholder: "Ringkasan singkat klausul — opsional")
- Tampilkan **progress indicator** "X dari 8 elemen terpenuhi" yang update secara real-time saat checkbox dicentang
- Jika ada elemen wajib aktif yang belum dicentang saat form akan disimpan, tampilkan **warning inline** (bukan blocking alert): "Perhatian: masih ada elemen wajib yang belum dikonfirmasi"

### Acceptance criteria
- [ ] 4 checkbox otomatis (a,b,c,e) tampil dalam keadaan checked dan tidak bisa diubah
- [ ] 4 checkbox aktif (d,f,g,h) bisa dicentang dan memiliki textarea masing-masing
- [ ] Counter "X/8 elemen terpenuhi" terupdate real-time
- [ ] Warning muncul jika ada elemen aktif yang belum dicentang saat tombol Simpan diklik
- [ ] Textarea menjadi visible/expanded hanya saat checkbox dicentang (collapsed by default)

---

## Fitur 2 — Kategorisasi Jenis Kerjasama (Pasal 4)

### Latar belakang
Regulasi membedakan kerjasama secara tegas menjadi dua kategori utama: **Akademik** dan **Non-Akademik**. Pemisahan ini penting untuk filtering laporan, pelaporan ke Dirjen Dikti, dan akreditasi BAN-PT. Field "Jenis Mitra" yang lebih granular juga diperlukan agar sistem bisa mengekstrak denominator IKU 5 secara otomatis.

### Yang perlu dibangun
Tambahkan dua field di bagian atas form perjanjian (sebelum field detail lainnya):

**Field A — "Jenis Kerjasama" (radio button / segmented control):**
- ⬤ Akademik
- ⬤ Non-Akademik

**Penjelasan kontekstual** (muncul di bawah pilihan, berubah sesuai pilihan):
- Jika Akademik: *"Kerjasama yang berkaitan langsung dengan kegiatan pendidikan, penelitian, dan pengabdian masyarakat (Ps. 4 Permendikbud 14/2014)"*
- Jika Non-Akademik: *"Kerjasama di luar kegiatan akademik, mencakup pengelolaan aset, usaha, dan layanan lainnya (Ps. 4 Permendikbud 14/2014)"*

**Field B — "Jenis Mitra" (radio button, wajib diisi):**
- ⬤ Antar Perguruan Tinggi
- ⬤ Industri / Startup / UMKM
- ⬤ Pemerintah / BUMN / BUMD
- ⬤ Lembaga / Organisasi Nirlaba
- ⬤ Lembaga Internasional / Multilateral

> Catatan: IKU 5 hanya menghitung kerjasama dengan industri/startup/lembaga — bukan antar-PT. Field "Jenis Mitra" memungkinkan sistem mengekstrak denominator IKU 5 secara otomatis.

### Acceptance criteria
- [ ] Field Jenis Kerjasama dan Jenis Mitra muncul di bagian atas form, sebelum field lainnya
- [ ] Teks penjelasan kontekstual berubah sesuai pilihan Jenis Kerjasama
- [ ] Field Jenis Mitra menampilkan 5 opsi radio button
- [ ] Kedua field wajib diisi — validasi muncul jika kosong saat form disimpan
- [ ] Nilai tersimpan dan tampil di halaman detail perjanjian sebagai badge/label

---

## Fitur 3 — Sub-Bentuk Kerjasama Multi-Select (Pasal 7 & Pasal 23)

### Latar belakang
Regulasi mendefinisikan 14 sub-bentuk kerjasama akademik antar-PT (Ps. 7) dan 9 bentuk kerjasama PT dengan Dunia Usaha (Ps. 23). Saat ini SIMKERMA tidak mengakomodir sub-kategorisasi ini, sehingga laporan per jenis kerjasama tidak bisa dibuat — padahal dibutuhkan untuk pelaporan IKU dan BAN-PT.

### Yang perlu dibangun
Tambahkan field **"Bentuk Kerjasama"** yang muncul **setelah** field Jenis Kerjasama (Fitur 2) dipilih, dengan daftar opsi yang berbeda tergantung pilihan:

#### Jika pilihan = Akademik (Pasal 7):
Tampilkan multi-select checkbox dengan 14 opsi:
1. Penyelenggaraan pendidikan, penelitian, dan pengabdian kepada masyarakat
2. Penjaminan mutu internal
3. Penerimaan dan/atau perpindahan mahasiswa
4. Transfer kredit
5. Penugasan dosen senior sebagai pembina
6. Pertukaran dosen dan/atau mahasiswa
7. Pemanfaatan bersama sumber daya
8. Penerbitan berkala ilmiah
9. Penyelenggaraan seminar bersama
10. Pengembangan kurikulum
11. Pengembangan sistem informasi
12. Pemberian beasiswa dan/atau bantuan biaya pendidikan
13. Layanan keahlian praktis oleh dosen tamu
14. Bentuk lain yang dianggap perlu (dengan field teks tambahan)

#### Jika pilihan = Non-Akademik (Pasal 23 — PT dengan Dunia Usaha/Pemerintah):
Tampilkan multi-select checkbox dengan 9 opsi:
1. Pengembangan sumber daya manusia
2. Penelitian dan pengembangan
3. Pemanfaatan aset
4. Penyelenggaraan kegiatan
5. Pengembangan dan/atau pemanfaatan teknologi informasi dan komunikasi
6. Kegiatan bisnis
7. Pertukaran sumber daya
8. Pelayanan kesehatan
9. Bentuk lain yang dianggap perlu (dengan field teks tambahan)

### Spesifikasi UI
- Tampilkan sebagai **daftar checkbox** dengan grouping yang jelas, bukan dropdown biasa (agar semua opsi terlihat sekaligus)
- Sertakan **counter** "X bentuk dipilih" di header section
- Opsi "Bentuk lain" jika dicentang, expand sebuah text input untuk mengisi keterangan
- Di halaman detail perjanjian, tampilkan bentuk-bentuk yang dipilih sebagai **tags/chips**
- Ketika sub-bentuk yang berpotensi menghasilkan luaran IKU 5 dipilih (misalnya: "Penelitian dan pengembangan", "Penerbitan berkala ilmiah", "Pengembangan sistem informasi"), munculkan **prompt kontekstual**: *"Kerjasama ini berpotensi menghasilkan luaran yang dapat dilaporkan sebagai IKU 5. Tambahkan luaran di tab Luaran Kerjasama."*

### Acceptance criteria
- [ ] Daftar opsi berubah otomatis sesuai pilihan Jenis Kerjasama (Fitur 2)
- [ ] Minimal satu bentuk wajib dipilih — validasi muncul jika kosong saat form disimpan
- [ ] Opsi "Bentuk lain" menampilkan text input saat dicentang
- [ ] Counter "X bentuk dipilih" terupdate real-time
- [ ] Pilihan tampil sebagai tags di halaman detail perjanjian
- [ ] Prompt kontekstual IKU 5 muncul ketika sub-bentuk relevan dipilih

---

## Fitur 4 — Pencatatan Luaran Kerjasama (IKU 5 — WAJIB)

### Latar belakang
Kepmendikti No. 358/M/KEP/2025 menetapkan IKU 5 sebagai **IKU WAJIB**: persentase luaran hasil kerjasama PT dengan industri/lembaga. Formula IKU 5:

> **Jumlah luaran hasil kerjasama PT dan startup/industri/lembaga ÷ Total Kerjasama PT × 100%**

Saat ini SIMKERMA hanya mencatat bahwa kerjasama *ada* — tidak ada modul untuk mencatat apa yang *dihasilkan*. Akibatnya PT tidak bisa mengekstrak data IKU 5 dari sistem dan harus input ulang secara manual di tempat lain.

### Yang perlu dibangun
Tambahkan **tab "Luaran Kerjasama"** di halaman detail setiap entri kerjasama, berisi daftar luaran yang bisa ditambahkan secara bertahap (saat berlangsung maupun setelah selesai).

#### Tipe luaran yang bisa dicatat (sesuai kriteria IKU 5):

**A. Karya Tulis Ilmiah**
- Jurnal ilmiah / artikel
  - Field: Judul, Nama Jurnal, Tahun Terbit, Indeksasi (Scopus / WoS / Sinta / Lainnya), Link DOI
- Buku akademik / book chapter
  - Field: Judul, Penerbit, ISBN, Tahun Terbit
- Studi kasus kolaborasi
  - Field: Judul, Dipublikasikan di, Tahun

**B. Karya Terapan**
- Produk fisik / digital / algoritme / prototipe
  - Field: Nama Produk, Deskripsi singkat, Status HKI (Tidak ada / Didaftarkan / Granted), Nomor HKI (jika ada)
- Pengembangan invensi bersama mitra
  - Field: Judul Invensi, Status (R&D / Prototipe / Siap Pasar / Dikomersialisasikan), Nomor Paten (jika ada)

**C. Karya Seni** *(khusus PT seni/budaya)*
- Field: Judul Karya, Jenis (Visual / Audio / Audio-Visual / Pertunjukan), Event/Pameran, Tahun

#### Status luaran (wajib diisi untuk setiap luaran):
- 🔵 Direncanakan
- 🟡 Dalam proses
- 🟢 Terealisasi / Dipublikasikan

### Spesifikasi UI
- Tab "Luaran Kerjasama" muncul di halaman detail perjanjian, di samping tab informasi umum
- Tombol **"+ Tambah Luaran"** membuka form dengan dropdown tipe (A/B/C) dan field yang menyesuaikan secara dinamis
- Daftar luaran tampil sebagai card list dengan badge tipe dan badge status
- Di bagian atas tab, tampilkan **ringkasan**: "X luaran tercatat — Y terealisasi"
- Luaran dengan status "Terealisasi" dan mitra bertipe Industri/Startup/Lembaga otomatis diberi indikator **"Terhitung di IKU 5"**

### Acceptance criteria
- [ ] Tab "Luaran Kerjasama" muncul di setiap halaman detail kerjasama
- [ ] Form tambah luaran memiliki dropdown tipe dengan field yang berubah dinamis sesuai tipe yang dipilih
- [ ] Setiap luaran memiliki field status (Direncanakan / Dalam proses / Terealisasi)
- [ ] Ringkasan "X luaran / Y terealisasi" tampil di header tab
- [ ] Luaran yang memenuhi syarat IKU 5 diberi indikator "Terhitung di IKU 5"
- [ ] Luaran bisa diedit dan dihapus

---

## Fitur 5 — Tagging SDGs per Kegiatan Kerjasama (IKU 7 — WAJIB)

### Latar belakang
Kepmendikti No. 358/M/KEP/2025 menetapkan IKU 7 sebagai **IKU WAJIB**: persentase keterlibatan PT dalam SDGs — dengan SDG 1 (Tanpa Kemiskinan), SDG 4 (Pendidikan Berkualitas), dan SDG 17 (Kemitraan) sebagai tema wajib, ditambah 2 SDGs pilihan.

Setiap kegiatan kerjasama adalah kontribusi langsung ke SDG 17 (Kemitraan). Tanpa field SDG di SIMKERMA, PT harus input data IKU 7 secara manual di sistem lain meski aktivitasnya sudah tercatat di sini.

### Yang perlu dibangun
Tambahkan section **"Kontribusi SDGs"** di form input/edit kegiatan kerjasama, berisi multi-select dari 17 tujuan SDGs.

#### Daftar opsi SDGs:
1. SDG 1 — Tanpa Kemiskinan *(sorot sebagai prioritas IKU — tema wajib)*
2. SDG 2 — Tanpa Kelaparan
3. SDG 3 — Kehidupan Sehat dan Sejahtera
4. SDG 4 — Pendidikan Berkualitas *(sorot sebagai prioritas IKU — tema wajib)*
5. SDG 5 — Kesetaraan Gender
6. SDG 6 — Air Bersih dan Sanitasi Layak
7. SDG 7 — Energi Bersih dan Terjangkau
8. SDG 8 — Pekerjaan Layak dan Pertumbuhan Ekonomi
9. SDG 9 — Industri, Inovasi, dan Infrastruktur
10. SDG 10 — Berkurangnya Kesenjangan
11. SDG 11 — Kota dan Komunitas Berkelanjutan
12. SDG 12 — Konsumsi dan Produksi yang Bertanggung Jawab
13. SDG 13 — Penanganan Perubahan Iklim
14. SDG 14 — Ekosistem Lautan
15. SDG 15 — Ekosistem Daratan
16. SDG 16 — Perdamaian, Keadilan, dan Kelembagaan yang Tangguh
17. SDG 17 — Kemitraan untuk Mencapai Tujuan *(pre-selected otomatis, tidak bisa di-uncheck)*

### Spesifikasi UI
- Tampilkan sebagai **grid checkbox 2 kolom** agar tidak terlalu panjang
- **SDG 17 di-pre-selected dan disabled** (tidak bisa di-uncheck), dengan tooltip: *"SDG 17 otomatis tercatat untuk semua kegiatan kerjasama"*
- SDG 1 dan SDG 4 diberi badge **"Wajib IKU"** karena keduanya adalah tema wajib IKU 7
- Counter **"X SDGs dipilih"** di header section, terupdate real-time
- Di halaman detail kerjasama, SDGs yang dipilih tampil sebagai chips berwarna

### Acceptance criteria
- [ ] Section "Kontribusi SDGs" muncul di form kegiatan kerjasama
- [ ] SDG 17 pre-selected dan tidak bisa di-uncheck
- [ ] SDG 1 dan SDG 4 diberi penanda visual badge "Wajib IKU"
- [ ] Multi-select bisa memilih lebih dari satu SDG
- [ ] Counter SDGs dipilih terupdate real-time
- [ ] Pilihan SDGs tampil sebagai chips di halaman detail kerjasama

---

## Behavior & Interaksi Antar Fitur

- **Urutan field dalam form input perjanjian:**
  Jenis Kerjasama + Jenis Mitra (F2) → Bentuk Kerjasama (F3) → Kontribusi SDGs (F5) → field existing lainnya → Kelengkapan Perjanjian (F1)
- Fitur 3 (sub-bentuk) hanya muncul setelah Fitur 2 (jenis) dipilih — gunakan **progressive disclosure**
- Fitur 4 (luaran) hidup di halaman **detail** perjanjian sebagai tab terpisah, bukan di form input utama
- Fitur 5 (SDG) ada di form input kegiatan, dengan SDG 17 selalu aktif otomatis
- Ketika sub-bentuk kerjasama di Fitur 3 yang relevan dipilih, sistem memberi **prompt** untuk menambahkan luaran di tab Fitur 4
- Semua validasi bersifat **inline**, bukan blocking modal/alert
- Desain harus konsisten dengan mockup existing yang sudah kamu buat

---

## Catatan Teknis

- Output: **HTML murni**, tanpa framework (vanilla JS, inline CSS atau `<style>` tag)
- Tidak perlu backend — gunakan state di JavaScript untuk simulasi interaksi
- Gunakan palet warna dan typography yang konsisten dengan mockup existing
- Prioritaskan keterbacaan dan kemudahan penggunaan untuk staf administrasi PT

---

## Referensi Regulasi

| Regulasi | Pasal / IKU | Isi Singkat |
|----------|-------------|-------------|
| Permendikbud 14/2014 | Ps. 4 | Jenis kerjasama: Akademik dan Non-Akademik |
| Permendikbud 14/2014 | Ps. 7 | 14 sub-bentuk kerjasama akademik antar-PT |
| Permendikbud 14/2014 | Ps. 23 | 9 bentuk kerjasama PT dengan Dunia Usaha |
| Permendikbud 14/2014 | Ps. 47(2) | 8 elemen wajib dalam setiap perjanjian kerjasama |
| Permendikbud 14/2014 | Ps. 47(3) | Ketentuan khusus kerjasama yang melibatkan HKI dan aset negara |
| Permendikbud 14/2014 | Ps. 50 | Prinsip kesetaraan dan saling menghormati untuk kerjasama internasional |
| Kepmendikti 358/2025 | IKU 5 (WAJIB) | Persentase luaran hasil kerjasama PT dengan industri/lembaga |
| Kepmendikti 358/2025 | IKU 7 (WAJIB) | Persentase keterlibatan PT dalam SDGs — wajib SDG 1, 4, 17 |
| Kepmendikti 358/2025 | IKU 4 (Pilihan) | Jumlah dosen yang mendapat rekognisi internasional |

Sumber regulasi:
- Permendikbud No. 14 Tahun 2014 tentang Kerja Sama Perguruan Tinggi
- Kepmendikti No. 358/M/KEP/2025 tentang IKU Perguruan Tinggi dan LLDIKTI

---

## Fitur 6 — Kompatibilitas LAPORKERMA Kemdikti

### Latar belakang
SIMKERMA harus kompatibel dengan **LAPORKERMA** (portal pelaporan kerjasama Kemdikti) agar Admin PT dapat dengan mudah melakukan pelaporan tanpa input ulang data. Berdasarkan analisis portal LAPORKERMA, terdapat beberapa perbedaan struktur yang perlu disesuaikan.

### Hierarki Jenis Dokumen Kerjasama

| Level | Jenis Dokumen | Cakupan | Unit Pelaksana | Dasar Dokumen |
|-------|---------------|---------|----------------|---------------|
| **1 (Tertinggi)** | MoU | Beberapa kegiatan | Tidak ada | Tidak ada |
| **2** | MoA | Beberapa kegiatan | Bisa > 1 unit | Harus merujuk MoU |
| **3 (Terendah)** | IA | **1 kegiatan saja** | Bisa > 1 unit | Harus merujuk MoU/MoA |

### Yang perlu dibangun

#### A. Field "Dasar Dokumen Kerjasama" (untuk MoA dan IA)
- Muncul hanya jika Jenis Dokumen = MoA atau IA
- Dropdown searchable yang menampilkan daftar kerjasama existing
- Untuk MoA: hanya tampilkan MoU
- Untuk IA: tampilkan MoU dan MoA
- Format tampilan: `[Nomor] - [Judul] [Badge Jenis]`

#### B. Field "Unit Pelaksana" (untuk MoA dan IA)
- Muncul hanya jika Jenis Dokumen = MoA atau IA
- Multi-select (bisa pilih lebih dari 1 unit)
- Opsi: Fakultas, Program Studi, UPT
- Berbeda dengan "Unit Kerja" yang bersifat administratif

#### C. Perbedaan Unit Kerja vs Unit Pelaksana

| Aspek | Unit Kerja | Unit Pelaksana |
|-------|------------|----------------|
| Posisi | Di level Kerjasama | Di level Pihak (MoA/IA) |
| Fungsi | Administratif | Operasional |
| Jumlah | 1 unit | Bisa > 1 unit |

#### D. Alamat Auto-fill
- Ketika Mitra/PT dipilih, alamat otomatis terisi dari data master
- Field alamat menjadi readonly (tidak bisa diubah manual)
- Jika ada > 1 Unit Pelaksana, gunakan alamat institusi induk

#### E. Struktur Pihak sesuai LAPORKERMA
- **Pihak 1#** — Perguruan Tinggi (dengan field Unit Pelaksana untuk MoA/IA)
- **Pihak 2#** — Mitra
- Terminologi "Penandatangan" (bukan "Penanggung Jawab")

#### F. Batasan IA
- IA hanya bisa memiliki **1 kegiatan**
- Setelah menyimpan IA, sistem mengarahkan untuk menambahkan 1 kegiatan

#### G. Laporan Pelaksanaan Kerjasama
- Section upload laporan di Detail Kegiatan
- Tombol "Cetak Laporan" yang generate format sesuai template LAPORKERMA
- Template laporan berisi:
  1. Judul Kegiatan
  2. Referensi Kerjasama (MoA/IA)
  3. Mitra Kerja Sama
  4. Ruang Lingkup
  5. Hasil Pelaksanaan (Output & Outcome)
  6. Tautan/Link Dokumentasi Kegiatan
  7. Tanda tangan: Penanggung Jawab, Mitra, Mengetahui (Dekan/Pejabat Eselon 2)

### Acceptance criteria
- [ ] Field "Dasar Dokumen Kerjasama" muncul untuk MoA dan IA
- [ ] Field "Unit Pelaksana" (multi-select) muncul untuk MoA dan IA
- [ ] Alamat auto-fill dan readonly saat memilih Mitra/PT
- [ ] Struktur Pihak 1# dan Pihak 2# sesuai LAPORKERMA
- [ ] IA dibatasi hanya 1 kegiatan
- [ ] Tombol "Cetak Laporan" di Detail Kegiatan berfungsi
- [ ] Section upload laporan pelaksanaan tersedia

---

## Referensi Tambahan

| Sumber | Keterangan |
|--------|------------|
| LAPORKERMA Kemdikti | Portal pelaporan kerjasama: laporkerma.kemdikbud.go.id |
| Tutorial LAPORKERMA | Video tutorial pengisian laporan kerjasama |
| Format Laporan | Template laporan pelaksanaan kerjasama dari LAPORKERMA |
