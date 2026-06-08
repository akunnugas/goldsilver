# **PRD \- SIMKERMA (Sistem Informasi Manajemen Kerjasama)**

---

---

## **Header Dokumen**

| Atribut | Nilai |
| ----- | ----- |
| **Nama Produk** | SIMKERMA \- Sistem Informasi Manajemen Kerjasama |
| **Versi Dokumen** | 1.4 |
| **Tanggal Update** | 2 Juni 2026 |
| **Author / Owner** | Tim Pengembang SIMKERMA |
| **Status** | Draft |
| **Mockup** | [simkerma](https://drive.google.com/drive/folders/1_gCoyAG1MC22ngohSzSS0Hc83D27aMo7?usp=sharing) |

---

---

## **Overview Produk**

### **Problem Statement**

Perguruan Tinggi memiliki banyak kerjasama dengan berbagai mitra (institusi pendidikan, pemerintah, dunia usaha, dll) yang perlu dikelola secara sistematis. Tanpa sistem yang terintegrasi:

* Sulit memantau status kerjasama (aktif, kedaluwarsa, perpanjangan)  
* Data mitra tersebar dan tidak terkonsolidasi  
* Tidak ada visibilitas terhadap implementasi kegiatan kerjasama  
* Pelaporan manual memakan waktu dan rawan kesalahan

### **Tujuan Produk (Goals & Success Metrics)**

**Goals:**

1. Menyediakan platform terpusat untuk mengelola seluruh kerjasama perguruan tinggi  
2. Memberikan visibilitas real-time terhadap status kerjasama  
3. Memudahkan monitoring implementasi kegiatan kerjasama  
4. Menyediakan data analitik untuk pengambilan keputusan

**Success Metrics:**

| Metric | Target |
| ----- | ----- |
| Waktu pencarian data kerjasama | \< 30 detik |
| Akurasi data status kerjasama | 100% |
| Adoption rate pengguna | \> 90% dalam 3 bulan |
| Pengurangan waktu pembuatan laporan | 70% lebih cepat |

### **Scope**

**In Scope:**

* Dashboard monitoring kerjasama  
* Manajemen data kerjasama (CRUD)  
* Manajemen data kegiatan  
* Manajemen data mitra  
* Data referensi (jenis dokumen, bentuk kegiatan, bidang kerjasama, kriteria mitra)  
* Laporan kerjasama, kegiatan, dan mitra

**Out of Scope:**

* Integrasi dengan sistem keuangan  
* Workflow approval multi-level  
* Notifikasi email/SMS otomatis  
* Mobile application

---

---

## **System Architecture & User Roles**

### **Arsitektur Sistem**

┌─────────────────────────────────────────────────────────────────┐  
│                        FRONTEND                                  │  
│                   (Web Application)                              │  
│              HTML/CSS/JavaScript \+ Chart.js                      │  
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
│  Tables: kerjasama, kegiatan, mitra, dokumen, unit\_kerja,       │  
│          provinsi, kriteria\_mitra, bentuk\_kegiatan, users        │  
└─────────────────────────────────────────────────────────────────┘

### **User Roles**

| Role | Deskripsi | Akses / Kapabilitas |
| ----- | ----- | ----- |
| **Administrator PT** | Administrator tingkat Perguruan Tinggi yang mengelola seluruh data kerjasama | \- Akses penuh ke semua menu \- CRUD kerjasama, kegiatan, mitra \- Kelola data referensi \- Generate semua laporan \- Lihat dashboard analytics |

---

---

## **Daftar Fitur (Feature Inventory)**

| ID Fitur | Nama Fitur | Status | Versi | Prioritas |
| ----- | ----- | ----- | ----- | ----- |
| F-001 | Dashboard | Documented | 1.0 | High |
| F-002 | Manajemen Kerjasama | Documented | 1.0 | High |
| F-003 | Manajemen Kegiatan | Documented | 1.0 | High |
| F-004 | Manajemen Mitra | Documented | 1.0 | High |
| F-005 | Data Referensi | Documented | 1.0 | Medium |
| F-006 | Laporan | Planned | \- | Medium |

---

---

## **Product Roadmap & Timeline**

**Cara baca:** Bagian ini adalah **Product Roadmap utuh** untuk SIMKERMA. Pekerjaan dibagi ke dalam **EPIC** (lihat penjabaran EPIC dan Story per fitur di bawah) dan dijadwalkan per **Sprint**. Satu sprint SEVIMA \= **2 pekan kalender (10 hari kerja efektif)** dengan asumsi weekday tanpa hari libur nasional. Roadmap ini hanya mengatur **urutan & timeline**; alokasi developer tidak dirinci di sini.

### **Asumsi Penjadwalan**

| Parameter | Nilai |
| ----- | ----- |
| Durasi 1 sprint | 2 pekan (10 hari kerja efektif) |
| Mulai Sprint 1 | Disesuaikan dengan kickoff tim (placeholder: pekan pertama setelah PRD approved) |
| Basis pengurutan | Dependency teknis & nilai bisnis (master data dulu, lalu transaksi, lalu compliance & integrasi) |
| Catatan kapasitas | Alokasi 4 developer **belum** diperhitungkan; sprint disusun berdasarkan urutan logis, bukan paralelisasi |

### **Pengelompokan EPIC**

| EPIC | Nama EPIC | Fitur Tercakup | Fokus |
| ----- | ----- | ----- | ----- |
| EPIC 1 | Master Data & Referensi | F-005 Data Referensi | Bentuk kegiatan, sasaran kinerja, kriteria mitra, sumber dana, jenis dokumen |
| EPIC 2 | Manajemen Mitra | F-004 Manajemen Mitra | CRUD mitra, kontak, lokasi cascading |
| EPIC 3 | Manajemen Kerjasama | F-002 Manajemen Kerjasama | CRUD kerjasama, pihak, penanggung jawab, dokumen |
| EPIC 4 | Manajemen Kegiatan | F-003 Manajemen Kegiatan | CRUD kegiatan, relasi ke kerjasama induk |
| EPIC 5 | Compliance Regulasi | F-007 (8 elemen wajib, kategorisasi, sub-bentuk, luaran IKU 5, SDGs IKU 7\) | Kepatuhan Permendikbud 14/2014 & Kepmendikti 358/2025 |
| EPIC 6 | Dashboard & Laporan | F-001 Dashboard, F-006 Laporan | Visualisasi analitik & pelaporan |
| EPIC 7 | Integrasi LITABMAS | Pull via Form — SIMKERMA menarik data Sumber Pendanaan LITABMAS (kategori Kerjasama Kelembagaan MoU) ke form Tambah/Edit Kerjasama | SIMKERMA→LITABMAS (pull & autofill pada form kerjasama) |

### **Sprint Plan (7 Sprint × 2 Pekan)**

| Sprint | Pekan | EPIC | Item Dikerjakan | Tujuan / Deliverable |
| ----- | ----- | ----- | ----- | ----- |
| **Sprint 1** | Pekan 1–2 | EPIC 1 | F-005 Data Referensi (semua submenu) | Master data siap sebagai prasyarat seluruh modul transaksi |
| **Sprint 2** | Pekan 3–4 | EPIC 2 | F-004 Manajemen Mitra | Data mitra \+ kontak siap dipakai modul Kerjasama |
| **Sprint 3** | Pekan 5–6 | EPIC 3 | F-002 Manajemen Kerjasama | CRUD kerjasama end-to-end dengan pihak & penanggung jawab |
| **Sprint 4** | Pekan 7–8 | EPIC 4 | F-003 Manajemen Kegiatan | Kegiatan terhubung ke kerjasama induk |
| **Sprint 5** | Pekan 9–10 | EPIC 5 | F-007.1 8 Elemen Wajib, F-007.2 Kategorisasi, F-007.3 Sub-Bentuk | Kepatuhan form kerjasama sesuai regulasi |
| **Sprint 6** | Pekan 11–12 | EPIC 5 | F-007.4 Luaran IKU 5, F-007.5 Tagging SDGs IKU 7 | Pencatatan luaran & SDGs untuk pelaporan IKU |
| **Sprint 7** | Pekan 13–14 | EPIC 6 & 7 | F-001 Dashboard, F-006 Laporan, Sync LITABMAS | Dashboard analitik, laporan, & integrasi LITABMAS — produk utuh |

**Total estimasi:** 7 sprint ≈ **14 pekan kalender (± 3,5 bulan)**. Timeline dapat dipadatkan saat alokasi 4 developer diperhitungkan (beberapa EPIC dapat berjalan paralel), namun urutan dependency di bawah tetap menjadi acuan.

### **Dependency Antar-EPIC**

EPIC 1 (Master Data & Referensi)  
   ├── EPIC 2 (Mitra)  
   │      └── EPIC 3 (Kerjasama)  
   │             ├── EPIC 4 (Kegiatan)  
   │             └── EPIC 5 (Compliance Regulasi)  
   │                    └── EPIC 6 (Dashboard & Laporan)  
   └── EPIC 7 (Integrasi LITABMAS) ── butuh EPIC 3 (kerjasama) \+ Sumber Pendanaan LITABMAS (kategori Kerjasama Kelembagaan MoU) sudah exist

* EPIC 2, 3, 4 berurut karena Kegiatan merujuk Kerjasama, dan Kerjasama merujuk Mitra.  
* EPIC 5 (compliance) menempel pada form Kerjasama/Kegiatan, jadi butuh EPIC 3 & 4\.  
* EPIC 6 (dashboard/laporan) mengagregasi semua data, idealnya di akhir.  
* EPIC 7 (Integrasi LITABMAS) pull data Sumber Pendanaan LITABMAS berkategori "Kerjasama Kelembagaan (MoU)" melalui form Tambah/Edit Kerjasama — butuh modul Kerjasama (EPIC 3\) sudah ada \+ Sumber Pendanaan LITABMAS sudah terisi.

---

## **EPIC 1 — Master Data dan Referensi**

### **\[SIMKERMA\] \- Data Referensi**

**Status:** Existing

#### **1\. Narasi Bisnis**

**Latar Belakang:** Data Referensi adalah kumpulan master data yang digunakan sebagai pilihan (dropdown) di berbagai modul SIMKERMA. Administrator PT perlu dapat mengelola data referensi ini untuk menyesuaikan dengan kebutuhan institusi, seperti menambah bentuk kegiatan baru, sasaran kinerja, kriteria mitra, sumber dana, dan jenis dokumen.

Berdasarkan kebutuhan operasional:

* Perlu mengelola master data yang digunakan di modul lain  
* Perlu membedakan data default (sistem) yang tidak boleh dihapus dengan data yang ditambahkan user  
* Perlu dapat menambah data referensi baru sesuai kebutuhan institusi  
* Sasaran Kinerja memiliki struktur lebih kompleks dengan indikator terkait

**Hipotesis / Expected Outcome:**

* Administrator dapat menambah data referensi baru dalam waktu \< 1 menit  
* Data default sistem tetap terjaga dan tidak dapat dihapus  
* Dropdown di modul lain selalu menampilkan data terbaru

**Dampak jika tidak dibuat:**

* Pilihan dropdown terbatas pada data default saja  
* Tidak fleksibel untuk kebutuhan institusi yang berbeda-beda  
* Sulit menyesuaikan sistem dengan kebijakan institusi

#### **2\. User Stories**

Sebagai **Administrator PT**, saya ingin **melihat daftar data referensi per kategori**, agar **saya dapat mengelola master data sistem**.

Sebagai **Administrator PT**, saya ingin **menambah data referensi baru secara inline**, agar **proses penambahan data cepat dan efisien**.

Sebagai **Administrator PT**, saya ingin **mengedit data referensi yang saya tambahkan**, agar **data dapat diperbarui jika ada kesalahan**.

Sebagai **Administrator PT**, saya ingin **menghapus data referensi yang saya tambahkan**, agar **data yang tidak diperlukan dapat dihapus**.

Sebagai **Administrator PT**, saya ingin **data default sistem tidak dapat diedit atau dihapus**, agar **integritas data sistem terjaga**.

Sebagai **Administrator PT**, saya ingin **menambah Sasaran Kinerja dengan form terpisah**, agar **saya dapat mengisi indikator sasaran yang lebih detail**.

Sebagai **Administrator PT**, saya ingin **melihat detail Sasaran Kinerja beserta indikatornya**, agar **saya dapat memahami struktur sasaran kinerja**.

#### **3\. Key Data Dictionary**

##### **3.1 Submenu Data Referensi**

| Submenu | Deskripsi | Tipe Input | Kolom Tabel |
| ----- | ----- | ----- | ----- |
| Bentuk Kegiatan | Jenis-jenis kegiatan kerjasama | Inline Add | Jenis Kegiatan, Nama Bentuk Kegiatan, Keterangan |
| Sasaran Kinerja | Sasaran kinerja (IKU) dengan indikator | Form Terpisah | Sasaran Kinerja, Keterangan, Level, Jumlah Indikator |
| Kriteria Mitra | Kategori/kriteria mitra | Inline Add | Kriteria Mitra, Keterangan |
| Sumber Dana | Sumber pendanaan kerjasama | Inline Add | Sumber Dana |
| Jenis Dokumen | Jenis dokumen kerjasama | Inline Add | Jenis Dokumen |

##### **3.2 Bentuk Kegiatan**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Jenis Kegiatan | jenis\_kegiatan | Enum | Ya | Enum: 'Pendidikan', 'Penelitian', 'Pengabdian' |
| Nama Bentuk Kegiatan | nama\_bentuk\_kegiatan | String | Ya | Max 200 karakter, unique |
| Keterangan | keterangan | Text | Tidak | Max 500 karakter |
| Is Default | is\_default | Boolean | Ya (auto) | True \= data sistem, False \= data user |

**Data Default Bentuk Kegiatan (34 item):**

| Jenis | Nama Bentuk Kegiatan |
| ----- | ----- |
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
| Penelitian | Penelitian Bersama \- Artikel/Jurnal Ilmiah |
| Penelitian | Penelitian Bersama \- Paten |
| Penelitian | Penelitian Bersama \- Prototipe |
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

##### **3.3 Sasaran Kinerja**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Sasaran Kinerja | nama\_sasaran\_kinerja | String | Ya | Max 500 karakter |
| Keterangan | keterangan | Text | Tidak | Max 1000 karakter |
| Level | level | Enum | Ya | Enum: 'Prioritas', 'Prioritas Kementrian' |
| Is Default | is\_default | Boolean | Ya (auto) | True \= data sistem, False \= data user |

**Data Default Sasaran Kinerja (7 item):**

| Sasaran Kinerja | Level |
| ----- | ----- |
| Meningkatkan kualitas mahasiswa | Prioritas |
| Meningkatnya inovasi perguruan tinggi dalam rangka meningkatkan mutu pendidikan | Prioritas Kementrian |
| Meningkatnya kualitas dosen pendidikan tinggi | Prioritas |
| Meningkatnya kualitas kurikulum dan pembelajaran | Prioritas |
| Meningkatnya kualitas lulusan pendidikan tinggi | Prioritas |
| Meningkatnya program studi yang berkualitas | Prioritas |

##### **3.4 Indikator Sasaran Kinerja**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Sasaran Kinerja ID | sasaran\_kinerja\_id | Integer | Ya | FK ke tabel sasaran\_kinerja |
| Nama Indikator | nama\_indikator | String | Ya | Max 500 karakter |
| Keterangan | keterangan | Text | Tidak | Max 1000 karakter |

##### **3.5 Kriteria Mitra**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Kriteria Mitra | nama\_kriteria\_mitra | String | Ya | Max 200 karakter, unique |
| Keterangan | keterangan | Text | Tidak | Max 500 karakter |
| Is Default | is\_default | Boolean | Ya (auto) | True \= data sistem, False \= data user |

**Data Default Kriteria Mitra (19 item):**

| Kriteria Mitra |
| ----- |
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

##### **3.6 Sumber Dana**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Sumber Dana | nama\_sumber\_dana | String | Ya | Max 200 karakter, unique |
| Is Default | is\_default | Boolean | Ya (auto) | True \= data sistem, False \= data user |

**Data Default Sumber Dana (28 item):**

| Sumber Dana |
| ----- |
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

##### **3.7 Jenis Dokumen**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Jenis Dokumen | nama\_jenis\_dokumen | String | Ya | Max 200 karakter, unique |
| Is Default | is\_default | Boolean | Ya (auto) | True \= data sistem, False \= data user |

**Data Default Jenis Dokumen (5 item):**

| Jenis Dokumen |
| ----- |
| Implementation of Arrangement (IA) |
| IA 2 |
| IA 3 |
| Memorandum of Agreement (MoA) |
| Memorandum of Understanding (MoU) |

#### **4\. Acceptance Criteria & Gherkin Scenarios**

##### **Fitur: Data Referensi**

---

**AC F005-01: Sistem menampilkan daftar data referensi dengan pembedaan data default dan data user**

**Scenario F005-01.1 Positive \- Data default dan user:**

Scenario: Menampilkan daftar data referensi dengan pembedaan  
  Given pengguna sudah login sebagai Administrator PT  
  When pengguna mengakses halaman Data Referensi \> Bentuk Kegiatan  
  Then sistem menampilkan tabel dengan data default dan data user  
  And data default memiliki tombol Edit dan Delete yang disabled  
  And data user memiliki tombol Edit dan Delete yang enabled

**Scenario F005-01.2 Positive \- Sidebar navigasi:**

Scenario: Navigasi antar submenu Data Referensi  
  Given pengguna sudah login sebagai Administrator PT  
  And pengguna sudah di halaman Data Referensi  
  When pengguna klik menu "Kriteria Mitra" di sidebar  
  Then sistem menampilkan halaman Daftar Kriteria Mitra  
  And menu "Kriteria Mitra" di sidebar menjadi active

---

**AC F005-02: Sistem dapat menambah data referensi secara inline (Bentuk Kegiatan, Kriteria Mitra, Sumber Dana, Jenis Dokumen)**

**Scenario F005-02.1 Positive \- Inline add berhasil:**

Scenario: Menambah data Bentuk Kegiatan secara inline  
  Given pengguna sudah login sebagai Administrator PT  
  And pengguna sudah di halaman Bentuk Kegiatan  
  When pengguna klik tombol "+ Tambah Data"  
  Then sistem menampilkan baris input inline di bagian atas tabel  
  When pengguna mengisi Jenis Kegiatan \= "Pendidikan"  
  And pengguna mengisi Nama Bentuk Kegiatan \= "Sertifikasi Kompetensi"  
  And pengguna klik tombol centang (simpan)  
  Then sistem menyimpan data baru  
  And data baru muncul di baris pertama tabel  
  And sistem menampilkan alert "Berhasil menambahkan data Bentuk Kegiatan"

**Scenario F005-02.2 Positive \- Batal inline add:**

Scenario: Membatalkan penambahan data inline  
  Given pengguna sudah login sebagai Administrator PT  
  And pengguna sudah klik "+ Tambah Data"  
  And baris input inline sudah muncul  
  When pengguna klik tombol X (batal)  
  Then baris input inline menghilang  
  And tidak ada data yang ditambahkan

**Scenario F005-02.3 Negative \- Field mandatory kosong:**

Scenario: Mencoba menyimpan inline dengan field kosong  
  Given pengguna sudah login sebagai Administrator PT  
  And pengguna sudah klik "+ Tambah Data"  
  When pengguna tidak mengisi Nama Bentuk Kegiatan  
  And pengguna klik tombol centang (simpan)  
  Then sistem menampilkan error pada field yang kosong  
  And data tidak tersimpan

---

**AC F005-03: Sistem dapat menambah Sasaran Kinerja dengan form terpisah**

**Scenario F005-03.1 Positive \- Tambah Sasaran Kinerja:**

Scenario: Menambah Sasaran Kinerja dengan form terpisah  
  Given pengguna sudah login sebagai Administrator PT  
  And pengguna sudah di halaman Sasaran Kinerja  
  When pengguna klik tombol "+ Tambah Data"  
  Then sistem menampilkan halaman "Tambah Sasaran Kinerja"  
  And halaman memiliki section: Informasi Sasaran Kinerja, Indikator  
  When pengguna mengisi Sasaran Kinerja \= "Meningkatnya kualitas penelitian"  
  And pengguna memilih Level \= "Prioritas"  
  And pengguna menambah minimal 1 indikator  
  And pengguna klik tombol "Simpan"  
  Then sistem menyimpan data Sasaran Kinerja  
  And sistem redirect ke halaman Detail Sasaran Kinerja  
  And sistem menampilkan alert "Berhasil menambahkan data Sasaran Kinerja"

**Scenario F005-03.2 Positive \- Tambah multiple indikator:**

Scenario: Menambah multiple indikator untuk Sasaran Kinerja  
  Given pengguna sudah login sebagai Administrator PT  
  And pengguna sudah di halaman Tambah Sasaran Kinerja  
  When pengguna klik tombol "+ Tambah Indikator"  
  Then sistem menampilkan form indikator baru  
  And form memiliki tombol "Hapus" berwarna merah

---

**AC F005-04: Sistem menampilkan detail Sasaran Kinerja dengan daftar indikator**

**Scenario F005-04.1 Positive \- Detail lengkap:**

Scenario: Melihat detail Sasaran Kinerja  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat data Sasaran Kinerja dengan 3 indikator  
  When pengguna klik tombol "Lihat" pada baris Sasaran Kinerja  
  Then sistem menampilkan halaman Detail Sasaran Kinerja  
  And halaman menampilkan informasi Sasaran Kinerja  
  And halaman menampilkan tabel Indikator dengan 3 data

---

**AC F005-05: Sistem dapat mengedit data referensi yang ditambahkan user**

**Scenario F005-05.1 Positive \- Edit data user:**

Scenario: Mengedit data referensi yang ditambahkan user  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat data Kriteria Mitra yang ditambahkan user  
  When pengguna klik tombol "Edit" pada baris data tersebut  
  Then sistem mengubah baris menjadi mode edit (inline)  
  When pengguna mengubah nama kriteria  
  And pengguna klik tombol centang (simpan)  
  Then sistem menyimpan perubahan  
  And sistem menampilkan alert "Berhasil mengubah data Kriteria Mitra"

**Scenario F005-05.2 Negative \- Edit data default:**

Scenario: Tombol edit disabled untuk data default  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat data Kriteria Mitra default (sistem)  
  When pengguna melihat baris data default  
  Then tombol "Edit" dalam kondisi disabled  
  And pengguna tidak dapat mengklik tombol tersebut

---

**AC F005-06: Sistem dapat menghapus data referensi yang ditambahkan user**

**Scenario F005-06.1 Positive \- Hapus data user:**

Scenario: Menghapus data referensi yang ditambahkan user  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat data Sumber Dana yang ditambahkan user  
  When pengguna klik tombol "Hapus" pada baris data tersebut  
  Then sistem menampilkan modal konfirmasi  
  When pengguna klik tombol "Hapus" di modal  
  Then sistem menghapus data  
  And sistem merefresh daftar  
  And sistem menampilkan alert "Berhasil menghapus data Sumber Dana"

**Scenario F005-06.2 Negative \- Hapus data default:**

Scenario: Tombol hapus disabled untuk data default  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat data Sumber Dana default (sistem)  
  When pengguna melihat baris data default  
  Then tombol "Hapus" dalam kondisi disabled  
  And pengguna tidak dapat mengklik tombol tersebut

**Scenario F005-06.3 Negative \- Hapus data yang sedang digunakan:**

Scenario: Mencoba menghapus data yang sedang digunakan  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat data Bentuk Kegiatan yang digunakan di modul Kegiatan  
  When pengguna klik tombol "Hapus" pada baris data tersebut  
  Then sistem menampilkan modal error  
  And modal menampilkan pesan "Data tidak dapat dihapus karena sedang digunakan"

---

**AC F005-07: Data baru muncul di posisi paling atas tabel**

**Scenario F005-07.1 Positive \- Urutan data baru:**

Scenario: Data baru muncul di posisi paling atas  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat 10 data Jenis Dokumen  
  When pengguna menambah data Jenis Dokumen baru "Perjanjian Kerjasama"  
  Then data "Perjanjian Kerjasama" muncul di baris pertama tabel  
  And data default tetap di bawah data user

---

#### **5\. Open Questions / Dependencies**

* Apakah data referensi yang sedang digunakan di modul lain boleh dihapus?  
* Apakah perlu fitur import data referensi dari file Excel?  
* Apakah perlu audit trail untuk perubahan data referensi?  
* Apakah perlu fitur soft delete untuk data referensi?  
* Bagaimana handling jika data referensi dihapus tapi masih ada data yang menggunakannya?

---

## **EPIC 2 — Manajemen Mitra**

### **\[SIMKERMA\] \- Manajemen Mitra**

**Status:** Existing

#### **1\. Narasi Bisnis**

**Latar Belakang:** Mitra adalah entitas penting dalam SIMKERMA yang merepresentasikan pihak eksternal yang menjalin kerjasama dengan perguruan tinggi. Administrator PT perlu dapat mengelola data mitra secara lengkap, termasuk informasi institusi, lokasi, dan kontak person yang dapat dihubungi.

Berdasarkan kebutuhan operasional:

* Perlu mencatat informasi lengkap mitra (nama, jenis, kriteria, lingkup)  
* Perlu mencatat lokasi mitra (provinsi, kota, kecamatan)  
* Perlu mencatat multiple kontak person untuk setiap mitra  
* Perlu dapat melihat daftar kerjasama yang terkait dengan mitra tertentu  
* Data kontak mitra digunakan untuk fitur "Ambil Dari Kontak" di form Kerjasama

**Hipotesis / Expected Outcome:**

* Administrator dapat mencatat mitra baru dalam waktu \< 3 menit  
* Data mitra tersimpan lengkap dan dapat digunakan di modul Kerjasama  
* Pencarian dan filter data mitra menjadi mudah

**Dampak jika tidak dibuat:**

* Data mitra tidak terkelola dengan baik  
* Tidak ada master data mitra yang dapat digunakan di modul lain  
* Sulit melacak kontak person dari mitra

#### **2\. User Stories**

Sebagai **Administrator PT**, saya ingin **melihat daftar semua mitra dalam bentuk tabel**, agar **saya dapat melihat overview seluruh mitra yang ada**.

Sebagai **Administrator PT**, saya ingin **mencari mitra berdasarkan kata kunci**, agar **saya dapat menemukan mitra tertentu dengan cepat**.

Sebagai **Administrator PT**, saya ingin **memfilter mitra berdasarkan jenis, lingkup, dan kriteria**, agar **saya dapat melihat subset data yang relevan**.

Sebagai **Administrator PT**, saya ingin **menambah data mitra baru**, agar **mitra baru dapat tercatat dalam sistem**.

Sebagai **Administrator PT**, saya ingin **menambah multiple kontak untuk setiap mitra**, agar **semua PIC mitra tercatat**.

Sebagai **Administrator PT**, saya ingin **melihat detail lengkap mitra**, agar **saya dapat melihat semua informasi terkait mitra tersebut**.

Sebagai **Administrator PT**, saya ingin **melihat daftar kerjasama yang terkait dengan mitra tertentu**, agar **saya dapat memantau kerjasama per mitra**.

Sebagai **Administrator PT**, saya ingin **mengubah data mitra yang sudah ada**, agar **data dapat diperbarui jika ada perubahan**.

Sebagai **Administrator PT**, saya ingin **menghapus mitra yang tidak diperlukan**, agar **data tetap bersih dan relevan**.

#### **3\. Key Data Dictionary**

##### **3.1 Daftar Mitra (Tabel)**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Checkbox Select | selected | Boolean | Tidak | Untuk bulk delete |
| Jenis Mitra | jenis\_mitra | Enum | Ya | Enum: 'Perguruan Tinggi', 'Non Perguruan Tinggi' |
| Nama Mitra | nama\_mitra | String | Ya | Max 300 karakter |
| Lingkup Mitra | lingkup\_mitra | Enum | Ya | Enum: 'Lokal', 'Regional', 'Nasional', 'Internasional' |
| Kriteria Mitra | kriteria\_mitra\_nama | String | Ya | FK ke tabel kriteria\_mitra |
| Nomor Telepon | telepon | String | Tidak | Max 20 karakter |
| Email | email | String | Tidak | Format email valid |
| Aksi: Lihat | \- | Button | \- | Navigate ke detail |
| Aksi: Hapus | \- | Button | \- | Trigger modal konfirmasi |

##### **3.2 Filter & Search**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Search Input | search\_query | String | Tidak | Cari di: nama\_mitra |
| Filter Jenis Mitra | filter\_jenis\_mitra | Enum | Tidak | Enum: 'Perguruan Tinggi', 'Non Perguruan Tinggi' |
| Filter Lingkup Mitra | filter\_lingkup\_mitra | Enum | Tidak | Enum: 'Lokal', 'Regional', 'Nasional', 'Internasional' |
| Filter Kriteria Mitra | filter\_kriteria\_mitra\_id | Integer | Tidak | FK ke tabel kriteria\_mitra |

##### **3.3 Form Tambah/Edit Mitra \- Informasi Mitra**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Jenis Mitra | jenis\_mitra | Enum | Ya | Radio: 'Perguruan Tinggi', 'Non Perguruan Tinggi' |
| Nama Mitra | nama\_mitra | String | Ya | Max 300 karakter, unique |
| Kriteria Mitra | kriteria\_mitra\_id | Integer | Ya | FK ke tabel kriteria\_mitra |
| Nomor Izin Operasional | nomor\_izin | String | Tidak | Max 100 karakter |
| NPWP | npwp | String | Tidak | Max 30 karakter |
| Lingkup Mitra | lingkup\_mitra | Enum | Ya | Radio: 'Lokal', 'Regional', 'Nasional', 'Internasional' |
| Provinsi | provinsi\_id | Integer | Tidak | FK ke tabel provinsi |
| Kota/Kabupaten | kota\_id | Integer | Tidak | FK ke tabel kota, filtered by provinsi\_id |
| Kecamatan | kecamatan\_id | Integer | Tidak | FK ke tabel kecamatan, filtered by kota\_id |
| Kode POS | kode\_pos | String | Tidak | Max 10 karakter |
| Alamat | alamat | Text | Tidak | Max 500 karakter |
| Email | email | String | Tidak | Format email valid |
| Telepon | telepon | String | Tidak | Max 20 karakter |
| Website | website | String | Tidak | Valid URL format |

##### **3.4 Form Tambah/Edit Mitra \- Informasi Kontak Mitra**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Nama Kontak | kontak\_nama | String | Ya | Max 200 karakter |
| Jabatan | kontak\_jabatan | String | Ya | Max 100 karakter |
| Nomor Handphone | kontak\_hp | String | Ya | Max 20 karakter |
| Email | kontak\_email | String | Ya | Format email valid |

##### **3.5 Kriteria Mitra (Dropdown Options)**

| Kriteria Mitra |
| ----- |
| Badan Usaha Swasta |
| Dunia Usaha |
| Instansi pemerintah Pusat dan/atau Daerah BUMN dan/atau BUMD |
| Institusi Pendidikan |
| Organisasi / Instansi pemerintahan |
| Organisasi Nirlaba |
| Organisasi Profesi |

#### **4\. Acceptance Criteria & Gherkin Scenarios**

##### **Fitur: Manajemen Mitra**

---

**AC F004-01: Sistem menampilkan daftar mitra dalam bentuk tabel dengan pagination**

**Scenario F004-01.1 Positive \- Data tersedia:**

Scenario: Menampilkan daftar mitra dengan data  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat 69 data mitra di database  
  When pengguna mengakses halaman Daftar Mitra  
  Then sistem menampilkan tabel dengan kolom: Jenis Mitra, Nama Mitra, Lingkup Mitra, Kriteria Mitra, Nomor Telepon, Email, Aksi  
  And sistem menampilkan 10 data per halaman (default)  
  And sistem menampilkan pagination "Menampilkan 1-10 dari total 69 data"  
  And sistem menampilkan tombol navigasi halaman

**Scenario F004-01.2 Negative \- Tidak ada data:**

Scenario: Menampilkan daftar mitra tanpa data  
  Given pengguna sudah login sebagai Administrator PT  
  And tidak terdapat data mitra di database  
  When pengguna mengakses halaman Daftar Mitra  
  Then sistem menampilkan tabel kosong  
  And sistem menampilkan pesan "Tidak ada data"

---

**AC F004-02: Sistem dapat mencari mitra berdasarkan kata kunci**

**Scenario F004-02.1 Positive \- Hasil ditemukan:**

Scenario: Mencari mitra dengan kata kunci yang cocok  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat mitra dengan nama "PT Foxtrot Jaya"  
  When pengguna mengetik "Foxtrot" di kolom pencarian  
  Then sistem menampilkan mitra yang mengandung kata "Foxtrot"  
  And hasil pencarian diupdate secara real-time

**Scenario F004-02.2 Negative \- Tidak ditemukan:**

Scenario: Mencari mitra dengan kata kunci yang tidak cocok  
  Given pengguna sudah login sebagai Administrator PT  
  When pengguna mengetik "XYZ123" di kolom pencarian  
  Then sistem menampilkan tabel kosong  
  And sistem menampilkan pesan "Tidak ada data yang cocok"

---

**AC F004-03: Sistem dapat memfilter mitra berdasarkan jenis, lingkup, dan kriteria**

**Scenario F004-03.1 Positive \- Filter jenis mitra:**

Scenario: Memfilter mitra berdasarkan jenis Perguruan Tinggi  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat mitra dengan berbagai jenis  
  When pengguna memilih filter "Jenis Mitra" \= "Perguruan Tinggi"  
  Then sistem hanya menampilkan mitra dengan jenis "Perguruan Tinggi"  
  And jumlah data di pagination diupdate sesuai hasil filter

**Scenario F004-03.2 Positive \- Filter lingkup mitra:**

Scenario: Memfilter mitra berdasarkan lingkup Nasional  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat mitra dengan berbagai lingkup  
  When pengguna memilih filter "Lingkup Mitra" \= "Nasional"  
  Then sistem hanya menampilkan mitra dengan lingkup "Nasional"

**Scenario F004-03.3 Positive \- Kombinasi filter:**

Scenario: Memfilter mitra dengan kombinasi filter  
  Given pengguna sudah login sebagai Administrator PT  
  When pengguna memilih filter Jenis Mitra \= "Non Perguruan Tinggi"  
  And pengguna memilih filter Kriteria Mitra \= "Badan Usaha Swasta"  
  Then sistem menampilkan mitra yang memenuhi kedua kriteria

---

**AC F004-04: Sistem dapat menambah mitra baru dengan form lengkap**

**Scenario F004-04.1 Positive \- Simpan berhasil:**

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

**Scenario F004-04.2 Negative \- Field mandatory kosong:**

Scenario: Mencoba menyimpan dengan field mandatory kosong  
  Given pengguna sudah login sebagai Administrator PT  
  And pengguna sudah di halaman Tambah Mitra  
  When pengguna tidak mengisi Nama Mitra  
  And pengguna klik tombol "Simpan"  
  Then sistem menampilkan pesan error pada field yang kosong  
  And data tidak tersimpan

**Scenario F004-04.3 Negative \- Nama mitra sudah ada:**

Scenario: Mencoba menyimpan dengan nama mitra yang sudah ada  
  Given pengguna sudah login sebagai Administrator PT  
  And sudah ada mitra dengan nama "PT SEVIMA"  
  When pengguna mengisi Nama Mitra \= "PT SEVIMA"  
  And pengguna klik tombol "Simpan"  
  Then sistem menampilkan pesan error "Nama mitra sudah terdaftar"  
  And data tidak tersimpan

---

**AC F004-05: Sistem dapat menambah multiple kontak mitra**

**Scenario F004-05.1 Positive \- Tambah kontak kedua:**

Scenario: Menambah kontak kedua untuk mitra  
  Given pengguna sudah login sebagai Administrator PT  
  And pengguna sudah di halaman Tambah Mitra  
  And sudah ada form Kontak 1  
  When pengguna klik tombol "+ Tambah Kontak"  
  Then sistem menampilkan form Kontak 2  
  And form memiliki tombol "Hapus" berwarna merah

**Scenario F004-05.2 Positive \- Hapus kontak tambahan:**

Scenario: Menghapus kontak tambahan  
  Given pengguna sudah login sebagai Administrator PT  
  And sudah ada Kontak 1 dan Kontak 2  
  When pengguna klik tombol "Hapus" pada Kontak 2  
  Then sistem menghapus form Kontak 2  
  And hanya tersisa Kontak 1

**Scenario F004-05.3 Negative \- Kontak mandatory tidak lengkap:**

Scenario: Mencoba menyimpan dengan kontak tidak lengkap  
  Given pengguna sudah login sebagai Administrator PT  
  And pengguna sudah mengisi informasi mitra  
  When pengguna tidak mengisi Nama Kontak pada Kontak 1  
  And pengguna klik tombol "Simpan"  
  Then sistem menampilkan pesan error "Nama Kontak wajib diisi"  
  And data tidak tersimpan

---

**AC F004-06: Sistem cascading dropdown untuk lokasi (Provinsi → Kota → Kecamatan)**

**Scenario F004-06.1 Positive \- Cascading dropdown:**

Scenario: Dropdown kota aktif setelah memilih provinsi  
  Given pengguna sudah login sebagai Administrator PT  
  And pengguna sudah di halaman Tambah Mitra  
  And dropdown Kota/Kabupaten dalam kondisi disabled  
  When pengguna memilih Provinsi \= "Jawa Timur"  
  Then dropdown Kota/Kabupaten menjadi enabled  
  And dropdown Kota/Kabupaten menampilkan daftar kota di Jawa Timur

**Scenario F004-06.2 Positive \- Reset cascading:**

Scenario: Reset kota dan kecamatan saat provinsi berubah  
  Given pengguna sudah login sebagai Administrator PT  
  And pengguna sudah memilih Provinsi \= "Jawa Timur"  
  And pengguna sudah memilih Kota \= "Surabaya"  
  When pengguna mengubah Provinsi menjadi "Jawa Tengah"  
  Then dropdown Kota/Kabupaten direset ke placeholder  
  And dropdown Kecamatan direset ke placeholder

---

**AC F004-07: Sistem menampilkan detail mitra lengkap dengan tabel kontak**

**Scenario F004-07.1 Positive \- Detail lengkap:**

Scenario: Melihat detail mitra  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat data mitra dengan ID tertentu  
  When pengguna klik tombol "Lihat" (icon mata) pada baris mitra  
  Then sistem menampilkan halaman Detail Mitra  
  And halaman memiliki sidebar: Detail Mitra, Daftar Kerjasama  
  And halaman menampilkan semua informasi mitra  
  And halaman menampilkan tabel kontak mitra  
  And halaman menampilkan tombol "Tambah Data Kerjasama" dan "Ubah Data"

---

**AC F004-08: Sistem menampilkan daftar kerjasama terkait mitra**

**Scenario F004-08.1 Positive \- Ada kerjasama:**

Scenario: Melihat daftar kerjasama mitra yang memiliki kerjasama  
  Given pengguna sudah login sebagai Administrator PT  
  And mitra memiliki 3 kerjasama terkait  
  When pengguna mengakses halaman Detail Mitra  
  And pengguna klik menu "Daftar Kerjasama" di sidebar  
  Then sistem menampilkan tabel daftar kerjasama  
  And tabel menampilkan 3 data kerjasama

**Scenario F004-08.2 Negative \- Tidak ada kerjasama:**

Scenario: Melihat daftar kerjasama mitra yang belum memiliki kerjasama  
  Given pengguna sudah login sebagai Administrator PT  
  And mitra belum memiliki kerjasama  
  When pengguna mengakses halaman Detail Mitra  
  Then sistem menampilkan section "Daftar Kerjasama"  
  And section menampilkan empty state "Belum ada data kerjasama"

---

**AC F004-09: Sistem dapat menghapus mitra dengan konfirmasi**

**Scenario F004-09.1 Positive \- Hapus berhasil:**

Scenario: Menghapus mitra yang tidak memiliki kerjasama  
  Given pengguna sudah login sebagai Administrator PT  
  And mitra tidak memiliki kerjasama terkait  
  When pengguna klik tombol "Hapus" pada baris mitra  
  Then sistem menampilkan modal konfirmasi  
  When pengguna klik tombol "Hapus" di modal  
  Then sistem menghapus data mitra  
  And sistem merefresh daftar mitra

**Scenario F004-09.2 Negative \- Mitra memiliki kerjasama:**

Scenario: Mencoba menghapus mitra yang memiliki kerjasama  
  Given pengguna sudah login sebagai Administrator PT  
  And mitra memiliki kerjasama terkait  
  When pengguna klik tombol "Hapus" pada baris mitra  
  Then sistem menampilkan modal error  
  And modal menampilkan pesan "Mitra tidak dapat dihapus karena masih memiliki kerjasama terkait"

---

#### **5\. Open Questions / Dependencies**

* Apakah nama mitra harus unique secara global atau boleh ada duplikat?  
* Apakah ada batasan maksimal jumlah kontak per mitra?  
* Apakah perlu fitur import data mitra dari file Excel?  
* Apakah perlu integrasi dengan database Perguruan Tinggi (PDDIKTI) untuk auto-complete?  
* Bagaimana handling jika mitra dihapus tapi masih ada kerjasama yang terkait?

---

## **EPIC 3 — Manajemen Kerjasama**

### **\[SIMKERMA\] \- Manajemen Kerjasama**

**Status:** Improvement

#### **1\. Narasi Bisnis**

**Latar Belakang:** Kerjasama adalah entitas utama dalam SIMKERMA. Administrator PT perlu dapat mengelola data kerjasama secara lengkap, mulai dari pencatatan dokumen kerjasama, informasi pihak-pihak yang terlibat, hingga penanggung jawab dari masing-masing pihak.

Berdasarkan kebutuhan operasional:

* Perlu mencatat informasi lengkap kerjasama (nomor dokumen, jenis, durasi, status)  
* Perlu mencatat pihak-pihak yang terlibat (Pihak 1 dan Pihak 2\)  
* Perlu mencatat penanggung jawab dari masing-masing pihak  
* Perlu dapat mengimpor data kerjasama secara bulk  
* Perlu dapat menghapus data kerjasama yang tidak diperlukan

**Hipotesis / Expected Outcome:**

* Administrator dapat mencatat kerjasama baru dalam waktu \< 5 menit  
* Data kerjasama tersimpan lengkap dan terstruktur  
* Pencarian dan filter data kerjasama menjadi mudah

**Dampak jika tidak dibuat:**

* Data kerjasama tidak terkelola dengan baik  
* Sulit melacak status dan durasi kerjasama  
* Tidak ada catatan penanggung jawab yang jelas

#### **2\. User Stories**

Sebagai **Administrator PT**, saya ingin **melihat daftar semua kerjasama dalam bentuk tabel**, agar **saya dapat melihat overview seluruh kerjasama yang ada**.

Sebagai **Administrator PT**, saya ingin **mencari kerjasama berdasarkan kata kunci**, agar **saya dapat menemukan kerjasama tertentu dengan cepat**.

Sebagai **Administrator PT**, saya ingin **memfilter kerjasama berdasarkan mitra, status, dan kedaluwarsa**, agar **saya dapat melihat subset data yang relevan**.

Sebagai **Administrator PT**, saya ingin **menambah data kerjasama baru**, agar **kerjasama baru dapat tercatat dalam sistem**.

Sebagai **Administrator PT**, saya ingin **mengimpor data kerjasama dari file Excel**, agar **saya dapat memasukkan data secara bulk**.

Sebagai **Administrator PT**, saya ingin **menghapus satu atau beberapa kerjasama sekaligus**, agar **data yang tidak diperlukan dapat dihapus**.

Sebagai **Administrator PT**, saya ingin **melihat detail lengkap kerjasama**, agar **saya dapat melihat semua informasi terkait kerjasama tersebut**.

Sebagai **Administrator PT**, saya ingin **mengubah data kerjasama yang sudah ada**, agar **data dapat diperbarui jika ada perubahan**.

Sebagai **Administrator PT**, saya ingin **menambah penanggung jawab lebih dari satu untuk setiap pihak**, agar **semua PIC tercatat**.

Sebagai **Administrator PT**, saya ingin **mengambil data penanggung jawab dari kontak mitra yang sudah ada**, agar **tidak perlu input ulang**.

#### **3\. Key Data Dictionary**

##### **3.1 Daftar Kerjasama (Tabel)**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Checkbox Select | selected | Boolean | Tidak | Untuk bulk delete |
| Unit Kerja | unit\_kerja\_nama | String | Ya | FK ke tabel unit\_kerja |
| Judul Kerjasama | judul\_kerjasama | String | Ya | Max 500 karakter |
| Mitra | mitra\_nama | String | Ya | FK ke tabel mitra |
| Jenis Dokumen | jenis\_dokumen\_nama | String | Ya | FK ke tabel jenis\_dokumen |
| Nomor Dokumen Kerjasama | nomor\_dokumen | String | Ya | Unique per institusi |
| Durasi Kerjasama | tanggal\_mulai, tanggal\_berakhir | Date | Ya | tanggal\_berakhir \> tanggal\_mulai |
| Status Kerjasama | status | Enum | Ya | Enum: 'Aktif', 'Draft', 'Kedaluwarsa', 'Perpanjangan', 'Tidak Aktif' |
| Aksi: Lihat Dokumen | \- | Button | \- | Muncul jika kerjasama memiliki dokumen lampiran |
| Aksi: Lihat | \- | Button | \- | Navigate ke detail |
| Aksi: Hapus | \- | Button | \- | Trigger modal konfirmasi |

##### **3.2 Filter & Search**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Search Input | search\_query | String | Tidak | Cari di: judul, nomor\_dokumen, mitra\_nama |
| Filter Mitra | filter\_mitra\_id | Integer | Tidak | FK ke tabel mitra |
| Filter Status | filter\_status | Enum | Tidak | Enum status kerjasama |
| Filter Kedaluwarsa | filter\_kedaluwarsa\_days | Integer | Tidak | 30, 60, 90 hari |

##### **3.3 Form Tambah/Edit Kerjasama \- Informasi Kerjasama**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Nomor Dokumen Kerjasama | nomor\_dokumen | String | Ya | Max 100 karakter, unique |
| Nomor Dokumen Mitra | nomor\_dokumen\_mitra | String | Tidak | Max 100 karakter |
| Jenis Dokumen | jenis\_dokumen\_id | Integer | Ya | FK ke tabel jenis\_dokumen |
| Unit Kerja | unit\_kerja\_id | Integer | Ya | FK ke tabel unit\_kerja |
| Mitra | mitra\_id | Integer | Ya | FK ke tabel mitra |
| Judul Kerjasama | judul\_kerjasama | String | Ya | Max 500 karakter |
| Deskripsi Kerjasama | deskripsi | Text | Ya | Max 5000 karakter |
| Sumber Dana | sumber\_dana | String | Tidak | Enum: 'Bantuan Swasta', 'Dana Pemerintah', 'Dana Mandiri' |
| Anggaran | anggaran | Decimal | Tidak | \>= 0 |
| Tanggal Awal Berlaku | tanggal\_mulai | Date | Ya | Format: DD/MM/YYYY |
| Tanggal Akhir Berlaku | tanggal\_berakhir | Date | Ya | \> tanggal\_mulai |
| Status Kerjasama | status | Enum | Ya | Enum: 'Aktif', 'Draft', 'Kedaluwarsa', 'Perpanjangan', 'Tidak Aktif' |
| Hasil Pelaksanaan | hasil\_pelaksanaan | Text | Tidak | Max 5000 karakter |

##### **3.4 Form Tambah/Edit Kerjasama \- Pihak ke 1**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Pihak ke 1 dari | pihak1\_tipe | Enum | Ya | Enum: 'Unit', 'Mitra' |
| Pihak Penanggung Jawab | pihak1\_pj\_id | Integer | Ya | FK ke unit\_kerja atau mitra tergantung tipe |
| Alamat | pihak1\_alamat | Text | Tidak | Max 500 karakter |

##### **3.5 Form Tambah/Edit Kerjasama \- Penanggung Jawab**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Nama | pj\_nama | String | Ya | Max 200 karakter |
| Nomor Induk Pegawai | pj\_nip | String | Tidak | Max 50 karakter |
| Jabatan | pj\_jabatan | String | Tidak | Max 100 karakter |
| Email | pj\_email | String | Tidak | Format email valid |
| Nomor Telepon | pj\_telepon | String | Tidak | Max 20 karakter |

##### **3.6 Dokumen Kerjasama (Lampiran)**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| File Dokumen | dokumen\_file | File | Tidak | Format: PDF, DOC, DOCX, XLS, XLSX. Max 10MB per file |
| Nama File | dokumen\_nama | String | Ya (auto) | Nama file asli yang diupload |
| Ukuran File | dokumen\_size | Integer | Ya (auto) | Ukuran file dalam bytes |
| Tipe File | dokumen\_type | String | Ya (auto) | Extension file (pdf, doc, docx, xls, xlsx) |

**Catatan:** Jika kerjasama memiliki dokumen lampiran, maka di Daftar Kerjasama akan muncul tombol "Lihat Dokumen" (icon file) di kolom Aksi.

#### **4\. Acceptance Criteria & Gherkin Scenarios**

##### **Fitur: Manajemen Kerjasama**

---

**AC F002-01: Sistem menampilkan daftar kerjasama dalam bentuk tabel dengan pagination**

**Scenario F002-01.1 Positive \- Data tersedia:**

Scenario: Menampilkan daftar kerjasama dengan data  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat 41 data kerjasama di database  
  When pengguna mengakses halaman Daftar Kerjasama  
  Then sistem menampilkan tabel dengan kolom: Unit Kerja, Judul, Mitra, Jenis Dokumen, Nomor Dokumen, Durasi, Status, Aksi  
  And sistem menampilkan 10 data per halaman (default)  
  And sistem menampilkan pagination "Menampilkan 1-10 dari total 41 data"  
  And sistem menampilkan tombol navigasi halaman

**Scenario F002-01.2 Negative \- Tidak ada data:**

Scenario: Menampilkan daftar kerjasama tanpa data  
  Given pengguna sudah login sebagai Administrator PT  
  And tidak terdapat data kerjasama di database  
  When pengguna mengakses halaman Daftar Kerjasama  
  Then sistem menampilkan tabel kosong  
  And sistem menampilkan pesan "Tidak ada data"

---

**AC F002-02: Sistem dapat mencari kerjasama berdasarkan kata kunci**

**Scenario F002-02.1 Positive \- Hasil ditemukan:**

Scenario: Mencari kerjasama dengan kata kunci yang cocok  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat kerjasama dengan judul "Magang Bersertifikat"  
  When pengguna mengetik "Magang" di kolom pencarian  
  Then sistem menampilkan kerjasama yang mengandung kata "Magang"  
  And hasil pencarian diupdate secara real-time

**Scenario F002-02.2 Negative \- Tidak ditemukan:**

Scenario: Mencari kerjasama dengan kata kunci yang tidak cocok  
  Given pengguna sudah login sebagai Administrator PT  
  When pengguna mengetik "XYZ123" di kolom pencarian  
  Then sistem menampilkan tabel kosong  
  And sistem menampilkan pesan "Tidak ada data yang cocok"

---

**AC F002-03: Sistem dapat memfilter kerjasama berdasarkan mitra, status, dan kedaluwarsa**

**Scenario F002-03.1 Positive \- Filter status:**

Scenario: Memfilter kerjasama berdasarkan status Aktif  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat kerjasama dengan berbagai status  
  When pengguna memilih filter "Status Kerjasama" \= "Aktif"  
  Then sistem hanya menampilkan kerjasama dengan status "Aktif"  
  And jumlah data di pagination diupdate sesuai hasil filter

**Scenario F002-03.2 Positive \- Kombinasi filter:**

Scenario: Memfilter kerjasama dengan kombinasi filter  
  Given pengguna sudah login sebagai Administrator PT  
  When pengguna memilih filter Mitra \= "PT SEVIMA"  
  And pengguna memilih filter Status \= "Aktif"  
  Then sistem menampilkan kerjasama yang memenuhi kedua kriteria

---

**AC F002-04: Sistem dapat menghapus kerjasama dengan konfirmasi**

**Scenario F002-04.1 Positive \- Hapus dengan centang:**

Scenario: Menghapus kerjasama yang sudah dicentang  
  Given pengguna sudah login sebagai Administrator PT  
  And pengguna sudah mencentang 1 atau lebih kerjasama  
  When pengguna klik tombol "Hapus" (icon trash merah)  
  Then sistem menampilkan modal konfirmasi "Hapus Kerjasama"  
  And modal menampilkan pesan "Apakah Anda yakin ingin menghapus data Kerjasama? Karena data yang telah dihapus tidak dapat dikembalikan lagi."  
  When pengguna klik tombol "Hapus"  
  Then sistem menghapus kerjasama yang dipilih  
  And sistem merefresh daftar kerjasama

**Scenario F002-04.2 Negative \- Hapus tanpa centang:**

Scenario: Mencoba menghapus tanpa mencentang kerjasama  
  Given pengguna sudah login sebagai Administrator PT  
  And tidak ada kerjasama yang dicentang  
  When pengguna klik tombol "Hapus" (icon trash merah)  
  Then sistem menampilkan modal "Pilih Kerjasama Terlebih Dahulu"  
  And modal menampilkan pesan "Silakan centang kerjasama yang ingin dihapus terlebih dahulu."

---

**AC F002-05: Sistem dapat mengimpor data kerjasama dari file**

**Scenario F002-05.1 Positive \- Import berhasil:**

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

**Scenario F002-05.2 Negative \- File tidak valid:**

Scenario: Mengimpor file dengan format tidak valid  
  Given pengguna sudah login sebagai Administrator PT  
  And pengguna sudah membuka modal Import  
  When pengguna memilih file dengan format tidak valid (bukan .xlsx/.xls/.csv)  
  And pengguna klik tombol "Import"  
  Then sistem menampilkan pesan error "Format file tidak valid"

---

**AC F002-06: Sistem dapat menambah kerjasama baru dengan form lengkap**

**Scenario F002-06.1 Positive \- Simpan berhasil:**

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

**Scenario F002-06.2 Negative \- Field mandatory kosong:**

Scenario: Mencoba menyimpan dengan field mandatory kosong  
  Given pengguna sudah login sebagai Administrator PT  
  And pengguna sudah di halaman Tambah Kerjasama  
  When pengguna tidak mengisi Nomor Dokumen Kerjasama  
  And pengguna klik tombol "Simpan"  
  Then sistem menampilkan pesan error pada field yang kosong  
  And data tidak tersimpan

---

**AC F002-07: Sistem dapat menambah multiple penanggung jawab**

**Scenario F002-07.1 Positive \- Tambah PJ kedua:**

Scenario: Menambah penanggung jawab kedua untuk Pihak ke 1  
  Given pengguna sudah login sebagai Administrator PT  
  And pengguna sudah di halaman Tambah Kerjasama  
  And sudah ada form Penanggung Jawab 1  
  When pengguna klik tombol "+ Tambah Penanggung Jawab Pihak ke 1"  
  Then sistem menampilkan form Penanggung Jawab 2  
  And form memiliki tombol "Hapus" berwarna merah

**Scenario F002-07.2 Positive \- Hapus PJ tambahan:**

Scenario: Menghapus penanggung jawab tambahan  
  Given pengguna sudah login sebagai Administrator PT  
  And sudah ada Penanggung Jawab 1 dan Penanggung Jawab 2  
  When pengguna klik tombol "Hapus" pada Penanggung Jawab 2  
  Then sistem menghapus form Penanggung Jawab 2  
  And hanya tersisa Penanggung Jawab 1

---

**AC F002-08: Sistem dapat mengambil data dari kontak mitra**

**Scenario F002-08.1 Positive \- Kontak tersedia:**

Scenario: Mengambil data penanggung jawab dari kontak mitra  
  Given pengguna sudah login sebagai Administrator PT  
  And mitra yang dipilih memiliki data kontak  
  When pengguna klik tombol "Ambil Dari Kontak"  
  Then sistem menampilkan modal "Pilih Penanggung Jawab Dari Kontak Mitra"  
  And modal menampilkan daftar kontak mitra  
  When pengguna memilih salah satu kontak  
  Then sistem mengisi form penanggung jawab dengan data kontak tersebut

**Scenario F002-08.2 Negative \- Tidak ada kontak:**

Scenario: Mengambil kontak ketika tidak ada data  
  Given pengguna sudah login sebagai Administrator PT  
  And mitra yang dipilih tidak memiliki data kontak  
  When pengguna klik tombol "Ambil Dari Kontak"  
  Then sistem menampilkan modal dengan pesan "Tidak ada kontak tersedia"

---

**AC F002-09: Sistem menampilkan detail kerjasama lengkap**

**Scenario F002-09.1 Positive \- Detail lengkap:**

Scenario: Melihat detail kerjasama  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat data kerjasama dengan ID tertentu  
  When pengguna klik tombol "Lihat" (icon mata) pada baris kerjasama  
  Then sistem menampilkan halaman Detail Kerjasama  
  And halaman memiliki sidebar: Detail Kerjasama, Daftar Kegiatan  
  And halaman menampilkan semua informasi kerjasama  
  And halaman menampilkan informasi Pihak ke 1 dan Pihak ke 2  
  And halaman menampilkan tombol "Tambah Data Kegiatan" dan "Ubah Data"

---

#### **5\. Open Questions / Dependencies**

* Apakah nomor dokumen kerjasama harus unique secara global atau per institusi?  
* Apakah ada batasan maksimal jumlah penanggung jawab per pihak?  
* Apakah perlu fitur duplikasi kerjasama untuk mempercepat input data serupa?  
* Apakah perlu audit trail untuk perubahan data kerjasama?  
* Bagaimana handling jika mitra dihapus tapi masih ada kerjasama yang terkait?

---

## **EPIC 4 — Manajemen Kegiatan**

### **\[SIMKERMA\] \- Manajemen Kegiatan**

**Status:** Improvement

#### **1\. Narasi Bisnis**

**Latar Belakang:** Setiap kerjasama dapat memiliki satu atau lebih kegiatan yang merupakan implementasi nyata dari kerjasama tersebut. Administrator PT perlu dapat mencatat dan memantau kegiatan-kegiatan yang dilakukan dalam rangka kerjasama, termasuk bentuk kegiatan, sasaran kinerja, dan hasil pelaksanaan.

Berdasarkan kebutuhan operasional:

* Perlu mencatat kegiatan yang terkait dengan kerjasama tertentu (induk kerjasama)  
* Perlu mengkategorikan kegiatan berdasarkan bentuk kegiatan (Pendidikan, Penelitian, Pengabdian)  
* Perlu mencatat sasaran kinerja dan indikator sasaran untuk pelaporan  
* Perlu mencatat penanggung jawab kegiatan dari kedua pihak  
* Perlu dapat mengambil data penanggung jawab dari data kerjasama induk

**Hipotesis / Expected Outcome:**

* Administrator dapat mencatat kegiatan baru dalam waktu \< 3 menit  
* Data kegiatan terhubung dengan kerjasama induk  
* Pelaporan kegiatan dapat dilakukan dengan mudah

**Dampak jika tidak dibuat:**

* Tidak ada catatan implementasi kerjasama  
* Sulit mengukur realisasi kerjasama  
* Pelaporan ke pimpinan tidak lengkap

#### **2\. User Stories**

Sebagai **Administrator PT**, saya ingin **melihat daftar semua kegiatan dalam bentuk tabel**, agar **saya dapat melihat overview seluruh kegiatan yang ada**.

Sebagai **Administrator PT**, saya ingin **memfilter kegiatan berdasarkan mitra, induk kerjasama, dan unit kerja**, agar **saya dapat melihat subset data yang relevan**.

Sebagai **Administrator PT**, saya ingin **menambah data kegiatan baru yang terkait dengan kerjasama tertentu**, agar **implementasi kerjasama tercatat**.

Sebagai **Administrator PT**, saya ingin **memilih bentuk kegiatan dari daftar yang sudah ditentukan**, agar **kategorisasi kegiatan konsisten**.

Sebagai **Administrator PT**, saya ingin **memilih sasaran kinerja dan indikator sasaran**, agar **kegiatan dapat diukur pencapaiannya**.

Sebagai **Administrator PT**, saya ingin **mengambil data penanggung jawab dari kerjasama induk**, agar **tidak perlu input ulang data yang sama**.

Sebagai **Administrator PT**, saya ingin **melihat detail lengkap kegiatan**, agar **saya dapat melihat semua informasi terkait kegiatan tersebut**.

Sebagai **Administrator PT**, saya ingin **mencetak laporan kegiatan**, agar **dapat digunakan untuk dokumentasi dan pelaporan**.

Sebagai **Administrator PT**, saya ingin **mengupload dokumen kegiatan**, agar **bukti pelaksanaan tersimpan dalam sistem**.

#### **3\. Key Data Dictionary**

##### **3.1 Daftar Kegiatan (Tabel)**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Checkbox Select | selected | Boolean | Tidak | Untuk bulk delete |
| Unit Kerja Pengusul | unit\_kerja\_nama | String | Ya | FK ke tabel unit\_kerja |
| Judul Kegiatan | judul\_kegiatan | String | Ya | Max 500 karakter |
| Mitra | mitra\_nama | String | Ya | Dari kerjasama induk |
| Induk Kerjasama | kerjasama\_judul | String | Ya | FK ke tabel kerjasama |
| Durasi Kegiatan | tanggal\_mulai, tanggal\_selesai | Date | Ya | Dalam rentang durasi kerjasama |
| Nilai Kontrak (Rp) | nilai\_kontrak | Decimal | Tidak | \>= 0 |
| Aksi: Lihat | \- | Button | \- | Navigate ke detail |
| Aksi: Hapus | \- | Button | \- | Trigger modal konfirmasi |

##### **3.2 Filter Kegiatan**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Search Input | search\_query | String | Tidak | Cari di: judul\_kegiatan |
| Filter Mitra | filter\_mitra\_id | Integer | Tidak | FK ke tabel mitra |
| Filter Induk Kerjasama | filter\_kerjasama\_id | Integer | Tidak | FK ke tabel kerjasama |
| Filter Unit Kerja | filter\_unit\_kerja\_id | Integer | Tidak | FK ke tabel unit\_kerja |

##### **3.3 Form Tambah/Edit Kegiatan \- Informasi Kegiatan**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Induk Kerjasama | kerjasama\_id | Integer | Ya | FK ke tabel kerjasama, auto-populate mitra |
| Nomor Dokumen Kegiatan | nomor\_dokumen | String | Tidak | Max 100 karakter |
| Nomor Dokumen Mitra | nomor\_dokumen\_mitra | String | Tidak | Max 100 karakter |
| Unit Kerja Pengusul | unit\_kerja\_id | Integer | Ya | FK ke tabel unit\_kerja |
| Judul Kegiatan | judul\_kegiatan | String | Ya | Max 500 karakter |
| Mitra | mitra\_nama | String | Ya | Readonly, dari kerjasama induk |
| Bentuk Kegiatan | bentuk\_kegiatan\_id | Integer | Ya | FK ke tabel bentuk\_kegiatan |
| Sasaran Kinerja | sasaran\_kinerja\_id | Integer | Tidak | FK ke tabel sasaran\_kinerja |
| Indikator Sasaran | indikator\_sasaran\_id | Integer | Tidak | FK ke tabel indikator\_sasaran |
| Tanggal Awal Kegiatan | tanggal\_mulai | Date | Ya | \>= tanggal\_mulai kerjasama |
| Tanggal Akhir Kegiatan | tanggal\_selesai | Date | Ya | \> tanggal\_mulai AND \<= tanggal\_berakhir kerjasama |
| Ruang Lingkup | ruang\_lingkup | Text | Tidak | Max 2000 karakter |
| Hasil Pelaksanaan | hasil\_pelaksanaan | Text | Tidak | Max 5000 karakter |
| Nilai Kontrak (Rp) | nilai\_kontrak | Decimal | Tidak | \>= 0 |
| Tautan Dokumentasi | tautan\_dokumentasi | String | Tidak | Valid URL format |
| Dokumen | dokumen\_file | File | Tidak | PDF, DOC, DOCX, max 5MB |

##### **3.4 Bentuk Kegiatan (Dropdown Options)**

| Kategori | Bentuk Kegiatan |
| ----- | ----- |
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
| Penelitian | Penelitian Bersama \- Artikel/Jurnal Ilmiah |
| Penelitian | Penelitian Bersama \- Paten |
| Penelitian | Penelitian Bersama \- Prototipe |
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

##### **3.5 Sasaran Kinerja (Dropdown Options)**

| Sasaran Kinerja |
| ----- |
| Meningkatkan kualitas mahasiswa |
| Meningkatnya inovasi perguruan tinggi dalam rangka meningkatkan mutu pendidikan |
| Meningkatnya kualitas dosen pendidikan tinggi |
| Meningkatnya kualitas kurikulum dan pembelajaran |
| Meningkatnya kualitas lulusan pendidikan tinggi |
| Meningkatnya program studi yang berkualitas |

#### **4\. Acceptance Criteria & Gherkin Scenarios**

##### **Fitur: Manajemen Kegiatan**

---

**AC F003-01: Sistem menampilkan daftar kegiatan dalam bentuk tabel dengan pagination**

**Scenario F003-01.1 Positive \- Data tersedia:**

Scenario: Menampilkan daftar kegiatan dengan data  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat 15 data kegiatan di database  
  When pengguna mengakses halaman Daftar Kegiatan  
  Then sistem menampilkan tabel dengan kolom: Unit Kerja Pengusul, Judul Kegiatan, Mitra, Induk Kerjasama, Durasi Kegiatan, Nilai Kontrak, Aksi  
  And sistem menampilkan 10 data per halaman (default)  
  And sistem menampilkan pagination

**Scenario F003-01.2 Negative \- Tidak ada data:**

Scenario: Menampilkan daftar kegiatan tanpa data  
  Given pengguna sudah login sebagai Administrator PT  
  And tidak terdapat data kegiatan di database  
  When pengguna mengakses halaman Daftar Kegiatan  
  Then sistem menampilkan tabel kosong dengan pesan "Tidak ada data"

---

**AC F003-02: Sistem dapat memfilter kegiatan berdasarkan mitra, induk kerjasama, dan unit kerja**

**Scenario F003-02.1 Positive \- Filter induk kerjasama:**

Scenario: Memfilter kegiatan berdasarkan induk kerjasama  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat kegiatan dari berbagai kerjasama  
  When pengguna memilih filter "Induk Kerjasama" \= "Testing SIMKERMA Foxtrot"  
  Then sistem hanya menampilkan kegiatan yang terkait dengan kerjasama tersebut

---

**AC F003-03: Sistem auto-populate mitra saat memilih induk kerjasama**

**Scenario F003-03.1 Positive \- Mitra terisi otomatis:**

Scenario: Mitra terisi otomatis saat memilih induk kerjasama  
  Given pengguna sudah login sebagai Administrator PT  
  And pengguna sudah di halaman Tambah Kegiatan  
  When pengguna memilih Induk Kerjasama "Testing SIMKERMA Foxtrot"  
  Then field Mitra otomatis terisi dengan "LINCOLN UNIVERSITY COLLEGE (LUC)"  
  And field Mitra dalam kondisi readonly

---

**AC F003-04: Sistem validasi tanggal kegiatan terhadap tanggal kerjasama**

**Scenario F003-04.1 Negative \- Tanggal awal kurang dari kerjasama:**

Scenario: Validasi tanggal awal kegiatan kurang dari tanggal kerjasama  
  Given pengguna sudah login sebagai Administrator PT  
  And kerjasama induk memiliki tanggal awal "18 Mei 2026"  
  When pengguna mengisi Tanggal Awal Kegiatan "17 Mei 2026"  
  Then sistem menampilkan error "Tanggal Awal Kegiatan tidak boleh kurang dari Tanggal Awal Berlaku Kerjasama"  
  And field Tanggal Awal Kegiatan diberi border merah

**Scenario F003-04.2 Negative \- Tanggal akhir kurang dari tanggal awal:**

Scenario: Validasi tanggal akhir kegiatan kurang dari tanggal awal  
  Given pengguna sudah login sebagai Administrator PT  
  And pengguna sudah mengisi Tanggal Awal Kegiatan "17 Mei 2026"  
  When pengguna mengisi Tanggal Akhir Kegiatan "16 Mei 2026"  
  Then sistem menampilkan error "Tanggal Akhir Kegiatan harus berisi tanggal setelah atau sama dengan Tanggal Awal Kegiatan."  
  And field Tanggal Akhir Kegiatan diberi border merah

---

**AC F003-05: Sistem dapat mengambil data penanggung jawab dari kerjasama**

**Scenario F003-05.1 Positive \- Data PJ tersedia:**

Scenario: Mengambil data penanggung jawab dari kerjasama  
  Given pengguna sudah login sebagai Administrator PT  
  And kerjasama induk memiliki data penanggung jawab  
  When pengguna klik tombol "Ambil Dari Kerjasama"  
  Then sistem menampilkan modal "Pilih Penanggung Jawab Dari Kerjasama"  
  And modal menampilkan daftar penanggung jawab dari kerjasama  
  When pengguna memilih salah satu penanggung jawab  
  Then sistem mengisi form penanggung jawab dengan data tersebut

**Scenario F003-05.2 Negative \- Tidak ada data PJ:**

Scenario: Mengambil PJ ketika tidak ada data di kerjasama  
  Given pengguna sudah login sebagai Administrator PT  
  And kerjasama induk tidak memiliki data penanggung jawab  
  When pengguna klik tombol "Ambil Dari Kerjasama"  
  Then sistem menampilkan modal dengan pesan "Tidak ada penanggung jawab tersedia"

---

**AC F003-06: Sistem dapat menyimpan kegiatan dengan data lengkap**

**Scenario F003-06.1 Positive \- Simpan berhasil:**

Scenario: Menyimpan kegiatan baru dengan data lengkap  
  Given pengguna sudah login sebagai Administrator PT  
  And pengguna sudah di halaman Tambah Kegiatan  
  When pengguna mengisi semua field mandatory  
  And pengguna klik tombol "Simpan"  
  Then sistem menyimpan data kegiatan  
  And sistem redirect ke halaman Detail Kegiatan  
  And sistem menampilkan alert "Berhasil menambahkan data Kegiatan"

---

**AC F003-07: Sistem menampilkan detail kegiatan dengan tombol cetak laporan**

**Scenario F003-07.1 Positive \- Detail lengkap:**

Scenario: Melihat detail kegiatan  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat data kegiatan dengan ID tertentu  
  When pengguna klik tombol "Lihat" pada baris kegiatan  
  Then sistem menampilkan halaman Detail Kegiatan  
  And halaman menampilkan semua informasi kegiatan  
  And halaman menampilkan tombol "Cetak Laporan" dan "Ubah Data"

---

**AC F003-08: Sistem dapat upload dokumen kegiatan**

**Scenario F003-08.1 Positive \- Upload berhasil:**

Scenario: Upload dokumen kegiatan  
  Given pengguna sudah login sebagai Administrator PT  
  And pengguna sudah di halaman Tambah Kegiatan  
  When pengguna klik area upload dokumen  
  And pengguna memilih file PDF dengan ukuran \< 5MB  
  Then sistem menampilkan nama file yang dipilih  
  And file siap untuk disimpan bersama data kegiatan

**Scenario F003-08.2 Negative \- File terlalu besar:**

Scenario: Upload dokumen dengan ukuran melebihi batas  
  Given pengguna sudah login sebagai Administrator PT  
  When pengguna memilih file dengan ukuran \> 5MB  
  Then sistem menampilkan error "Ukuran file melebihi batas maksimal 5MB"

---

#### **5\. Open Questions / Dependencies**

* Apakah satu kegiatan bisa terkait dengan lebih dari satu kerjasama?  
* Apakah perlu fitur duplikasi kegiatan?  
* Bagaimana format laporan kegiatan yang dicetak?  
* Apakah perlu approval workflow untuk kegiatan?  
* Apakah ada batasan jumlah dokumen yang bisa diupload per kegiatan?

---

## **EPIC 5 — Compliance Regulasi Kerjasama**

### **\[SIMKERMA\] \- Compliance Regulasi Kerjasama PT**

**Status:** Improvement

#### **1\. Narasi Bisnis**

**Latar Belakang:** Berdasarkan Permendikbud No. 14 Tahun 2014 dan Kepmendikti No. 358/M/KEP/2025, perguruan tinggi wajib memenuhi standar kepatuhan regulasi dalam pengelolaan kerjasama. Saat ini SIMKERMA belum mengakomodir:

* 8 elemen wajib perjanjian (Pasal 47\)  
* Kategorisasi jenis kerjasama Akademik vs Non-Akademik (Pasal 4\)  
* Sub-bentuk kerjasama sesuai regulasi (Pasal 7 & 23\)  
* Pencatatan luaran kerjasama untuk IKU 5  
* Tagging SDGs untuk IKU 7

**Hipotesis / Expected Outcome:**

* PT dapat memastikan setiap perjanjian memenuhi 8 elemen wajib  
* Data kerjasama dapat dikategorisasi untuk pelaporan BAN-PT dan Dikti  
* Luaran kerjasama tercatat untuk pelaporan IKU 5  
* Kontribusi SDGs tercatat untuk pelaporan IKU 7

**Dampak jika tidak dibuat:**

* Risiko ketidakpatuhan regulasi  
* Kesulitan dalam pelaporan IKU ke Kemdikbud  
* Data tidak siap untuk akreditasi BAN-PT

#### **2\. Sub-Fitur**

| ID | Nama Sub-Fitur | Regulasi | Lokasi |
| ----- | ----- | ----- | ----- |
| F-007.1 | Checklist 8 Elemen Wajib Perjanjian | Permendikbud 14/2014 Ps. 47 | Form Kerjasama |
| F-007.2 | Kategorisasi Jenis Kerjasama & Jenis Mitra | Permendikbud 14/2014 Ps. 4 | Form Kerjasama |
| F-007.3 | Sub-Bentuk Kerjasama Multi-Select | Permendikbud 14/2014 Ps. 7 & 23 | Form Kerjasama |
| F-007.4 | Pencatatan Luaran Kerjasama (IKU 5\) | Kepmendikti 358/2025 | Detail Kerjasama |
| F-007.5 | Tagging SDGs (IKU 7\) | Kepmendikti 358/2025 | Form Kegiatan |
| F-007.6 | Penanda Bentuk Kerjasama Linkable LITABMAS | Panduan Litabmas 2026 (Penelitian & Pengabdian) | Form Kerjasama (Bentuk) \+ Sync LITABMAS |

---

#### **F-007.1: Checklist 8 Elemen Wajib Perjanjian**

##### **User Stories**

Sebagai **Administrator PT**, saya ingin **melihat checklist 8 elemen wajib perjanjian**, agar **saya dapat memastikan dokumen kerjasama memenuhi Pasal 47 Permendikbud 14/2014**.

Sebagai **Administrator PT**, saya ingin **4 elemen otomatis tercentang** (waktu, identitas, ruang lingkup, jangka waktu), agar **saya tahu data tersebut sudah ada di sistem**.

Sebagai **Administrator PT**, saya ingin **mengkonfirmasi 4 elemen manual** (hak kewajiban, force majeur, sengketa, sanksi), agar **saya dapat memastikan klausul tersebut ada di dokumen**.

##### **Key Data Dictionary**

| Field | Variable | Type | Mandatory | Validation |
| ----- | ----- | ----- | ----- | ----- |
| Elemen a-e (auto) | elemen\_auto | Boolean\[\] | Ya | Checked & disabled |
| Elemen d,f,g,h (manual) | elemen\_manual | Boolean\[\] | Tidak | User dapat centang |
| Ringkasan Klausul | elemen\_ringkasan | Text\[\] | Tidak | Max 500 karakter per elemen |
| Progress Counter | elemen\_count | Integer | Ya | 0-8, real-time update |

##### **Acceptance Criteria**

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

---

#### **F-007.2: Kategorisasi Jenis Kerjasama & Jenis Mitra**

##### **User Stories**

Sebagai **Administrator PT**, saya ingin **memilih jenis kerjasama (Akademik/Non-Akademik)**, agar **data dapat dikategorisasi sesuai Pasal 4 Permendikbud 14/2014**.

Sebagai **Administrator PT**, saya ingin **memilih jenis mitra** (Antar-PT, Industri, Pemerintah, Lembaga, Internasional), agar **sistem dapat mengekstrak denominator IKU 5 secara otomatis**.

##### **Key Data Dictionary**

| Field | Variable | Type | Mandatory | Validation |
| ----- | ----- | ----- | ----- | ----- |
| Jenis Kerjasama | jenis\_kerjasama | Enum | Ya | 'akademik', 'non-akademik' |
| Jenis Mitra | jenis\_mitra | Enum | Ya | 'antar-pt', 'industri', 'pemerintah', 'lembaga', 'internasional' |
| Penjelasan Kontekstual | \- | Text | \- | Berubah sesuai pilihan jenis |

##### **Acceptance Criteria**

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

---

#### **F-007.3: Sub-Bentuk Kerjasama Multi-Select**

##### **User Stories**

Sebagai **Administrator PT**, saya ingin **memilih satu atau lebih bentuk kerjasama**, agar **data dapat dilaporkan per jenis untuk BAN-PT dan IKU**.

Sebagai **Administrator PT**, saya ingin **melihat opsi bentuk yang berbeda** berdasarkan jenis kerjasama (Akademik: 14 opsi, Non-Akademik: 9 opsi).

##### **Key Data Dictionary**

| Field | Variable | Type | Mandatory | Validation |
| ----- | ----- | ----- | ----- | ----- |
| Bentuk Akademik | bentuk\_akademik | Integer\[\] | Kondisional | Min 1 jika jenis=akademik |
| Bentuk Non-Akademik | bentuk\_non\_akademik | Integer\[\] | Kondisional | Min 1 jika jenis=non-akademik |
| Bentuk Lain (teks) | bentuk\_lain\_text | String | Kondisional | Wajib jika "Bentuk lain" dipilih |
| Counter | bentuk\_count | Integer | Ya | Real-time update |

##### **Acceptance Criteria**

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

---

#### **F-007.4: Pencatatan Luaran Kerjasama (IKU 5\)**

##### **User Stories**

Sebagai **Administrator PT**, saya ingin **mencatat luaran hasil kerjasama**, agar **data dapat dilaporkan sebagai IKU 5 sesuai Kepmendikti 358/2025**.

Sebagai **Administrator PT**, saya ingin **melihat ringkasan luaran** (total, terealisasi, terhitung IKU 5), agar **saya dapat memantau progress**.

##### **Key Data Dictionary**

| Field | Variable | Type | Mandatory | Validation |
| ----- | ----- | ----- | ----- | ----- |
| Tipe Luaran | luaran\_tipe | Enum | Ya | 'jurnal', 'buku', 'studi-kasus', 'produk', 'invensi', 'seni' |
| Judul | luaran\_judul | String | Ya | Max 500 karakter |
| Status | luaran\_status | Enum | Ya | 'direncanakan', 'proses', 'terealisasi' |
| Tahun | luaran\_tahun | Integer | Ya | 2000-2100 |
| Indeksasi (jurnal) | luaran\_indeksasi | Enum | Tidak | 'scopus', 'wos', 'sinta', 'lainnya' |
| DOI (jurnal) | luaran\_doi | String | Tidak | Format DOI valid |
| Status HKI (produk) | luaran\_hki\_status | Enum | Tidak | 'tidak-ada', 'didaftarkan', 'granted' |
| Nomor HKI | luaran\_hki\_nomor | String | Tidak | Max 50 karakter |

##### **Acceptance Criteria**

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

---

#### **F-007.5: Tagging SDGs (IKU 7\)**

##### **User Stories**

Sebagai **Administrator PT**, saya ingin **memilih SDGs yang relevan dengan kegiatan**, agar **kontribusi PT terhadap SDGs dapat dilaporkan sebagai IKU 7**.

Sebagai **Administrator PT**, saya ingin **SDG 17 otomatis terpilih** untuk semua kegiatan kerjasama, karena **kerjasama adalah bentuk kemitraan (SDG 17\)**.

##### **Key Data Dictionary**

| Field | Variable | Type | Mandatory | Validation |
| ----- | ----- | ----- | ----- | ----- |
| SDGs | sdg\_ids | Integer\[\] | Ya | Min 1 (SDG 17 auto) |
| SDG 17 | sdg\_17 | Boolean | Ya | Always true, disabled |
| Counter | sdg\_count | Integer | Ya | Real-time update |

##### **Acceptance Criteria**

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

---

#### **F-007.6: Penanda Bentuk Kerjasama Linkable LITABMAS**

##### **Narasi Bisnis**

Sumbu klasifikasi **Akademik / Non-Akademik** (Permendikbud 14/2014) berbeda dan bersifat ortogonal terhadap pembagian di **Panduan Litabmas 2026** (Penelitian & Pengabdian kepada Masyarakat). Karena itu, kelayakan sebuah kerjasama untuk disinkronkan dari LITABMAS **tidak** ditentukan oleh toggle Akademik/Non-Akademik, melainkan oleh **substansi Bentuk Kerjasama** yang dipilih — apakah berkaitan langsung dengan penelitian/pengabdian. Bentuk seperti "Penelitian dan pengembangan" justru berada di daftar Non-Akademik, sehingga membatasi sync hanya pada kerjasama Akademik akan menghilangkan kandidat yang paling relevan (mis. Penelitian Terapan yang wajib bermitra industri).

Sub-fitur ini menandai bentuk-bentuk kerjasama tertentu sebagai **linkable ke LITABMAS** menggunakan flag per-opsi `data-litabmas="true"` (mengikuti pola flag `data-iku5="true"` yang sudah ada di form). Penanda ini menjadi gerbang (gate) yang menentukan apakah aksi Sync dari LITABMAS relevan untuk kerjasama tersebut.

##### **User Stories**

Sebagai **Administrator PT**, saya ingin **sistem mengenali bentuk kerjasama mana yang berkaitan dengan penelitian/pengabdian LITABMAS**, agar **hanya kerjasama yang relevan yang dapat ditarik melalui Sync LITABMAS**.

Sebagai **Administrator PT**, saya ingin **penanda linkable berlaku lintas Akademik dan Non-Akademik**, agar **kerjasama riset yang tercatat sebagai Non-Akademik (mis. "Penelitian dan pengembangan") tetap dapat disinkronkan**.

##### **Daftar Bentuk Kerjasama Linkable LITABMAS**

Lima bentuk berikut ditandai `data-litabmas="true"`. Bentuk lain tidak menjadi kandidat sync.

| No | List | Nilai (value) | Bentuk Kerjasama | Acuan LITABMAS |
| ----- | ----- | ----- | ----- | ----- |
| 1 | Akademik (Ps. 7\) | `bentuk_akademik=1` | Penyelenggaraan pendidikan, penelitian, dan pengabdian kepada masyarakat | Eksplisit memuat penelitian & pengabdian |
| 2 | Akademik (Ps. 7\) | `bentuk_akademik=7` | Pemanfaatan bersama sumber daya | Infrastruktur/sumber daya riset bersama |
| 3 | Akademik (Ps. 7\) | `bentuk_akademik=8` | Penerbitan berkala ilmiah | Berpotensi menjadi luaran penelitian |
| 4 | Non-Akademik (Ps. 23\) | `bentuk_non_akademik=2` | Penelitian dan pengembangan | Riset langsung; cocok Penelitian Terapan (wajib mitra) |
| 5 | Non-Akademik (Ps. 23\) | `bentuk_non_akademik=5` | Pengembangan dan/atau pemanfaatan teknologi informasi dan komunikasi | Berpotensi menjadi luaran prototipe/model |

##### **Key Data Dictionary**

| Field | Variable | Type | Mandatory | Validation / Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Penanda linkable per opsi | `data-litabmas` | Boolean (atribut) | Tidak | Dipasang pada 5 opsi bentuk di atas (lintas Akademik & Non-Akademik) |
| Status linkable kerjasama | `is_litabmas_linkable` | Boolean | Ya (auto) | `true` jika minimal satu bentuk ber-flag `data-litabmas` dipilih |
| Kelayakan sync | `sync_eligible` | Boolean | Ya (auto) | `true` jika `is_litabmas_linkable = true` DAN sumber pendanaan LITABMAS terkait berkategori "Kerjasama Kelembagaan (MoU)" |

##### **Acceptance Criteria**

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
  Then sistem menandai kerjasama sebagai linkable LITABMAS (is\_litabmas\_linkable \= true)

Scenario: Kerjasama tidak menjadi kandidat sync tanpa bentuk linkable  
  Given pengguna memilih jenis kerjasama "Non-Akademik"  
  When pengguna hanya mencentang bentuk "Kegiatan bisnis" dan "Pemanfaatan aset"  
  Then sistem tidak menandai kerjasama sebagai linkable LITABMAS (is\_litabmas\_linkable \= false)  
  And aksi Sync dari LITABMAS tidak relevan untuk kerjasama tersebut

Scenario: Kelayakan sync menggabungkan bentuk linkable dan kategori pendanaan  
  Given kerjasama memilih minimal satu bentuk linkable LITABMAS  
  And sumber pendanaan LITABMAS terkait berkategori "Kerjasama Kelembagaan (MoU)"  
  Then sistem menetapkan sync\_eligible \= true

##### **Catatan Integrasi**

Penanda ini melengkapi aturan sisi LITABMAS yang sudah disepakati: pada modul LITABMAS, hanya Sumber Pendanaan berkategori **Kerjasama Kelembagaan (MoU)** yang menjadi kandidat sync. Penanda Bentuk Kerjasama Linkable di SIMKERMA adalah gerbang sisi SIMKERMA. Keduanya digunakan bersama untuk menentukan `sync_eligible`.

---

#### **3\. Open Questions / Dependencies**

* Apakah luaran kerjasama perlu approval sebelum dihitung sebagai IKU 5?  
* Apakah perlu integrasi dengan sistem SISTER untuk sinkronisasi data IKU?  
* Bagaimana handling jika jenis mitra berubah setelah luaran tercatat?  
* Apakah perlu laporan khusus untuk IKU 5 dan IKU 7?  
* Apakah SDGs perlu di-inherit dari kerjasama induk ke kegiatan?  
* Apakah 3 bentuk borderline (Pemanfaatan bersama sumber daya, Penerbitan berkala ilmiah, Pengembangan/pemanfaatan TIK) tetap dipertahankan sebagai linkable, atau dipersempit ke bentuk penelitian/pengabdian eksplisit saja?

---

## **EPIC 6 — Dashboard dan Laporan**

### **\[SIMKERMA\] \- Dashboard**

**Status:** Improvement

#### **1\. Narasi Bisnis**

**Latar Belakang:** Administrator PT membutuhkan tampilan ringkasan (overview) dari seluruh data kerjasama yang dikelola. Tanpa dashboard, administrator harus membuka berbagai menu dan melakukan perhitungan manual untuk mengetahui status terkini kerjasama.

Berdasarkan kebutuhan operasional:

* Perlu mengetahui berapa kerjasama yang aktif vs kedaluwarsa  
* Perlu memahami distribusi mitra berdasarkan jenis, ruang lingkup, dan lokasi  
* Perlu melihat bentuk kegiatan yang paling banyak dilakukan  
* Perlu memantau tingkat implementasi kerjasama dan kegiatan

**Hipotesis / Expected Outcome:**

* Administrator dapat melihat status kerjasama dalam satu tampilan  
* Waktu untuk mendapatkan insight berkurang dari 30 menit menjadi \< 1 menit  
* Keputusan terkait perpanjangan kerjasama dapat diambil lebih cepat

**Dampak jika tidak dibuat:**

* Administrator kesulitan memantau kerjasama yang akan kedaluwarsa  
* Tidak ada early warning untuk kerjasama yang perlu diperpanjang  
* Pelaporan ke pimpinan membutuhkan waktu lama

#### **2\. User Stories**

Sebagai **Administrator PT**, saya ingin **melihat ringkasan status kerjasama** (aktif, perpanjangan, kedaluwarsa, tidak aktif), agar **saya dapat memantau kesehatan portofolio kerjasama secara cepat**.

Sebagai **Administrator PT**, saya ingin **melihat distribusi jenis dokumen kerjasama**, agar **saya dapat memahami komposisi dokumen MoU vs IA**.

Sebagai **Administrator PT**, saya ingin **melihat distribusi mitra berdasarkan ruang lingkup** (internasional, nasional, regional, lokal), agar **saya dapat mengevaluasi jangkauan kerjasama**.

Sebagai **Administrator PT**, saya ingin **melihat distribusi mitra berdasarkan jenis** (Perguruan Tinggi vs Non-PT), agar **saya dapat memahami profil mitra**.

Sebagai **Administrator PT**, saya ingin **melihat bentuk kegiatan yang paling banyak dilakukan**, agar **saya dapat mengetahui fokus kegiatan kerjasama**.

Sebagai **Administrator PT**, saya ingin **melihat unit kerja dengan kerjasama terbanyak**, agar **saya dapat mengetahui unit yang paling aktif**.

Sebagai **Administrator PT**, saya ingin **melihat provinsi asal mitra terbanyak**, agar **saya dapat memahami sebaran geografis mitra**.

Sebagai **Administrator PT**, saya ingin **melihat kriteria mitra yang paling banyak**, agar **saya dapat memahami profil kriteria mitra**.

Sebagai **Administrator PT**, saya ingin **melihat tingkat implementasi kegiatan dan kerjasama**, agar **saya dapat memantau realisasi kerjasama**.

#### **3\. Key Data Dictionary**

##### **3.1 Summary Cards**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Jumlah Aktif | count\_aktif | Integer | Ya | Count kerjasama dengan status \= 'aktif' AND tanggal\_berakhir \>= today |
| Jumlah Perpanjangan | count\_perpanjangan | Integer | Ya | Count kerjasama dengan status \= 'perpanjangan' |
| Jumlah Kedaluwarsa | count\_kedaluwarsa | Integer | Ya | Count kerjasama dengan tanggal\_berakhir \< today AND status \!= 'tidak\_aktif' AND belum diperpanjang |
| Jumlah Tidak Aktif | count\_tidak\_aktif | Integer | Ya | Count kerjasama dengan status \= 'tidak\_aktif' |

##### **3.2 Chart: Jenis Dokumen**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Label Jenis Dokumen | jenis\_dokumen\_label | String | Ya | Enum: 'Implementation Arrangement (IA)', 'Memorandum of Understanding (MoU)' |
| Jumlah per Jenis | jenis\_dokumen\_count | Integer | Ya | Count kerjasama GROUP BY jenis\_dokumen |

##### **3.3 Chart: Ruang Lingkup Mitra**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Label Ruang Lingkup | ruang\_lingkup\_label | String | Ya | Enum: 'Internasional', 'Nasional', 'Regional', 'Lokal' |
| Jumlah per Ruang Lingkup | ruang\_lingkup\_count | Integer | Ya | Count mitra GROUP BY ruang\_lingkup |

##### **3.4 Chart: Jenis Mitra**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Label Jenis Mitra | jenis\_mitra\_label | String | Ya | Enum: 'Perguruan Tinggi', 'Non Perguruan Tinggi' |
| Jumlah per Jenis | jenis\_mitra\_count | Integer | Ya | Count mitra GROUP BY jenis\_mitra |

##### **3.5 Chart: Bentuk Kegiatan Terbanyak**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Nama Bentuk Kegiatan | bentuk\_kegiatan\_nama | String | Ya | Dari tabel referensi bentuk\_kegiatan |
| Jumlah Kegiatan | bentuk\_kegiatan\_count | Integer | Ya | Count kegiatan GROUP BY bentuk\_kegiatan ORDER BY count DESC LIMIT 5 |

##### **3.6 Chart: Top 5 Unit Kerja**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Nama Unit Kerja | unit\_kerja\_nama | String | Ya | Dari tabel referensi unit\_kerja |
| Jumlah Kerjasama | unit\_kerja\_count | Integer | Ya | Count kerjasama GROUP BY unit\_kerja ORDER BY count DESC LIMIT 5 |

##### **3.7 Chart: Top 5 Provinsi Mitra**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Nama Provinsi | provinsi\_nama | String | Ya | Dari tabel referensi provinsi |
| Jumlah Mitra | provinsi\_count | Integer | Ya | Count mitra GROUP BY provinsi ORDER BY count DESC LIMIT 5 |

##### **3.8 Chart: Top 5 Kriteria Mitra**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Nama Kriteria | kriteria\_mitra\_nama | String | Ya | Dari tabel referensi kriteria\_mitra |
| Jumlah Mitra | kriteria\_mitra\_count | Integer | Ya | Count mitra GROUP BY kriteria\_mitra ORDER BY count DESC LIMIT 5 |

##### **3.9 Chart: Implementasi Kegiatan**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Dengan Hasil Pelaksanaan | kegiatan\_dengan\_hasil | Integer | Ya | Count kegiatan WHERE hasil\_pelaksanaan IS NOT NULL |
| Tanpa Hasil Pelaksanaan | kegiatan\_tanpa\_hasil | Integer | Ya | Count kegiatan WHERE hasil\_pelaksanaan IS NULL |

##### **3.10 Chart: Implementasi Kerjasama**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Dengan Hasil Pelaksanaan | kerjasama\_dengan\_hasil | Integer | Ya | Count kerjasama yang memiliki minimal 1 kegiatan dengan hasil |
| Tanpa Hasil Pelaksanaan | kerjasama\_tanpa\_hasil | Integer | Ya | Count kerjasama yang tidak memiliki kegiatan dengan hasil |

#### **4\. Acceptance Criteria & Gherkin Scenarios**

##### **Fitur: Dashboard SIMKERMA**

---

**AC F001-01: Sistem menampilkan summary cards dengan jumlah kerjasama berdasarkan status**

**Scenario F001-01.1 Positive \- Data tersedia:**

Scenario: Menampilkan summary cards dengan data kerjasama  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat data kerjasama di database dengan berbagai status  
  When pengguna mengakses halaman Dashboard  
  Then sistem menampilkan 4 summary cards  
  And card "Aktif" menampilkan jumlah kerjasama dengan status aktif  
  And card "Perpanjangan" menampilkan jumlah kerjasama dalam proses perpanjangan  
  And card "Kedaluwarsa" menampilkan jumlah kerjasama yang sudah melewati tanggal berakhir  
  And card "Tidak Aktif" menampilkan jumlah kerjasama yang dihentikan

**Scenario F001-01.2 Negative \- Tidak ada data:**

Scenario: Menampilkan summary cards ketika tidak ada data kerjasama  
  Given pengguna sudah login sebagai Administrator PT  
  And tidak terdapat data kerjasama di database  
  When pengguna mengakses halaman Dashboard  
  Then sistem menampilkan 4 summary cards  
  And semua card menampilkan nilai "0"

---

**AC F001-02: Sistem menampilkan chart Jenis Dokumen**

**Scenario F001-02.1 Positive \- Data tersedia:**

Scenario: Menampilkan chart jenis dokumen dengan data  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat data kerjasama dengan berbagai jenis dokumen  
  When pengguna mengakses halaman Dashboard  
  Then sistem menampilkan bar chart "Jenis Dokumen"  
  And chart menampilkan jumlah dokumen per jenis (IA, MoU)  
  And tooltip menampilkan detail jumlah saat hover

**Scenario F001-02.2 Negative \- Tidak ada data:**

Scenario: Menampilkan chart jenis dokumen tanpa data  
  Given pengguna sudah login sebagai Administrator PT  
  And tidak terdapat data kerjasama  
  When pengguna mengakses halaman Dashboard  
  Then sistem menampilkan chart "Jenis Dokumen" kosong  
  And chart menampilkan state empty dengan nilai 0

---

**AC F001-03: Sistem menampilkan chart Ruang Lingkup Mitra**

**Scenario F001-03.1 Positive \- Data tersedia:**

Scenario: Menampilkan pie chart ruang lingkup mitra  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat data mitra dengan berbagai ruang lingkup  
  When pengguna mengakses halaman Dashboard  
  Then sistem menampilkan pie chart "Ruang Lingkup Mitra"  
  And chart menampilkan proporsi Internasional, Nasional, Regional, Lokal  
  And legend menampilkan label untuk setiap kategori

**Scenario F001-03.2 Negative \- Hanya satu kategori:**

Scenario: Menampilkan pie chart dengan satu kategori ruang lingkup  
  Given pengguna sudah login sebagai Administrator PT  
  And semua mitra memiliki ruang lingkup "Nasional"  
  When pengguna mengakses halaman Dashboard  
  Then sistem menampilkan pie chart dengan satu warna penuh  
  And tooltip menampilkan "Nasional: 100%"

---

**AC F001-04: Sistem menampilkan chart Jenis Mitra**

**Scenario F001-04.1 Positive \- Data tersedia:**

Scenario: Menampilkan pie chart jenis mitra  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat data mitra Perguruan Tinggi dan Non-PT  
  When pengguna mengakses halaman Dashboard  
  Then sistem menampilkan pie chart "Jenis Mitra"  
  And chart menampilkan proporsi PT vs Non-PT  
  And legend menampilkan label untuk setiap kategori

**Scenario F001-04.2 Negative \- Tidak ada data mitra:**

Scenario: Menampilkan pie chart jenis mitra tanpa data  
  Given pengguna sudah login sebagai Administrator PT  
  And tidak terdapat data mitra  
  When pengguna mengakses halaman Dashboard  
  Then sistem menampilkan chart "Jenis Mitra" kosong

---

**AC F001-05: Sistem menampilkan chart Bentuk Kegiatan Terbanyak (Top 5\)**

**Scenario F001-05.1 Positive \- Lebih dari 5 bentuk kegiatan:**

Scenario: Menampilkan top 5 bentuk kegiatan  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat lebih dari 5 bentuk kegiatan berbeda  
  When pengguna mengakses halaman Dashboard  
  Then sistem menampilkan horizontal bar chart "Bentuk Kegiatan Terbanyak"  
  And chart hanya menampilkan 5 bentuk kegiatan teratas  
  And urutan berdasarkan jumlah terbanyak ke terkecil

**Scenario F001-05.2 Negative \- Kurang dari 5 bentuk kegiatan:**

Scenario: Menampilkan bentuk kegiatan kurang dari 5  
  Given pengguna sudah login sebagai Administrator PT  
  And hanya terdapat 3 bentuk kegiatan berbeda  
  When pengguna mengakses halaman Dashboard  
  Then sistem menampilkan horizontal bar chart dengan 3 item

---

**AC F001-06: Sistem menampilkan chart Top 5 Unit Kerja**

**Scenario F001-06.1 Positive \- Data tersedia:**

Scenario: Menampilkan top 5 unit kerja dengan kerjasama terbanyak  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat data kerjasama dari berbagai unit kerja  
  When pengguna mengakses halaman Dashboard  
  Then sistem menampilkan horizontal bar chart "Top 5 Unit Kerja"  
  And chart menampilkan 5 unit kerja dengan kerjasama terbanyak  
  And setiap bar menampilkan jumlah kerjasama

**Scenario F001-06.2 Negative \- Semua kerjasama dari satu unit:**

Scenario: Menampilkan unit kerja ketika semua dari satu unit  
  Given pengguna sudah login sebagai Administrator PT  
  And semua kerjasama berasal dari unit "Universitas SEVIMA"  
  When pengguna mengakses halaman Dashboard  
  Then sistem menampilkan chart dengan 1 bar saja

---

**AC F001-07: Sistem menampilkan chart Top 5 Provinsi Mitra**

**Scenario F001-07.1 Positive \- Data tersedia:**

Scenario: Menampilkan top 5 provinsi asal mitra  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat data mitra dari berbagai provinsi  
  When pengguna mengakses halaman Dashboard  
  Then sistem menampilkan bar chart "Top 5 Provinsi Mitra"  
  And chart menampilkan 5 provinsi dengan mitra terbanyak

**Scenario F001-07.2 Negative \- Mitra tanpa data provinsi:**

Scenario: Menampilkan provinsi ketika ada mitra tanpa provinsi  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat mitra dengan provinsi kosong/null  
  When pengguna mengakses halaman Dashboard  
  Then sistem tidak menghitung mitra tanpa provinsi dalam chart

---

**AC F001-08: Sistem menampilkan chart Top 5 Kriteria Mitra**

**Scenario F001-08.1 Positive \- Data tersedia:**

Scenario: Menampilkan top 5 kriteria mitra  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat data mitra dengan berbagai kriteria  
  When pengguna mengakses halaman Dashboard  
  Then sistem menampilkan horizontal bar chart "Top 5 Kriteria Mitra"  
  And chart menampilkan 5 kriteria dengan jumlah mitra terbanyak

**Scenario F001-08.2 Negative \- Mitra dengan multiple kriteria:**

Scenario: Menghitung mitra dengan multiple kriteria  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat mitra yang memiliki lebih dari 1 kriteria  
  When pengguna mengakses halaman Dashboard  
  Then sistem menghitung mitra tersebut di setiap kriteria yang dimiliki

---

**AC F001-09: Sistem menampilkan chart Implementasi Kegiatan**

**Scenario F001-09.1 Positive \- Data tersedia:**

Scenario: Menampilkan pie chart implementasi kegiatan  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat data kegiatan dengan dan tanpa hasil pelaksanaan  
  When pengguna mengakses halaman Dashboard  
  Then sistem menampilkan pie chart "Implementasi Kegiatan"  
  And chart menampilkan proporsi "Dengan Hasil" vs "Tanpa Hasil"

**Scenario F001-09.2 Negative \- Semua kegiatan tanpa hasil:**

Scenario: Menampilkan implementasi ketika semua tanpa hasil  
  Given pengguna sudah login sebagai Administrator PT  
  And semua kegiatan belum memiliki hasil pelaksanaan  
  When pengguna mengakses halaman Dashboard  
  Then sistem menampilkan pie chart dengan 100% "Tanpa Hasil Pelaksanaan"

---

**AC F001-10: Sistem menampilkan chart Implementasi Kerjasama**

**Scenario F001-10.1 Positive \- Data tersedia:**

Scenario: Menampilkan pie chart implementasi kerjasama  
  Given pengguna sudah login sebagai Administrator PT  
  And terdapat data kerjasama dengan berbagai tingkat implementasi  
  When pengguna mengakses halaman Dashboard  
  Then sistem menampilkan pie chart "Implementasi Kerjasama"  
  And chart menampilkan proporsi kerjasama dengan/tanpa hasil pelaksanaan

**Scenario F001-10.2 Negative \- Tidak ada kerjasama dengan hasil:**

Scenario: Menampilkan implementasi ketika tidak ada yang memiliki hasil  
  Given pengguna sudah login sebagai Administrator PT  
  And tidak ada kerjasama yang memiliki kegiatan dengan hasil  
  When pengguna mengakses halaman Dashboard  
  Then sistem menampilkan pie chart dengan 100% "Tanpa Hasil Pelaksanaan"

---

#### **5\. Open Questions / Dependencies**

* Apakah summary cards dapat diklik untuk navigasi ke daftar kerjasama yang difilter?  
* Apakah perlu fitur export dashboard ke PDF/Image?  
* Apakah data dashboard perlu di-cache atau selalu real-time?  
* Apakah perlu filter periode waktu untuk dashboard (misal: tahun akademik)?  
* Bagaimana definisi "Dengan Hasil Pelaksanaan" \- apakah cukup ada 1 dokumen hasil atau harus lengkap?

---

### **\[SIMKERMA\] \- Laporan**

**Status:** Existing

*Belum ada story detail pada versi ini (F-006 berstatus Planned). Cakupan tercantum pada Feature Inventory dan Product Roadmap.*

---

## **EPIC 7 — Integrasi LITABMAS**

EPIC ini mencakup integrasi **satu arah** (Pull via Form) dari LITABMAS ke SIMKERMA. Integrasi terjadi **pada saat pembuatan/edit kerjasama** di form SIMKERMA — bukan melalui tombol sync terpisah. LITABMAS adalah **master data** pendanaan; SIMKERMA menarik data Sumber Pendanaan LITABMAS yang berkategori "Kerjasama Kelembagaan (MoU)" melalui dropdown pada form kerjasama.

### **Prasyarat**

* Admin LPPM sudah membuat **Sumber Pendanaan** di LITABMAS dengan kategori **"Kerjasama Kelembagaan (MoU)"** terlebih dahulu.  
* Kerjasama SIMKERMA harus memilih minimal satu dari **5 Bentuk Kerjasama linkable LITABMAS** (sub-fitur F-007.6) agar section integrasi muncul di form.

### **5 Bentuk Kerjasama Linkable LITABMAS**

| No | Jenis | Value | Bentuk |
| ----- | ----- | ----- | ----- |
| 1 | Akademik | bentuk\_akademik=1 | Penyelenggaraan pendidikan, penelitian, dan pengabdian kepada masyarakat |
| 2 | Akademik | bentuk\_akademik=7 | Pemanfaatan bersama sumber daya |
| 3 | Akademik | bentuk\_akademik=8 | Penerbitan berkala ilmiah |
| 4 | Non-Akademik | bentuk\_non\_akademik=2 | Penelitian dan pengembangan |
| 5 | Non-Akademik | bentuk\_non\_akademik=5 | Pengembangan dan/atau pemanfaatan TIK |

### **Pemetaan Field (Arah Pull: LITABMAS → SIMKERMA)**

| Field di SIMKERMA (autofill, read-only) | Sumber: LITABMAS (Sumber Pendanaan) |
| ----- | ----- |
| Judul Kerjasama | Nama Sumber Pendanaan |
| Sumber Dana | Nama Sumber Pendanaan |
| Anggaran | Total Pendanaan |
| Mitra | Nama Mitra |
| Nomor Dokumen Kerjasama | Nomor MoU/MoA |
| Jenis Dokumen | MoU / MoA |
| Durasi Kerjasama (Tanggal Awal–Akhir) | Tanggal Awal Berlaku s.d. Tanggal Akhir Kerjasama |
| Unit Kerja | Pengelola Pendanaan |

---

### **\[SIMKERMA\] \- Integrasi LITABMAS pada Form Kerjasama \[NEW\]**

**Status:** New

#### **1\. Narasi Bisnis**

**Latar Belakang:** Sumber Pendanaan LITABMAS berkategori **Kerjasama Kelembagaan (MoU)** merepresentasikan kegiatan penelitian/pengabdian yang melibatkan mitra eksternal dan sudah memiliki dokumen perjanjian. Agar data kerjasama di SIMKERMA konsisten dengan data pendanaan di LITABMAS (terutama untuk pelaporan IKU 5), SIMKERMA perlu dapat **menarik (pull)** data dari LITABMAS langsung pada saat pengisian form Tambah/Edit Kerjasama.

Pendekatan yang dipakai adalah **Pull via Form**: ketika user mencentang salah satu dari 5 Bentuk Kerjasama linkable, muncul section dinamis "Hubungkan ke LITABMAS" yang memungkinkan user memilih Sumber Pendanaan LITABMAS, kemudian field-field kerjasama ter-autofill dari data LITABMAS.

**Hipotesis / Expected Outcome:**

* Tidak ada input ganda — data MoU/MoA, mitra, durasi, dan anggaran otomatis terisi dari LITABMAS  
* Konsistensi data antar dua sistem terjaga (LITABMAS \= single source of truth untuk pendanaan)  
* User tidak perlu meninggalkan halaman form atau menggunakan modal sync terpisah

**Dampak jika tidak dibuat:**

* Data kerjasama di SIMKERMA bisa berbeda/inkonsisten dengan data pendanaan di LITABMAS  
* Admin harus input ulang data yang sama di dua sistem  
* Risiko nomor MoU/MoA salah ketik atau tidak cocok

#### **2\. User Stories**

Sebagai **Administrator PT (SIMKERMA)**, saya ingin **melihat section "Hubungkan ke LITABMAS" muncul secara otomatis** ketika saya mencentang salah satu dari 5 Bentuk Kerjasama linkable, agar **saya tahu bahwa kerjasama ini dapat dihubungkan ke data LITABMAS**.

Sebagai **Administrator PT (SIMKERMA)**, saya ingin **memilih Periode Pendanaan LITABMAS dan Sumber Pendanaan** dari dropdown pada section integrasi, agar **field kerjasama (Nomor MoU/MoA, Mitra, Durasi, Anggaran, Unit Kerja) terisi otomatis dari data LITABMAS tanpa perlu ketik manual**.

Sebagai **Administrator PT (SIMKERMA)**, saya ingin **dropdown Sumber Pendanaan hanya menampilkan Sumber Pendanaan LITABMAS berkategori "Kerjasama Kelembagaan (MoU)"**, agar **hanya data yang relevan yang muncul dan saya tidak bingung**.

Sebagai **Administrator PT (SIMKERMA)**, saya ingin **section integrasi LITABMAS bersifat opsional** (tidak wajib diisi), agar **kerjasama tetap dapat disimpan tanpa harus terhubung ke LITABMAS jika datanya belum ada di sana**.

#### **3\. Key Data Dictionary**

##### **3.1 Section Dinamis "Hubungkan ke LITABMAS"**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Section visibility | `show_litabmas_section` | Boolean | Ya (auto) | Muncul jika minimal 1 dari 5 bentuk linkable dicentang; hilang jika semua uncheck |
| Periode Pendanaan LITABMAS | `litabmas_periode_id` | Integer | Tidak | Dropdown, diisi dari API LITABMAS: daftar periode pendanaan yang tersedia |
| Sumber Pendanaan LITABMAS | `litabmas_sumber_id` | Integer | Tidak | Dropdown, filtered: hanya Sumber Pendanaan dengan `kategori = "Kerjasama Kelembagaan (MoU)"` pada periode terpilih |

##### **3.2 Autofill Fields (read-only, terisi setelah Sumber Pendanaan dipilih)**

| UI Component / Field | Variable Name | Data Type | Source Field (LITABMAS) |
| ----- | ----- | ----- | ----- |
| Nomor MoU/MoA | `autofill_nomor_mou` | String | `nomor_mou_moa` pada Sumber Pendanaan |
| Nama Mitra | `autofill_nama_mitra` | String | `nama_mitra` pada Sumber Pendanaan |
| Durasi (Tanggal Awal – Akhir) | `autofill_durasi` | DateRange | `tanggal_awal_berlaku` s.d. `tanggal_akhir_kerjasama` |
| Anggaran | `autofill_anggaran` | Decimal | `total_pendanaan` |
| Unit Kerja | `autofill_unit_kerja` | String | `pengelola_pendanaan` (nama unit) |

##### **3.3 Filter Logic (Backend)**

* Dropdown **Sumber Pendanaan** di-filter oleh:  
  1. `periode_id` \= periode yang dipilih user di dropdown Periode Pendanaan  
  2. `kategori` \= `"Kerjasama Kelembagaan (MoU)"` (hardcoded filter, user tidak melihat/memilih kategori ini)  
* User SIMKERMA **tidak perlu tahu** soal "Kategori Pendanaan" — filter sudah di-handle backend

#### **4\. Acceptance Criteria & Gherkin Scenarios**

##### **Fitur: Integrasi LITABMAS pada Form Kerjasama**

---

**AC EPIC7-01: Section "Hubungkan ke LITABMAS" muncul kondisional**

**Scenario EPIC7-01.1 Positive: Section muncul setelah centang bentuk linkable**

Scenario: Section integrasi LITABMAS muncul setelah centang bentuk linkable  
  Given pengguna berada di form Tambah Kerjasama  
  And section "Hubungkan ke LITABMAS" belum terlihat  
  When pengguna mencentang Bentuk Kerjasama "Penelitian dan pengembangan" (Non-Akademik, value=2)  
  Then sistem menampilkan section "Hubungkan ke LITABMAS" di bawah section Bentuk Kerjasama  
  And section berisi badge "LITABMAS" untuk menandai asal data  
  And section berisi dropdown "Periode Pendanaan LITABMAS"  
  And section berisi dropdown "Sumber Pendanaan LITABMAS" (disabled, menunggu periode dipilih)

**Scenario EPIC7-01.2 Positive: Section hilang setelah uncheck semua bentuk linkable**

Scenario: Section integrasi LITABMAS hilang setelah uncheck semua bentuk linkable  
  Given section "Hubungkan ke LITABMAS" sedang tampil  
  And pengguna hanya mencentang 1 bentuk linkable  
  When pengguna meng-uncheck bentuk linkable tersebut  
  Then section "Hubungkan ke LITABMAS" menghilang  
  And data autofill (jika sudah terisi) direset ke kosong

**Scenario EPIC7-01.3 Positive: Section tetap tampil walau bentuk non-linkable juga dicentang**

Scenario: Section tetap tampil selama minimal 1 bentuk linkable aktif  
  Given pengguna sudah mencentang "Pemanfaatan bersama sumber daya" (Akademik, value=7)  
  And section "Hubungkan ke LITABMAS" sudah tampil  
  When pengguna juga mencentang "Penjaminan mutu internal" (Akademik, value=2, non-linkable)  
  Then section "Hubungkan ke LITABMAS" tetap tampil

---

**AC EPIC7-02: Dropdown Periode dan Sumber Pendanaan berfungsi dengan cascading filter**

**Scenario EPIC7-02.1 Positive: Memilih Periode lalu Sumber Pendanaan**

Scenario: Cascading dropdown Periode → Sumber Pendanaan  
  Given section "Hubungkan ke LITABMAS" sedang tampil  
  When pengguna memilih Periode Pendanaan "2026"  
  Then dropdown Sumber Pendanaan menjadi enabled  
  And dropdown Sumber Pendanaan hanya menampilkan Sumber Pendanaan LITABMAS yang:  
    \- Berada pada periode 2026  
    \- Berkategori "Kerjasama Kelembagaan (MoU)"

**Scenario EPIC7-02.2 Positive: Tidak ada Sumber Pendanaan yang cocok**

Scenario: Dropdown Sumber Pendanaan kosong  
  Given pengguna memilih Periode Pendanaan "2025"  
  And tidak ada Sumber Pendanaan berkategori "Kerjasama Kelembagaan (MoU)" pada periode 2025  
  Then dropdown Sumber Pendanaan menampilkan pesan "Tidak ada data Sumber Pendanaan pada periode ini"  
  And dropdown Sumber Pendanaan tetap disabled

---

**AC EPIC7-03: Autofill data kerjasama setelah Sumber Pendanaan dipilih**

**Scenario EPIC7-03.1 Positive: Autofill berhasil**

Scenario: Field kerjasama terisi otomatis dari data LITABMAS  
  Given pengguna sudah memilih Periode Pendanaan "2026"  
  And dropdown Sumber Pendanaan menampilkan opsi  
  When pengguna memilih Sumber Pendanaan "Riset Kolaborasi Energi Terbarukan"  
  Then field berikut terisi otomatis (read-only):  
    | Field | Nilai |  
    | Nomor MoU/MoA | MoA/LIT/012/2026 |  
    | Nama Mitra | PT Energi Baru Nusantara |  
    | Durasi | 01 Jan 2026 s.d. 31 Des 2026 |  
    | Anggaran | Rp250.000.000 |  
    | Unit Kerja | Universitas SEVIMA |  
  And field autofill ditampilkan dengan style read-only (background abu-abu)

**Scenario EPIC7-03.2 Positive: Ganti Sumber Pendanaan menimpa autofill sebelumnya**

Scenario: Mengganti pilihan Sumber Pendanaan  
  Given field autofill sudah terisi dari pilihan sebelumnya  
  When pengguna mengganti pilihan Sumber Pendanaan ke opsi lain  
  Then field autofill diperbarui sesuai data Sumber Pendanaan yang baru dipilih

---

**AC EPIC7-04: Section integrasi bersifat opsional**

**Scenario EPIC7-04.1 Positive: Simpan kerjasama tanpa mengisi section LITABMAS**

Scenario: Simpan kerjasama tanpa hubungkan ke LITABMAS  
  Given section "Hubungkan ke LITABMAS" sedang tampil  
  And pengguna TIDAK memilih Periode maupun Sumber Pendanaan  
  And semua field wajib lainnya sudah terisi  
  When pengguna klik tombol "Simpan"  
  Then sistem menyimpan kerjasama tanpa data LITABMAS  
  And kerjasama disimpan seperti biasa tanpa asosiasi ke Sumber Pendanaan LITABMAS

---

#### **5\. Flow Integrasi**

Form Tambah/Edit Kerjasama (SIMKERMA):  
│  
├── Step: Bentuk Kerjasama  
│     └── User centang salah satu dari 5 bentuk linkable  
│         ↓ (trigger conditional section)  
│  
├── \[DINAMIS\] Section: "Hubungkan ke LITABMAS"  
│     ├── Periode Pendanaan LITABMAS (dropdown, dari data LITABMAS)  
│     ├── Sumber Pendanaan (dropdown, filtered: periode \+ kategori Kerjasama MoU only)  
│     └── \[AUTO-FILL dari Sumber Pendanaan terpilih\]:  
│         ├── Nomor MoU/MoA  
│         ├── Nama Mitra  
│         ├── Durasi (Tanggal Awal – Akhir)  
│         ├── Anggaran (Total Pendanaan)  
│         └── Unit Kerja (Pengelola Pendanaan)  
│  
└── ...field kerjasama lainnya (Informasi Kerjasama, Pihak 1, Pihak 2\)

#### **6\. Open Questions / Dependencies**

* Apakah kerjasama yang sudah terhubung ke Sumber Pendanaan LITABMAS boleh diedit field autofill-nya secara manual?  
* Jika Sumber Pendanaan di LITABMAS diubah/dihapus setelah kerjasama di SIMKERMA tersimpan, apakah perlu ada notifikasi/warning?  
* Apakah perlu menampilkan status "Terhubung ke LITABMAS" pada halaman Daftar Kerjasama dan Detail Kerjasama?

#### **Catatan Integrasi**

* **LITABMAS adalah master data.** Data harus exist dulu di LITABMAS (Admin LPPM membuat Sumber Pendanaan) sebelum bisa di-pull dari SIMKERMA.  
* Gerbang kelayakan: **5 Bentuk Kerjasama linkable (F-007.6)** di sisi SIMKERMA \+ **kategori pendanaan Kerjasama Kelembagaan (MoU)** di sisi LITABMAS.  
* **Tidak ada** tombol "Sync dari LITABMAS" di halaman Daftar Kerjasama — integrasi hanya melalui form.  
* Lihat juga: PRD-LITABMAS — Story Sumber Pendanaan, section "6. Integrasi SIMKERMA".

---

## **Rekomendasi Pengembangan (Backlog)**

Berikut adalah rekomendasi fitur yang dapat dikembangkan di masa depan:

| No | Rekomendasi | Deskripsi | Prioritas |
| ----- | ----- | ----- | ----- |
| 1 | Clickable Summary Cards | Summary cards di Dashboard dapat diklik untuk navigasi ke daftar kerjasama yang sudah difilter sesuai status | Medium |
| 2 | Export Dashboard | Fitur export dashboard ke PDF/Image untuk keperluan pelaporan | Low |
| 3 | Dashboard Caching | Implementasi caching untuk data dashboard agar performa lebih baik | Medium |
| 4 | Filter Periode Waktu | Filter berdasarkan tahun akademik atau rentang waktu tertentu di Dashboard | Medium |

---

## **Referensi Regulasi**

| Regulasi | Pasal / IKU | Isi Singkat |
| ----- | ----- | ----- |
| Permendikbud 14/2014 | Ps. 4 | Jenis kerjasama: Akademik dan Non-Akademik |
| Permendikbud 14/2014 | Ps. 7 | 14 sub-bentuk kerjasama akademik antar-PT |
| Permendikbud 14/2014 | Ps. 23 | 9 bentuk kerjasama PT dengan Dunia Usaha |
| Permendikbud 14/2014 | Ps. 47(2) | 8 elemen wajib dalam setiap perjanjian kerjasama |
| Kepmendikti 358/2025 | IKU 5 (WAJIB) | Persentase luaran hasil kerjasama PT dengan industri/lembaga |
| Kepmendikti 358/2025 | IKU 7 (WAJIB) | Persentase keterlibatan PT dalam SDGs — wajib SDG 1, 4, 17 |
| Panduan Litabmas 2026 | Bab V & VI | Pembagian Penelitian (Skema Dasar & Terapan) dan Pengabdian kepada Masyarakat; Penelitian Terapan wajib bermitra — dasar penentuan Bentuk Kerjasama linkable LITABMAS (F-007.6) |

---

## **Referensi Mockup (Konsolidasi)**

| Halaman | File | Deskripsi |
| ----- | ----- | ----- |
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

