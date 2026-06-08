# PRD - SIMKERMA (Sistem Informasi Manajemen Kerjasama)

---

---

## Header Dokumen

| Atribut | Nilai |
|---------|-------|
| **Nama Produk** | SIMKERMA - Sistem Informasi Manajemen Kerjasama |
| **Versi Dokumen** | 1.4 |
| **Tanggal Update** | 2 Juni 2026 |
| **Author / Owner** | Tim Pengembang SIMKERMA |
| **Status** | Draft |

---

---

## Overview Produk

### Problem Statement

Perguruan Tinggi memiliki banyak kerjasama dengan berbagai mitra (institusi pendidikan, pemerintah, dunia usaha, dll) yang perlu dikelola secara sistematis. Tanpa sistem yang terintegrasi:
- Sulit memantau status kerjasama (aktif, kedaluwarsa, perpanjangan)
- Data mitra tersebar dan tidak terkonsolidasi
- Tidak ada visibilitas terhadap implementasi kegiatan kerjasama
- Pelaporan manual memakan waktu dan rawan kesalahan

### Tujuan Produk (Goals & Success Metrics)

**Goals:**
1. Menyediakan platform terpusat untuk mengelola seluruh kerjasama perguruan tinggi
2. Memberikan visibilitas real-time terhadap status kerjasama
3. Memudahkan monitoring implementasi kegiatan kerjasama
4. Menyediakan data analitik untuk pengambilan keputusan

**Success Metrics:**
| Metric | Target |
|--------|--------|
| Waktu pencarian data kerjasama | < 30 detik |
| Akurasi data status kerjasama | 100% |
| Adoption rate pengguna | > 90% dalam 3 bulan |
| Pengurangan waktu pembuatan laporan | 70% lebih cepat |

### Scope

**In Scope:**
- Dashboard monitoring kerjasama
- Manajemen data kerjasama (CRUD)
- Manajemen data kegiatan
- Manajemen data mitra
- Data referensi (jenis dokumen, bentuk kegiatan, bidang kerjasama, kriteria mitra)
- Laporan kerjasama, kegiatan, dan mitra

**Out of Scope:**
- Integrasi dengan sistem keuangan
- Workflow approval multi-level
- Notifikasi email/SMS otomatis
- Mobile application

---

---

## System Architecture & User Roles

### Arsitektur Sistem

```
┌─────────────────────────────────────────────────────────────────┐
│                        FRONTEND                                  │
│                   (Web Application)                              │
│              HTML/CSS/JavaScript + Chart.js                      │
└─────────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────────┐
│                        BACKEND API                               │
│                    (REST API Server)                             │
└─────────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────────┐
│                        DATABASE                                  │
│                   (Relational Database)                          │
│                                                                  │
│  Tables: kerjasama, kegiatan, mitra, dokumen, unit_kerja,       │
│          provinsi, kriteria_mitra, bentuk_kegiatan, users        │
└─────────────────────────────────────────────────────────────────┘
```

### User Roles

| Role | Deskripsi | Akses / Kapabilitas |
|------|-----------|---------------------|
| **Administrator PT** | Administrator tingkat Perguruan Tinggi yang mengelola seluruh data kerjasama | - Akses penuh ke semua menu<br>- CRUD kerjasama, kegiatan, mitra<br>- Kelola data referensi<br>- Generate semua laporan<br>- Lihat dashboard analytics |

---

---

## Daftar Fitur (Feature Inventory)

| ID Fitur | Nama Fitur | Status | Versi | Prioritas |
|----------|------------|--------|-------|-----------|
| F-001 | Dashboard | Documented | 1.0 | High |
| F-002 | Manajemen Kerjasama | Documented | 1.0 | High |
| F-003 | Manajemen Kegiatan | Documented | 1.0 | High |
| F-004 | Manajemen Mitra | Documented | 1.0 | High |
| F-005 | Data Referensi | Documented | 1.0 | Medium |
| F-006 | Laporan | Planned | - | Medium |

---

---

## Product Roadmap & Timeline

> **Cara baca:** Bagian ini adalah **Product Roadmap utuh** untuk SIMKERMA. Pekerjaan dibagi ke dalam **EPIC** (lihat penjabaran EPIC dan Story per fitur di bawah) dan dijadwalkan per **Sprint**. Satu sprint SEVIMA = **2 pekan kalender (10 hari kerja efektif)** dengan asumsi weekday tanpa hari libur nasional. Roadmap ini hanya mengatur **urutan & timeline**; alokasi developer tidak dirinci di sini.

### Asumsi Penjadwalan

| Parameter | Nilai |
|-----------|-------|
| Durasi 1 sprint | 2 pekan (10 hari kerja efektif) |
| Mulai Sprint 1 | Disesuaikan dengan kickoff tim (placeholder: pekan pertama setelah PRD approved) |
| Basis pengurutan | Dependency teknis & nilai bisnis (master data dulu, lalu transaksi, lalu compliance & integrasi) |
| Catatan kapasitas | Alokasi 4 developer **belum** diperhitungkan; sprint disusun berdasarkan urutan logis, bukan paralelisasi |

### Pengelompokan EPIC

| EPIC | Nama EPIC | Fitur Tercakup | Fokus |
|------|-----------|----------------|-------|
| EPIC 1 | Master Data & Referensi | F-005 Data Referensi | Bentuk kegiatan, sasaran kinerja, kriteria mitra, sumber dana, jenis dokumen |
| EPIC 2 | Manajemen Mitra | F-004 Manajemen Mitra | CRUD mitra, kontak, lokasi cascading |
| EPIC 3 | Manajemen Kerjasama | F-002 Manajemen Kerjasama | CRUD kerjasama, pihak, penanggung jawab, dokumen |
| EPIC 4 | Manajemen Kegiatan | F-003 Manajemen Kegiatan | CRUD kegiatan, relasi ke kerjasama induk |
| EPIC 5 | Compliance Regulasi | F-007 (8 elemen wajib, kategorisasi, sub-bentuk, luaran IKU 5, SDGs IKU 7) | Kepatuhan Permendikbud 14/2014 & Kepmendikti 358/2025 |
| EPIC 6 | Dashboard & Laporan | F-001 Dashboard, F-006 Laporan | Visualisasi analitik & pelaporan |
| EPIC 7 | Integrasi LITABMAS | Push otomatis — saat simpan kerjasama dengan bentuk linkable, data otomatis di-push ke LITABMAS sebagai Sumber Pendanaan (kategori Kerjasama Kelembagaan MoU) | SIMKERMA→LITABMAS (push saat simpan) |

### Sprint Plan (7 Sprint × 2 Pekan)

| Sprint | Pekan | EPIC | Item Dikerjakan | Tujuan / Deliverable |
|--------|-------|------|------------------|----------------------|
| **Sprint 1** | Pekan 1–2 | EPIC 1 | F-005 Data Referensi (semua submenu) | Master data siap sebagai prasyarat seluruh modul transaksi |
| **Sprint 2** | Pekan 3–4 | EPIC 2 | F-004 Manajemen Mitra | Data mitra + kontak siap dipakai modul Kerjasama |
| **Sprint 3** | Pekan 5–6 | EPIC 3 | F-002 Manajemen Kerjasama | CRUD kerjasama end-to-end dengan pihak & penanggung jawab |
| **Sprint 4** | Pekan 7–8 | EPIC 4 | F-003 Manajemen Kegiatan | Kegiatan terhubung ke kerjasama induk |
| **Sprint 5** | Pekan 9–10 | EPIC 5 | F-007.1 8 Elemen Wajib, F-007.2 Kategorisasi, F-007.3 Sub-Bentuk | Kepatuhan form kerjasama sesuai regulasi |
| **Sprint 6** | Pekan 11–12 | EPIC 5 | F-007.4 Luaran IKU 5, F-007.5 Tagging SDGs IKU 7 | Pencatatan luaran & SDGs untuk pelaporan IKU |
| **Sprint 7** | Pekan 13–14 | EPIC 6 & 7 | F-001 Dashboard, F-006 Laporan, Sync LITABMAS | Dashboard analitik, laporan, & integrasi LITABMAS — produk utuh |

> **Total estimasi:** 7 sprint ≈ **14 pekan kalender (± 3,5 bulan)**. Timeline dapat dipadatkan saat alokasi 4 developer diperhitungkan (beberapa EPIC dapat berjalan paralel), namun urutan dependency di bawah tetap menjadi acuan.

### Dependency Antar-EPIC

```
EPIC 1 (Master Data & Referensi)
   ├── EPIC 2 (Mitra)
   │      └── EPIC 3 (Kerjasama)
   │             ├── EPIC 4 (Kegiatan)
   │             └── EPIC 5 (Compliance Regulasi)
   │                    └── EPIC 6 (Dashboard & Laporan)
   └── EPIC 7 (Integrasi LITABMAS) ── butuh EPIC 3 (kerjasama) + API LITABMAS untuk push Sumber Pendanaan
```

- EPIC 2, 3, 4 berurut karena Kegiatan merujuk Kerjasama, dan Kerjasama merujuk Mitra.
- EPIC 5 (compliance) menempel pada form Kerjasama/Kegiatan, jadi butuh EPIC 3 & 4.
- EPIC 6 (dashboard/laporan) mengagregasi semua data, idealnya di akhir.
- EPIC 7 (Integrasi LITABMAS) push data kerjasama ke LITABMAS sebagai Sumber Pendanaan berkategori "Kerjasama Kelembagaan (MoU)" — butuh modul Kerjasama (EPIC 3) sudah ada + API LITABMAS siap menerima push.

---

## EPIC 1 — Master Data dan Referensi

### [SIMKERMA] - Data Referensi
**Status:** Existing

#### 1. Narasi Bisnis

**Latar Belakang:**
Data Referensi adalah kumpulan master data yang digunakan sebagai pilihan (dropdown) di berbagai modul SIMKERMA. Administrator PT perlu dapat mengelola data referensi ini untuk menyesuaikan dengan kebutuhan institusi, seperti menambah bentuk kegiatan baru, sasaran kinerja, kriteria mitra, sumber dana, dan jenis dokumen.

Berdasarkan kebutuhan operasional:
- Perlu mengelola master data yang digunakan di modul lain
- Perlu membedakan data default (sistem) yang tidak boleh dihapus dengan data yang ditambahkan user
- Perlu dapat menambah data referensi baru sesuai kebutuhan institusi
- Sasaran Kinerja memiliki struktur lebih kompleks dengan indikator terkait

**Hipotesis / Expected Outcome:**
- Administrator dapat menambah data referensi baru dalam waktu < 1 menit
- Data default sistem tetap terjaga dan tidak dapat dihapus
- Dropdown di modul lain selalu menampilkan data terbaru

**Dampak jika tidak dibuat:**
- Pilihan dropdown terbatas pada data default saja
- Tidak fleksibel untuk kebutuhan institusi yang berbeda-beda
- Sulit menyesuaikan sistem dengan kebijakan institusi

#### 2. User Stories

> Sebagai **Administrator PT**, saya ingin **melihat daftar data referensi per kategori**, agar **saya dapat mengelola master data sistem**.

> Sebagai **Administrator PT**, saya ingin **menambah data referensi baru secara inline**, agar **proses penambahan data cepat dan efisien**.

> Sebagai **Administrator PT**, saya ingin **mengedit data referensi yang saya tambahkan**, agar **data dapat diperbarui jika ada kesalahan**.

> Sebagai **Administrator PT**, saya ingin **menghapus data referensi yang saya tambahkan**, agar **data yang tidak diperlukan dapat dihapus**.

> Sebagai **Administrator PT**, saya ingin **data default sistem tidak dapat diedit atau dihapus**, agar **integritas data sistem terjaga**.

> Sebagai **Administrator PT**, saya ingin **menambah Sasaran Kinerja dengan form terpisah**, agar **saya dapat mengisi indikator sasaran yang lebih detail**.

> Sebagai **Administrator PT**, saya ingin **melihat detail Sasaran Kinerja beserta indikatornya**, agar **saya dapat memahami struktur sasaran kinerja**.

#### 3. Key Data Dictionary

##### 3.1 Submenu Data Referensi

| Submenu | Deskripsi | Tipe Input | Kolom Tabel |
|---------|-----------|------------|-------------|
| Bentuk Kegiatan | Jenis-jenis kegiatan kerjasama | Inline Add | Jenis Kegiatan, Nama Bentuk Kegiatan, Keterangan |
| Sasaran Kinerja | Sasaran kinerja (IKU) dengan indikator | Form Terpisah | Sasaran Kinerja, Keterangan, Level, Jumlah Indikator |
| Kriteria Mitra | Kategori/kriteria mitra | Inline Add | Kriteria Mitra, Keterangan |
| Sumber Dana | Sumber pendanaan kerjasama | Inline Add | Sumber Dana |
| Jenis Dokumen | Jenis dokumen kerjasama | Inline Add | Jenis Dokumen |

##### 3.2 Bentuk Kegiatan

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Jenis Kegiatan | jenis_kegiatan | Enum | Ya | Enum: 'Pendidikan', 'Penelitian', 'Pengabdian' |
| Nama Bentuk Kegiatan | nama_bentuk_kegiatan | String | Ya | Max 200 karakter, unique |
| Keterangan | keterangan | Text | Tidak | Max 500 karakter |
| Is Default | is_default | Boolean | Ya (auto) | True = data sistem, False = data user |

**Data Default Bentuk Kegiatan (34 item):**

| Jenis | Nama Bentuk Kegiatan |
|-------|---------------------|
| Pendidikan | Asistensi Mengajar di Satuan Pendidikan-Kampus Merdeka |
| Pendidikan | Gelar Bersama (Joint Degree) |
| Pendidikan | Gelar Ganda (Dual Degree) |
| Pendidikan | Magang Merdeka |
| Pendidikan | Pelatihan |
| Pendidikan | Pelatihan AWS |
| Pendidikan | Pengembangan Kurikulum/Program Bersama |
| Pendidikan | Pengiriman Praktisi sebagai Dosen |
| Pendidikan | Pertukaran Dosen |
| Pendidikan | Pertukaran Mahasiswa |
| Pendidikan | Pertukaran Pelajar-Kampus Merdeka |
| Pendidikan | Transfer Kredit |
| Pendidikan | Visiting Professor |
| Penelitian | Penelitian Bersama |
| Penelitian | Penelitian Bersama - Artikel/Jurnal Ilmiah |
| Penelitian | Penelitian Bersama - Paten |
| Penelitian | Penelitian Bersama - Prototipe |
| Penelitian | Penelitian Dosen |
| Penelitian | Penelitian/Riset-Kampus Merdeka |
| Penelitian | Penerbitan Berkala Ilmiah |
| Penelitian | Pengembangan Pusat Penelitian dan Pengembangan Keilmuan |
| Pengabdian | Kegiatan Wirausaha-Kampus Merdeka |
| Pengabdian | Magang/ Praktik Kerja-Kampus Merdeka |
| Pengabdian | Membangun Desa/KKN Tematik-Kampus Merdeka |
| Pengabdian | Pelatihan |
| Pengabdian | Pelatihan Dosen dan Instruktur |
| Pengabdian | Pemagangan |
| Pengabdian | Pengabdian Kepada Masyarakat |
| Pengabdian | Pengembangan Sistem / Produk |
| Pengabdian | Penyaluran Lulusan |
| Pengabdian | Penyelenggaraan Seminar/Konferensi Ilmiah |
| Pengabdian | Proyek Kemanusiaan-Kampus Merdeka |
| Pengabdian | Studi/Proyek Independen-Kampus Merdeka |

##### 3.3 Sasaran Kinerja

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Sasaran Kinerja | nama_sasaran_kinerja | String | Ya | Max 500 karakter |
| Keterangan | keterangan | Text | Tidak | Max 1000 karakter |
| Level | level | Enum | Ya | Enum: 'Prioritas', 'Prioritas Kementrian' |
| Is Default | is_default | Boolean | Ya (auto) | True = data sistem, False = data user |

**Data Default Sasaran Kinerja (7 item):**

| Sasaran Kinerja | Level |
|-----------------|-------|
| Meningkatkan kualitas mahasiswa | Prioritas |
| Meningkatnya inovasi perguruan tinggi dalam rangka meningkatkan mutu pendidikan | Prioritas Kementrian |
| Meningkatnya kualitas dosen pendidikan tinggi | Prioritas |
| Meningkatnya kualitas kurikulum dan pembelajaran | Prioritas |
| Meningkatnya kualitas lulusan pendidikan tinggi | Prioritas |
| Meningkatnya program studi yang berkualitas | Prioritas |

##### 3.4 Indikator Sasaran Kinerja

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Sasaran Kinerja ID | sasaran_kinerja_id | Integer | Ya | FK ke tabel sasaran_kinerja |
| Nama Indikator | nama_indikator | String | Ya | Max 500 karakter |
| Keterangan | keterangan | Text | Tidak | Max 1000 karakter |

##### 3.5 Kriteria Mitra

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Kriteria Mitra | nama_kriteria_mitra | String | Ya | Max 200 karakter, unique |
| Keterangan | keterangan | Text | Tidak | Max 500 karakter |
| Is Default | is_default | Boolean | Ya (auto) | True = data sistem, False = data user |

**Data Default Kriteria Mitra (19 item):**

| Kriteria Mitra |
|----------------|
| Badan Usaha Swasta |
| Dunia Usaha |
| Instansi pemerintah Pusat dan/atau Daerah BUMN dan/atau BUMD |
| Institusi Pendidikan |
| Lembaga Internasional |
| Lembaga Mitra Pembangunan Internasional |
| Lembaga Negara |
| Lembaga Pemerintah Non Kementerian |
| Lembaga Swadaya Masyarakat |
| Organisasi / Instansi pemerintahan |
| Organisasi Internasional |
| Organisasi Kemasyarakatan |
| Organisasi Nirlaba |
| Organisasi Profesi |
| Pemerintah Daerah |
| Pemerintah Pusat |
| Perguruan Tinggi Dalam Negeri |
| Perguruan Tinggi Luar Negeri |
| Yayasan |

##### 3.6 Sumber Dana

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Sumber Dana | nama_sumber_dana | String | Ya | Max 200 karakter, unique |
| Is Default | is_default | Boolean | Ya (auto) | True = data sistem, False = data user |

**Data Default Sumber Dana (28 item):**

| Sumber Dana |
|-------------|
| Badan PSDMPK dan PMP |
| Balitbang |
| Bantuan Asing |
| Bantuan Swasta |
| Biro PKLN |
| DIPA PTN |
| DP2M Ristekdikti |
| Dana mandiri |
| Dikti |
| Dinas Kabupaten |
| Dinas Kota |
| Dinas Provinsi |
| Direktorat Jenderal Pendidikan Tinggi |
| Direktorat Jenderal Pendidikan Vokasi |
| Hibah Kompetisi |
| Kementerian Agama |
| Kementerian Dalam Negeri |
| Kementerian Kesehatan |
| Kementerian Keuangan |
| Kementerian Luar Negeri |
| Kementerian Pariwisata |
| Kementerian Perdagangan |
| Kementerian Perindustrian |
| Kementerian Pertanian |
| Kementerian Riset dan Teknologi |
| Lainnya |
| Mandiri |
| Swasta |

##### 3.7 Jenis Dokumen

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Jenis Dokumen | nama_jenis_dokumen | String | Ya | Max 200 karakter, unique |
| Is Default | is_default | Boolean | Ya (auto) | True = data sistem, False = data user |

**Data Default Jenis Dokumen (5 item):**

| Jenis Dokumen |
|---------------|
| Implementation of Arrangement (IA) |
| IA 2 |
| IA 3 |
| Memorandum of Agreement (MoA) |
| Memorandum of Understanding (MoU) |

#### 4. Acceptance Criteria & Gherkin Scenarios

##### Fitur: Data Referensi

---

**AC F005-01: Sistem menampilkan daftar data referensi dengan pembedaan data default dan data user**

**Scenario F005-01.1 Positive - Data default dan user:**
```gherkin
Scenario: Menampilkan daftar data referensi dengan pembedaan
  Given pengguna sudah login sebagai Administrator PT
  When pengguna mengakses halaman Data Referensi > Bentuk Kegiatan
  Then sistem menampilkan tabel dengan data default dan data user
  And data default memiliki tombol Edit dan Delete yang disabled
  And data user memiliki tombol Edit dan Delete yang enabled
```

**Scenario F005-01.2 Positive - Sidebar navigasi:**
```gherkin
Scenario: Navigasi antar submenu Data Referensi
  Given pengguna sudah login sebagai Administrator PT
  And pengguna sudah di halaman Data Referensi
  When pengguna klik menu "Kriteria Mitra" di sidebar
  Then sistem menampilkan halaman Daftar Kriteria Mitra
  And menu "Kriteria Mitra" di sidebar menjadi active
```

---

**AC F005-02: Sistem dapat menambah data referensi secara inline (Bentuk Kegiatan, Kriteria Mitra, Sumber Dana, Jenis Dokumen)**

**Scenario F005-02.1 Positive - Inline add berhasil:**
```gherkin
Scenario: Menambah data Bentuk Kegiatan secara inline
  Given pengguna sudah login sebagai Administrator PT
  And pengguna sudah di halaman Bentuk Kegiatan
  When pengguna klik tombol "+ Tambah Data"
  Then sistem menampilkan baris input inline di bagian atas tabel
  When pengguna mengisi Jenis Kegiatan = "Pendidikan"
  And pengguna mengisi Nama Bentuk Kegiatan = "Sertifikasi Kompetensi"
  And pengguna klik tombol centang (simpan)
  Then sistem menyimpan data baru
  And data baru muncul di baris pertama tabel
  And sistem menampilkan alert "Berhasil menambahkan data Bentuk Kegiatan"
```

**Scenario F005-02.2 Positive - Batal inline add:**
```gherkin
Scenario: Membatalkan penambahan data inline
  Given pengguna sudah login sebagai Administrator PT
  And pengguna sudah klik "+ Tambah Data"
  And baris input inline sudah muncul
  When pengguna klik tombol X (batal)
  Then baris input inline menghilang
  And tidak ada data yang ditambahkan
```

**Scenario F005-02.3 Negative - Field mandatory kosong:**
```gherkin
Scenario: Mencoba menyimpan inline dengan field kosong
  Given pengguna sudah login sebagai Administrator PT
  And pengguna sudah klik "+ Tambah Data"
  When pengguna tidak mengisi Nama Bentuk Kegiatan
  And pengguna klik tombol centang (simpan)
  Then sistem menampilkan error pada field yang kosong
  And data tidak tersimpan
```

---

**AC F005-03: Sistem dapat menambah Sasaran Kinerja dengan form terpisah**

**Scenario F005-03.1 Positive - Tambah Sasaran Kinerja:**
```gherkin
Scenario: Menambah Sasaran Kinerja dengan form terpisah
  Given pengguna sudah login sebagai Administrator PT
  And pengguna sudah di halaman Sasaran Kinerja
  When pengguna klik tombol "+ Tambah Data"
  Then sistem menampilkan halaman "Tambah Sasaran Kinerja"
  And halaman memiliki section: Informasi Sasaran Kinerja, Indikator
  When pengguna mengisi Sasaran Kinerja = "Meningkatnya kualitas penelitian"
  And pengguna memilih Level = "Prioritas"
  And pengguna menambah minimal 1 indikator
  And pengguna klik tombol "Simpan"
  Then sistem menyimpan data Sasaran Kinerja
  And sistem redirect ke halaman Detail Sasaran Kinerja
  And sistem menampilkan alert "Berhasil menambahkan data Sasaran Kinerja"
```

**Scenario F005-03.2 Positive - Tambah multiple indikator:**
```gherkin
Scenario: Menambah multiple indikator untuk Sasaran Kinerja
  Given pengguna sudah login sebagai Administrator PT
  And pengguna sudah di halaman Tambah Sasaran Kinerja
  When pengguna klik tombol "+ Tambah Indikator"
  Then sistem menampilkan form indikator baru
  And form memiliki tombol "Hapus" berwarna merah
```

---

**AC F005-04: Sistem menampilkan detail Sasaran Kinerja dengan daftar indikator**

**Scenario F005-04.1 Positive - Detail lengkap:**
```gherkin
Scenario: Melihat detail Sasaran Kinerja
  Given pengguna sudah login sebagai Administrator PT
  And terdapat data Sasaran Kinerja dengan 3 indikator
  When pengguna klik tombol "Lihat" pada baris Sasaran Kinerja
  Then sistem menampilkan halaman Detail Sasaran Kinerja
  And halaman menampilkan informasi Sasaran Kinerja
  And halaman menampilkan tabel Indikator dengan 3 data
```

---

**AC F005-05: Sistem dapat mengedit data referensi yang ditambahkan user**

**Scenario F005-05.1 Positive - Edit data user:**
```gherkin
Scenario: Mengedit data referensi yang ditambahkan user
  Given pengguna sudah login sebagai Administrator PT
  And terdapat data Kriteria Mitra yang ditambahkan user
  When pengguna klik tombol "Edit" pada baris data tersebut
  Then sistem mengubah baris menjadi mode edit (inline)
  When pengguna mengubah nama kriteria
  And pengguna klik tombol centang (simpan)
  Then sistem menyimpan perubahan
  And sistem menampilkan alert "Berhasil mengubah data Kriteria Mitra"
```

**Scenario F005-05.2 Negative - Edit data default:**
```gherkin
Scenario: Tombol edit disabled untuk data default
  Given pengguna sudah login sebagai Administrator PT
  And terdapat data Kriteria Mitra default (sistem)
  When pengguna melihat baris data default
  Then tombol "Edit" dalam kondisi disabled
  And pengguna tidak dapat mengklik tombol tersebut
```

---

**AC F005-06: Sistem dapat menghapus data referensi yang ditambahkan user**

**Scenario F005-06.1 Positive - Hapus data user:**
```gherkin
Scenario: Menghapus data referensi yang ditambahkan user
  Given pengguna sudah login sebagai Administrator PT
  And terdapat data Sumber Dana yang ditambahkan user
  When pengguna klik tombol "Hapus" pada baris data tersebut
  Then sistem menampilkan modal konfirmasi
  When pengguna klik tombol "Hapus" di modal
  Then sistem menghapus data
  And sistem merefresh daftar
  And sistem menampilkan alert "Berhasil menghapus data Sumber Dana"
```

**Scenario F005-06.2 Negative - Hapus data default:**
```gherkin
Scenario: Tombol hapus disabled untuk data default
  Given pengguna sudah login sebagai Administrator PT
  And terdapat data Sumber Dana default (sistem)
  When pengguna melihat baris data default
  Then tombol "Hapus" dalam kondisi disabled
  And pengguna tidak dapat mengklik tombol tersebut
```

**Scenario F005-06.3 Negative - Hapus data yang sedang digunakan:**
```gherkin
Scenario: Mencoba menghapus data yang sedang digunakan
  Given pengguna sudah login sebagai Administrator PT
  And terdapat data Bentuk Kegiatan yang digunakan di modul Kegiatan
  When pengguna klik tombol "Hapus" pada baris data tersebut
  Then sistem menampilkan modal error
  And modal menampilkan pesan "Data tidak dapat dihapus karena sedang digunakan"
```

---

**AC F005-07: Data baru muncul di posisi paling atas tabel**

**Scenario F005-07.1 Positive - Urutan data baru:**
```gherkin
Scenario: Data baru muncul di posisi paling atas
  Given pengguna sudah login sebagai Administrator PT
  And terdapat 10 data Jenis Dokumen
  When pengguna menambah data Jenis Dokumen baru "Perjanjian Kerjasama"
  Then data "Perjanjian Kerjasama" muncul di baris pertama tabel
  And data default tetap di bawah data user
```

---

#### 5. Open Questions / Dependencies

- [ ] Apakah data referensi yang sedang digunakan di modul lain boleh dihapus?
- [ ] Apakah perlu fitur import data referensi dari file Excel?
- [ ] Apakah perlu audit trail untuk perubahan data referensi?
- [ ] Apakah perlu fitur soft delete untuk data referensi?
- [ ] Bagaimana handling jika data referensi dihapus tapi masih ada data yang menggunakannya?

---
## EPIC 2 — Manajemen Mitra

### [SIMKERMA] - Manajemen Mitra
**Status:** Existing

#### 1. Narasi Bisnis

**Latar Belakang:**
Mitra adalah entitas penting dalam SIMKERMA yang merepresentasikan pihak eksternal yang menjalin kerjasama dengan perguruan tinggi. Administrator PT perlu dapat mengelola data mitra secara lengkap, termasuk informasi institusi, lokasi, dan kontak person yang dapat dihubungi.

Berdasarkan kebutuhan operasional:
- Perlu mencatat informasi lengkap mitra (nama, jenis, kriteria, lingkup)
- Perlu mencatat lokasi mitra (provinsi, kota, kecamatan)
- Perlu mencatat multiple kontak person untuk setiap mitra
- Perlu dapat melihat daftar kerjasama yang terkait dengan mitra tertentu
- Data kontak mitra digunakan untuk fitur "Ambil Dari Kontak" di form Kerjasama

**Hipotesis / Expected Outcome:**
- Administrator dapat mencatat mitra baru dalam waktu < 3 menit
- Data mitra tersimpan lengkap dan dapat digunakan di modul Kerjasama
- Pencarian dan filter data mitra menjadi mudah

**Dampak jika tidak dibuat:**
- Data mitra tidak terkelola dengan baik
- Tidak ada master data mitra yang dapat digunakan di modul lain
- Sulit melacak kontak person dari mitra

#### 2. User Stories

> Sebagai **Administrator PT**, saya ingin **melihat daftar semua mitra dalam bentuk tabel**, agar **saya dapat melihat overview seluruh mitra yang ada**.

> Sebagai **Administrator PT**, saya ingin **mencari mitra berdasarkan kata kunci**, agar **saya dapat menemukan mitra tertentu dengan cepat**.

> Sebagai **Administrator PT**, saya ingin **memfilter mitra berdasarkan jenis, lingkup, dan kriteria**, agar **saya dapat melihat subset data yang relevan**.

> Sebagai **Administrator PT**, saya ingin **menambah data mitra baru**, agar **mitra baru dapat tercatat dalam sistem**.

> Sebagai **Administrator PT**, saya ingin **menambah multiple kontak untuk setiap mitra**, agar **semua PIC mitra tercatat**.

> Sebagai **Administrator PT**, saya ingin **melihat detail lengkap mitra**, agar **saya dapat melihat semua informasi terkait mitra tersebut**.

> Sebagai **Administrator PT**, saya ingin **melihat daftar kerjasama yang terkait dengan mitra tertentu**, agar **saya dapat memantau kerjasama per mitra**.

> Sebagai **Administrator PT**, saya ingin **mengubah data mitra yang sudah ada**, agar **data dapat diperbarui jika ada perubahan**.

> Sebagai **Administrator PT**, saya ingin **menghapus mitra yang tidak diperlukan**, agar **data tetap bersih dan relevan**.

#### 3. Key Data Dictionary

##### 3.1 Daftar Mitra (Tabel)

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Checkbox Select | selected | Boolean | Tidak | Untuk bulk delete |
| Jenis Mitra | jenis_mitra | Enum | Ya | Enum: 'Perguruan Tinggi', 'Non Perguruan Tinggi' |
| Nama Mitra | nama_mitra | String | Ya | Max 300 karakter |
| Lingkup Mitra | lingkup_mitra | Enum | Ya | Enum: 'Lokal', 'Regional', 'Nasional', 'Internasional' |
| Kriteria Mitra | kriteria_mitra_nama | String | Ya | FK ke tabel kriteria_mitra |
| Nomor Telepon | telepon | String | Tidak | Max 20 karakter |
| Email | email | String | Tidak | Format email valid |
| Aksi: Lihat | - | Button | - | Navigate ke detail |
| Aksi: Hapus | - | Button | - | Trigger modal konfirmasi |

##### 3.2 Filter & Search

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Search Input | search_query | String | Tidak | Cari di: nama_mitra |
| Filter Jenis Mitra | filter_jenis_mitra | Enum | Tidak | Enum: 'Perguruan Tinggi', 'Non Perguruan Tinggi' |
| Filter Lingkup Mitra | filter_lingkup_mitra | Enum | Tidak | Enum: 'Lokal', 'Regional', 'Nasional', 'Internasional' |
| Filter Kriteria Mitra | filter_kriteria_mitra_id | Integer | Tidak | FK ke tabel kriteria_mitra |

##### 3.3 Form Tambah/Edit Mitra - Informasi Mitra

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Jenis Mitra | jenis_mitra | Enum | Ya | Radio: 'Perguruan Tinggi', 'Non Perguruan Tinggi' |
| Nama Mitra | nama_mitra | String | Ya | Max 300 karakter, unique |
| Kriteria Mitra | kriteria_mitra_id | Integer | Ya | FK ke tabel kriteria_mitra |
| Nomor Izin Operasional | nomor_izin | String | Tidak | Max 100 karakter |
| NPWP | npwp | String | Tidak | Max 30 karakter |
| Lingkup Mitra | lingkup_mitra | Enum | Ya | Radio: 'Lokal', 'Regional', 'Nasional', 'Internasional' |
| Provinsi | provinsi_id | Integer | Tidak | FK ke tabel provinsi |
| Kota/Kabupaten | kota_id | Integer | Tidak | FK ke tabel kota, filtered by provinsi_id |
| Kecamatan | kecamatan_id | Integer | Tidak | FK ke tabel kecamatan, filtered by kota_id |
| Kode POS | kode_pos | String | Tidak | Max 10 karakter |
| Alamat | alamat | Text | Tidak | Max 500 karakter |
| Email | email | String | Tidak | Format email valid |
| Telepon | telepon | String | Tidak | Max 20 karakter |
| Website | website | String | Tidak | Valid URL format |

##### 3.4 Form Tambah/Edit Mitra - Informasi Kontak Mitra

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Nama Kontak | kontak_nama | String | Ya | Max 200 karakter |
| Jabatan | kontak_jabatan | String | Ya | Max 100 karakter |
| Nomor Handphone | kontak_hp | String | Ya | Max 20 karakter |
| Email | kontak_email | String | Ya | Format email valid |

##### 3.5 Kriteria Mitra (Dropdown Options)

| Kriteria Mitra |
|----------------|
| Badan Usaha Swasta |
| Dunia Usaha |
| Instansi pemerintah Pusat dan/atau Daerah BUMN dan/atau BUMD |
| Institusi Pendidikan |
| Organisasi / Instansi pemerintahan |
| Organisasi Nirlaba |
| Organisasi Profesi |

#### 4. Acceptance Criteria & Gherkin Scenarios

##### Fitur: Manajemen Mitra

---

**AC F004-01: Sistem menampilkan daftar mitra dalam bentuk tabel dengan pagination**

**Scenario F004-01.1 Positive - Data tersedia:**
```gherkin
Scenario: Menampilkan daftar mitra dengan data
  Given pengguna sudah login sebagai Administrator PT
  And terdapat 69 data mitra di database
  When pengguna mengakses halaman Daftar Mitra
  Then sistem menampilkan tabel dengan kolom: Jenis Mitra, Nama Mitra, Lingkup Mitra, Kriteria Mitra, Nomor Telepon, Email, Aksi
  And sistem menampilkan 10 data per halaman (default)
  And sistem menampilkan pagination "Menampilkan 1-10 dari total 69 data"
  And sistem menampilkan tombol navigasi halaman
```

**Scenario F004-01.2 Negative - Tidak ada data:**
```gherkin
Scenario: Menampilkan daftar mitra tanpa data
  Given pengguna sudah login sebagai Administrator PT
  And tidak terdapat data mitra di database
  When pengguna mengakses halaman Daftar Mitra
  Then sistem menampilkan tabel kosong
  And sistem menampilkan pesan "Tidak ada data"
```

---

**AC F004-02: Sistem dapat mencari mitra berdasarkan kata kunci**

**Scenario F004-02.1 Positive - Hasil ditemukan:**
```gherkin
Scenario: Mencari mitra dengan kata kunci yang cocok
  Given pengguna sudah login sebagai Administrator PT
  And terdapat mitra dengan nama "PT Foxtrot Jaya"
  When pengguna mengetik "Foxtrot" di kolom pencarian
  Then sistem menampilkan mitra yang mengandung kata "Foxtrot"
  And hasil pencarian diupdate secara real-time
```

**Scenario F004-02.2 Negative - Tidak ditemukan:**
```gherkin
Scenario: Mencari mitra dengan kata kunci yang tidak cocok
  Given pengguna sudah login sebagai Administrator PT
  When pengguna mengetik "XYZ123" di kolom pencarian
  Then sistem menampilkan tabel kosong
  And sistem menampilkan pesan "Tidak ada data yang cocok"
```

---

**AC F004-03: Sistem dapat memfilter mitra berdasarkan jenis, lingkup, dan kriteria**

**Scenario F004-03.1 Positive - Filter jenis mitra:**
```gherkin
Scenario: Memfilter mitra berdasarkan jenis Perguruan Tinggi
  Given pengguna sudah login sebagai Administrator PT
  And terdapat mitra dengan berbagai jenis
  When pengguna memilih filter "Jenis Mitra" = "Perguruan Tinggi"
  Then sistem hanya menampilkan mitra dengan jenis "Perguruan Tinggi"
  And jumlah data di pagination diupdate sesuai hasil filter
```

**Scenario F004-03.2 Positive - Filter lingkup mitra:**
```gherkin
Scenario: Memfilter mitra berdasarkan lingkup Nasional
  Given pengguna sudah login sebagai Administrator PT
  And terdapat mitra dengan berbagai lingkup
  When pengguna memilih filter "Lingkup Mitra" = "Nasional"
  Then sistem hanya menampilkan mitra dengan lingkup "Nasional"
```

**Scenario F004-03.3 Positive - Kombinasi filter:**
```gherkin
Scenario: Memfilter mitra dengan kombinasi filter
  Given pengguna sudah login sebagai Administrator PT
  When pengguna memilih filter Jenis Mitra = "Non Perguruan Tinggi"
  And pengguna memilih filter Kriteria Mitra = "Badan Usaha Swasta"
  Then sistem menampilkan mitra yang memenuhi kedua kriteria
```

---

**AC F004-04: Sistem dapat menambah mitra baru dengan form lengkap**

**Scenario F004-04.1 Positive - Simpan berhasil:**
```gherkin
Scenario: Menambah mitra baru dengan data lengkap
  Given pengguna sudah login sebagai Administrator PT
  When pengguna klik tombol "+ Tambah Data"
  Then sistem menampilkan halaman "Tambah Mitra"
  And halaman memiliki Table of Content: Informasi Mitra, Informasi Kontak Mitra
  When pengguna mengisi semua field mandatory
  And pengguna mengisi minimal 1 kontak mitra
  And pengguna klik tombol "Simpan"
  Then sistem menyimpan data mitra
  And sistem redirect ke halaman Detail Mitra
  And sistem menampilkan alert "Berhasil menambahkan data Mitra"
```

**Scenario F004-04.2 Negative - Field mandatory kosong:**
```gherkin
Scenario: Mencoba menyimpan dengan field mandatory kosong
  Given pengguna sudah login sebagai Administrator PT
  And pengguna sudah di halaman Tambah Mitra
  When pengguna tidak mengisi Nama Mitra
  And pengguna klik tombol "Simpan"
  Then sistem menampilkan pesan error pada field yang kosong
  And data tidak tersimpan
```

**Scenario F004-04.3 Negative - Nama mitra sudah ada:**
```gherkin
Scenario: Mencoba menyimpan dengan nama mitra yang sudah ada
  Given pengguna sudah login sebagai Administrator PT
  And sudah ada mitra dengan nama "PT SEVIMA"
  When pengguna mengisi Nama Mitra = "PT SEVIMA"
  And pengguna klik tombol "Simpan"
  Then sistem menampilkan pesan error "Nama mitra sudah terdaftar"
  And data tidak tersimpan
```

---

**AC F004-05: Sistem dapat menambah multiple kontak mitra**

**Scenario F004-05.1 Positive - Tambah kontak kedua:**
```gherkin
Scenario: Menambah kontak kedua untuk mitra
  Given pengguna sudah login sebagai Administrator PT
  And pengguna sudah di halaman Tambah Mitra
  And sudah ada form Kontak 1
  When pengguna klik tombol "+ Tambah Kontak"
  Then sistem menampilkan form Kontak 2
  And form memiliki tombol "Hapus" berwarna merah
```

**Scenario F004-05.2 Positive - Hapus kontak tambahan:**
```gherkin
Scenario: Menghapus kontak tambahan
  Given pengguna sudah login sebagai Administrator PT
  And sudah ada Kontak 1 dan Kontak 2
  When pengguna klik tombol "Hapus" pada Kontak 2
  Then sistem menghapus form Kontak 2
  And hanya tersisa Kontak 1
```

**Scenario F004-05.3 Negative - Kontak mandatory tidak lengkap:**
```gherkin
Scenario: Mencoba menyimpan dengan kontak tidak lengkap
  Given pengguna sudah login sebagai Administrator PT
  And pengguna sudah mengisi informasi mitra
  When pengguna tidak mengisi Nama Kontak pada Kontak 1
  And pengguna klik tombol "Simpan"
  Then sistem menampilkan pesan error "Nama Kontak wajib diisi"
  And data tidak tersimpan
```

---

**AC F004-06: Sistem cascading dropdown untuk lokasi (Provinsi → Kota → Kecamatan)**

**Scenario F004-06.1 Positive - Cascading dropdown:**
```gherkin
Scenario: Dropdown kota aktif setelah memilih provinsi
  Given pengguna sudah login sebagai Administrator PT
  And pengguna sudah di halaman Tambah Mitra
  And dropdown Kota/Kabupaten dalam kondisi disabled
  When pengguna memilih Provinsi = "Jawa Timur"
  Then dropdown Kota/Kabupaten menjadi enabled
  And dropdown Kota/Kabupaten menampilkan daftar kota di Jawa Timur
```

**Scenario F004-06.2 Positive - Reset cascading:**
```gherkin
Scenario: Reset kota dan kecamatan saat provinsi berubah
  Given pengguna sudah login sebagai Administrator PT
  And pengguna sudah memilih Provinsi = "Jawa Timur"
  And pengguna sudah memilih Kota = "Surabaya"
  When pengguna mengubah Provinsi menjadi "Jawa Tengah"
  Then dropdown Kota/Kabupaten direset ke placeholder
  And dropdown Kecamatan direset ke placeholder
```

---

**AC F004-07: Sistem menampilkan detail mitra lengkap dengan tabel kontak**

**Scenario F004-07.1 Positive - Detail lengkap:**
```gherkin
Scenario: Melihat detail mitra
  Given pengguna sudah login sebagai Administrator PT
  And terdapat data mitra dengan ID tertentu
  When pengguna klik tombol "Lihat" (icon mata) pada baris mitra
  Then sistem menampilkan halaman Detail Mitra
  And halaman memiliki sidebar: Detail Mitra, Daftar Kerjasama
  And halaman menampilkan semua informasi mitra
  And halaman menampilkan tabel kontak mitra
  And halaman menampilkan tombol "Tambah Data Kerjasama" dan "Ubah Data"
```

---

**AC F004-08: Sistem menampilkan daftar kerjasama terkait mitra**

**Scenario F004-08.1 Positive - Ada kerjasama:**
```gherkin
Scenario: Melihat daftar kerjasama mitra yang memiliki kerjasama
  Given pengguna sudah login sebagai Administrator PT
  And mitra memiliki 3 kerjasama terkait
  When pengguna mengakses halaman Detail Mitra
  And pengguna klik menu "Daftar Kerjasama" di sidebar
  Then sistem menampilkan tabel daftar kerjasama
  And tabel menampilkan 3 data kerjasama
```

**Scenario F004-08.2 Negative - Tidak ada kerjasama:**
```gherkin
Scenario: Melihat daftar kerjasama mitra yang belum memiliki kerjasama
  Given pengguna sudah login sebagai Administrator PT
  And mitra belum memiliki kerjasama
  When pengguna mengakses halaman Detail Mitra
  Then sistem menampilkan section "Daftar Kerjasama"
  And section menampilkan empty state "Belum ada data kerjasama"
```

---

**AC F004-09: Sistem dapat menghapus mitra dengan konfirmasi**

**Scenario F004-09.1 Positive - Hapus berhasil:**
```gherkin
Scenario: Menghapus mitra yang tidak memiliki kerjasama
  Given pengguna sudah login sebagai Administrator PT
  And mitra tidak memiliki kerjasama terkait
  When pengguna klik tombol "Hapus" pada baris mitra
  Then sistem menampilkan modal konfirmasi
  When pengguna klik tombol "Hapus" di modal
  Then sistem menghapus data mitra
  And sistem merefresh daftar mitra
```

**Scenario F004-09.2 Negative - Mitra memiliki kerjasama:**
```gherkin
Scenario: Mencoba menghapus mitra yang memiliki kerjasama
  Given pengguna sudah login sebagai Administrator PT
  And mitra memiliki kerjasama terkait
  When pengguna klik tombol "Hapus" pada baris mitra
  Then sistem menampilkan modal error
  And modal menampilkan pesan "Mitra tidak dapat dihapus karena masih memiliki kerjasama terkait"
```

---

#### 5. Open Questions / Dependencies

- [ ] Apakah nama mitra harus unique secara global atau boleh ada duplikat?
- [ ] Apakah ada batasan maksimal jumlah kontak per mitra?
- [ ] Apakah perlu fitur import data mitra dari file Excel?
- [ ] Apakah perlu integrasi dengan database Perguruan Tinggi (PDDIKTI) untuk auto-complete?
- [ ] Bagaimana handling jika mitra dihapus tapi masih ada kerjasama yang terkait?


---
## EPIC 3 — Manajemen Kerjasama

### [SIMKERMA] - Manajemen Kerjasama
**Status:** Improvement
#### 1. Narasi Bisnis

**Latar Belakang:**
Kerjasama adalah entitas utama dalam SIMKERMA. Administrator PT perlu dapat mengelola data kerjasama secara lengkap, mulai dari pencatatan dokumen kerjasama, informasi pihak-pihak yang terlibat, hingga penanggung jawab dari masing-masing pihak.

Berdasarkan kebutuhan operasional:
- Perlu mencatat informasi lengkap kerjasama (nomor dokumen, jenis, durasi, status)
- Perlu mencatat pihak-pihak yang terlibat (Pihak 1 dan Pihak 2)
- Perlu mencatat penanggung jawab dari masing-masing pihak
- Perlu dapat mengimpor data kerjasama secara bulk
- Perlu dapat menghapus data kerjasama yang tidak diperlukan

**Hipotesis / Expected Outcome:**
- Administrator dapat mencatat kerjasama baru dalam waktu < 5 menit
- Data kerjasama tersimpan lengkap dan terstruktur
- Pencarian dan filter data kerjasama menjadi mudah

**Dampak jika tidak dibuat:**
- Data kerjasama tidak terkelola dengan baik
- Sulit melacak status dan durasi kerjasama
- Tidak ada catatan penanggung jawab yang jelas

#### 2. User Stories

> Sebagai **Administrator PT**, saya ingin **melihat daftar semua kerjasama dalam bentuk tabel**, agar **saya dapat melihat overview seluruh kerjasama yang ada**.

> Sebagai **Administrator PT**, saya ingin **mencari kerjasama berdasarkan kata kunci**, agar **saya dapat menemukan kerjasama tertentu dengan cepat**.

> Sebagai **Administrator PT**, saya ingin **memfilter kerjasama berdasarkan mitra, status, dan kedaluwarsa**, agar **saya dapat melihat subset data yang relevan**.

> Sebagai **Administrator PT**, saya ingin **menambah data kerjasama baru**, agar **kerjasama baru dapat tercatat dalam sistem**.

> Sebagai **Administrator PT**, saya ingin **mengimpor data kerjasama dari file Excel**, agar **saya dapat memasukkan data secara bulk**.

> Sebagai **Administrator PT**, saya ingin **menghapus satu atau beberapa kerjasama sekaligus**, agar **data yang tidak diperlukan dapat dihapus**.

> Sebagai **Administrator PT**, saya ingin **melihat detail lengkap kerjasama**, agar **saya dapat melihat semua informasi terkait kerjasama tersebut**.

> Sebagai **Administrator PT**, saya ingin **mengubah data kerjasama yang sudah ada**, agar **data dapat diperbarui jika ada perubahan**.

> Sebagai **Administrator PT**, saya ingin **menambah penanggung jawab lebih dari satu untuk setiap pihak**, agar **semua PIC tercatat**.

> Sebagai **Administrator PT**, saya ingin **mengambil data penanggung jawab dari kontak mitra yang sudah ada**, agar **tidak perlu input ulang**.

#### 3. Key Data Dictionary

##### 3.1 Daftar Kerjasama (Tabel)

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Checkbox Select | selected | Boolean | Tidak | Untuk bulk delete |
| Unit Kerja | unit_kerja_nama | String | Ya | FK ke tabel unit_kerja |
| Judul Kerjasama | judul_kerjasama | String | Ya | Max 500 karakter |
| Mitra | mitra_nama | String | Ya | FK ke tabel mitra |
| Jenis Dokumen | jenis_dokumen_nama | String | Ya | FK ke tabel jenis_dokumen |
| Nomor Dokumen Kerjasama | nomor_dokumen | String | Ya | Unique per institusi |
| Durasi Kerjasama | tanggal_mulai, tanggal_berakhir | Date | Ya | tanggal_berakhir > tanggal_mulai |
| Status Kerjasama | status | Enum | Ya | Enum: 'Aktif', 'Draft', 'Kedaluwarsa', 'Perpanjangan', 'Tidak Aktif' |
| Aksi: Lihat Dokumen | - | Button | - | Muncul jika kerjasama memiliki dokumen lampiran |
| Aksi: Lihat | - | Button | - | Navigate ke detail |
| Aksi: Hapus | - | Button | - | Trigger modal konfirmasi |

##### 3.2 Filter & Search

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Search Input | search_query | String | Tidak | Cari di: judul, nomor_dokumen, mitra_nama |
| Filter Mitra | filter_mitra_id | Integer | Tidak | FK ke tabel mitra |
| Filter Status | filter_status | Enum | Tidak | Enum status kerjasama |
| Filter Kedaluwarsa | filter_kedaluwarsa_days | Integer | Tidak | 30, 60, 90 hari |

##### 3.3 Form Tambah/Edit Kerjasama - Informasi Kerjasama

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Nomor Dokumen Kerjasama | nomor_dokumen | String | Ya | Max 100 karakter, unique |
| Nomor Dokumen Mitra | nomor_dokumen_mitra | String | Tidak | Max 100 karakter |
| Jenis Dokumen | jenis_dokumen_id | Integer | Ya | FK ke tabel jenis_dokumen |
| Unit Kerja | unit_kerja_id | Integer | Ya | FK ke tabel unit_kerja |
| Mitra | mitra_id | Integer | Ya | FK ke tabel mitra |
| Judul Kerjasama | judul_kerjasama | String | Ya | Max 500 karakter |
| Deskripsi Kerjasama | deskripsi | Text | Ya | Max 5000 karakter |
| Sumber Dana | sumber_dana | String | Tidak | Enum: 'Bantuan Swasta', 'Dana Pemerintah', 'Dana Mandiri' |
| Anggaran | anggaran | Decimal | Tidak | >= 0 |
| Tanggal Awal Berlaku | tanggal_mulai | Date | Ya | Format: DD/MM/YYYY |
| Tanggal Akhir Berlaku | tanggal_berakhir | Date | Ya | > tanggal_mulai |
| Status Kerjasama | status | Enum | Ya | Enum: 'Aktif', 'Draft', 'Kedaluwarsa', 'Perpanjangan', 'Tidak Aktif' |
| Hasil Pelaksanaan | hasil_pelaksanaan | Text | Tidak | Max 5000 karakter |

##### 3.4 Form Tambah/Edit Kerjasama - Pihak ke 1

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Pihak ke 1 dari | pihak1_tipe | Enum | Ya | Enum: 'Unit', 'Mitra' |
| Pihak Penanggung Jawab | pihak1_pj_id | Integer | Ya | FK ke unit_kerja atau mitra tergantung tipe |
| Alamat | pihak1_alamat | Text | Tidak | Max 500 karakter |

##### 3.5 Form Tambah/Edit Kerjasama - Penanggung Jawab

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Nama | pj_nama | String | Ya | Max 200 karakter |
| Nomor Induk Pegawai | pj_nip | String | Tidak | Max 50 karakter |
| Jabatan | pj_jabatan | String | Tidak | Max 100 karakter |
| Email | pj_email | String | Tidak | Format email valid |
| Nomor Telepon | pj_telepon | String | Tidak | Max 20 karakter |

##### 3.6 Dokumen Kerjasama (Lampiran)

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| File Dokumen | dokumen_file | File | Tidak | Format: PDF, DOC, DOCX, XLS, XLSX. Max 10MB per file |
| Nama File | dokumen_nama | String | Ya (auto) | Nama file asli yang diupload |
| Ukuran File | dokumen_size | Integer | Ya (auto) | Ukuran file dalam bytes |
| Tipe File | dokumen_type | String | Ya (auto) | Extension file (pdf, doc, docx, xls, xlsx) |

> **Catatan:** Jika kerjasama memiliki dokumen lampiran, maka di Daftar Kerjasama akan muncul tombol "Lihat Dokumen" (icon file) di kolom Aksi.

#### 4. Acceptance Criteria & Gherkin Scenarios

##### Fitur: Manajemen Kerjasama

---

**AC F002-01: Sistem menampilkan daftar kerjasama dalam bentuk tabel dengan pagination**

**Scenario F002-01.1 Positive - Data tersedia:**
```gherkin
Scenario: Menampilkan daftar kerjasama dengan data
  Given pengguna sudah login sebagai Administrator PT
  And terdapat 41 data kerjasama di database
  When pengguna mengakses halaman Daftar Kerjasama
  Then sistem menampilkan tabel dengan kolom: Unit Kerja, Judul, Mitra, Jenis Dokumen, Nomor Dokumen, Durasi, Status, Aksi
  And sistem menampilkan 10 data per halaman (default)
  And sistem menampilkan pagination "Menampilkan 1-10 dari total 41 data"
  And sistem menampilkan tombol navigasi halaman
```

**Scenario F002-01.2 Negative - Tidak ada data:**
```gherkin
Scenario: Menampilkan daftar kerjasama tanpa data
  Given pengguna sudah login sebagai Administrator PT
  And tidak terdapat data kerjasama di database
  When pengguna mengakses halaman Daftar Kerjasama
  Then sistem menampilkan tabel kosong
  And sistem menampilkan pesan "Tidak ada data"
```

---

**AC F002-02: Sistem dapat mencari kerjasama berdasarkan kata kunci**

**Scenario F002-02.1 Positive - Hasil ditemukan:**
```gherkin
Scenario: Mencari kerjasama dengan kata kunci yang cocok
  Given pengguna sudah login sebagai Administrator PT
  And terdapat kerjasama dengan judul "Magang Bersertifikat"
  When pengguna mengetik "Magang" di kolom pencarian
  Then sistem menampilkan kerjasama yang mengandung kata "Magang"
  And hasil pencarian diupdate secara real-time
```

**Scenario F002-02.2 Negative - Tidak ditemukan:**
```gherkin
Scenario: Mencari kerjasama dengan kata kunci yang tidak cocok
  Given pengguna sudah login sebagai Administrator PT
  When pengguna mengetik "XYZ123" di kolom pencarian
  Then sistem menampilkan tabel kosong
  And sistem menampilkan pesan "Tidak ada data yang cocok"
```

---

**AC F002-03: Sistem dapat memfilter kerjasama berdasarkan mitra, status, dan kedaluwarsa**

**Scenario F002-03.1 Positive - Filter status:**
```gherkin
Scenario: Memfilter kerjasama berdasarkan status Aktif
  Given pengguna sudah login sebagai Administrator PT
  And terdapat kerjasama dengan berbagai status
  When pengguna memilih filter "Status Kerjasama" = "Aktif"
  Then sistem hanya menampilkan kerjasama dengan status "Aktif"
  And jumlah data di pagination diupdate sesuai hasil filter
```

**Scenario F002-03.2 Positive - Kombinasi filter:**
```gherkin
Scenario: Memfilter kerjasama dengan kombinasi filter
  Given pengguna sudah login sebagai Administrator PT
  When pengguna memilih filter Mitra = "PT SEVIMA"
  And pengguna memilih filter Status = "Aktif"
  Then sistem menampilkan kerjasama yang memenuhi kedua kriteria
```

---

**AC F002-04: Sistem dapat menghapus kerjasama dengan konfirmasi**

**Scenario F002-04.1 Positive - Hapus dengan centang:**
```gherkin
Scenario: Menghapus kerjasama yang sudah dicentang
  Given pengguna sudah login sebagai Administrator PT
  And pengguna sudah mencentang 1 atau lebih kerjasama
  When pengguna klik tombol "Hapus" (icon trash merah)
  Then sistem menampilkan modal konfirmasi "Hapus Kerjasama"
  And modal menampilkan pesan "Apakah Anda yakin ingin menghapus data Kerjasama? Karena data yang telah dihapus tidak dapat dikembalikan lagi."
  When pengguna klik tombol "Hapus"
  Then sistem menghapus kerjasama yang dipilih
  And sistem merefresh daftar kerjasama
```

**Scenario F002-04.2 Negative - Hapus tanpa centang:**
```gherkin
Scenario: Mencoba menghapus tanpa mencentang kerjasama
  Given pengguna sudah login sebagai Administrator PT
  And tidak ada kerjasama yang dicentang
  When pengguna klik tombol "Hapus" (icon trash merah)
  Then sistem menampilkan modal "Pilih Kerjasama Terlebih Dahulu"
  And modal menampilkan pesan "Silakan centang kerjasama yang ingin dihapus terlebih dahulu."
```

---

**AC F002-05: Sistem dapat mengimpor data kerjasama dari file**

**Scenario F002-05.1 Positive - Import berhasil:**
```gherkin
Scenario: Mengimpor data kerjasama dari file Excel
  Given pengguna sudah login sebagai Administrator PT
  When pengguna klik tombol "Import"
  Then sistem menampilkan modal "Import Data Data-kerjasama"
  And modal menampilkan link "Download" untuk template
  And modal menampilkan input file upload
  When pengguna memilih file Excel yang valid
  And pengguna klik tombol "Import"
  Then sistem memproses file
  And sistem menambahkan data kerjasama dari file
  And sistem menampilkan pesan sukses
```

**Scenario F002-05.2 Negative - File tidak valid:**
```gherkin
Scenario: Mengimpor file dengan format tidak valid
  Given pengguna sudah login sebagai Administrator PT
  And pengguna sudah membuka modal Import
  When pengguna memilih file dengan format tidak valid (bukan .xlsx/.xls/.csv)
  And pengguna klik tombol "Import"
  Then sistem menampilkan pesan error "Format file tidak valid"
```

---

**AC F002-06: Sistem dapat menambah kerjasama baru dengan form lengkap**

**Scenario F002-06.1 Positive - Simpan berhasil:**
```gherkin
Scenario: Menambah kerjasama baru dengan data lengkap
  Given pengguna sudah login sebagai Administrator PT
  When pengguna klik tombol "+ Tambah Data"
  Then sistem menampilkan halaman "Tambah Kerjasama"
  And halaman memiliki Table of Content: Informasi Kerjasama, Pihak ke 1, Pihak ke 2
  When pengguna mengisi semua field mandatory
  And pengguna klik tombol "Simpan"
  Then sistem menyimpan data kerjasama
  And sistem redirect ke halaman Detail Kerjasama
  And sistem menampilkan alert "Berhasil menambahkan data Kerjasama"
```

**Scenario F002-06.2 Negative - Field mandatory kosong:**
```gherkin
Scenario: Mencoba menyimpan dengan field mandatory kosong
  Given pengguna sudah login sebagai Administrator PT
  And pengguna sudah di halaman Tambah Kerjasama
  When pengguna tidak mengisi Nomor Dokumen Kerjasama
  And pengguna klik tombol "Simpan"
  Then sistem menampilkan pesan error pada field yang kosong
  And data tidak tersimpan
```

---

**AC F002-07: Sistem dapat menambah multiple penanggung jawab**

**Scenario F002-07.1 Positive - Tambah PJ kedua:**
```gherkin
Scenario: Menambah penanggung jawab kedua untuk Pihak ke 1
  Given pengguna sudah login sebagai Administrator PT
  And pengguna sudah di halaman Tambah Kerjasama
  And sudah ada form Penanggung Jawab 1
  When pengguna klik tombol "+ Tambah Penanggung Jawab Pihak ke 1"
  Then sistem menampilkan form Penanggung Jawab 2
  And form memiliki tombol "Hapus" berwarna merah
```

**Scenario F002-07.2 Positive - Hapus PJ tambahan:**
```gherkin
Scenario: Menghapus penanggung jawab tambahan
  Given pengguna sudah login sebagai Administrator PT
  And sudah ada Penanggung Jawab 1 dan Penanggung Jawab 2
  When pengguna klik tombol "Hapus" pada Penanggung Jawab 2
  Then sistem menghapus form Penanggung Jawab 2
  And hanya tersisa Penanggung Jawab 1
```

---

**AC F002-08: Sistem dapat mengambil data dari kontak mitra**

**Scenario F002-08.1 Positive - Kontak tersedia:**
```gherkin
Scenario: Mengambil data penanggung jawab dari kontak mitra
  Given pengguna sudah login sebagai Administrator PT
  And mitra yang dipilih memiliki data kontak
  When pengguna klik tombol "Ambil Dari Kontak"
  Then sistem menampilkan modal "Pilih Penanggung Jawab Dari Kontak Mitra"
  And modal menampilkan daftar kontak mitra
  When pengguna memilih salah satu kontak
  Then sistem mengisi form penanggung jawab dengan data kontak tersebut
```

**Scenario F002-08.2 Negative - Tidak ada kontak:**
```gherkin
Scenario: Mengambil kontak ketika tidak ada data
  Given pengguna sudah login sebagai Administrator PT
  And mitra yang dipilih tidak memiliki data kontak
  When pengguna klik tombol "Ambil Dari Kontak"
  Then sistem menampilkan modal dengan pesan "Tidak ada kontak tersedia"
```

---

**AC F002-09: Sistem menampilkan detail kerjasama lengkap**

**Scenario F002-09.1 Positive - Detail lengkap:**
```gherkin
Scenario: Melihat detail kerjasama
  Given pengguna sudah login sebagai Administrator PT
  And terdapat data kerjasama dengan ID tertentu
  When pengguna klik tombol "Lihat" (icon mata) pada baris kerjasama
  Then sistem menampilkan halaman Detail Kerjasama
  And halaman memiliki sidebar: Detail Kerjasama, Daftar Kegiatan
  And halaman menampilkan semua informasi kerjasama
  And halaman menampilkan informasi Pihak ke 1 dan Pihak ke 2
  And halaman menampilkan tombol "Tambah Data Kegiatan" dan "Ubah Data"
```

---

#### 5. Open Questions / Dependencies

- [ ] Apakah nomor dokumen kerjasama harus unique secara global atau per institusi?
- [ ] Apakah ada batasan maksimal jumlah penanggung jawab per pihak?
- [ ] Apakah perlu fitur duplikasi kerjasama untuk mempercepat input data serupa?
- [ ] Apakah perlu audit trail untuk perubahan data kerjasama?
- [ ] Bagaimana handling jika mitra dihapus tapi masih ada kerjasama yang terkait?

---
## EPIC 4 — Manajemen Kegiatan

### [SIMKERMA] - Manajemen Kegiatan
**Status:** Improvement
#### 1. Narasi Bisnis

**Latar Belakang:**
Setiap kerjasama dapat memiliki satu atau lebih kegiatan yang merupakan implementasi nyata dari kerjasama tersebut. Administrator PT perlu dapat mencatat dan memantau kegiatan-kegiatan yang dilakukan dalam rangka kerjasama, termasuk bentuk kegiatan, sasaran kinerja, dan hasil pelaksanaan.

Berdasarkan kebutuhan operasional:
- Perlu mencatat kegiatan yang terkait dengan kerjasama tertentu (induk kerjasama)
- Perlu mengkategorikan kegiatan berdasarkan bentuk kegiatan (Pendidikan, Penelitian, Pengabdian)
- Perlu mencatat sasaran kinerja dan indikator sasaran untuk pelaporan
- Perlu mencatat penanggung jawab kegiatan dari kedua pihak
- Perlu dapat mengambil data penanggung jawab dari data kerjasama induk

**Hipotesis / Expected Outcome:**
- Administrator dapat mencatat kegiatan baru dalam waktu < 3 menit
- Data kegiatan terhubung dengan kerjasama induk
- Pelaporan kegiatan dapat dilakukan dengan mudah

**Dampak jika tidak dibuat:**
- Tidak ada catatan implementasi kerjasama
- Sulit mengukur realisasi kerjasama
- Pelaporan ke pimpinan tidak lengkap

#### 2. User Stories

> Sebagai **Administrator PT**, saya ingin **melihat daftar semua kegiatan dalam bentuk tabel**, agar **saya dapat melihat overview seluruh kegiatan yang ada**.

> Sebagai **Administrator PT**, saya ingin **memfilter kegiatan berdasarkan mitra, induk kerjasama, dan unit kerja**, agar **saya dapat melihat subset data yang relevan**.

> Sebagai **Administrator PT**, saya ingin **menambah data kegiatan baru yang terkait dengan kerjasama tertentu**, agar **implementasi kerjasama tercatat**.

> Sebagai **Administrator PT**, saya ingin **memilih bentuk kegiatan dari daftar yang sudah ditentukan**, agar **kategorisasi kegiatan konsisten**.

> Sebagai **Administrator PT**, saya ingin **memilih sasaran kinerja dan indikator sasaran**, agar **kegiatan dapat diukur pencapaiannya**.

> Sebagai **Administrator PT**, saya ingin **mengambil data penanggung jawab dari kerjasama induk**, agar **tidak perlu input ulang data yang sama**.

> Sebagai **Administrator PT**, saya ingin **melihat detail lengkap kegiatan**, agar **saya dapat melihat semua informasi terkait kegiatan tersebut**.

> Sebagai **Administrator PT**, saya ingin **mencetak laporan kegiatan**, agar **dapat digunakan untuk dokumentasi dan pelaporan**.

> Sebagai **Administrator PT**, saya ingin **mengupload dokumen kegiatan**, agar **bukti pelaksanaan tersimpan dalam sistem**.

#### 3. Key Data Dictionary

##### 3.1 Daftar Kegiatan (Tabel)

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Checkbox Select | selected | Boolean | Tidak | Untuk bulk delete |
| Unit Kerja Pengusul | unit_kerja_nama | String | Ya | FK ke tabel unit_kerja |
| Judul Kegiatan | judul_kegiatan | String | Ya | Max 500 karakter |
| Mitra | mitra_nama | String | Ya | Dari kerjasama induk |
| Induk Kerjasama | kerjasama_judul | String | Ya | FK ke tabel kerjasama |
| Durasi Kegiatan | tanggal_mulai, tanggal_selesai | Date | Ya | Dalam rentang durasi kerjasama |
| Nilai Kontrak (Rp) | nilai_kontrak | Decimal | Tidak | >= 0 |
| Aksi: Lihat | - | Button | - | Navigate ke detail |
| Aksi: Hapus | - | Button | - | Trigger modal konfirmasi |

##### 3.2 Filter Kegiatan

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Search Input | search_query | String | Tidak | Cari di: judul_kegiatan |
| Filter Mitra | filter_mitra_id | Integer | Tidak | FK ke tabel mitra |
| Filter Induk Kerjasama | filter_kerjasama_id | Integer | Tidak | FK ke tabel kerjasama |
| Filter Unit Kerja | filter_unit_kerja_id | Integer | Tidak | FK ke tabel unit_kerja |

##### 3.3 Form Tambah/Edit Kegiatan - Informasi Kegiatan

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Induk Kerjasama | kerjasama_id | Integer | Ya | FK ke tabel kerjasama, auto-populate mitra |
| Nomor Dokumen Kegiatan | nomor_dokumen | String | Tidak | Max 100 karakter |
| Nomor Dokumen Mitra | nomor_dokumen_mitra | String | Tidak | Max 100 karakter |
| Unit Kerja Pengusul | unit_kerja_id | Integer | Ya | FK ke tabel unit_kerja |
| Judul Kegiatan | judul_kegiatan | String | Ya | Max 500 karakter |
| Mitra | mitra_nama | String | Ya | Readonly, dari kerjasama induk |
| Bentuk Kegiatan | bentuk_kegiatan_id | Integer | Ya | FK ke tabel bentuk_kegiatan |
| Sasaran Kinerja | sasaran_kinerja_id | Integer | Tidak | FK ke tabel sasaran_kinerja |
| Indikator Sasaran | indikator_sasaran_id | Integer | Tidak | FK ke tabel indikator_sasaran |
| Tanggal Awal Kegiatan | tanggal_mulai | Date | Ya | >= tanggal_mulai kerjasama |
| Tanggal Akhir Kegiatan | tanggal_selesai | Date | Ya | > tanggal_mulai AND <= tanggal_berakhir kerjasama |
| Ruang Lingkup | ruang_lingkup | Text | Tidak | Max 2000 karakter |
| Hasil Pelaksanaan | hasil_pelaksanaan | Text | Tidak | Max 5000 karakter |
| Nilai Kontrak (Rp) | nilai_kontrak | Decimal | Tidak | >= 0 |
| Tautan Dokumentasi | tautan_dokumentasi | String | Tidak | Valid URL format |
| Dokumen | dokumen_file | File | Tidak | PDF, DOC, DOCX, max 5MB |

##### 3.4 Bentuk Kegiatan (Dropdown Options)

| Kategori | Bentuk Kegiatan |
|----------|-----------------|
| Pendidikan | Asistensi Mengajar di Satuan Pendidikan-Kampus Merdeka |
| Pendidikan | Gelar Bersama (Joint Degree) |
| Pendidikan | Gelar Ganda (Dual Degree) |
| Pendidikan | Magang Merdeka |
| Pendidikan | Pelatihan |
| Pendidikan | Pelatihan AWS |
| Pendidikan | Pengembangan Kurikulum/Program Bersama |
| Pendidikan | Pengiriman Praktisi sebagai Dosen |
| Pendidikan | Pertukaran Dosen |
| Pendidikan | Pertukaran Mahasiswa |
| Pendidikan | Pertukaran Pelajar-Kampus Merdeka |
| Pendidikan | Transfer Kredit |
| Pendidikan | Visiting Professor |
| Penelitian | Penelitian Bersama |
| Penelitian | Penelitian Bersama - Artikel/Jurnal Ilmiah |
| Penelitian | Penelitian Bersama - Paten |
| Penelitian | Penelitian Bersama - Prototipe |
| Penelitian | Penelitian Dosen |
| Penelitian | Penelitian/Riset-Kampus Merdeka |
| Penelitian | Penerbitan Berkala Ilmiah |
| Penelitian | Pengembangan Pusat Penelitian dan Pengembangan Keilmuan |
| Pengabdian | Kegiatan Wirausaha-Kampus Merdeka |
| Pengabdian | Magang/ Praktik Kerja-Kampus Merdeka |
| Pengabdian | Membangun Desa/KKN Tematik-Kampus Merdeka |
| Pengabdian | Pelatihan |
| Pengabdian | Pelatihan Dosen dan Instruktur |
| Pengabdian | Pemagangan |
| Pengabdian | Pengabdian Kepada Masyarakat |
| Pengabdian | Pengembangan Sistem / Produk |
| Pengabdian | Penyaluran Lulusan |
| Pengabdian | Penyelenggaraan Seminar/Konferensi Ilmiah |
| Pengabdian | Proyek Kemanusiaan-Kampus Merdeka |
| Pengabdian | Studi/Proyek Independen-Kampus Merdeka |

##### 3.5 Sasaran Kinerja (Dropdown Options)

| Sasaran Kinerja |
|-----------------|
| Meningkatkan kualitas mahasiswa |
| Meningkatnya inovasi perguruan tinggi dalam rangka meningkatkan mutu pendidikan |
| Meningkatnya kualitas dosen pendidikan tinggi |
| Meningkatnya kualitas kurikulum dan pembelajaran |
| Meningkatnya kualitas lulusan pendidikan tinggi |
| Meningkatnya program studi yang berkualitas |

#### 4. Acceptance Criteria & Gherkin Scenarios

##### Fitur: Manajemen Kegiatan

---

**AC F003-01: Sistem menampilkan daftar kegiatan dalam bentuk tabel dengan pagination**

**Scenario F003-01.1 Positive - Data tersedia:**
```gherkin
Scenario: Menampilkan daftar kegiatan dengan data
  Given pengguna sudah login sebagai Administrator PT
  And terdapat 15 data kegiatan di database
  When pengguna mengakses halaman Daftar Kegiatan
  Then sistem menampilkan tabel dengan kolom: Unit Kerja Pengusul, Judul Kegiatan, Mitra, Induk Kerjasama, Durasi Kegiatan, Nilai Kontrak, Aksi
  And sistem menampilkan 10 data per halaman (default)
  And sistem menampilkan pagination
```

**Scenario F003-01.2 Negative - Tidak ada data:**
```gherkin
Scenario: Menampilkan daftar kegiatan tanpa data
  Given pengguna sudah login sebagai Administrator PT
  And tidak terdapat data kegiatan di database
  When pengguna mengakses halaman Daftar Kegiatan
  Then sistem menampilkan tabel kosong dengan pesan "Tidak ada data"
```

---

**AC F003-02: Sistem dapat memfilter kegiatan berdasarkan mitra, induk kerjasama, dan unit kerja**

**Scenario F003-02.1 Positive - Filter induk kerjasama:**
```gherkin
Scenario: Memfilter kegiatan berdasarkan induk kerjasama
  Given pengguna sudah login sebagai Administrator PT
  And terdapat kegiatan dari berbagai kerjasama
  When pengguna memilih filter "Induk Kerjasama" = "Testing SIMKERMA Foxtrot"
  Then sistem hanya menampilkan kegiatan yang terkait dengan kerjasama tersebut
```

---

**AC F003-03: Sistem auto-populate mitra saat memilih induk kerjasama**

**Scenario F003-03.1 Positive - Mitra terisi otomatis:**
```gherkin
Scenario: Mitra terisi otomatis saat memilih induk kerjasama
  Given pengguna sudah login sebagai Administrator PT
  And pengguna sudah di halaman Tambah Kegiatan
  When pengguna memilih Induk Kerjasama "Testing SIMKERMA Foxtrot"
  Then field Mitra otomatis terisi dengan "LINCOLN UNIVERSITY COLLEGE (LUC)"
  And field Mitra dalam kondisi readonly
```

---

**AC F003-04: Sistem validasi tanggal kegiatan terhadap tanggal kerjasama**

**Scenario F003-04.1 Negative - Tanggal awal kurang dari kerjasama:**
```gherkin
Scenario: Validasi tanggal awal kegiatan kurang dari tanggal kerjasama
  Given pengguna sudah login sebagai Administrator PT
  And kerjasama induk memiliki tanggal awal "18 Mei 2026"
  When pengguna mengisi Tanggal Awal Kegiatan "17 Mei 2026"
  Then sistem menampilkan error "Tanggal Awal Kegiatan tidak boleh kurang dari Tanggal Awal Berlaku Kerjasama"
  And field Tanggal Awal Kegiatan diberi border merah
```

**Scenario F003-04.2 Negative - Tanggal akhir kurang dari tanggal awal:**
```gherkin
Scenario: Validasi tanggal akhir kegiatan kurang dari tanggal awal
  Given pengguna sudah login sebagai Administrator PT
  And pengguna sudah mengisi Tanggal Awal Kegiatan "17 Mei 2026"
  When pengguna mengisi Tanggal Akhir Kegiatan "16 Mei 2026"
  Then sistem menampilkan error "Tanggal Akhir Kegiatan harus berisi tanggal setelah atau sama dengan Tanggal Awal Kegiatan."
  And field Tanggal Akhir Kegiatan diberi border merah
```

---

**AC F003-05: Sistem dapat mengambil data penanggung jawab dari kerjasama**

**Scenario F003-05.1 Positive - Data PJ tersedia:**
```gherkin
Scenario: Mengambil data penanggung jawab dari kerjasama
  Given pengguna sudah login sebagai Administrator PT
  And kerjasama induk memiliki data penanggung jawab
  When pengguna klik tombol "Ambil Dari Kerjasama"
  Then sistem menampilkan modal "Pilih Penanggung Jawab Dari Kerjasama"
  And modal menampilkan daftar penanggung jawab dari kerjasama
  When pengguna memilih salah satu penanggung jawab
  Then sistem mengisi form penanggung jawab dengan data tersebut
```

**Scenario F003-05.2 Negative - Tidak ada data PJ:**
```gherkin
Scenario: Mengambil PJ ketika tidak ada data di kerjasama
  Given pengguna sudah login sebagai Administrator PT
  And kerjasama induk tidak memiliki data penanggung jawab
  When pengguna klik tombol "Ambil Dari Kerjasama"
  Then sistem menampilkan modal dengan pesan "Tidak ada penanggung jawab tersedia"
```

---

**AC F003-06: Sistem dapat menyimpan kegiatan dengan data lengkap**

**Scenario F003-06.1 Positive - Simpan berhasil:**
```gherkin
Scenario: Menyimpan kegiatan baru dengan data lengkap
  Given pengguna sudah login sebagai Administrator PT
  And pengguna sudah di halaman Tambah Kegiatan
  When pengguna mengisi semua field mandatory
  And pengguna klik tombol "Simpan"
  Then sistem menyimpan data kegiatan
  And sistem redirect ke halaman Detail Kegiatan
  And sistem menampilkan alert "Berhasil menambahkan data Kegiatan"
```

---

**AC F003-07: Sistem menampilkan detail kegiatan dengan tombol cetak laporan**

**Scenario F003-07.1 Positive - Detail lengkap:**
```gherkin
Scenario: Melihat detail kegiatan
  Given pengguna sudah login sebagai Administrator PT
  And terdapat data kegiatan dengan ID tertentu
  When pengguna klik tombol "Lihat" pada baris kegiatan
  Then sistem menampilkan halaman Detail Kegiatan
  And halaman menampilkan semua informasi kegiatan
  And halaman menampilkan tombol "Cetak Laporan" dan "Ubah Data"
```

---

**AC F003-08: Sistem dapat upload dokumen kegiatan**

**Scenario F003-08.1 Positive - Upload berhasil:**
```gherkin
Scenario: Upload dokumen kegiatan
  Given pengguna sudah login sebagai Administrator PT
  And pengguna sudah di halaman Tambah Kegiatan
  When pengguna klik area upload dokumen
  And pengguna memilih file PDF dengan ukuran < 5MB
  Then sistem menampilkan nama file yang dipilih
  And file siap untuk disimpan bersama data kegiatan
```

**Scenario F003-08.2 Negative - File terlalu besar:**
```gherkin
Scenario: Upload dokumen dengan ukuran melebihi batas
  Given pengguna sudah login sebagai Administrator PT
  When pengguna memilih file dengan ukuran > 5MB
  Then sistem menampilkan error "Ukuran file melebihi batas maksimal 5MB"
```

---

#### 5. Open Questions / Dependencies

- [ ] Apakah satu kegiatan bisa terkait dengan lebih dari satu kerjasama?
- [ ] Apakah perlu fitur duplikasi kegiatan?
- [ ] Bagaimana format laporan kegiatan yang dicetak?
- [ ] Apakah perlu approval workflow untuk kegiatan?
- [ ] Apakah ada batasan jumlah dokumen yang bisa diupload per kegiatan?

---
## EPIC 5 — Compliance Regulasi Kerjasama

### [SIMKERMA] - Compliance Regulasi Kerjasama PT
**Status:** Improvement
#### 1. Narasi Bisnis

**Latar Belakang:**
Berdasarkan Permendikbud No. 14 Tahun 2014 dan Kepmendikti No. 358/M/KEP/2025, perguruan tinggi wajib memenuhi standar kepatuhan regulasi dalam pengelolaan kerjasama. Saat ini SIMKERMA belum mengakomodir:
- 8 elemen wajib perjanjian (Pasal 47)
- Kategorisasi jenis kerjasama Akademik vs Non-Akademik (Pasal 4)
- Sub-bentuk kerjasama sesuai regulasi (Pasal 7 & 23)
- Pencatatan luaran kerjasama untuk IKU 5
- Tagging SDGs untuk IKU 7

**Hipotesis / Expected Outcome:**
- PT dapat memastikan setiap perjanjian memenuhi 8 elemen wajib
- Data kerjasama dapat dikategorisasi untuk pelaporan BAN-PT dan Dikti
- Luaran kerjasama tercatat untuk pelaporan IKU 5
- Kontribusi SDGs tercatat untuk pelaporan IKU 7

**Dampak jika tidak dibuat:**
- Risiko ketidakpatuhan regulasi
- Kesulitan dalam pelaporan IKU ke Kemdikbud
- Data tidak siap untuk akreditasi BAN-PT

#### 2. Sub-Fitur

| ID | Nama Sub-Fitur | Regulasi | Lokasi |
|----|----------------|----------|--------|
| F-007.1 | Checklist 8 Elemen Wajib Perjanjian | Permendikbud 14/2014 Ps. 47 | Form Kerjasama |
| F-007.2 | Kategorisasi Jenis Kerjasama & Jenis Mitra | Permendikbud 14/2014 Ps. 4 | Form Kerjasama |
| F-007.3 | Sub-Bentuk Kerjasama Multi-Select | Permendikbud 14/2014 Ps. 7 & 23 | Form Kerjasama |
| F-007.4 | Pencatatan Luaran Kerjasama (IKU 5) | Kepmendikti 358/2025 | Detail Kerjasama |
| F-007.5 | Tagging SDGs (IKU 7) | Kepmendikti 358/2025 | Form Kegiatan |
| F-007.6 | Penanda Bentuk Kerjasama Linkable LITABMAS | Panduan Litabmas 2026 (Penelitian & Pengabdian) | Form Kerjasama (Bentuk) + Sync LITABMAS |

---

#### F-007.1: Checklist 8 Elemen Wajib Perjanjian

##### User Stories

> Sebagai **Administrator PT**, saya ingin **melihat checklist 8 elemen wajib perjanjian**, agar **saya dapat memastikan dokumen kerjasama memenuhi Pasal 47 Permendikbud 14/2014**.

> Sebagai **Administrator PT**, saya ingin **4 elemen otomatis tercentang** (waktu, identitas, ruang lingkup, jangka waktu), agar **saya tahu data tersebut sudah ada di sistem**.

> Sebagai **Administrator PT**, saya ingin **mengkonfirmasi 4 elemen manual** (hak kewajiban, force majeur, sengketa, sanksi), agar **saya dapat memastikan klausul tersebut ada di dokumen**.

##### Key Data Dictionary

| Field | Variable | Type | Mandatory | Validation |
|-------|----------|------|-----------|------------|
| Elemen a-e (auto) | elemen_auto | Boolean[] | Ya | Checked & disabled |
| Elemen d,f,g,h (manual) | elemen_manual | Boolean[] | Tidak | User dapat centang |
| Ringkasan Klausul | elemen_ringkasan | Text[] | Tidak | Max 500 karakter per elemen |
| Progress Counter | elemen_count | Integer | Ya | 0-8, real-time update |

##### Acceptance Criteria

```gherkin
Scenario: Menampilkan checklist 8 elemen wajib
  Given pengguna mengakses form Tambah/Edit Kerjasama
  When pengguna scroll ke section "Kelengkapan Perjanjian"
  Then sistem menampilkan 8 checkbox elemen
  And elemen a,b,c,e dalam kondisi checked dan disabled
  And elemen d,f,g,h dalam kondisi unchecked dan enabled
  And progress counter menampilkan "4 dari 8 elemen terpenuhi"

Scenario: Mengkonfirmasi elemen manual
  Given pengguna berada di section Kelengkapan Perjanjian
  When pengguna mencentang checkbox elemen "d. Hak dan kewajiban"
  Then textarea ringkasan muncul di bawah checkbox
  And progress counter update menjadi "5 dari 8 elemen terpenuhi"

Scenario: Warning saat simpan dengan elemen belum lengkap
  Given pengguna belum mencentang semua elemen manual
  When pengguna klik tombol Simpan
  Then sistem menampilkan warning inline "Perhatian: masih ada elemen wajib yang belum dikonfirmasi"
  And form tetap dapat disimpan (non-blocking)
```

---

#### F-007.2: Kategorisasi Jenis Kerjasama & Jenis Mitra

##### User Stories

> Sebagai **Administrator PT**, saya ingin **memilih jenis kerjasama (Akademik/Non-Akademik)**, agar **data dapat dikategorisasi sesuai Pasal 4 Permendikbud 14/2014**.

> Sebagai **Administrator PT**, saya ingin **memilih jenis mitra** (Antar-PT, Industri, Pemerintah, Lembaga, Internasional), agar **sistem dapat mengekstrak denominator IKU 5 secara otomatis**.

##### Key Data Dictionary

| Field | Variable | Type | Mandatory | Validation |
|-------|----------|------|-----------|------------|
| Jenis Kerjasama | jenis_kerjasama | Enum | Ya | 'akademik', 'non-akademik' |
| Jenis Mitra | jenis_mitra | Enum | Ya | 'antar-pt', 'industri', 'pemerintah', 'lembaga', 'internasional' |
| Penjelasan Kontekstual | - | Text | - | Berubah sesuai pilihan jenis |

##### Acceptance Criteria

```gherkin
Scenario: Memilih jenis kerjasama
  Given pengguna mengakses form Tambah Kerjasama
  When pengguna klik tombol "Akademik"
  Then tombol Akademik menjadi aktif (highlighted)
  And penjelasan kontekstual menampilkan teks tentang kerjasama akademik
  And section Bentuk Kerjasama muncul dengan opsi Pasal 7

Scenario: Memilih jenis mitra
  Given pengguna berada di section Jenis & Kategori Kerjasama
  When pengguna memilih "Industri / Startup / UMKM"
  Then radio button tersebut menjadi selected
  And badge "IKU 5" terlihat di samping opsi tersebut

Scenario: Validasi jenis kerjasama wajib
  Given pengguna belum memilih jenis kerjasama
  When pengguna klik tombol Simpan
  Then sistem menampilkan pesan error "Jenis kerjasama wajib dipilih"
  And form tidak tersimpan
```

---

#### F-007.3: Sub-Bentuk Kerjasama Multi-Select

##### User Stories

> Sebagai **Administrator PT**, saya ingin **memilih satu atau lebih bentuk kerjasama**, agar **data dapat dilaporkan per jenis untuk BAN-PT dan IKU**.

> Sebagai **Administrator PT**, saya ingin **melihat opsi bentuk yang berbeda** berdasarkan jenis kerjasama (Akademik: 14 opsi, Non-Akademik: 9 opsi).

##### Key Data Dictionary

| Field | Variable | Type | Mandatory | Validation |
|-------|----------|------|-----------|------------|
| Bentuk Akademik | bentuk_akademik | Integer[] | Kondisional | Min 1 jika jenis=akademik |
| Bentuk Non-Akademik | bentuk_non_akademik | Integer[] | Kondisional | Min 1 jika jenis=non-akademik |
| Bentuk Lain (teks) | bentuk_lain_text | String | Kondisional | Wajib jika "Bentuk lain" dipilih |
| Counter | bentuk_count | Integer | Ya | Real-time update |

##### Acceptance Criteria

```gherkin
Scenario: Menampilkan bentuk kerjasama akademik
  Given pengguna sudah memilih jenis kerjasama "Akademik"
  When section Bentuk Kerjasama muncul
  Then sistem menampilkan 14 checkbox opsi sesuai Pasal 7
  And counter menampilkan "0 bentuk dipilih"

Scenario: Memilih bentuk dengan potensi IKU 5
  Given pengguna memilih jenis mitra "Industri"
  And pengguna memilih bentuk "Penelitian dan pengembangan"
  When checkbox tersebut dicentang
  Then prompt IKU 5 muncul: "Kerjasama ini berpotensi menghasilkan luaran yang dapat dilaporkan sebagai IKU 5"

Scenario: Mengisi bentuk lain
  Given pengguna mencentang "Bentuk lain yang dianggap perlu"
  When checkbox tersebut dicentang
  Then text input muncul di bawah checkbox
  And placeholder menampilkan "Sebutkan bentuk kerjasama lainnya..."
```

---

#### F-007.4: Pencatatan Luaran Kerjasama (IKU 5)

##### User Stories

> Sebagai **Administrator PT**, saya ingin **mencatat luaran hasil kerjasama**, agar **data dapat dilaporkan sebagai IKU 5 sesuai Kepmendikti 358/2025**.

> Sebagai **Administrator PT**, saya ingin **melihat ringkasan luaran** (total, terealisasi, terhitung IKU 5), agar **saya dapat memantau progress**.

##### Key Data Dictionary

| Field | Variable | Type | Mandatory | Validation |
|-------|----------|------|-----------|------------|
| Tipe Luaran | luaran_tipe | Enum | Ya | 'jurnal', 'buku', 'studi-kasus', 'produk', 'invensi', 'seni' |
| Judul | luaran_judul | String | Ya | Max 500 karakter |
| Status | luaran_status | Enum | Ya | 'direncanakan', 'proses', 'terealisasi' |
| Tahun | luaran_tahun | Integer | Ya | 2000-2100 |
| Indeksasi (jurnal) | luaran_indeksasi | Enum | Tidak | 'scopus', 'wos', 'sinta', 'lainnya' |
| DOI (jurnal) | luaran_doi | String | Tidak | Format DOI valid |
| Status HKI (produk) | luaran_hki_status | Enum | Tidak | 'tidak-ada', 'didaftarkan', 'granted' |
| Nomor HKI | luaran_hki_nomor | String | Tidak | Max 50 karakter |

##### Acceptance Criteria

```gherkin
Scenario: Menampilkan tab Luaran Kerjasama
  Given pengguna mengakses halaman Detail Kerjasama
  When pengguna klik tab "Luaran Kerjasama"
  Then sistem menampilkan ringkasan: "X luaran tercatat — Y terealisasi"
  And sistem menampilkan daftar luaran dalam bentuk card
  And tombol "Tambah Luaran" tersedia

Scenario: Menambah luaran jurnal
  Given pengguna klik tombol "Tambah Luaran"
  When pengguna memilih tipe "Jurnal Ilmiah / Artikel"
  Then form menampilkan field: Judul, Nama Jurnal, Tahun, Indeksasi, DOI
  And field Status Luaran tersedia dengan 3 opsi

Scenario: Indikator IKU 5 pada luaran
  Given kerjasama memiliki jenis mitra "Industri"
  And luaran memiliki status "Terealisasi"
  When pengguna melihat card luaran
  Then badge "Terhitung di IKU 5" muncul pada card tersebut
```

---

#### F-007.5: Tagging SDGs (IKU 7)

##### User Stories

> Sebagai **Administrator PT**, saya ingin **memilih SDGs yang relevan dengan kegiatan**, agar **kontribusi PT terhadap SDGs dapat dilaporkan sebagai IKU 7**.

> Sebagai **Administrator PT**, saya ingin **SDG 17 otomatis terpilih** untuk semua kegiatan kerjasama, karena **kerjasama adalah bentuk kemitraan (SDG 17)**.

##### Key Data Dictionary

| Field | Variable | Type | Mandatory | Validation |
|-------|----------|------|-----------|------------|
| SDGs | sdg_ids | Integer[] | Ya | Min 1 (SDG 17 auto) |
| SDG 17 | sdg_17 | Boolean | Ya | Always true, disabled |
| Counter | sdg_count | Integer | Ya | Real-time update |

##### Acceptance Criteria

```gherkin
Scenario: Menampilkan section SDGs di form kegiatan
  Given pengguna mengakses form Tambah Kegiatan
  When pengguna scroll ke section "Kontribusi SDGs"
  Then sistem menampilkan grid 17 checkbox SDGs (2 kolom)
  And SDG 17 dalam kondisi checked dan disabled
  And SDG 1 dan SDG 4 memiliki badge "Wajib IKU"
  And counter menampilkan "1 SDG dipilih"

Scenario: Memilih multiple SDGs
  Given pengguna berada di section Kontribusi SDGs
  When pengguna mencentang SDG 4 dan SDG 9
  Then counter update menjadi "3 SDG dipilih"
  And checkbox SDG 4 dan SDG 9 menjadi checked

Scenario: Menampilkan SDGs di detail kegiatan
  Given kegiatan memiliki SDG 4, 9, 17 yang dipilih
  When pengguna mengakses halaman Detail Kegiatan
  Then sistem menampilkan section "Kontribusi SDGs"
  And SDGs ditampilkan sebagai chips berwarna
  And SDG 17 memiliki badge "Otomatis"
  And SDG 4 memiliki badge "Wajib IKU"
```

---

#### F-007.6: Penanda Bentuk Kerjasama Linkable LITABMAS

##### Narasi Bisnis

Sumbu klasifikasi **Akademik / Non-Akademik** (Permendikbud 14/2014) berbeda dan bersifat ortogonal terhadap pembagian di **Panduan Litabmas 2026** (Penelitian & Pengabdian kepada Masyarakat). Karena itu, kelayakan sebuah kerjasama untuk disinkronkan dari LITABMAS **tidak** ditentukan oleh toggle Akademik/Non-Akademik, melainkan oleh **substansi Bentuk Kerjasama** yang dipilih — apakah berkaitan langsung dengan penelitian/pengabdian. Bentuk seperti "Penelitian dan pengembangan" justru berada di daftar Non-Akademik, sehingga membatasi sync hanya pada kerjasama Akademik akan menghilangkan kandidat yang paling relevan (mis. Penelitian Terapan yang wajib bermitra industri).

Sub-fitur ini menandai bentuk-bentuk kerjasama tertentu sebagai **linkable ke LITABMAS** menggunakan flag per-opsi `data-litabmas="true"` (mengikuti pola flag `data-iku5="true"` yang sudah ada di form). Penanda ini menjadi gerbang (gate) yang menentukan apakah aksi Sync dari LITABMAS relevan untuk kerjasama tersebut.

##### User Stories

> Sebagai **Administrator PT**, saya ingin **sistem mengenali bentuk kerjasama mana yang berkaitan dengan penelitian/pengabdian LITABMAS**, agar **hanya kerjasama yang relevan yang dapat ditarik melalui Sync LITABMAS**.

> Sebagai **Administrator PT**, saya ingin **penanda linkable berlaku lintas Akademik dan Non-Akademik**, agar **kerjasama riset yang tercatat sebagai Non-Akademik (mis. "Penelitian dan pengembangan") tetap dapat disinkronkan**.

##### Daftar Bentuk Kerjasama Linkable LITABMAS

Lima bentuk berikut ditandai `data-litabmas="true"`. Bentuk lain tidak menjadi kandidat sync.

| No | List | Nilai (value) | Bentuk Kerjasama | Acuan LITABMAS |
|----|------|---------------|------------------|----------------|
| 1 | Akademik (Ps. 7) | `bentuk_akademik=1` | Penyelenggaraan pendidikan, penelitian, dan pengabdian kepada masyarakat | Eksplisit memuat penelitian & pengabdian |
| 2 | Akademik (Ps. 7) | `bentuk_akademik=7` | Pemanfaatan bersama sumber daya | Infrastruktur/sumber daya riset bersama |
| 3 | Akademik (Ps. 7) | `bentuk_akademik=8` | Penerbitan berkala ilmiah | Berpotensi menjadi luaran penelitian |
| 4 | Non-Akademik (Ps. 23) | `bentuk_non_akademik=2` | Penelitian dan pengembangan | Riset langsung; cocok Penelitian Terapan (wajib mitra) |
| 5 | Non-Akademik (Ps. 23) | `bentuk_non_akademik=5` | Pengembangan dan/atau pemanfaatan teknologi informasi dan komunikasi | Berpotensi menjadi luaran prototipe/model |

##### Key Data Dictionary

| Field | Variable | Type | Mandatory | Validation / Business Logic |
|-------|----------|------|-----------|------------------------------|
| Penanda linkable per opsi | `data-litabmas` | Boolean (atribut) | Tidak | Dipasang pada 5 opsi bentuk di atas (lintas Akademik & Non-Akademik) |
| Status linkable kerjasama | `is_litabmas_linkable` | Boolean | Ya (auto) | `true` jika minimal satu bentuk ber-flag `data-litabmas` dipilih |
| Kelayakan sync | `sync_eligible` | Boolean | Ya (auto) | `true` jika `is_litabmas_linkable = true` DAN sumber pendanaan LITABMAS terkait berkategori "Kerjasama Kelembagaan (MoU)" |

##### Acceptance Criteria

```gherkin
Scenario: Menandai bentuk kerjasama linkable lintas kategori
  Given pengguna mengakses form Tambah/Edit Kerjasama
  When pengguna melihat daftar Bentuk Kerjasama (Akademik maupun Non-Akademik)
  Then opsi "Penyelenggaraan pendidikan, penelitian, dan pengabdian kepada masyarakat" memiliki penanda linkable LITABMAS
  And opsi "Pemanfaatan bersama sumber daya" memiliki penanda linkable LITABMAS
  And opsi "Penerbitan berkala ilmiah" memiliki penanda linkable LITABMAS
  And opsi "Penelitian dan pengembangan" (Non-Akademik) memiliki penanda linkable LITABMAS
  And opsi "Pengembangan dan/atau pemanfaatan teknologi informasi dan komunikasi" (Non-Akademik) memiliki penanda linkable LITABMAS

Scenario: Kerjasama menjadi kandidat sync ketika memilih bentuk linkable
  Given pengguna memilih jenis kerjasama "Non-Akademik"
  When pengguna mencentang bentuk "Penelitian dan pengembangan"
  Then sistem menandai kerjasama sebagai linkable LITABMAS (is_litabmas_linkable = true)

Scenario: Kerjasama tidak menjadi kandidat sync tanpa bentuk linkable
  Given pengguna memilih jenis kerjasama "Non-Akademik"
  When pengguna hanya mencentang bentuk "Kegiatan bisnis" dan "Pemanfaatan aset"
  Then sistem tidak menandai kerjasama sebagai linkable LITABMAS (is_litabmas_linkable = false)
  And aksi Sync dari LITABMAS tidak relevan untuk kerjasama tersebut

Scenario: Kelayakan sync menggabungkan bentuk linkable dan kategori pendanaan
  Given kerjasama memilih minimal satu bentuk linkable LITABMAS
  And sumber pendanaan LITABMAS terkait berkategori "Kerjasama Kelembagaan (MoU)"
  Then sistem menetapkan sync_eligible = true
```

##### Catatan Integrasi

Penanda ini melengkapi aturan sisi LITABMAS yang sudah disepakati: pada modul LITABMAS, hanya Sumber Pendanaan berkategori **Kerjasama Kelembagaan (MoU)** yang menjadi kandidat sync. Penanda Bentuk Kerjasama Linkable di SIMKERMA adalah gerbang sisi SIMKERMA. Keduanya digunakan bersama untuk menentukan `sync_eligible`.

---

#### 3. Open Questions / Dependencies

- [ ] Apakah luaran kerjasama perlu approval sebelum dihitung sebagai IKU 5?
- [ ] Apakah perlu integrasi dengan sistem SISTER untuk sinkronisasi data IKU?
- [ ] Bagaimana handling jika jenis mitra berubah setelah luaran tercatat?
- [ ] Apakah perlu laporan khusus untuk IKU 5 dan IKU 7?
- [ ] Apakah SDGs perlu di-inherit dari kerjasama induk ke kegiatan?
- [ ] Apakah 3 bentuk borderline (Pemanfaatan bersama sumber daya, Penerbitan berkala ilmiah, Pengembangan/pemanfaatan TIK) tetap dipertahankan sebagai linkable, atau dipersempit ke bentuk penelitian/pengabdian eksplisit saja?

---
## EPIC 6 — Dashboard dan Laporan

### [SIMKERMA] - Dashboard
**Status:** Improvement
#### 1. Narasi Bisnis

**Latar Belakang:**
Administrator PT membutuhkan tampilan ringkasan (overview) dari seluruh data kerjasama yang dikelola. Tanpa dashboard, administrator harus membuka berbagai menu dan melakukan perhitungan manual untuk mengetahui status terkini kerjasama.

Berdasarkan kebutuhan operasional:
- Perlu mengetahui berapa kerjasama yang aktif vs kedaluwarsa
- Perlu memahami distribusi mitra berdasarkan jenis, ruang lingkup, dan lokasi
- Perlu melihat bentuk kegiatan yang paling banyak dilakukan
- Perlu memantau tingkat implementasi kerjasama dan kegiatan

**Hipotesis / Expected Outcome:**
- Administrator dapat melihat status kerjasama dalam satu tampilan
- Waktu untuk mendapatkan insight berkurang dari 30 menit menjadi < 1 menit
- Keputusan terkait perpanjangan kerjasama dapat diambil lebih cepat

**Dampak jika tidak dibuat:**
- Administrator kesulitan memantau kerjasama yang akan kedaluwarsa
- Tidak ada early warning untuk kerjasama yang perlu diperpanjang
- Pelaporan ke pimpinan membutuhkan waktu lama

#### 2. User Stories

> Sebagai **Administrator PT**, saya ingin **melihat ringkasan status kerjasama** (aktif, perpanjangan, kedaluwarsa, tidak aktif), agar **saya dapat memantau kesehatan portofolio kerjasama secara cepat**.

> Sebagai **Administrator PT**, saya ingin **melihat distribusi jenis dokumen kerjasama**, agar **saya dapat memahami komposisi dokumen MoU vs IA**.

> Sebagai **Administrator PT**, saya ingin **melihat distribusi mitra berdasarkan ruang lingkup** (internasional, nasional, regional, lokal), agar **saya dapat mengevaluasi jangkauan kerjasama**.

> Sebagai **Administrator PT**, saya ingin **melihat distribusi mitra berdasarkan jenis** (Perguruan Tinggi vs Non-PT), agar **saya dapat memahami profil mitra**.

> Sebagai **Administrator PT**, saya ingin **melihat bentuk kegiatan yang paling banyak dilakukan**, agar **saya dapat mengetahui fokus kegiatan kerjasama**.

> Sebagai **Administrator PT**, saya ingin **melihat unit kerja dengan kerjasama terbanyak**, agar **saya dapat mengetahui unit yang paling aktif**.

> Sebagai **Administrator PT**, saya ingin **melihat provinsi asal mitra terbanyak**, agar **saya dapat memahami sebaran geografis mitra**.

> Sebagai **Administrator PT**, saya ingin **melihat kriteria mitra yang paling banyak**, agar **saya dapat memahami profil kriteria mitra**.

> Sebagai **Administrator PT**, saya ingin **melihat tingkat implementasi kegiatan dan kerjasama**, agar **saya dapat memantau realisasi kerjasama**.

#### 3. Key Data Dictionary

##### 3.1 Summary Cards

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Jumlah Aktif | count_aktif | Integer | Ya | Count kerjasama dengan status = 'aktif' AND tanggal_berakhir >= today |
| Jumlah Perpanjangan | count_perpanjangan | Integer | Ya | Count kerjasama dengan status = 'perpanjangan' |
| Jumlah Kedaluwarsa | count_kedaluwarsa | Integer | Ya | Count kerjasama dengan tanggal_berakhir < today AND status != 'tidak_aktif' AND belum diperpanjang |
| Jumlah Tidak Aktif | count_tidak_aktif | Integer | Ya | Count kerjasama dengan status = 'tidak_aktif' |

##### 3.2 Chart: Jenis Dokumen

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Label Jenis Dokumen | jenis_dokumen_label | String | Ya | Enum: 'Implementation Arrangement (IA)', 'Memorandum of Understanding (MoU)' |
| Jumlah per Jenis | jenis_dokumen_count | Integer | Ya | Count kerjasama GROUP BY jenis_dokumen |

##### 3.3 Chart: Ruang Lingkup Mitra

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Label Ruang Lingkup | ruang_lingkup_label | String | Ya | Enum: 'Internasional', 'Nasional', 'Regional', 'Lokal' |
| Jumlah per Ruang Lingkup | ruang_lingkup_count | Integer | Ya | Count mitra GROUP BY ruang_lingkup |

##### 3.4 Chart: Jenis Mitra

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Label Jenis Mitra | jenis_mitra_label | String | Ya | Enum: 'Perguruan Tinggi', 'Non Perguruan Tinggi' |
| Jumlah per Jenis | jenis_mitra_count | Integer | Ya | Count mitra GROUP BY jenis_mitra |

##### 3.5 Chart: Bentuk Kegiatan Terbanyak

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Nama Bentuk Kegiatan | bentuk_kegiatan_nama | String | Ya | Dari tabel referensi bentuk_kegiatan |
| Jumlah Kegiatan | bentuk_kegiatan_count | Integer | Ya | Count kegiatan GROUP BY bentuk_kegiatan ORDER BY count DESC LIMIT 5 |

##### 3.6 Chart: Top 5 Unit Kerja

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Nama Unit Kerja | unit_kerja_nama | String | Ya | Dari tabel referensi unit_kerja |
| Jumlah Kerjasama | unit_kerja_count | Integer | Ya | Count kerjasama GROUP BY unit_kerja ORDER BY count DESC LIMIT 5 |

##### 3.7 Chart: Top 5 Provinsi Mitra

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Nama Provinsi | provinsi_nama | String | Ya | Dari tabel referensi provinsi |
| Jumlah Mitra | provinsi_count | Integer | Ya | Count mitra GROUP BY provinsi ORDER BY count DESC LIMIT 5 |

##### 3.8 Chart: Top 5 Kriteria Mitra

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Nama Kriteria | kriteria_mitra_nama | String | Ya | Dari tabel referensi kriteria_mitra |
| Jumlah Mitra | kriteria_mitra_count | Integer | Ya | Count mitra GROUP BY kriteria_mitra ORDER BY count DESC LIMIT 5 |

##### 3.9 Chart: Implementasi Kegiatan

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Dengan Hasil Pelaksanaan | kegiatan_dengan_hasil | Integer | Ya | Count kegiatan WHERE hasil_pelaksanaan IS NOT NULL |
| Tanpa Hasil Pelaksanaan | kegiatan_tanpa_hasil | Integer | Ya | Count kegiatan WHERE hasil_pelaksanaan IS NULL |

##### 3.10 Chart: Implementasi Kerjasama

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Dengan Hasil Pelaksanaan | kerjasama_dengan_hasil | Integer | Ya | Count kerjasama yang memiliki minimal 1 kegiatan dengan hasil |
| Tanpa Hasil Pelaksanaan | kerjasama_tanpa_hasil | Integer | Ya | Count kerjasama yang tidak memiliki kegiatan dengan hasil |

#### 4. Acceptance Criteria & Gherkin Scenarios

##### Fitur: Dashboard SIMKERMA

---

**AC F001-01: Sistem menampilkan summary cards dengan jumlah kerjasama berdasarkan status**

**Scenario F001-01.1 Positive - Data tersedia:**
```gherkin
Scenario: Menampilkan summary cards dengan data kerjasama
  Given pengguna sudah login sebagai Administrator PT
  And terdapat data kerjasama di database dengan berbagai status
  When pengguna mengakses halaman Dashboard
  Then sistem menampilkan 4 summary cards
  And card "Aktif" menampilkan jumlah kerjasama dengan status aktif
  And card "Perpanjangan" menampilkan jumlah kerjasama dalam proses perpanjangan
  And card "Kedaluwarsa" menampilkan jumlah kerjasama yang sudah melewati tanggal berakhir
  And card "Tidak Aktif" menampilkan jumlah kerjasama yang dihentikan
```

**Scenario F001-01.2 Negative - Tidak ada data:**
```gherkin
Scenario: Menampilkan summary cards ketika tidak ada data kerjasama
  Given pengguna sudah login sebagai Administrator PT
  And tidak terdapat data kerjasama di database
  When pengguna mengakses halaman Dashboard
  Then sistem menampilkan 4 summary cards
  And semua card menampilkan nilai "0"
```

---

**AC F001-02: Sistem menampilkan chart Jenis Dokumen**

**Scenario F001-02.1 Positive - Data tersedia:**
```gherkin
Scenario: Menampilkan chart jenis dokumen dengan data
  Given pengguna sudah login sebagai Administrator PT
  And terdapat data kerjasama dengan berbagai jenis dokumen
  When pengguna mengakses halaman Dashboard
  Then sistem menampilkan bar chart "Jenis Dokumen"
  And chart menampilkan jumlah dokumen per jenis (IA, MoU)
  And tooltip menampilkan detail jumlah saat hover
```

**Scenario F001-02.2 Negative - Tidak ada data:**
```gherkin
Scenario: Menampilkan chart jenis dokumen tanpa data
  Given pengguna sudah login sebagai Administrator PT
  And tidak terdapat data kerjasama
  When pengguna mengakses halaman Dashboard
  Then sistem menampilkan chart "Jenis Dokumen" kosong
  And chart menampilkan state empty dengan nilai 0
```

---

**AC F001-03: Sistem menampilkan chart Ruang Lingkup Mitra**

**Scenario F001-03.1 Positive - Data tersedia:**
```gherkin
Scenario: Menampilkan pie chart ruang lingkup mitra
  Given pengguna sudah login sebagai Administrator PT
  And terdapat data mitra dengan berbagai ruang lingkup
  When pengguna mengakses halaman Dashboard
  Then sistem menampilkan pie chart "Ruang Lingkup Mitra"
  And chart menampilkan proporsi Internasional, Nasional, Regional, Lokal
  And legend menampilkan label untuk setiap kategori
```

**Scenario F001-03.2 Negative - Hanya satu kategori:**
```gherkin
Scenario: Menampilkan pie chart dengan satu kategori ruang lingkup
  Given pengguna sudah login sebagai Administrator PT
  And semua mitra memiliki ruang lingkup "Nasional"
  When pengguna mengakses halaman Dashboard
  Then sistem menampilkan pie chart dengan satu warna penuh
  And tooltip menampilkan "Nasional: 100%"
```

---

**AC F001-04: Sistem menampilkan chart Jenis Mitra**

**Scenario F001-04.1 Positive - Data tersedia:**
```gherkin
Scenario: Menampilkan pie chart jenis mitra
  Given pengguna sudah login sebagai Administrator PT
  And terdapat data mitra Perguruan Tinggi dan Non-PT
  When pengguna mengakses halaman Dashboard
  Then sistem menampilkan pie chart "Jenis Mitra"
  And chart menampilkan proporsi PT vs Non-PT
  And legend menampilkan label untuk setiap kategori
```

**Scenario F001-04.2 Negative - Tidak ada data mitra:**
```gherkin
Scenario: Menampilkan pie chart jenis mitra tanpa data
  Given pengguna sudah login sebagai Administrator PT
  And tidak terdapat data mitra
  When pengguna mengakses halaman Dashboard
  Then sistem menampilkan chart "Jenis Mitra" kosong
```

---

**AC F001-05: Sistem menampilkan chart Bentuk Kegiatan Terbanyak (Top 5)**

**Scenario F001-05.1 Positive - Lebih dari 5 bentuk kegiatan:**
```gherkin
Scenario: Menampilkan top 5 bentuk kegiatan
  Given pengguna sudah login sebagai Administrator PT
  And terdapat lebih dari 5 bentuk kegiatan berbeda
  When pengguna mengakses halaman Dashboard
  Then sistem menampilkan horizontal bar chart "Bentuk Kegiatan Terbanyak"
  And chart hanya menampilkan 5 bentuk kegiatan teratas
  And urutan berdasarkan jumlah terbanyak ke terkecil
```

**Scenario F001-05.2 Negative - Kurang dari 5 bentuk kegiatan:**
```gherkin
Scenario: Menampilkan bentuk kegiatan kurang dari 5
  Given pengguna sudah login sebagai Administrator PT
  And hanya terdapat 3 bentuk kegiatan berbeda
  When pengguna mengakses halaman Dashboard
  Then sistem menampilkan horizontal bar chart dengan 3 item
```

---

**AC F001-06: Sistem menampilkan chart Top 5 Unit Kerja**

**Scenario F001-06.1 Positive - Data tersedia:**
```gherkin
Scenario: Menampilkan top 5 unit kerja dengan kerjasama terbanyak
  Given pengguna sudah login sebagai Administrator PT
  And terdapat data kerjasama dari berbagai unit kerja
  When pengguna mengakses halaman Dashboard
  Then sistem menampilkan horizontal bar chart "Top 5 Unit Kerja"
  And chart menampilkan 5 unit kerja dengan kerjasama terbanyak
  And setiap bar menampilkan jumlah kerjasama
```

**Scenario F001-06.2 Negative - Semua kerjasama dari satu unit:**
```gherkin
Scenario: Menampilkan unit kerja ketika semua dari satu unit
  Given pengguna sudah login sebagai Administrator PT
  And semua kerjasama berasal dari unit "Universitas SEVIMA"
  When pengguna mengakses halaman Dashboard
  Then sistem menampilkan chart dengan 1 bar saja
```

---

**AC F001-07: Sistem menampilkan chart Top 5 Provinsi Mitra**

**Scenario F001-07.1 Positive - Data tersedia:**
```gherkin
Scenario: Menampilkan top 5 provinsi asal mitra
  Given pengguna sudah login sebagai Administrator PT
  And terdapat data mitra dari berbagai provinsi
  When pengguna mengakses halaman Dashboard
  Then sistem menampilkan bar chart "Top 5 Provinsi Mitra"
  And chart menampilkan 5 provinsi dengan mitra terbanyak
```

**Scenario F001-07.2 Negative - Mitra tanpa data provinsi:**
```gherkin
Scenario: Menampilkan provinsi ketika ada mitra tanpa provinsi
  Given pengguna sudah login sebagai Administrator PT
  And terdapat mitra dengan provinsi kosong/null
  When pengguna mengakses halaman Dashboard
  Then sistem tidak menghitung mitra tanpa provinsi dalam chart
```

---

**AC F001-08: Sistem menampilkan chart Top 5 Kriteria Mitra**

**Scenario F001-08.1 Positive - Data tersedia:**
```gherkin
Scenario: Menampilkan top 5 kriteria mitra
  Given pengguna sudah login sebagai Administrator PT
  And terdapat data mitra dengan berbagai kriteria
  When pengguna mengakses halaman Dashboard
  Then sistem menampilkan horizontal bar chart "Top 5 Kriteria Mitra"
  And chart menampilkan 5 kriteria dengan jumlah mitra terbanyak
```

**Scenario F001-08.2 Negative - Mitra dengan multiple kriteria:**
```gherkin
Scenario: Menghitung mitra dengan multiple kriteria
  Given pengguna sudah login sebagai Administrator PT
  And terdapat mitra yang memiliki lebih dari 1 kriteria
  When pengguna mengakses halaman Dashboard
  Then sistem menghitung mitra tersebut di setiap kriteria yang dimiliki
```

---

**AC F001-09: Sistem menampilkan chart Implementasi Kegiatan**

**Scenario F001-09.1 Positive - Data tersedia:**
```gherkin
Scenario: Menampilkan pie chart implementasi kegiatan
  Given pengguna sudah login sebagai Administrator PT
  And terdapat data kegiatan dengan dan tanpa hasil pelaksanaan
  When pengguna mengakses halaman Dashboard
  Then sistem menampilkan pie chart "Implementasi Kegiatan"
  And chart menampilkan proporsi "Dengan Hasil" vs "Tanpa Hasil"
```

**Scenario F001-09.2 Negative - Semua kegiatan tanpa hasil:**
```gherkin
Scenario: Menampilkan implementasi ketika semua tanpa hasil
  Given pengguna sudah login sebagai Administrator PT
  And semua kegiatan belum memiliki hasil pelaksanaan
  When pengguna mengakses halaman Dashboard
  Then sistem menampilkan pie chart dengan 100% "Tanpa Hasil Pelaksanaan"
```

---

**AC F001-10: Sistem menampilkan chart Implementasi Kerjasama**

**Scenario F001-10.1 Positive - Data tersedia:**
```gherkin
Scenario: Menampilkan pie chart implementasi kerjasama
  Given pengguna sudah login sebagai Administrator PT
  And terdapat data kerjasama dengan berbagai tingkat implementasi
  When pengguna mengakses halaman Dashboard
  Then sistem menampilkan pie chart "Implementasi Kerjasama"
  And chart menampilkan proporsi kerjasama dengan/tanpa hasil pelaksanaan
```

**Scenario F001-10.2 Negative - Tidak ada kerjasama dengan hasil:**
```gherkin
Scenario: Menampilkan implementasi ketika tidak ada yang memiliki hasil
  Given pengguna sudah login sebagai Administrator PT
  And tidak ada kerjasama yang memiliki kegiatan dengan hasil
  When pengguna mengakses halaman Dashboard
  Then sistem menampilkan pie chart dengan 100% "Tanpa Hasil Pelaksanaan"
```

---

#### 5. Open Questions / Dependencies

- [ ] Apakah summary cards dapat diklik untuk navigasi ke daftar kerjasama yang difilter?
- [ ] Apakah perlu fitur export dashboard ke PDF/Image?
- [ ] Apakah data dashboard perlu di-cache atau selalu real-time?
- [ ] Apakah perlu filter periode waktu untuk dashboard (misal: tahun akademik)?
- [ ] Bagaimana definisi "Dengan Hasil Pelaksanaan" - apakah cukup ada 1 dokumen hasil atau harus lengkap?

---
### [SIMKERMA] - Laporan
**Status:** Existing

_Belum ada story detail pada versi ini (F-006 berstatus Planned). Cakupan tercantum pada Feature Inventory dan Product Roadmap._

---

## EPIC 7 — Integrasi LITABMAS

> EPIC ini mencakup integrasi **satu arah (Push)** dari SIMKERMA ke LITABMAS. Ketika user menyimpan kerjasama yang memilih salah satu dari **5 Bentuk Kerjasama linkable LITABMAS**, sistem otomatis **mem-push data kerjasama tersebut ke LITABMAS** sebagai Sumber Pendanaan baru berkategori "Kerjasama Kelembagaan (MoU)". **SIMKERMA adalah master kerjasama**; LITABMAS menerima data secara otomatis tanpa perlu input ulang.

### 5 Bentuk Kerjasama Linkable LITABMAS

| No | Jenis | Value | Bentuk |
|----|-------|-------|--------|
| 1 | Akademik | bentuk_akademik=1 | Penyelenggaraan pendidikan, penelitian, dan pengabdian kepada masyarakat |
| 2 | Akademik | bentuk_akademik=7 | Pemanfaatan bersama sumber daya |
| 3 | Akademik | bentuk_akademik=8 | Penerbitan berkala ilmiah |
| 4 | Non-Akademik | bentuk_non_akademik=2 | Penelitian dan pengembangan |
| 5 | Non-Akademik | bentuk_non_akademik=5 | Pengembangan dan/atau pemanfaatan TIK |

### Pemetaan Field (Arah Push: SIMKERMA → LITABMAS)

| Field SIMKERMA (Kerjasama) | → Target: LITABMAS (Sumber Pendanaan) |
|----------------------------|---------------------------------------|
| Judul Kerjasama | Nama Sumber Pendanaan |
| Anggaran | Total Pendanaan |
| Mitra | Nama Mitra |
| Nomor Dokumen Kerjasama | Nomor MoU/MoA |
| Jenis Dokumen (MoU/MoA) | Jenis dokumen (MoU/MoA) |
| Durasi Kerjasama (Tanggal Awal–Akhir) | Tanggal Awal Berlaku s.d. Tanggal Akhir Kerjasama |
| Unit Kerja | Pengelola Pendanaan |

---

### [SIMKERMA] - Integrasi LITABMAS pada Form Kerjasama [NEW]
**Status:** New

#### 1. Narasi Bisnis

**Latar Belakang:**
Kerjasama yang melibatkan kegiatan penelitian/pengabdian (bentuk linkable LITABMAS) perlu tercatat juga di modul LITABMAS sebagai Sumber Pendanaan berkategori "Kerjasama Kelembagaan (MoU)". Tanpa integrasi, Admin LPPM harus input data yang sama di dua tempat — rawan inkonsistensi dan memperbanyak beban kerja.

Pendekatan yang dipakai adalah **Push otomatis saat simpan**: ketika user di SIMKERMA mencentang salah satu dari 5 Bentuk Kerjasama linkable dan menyimpan form, sistem otomatis membuat/memperbarui Sumber Pendanaan di LITABMAS dengan data dari kerjasama tersebut. User tidak perlu melakukan aksi tambahan — push terjadi secara silent di background.

**Hipotesis / Expected Outcome:**
- Tidak ada input ganda — data kerjasama otomatis tersedia di LITABMAS sebagai Sumber Pendanaan
- Konsistensi data antar dua sistem terjaga (SIMKERMA = single source of truth untuk kerjasama, LITABMAS menerima data otomatis)
- Admin LPPM tidak perlu membuat Sumber Pendanaan manual untuk kerjasama yang sudah ada di SIMKERMA

**Dampak jika tidak dibuat:**
- Admin harus input data yang sama di dua sistem secara manual
- Risiko inkonsistensi antara data kerjasama (SIMKERMA) dan data pendanaan (LITABMAS)
- Pelaporan IKU 5 tidak akurat karena data pendanaan LITABMAS tidak lengkap

#### 2. User Stories

> Sebagai **Administrator PT (SIMKERMA)**, saya ingin **kerjasama yang memilih bentuk linkable LITABMAS otomatis ter-push ke LITABMAS saat disimpan**, agar **data kerjasama langsung tersedia sebagai Sumber Pendanaan di LITABMAS tanpa saya harus input ulang di sana**.

> Sebagai **Administrator PT (SIMKERMA)**, saya ingin **melihat indikator bahwa kerjasama ini akan di-push ke LITABMAS** (info section muncul saat bentuk linkable dicentang), agar **saya tahu data ini akan tersinkronisasi ke sistem LITABMAS**.

> Sebagai **Administrator PT (SIMKERMA)**, saya ingin **push terjadi secara otomatis tanpa perlu klik tombol tambahan**, agar **proses kerja tetap sederhana dan tidak terganggu**.

> Sebagai **Admin LPPM (LITABMAS)**, saya ingin **Sumber Pendanaan berkategori "Kerjasama Kelembagaan (MoU)" otomatis terisi dari kerjasama SIMKERMA**, agar **saya tidak perlu membuat data tersebut secara manual dan datanya selalu akurat sesuai kerjasama asli**.

#### 3. Key Data Dictionary

##### 3.1 Trigger Push

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Bentuk linkable dicentang | `ada_linkable_bentuk` | Boolean | Ya (auto) | `true` jika minimal 1 dari 5 bentuk linkable aktif; `false` jika semua uncheck |
| Event push | `on_save` | Event | Ya (auto) | Saat kerjasama berhasil disimpan (create/update), jika `has_linkable_bentuk = true` |

##### 3.2 Data yang Di-push ke LITABMAS (otomatis saat simpan)

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Judul Kerjasama | `nama_sumber` | String (255) | Ya | Menjadi Nama Sumber Pendanaan di LITABMAS |
| Anggaran | `total_pendanaan` | Decimal | Ya | Menjadi Total Pendanaan di LITABMAS |
| Nama Mitra | `nama_mitra` | String (300) | Ya | Menjadi Nama Mitra di LITABMAS |
| Nomor Dokumen Kerjasama | `nomor_mou_moa` | String (100) | Ya | Menjadi Nomor MoU/MoA di LITABMAS |
| Jenis Dokumen | `jenis_dokumen` | Enum | Ya | MoU / MoA — menjadi jenis dokumen di LITABMAS |
| Tanggal Awal Kerjasama | `tanggal_awal_berlaku` | Date | Ya | Menjadi Tanggal Awal Berlaku di LITABMAS |
| Tanggal Akhir Kerjasama | `tanggal_akhir_kerjasama` | Date | Ya | Menjadi Tanggal Akhir di LITABMAS |
| Unit Kerja | `pengelola_id` | Integer | Ya | FK unit — menjadi Pengelola Pendanaan di LITABMAS |
| _(auto-set)_ Kategori Pendanaan | ` ` | Enum | Ya (auto) | Hardcoded: "Kerjasama Kelembagaan (MoU)" di LITABMAS — tidak dipilih user |
| Periode Pendanaan LITABMAS | `litabmas_periode_id` | Integer | Ya | Dropdown, diisi dari API LITABMAS: daftar periode pendanaan yang tersedia. User wajib memilih periode tujuan push |

##### 3.3 Info Section di Form (indikator visual + input Periode)

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
|----------------------|---------------|-----------|------------|-----------------------------------|
| Info box "Terhubung ke LITABMAS" | `show_litabmas_info` | Boolean | Ya (auto) | Muncul jika `has_linkable_bentuk = true`; hilang jika semua bentuk linkable di-uncheck |
| Badge "LITABMAS" | - | Visual | - | Badge label pada header section, tidak menyimpan data |
| Periode Pendanaan LITABMAS | `litabmas_periode_id` | Integer | Ya | Dropdown dari API LITABMAS: daftar periode pendanaan. Wajib dipilih agar push bisa menentukan periode tujuan di LITABMAS |

#### 4. Acceptance Criteria & Gherkin Scenarios

##### Fitur: Integrasi LITABMAS pada Form Kerjasama

---

**AC EPIC7-01: Info section muncul kondisional saat bentuk linkable dicentang**

**Scenario EPIC7-01.1 Positive: Info section muncul setelah centang bentuk linkable**
```gherkin
Scenario: Info section LITABMAS muncul setelah centang bentuk linkable
  Given pengguna berada di form Tambah Kerjasama
  And info section "Terhubung ke LITABMAS" belum terlihat
  When pengguna mencentang Bentuk Kerjasama "Penelitian dan pengembangan" (Non-Akademik, value=2)
  Then sistem menampilkan info section "Terhubung ke LITABMAS" di bawah section Bentuk Kerjasama
  And section berisi badge "LITABMAS"
  And section berisi pesan: "Kerjasama ini akan otomatis tersinkronisasi ke LITABMAS sebagai Sumber Pendanaan saat disimpan."
  And section berisi dropdown "Periode Pendanaan LITABMAS" (wajib dipilih)
```

**Scenario EPIC7-01.2 Positive: Info section hilang setelah uncheck semua bentuk linkable**
```gherkin
Scenario: Info section hilang setelah uncheck semua bentuk linkable
  Given info section "Terhubung ke LITABMAS" sedang tampil
  And pengguna hanya mencentang 1 bentuk linkable
  When pengguna meng-uncheck bentuk linkable tersebut
  Then info section "Terhubung ke LITABMAS" menghilang
```

**Scenario EPIC7-01.3 Positive: Info section tetap tampil walau bentuk non-linkable juga dicentang**
```gherkin
Scenario: Info section tetap tampil selama minimal 1 bentuk linkable aktif
  Given pengguna sudah mencentang "Pemanfaatan bersama sumber daya" (Akademik, value=7)
  And info section "Terhubung ke LITABMAS" sudah tampil
  When pengguna juga mencentang "Penjaminan mutu internal" (Akademik, value=2, non-linkable)
  Then info section "Terhubung ke LITABMAS" tetap tampil
```

---

**AC EPIC7-02: Push otomatis ke LITABMAS saat simpan kerjasama**

**Scenario EPIC7-02.1 Positive: Push berhasil saat simpan**
```gherkin
Scenario: Data kerjasama otomatis ter-push ke LITABMAS saat simpan
  Given pengguna sudah mengisi form Tambah Kerjasama
  And pengguna sudah mencentang minimal 1 Bentuk Kerjasama linkable
  And info section "Terhubung ke LITABMAS" sedang tampil
  And pengguna sudah memilih Periode Pendanaan LITABMAS "2026"
  When pengguna klik tombol "Simpan"
  Then sistem menyimpan kerjasama di SIMKERMA
  And sistem otomatis membuat Sumber Pendanaan baru di LITABMAS dengan data:
    | Field LITABMAS | Nilai (dari SIMKERMA) |
    | Nama Sumber Pendanaan | Judul Kerjasama |
    | Total Pendanaan | Anggaran |
    | Nama Mitra | Nama Mitra di Kerjasama |
    | Nomor MoU/MoA | Nomor Dokumen Kerjasama |
    | Kategori Pendanaan | Kerjasama Kelembagaan (MoU) |
    | Pengelola Pendanaan | Unit Kerja |
    | Tanggal Awal – Akhir | Durasi Kerjasama |
    | Periode Pendanaan | 2026 (sesuai pilihan user) |
```

**Scenario EPIC7-02.2 Negative: Simpan gagal jika Periode belum dipilih**
```gherkin
Scenario: Validasi Periode Pendanaan wajib dipilih
  Given pengguna sudah mencentang minimal 1 Bentuk Kerjasama linkable
  And info section "Terhubung ke LITABMAS" sedang tampil
  And pengguna BELUM memilih Periode Pendanaan LITABMAS
  When pengguna klik tombol "Simpan"
  Then sistem menampilkan pesan validasi "Periode Pendanaan LITABMAS wajib dipilih"
  And form tidak tersimpan
```

**Scenario EPIC7-02.3 Positive: Kerjasama tanpa bentuk linkable TIDAK di-push**
```gherkin
Scenario: Kerjasama tanpa bentuk linkable tidak ter-push ke LITABMAS
  Given pengguna sudah mengisi form Tambah Kerjasama
  And pengguna TIDAK mencentang bentuk linkable (hanya bentuk non-linkable)
  When pengguna klik tombol "Simpan"
  Then sistem menyimpan kerjasama di SIMKERMA
  And sistem TIDAK membuat Sumber Pendanaan di LITABMAS
```

---

**AC EPIC7-03: Update push saat edit kerjasama**

**Scenario EPIC7-03.1 Positive: Edit kerjasama linkable → update Sumber Pendanaan di LITABMAS**
```gherkin
Scenario: Edit kerjasama memperbarui Sumber Pendanaan terkait di LITABMAS
  Given terdapat kerjasama yang sudah ter-push ke LITABMAS
  When pengguna mengedit Judul Kerjasama atau Anggaran di SIMKERMA
  And pengguna klik "Simpan"
  Then Sumber Pendanaan terkait di LITABMAS otomatis diperbarui dengan data terbaru
```

**Scenario EPIC7-03.2 Positive: Uncheck semua bentuk linkable → hapus/putus link di LITABMAS**
```gherkin
Scenario: Uncheck bentuk linkable memutus hubungan dengan LITABMAS
  Given terdapat kerjasama yang sudah ter-push ke LITABMAS
  When pengguna meng-uncheck semua bentuk linkable
  And pengguna klik "Simpan"
  Then sistem memutus hubungan antara kerjasama dan Sumber Pendanaan LITABMAS
  And Sumber Pendanaan di LITABMAS ditandai sebagai "tidak aktif" atau dihapus (tergantung policy)
```

---

#### 5. Flow Integrasi

```
Form Tambah/Edit Kerjasama (SIMKERMA):
│
├── Step: Bentuk Kerjasama
│     └── User centang salah satu dari 5 bentuk linkable
│         ↓ (trigger info section)
│
├── [DINAMIS] Section: "Terhubung ke LITABMAS"
│     ├── Info: "Kerjasama ini akan otomatis tersinkronisasi ke LITABMAS saat disimpan."
│     └── Periode Pendanaan LITABMAS (dropdown, wajib dipilih sebagai tujuan push)
│
├── ...field kerjasama lainnya (Informasi Kerjasama, Pihak 1, Pihak 2)
│
└── [SIMPAN] → Push otomatis ke LITABMAS:
      ├── Buat Sumber Pendanaan baru di LITABMAS
      ├── Kategori = "Kerjasama Kelembagaan (MoU)"
      ├── Periode = sesuai pilihan user di dropdown Periode Pendanaan
      └── Field mapping sesuai tabel di atas
```

#### 6. Open Questions / Dependencies

- [ ] Jika kerjasama dihapus di SIMKERMA, apakah Sumber Pendanaan terkait di LITABMAS juga dihapus?
- [ ] Apakah perlu menampilkan status "Tersinkronisasi ke LITABMAS" pada halaman Daftar Kerjasama dan Detail Kerjasama?
- [ ] Bagaimana handling jika push gagal (misal LITABMAS service down)? Retry otomatis atau notifikasi user?

#### Catatan Integrasi

- **SIMKERMA adalah master kerjasama.** Data kerjasama yang disimpan di SIMKERMA otomatis di-push ke LITABMAS.
- **Push terjadi silent** — user tidak perlu klik tombol tambahan selain "Simpan".
- Gerbang kelayakan push: **5 Bentuk Kerjasama linkable (F-007.6)** — jika tidak ada yang dicentang, tidak ada push.
- Di sisi LITABMAS, Sumber Pendanaan yang dibuat via push ini memiliki kategori **"Kerjasama Kelembagaan (MoU)"** dan ditandai asal = SIMKERMA.
- **Tidak ada** dropdown Sumber Pendanaan LITABMAS di form SIMKERMA — user hanya perlu pilih Periode, push terjadi di backend.
- Lihat juga: PRD-LITABMAS — Story Sumber Pendanaan, section "6. Integrasi SIMKERMA".

---

## Rekomendasi Pengembangan (Backlog)

Berikut adalah rekomendasi fitur yang dapat dikembangkan di masa depan:

| No | Rekomendasi | Deskripsi | Prioritas |
|----|-------------|-----------|-----------|
| 1 | Clickable Summary Cards | Summary cards di Dashboard dapat diklik untuk navigasi ke daftar kerjasama yang sudah difilter sesuai status | Medium |
| 2 | Export Dashboard | Fitur export dashboard ke PDF/Image untuk keperluan pelaporan | Low |
| 3 | Dashboard Caching | Implementasi caching untuk data dashboard agar performa lebih baik | Medium |
| 4 | Filter Periode Waktu | Filter berdasarkan tahun akademik atau rentang waktu tertentu di Dashboard | Medium |

---

## Referensi Regulasi

| Regulasi | Pasal / IKU | Isi Singkat |
|----------|-------------|-------------|
| Permendikbud 14/2014 | Ps. 4 | Jenis kerjasama: Akademik dan Non-Akademik |
| Permendikbud 14/2014 | Ps. 7 | 14 sub-bentuk kerjasama akademik antar-PT |
| Permendikbud 14/2014 | Ps. 23 | 9 bentuk kerjasama PT dengan Dunia Usaha |
| Permendikbud 14/2014 | Ps. 47(2) | 8 elemen wajib dalam setiap perjanjian kerjasama |
| Kepmendikti 358/2025 | IKU 5 (WAJIB) | Persentase luaran hasil kerjasama PT dengan industri/lembaga |
| Kepmendikti 358/2025 | IKU 7 (WAJIB) | Persentase keterlibatan PT dalam SDGs — wajib SDG 1, 4, 17 |
| Panduan Litabmas 2026 | Bab V & VI | Pembagian Penelitian (Skema Dasar & Terapan) dan Pengabdian kepada Masyarakat; Penelitian Terapan wajib bermitra — dasar penentuan Bentuk Kerjasama linkable LITABMAS (F-007.6) |

---

## Referensi Mockup (Konsolidasi)

| Halaman | File | Deskripsi |
|---------|------|-----------|
| Dashboard | `index.html` | Halaman utama dengan summary cards dan charts |
| Daftar Kerjasama | `kerjasama.html` | Tabel daftar kerjasama dengan filter, search, pagination |
| Tambah Kerjasama | `kerjasama-tambah.html` | Form multi-section untuk menambah kerjasama baru |
| Detail Kerjasama | `kerjasama-detail.html` | Halaman detail kerjasama dengan sidebar navigasi |
| Daftar Kegiatan | `kegiatan.html` | Tabel daftar kegiatan dengan filter, search, pagination |
| Tambah Kegiatan | `kegiatan-tambah.html` | Form multi-section untuk menambah kegiatan baru |
| Detail Kegiatan | `kegiatan-detail.html` | Halaman detail kegiatan dengan tombol cetak laporan |
| Daftar Mitra | `mitra.html` | Tabel daftar mitra dengan filter, search, pagination |
| Tambah Mitra | `mitra-tambah.html` | Form multi-section untuk menambah mitra baru |
| Detail Mitra | `mitra-detail.html` | Halaman detail mitra dengan tabel kontak |
| Daftar Kerjasama Mitra | `mitra-kerjasama.html` | Tabel daftar kerjasama per mitra dengan filter dan pagination |
| Bentuk Kegiatan | `ref-bentuk-kegiatan.html` | Daftar bentuk kegiatan dengan inline add |
| Sasaran Kinerja | `ref-sasaran-kinerja.html` | Daftar sasaran kinerja dengan link ke form tambah |
| Tambah Sasaran Kinerja | `ref-sasaran-kinerja-tambah.html` | Form tambah sasaran kinerja dengan section indikator |
| Detail Sasaran Kinerja | `ref-sasaran-kinerja-detail.html` | Detail sasaran kinerja dengan tabel indikator |
| Kriteria Mitra | `ref-kriteria-mitra.html` | Daftar kriteria mitra dengan inline add |
| Sumber Dana | `ref-sumber-dana.html` | Daftar sumber dana dengan inline add |
| Jenis Dokumen | `ref-jenis-dokumen.html` | Daftar jenis dokumen dengan inline add |

---
