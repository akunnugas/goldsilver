# **PRD \- Modul SIM LITABMAS**

---

## **A. Header Dokumen**

| Atribut | Nilai |
| ----- | ----- |
| **Nama Produk** | SIM LITABMAS (Sistem Informasi Penelitian dan Pengabdian Masyarakat) |
| **Versi Dokumen** | 1.4 |
| **Tanggal Update** | 2 Juni 2026 |
| **Author / Owner** | Tim Product |
| **Status** | Draft |

---

## **B. Overview Produk**

### **Problem Statement**

Perguruan tinggi membutuhkan sistem terintegrasi untuk mengelola seluruh siklus kegiatan penelitian dan pengabdian masyarakat, mulai dari pengajuan proposal, seleksi, pendanaan, monitoring, hingga pelaporan luaran. Tanpa sistem yang baik:

1. **Proses manual** menyebabkan inefisiensi dalam pengelolaan proposal dan pendanaan  
2. **Kurangnya transparansi** dalam alokasi dan penggunaan dana penelitian  
3. **Kesulitan tracking** status proposal dan progress kegiatan  
4. **Pelaporan tidak terstandar** menyulitkan evaluasi dan akreditasi

### **Tujuan Produk (Goals & Success Metrics)**

**Goals:**

1. Menyediakan platform digital untuk pengelolaan kegiatan LITABMAS secara end-to-end  
2. Meningkatkan transparansi dan akuntabilitas pengelolaan dana penelitian  
3. Mempermudah monitoring dan evaluasi kegiatan penelitian/pengabdian  
4. Menghasilkan laporan terstandar untuk kebutuhan akreditasi

**Success Metrics:**

| Metrik | Target |
| ----- | ----- |
| Waktu proses seleksi proposal | Berkurang 50% |
| Tingkat adopsi sistem oleh dosen | \> 80% dalam 6 bulan |
| Akurasi pelaporan pendanaan | 100% |
| Kepuasan pengguna (NPS) | \> 40 |

### **Scope**

**In Scope:**

* Dashboard beranda dengan ringkasan pendanaan dan status proposal  
* Manajemen periode pendanaan  
* Pengelolaan sumber pendanaan dan klaster  
* Pengajuan dan seleksi proposal penelitian/pengabdian  
* Monitoring pendanaan dan progress kegiatan  
* Manajemen data referensi (bidang ilmu, tema, tahapan, SDGs)  
* Pelaporan luaran dan outcome  
* Pengumuman dan notifikasi  
* Manajemen akun peneliti eksternal  
* Validasi eligibilitas pengajuan proposal (SINTA Score, kuota, tanggungan)  
* Indikator ketercapaian SDGs sebagai checklist selectable pada proposal  
* Template proposal preloaded per skema dengan validasi word count  
* Validasi otomatis luaran wajib per skema & monitoring admin  
* Formulir laporan akhir pelaksanaan kegiatan (terpisah dari laporan kemajuan)  
* Klasifikasi sumber pendanaan 4 kategori SN-DIKTI dengan trigger sinkronisasi SIMKERMA  
* Notifikasi proaktif dosen (eligibilitas skema, progress jabatan, tenggat waktu)  
* Gamifikasi karir akademik (progress angka kredit penelitian)  
* Analitik akreditasi (tren luaran, keaktifan dosen, kontribusi SDGs)  
* Integrasi SINTA (validasi ID & Score untuk eligibilitas)  
* Integrasi SIMKERMA (sinkronisasi data pendanaan kategori kerjasama)

**Out of Scope:**

* Integrasi dengan sistem keuangan eksternal (fase berikutnya)  
* Mobile application (fase berikutnya)  
* Integrasi real-time API SINTA (saat ini menggunakan data manual/cached)  
* Workflow approval multi-level untuk laporan akhir

---

## **C. System Architecture & User Roles**

### **Arsitektur Sistem**

┌─────────────────────────────────────────────────────────────────┐  
│                        FRONTEND (Web App)                        │  
│                    HTML/CSS/JavaScript                           │  
└─────────────────────────────────────────────────────────────────┘  
                                │  
                                ▼  
┌─────────────────────────────────────────────────────────────────┐  
│                         BACKEND API                              │  
│                    (REST API / GraphQL)                          │  
└─────────────────────────────────────────────────────────────────┘  
                                │  
                                ▼  
┌─────────────────────────────────────────────────────────────────┐  
│                          DATABASE                                │  
│                    (MySQL/PostgreSQL)                            │  
│  \- Master Data (Referensi)                                       │  
│  \- Transactional Data (Proposal, Pendanaan)                      │  
│  \- User & Permission Data                                        │  
└─────────────────────────────────────────────────────────────────┘  
                                │  
                                ▼  
┌─────────────────────────────────────────────────────────────────┐  
│                    EXTERNAL INTEGRATIONS                         │  
│  \- SIAKAD (Data Dosen, Mahasiswa)                               │  
│  \- SSO (Single Sign-On)                                          │  
│  \- SINTA (Validasi ID & Score Dosen)                            │  
│  \- SIMKERMA (Sinkronisasi Data Kerjasama)                       │  
└─────────────────────────────────────────────────────────────────┘

### **User Roles**

| Role | Deskripsi | Akses / Kapabilitas |
| ----- | ----- | ----- |
| **Admin LPPM** | Administrator Lembaga Penelitian dan Pengabdian Masyarakat | Full access: kelola periode, sumber pendanaan, seleksi proposal, monitoring luaran, laporan, data referensi, pengumuman, analitik akreditasi |
| **Reviewer** | Penilai proposal penelitian/pengabdian | Review dan penilaian proposal, input skor kriteria |
| **Dosen/Peneliti** | Pengaju proposal penelitian/pengabdian | Submit proposal (dengan validasi eligibilitas), pilih SDG & indikator, upload dokumen, laporan kemajuan & akhir, input luaran, lihat notifikasi & progress karir |
| **Peneliti Eksternal** | Peneliti dari luar institusi | Submit proposal (terbatas), kolaborasi penelitian |
| **Pimpinan** | Dekan/Wakil Rektor/Rektor | View dashboard, laporan agregat, approval pendanaan besar |
| **Operator Unit** | Admin di tingkat fakultas/prodi | View data unit, input data pendukung |

---

## **D. Daftar Fitur (Feature Inventory)**

| ID Fitur | Nama Fitur | Status | Versi | Prioritas |
| ----- | ----- | ----- | ----- | ----- |
| F-001 | Halaman Beranda (Dashboard) | Draft | 1.0 | High |
| F-002 | Setting Periode Pendanaan | Draft | 1.0 | High |
| F-003 | Sumber Pendanaan & Penentuan Tahapan Kegiatan | Draft | 1.0 | High |
| F-004 | Komponen Proposal & Kriteria Penilaian | Draft | 1.0 | High |
| F-005 | Klaster Pendanaan | Planned | \- | High |
| F-006 | Monitoring Pendanaan | Planned | \- | Medium |
| F-007 | Riwayat Penelitian | Planned | \- | Medium |
| F-008 | Riwayat Pengabdian | Planned | \- | Medium |
| F-009 | Pengajuan Akun Peneliti Eksternal | Planned | \- | Low |
| F-010 | Data Referensi \- Bidang Ilmu | Draft | 1.0 | Medium |
| F-011 | Data Referensi \- Tahapan Kegiatan | Draft | 1.0 | Medium |
| F-012 | Data Referensi \- Tema Kegiatan | Draft | 1.0 | Medium |
| F-013 | Data Referensi \- Hasil Akhir Kegiatan (Luaran & Outcome) | Draft | 1.0 | Medium |
| F-014 | Pengumuman | Planned | \- | Low |
| F-015 | Laporan | Planned | \- | Medium |
| F-016 | Indikator Ketercapaian SDGs (Checklist Selectable) | Draft | 1.1 | High |
| F-017 | Template Proposal Preloaded per Skema \+ Validasi Word Count | Draft | 1.1 | High |
| F-018 | Validasi Eligibilitas Pengajuan Proposal | Draft | 1.1 | High |
| F-019 | Validasi Otomatis Luaran Wajib per Skema \+ Monitoring Admin | Draft | 1.1 | High |
| F-020 | Formulir Laporan Akhir Pelaksanaan Kegiatan | Draft | 1.1 | High |
| F-021 | Klasifikasi Sumber Pendanaan 4 Kategori SN-DIKTI \+ SIMKERMA Sync | Draft | 1.1 | High |
| F-022 | Notifikasi Proaktif Dosen & Gamifikasi Karir Akademik | Draft | 1.1 | Medium |
| F-023 | Data Referensi \- SDGs & Indikator Ketercapaian | Draft | 1.1 | Medium |
| F-024 | Analitik Akreditasi (Tren Luaran, Keaktifan Dosen, SDGs) | Draft | 1.1 | Medium |

---

## **F. Product Roadmap & Timeline**

**Cara baca:** Bagian ini adalah **Product Roadmap utuh** untuk SIM LITABMAS. Pekerjaan dibagi ke dalam **EPIC** (lihat penjabaran EPIC dan Story per fitur di bawah) dan dijadwalkan per **Sprint**. Satu sprint SEVIMA \= **2 pekan kalender (10 hari kerja efektif)** dengan asumsi weekday tanpa hari libur nasional. Roadmap ini hanya mengatur **urutan & timeline**; alokasi developer tidak dirinci di sini.

### **E.1 Asumsi Penjadwalan**

| Parameter | Nilai |
| ----- | ----- |
| Durasi 1 sprint | 2 pekan (10 hari kerja efektif) |
| Mulai Sprint 1 | Disesuaikan dengan kickoff tim (placeholder: pekan pertama setelah PRD approved) |
| Basis pengurutan | Dependency teknis & nilai bisnis (fondasi dulu, lalu fitur turunan, lalu analitik) |
| Catatan kapasitas | Alokasi 4 developer **belum** diperhitungkan; sprint disusun berdasarkan urutan logis, bukan paralelisasi |

### **E.2 Pengelompokan EPIC**

| EPIC | Nama EPIC | Fitur Tercakup | Fokus |
| ----- | ----- | ----- | ----- |
| EPIC 1 | Fondasi & Konfigurasi Pendanaan | F-002, F-003, F-005, F-021 | Setup periode, sumber pendanaan, klaster, klasifikasi 4 kategori SN-DIKTI |
| EPIC 2 | Data Referensi & Master Data | F-010, F-011, F-012, F-013, F-023 | Bidang ilmu, tahapan, tema, luaran/outcome, SDGs |
| EPIC 3 | Pengajuan & Seleksi Proposal | F-004, F-017, F-018, F-016 | Komponen proposal, template, validasi eligibilitas, indikator SDGs |
| EPIC 4 | Monitoring, Luaran & Pelaporan | F-006, F-019, F-020, F-007, F-008, F-015 | Monitoring pendanaan, validasi luaran wajib, laporan akhir, riwayat |
| EPIC 5 | Dashboard, Notifikasi & Analitik | F-001, F-014, F-022, F-024 | Beranda, pengumuman, notifikasi proaktif & gamifikasi, analitik akreditasi |
| EPIC 6 | Integrasi & Akun Eksternal | F-009, integrasi SIMKERMA/SINTA/SIAKAD | Akun peneliti eksternal, sinkronisasi data lintas sistem |
| EPIC 7 | Portal Peneliti (Pengajuan & Monitoring) | Pengajuan Proposal (wizard \+ SDGs), Logbook, Laporan Kemajuan/Akhir, Luaran, Profil Riset | Fitur sisi Dosen/Peneliti end-to-end |

### **E.3 Sprint Plan (8 Sprint × 2 Pekan)**

| Sprint | Pekan | EPIC | Item Dikerjakan | Tujuan / Deliverable |
| ----- | ----- | ----- | ----- | ----- |
| **Sprint 1** | Pekan 1–2 | EPIC 1 | F-002 Setting Periode Pendanaan, F-003 Sumber Pendanaan & Tahapan | Fondasi data pendanaan siap; periode & sumber dapat dibuat |
| **Sprint 2** | Pekan 3–4 | EPIC 1 | F-005 Klaster Pendanaan, F-021 Klasifikasi 4 Kategori \+ SIMKERMA Sync | Klaster & klasifikasi pendanaan lengkap; trigger sinkronisasi SIMKERMA aktif |
| **Sprint 3** | Pekan 5–6 | EPIC 2 | F-010 Bidang Ilmu, F-011 Tahapan Kegiatan, F-012 Tema, F-013 Luaran/Outcome, F-023 SDGs | Seluruh master data referensi tersedia sebagai prasyarat proposal |
| **Sprint 4** | Pekan 7–8 | EPIC 3 | F-004 Komponen Proposal & Kriteria Penilaian, F-017 Template Proposal | Struktur & template proposal siap diisi peneliti |
| **Sprint 5** | Pekan 9–10 | EPIC 3 | F-018 Validasi Eligibilitas, F-016 Indikator SDGs (checklist) | Alur pengajuan proposal dengan validasi & SDG selesai |
| **Sprint 6** | Pekan 11–12 | EPIC 4 | F-006 Monitoring Pendanaan, F-019 Validasi Luaran Wajib | Monitoring progress & validasi luaran otomatis berjalan |
| **Sprint 7** | Pekan 13–14 | EPIC 4 | F-020 Laporan Akhir, F-007 Riwayat Penelitian, F-008 Riwayat Pengabdian, F-015 Laporan | Pelaporan akhir & riwayat kegiatan lengkap |
| **Sprint 8** | Pekan 15–16 | EPIC 5 & 6 | F-001 Dashboard, F-014 Pengumuman, F-022 Notifikasi & Gamifikasi, F-024 Analitik Akreditasi, F-009 Akun Eksternal | Dashboard, notifikasi, analitik akreditasi & akun eksternal — produk utuh |

**Total estimasi:** 8 sprint ≈ **16 pekan kalender (± 4 bulan)**. Timeline dapat dipadatkan saat alokasi 4 developer diperhitungkan (beberapa EPIC dapat berjalan paralel), namun urutan dependency di atas tetap menjadi acuan.

### **E.4 Dependency Antar-EPIC**

EPIC 1 (Fondasi Pendanaan)  
   └── EPIC 2 (Data Referensi) ──┐  
                                 ├── EPIC 3 (Pengajuan & Seleksi)  
                                 │        └── EPIC 4 (Monitoring & Pelaporan)  
                                 │                 └── EPIC 5 (Dashboard & Analitik)  
   EPIC 6 (Integrasi) ───────────┘  (berjalan menyusul; SIMKERMA Sync sudah diinisiasi di EPIC 1\)

* EPIC 2 butuh EPIC 1 selesai (klaster merujuk sumber pendanaan).  
* EPIC 3 butuh EPIC 1 & 2 (proposal merujuk klaster \+ data referensi).  
* EPIC 4 butuh EPIC 3 (monitoring & luaran merujuk proposal terdanai).  
* EPIC 5 (analitik) idealnya paling akhir karena mengagregasi data EPIC 1–4.

---

## **EPIC 1 — Fondasi dan Konfigurasi Pendanaan**

### **\[LITABMAS\] \- Setting Periode Pendanaan**

**Status:** Existing

#### **1\. Narasi Bisnis**

**Latar Belakang:** Periode Pendanaan adalah pengaturan dasar yang menentukan rentang waktu kegiatan pendanaan LITABMAS. Setiap periode pendanaan memiliki tanggal mulai dan berakhir, serta batasan jumlah pengajuan proposal yang dapat dilakukan oleh dosen sebagai ketua maupun anggota.

Periode pendanaan menjadi **parent data** untuk Sumber Pendanaan. Artinya, sebelum membuat sumber pendanaan, Admin LPPM harus terlebih dahulu membuat periode pendanaan.

**Hipotesis / Expected Outcome:**

* Admin LPPM dapat mengatur periode pendanaan sesuai kalender akademik institusi  
* Sistem dapat membatasi jumlah pengajuan proposal per dosen sesuai kebijakan  
* Tidak ada overlap periode yang menyebabkan kebingungan dalam pelaporan

**Dampak jika tidak dibuat:**

* Tidak ada batasan waktu yang jelas untuk kegiatan pendanaan  
* Dosen dapat mengajukan proposal tanpa batas  
* Kesulitan dalam pelaporan per periode

#### **2\. User Stories**

Sebagai **Admin LPPM**, saya ingin **menambah periode pendanaan baru** dengan rentang tanggal dan batas ajuan, agar **kegiatan pendanaan dapat dikelola per periode**.

Sebagai **Admin LPPM**, saya ingin **mengedit periode pendanaan** yang sudah ada, agar **dapat menyesuaikan jika ada perubahan kebijakan**.

Sebagai **Admin LPPM**, saya ingin **menghapus periode pendanaan** yang belum memiliki sumber pendanaan, agar **data tetap bersih**.

Sebagai **Admin LPPM**, saya ingin **sistem memvalidasi** agar tidak ada periode dengan tahun duplikat atau tanggal yang overlap, agar **data konsisten**.

Sebagai **Admin LPPM**, saya ingin **melihat status periode** (Aktif/Tidak Aktif), agar **tahu periode mana yang sedang berjalan**.

#### **3\. Key Data Dictionary**

##### **3.1 Tabel Periode Pendanaan**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| No | `row_number` | Integer | Ya | Auto-generated |
| Periode Pendanaan | `periode_tahun` | Enum (Integer) | Ya\* | Wajib dipilih dari dropdown tahun (2024-2030), tidak boleh duplikat |
| Tanggal Mulai | `tanggal_mulai` | Date | Ya\* | Wajib diisi, format DD/MM/YYYY. Catatan: Tanggal bebas, bisa berbeda tahun dengan periode |
| Tanggal Berakhir | `tanggal_berakhir` | Date | Ya\* | Wajib diisi, harus setelah tanggal mulai. Catatan: Tanggal bebas, bisa berbeda tahun dengan periode |
| Batas Ajuan (Ketua) | `batas_ajuan_ketua` | Integer | Ya\* | Wajib diisi, pilihan 1-5 kali |
| Batas Ajuan (Anggota) | `batas_ajuan_anggota` | Integer | Ya\* | Wajib diisi, pilihan 1-5 kali |
| Status Periode Pendanaan | `status` | Enum | Ya | Read-only, dihitung otomatis: "Aktif" jika tanggal hari ini dalam rentang periode, "Tidak Aktif" jika di luar rentang |
| ID Periode | `id_periode` | Integer/UUID | Ya | Primary key |

##### **3.2 Referensi Batas Ajuan**

| Value | Label |
| ----- | ----- |
| 1 | 1 kali |
| 2 | 2 kali |
| 3 | 3 kali |
| 4 | 4 kali |
| 5 | 5 kali |

#### **4\. Acceptance Criteria & Gherkin Scenarios**

##### **Fitur: Setting Periode Pendanaan**

---

**AC F002-01: Halaman Setting Periode Pendanaan tampil dengan komponen lengkap**

**Scenario F002-01.1 Positive: Halaman tampil dengan data**

Scenario: Halaman Setting Periode Pendanaan tampil dengan data  
  Given pengguna sudah login sebagai "Admin LPPM"  
  And terdapat 2 data periode pendanaan di database  
  When pengguna mengakses menu Pendanaan \> Setting Periode Pendanaan  
  Then sistem menampilkan breadcrumb "Pendanaan \> Setting Periode Pendanaan"  
  And sistem menampilkan judul halaman "Setting Periode Pendanaan"  
  And sistem menampilkan tombol "Tambah Data"  
  And sistem menampilkan alert info tentang periode pendanaan  
  And sistem menampilkan search box  
  And sistem menampilkan tabel dengan kolom: No, Periode Pendanaan, Tanggal Mulai, Tanggal Berakhir, Batas Ajuan (Ketua), Batas Ajuan (Anggota), Status Periode Pendanaan, Aksi  
  And sistem menampilkan data periode dengan status "Aktif" atau "Tidak Aktif"

---

**AC F002-02: Menambah periode pendanaan dengan inline row**

**Scenario F002-02.1 Positive: Menambah periode berhasil**

Scenario: Menambah periode pendanaan berhasil  
  Given pengguna berada di halaman Setting Periode Pendanaan  
  When pengguna klik tombol "Tambah Data"  
  Then sistem menampilkan baris input inline di atas tabel  
  And baris memiliki field: Periode Pendanaan (text), Tanggal Mulai (date picker), Tanggal Berakhir (date picker), Batas Ajuan Ketua (dropdown), Batas Ajuan Anggota (dropdown)  
  And tombol simpan (✓) dalam keadaan disabled  
  When pengguna mengisi:  
    | Field | Value |  
    | Periode Pendanaan | 2027 |  
    | Tanggal Mulai | 01/01/2027 |  
    | Tanggal Berakhir | 31/12/2027 |  
    | Batas Ajuan (Ketua) | 5 kali |  
    | Batas Ajuan (Anggota) | 5 kali |  
  Then tombol simpan (✓) menjadi enabled  
  When pengguna klik tombol simpan (✓)  
  Then sistem menyimpan data  
  And baris input menghilang  
  And sistem menampilkan alert "Berhasil menambahkan data"  
  And data baru muncul di baris pertama halaman pertama

**Scenario F002-02.2 Negative: Validasi periode lebih dari 4 karakter**

Scenario: Validasi periode lebih dari 4 karakter  
  Given baris input inline sedang tampil  
  When pengguna mengetik "20261" pada field Periode Pendanaan  
  Then sistem hanya menerima 4 karakter pertama "2026"  
  And sistem menampilkan pesan error "Tahun maksimal berisi 4 karakter."  
  And field Periode Pendanaan memiliki border merah

**Scenario F002-02.3 Negative: Validasi periode duplikat**

Scenario: Validasi periode duplikat  
  Given baris input inline sedang tampil  
  And sudah ada periode "2026" di database  
  When pengguna mengetik "2026" pada field Periode Pendanaan  
  Then sistem menampilkan pesan error "Tahun sudah ada sebelumnya"  
  And field Periode Pendanaan memiliki border merah  
  And tombol simpan (✓) tetap disabled

**Scenario F002-02.4 Negative: Validasi tanggal overlap dengan periode lain**

Scenario: Validasi tanggal overlap dengan periode lain  
  Given baris input inline sedang tampil  
  And sudah ada periode "2026" dengan tanggal 23 Feb 2026 \- 31 Des 2026  
  When pengguna mengisi:  
    | Field | Value |  
    | Periode Pendanaan | 2027 |  
    | Tanggal Mulai | 18/05/2026 |  
    | Tanggal Berakhir | 31/05/2026 |  
  Then sistem menampilkan alert error "Tanggal yang Anda masukkan berselisihan dengan periode lainnya."  
  And tombol simpan (✓) tetap disabled

**Scenario F002-02.5 Positive: Membatalkan penambahan**

Scenario: Membatalkan penambahan periode  
  Given baris input inline sedang tampil  
  When pengguna klik tombol batal (×)  
  Then baris input menghilang  
  And semua field direset ke kosong  
  And tidak ada data yang disimpan

---

**AC F002-03: Menghapus periode pendanaan**

**Scenario F002-03.1 Positive: Menghapus periode yang tidak memiliki sumber pendanaan**

Scenario: Menghapus periode yang tidak memiliki sumber pendanaan  
  Given pengguna berada di halaman Setting Periode Pendanaan  
  And periode "2025" tidak memiliki data sumber pendanaan  
  When pengguna klik tombol hapus (🗑️) pada baris periode "2025"  
  Then sistem menampilkan modal konfirmasi  
  And modal menampilkan pesan "Apakah Anda yakin ingin menghapus data Periode Pendanaan "2025"? Karena data yang telah dihapus tidak dapat dikembalikan lagi."  
  When pengguna klik tombol "Hapus"  
  Then sistem menghapus data  
  And modal tertutup  
  And sistem menampilkan alert "Berhasil menghapus data"

**Scenario F002-03.2 Negative: Tidak bisa menghapus periode yang memiliki sumber pendanaan**

Scenario: Tidak bisa menghapus periode yang memiliki sumber pendanaan  
  Given pengguna berada di halaman Setting Periode Pendanaan  
  And periode "2026" sudah memiliki data sumber pendanaan  
  When pengguna klik tombol hapus (🗑️) pada baris periode "2026"  
  Then sistem TIDAK menampilkan modal konfirmasi  
  And sistem menampilkan alert error "Periode Pendanaan tidak bisa dihapus karena sudah memiliki Data Sumber Pendanaan."

---

**AC F002-04: Status periode dihitung otomatis**

**Scenario F002-04.1 Positive: Status Aktif**

Scenario: Status periode Aktif  
  Given tanggal hari ini adalah 25 Mei 2026  
  And periode "2026" memiliki tanggal 23 Feb 2026 \- 31 Des 2026  
  When pengguna melihat tabel periode pendanaan  
  Then periode "2026" menampilkan status "Aktif" dengan badge hijau

**Scenario F002-04.2 Positive: Status Tidak Aktif**

Scenario: Status periode Tidak Aktif  
  Given tanggal hari ini adalah 25 Mei 2026  
  And periode "2025" memiliki tanggal 01 Jun 2025 \- 31 Jan 2026  
  When pengguna melihat tabel periode pendanaan  
  Then periode "2025" menampilkan status "Tidak Aktif" dengan badge merah

#### **5\. Open Questions / Dependencies**

* **Q1 (Status Calculation):** Apakah status "Aktif" dihitung berdasarkan tanggal hari ini berada dalam rentang periode, atau ada logic lain?  
* **Q2 (Multiple Active):** Apakah boleh ada lebih dari satu periode dengan status "Aktif" secara bersamaan?  
* **Q3 (Edit Constraint):** Apakah periode yang sudah memiliki sumber pendanaan masih bisa diedit? Field mana saja yang bisa diedit?

---

### **\[LITABMAS\] \- Sumber Pendanaan & Penentuan Tahapan Kegiatan**

**Status:** Existing

#### **1\. Narasi Bisnis**

**Latar Belakang:** Sumber Pendanaan adalah entitas yang mendefinisikan asal dana untuk kegiatan penelitian/pengabdian. Setiap sumber pendanaan terkait dengan satu periode pendanaan dan memiliki konfigurasi tahapan kegiatan yang akan dilalui oleh proposal.

Fitur ini memungkinkan Admin LPPM untuk:

* Mendaftarkan berbagai sumber pendanaan (internal kampus, hibah eksternal, dll)  
* Menentukan tahapan kegiatan mana yang aktif untuk setiap sumber pendanaan  
* Mengatur batas toleransi similarity dan AI untuk deteksi plagiarisme

**Hipotesis / Expected Outcome:**

* Admin dapat mengelola multiple sumber pendanaan dengan konfigurasi berbeda  
* Tahapan kegiatan dapat disesuaikan per sumber pendanaan  
* Proses seleksi proposal lebih fleksibel sesuai kebutuhan masing-masing sumber dana

**Dampak jika tidak dibuat:**

* Tidak ada fleksibilitas dalam mengelola berbagai jenis pendanaan  
* Semua proposal harus melalui tahapan yang sama  
* Kesulitan dalam tracking dana dari berbagai sumber

#### **2\. User Stories**

Sebagai **Admin LPPM**, saya ingin **menambah sumber pendanaan baru** dengan detail lengkap, agar **dana dapat dialokasikan untuk kegiatan LITABMAS**.

Sebagai **Admin LPPM**, saya ingin **memilih tahapan kegiatan** yang aktif untuk setiap sumber pendanaan, agar **proses seleksi sesuai dengan kebijakan pemberi dana**.

Sebagai **Admin LPPM**, saya ingin **mengatur batas similarity dan AI**, agar **proposal yang masuk memenuhi standar orisinalitas**.

Sebagai **Admin LPPM**, saya ingin **melihat detail sumber pendanaan** beserta tahapan yang aktif, agar **dapat memverifikasi konfigurasi**.

Sebagai **Admin LPPM**, saya ingin **memfilter sumber pendanaan berdasarkan kategori**, agar **mudah menemukan data yang dicari**.

#### **3\. Key Data Dictionary**

##### **3.1 Halaman List Sumber Pendanaan**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| No | `row_number` | Integer | Ya | Auto-generated |
| Periode Pendanaan | `periode_id` | Integer | Ya | Foreign key ke Setting Periode Pendanaan |
| Nama Sumber Pendanaan | `nama_sumber` | String (255) | Ya | Nama sumber dana |
| Pengelola Pendanaan | `pengelola_id` | Integer | Ya | Unit pengelola (Universitas/Fakultas) |
| Kategori Pendanaan | `kategori` | Enum | Ya | Internal Kampus / Eksternal Kampus |
| Total Pendanaan | `total_pendanaan` | Decimal | Ya | Format Rupiah |
| Filter Kategori | `filter_kategori` | Enum | Tidak | Filter: Semua / Internal Kampus / Eksternal Kampus |

##### **3.2 Form Tambah/Edit Sumber Pendanaan**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Periode Pendanaan | `periode_id` | Integer | Ya\* | Dropdown dari Setting Periode Pendanaan, tampilkan "(Periode Aktif)" untuk periode aktif |
| Nama Sumber Pendanaan | `nama_sumber` | String (255) | Ya\* | Wajib diisi |
| Pengelola Pendanaan | `pengelola_id` | Integer | Ya\* | Dropdown unit (Universitas, Fakultas, dll) |
| Kategori Pendanaan | `kategori` | Enum | Ya\* | Internal Kampus / Eksternal Kampus |
| Total Pendanaan | `total_pendanaan` | Decimal | Ya\* | Format angka, tampilkan dengan separator ribuan |
| Maksimal Nilai Similarity (%) | `max_similarity` | Decimal | Ya\* | 0-100, helper: "Maksimal toleransi similarity dihitung dalam persen" |
| Maksimal Nilai AI (%) | `max_ai` | Decimal | Ya\* | 0-100, helper: "Maksimal toleransi AI dihitung dalam persen" |

##### **3.3 Tahapan Kegiatan (Checkbox)**

| No | Tahapan Kegiatan | Wajib? | Dependency |
| ----- | ----- | ----- | ----- |
| 1 | Pendaftaran | Ya | \- |
| 2 | Seleksi Administrasi | Ya | \- |
| 3 | Pengumuman Administrasi | Tidak | \- |
| 4 | Peninjauan Proposal | Tidak | \- |
| 5 | Penentuan Nominasi | Tidak | \- |
| 6 | Pengumuman Nominasi | Tidak | Jika dicentang → otomatis centang "Penentuan Nominasi" |
| 7 | Penilaian Hasil Presentasi | Tidak | Jika dicentang → otomatis centang "Peninjauan Proposal" |
| 8 | Penentuan Pendanaan | Ya | \- |
| 9 | Pengumuman Lolos Pendanaan | Tidak | \- |
| 10 | Pelaksanaan Penelitian/Pengabdian | Tidak | \- |
| 11 | Pengumpulan Laporan Antara | Tidak | Jika dicentang → otomatis centang "Peninjauan Proposal" |
| 12 | Pengumpulan Luaran | Ya | \- |
| 13 | Batas Publikasi | Ya | \- |

#### **4\. Acceptance Criteria & Gherkin Scenarios**

##### **Fitur: Sumber Pendanaan & Penentuan Tahapan Kegiatan**

---

**AC F003-01: Halaman list sumber pendanaan tampil dengan komponen lengkap**

**Scenario F003-01.1 Positive: Halaman list tampil dengan data**

Scenario: Halaman list sumber pendanaan tampil dengan data  
  Given pengguna sudah login sebagai "Admin LPPM"  
  And terdapat 7 data sumber pendanaan di database  
  When pengguna mengakses menu Pendanaan \> Sumber Pendanaan & Penentuan Tahapan Kegiatan  
  Then sistem menampilkan breadcrumb yang sesuai  
  And sistem menampilkan judul halaman "Sumber Pendanaan & Penentuan Tahapan Kegiatan"  
  And sistem menampilkan tombol "Tambah Data"  
  And sistem menampilkan search box dan filter kategori  
  And sistem menampilkan tabel dengan kolom: No, Periode Pendanaan, Nama Sumber Pendanaan, Pengelola Pendanaan, Kategori Pendanaan, Total Pendanaan, Aksi  
  And kolom Aksi memiliki tombol: View (👁️), Edit (✏️), Delete (🗑️)

---

**AC F003-02: Form tambah sumber pendanaan berfungsi dengan benar**

**Scenario F003-02.1 Positive: Menambah sumber pendanaan berhasil**

Scenario: Menambah sumber pendanaan berhasil  
  Given pengguna berada di halaman list sumber pendanaan  
  When pengguna klik tombol "Tambah Data"  
  Then sistem menampilkan halaman form "Tambah Sumber Pendanaan & Penentuan Tahapan Kegiatan"  
  And form memiliki tombol "Kembali" dan "Simpan"  
  When pengguna mengisi semua field wajib  
  And pengguna memilih tahapan kegiatan yang diinginkan  
  And pengguna klik tombol "Simpan"  
  Then sistem menyimpan data  
  And sistem redirect ke halaman list  
  And sistem menampilkan alert "Berhasil menambahkan data"

**Scenario F003-02.2 Negative: Enter key tidak boleh submit form**

Scenario: Enter key tidak boleh submit form  
  Given pengguna berada di halaman form tambah sumber pendanaan  
  When pengguna menekan tombol Enter pada keyboard di field input  
  Then form TIDAK ter-submit  
  And pengguna tetap berada di halaman form

---

**AC F003-03: Dependency tahapan kegiatan berfungsi otomatis**

**Scenario F003-03.1 Positive: Centang Pengumuman Nominasi otomatis centang Penentuan Nominasi**

Scenario: Centang Pengumuman Nominasi otomatis centang Penentuan Nominasi  
  Given pengguna berada di halaman form sumber pendanaan  
  And checkbox "Penentuan Nominasi" tidak tercentang  
  When pengguna mencentang checkbox "Pengumuman Nominasi"  
  Then checkbox "Penentuan Nominasi" otomatis tercentang

**Scenario F003-03.2 Positive: Centang Penilaian Hasil Presentasi otomatis centang Peninjauan Proposal**

Scenario: Centang Penilaian Hasil Presentasi otomatis centang Peninjauan Proposal  
  Given pengguna berada di halaman form sumber pendanaan  
  And checkbox "Peninjauan Proposal" tidak tercentang  
  When pengguna mencentang checkbox "Penilaian Hasil Presentasi"  
  Then checkbox "Peninjauan Proposal" otomatis tercentang

**Scenario F003-03.3 Positive: Centang Pengumpulan Laporan Antara otomatis centang Peninjauan Proposal**

Scenario: Centang Pengumpulan Laporan Antara otomatis centang Peninjauan Proposal  
  Given pengguna berada di halaman form sumber pendanaan  
  And checkbox "Peninjauan Proposal" tidak tercentang  
  When pengguna mencentang checkbox "Pengumpulan Laporan Antara"  
  Then checkbox "Peninjauan Proposal" otomatis tercentang

---

**AC F003-04: Tahapan wajib tidak bisa di-uncheck**

**Scenario F003-04.1 Positive: Tahapan wajib selalu tercentang dan disabled**

Scenario: Tahapan wajib selalu tercentang dan disabled  
  Given pengguna berada di halaman form sumber pendanaan  
  Then checkbox untuk tahapan berikut dalam keadaan checked dan disabled:  
    | Tahapan |  
    | Pendaftaran |  
    | Seleksi Administrasi |  
    | Penentuan Pendanaan |  
    | Pengumpulan Luaran |  
    | Batas Publikasi |  
  And pengguna tidak dapat meng-uncheck tahapan tersebut

---

**AC F003-05: Halaman detail menampilkan tahapan yang dipilih**

**Scenario F003-05.1 Positive: Detail menampilkan semua tahapan jika semua dicentang**

Scenario: Detail menampilkan semua tahapan jika semua dicentang  
  Given sumber pendanaan "Donatur PT Foxtrot" memiliki semua 13 tahapan aktif  
  When pengguna klik tombol View (👁️) pada sumber pendanaan tersebut  
  Then sistem menampilkan halaman detail  
  And tabel Tahapan Kegiatan menampilkan 13 baris tahapan

**Scenario F003-05.2 Positive: Detail menampilkan sebagian tahapan jika hanya beberapa dicentang**

Scenario: Detail menampilkan sebagian tahapan jika hanya beberapa dicentang  
  Given sumber pendanaan "Sumber Pendanaan 5 Tahapan" hanya memiliki 5 tahapan wajib aktif  
  When pengguna klik tombol View (👁️) pada sumber pendanaan tersebut  
  Then sistem menampilkan halaman detail  
  And tabel Tahapan Kegiatan hanya menampilkan 5 baris tahapan:  
    | No | Tahapan |  
    | 1 | Pendaftaran |  
    | 2 | Seleksi Administrasi |  
    | 3 | Penentuan Pendanaan |  
    | 4 | Pengumpulan Luaran |  
    | 5 | Batas Publikasi |

---

**AC F003-06: Filter kategori pendanaan berfungsi**

**Scenario F003-06.1 Positive: Filter Internal Kampus**

Scenario: Filter Internal Kampus  
  Given pengguna berada di halaman list sumber pendanaan  
  And terdapat data dengan kategori Internal Kampus dan Eksternal Kampus  
  When pengguna memilih filter "Internal Kampus"  
  Then tabel hanya menampilkan sumber pendanaan dengan kategori "Internal Kampus"  
  And sumber pendanaan dengan kategori "Eksternal Kampus" disembunyikan

#### **5\. Open Questions / Dependencies**

* **Q1 (Pengelola Source):** Dari mana data Pengelola Pendanaan diambil? Apakah dari master unit di SIAKAD?  
* **Q2 (Edit Tahapan):** Jika sumber pendanaan sudah memiliki klaster/proposal, apakah tahapan masih bisa diubah?  
* **Q3 (Delete Constraint):** Apa saja kondisi yang mencegah penghapusan sumber pendanaan?

#### **6\. Integrasi SIMKERMA (Lookup MoU/MoA) — SIMKERMA → LITABMAS**

Ketika Kategori Pendanaan \= **Kerjasama Kelembagaan (MoU)**, form Sumber Pendanaan menampilkan field dinamis **Nomor MoU/MoA**, **Nama Mitra**, dan **Durasi Kerjasama** (Tanggal Awal Berlaku \+ Tanggal Akhir Kerjasama). Field Nomor MoU/MoA mengacu pada dokumen kerjasama yang terdaftar di **SIMKERMA** (badge "SIMKERMA Sync" pada form).

Admin LPPM dapat melakukan **lookup/autofill** dari kerjasama SIMKERMA, sehingga Nomor MoU/MoA, Nama Mitra, dan periode terisi otomatis tanpa input manual. Hanya kerjasama SIMKERMA yang memilih salah satu dari **5 Bentuk Kerjasama linkable LITABMAS** yang muncul sebagai opsi lookup.

| Field LITABMAS (Sumber Pendanaan) | Sumber: SIMKERMA (Kerjasama) |
| ----- | ----- |
| Nomor MoU/MoA | Nomor Dokumen Kerjasama |
| Nama Mitra | Mitra |
| Tanggal Awal Berlaku / Tanggal Akhir Kerjasama | Durasi Kerjasama |

**Lihat juga:** PRD-SIMKERMA — EPIC 7 Integrasi LITABMAS, Story **"\[SIMKERMA\] \- Hubungkan Kerjasama ke LITABMAS"** (gerbang kelayakan: sub-fitur F-007.6 Penanda Bentuk Kerjasama Linkable LITABMAS). Detail mekanisme dikelola pada spec terpisah.

---

## **EPIC 2 — Data Referensi dan Master Data**

### **\[LITABMAS\] \- Data Referensi \- Bidang Ilmu**

**Status:** Existing

#### **1\. Narasi Bisnis**

**Latar Belakang:** Bidang Ilmu adalah data referensi yang mendefinisikan ruang lingkup pengetahuan atau disiplin ilmu yang menjadi fokus kegiatan penelitian dan pengabdian masyarakat. Data ini digunakan saat dosen mengajukan proposal untuk mengkategorikan penelitian/pengabdian mereka.

Data Bidang Ilmu bersumber dari **modul Kepegawaian** yang sudah memiliki master data bidang ilmu sesuai standar. Untuk menjaga konsistensi data antar modul, Admin LPPM perlu melakukan sinkronisasi data dari modul Kepegawaian.

**Hipotesis / Expected Outcome:**

* Data bidang ilmu di modul LITABMAS selalu konsisten dengan modul Kepegawaian  
* Admin tidak perlu input manual data bidang ilmu satu per satu  
* Proses sinkronisasi dapat dilakukan dengan mudah dan cepat

**Dampak jika tidak dibuat:**

* Inkonsistensi data bidang ilmu antar modul  
* Kesulitan dalam pelaporan dan integrasi data  
* Beban kerja admin untuk maintenance data manual

#### **2\. User Stories**

Sebagai **Admin LPPM**, saya ingin **melihat daftar semua bidang ilmu** yang tersedia di sistem, agar **saya dapat memastikan data referensi sudah lengkap**.

Sebagai **Admin LPPM**, saya ingin **mencari bidang ilmu tertentu** dari daftar, agar **saya dapat dengan cepat menemukan data yang dicari**.

Sebagai **Admin LPPM**, saya ingin **melakukan sinkronisasi data bidang ilmu dari modul Kepegawaian**, agar **data di LITABMAS selalu up-to-date dengan sumber data utama**.

Sebagai **Admin LPPM**, saya ingin **mendapat konfirmasi sebelum sinkronisasi** dilakukan, agar **saya tidak melakukan sinkronisasi secara tidak sengaja**.

Sebagai **Admin LPPM**, saya ingin **mendapat notifikasi ketika sinkronisasi berhasil atau gagal**, agar **saya tahu status proses yang dilakukan**.

#### **3\. Key Data Dictionary**

##### **3.1 Tabel Bidang Ilmu**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| No (Urutan) | `row_number` | Integer | Ya | Auto-generated, urutan tampil di tabel |
| Nama Bidang Ilmu | `nama_bidang_ilmu` | String (255) | Ya | Nama bidang ilmu dari modul Kepegawaian |
| ID Bidang Ilmu | `id_bidang_ilmu` | Integer/UUID | Ya | Primary key, dari modul Kepegawaian |
| Status | `status` | Enum (active, inactive) | Ya | Default: active. Untuk soft delete |
| Tanggal Sinkronisasi | `synced_at` | Datetime | Ya | Timestamp terakhir data di-sync |

##### **3.2 Filter & Pagination**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Search Input | `search_query` | String | Tidak | Pencarian berdasarkan nama bidang ilmu, case-insensitive |
| Page Size | `page_size` | Integer | Ya | Default: 10\. Options: 10, 25, 50, 100 |
| Current Page | `current_page` | Integer | Ya | Default: 1\. Min: 1 |
| Sort Column | `sort_by` | String | Ya | Default: "nama\_bidang\_ilmu" |
| Sort Direction | `sort_dir` | Enum (asc, desc) | Ya | Default: "asc" |

#### **4\. Acceptance Criteria & Gherkin Scenarios**

##### **Fitur: Data Referensi \- Bidang Ilmu**

---

**AC F010-01: Sistem menampilkan halaman Bidang Ilmu dengan komponen lengkap**

**Scenario F010-01.1 Positive: Halaman Bidang Ilmu tampil dengan data**

Scenario: Halaman Bidang Ilmu tampil dengan data  
  Given pengguna sudah login sebagai "Admin LPPM"  
  And terdapat 438 data bidang ilmu di database  
  When pengguna mengakses menu Data Referensi \> Bidang Ilmu  
  Then sistem menampilkan breadcrumb "Data Referensi \> Bidang Ilmu"  
  And sistem menampilkan judul halaman "Bidang Ilmu"  
  And sistem menampilkan tombol "Sinkronisasi Data"  
  And sistem menampilkan alert info tentang sinkronisasi  
  And sistem menampilkan search box dengan placeholder "Cari data..."  
  And sistem menampilkan tabel dengan kolom "No" dan "Nama Bidang Ilmu"  
  And sistem menampilkan 10 data pertama di tabel  
  And sistem menampilkan pagination "Menampilkan 1-10 dari total 438 data"

**Scenario F010-01.2 Negative: Halaman Bidang Ilmu tanpa data**

Scenario: Halaman Bidang Ilmu tanpa data  
  Given pengguna sudah login sebagai "Admin LPPM"  
  And tidak ada data bidang ilmu di database  
  When pengguna mengakses menu Data Referensi \> Bidang Ilmu  
  Then sistem menampilkan tabel kosong  
  And sistem menampilkan pesan "Tidak ada data bidang ilmu"  
  And sistem menampilkan alert info untuk melakukan sinkronisasi

---

**AC F010-02: Pencarian bidang ilmu berfungsi dengan benar**

**Scenario F010-02.1 Positive: Pencarian menemukan hasil**

Scenario: Pencarian menemukan hasil  
  Given pengguna berada di halaman Bidang Ilmu  
  And terdapat data "Matematika", "Fisika", "Kimia" di database  
  When pengguna mengetik "Matematika" di search box  
  Then sistem memfilter tabel hanya menampilkan data yang mengandung "Matematika"  
  And pagination diperbarui sesuai jumlah hasil pencarian

**Scenario F010-02.2 Negative: Pencarian tidak menemukan hasil**

Scenario: Pencarian tidak menemukan hasil  
  Given pengguna berada di halaman Bidang Ilmu  
  When pengguna mengetik "XYZ123ABC" di search box  
  Then sistem menampilkan tabel kosong  
  And sistem menampilkan pesan "Tidak ada data yang sesuai dengan pencarian"

---

**AC F010-03: Sorting tabel berfungsi dengan benar**

**Scenario F010-03.1 Positive: Sorting ascending**

Scenario: Sorting ascending berdasarkan nama  
  Given pengguna berada di halaman Bidang Ilmu  
  And kolom "Nama Bidang Ilmu" dalam keadaan default (ascending)  
  When pengguna klik header kolom "Nama Bidang Ilmu"  
  Then data diurutkan secara descending (Z-A)  
  And icon sort berubah menjadi panah ke bawah

**Scenario F010-03.2 Positive: Sorting descending**

Scenario: Sorting descending berdasarkan nama  
  Given pengguna berada di halaman Bidang Ilmu  
  And kolom "Nama Bidang Ilmu" dalam keadaan descending  
  When pengguna klik header kolom "Nama Bidang Ilmu"  
  Then data diurutkan secara ascending (A-Z)  
  And icon sort berubah menjadi panah ke atas

---

**AC F010-04: Pagination berfungsi dengan benar**

**Scenario F010-04.1 Positive: Navigasi ke halaman berikutnya**

Scenario: Navigasi ke halaman berikutnya  
  Given pengguna berada di halaman Bidang Ilmu halaman 1  
  And total data adalah 438  
  When pengguna klik tombol "Next" atau nomor halaman "2"  
  Then sistem menampilkan data halaman 2 (data 11-20)  
  And pagination diperbarui menjadi "Menampilkan 11-20 dari total 438 data"  
  And tombol "Previous" menjadi aktif

**Scenario F010-04.2 Positive: Mengubah jumlah baris per halaman**

Scenario: Mengubah jumlah baris per halaman  
  Given pengguna berada di halaman Bidang Ilmu  
  And page size adalah 10  
  When pengguna mengubah dropdown page size menjadi "25 Baris"  
  Then sistem menampilkan 25 data per halaman  
  And pagination diperbarui sesuai jumlah baris baru  
  And pengguna kembali ke halaman 1

**Scenario F010-04.3 Negative: Tombol Previous disabled di halaman pertama**

Scenario: Tombol Previous disabled di halaman pertama  
  Given pengguna berada di halaman Bidang Ilmu halaman 1  
  Then tombol "Previous" dalam keadaan disabled  
  And pengguna tidak dapat klik tombol "Previous"

---

**AC F010-05: Modal konfirmasi sinkronisasi muncul**

**Scenario F010-05.1 Positive: Modal konfirmasi tampil**

Scenario: Modal konfirmasi tampil saat klik Sinkronisasi Data  
  Given pengguna berada di halaman Bidang Ilmu  
  When pengguna klik tombol "Sinkronisasi Data"  
  Then sistem menampilkan modal konfirmasi  
  And modal menampilkan judul "Sinkronisasi Bidang Ilmu"  
  And modal menampilkan pesan "Apakah Anda yakin mensinkronisasi data bidang ilmu dari modul kepegawaian?"  
  And modal menampilkan tombol "Batal" dan "Ya"

**Scenario F010-05.2 Positive: Menutup modal dengan tombol Batal**

Scenario: Menutup modal dengan tombol Batal  
  Given modal konfirmasi sinkronisasi sedang terbuka  
  When pengguna klik tombol "Batal"  
  Then modal tertutup  
  And tidak ada perubahan data

**Scenario F010-05.3 Positive: Menutup modal dengan klik di luar modal**

Scenario: Menutup modal dengan klik di luar modal  
  Given modal konfirmasi sinkronisasi sedang terbuka  
  When pengguna klik area di luar modal (overlay)  
  Then modal tertutup  
  And tidak ada perubahan data

---

**AC F010-06: Proses sinkronisasi berhasil**

**Scenario F010-06.1 Positive: Sinkronisasi berhasil**

Scenario: Sinkronisasi berhasil  
  Given modal konfirmasi sinkronisasi sedang terbuka  
  And modul Kepegawaian dapat diakses  
  When pengguna klik tombol "Ya"  
  Then modal tertutup  
  And sistem melakukan sinkronisasi data dari modul Kepegawaian  
  And sistem menampilkan alert sukses "Berhasil sinkronisasi data"  
  And data di tabel diperbarui sesuai hasil sinkronisasi  
  And alert info tentang sinkronisasi disembunyikan

**Scenario F010-06.2 Negative: Sinkronisasi gagal karena koneksi**

Scenario: Sinkronisasi gagal karena koneksi  
  Given modal konfirmasi sinkronisasi sedang terbuka  
  And modul Kepegawaian tidak dapat diakses (timeout/error)  
  When pengguna klik tombol "Ya"  
  Then modal tertutup  
  And sistem menampilkan alert error "Gagal sinkronisasi data. Silakan coba lagi."  
  And data di tabel tidak berubah

---

**AC F010-07: Alert dapat ditutup oleh pengguna**

**Scenario F010-07.1 Positive: Menutup alert info**

Scenario: Menutup alert info  
  Given alert info tentang sinkronisasi sedang tampil  
  When pengguna klik tombol close (×) pada alert  
  Then alert info disembunyikan

**Scenario F010-07.2 Positive: Alert sukses otomatis hilang**

Scenario: Alert sukses otomatis hilang setelah beberapa detik  
  Given alert sukses "Berhasil sinkronisasi data" sedang tampil  
  When 5 detik berlalu  
  Then alert sukses otomatis disembunyikan

#### **5\. Open Questions / Dependencies**

* **Q1 (Business Logic):** Apakah Admin LPPM nantinya bisa menambah/edit/hapus bidang ilmu secara manual, atau hanya melalui sinkronisasi?  
* **Q2 (Standar Data):** Apakah data bidang ilmu mengacu pada standar tertentu (klasifikasi DIKTI/Kemdikbud)?  
* **Q3 (Mekanisme Sync):** Bagaimana mekanisme sinkronisasi yang digunakan?  
  * **Opsi A:** Replace All \- Hapus semua, masukkan data baru  
  * **Opsi B:** Upsert \- Update yang ada, tambah yang baru, tidak hapus  
  * **Opsi C (Rekomendasi):** Smart Sync \- Update yang ada, tambah yang baru, soft delete yang tidak ada di sumber  
* **Q4 (Dependency):** Endpoint API modul Kepegawaian untuk mengambil data bidang ilmu?  
* **Q5 (Referential Integrity):** Bagaimana penanganan jika bidang ilmu yang sudah dipakai di proposal dihapus dari sumber?

---

*Dokumen ini adalah living document dan akan diupdate seiring perkembangan fitur.*

---

### **\[LITABMAS\] \- Data Referensi \- Tahapan Kegiatan**

**Status:** Existing

#### **1\. Narasi Bisnis**

**Latar Belakang:** Tahapan Kegiatan adalah data referensi yang mendefinisikan urutan proses/fase dalam siklus kegiatan penelitian dan pengabdian masyarakat. Data ini digunakan saat Admin LPPM mengkonfigurasi **sumber pendanaan** untuk menentukan tahapan apa saja yang akan dilalui oleh proposal.

Tahapan standar meliputi:

1. Pendaftaran  
2. Seleksi Administrasi  
3. Pengumuman Administrasi  
4. Peninjauan Proposal  
5. Penentuan Nominasi  
6. Pengumuman Nominasi  
7. Penilaian Hasil Presentasi  
8. Penentuan Pendanaan  
9. Pengumuman Lolos Pendanaan  
10. Pelaksanaan Penelitian/Pengabdian  
11. Pengumpulan Laporan Antara  
12. Pengumpulan Luaran  
13. Batas Publikasi

**Hipotesis / Expected Outcome:**

* Admin LPPM dapat melihat daftar tahapan kegiatan yang tersedia  
* Tahapan ini menjadi referensi saat konfigurasi sumber pendanaan  
* Konsistensi penamaan tahapan di seluruh sistem

**Dampak jika tidak dibuat:**

* Tidak ada standarisasi tahapan kegiatan  
* Kesulitan dalam tracking progress proposal  
* Inkonsistensi pelaporan antar sumber pendanaan

#### **2\. User Stories**

Sebagai **Admin LPPM**, saya ingin **melihat daftar semua tahapan kegiatan** yang tersedia di sistem, agar **saya dapat memahami alur proses penelitian/pengabdian**.

Sebagai **Admin LPPM**, saya ingin **mencari tahapan kegiatan tertentu** dari daftar, agar **saya dapat dengan cepat menemukan tahapan yang dicari**.

Sebagai **Admin LPPM**, saya ingin **mengurutkan daftar tahapan kegiatan**, agar **saya dapat melihat data sesuai kebutuhan**.

#### **3\. Key Data Dictionary**

##### **3.1 Tabel Tahapan Kegiatan**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| No (Urutan) | `row_number` | Integer | Ya | Auto-generated, urutan tampil di tabel |
| Tahapan Kegiatan | `nama_tahapan` | String (255) | Ya | Nama tahapan kegiatan |
| ID Tahapan | `id_tahapan` | Integer/UUID | Ya | Primary key |
| Urutan Default | `urutan` | Integer | Ya | Urutan default tahapan dalam alur proses |
| Status | `status` | Enum (active, inactive) | Ya | Default: active |

##### **3.2 Filter & Pagination**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Search Input | `search_query` | String | Tidak | Pencarian berdasarkan nama tahapan, case-insensitive |
| Page Size | `page_size` | Integer | Ya | Default: 20\. Options: 10, 20, 50, 100 |
| Current Page | `current_page` | Integer | Ya | Default: 1\. Min: 1 |
| Sort Column | `sort_by` | String | Ya | Default: "nama\_tahapan" |
| Sort Direction | `sort_dir` | Enum (asc, desc) | Ya | Default: "asc" |

#### **4\. Acceptance Criteria & Gherkin Scenarios**

##### **Fitur: Data Referensi \- Tahapan Kegiatan**

---

**AC F011-01: Sistem menampilkan halaman Tahapan Kegiatan dengan komponen lengkap**

**Scenario F011-01.1 Positive: Halaman Tahapan Kegiatan tampil dengan data**

Scenario: Halaman Tahapan Kegiatan tampil dengan data  
  Given pengguna sudah login sebagai "Admin LPPM"  
  And terdapat 13 data tahapan kegiatan di database  
  When pengguna mengakses menu Data Referensi \> Tahapan Kegiatan  
  Then sistem menampilkan breadcrumb "Data Referensi \> Tahapan Kegiatan"  
  And sistem menampilkan judul halaman "Tahapan Kegiatan"  
  And sistem menampilkan alert info "Daftar Tahapan Kegiatan ini akan digunakan untuk penentuan tahapan pada sumber pendanaan"  
  And sistem menampilkan search box dengan placeholder "Cari data..."  
  And sistem menampilkan tabel dengan kolom "No" dan "Tahapan Kegiatan"  
  And sistem menampilkan semua 13 data tahapan  
  And sistem menampilkan pagination "Menampilkan 1-13 dari total 13 data"

**Scenario F011-01.2 Negative: Halaman Tahapan Kegiatan tanpa data**

Scenario: Halaman Tahapan Kegiatan tanpa data  
  Given pengguna sudah login sebagai "Admin LPPM"  
  And tidak ada data tahapan kegiatan di database  
  When pengguna mengakses menu Data Referensi \> Tahapan Kegiatan  
  Then sistem menampilkan tabel kosong  
  And sistem menampilkan pesan "Tidak ada data tahapan kegiatan"

---

**AC F011-02: Pencarian tahapan kegiatan berfungsi dengan benar**

**Scenario F011-02.1 Positive: Pencarian menemukan hasil**

Scenario: Pencarian menemukan hasil  
  Given pengguna berada di halaman Tahapan Kegiatan  
  And terdapat data "Pendaftaran", "Penentuan Pendanaan", "Pengumuman Lolos Pendanaan"  
  When pengguna mengetik "Pendanaan" di search box  
  Then sistem memfilter tabel hanya menampilkan data yang mengandung "Pendanaan"  
  And tabel menampilkan "Penentuan Pendanaan" dan "Pengumuman Lolos Pendanaan"  
  And nomor urut di-reset sesuai hasil filter

**Scenario F011-02.2 Negative: Pencarian tidak menemukan hasil**

Scenario: Pencarian tidak menemukan hasil  
  Given pengguna berada di halaman Tahapan Kegiatan  
  When pengguna mengetik "XYZ123" di search box  
  Then sistem menampilkan tabel kosong  
  And sistem menampilkan pesan "Tidak ada data yang sesuai dengan pencarian"

---

**AC F011-03: Sorting tabel berfungsi dengan benar**

**Scenario F011-03.1 Positive: Sorting ascending**

Scenario: Sorting ascending berdasarkan nama tahapan  
  Given pengguna berada di halaman Tahapan Kegiatan  
  And data ditampilkan dalam urutan ascending (A-Z)  
  When pengguna klik header kolom "Tahapan Kegiatan"  
  Then data diurutkan secara descending (Z-A)  
  And icon sort berubah menjadi panah ke bawah  
  And nomor urut di-reset sesuai urutan baru

**Scenario F011-03.2 Positive: Sorting descending**

Scenario: Sorting descending berdasarkan nama tahapan  
  Given pengguna berada di halaman Tahapan Kegiatan  
  And data ditampilkan dalam urutan descending (Z-A)  
  When pengguna klik header kolom "Tahapan Kegiatan"  
  Then data diurutkan secara ascending (A-Z)  
  And icon sort berubah menjadi panah ke atas

---

**AC F011-04: Alert info dapat ditutup**

**Scenario F011-04.1 Positive: Menutup alert info**

Scenario: Menutup alert info  
  Given alert info tentang tahapan kegiatan sedang tampil  
  When pengguna klik tombol close (×) pada alert  
  Then alert info disembunyikan

---

**AC F011-05: Halaman bersifat read-only (tidak ada aksi CRUD)**

**Scenario F011-05.1 Positive: Tidak ada tombol tambah/edit/hapus**

Scenario: Halaman tidak menampilkan tombol aksi CRUD  
  Given pengguna berada di halaman Tahapan Kegiatan  
  Then sistem tidak menampilkan tombol "Tambah"  
  And sistem tidak menampilkan tombol "Edit" pada setiap baris  
  And sistem tidak menampilkan tombol "Hapus" pada setiap baris  
  And halaman hanya berfungsi untuk melihat data

#### **5\. Open Questions / Dependencies**

* **Q1 (CRUD Capability):** Apakah Admin LPPM bisa menambah/edit/hapus tahapan kegiatan, atau ini data master yang sudah fixed dari sistem?  
* **Q2 (Urutan Tahapan):** Apakah urutan tahapan ini penting (sequential/harus berurutan) atau bisa digunakan secara fleksibel per sumber pendanaan?  
* **Q3 (Kustomisasi):** Apakah setiap sumber pendanaan bisa memilih subset dari tahapan ini, atau harus menggunakan semua tahapan?  
* **Q4 (Sumber Data):** Dari mana data tahapan kegiatan ini berasal? Apakah di-seed saat instalasi sistem atau di-manage oleh Super Admin?

---

*Dokumen ini adalah living document dan akan diupdate seiring perkembangan fitur.*

---

### **\[LITABMAS\] \- Data Referensi \- Tema Kegiatan**

**Status:** Existing

#### **1\. Narasi Bisnis**

**Latar Belakang:** Tema Kegiatan adalah data referensi yang mendefinisikan tema atau isu sentral yang menjadi fokus utama kegiatan penelitian atau pengabdian masyarakat. Berbeda dengan Bidang Ilmu (yang bersifat akademis/disiplin ilmu), Tema Kegiatan lebih bersifat tematik/program yang bisa disesuaikan dengan prioritas institusi.

Contoh tema kegiatan:

* Penelitian Dasar Terapan  
* Penelitian Unggulan Perguruan Tinggi  
* Penelitian Pengembangan Kurikulum Berbasis Merdeka Belajar  
* Penelitian Kolaboratif Dosen dan Mahasiswa  
* Penelitian Interdisipliner Berbasis Isu Strategis Nasional

**Hipotesis / Expected Outcome:**

* Admin LPPM dapat mengelola (CRUD) tema kegiatan sesuai kebutuhan institusi  
* Tema kegiatan dapat disesuaikan dengan program prioritas tahunan  
* Dosen dapat memilih tema yang relevan saat mengajukan proposal

**Dampak jika tidak dibuat:**

* Tidak ada kategorisasi tematik untuk proposal  
* Kesulitan dalam mengelompokkan dan melaporkan kegiatan berdasarkan tema  
* Tidak fleksibel mengikuti perubahan prioritas institusi

#### **2\. User Stories**

Sebagai **Admin LPPM**, saya ingin **menambah tema kegiatan baru**, agar **dosen dapat memilih tema tersebut saat mengajukan proposal**.

Sebagai **Admin LPPM**, saya ingin **mengedit nama tema kegiatan**, agar **saya dapat memperbaiki kesalahan penulisan atau menyesuaikan nama**.

Sebagai **Admin LPPM**, saya ingin **menghapus tema kegiatan yang tidak digunakan**, agar **daftar tema tetap relevan dan tidak membingungkan**.

Sebagai **Admin LPPM**, saya ingin **mencari tema kegiatan tertentu**, agar **saya dapat dengan cepat menemukan data yang dicari**.

Sebagai **Admin LPPM**, saya ingin **mendapat konfirmasi sebelum menghapus tema**, agar **saya tidak menghapus data secara tidak sengaja**.

#### **3\. Key Data Dictionary**

##### **3.1 Tabel Tema Kegiatan**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| No (Urutan) | `row_number` | Integer | Ya | Auto-generated, urutan tampil di tabel |
| Nama Tema Kegiatan | `nama_tema` | String (255) | Ya | Wajib diisi, tidak boleh kosong, tidak boleh duplikat |
| ID Tema | `id_tema` | Integer/UUID | Ya | Primary key, auto-generated |
| Status | `status` | Enum (active, inactive) | Ya | Default: active |
| Created At | `created_at` | Datetime | Ya | Timestamp saat data dibuat |
| Updated At | `updated_at` | Datetime | Ya | Timestamp saat data terakhir diupdate |

##### **3.2 Form Tambah/Edit (Inline)**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Input Nama Tema | `nama_tema` | String (255) | Ya\* | Wajib diisi. Min 3 karakter. Tidak boleh duplikat dengan tema lain. |

#### **4\. Acceptance Criteria & Gherkin Scenarios**

##### **Fitur: Data Referensi \- Tema Kegiatan**

---

**AC F012-01: Sistem menampilkan halaman Tema Kegiatan dengan komponen lengkap**

**Scenario F012-01.1 Positive: Halaman Tema Kegiatan tampil dengan data**

Scenario: Halaman Tema Kegiatan tampil dengan data  
  Given pengguna sudah login sebagai "Admin LPPM"  
  And terdapat 17 data tema kegiatan di database  
  When pengguna mengakses menu Data Referensi \> Tema Kegiatan  
  Then sistem menampilkan breadcrumb "Data Referensi \> Tema Kegiatan"  
  And sistem menampilkan judul halaman "Tema Kegiatan"  
  And sistem menampilkan tombol "Tambah Data"  
  And sistem menampilkan alert info tentang tema kegiatan  
  And sistem menampilkan search box  
  And sistem menampilkan tabel dengan kolom "No", "Nama Tema Kegiatan", dan "Aksi"  
  And setiap baris memiliki tombol Edit dan Hapus  
  And sistem menampilkan pagination

---

**AC F012-02: Admin dapat menambah tema kegiatan baru (inline)**

**Scenario F012-02.1 Positive: Menambah tema kegiatan berhasil**

Scenario: Menambah tema kegiatan berhasil  
  Given pengguna berada di halaman Tema Kegiatan  
  When pengguna klik tombol "Tambah Data"  
  Then sistem menampilkan baris baru di atas tabel dengan input field  
  And input field dalam keadaan fokus  
  When pengguna mengisi "Penelitian Berbasis Komunitas"  
  And pengguna klik tombol simpan (✓)  
  Then sistem menyimpan data tema kegiatan baru  
  And sistem menampilkan alert sukses "Berhasil menambahkan data"  
  And baris input kembali tersembunyi  
  And sistem kembali ke halaman pertama pagination  
  And data baru muncul di baris pertama tabel

**📌 Business Rule:** Setelah berhasil menambah data, sistem HARUS menampilkan data baru di **baris pertama halaman pertama** agar user langsung melihat hasil penambahannya. Sorting default setelah tambah data adalah berdasarkan waktu terbaru (created\_at DESC).

**Scenario F012-02.2 Negative: Menambah tema dengan nama kosong**

Scenario: Menambah tema dengan nama kosong  
  Given pengguna berada di halaman Tema Kegiatan  
  And baris tambah data sedang tampil  
  When pengguna mengosongkan input field  
  And pengguna klik tombol simpan (✓)  
  Then sistem tidak menyimpan data  
  And input field tetap fokus  
  And sistem menampilkan pesan error "Nama tema kegiatan wajib diisi"

**Scenario F012-02.3 Positive: Membatalkan tambah data**

Scenario: Membatalkan tambah data  
  Given pengguna berada di halaman Tema Kegiatan  
  And baris tambah data sedang tampil  
  When pengguna klik tombol batal (×)  
  Then baris tambah data disembunyikan  
  And input field dikosongkan  
  And tidak ada data yang disimpan

---

**AC F012-03: Admin dapat mengedit tema kegiatan (inline)**

**Scenario F012-03.1 Positive: Mengedit tema kegiatan berhasil**

Scenario: Mengedit tema kegiatan berhasil  
  Given pengguna berada di halaman Tema Kegiatan  
  And terdapat tema "Penelitian Dasar Terapan"  
  When pengguna klik tombol Edit (✏️) pada baris tersebut  
  Then cell nama berubah menjadi input field dengan nilai "Penelitian Dasar Terapan"  
  And tombol aksi berubah menjadi Simpan (✓) dan Batal (×)  
  When pengguna mengubah nilai menjadi "Penelitian Dasar dan Terapan"  
  And pengguna klik tombol simpan (✓)  
  Then sistem menyimpan perubahan  
  And sistem menampilkan alert sukses "Berhasil mengubah data"  
  And cell kembali menampilkan teks biasa dengan nilai baru  
  And tombol aksi kembali menjadi Edit dan Hapus  
  And posisi data tetap di baris yang sama (tidak berpindah)

**📌 Business Rule:** Setelah berhasil edit data, posisi data **tetap di baris yang sama** (tidak berpindah ke halaman lain). Ini berbeda dengan tambah data yang selalu muncul di baris pertama.

**Scenario F012-03.2 Positive: Membatalkan edit**

Scenario: Membatalkan edit  
  Given pengguna sedang mengedit tema "Penelitian Dasar Terapan"  
  When pengguna klik tombol batal (×)  
  Then cell kembali menampilkan nilai asli "Penelitian Dasar Terapan"  
  And tombol aksi kembali menjadi Edit dan Hapus  
  And tidak ada perubahan yang disimpan

---

**AC F012-04: Admin dapat menghapus tema kegiatan dengan konfirmasi**

**Scenario F012-04.1 Positive: Menghapus tema kegiatan berhasil**

Scenario: Menghapus tema kegiatan berhasil  
  Given pengguna berada di halaman Tema Kegiatan  
  And terdapat tema "tesssssss"  
  When pengguna klik tombol Hapus (🗑️) pada baris tersebut  
  Then sistem menampilkan modal konfirmasi  
  And modal menampilkan pesan "Apakah Anda yakin ingin menghapus tema kegiatan 'tesssssss'?"  
  When pengguna klik tombol "Hapus"  
  Then sistem menghapus data tema kegiatan  
  And modal tertutup  
  And sistem menampilkan alert sukses "Berhasil menghapus data"  
  And data tidak lagi muncul di tabel  
  And pengguna tetap di halaman pagination yang sama (kecuali halaman menjadi kosong)

**Scenario F012-04.2 Positive: Membatalkan hapus**

Scenario: Membatalkan hapus  
  Given modal konfirmasi hapus sedang terbuka  
  When pengguna klik tombol "Batal"  
  Then modal tertutup  
  And data tidak dihapus

**Scenario F012-04.3 Negative: Menghapus tema yang sudah digunakan di proposal**

Scenario: Menghapus tema yang sudah digunakan di proposal  
  Given tema "Penelitian Unggulan Perguruan Tinggi" sudah digunakan di 5 proposal  
  When pengguna mencoba menghapus tema tersebut  
  Then sistem menampilkan pesan error "Tema kegiatan tidak dapat dihapus karena sudah digunakan di 5 proposal"  
  And data tidak dihapus

---

**AC F012-05: Pencarian tema kegiatan berfungsi**

**Scenario F012-05.1 Positive: Pencarian menemukan hasil**

Scenario: Pencarian menemukan hasil  
  Given pengguna berada di halaman Tema Kegiatan  
  When pengguna mengetik "Kurikulum" di search box  
  Then sistem memfilter tabel hanya menampilkan tema yang mengandung "Kurikulum"

**Scenario F012-05.2 Negative: Pencarian tidak menemukan hasil**

Scenario: Pencarian tidak menemukan hasil  
  Given pengguna berada di halaman Tema Kegiatan  
  When pengguna mengetik "XYZ123" di search box  
  Then sistem menampilkan tabel kosong  
  And sistem menampilkan pesan "Tidak ada data yang sesuai dengan pencarian"

#### **5\. Open Questions / Dependencies**

* **Q1 (Duplikasi):** Apakah sistem perlu validasi duplikasi nama tema kegiatan?  
* **Q2 (Referential Integrity):** Bagaimana penanganan jika tema yang akan dihapus sudah digunakan di proposal? (Tolak hapus / Soft delete / Warning saja?)  
* **Q3 (Relasi):** Apakah tema kegiatan terkait dengan jenis pendanaan tertentu (Penelitian vs Pengabdian) atau bersifat universal?  
* **Q4 (Limit):** Apakah ada batasan jumlah maksimal tema kegiatan yang bisa dibuat?

---

*Dokumen ini adalah living document dan akan diupdate seiring perkembangan fitur.*

---

### **\[LITABMAS\] \- Data Referensi \- Hasil Akhir Kegiatan (Luaran & Outcome)**

**Status:** Existing

#### **1\. Narasi Bisnis**

**Latar Belakang:** Hasil Akhir Kegiatan adalah data referensi yang mendefinisikan jenis output yang dihasilkan dari kegiatan penelitian/pengabdian. Data ini terbagi menjadi 2 kategori:

1. **Luaran** \- Output langsung dari kegiatan (dokumen, draft, laporan)  
2. **Outcome** \- Hasil publikasi/HKI yang lebih formal (jurnal, paten, prosiding)

Data ini digunakan pada **penentuan klaster pendanaan** untuk menentukan target output yang harus dicapai oleh peneliti.

**Hipotesis / Expected Outcome:**

* Admin LPPM dapat mengelola data luaran dan outcome sesuai kebutuhan institusi  
* Klaster pendanaan dapat dikonfigurasi dengan target luaran/outcome yang jelas  
* Peneliti memahami ekspektasi output dari kegiatan mereka

**Dampak jika tidak dibuat:**

* Tidak ada standarisasi jenis output kegiatan  
* Kesulitan dalam menentukan target klaster pendanaan  
* Inkonsistensi pelaporan hasil kegiatan

#### **2\. User Stories**

**Tab Luaran:**

Sebagai **Admin LPPM**, saya ingin **menambah jenis luaran baru** secara inline, agar **dapat digunakan sebagai pilihan output kegiatan**.

Sebagai **Admin LPPM**, saya ingin **mengedit dan menghapus luaran** secara inline, agar **daftar luaran tetap relevan**.

**Tab Outcome:**

Sebagai **Admin LPPM**, saya ingin **menambah outcome dengan detail lengkap** (nama, jenis, kategori, batas pengumpulan) secara inline, agar **target output kegiatan terdefinisi dengan jelas**.

Sebagai **Admin LPPM**, saya ingin **mengedit dan menghapus outcome** secara inline, agar **data outcome tetap akurat**.

Sebagai **Admin LPPM**, saya ingin **memfilter outcome berdasarkan kategori**, agar **mudah menemukan outcome tertentu**.

Sebagai **Admin LPPM**, saya ingin **memilih "Lain-lain" pada jenis outcome dan mengisi custom value**, agar **dapat menambah jenis outcome yang belum ada di daftar**.

#### **3\. Key Data Dictionary**

##### **3.1 Tabel Luaran**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| No | `row_number` | Integer | Ya | Auto-generated |
| Nama Luaran | `nama_luaran` | String (255) | Ya\* | Wajib diisi, tidak boleh duplikat |
| ID Luaran | `id_luaran` | Integer/UUID | Ya | Primary key |

##### **3.2 Tabel Outcome**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| No | `row_number` | Integer | Ya | Auto-generated |
| Nama Outcome | `nama_outcome` | String (255) | Ya\* | Wajib diisi |
| Jenis Outcome | `jenis_outcome` | Enum/String | Ya\* | Pilih dari 31 opsi atau "Lain-lain" dengan custom input |
| Kategori Outcome | `kategori_outcome` | Enum | Ya\* | Publikasi / Paten/HKI / Publikasi dan Paten/HKI |
| Batas Pengumpulan | `batas_pengumpulan` | Enum | Ya\* | 1 Tahun / 2 Tahun / 3 Tahun |
| ID Outcome | `id_outcome` | Integer/UUID | Ya | Primary key |

##### **3.3 Referensi Jenis Outcome (31 pilihan \+ Lain-lain)**

| No | Jenis Outcome |
| ----- | ----- |
| 1 | Abstrak buku/pustaka |
| 2 | Artikel Ilmiah |
| 3 | Book chapter nasional |
| 4 | Buku lainnya |
| 5 | Buku referensi |
| 6 | Hak cipta internasional |
| 7 | Hak cipta nasional |
| 8 | Hasil kerjasama industri yang tidak dipublikasikan |
| 9 | Hasil penelitian/pemikiran yang tidak dipublikasikan |
| 10 | Jurnal Internasional |
| 11 | Jurnal Internasional bereputasi |
| 12 | Jurnal nasional |
| 13 | Jurnal nasional terakreditasi |
| 14 | Karya desain |
| 15 | Karya sastra |
| 16 | Koran/majalah populer/majalah umum |
| 17 | Makalah ilmiah |
| 18 | Monograf |
| 19 | Paten internasional |
| 20 | Paten nasional |
| 21 | Penemuan internasional |
| 22 | Poster seminar internasional |
| 23 | Poster seminar nasional |
| 24 | Prosiding seminar internasional |
| 25 | Prosiding seminar nasional |
| 26 | Rancangan dan karya seni kriya |
| 27 | Rancangan dan karya seni monumental |
| 28 | Rancangan dan karya seni pertunjukkan |
| 29 | Rancangan dan karya seni rupa |
| 30 | Tulisan ilmiah |
| 31 | **Lain-lain** (dengan input text custom) |

#### **4\. Acceptance Criteria & Gherkin Scenarios**

##### **Fitur: Hasil Akhir Kegiatan \- Tab Luaran**

---

**AC F013-01: Tab navigation berfungsi dengan benar**

**Scenario F013-01.1 Positive: Berpindah antar tab**

Scenario: Berpindah dari tab Luaran ke Outcome  
  Given pengguna berada di halaman Hasil Akhir Kegiatan  
  And tab Luaran sedang aktif  
  When pengguna klik tab "Outcome"  
  Then tab Outcome menjadi aktif (underline biru)  
  And konten berubah menampilkan tabel Outcome  
  And header berubah menampilkan tombol "Tambah Data"  
  And breadcrumb berubah menjadi "Outcome"

---

**AC F013-02: CRUD Luaran berfungsi (inline)**

**Scenario F013-02.1 Positive: Menambah luaran berhasil**

Scenario: Menambah luaran berhasil  
  Given pengguna berada di tab Luaran  
  When pengguna klik tombol "Tambah Data"  
  Then baris input muncul di atas tabel  
  When pengguna mengisi "Prototype Produk"  
  And pengguna klik tombol simpan (✓)  
  Then sistem menyimpan data  
  And sistem menampilkan alert "Berhasil menambahkan data"  
  And data baru muncul di baris pertama halaman pertama

---

##### **Fitur: Hasil Akhir Kegiatan \- Tab Outcome**

**AC F013-03: Menambah Outcome via Inline Row**

**Scenario F013-03.1 Positive: Menambah outcome dengan jenis standar**

Scenario: Menambah outcome dengan jenis standar  
  Given pengguna berada di tab Outcome  
  When pengguna klik tombol "Tambah Data"  
  Then sistem menampilkan baris input inline di atas tabel  
  And baris memiliki field: Nama Outcome (text), Jenis Outcome (dropdown), Kategori Outcome (dropdown), Batas Pengumpulan (dropdown)  
  When pengguna mengisi:  
    | Field | Value |  
    | Nama Outcome | Paper Konferensi ABC |  
    | Jenis Outcome | Prosiding seminar internasional |  
    | Kategori Outcome | Publikasi |  
    | Batas Pengumpulan | 2 Tahun |  
  And pengguna klik tombol simpan (✓)  
  Then sistem menyimpan data outcome  
  And baris input menghilang  
  And sistem menampilkan alert "Berhasil menambahkan data"  
  And data baru muncul di baris pertama halaman pertama

**Scenario F013-03.2 Positive: Menambah outcome dengan jenis "Lain-lain"**

Scenario: Menambah outcome dengan jenis Lain-lain  
  Given baris input inline Outcome sedang tampil  
  When pengguna memilih Jenis Outcome "Lain-lain"  
  Then sistem menampilkan input text tambahan di bawah dropdown  
  And input text memiliki placeholder "Masukkan jenis outcome lainnya..."  
  And input text memiliki border kuning untuk membedakan  
  When pengguna mengisi input text dengan "Podcast Ilmiah"  
  And pengguna melengkapi field lainnya  
  And pengguna klik tombol simpan (✓)  
  Then sistem menyimpan data dengan jenis outcome "Podcast Ilmiah"

**Scenario F013-03.3 Negative: Validasi field wajib**

Scenario: Validasi field wajib saat tambah outcome  
  Given baris input inline Outcome sedang tampil  
  When pengguna mengosongkan semua field  
  And pengguna klik tombol simpan (✓)  
  Then sistem memfokuskan ke field pertama yang kosong  
  And data tidak disimpan

**Scenario F013-03.4 Negative: Validasi Lain-lain tanpa custom value**

Scenario: Validasi Lain-lain tanpa custom value  
  Given baris input inline Outcome sedang tampil  
  And pengguna sudah memilih Jenis Outcome "Lain-lain"  
  When pengguna mengosongkan input text custom  
  And pengguna klik tombol simpan (✓)  
  Then sistem memfokuskan ke input text custom  
  And data tidak disimpan

**Scenario F013-03.5 Positive: Membatalkan penambahan outcome**

Scenario: Membatalkan penambahan outcome  
  Given baris input inline Outcome sedang tampil  
  When pengguna klik tombol batal (×)  
  Then baris input menghilang  
  And semua field direset ke kosong  
  And tidak ada data yang disimpan

---

**AC F013-04: Filter Kategori Outcome berfungsi**

**Scenario F013-04.1 Positive: Filter berdasarkan kategori**

Scenario: Filter outcome berdasarkan kategori Publikasi  
  Given pengguna berada di tab Outcome  
  And terdapat outcome dengan berbagai kategori  
  When pengguna memilih filter "Publikasi"  
  Then tabel hanya menampilkan outcome dengan kategori "Publikasi"  
  And outcome dengan kategori lain disembunyikan

---

#### **5\. Open Questions / Dependencies**

* **Q1 (Relasi Klaster):** Bagaimana relasi antara Luaran/Outcome dengan Klaster Pendanaan? Apakah 1 klaster bisa punya multiple target luaran/outcome?  
* **Q2 (Lain-lain Persistence):** Jika user memilih "Lain-lain" dan mengisi custom value, apakah value tersebut ditambahkan ke master data jenis outcome untuk digunakan user lain?  
* **Q3 (Batas Pengumpulan):** Apakah batas pengumpulan dihitung dari tanggal apa? (Tanggal lolos pendanaan? Tanggal mulai kegiatan?)

---

*Dokumen ini adalah living document dan akan diupdate seiring perkembangan fitur.*

---

## **EPIC 3 — Pengajuan dan Seleksi Proposal**

### **\[LITABMAS\] \- Komponen Proposal & Kriteria Penilaian**

**Status:** Existing

#### **1\. Narasi Bisnis**

**Latar Belakang:** Komponen Proposal & Kriteria Penilaian adalah modul untuk mengatur struktur dokumen proposal dan kriteria penilaian yang digunakan dalam proses seleksi. Modul ini terdiri dari 4 sub-fitur:

1. **Komponen Proposal** \- Menentukan bagian-bagian yang harus ada dalam dokumen proposal  
2. **Kriteria Penilaian** \- Menentukan aspek penilaian untuk seleksi proposal  
3. **Kriteria Penilaian Presentasi** \- Menentukan aspek penilaian untuk presentasi proposal  
4. **Kriteria Penilaian Luaran** \- Menentukan aspek penilaian untuk luaran kegiatan

Data dikelola per **Periode Pendanaan** dan terpisah antara **Penelitian** dan **Pengabdian Masyarakat**.

**Hipotesis / Expected Outcome:**

* Admin dapat mengkonfigurasi struktur proposal sesuai kebutuhan per periode  
* Reviewer memiliki panduan penilaian yang jelas dan terstandar  
* Proses seleksi lebih objektif dan terukur

**Dampak jika tidak dibuat:**

* Tidak ada standarisasi struktur proposal  
* Penilaian proposal bersifat subjektif  
* Kesulitan dalam membandingkan kualitas proposal

#### **2\. User Stories**

**Komponen Proposal:**

Sebagai **Admin LPPM**, saya ingin **menentukan komponen-komponen yang harus ada dalam proposal** per periode pendanaan, agar **peneliti tahu bagian apa saja yang harus dilengkapi**.

Sebagai **Admin LPPM**, saya ingin **mengatur urutan komponen proposal** dengan nomor urut, agar **struktur proposal terorganisir**.

Sebagai **Admin LPPM**, saya ingin **memisahkan komponen proposal untuk Penelitian dan Pengabdian**, agar **masing-masing jenis kegiatan memiliki struktur yang sesuai**.

#### **3\. Key Data Dictionary**

##### **3.1 Halaman Komponen Proposal**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Filter Periode Pendanaan | `filter_periode` | Integer | Ya | Dropdown dari Setting Periode Pendanaan |
| Tab Jenis Kegiatan | `jenis_kegiatan` | Enum | Ya | Penelitian / Pengabdian Masyarakat |
| No | `nomor_urut` | String | Ya\* | Nomor urut komponen (bisa angka atau kombinasi) |
| Komponen Proposal | `nama_komponen` | String (255) | Ya\* | Nama komponen proposal |

##### **3.2 Layout Halaman**

* **Sidebar Navigasi**: Komponen Proposal, Kriteria Penilaian, Kriteria Penilaian Presentasi, Kriteria Penilaian Luaran  
* **Tab**: Penelitian | Pengabdian Masyarakat  
* **Filter**: Dropdown Periode Pendanaan  
* **CRUD**: Inline row editing

#### **4\. Acceptance Criteria & Gherkin Scenarios**

##### **Fitur: Komponen Proposal**

---

**AC F004-01: Halaman Komponen Proposal tampil dengan komponen lengkap**

**Scenario F004-01.1 Positive: Halaman tampil dengan sidebar dan tab**

Scenario: Halaman Komponen Proposal tampil dengan sidebar dan tab  
  Given pengguna sudah login sebagai "Admin LPPM"  
  When pengguna mengakses menu Pendanaan \> Komponen Proposal & Kriteria Penilaian  
  Then sistem menampilkan sidebar dengan 4 menu navigasi  
  And menu "Komponen Proposal" dalam keadaan aktif  
  And sistem menampilkan tab "Penelitian" dan "Pengabdian Masyarakat"  
  And tab "Penelitian" dalam keadaan aktif secara default  
  And sistem menampilkan dropdown filter Periode Pendanaan  
  And sistem menampilkan tabel dengan kolom: No, Komponen Proposal, Aksi

---

**AC F004-02: Filter Periode Pendanaan berfungsi**

**Scenario F004-02.1 Positive: Data berubah sesuai periode yang dipilih**

Scenario: Data berubah sesuai periode yang dipilih  
  Given pengguna berada di halaman Komponen Proposal  
  And filter menampilkan "Periode Pendanaan 2026"  
  And terdapat 3 data komponen untuk periode 2026  
  When pengguna mengubah filter ke "Periode Pendanaan 2029"  
  And tidak ada data komponen untuk periode 2029  
  Then tabel menampilkan empty state  
  And sistem menampilkan ilustrasi dan pesan "Belum ada data komponen proposal"

---

**AC F004-03: Tab Penelitian dan Pengabdian memiliki data terpisah**

**Scenario F004-03.1 Positive: Data berbeda per tab**

Scenario: Data berbeda per tab  
  Given pengguna berada di halaman Komponen Proposal  
  And tab "Penelitian" aktif dengan 3 data komponen  
  When pengguna klik tab "Pengabdian Masyarakat"  
  Then tab "Pengabdian Masyarakat" menjadi aktif  
  And tabel menampilkan data komponen untuk Pengabdian Masyarakat  
  And data berbeda dengan tab Penelitian

---

**AC F004-04: CRUD Komponen Proposal berfungsi (inline)**

**Scenario F004-04.1 Positive: Menambah komponen berhasil**

Scenario: Menambah komponen proposal berhasil  
  Given pengguna berada di halaman Komponen Proposal  
  And filter periode adalah "2029"  
  When pengguna klik tombol "Tambah Data"  
  Then baris input inline muncul di atas tabel  
  And baris memiliki field: No (text), Komponen Proposal (text)  
  When pengguna mengisi:  
    | Field | Value |  
    | No | 5 |  
    | Komponen Proposal | Abstrak |  
  And pengguna klik tombol simpan (✓)  
  Then sistem menyimpan data  
  And baris input menghilang  
  And sistem menampilkan alert "Berhasil menambahkan data"  
  And data baru muncul di tabel (sorted by No)

**Scenario F004-04.2 Positive: Edit komponen berhasil**

Scenario: Edit komponen proposal berhasil  
  Given pengguna berada di halaman Komponen Proposal  
  And terdapat data dengan No "5" dan Komponen "Abstrak"  
  When pengguna klik tombol edit (✏️) pada baris tersebut  
  Then baris berubah menjadi mode edit dengan input field  
  When pengguna mengubah Komponen menjadi "Abstrak Penelitian"  
  And pengguna klik tombol simpan (✓)  
  Then sistem menyimpan perubahan  
  And sistem menampilkan alert "Berhasil mengubah data"  
  And data diperbarui di tabel

**Scenario F004-04.3 Positive: Hapus komponen berhasil**

Scenario: Hapus komponen proposal berhasil  
  Given pengguna berada di halaman Komponen Proposal  
  When pengguna klik tombol hapus (🗑️) pada salah satu baris  
  Then sistem menampilkan modal konfirmasi hapus  
  When pengguna klik tombol "Hapus"  
  Then sistem menghapus data  
  And modal tertutup  
  And sistem menampilkan alert "Berhasil menghapus data"

#### **5\. Open Questions / Dependencies**

* **Q1 (Kriteria Penilaian):** Apa saja field yang ada di halaman Kriteria Penilaian? Apakah ada bobot penilaian?  
* **Q2 (Kriteria Presentasi):** Apa saja field yang ada di halaman Kriteria Penilaian Presentasi?  
* **Q3 (Kriteria Luaran):** Apa saja field yang ada di halaman Kriteria Penilaian Luaran?  
* **Q4 (Relasi Klaster):** Apakah komponen proposal dan kriteria penilaian terkait dengan klaster pendanaan?

---

*Dokumen ini adalah living document dan akan diupdate seiring perkembangan fitur.*

---

## **EPIC 4 — Monitoring, Luaran dan Pelaporan**

*Belum ada story detail pada versi ini. Cakupan EPIC ini (F-006, F-019, F-020, F-007, F-008, F-015) tercantum pada Feature Inventory (Bagian D) dan Roadmap (Bagian E).*

---

## **EPIC 5 — Dashboard, Notifikasi dan Analitik**

### **\[LITABMAS\] \- Halaman Beranda (Dashboard) \[IMPROVEMENT\]**

**Status:** Improvement

#### **1\. Narasi Bisnis**

**Latar Belakang:** Admin LPPM membutuhkan tampilan ringkasan (dashboard) yang memberikan gambaran cepat tentang kondisi pendanaan, status proposal, dan progress kegiatan LITABMAS. Saat ini, untuk mendapatkan informasi tersebut, admin harus membuka beberapa menu berbeda dan melakukan kalkulasi manual.

Berdasarkan observasi:

* Admin menghabiskan rata-rata 30 menit per hari untuk mengumpulkan data ringkasan  
* Sering terjadi kesalahan kalkulasi manual pada laporan pendanaan  
* Pimpinan kesulitan mendapat update cepat tentang status LITABMAS

**Hipotesis / Expected Outcome:**

* Admin dapat melihat ringkasan kondisi LITABMAS dalam satu halaman  
* Waktu untuk mendapatkan informasi ringkasan berkurang dari 30 menit menjadi \< 1 menit  
* Pimpinan dapat mengakses dashboard untuk monitoring tanpa perlu meminta laporan manual

**Dampak jika tidak dibuat:**

* Inefisiensi waktu kerja admin LPPM  
* Risiko kesalahan data pada laporan manual  
* Lambatnya pengambilan keputusan oleh pimpinan

#### **2\. User Stories**

Sebagai **Admin LPPM**, saya ingin **melihat ringkasan total pendanaan dan alokasi dana** pada halaman beranda, agar **saya dapat memantau utilisasi anggaran dengan cepat**.

Sebagai **Admin LPPM**, saya ingin **melihat daftar sumber pendanaan beserta progress penggunaannya**, agar **saya dapat mengidentifikasi sumber dana yang belum optimal**.

Sebagai **Admin LPPM**, saya ingin **melihat sebaran status proposal** (diterima, lolos administrasi, lolos pendanaan, dll), agar **saya dapat memantau pipeline proposal**.

Sebagai **Admin LPPM**, saya ingin **memfilter data berdasarkan periode, jenis pendanaan, dan unit**, agar **saya dapat melihat data spesifik sesuai kebutuhan**.

Sebagai **Admin LPPM**, saya ingin **melihat panduan langkah kerja (wizard)** pada beranda, agar **saya tahu tahapan apa yang perlu dikerjakan**.

Sebagai **Admin LPPM**, saya ingin **melihat ringkasan hasil luaran dan outcome**, agar **saya dapat memantau output kegiatan LITABMAS**.

#### **3\. Key Data Dictionary**

##### **3.1 Filter Components**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Dropdown Periode | `filter_periode` | Enum (Semua, 2026, 2025, 2024, ...) | Tidak | Default: "Semua". Menampilkan tahun periode pendanaan yang tersedia |
| Dropdown Jenis Pendanaan | `filter_jenis_pendanaan` | Enum (Semua, Penelitian, Pengabdian Masyarakat) | Tidak | Default: "Semua" |
| Searchable Dropdown Unit | `filter_unit` | String | Tidak | Default: "Semua". Searchable, menampilkan daftar fakultas/unit |

##### **3.2 Ringkasan Pendanaan**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Total Sumber Pendanaan | `total_pendanaan` | Decimal | Ya | Sum dari semua sumber pendanaan aktif. Format: Rupiah dengan singkatan (jt/M) |
| Dana Diberikan | `dana_diberikan` | Decimal | Ya | Sum dana yang sudah dialokasikan ke proposal |
| Dana Tersisa | `dana_tersisa` | Decimal | Ya | `total_pendanaan - dana_diberikan` |
| Persentase Penggunaan | `persentase_penggunaan` | Decimal | Ya | `(dana_diberikan / total_pendanaan) * 100`. Untuk donut chart |
| Periode Tampil | `periode_label` | String | Ya | Format: "DD MMM YYYY \- DD MMM YYYY" |
| Alert Message | `alert_message` | String | Tidak | Muncul jika `dana_tersisa > 0` dengan threshold tertentu |

##### **3.3 Sumber Pendanaan List**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Nama Sumber Pendanaan | `nama_sumber` | String | Ya | Nama sumber pendanaan |
| Dana Terpakai | `dana_terpakai` | Decimal | Ya | Jumlah dana yang sudah dialokasikan dari sumber ini |
| Total Dana | `total_dana` | Decimal | Ya | Total anggaran sumber pendanaan |
| Progress Percentage | `progress_pct` | Decimal | Ya | `(dana_terpakai / total_dana) * 100` |
| External Link | `detail_url` | String | Ya | URL ke halaman detail sumber pendanaan |

##### **3.4 Sebaran Status Proposal**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Penerimaan Proposal | `count_penerimaan` | Integer | Ya | Jumlah proposal yang masuk/diterima |
| Lolos Administrasi | `count_lolos_admin` | Integer | Ya | Jumlah proposal yang lolos seleksi administrasi |
| Lolos Pendanaan | `count_lolos_pendanaan` | Integer | Ya | Jumlah proposal yang disetujui pendanaannya |
| Pengumpulan Luaran | `count_pengumpulan_luaran` | Integer | Ya | Jumlah proposal dalam tahap pengumpulan luaran |
| Selesai | `count_selesai` | Integer | Ya | Jumlah proposal yang sudah selesai |

##### **3.5 Wizard Steps**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Step Number | `step_number` | Integer | Ya | Urutan langkah (1-5) |
| Step Title | `step_title` | String | Ya | Judul langkah kerja |
| Step Status | `step_status` | Enum (Belum Mulai, Sedang Dikerjakan, Selesai) | Ya | Status progress langkah |
| Step URL | `step_url` | String | Ya | URL halaman tujuan |

#### **4\. Acceptance Criteria & Gherkin Scenarios**

##### **Fitur: Halaman Beranda (Dashboard)**

---

**AC F001-01: Sistem menampilkan halaman beranda dengan semua komponen utama**

**Scenario F001-01.1 Positive: Beranda tampil lengkap untuk Admin LPPM**

Scenario: Beranda tampil lengkap untuk Admin LPPM  
  Given pengguna sudah login sebagai "Admin LPPM"  
  When pengguna mengakses halaman Beranda  
  Then sistem menampilkan header dengan navigasi utama  
  And sistem menampilkan wizard panduan kerja dengan 5 langkah  
  And sistem menampilkan card "Ringkasan Pendanaan" dengan donut chart  
  And sistem menampilkan card "Sumber Pendanaan" dengan daftar progress  
  And sistem menampilkan card "Sebaran Status Proposal"  
  And sistem menampilkan card "Hasil Luaran pada Proposal"  
  And sistem menampilkan card "Hasil Publikasi pada Outcome"

**Scenario F001-01.2 Negative: Beranda tidak dapat diakses tanpa login**

Scenario: Beranda tidak dapat diakses tanpa login  
  Given pengguna belum login  
  When pengguna mengakses URL halaman Beranda  
  Then sistem mengarahkan pengguna ke halaman login  
  And sistem menampilkan pesan "Silakan login terlebih dahulu"

---

**AC F001-02: Filter periode berfungsi dengan benar**

**Scenario F001-02.1 Positive: Filter periode mengubah data yang ditampilkan**

Scenario: Filter periode mengubah data yang ditampilkan  
  Given pengguna berada di halaman Beranda  
  And filter periode menampilkan "Semua"  
  When pengguna memilih periode "2026"  
  Then sistem memperbarui data Ringkasan Pendanaan sesuai periode 2026  
  And sistem memperbarui data Sumber Pendanaan sesuai periode 2026  
  And sistem memperbarui data Sebaran Status Proposal sesuai periode 2026  
  And label periode pada card berubah menjadi rentang tanggal periode 2026

**Scenario F001-02.2 Negative: Filter periode tanpa data**

Scenario: Filter periode tanpa data  
  Given pengguna berada di halaman Beranda  
  When pengguna memilih periode "2020"  
  And tidak ada data pendanaan untuk periode 2020  
  Then sistem menampilkan nilai "Rp0" pada Ringkasan Pendanaan  
  And sistem menampilkan pesan "Tidak ada sumber pendanaan" pada card Sumber Pendanaan  
  And sistem menampilkan "0 Proposal" pada semua status di Sebaran Status Proposal

---

**AC F001-03: Filter jenis pendanaan berfungsi dengan benar**

**Scenario F001-03.1 Positive: Filter jenis pendanaan Penelitian**

Scenario: Filter jenis pendanaan Penelitian  
  Given pengguna berada di halaman Beranda  
  When pengguna memilih jenis pendanaan "Penelitian"  
  Then sistem hanya menampilkan data pendanaan dengan jenis "Penelitian"  
  And judul card berubah menjadi "Ringkasan Pendanaan Penelitian"  
  And judul card berubah menjadi "Sumber Pendanaan Penelitian"

**Scenario F001-03.2 Negative: Filter jenis pendanaan tidak valid**

Scenario: Filter jenis pendanaan tidak valid  
  Given pengguna berada di halaman Beranda  
  When pengguna mencoba memanipulasi nilai filter menjadi "InvalidType"  
  Then sistem mengabaikan filter tidak valid  
  And sistem tetap menampilkan data dengan filter "Semua"

---

**AC F001-04: Filter unit (searchable dropdown) berfungsi dengan benar**

**Scenario F001-04.1 Positive: Pencarian unit berhasil**

Scenario: Pencarian unit berhasil  
  Given pengguna berada di halaman Beranda  
  When pengguna klik pada filter Unit  
  And pengguna mengetik "Teknik"  
  Then dropdown menampilkan daftar unit yang mengandung kata "Teknik"  
  And unit lain yang tidak mengandung "Teknik" disembunyikan

**Scenario F001-04.2 Positive: Memilih unit dari dropdown**

Scenario: Memilih unit dari dropdown  
  Given pengguna berada di halaman Beranda  
  And dropdown unit sedang terbuka  
  When pengguna memilih "FAKULTAS TEKNIK"  
  Then filter unit menampilkan "FAKULTAS TEKNIK"  
  And dropdown tertutup  
  And data pada dashboard difilter sesuai unit "FAKULTAS TEKNIK"

**Scenario F001-04.3 Negative: Pencarian unit tidak ditemukan**

Scenario: Pencarian unit tidak ditemukan  
  Given pengguna berada di halaman Beranda  
  When pengguna klik pada filter Unit  
  And pengguna mengetik "XYZ123"  
  Then dropdown menampilkan pesan "Tidak ada unit ditemukan"

---

**AC F001-05: Donut chart menampilkan proporsi dana dengan benar**

**Scenario F001-05.1 Positive: Donut chart menampilkan proporsi yang akurat**

Scenario: Donut chart menampilkan proporsi yang akurat  
  Given total pendanaan adalah Rp115.000.000  
  And dana diberikan adalah Rp46.000.000  
  When pengguna melihat card Ringkasan Pendanaan  
  Then donut chart menampilkan segmen biru sebesar 40% (46/115)  
  And donut chart menampilkan segmen abu-abu sebesar 60%  
  And center chart menampilkan "Rp115jt"  
  And legend menampilkan "Dana Diberikan: Rp46jt"  
  And legend menampilkan "Dana Tersisa: Rp69jt"

**Scenario F001-05.2 Negative: Donut chart dengan total pendanaan nol**

Scenario: Donut chart dengan total pendanaan nol  
  Given total pendanaan adalah Rp0  
  When pengguna melihat card Ringkasan Pendanaan  
  Then donut chart menampilkan lingkaran abu-abu penuh (100%)  
  And center chart menampilkan "Rp0"  
  And legend menampilkan "Dana Diberikan: Rp0"  
  And legend menampilkan "Dana Tersisa: Rp0"

---

**AC F001-06: Alert/warning muncul sesuai kondisi**

**Scenario F001-06.1 Positive: Alert muncul ketika dana tersisa signifikan**

Scenario: Alert muncul ketika dana tersisa signifikan  
  Given dana tersisa lebih dari 50% dari total pendanaan  
  When pengguna melihat card Ringkasan Pendanaan  
  Then sistem menampilkan alert berwarna merah  
  And alert berisi pesan rekomendasi untuk mengoptimalkan anggaran

**Scenario F001-06.2 Negative: Alert tidak muncul ketika dana terpakai optimal**

Scenario: Alert tidak muncul ketika dana terpakai optimal  
  Given dana tersisa kurang dari 20% dari total pendanaan  
  When pengguna melihat card Ringkasan Pendanaan  
  Then sistem tidak menampilkan alert warning

---

**AC F001-07: Wizard panduan kerja menampilkan status yang benar**

**Scenario F001-07.1 Positive: Wizard menampilkan langkah dengan status berbeda**

Scenario: Wizard menampilkan langkah dengan status berbeda  
  Given langkah 1 "Mempersiapkan Data Klaster" sudah selesai  
  And langkah 2 "Membuka Periode Pendanaan" sedang dikerjakan  
  And langkah 3-5 belum dimulai  
  When pengguna melihat wizard panduan kerja  
  Then langkah 1 menampilkan status "Selesai" dengan warna hijau  
  And langkah 2 menampilkan status "Sedang Dikerjakan" dengan warna kuning  
  And langkah 3-5 menampilkan status "Belum Mulai" dengan warna abu-abu

**Scenario F001-07.2 Positive: Klik tombol Mulai mengarahkan ke halaman terkait**

Scenario: Klik tombol Mulai mengarahkan ke halaman terkait  
  Given pengguna berada di halaman Beranda  
  When pengguna klik "Mulai" pada langkah "Mempersiapkan Data Klaster"  
  Then sistem mengarahkan pengguna ke halaman Klaster Pendanaan

---

**AC F001-08: Empty state ditampilkan dengan benar**

**Scenario F001-08.1 Positive: Empty state pada Hasil Luaran**

Scenario: Empty state pada Hasil Luaran  
  Given tidak ada data hasil luaran untuk filter yang dipilih  
  When pengguna melihat card "Hasil Luaran pada Proposal"  
  Then sistem menampilkan ilustrasi empty state  
  And sistem menampilkan judul "Daftar Hasil Luaran"  
  And sistem menampilkan pesan "Belum terdapat hasil luaran kegiatan yang dapat ditampilkan"

**Scenario F001-08.2 Positive: Empty state pada Hasil Outcome**

Scenario: Empty state pada Hasil Outcome  
  Given tidak ada data hasil outcome untuk filter yang dipilih  
  When pengguna melihat card "Hasil Publikasi pada Outcome"  
  Then sistem menampilkan ilustrasi empty state  
  And sistem menampilkan judul "Daftar Hasil Outcome"  
  And sistem menampilkan pesan "Belum terdapat hasil outcome kegiatan yang dapat ditampilkan"

#### **5\. Open Questions / Dependencies**

* **Q1:** Apakah threshold untuk menampilkan alert dana tersisa sudah ditentukan? (Saat ini diasumsikan \> 50%)  
* **Q2:** Apakah data periode pendanaan diambil dari tabel terpisah atau dihitung dari tanggal sumber pendanaan?  
* **Q3:** Apakah perlu menampilkan notifikasi real-time ketika ada proposal baru masuk?  
* **Q4:** Bagaimana penanganan jika user memiliki akses ke multiple unit? Apakah filter unit menampilkan semua atau hanya unit yang diakses?  
* **Q5:** Apakah chart sebaran status proposal perlu interaktif (klik untuk drill-down)?

---

## **EPIC 6 — Integrasi dan Akun Eksternal**

*Belum ada story detail pada versi ini. Cakupan EPIC ini (F-009 serta integrasi SIMKERMA/SINTA/SIAKAD) tercantum pada Feature Inventory (Bagian D) dan Roadmap (Bagian E).*

---

## **EPIC 7 — Portal Peneliti (Pengajuan dan Monitoring)**

### **\[LITABMAS\] \- Pengajuan Proposal — Pernyataan Proposal dan SDGs \[IMPROVEMENT\]**

**Status:** Improvement

#### **1\. Narasi Bisnis**

**Latar Belakang:** Langkah pertama wizard pengajuan proposal adalah Pernyataan Proposal, di mana peneliti mengkonfirmasi informasi dasar proposal (Klaster, Jenis Pendanaan, Sumber Pendanaan, Pengelola, Judul) sebelum mengisi komponen proposal.

Saat ini form pernyataan proposal belum mengakomodir pemilihan **Indikator Ketercapaian SDGs** (Sustainable Development Goals) yang diwajibkan oleh Panduan Litabmas 2026 (Lampiran 1.2). Peneliti perlu memilih SDG mana yang relevan dengan proposal mereka agar kontribusi riset terhadap pembangunan berkelanjutan dapat dilacak dan dilaporkan.

**Improvement yang diminta:**

* Integrasi checklist Indikator Ketercapaian SDGs sebagai bagian dari form Pernyataan Proposal  
* Peneliti dapat memilih satu atau lebih SDG (dari 17 goal) yang relevan dengan proposal  
* Setiap SDG yang dipilih menampilkan indikator ketercapaian spesifik yang dapat dicentang  
* Data SDGs yang dipilih tercatat dan dapat digunakan untuk pelaporan IKU 7

**Hipotesis / Expected Outcome:**

* Peneliti dapat menentukan kontribusi SDGs sejak awal pengajuan proposal  
* Admin LPPM dapat melaporkan kontribusi SDGs untuk kebutuhan akreditasi (IKU 7\)  
* Data SDGs teragregasi di dashboard/analitik

**Dampak jika tidak dibuat:**

* PT tidak dapat melaporkan kontribusi SDGs dari kegiatan penelitian/pengabdian  
* Tidak memenuhi ketentuan Panduan Litabmas 2026  
* Kehilangan poin pada pelaporan IKU 7

#### **2\. User Stories**

Sebagai **Dosen/Peneliti**, saya ingin **memilih SDG yang relevan dengan proposal saya** pada form Pernyataan Proposal, agar **kontribusi penelitian saya terhadap SDGs tercatat sejak awal**.

Sebagai **Dosen/Peneliti**, saya ingin **melihat daftar 17 SDGs dengan penjelasan singkat**, agar **saya dapat memilih SDG yang paling relevan dengan riset saya**.

Sebagai **Dosen/Peneliti**, saya ingin **mencentang indikator ketercapaian spesifik** untuk setiap SDG yang saya pilih, agar **target kontribusi saya terukur dan jelas**.

Sebagai **Admin LPPM**, saya ingin **melihat agregasi pilihan SDGs dari semua proposal**, agar **saya dapat melaporkan kontribusi SDGs PT untuk IKU 7**.

#### **3\. Key Data Dictionary**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Checklist SDG (1-17) | `selected_sdgs` | Integer\[\] | Ya | Min 1 SDG harus dipilih. Ref: Lampiran 1.2 Panduan Litabmas 2026 |
| Indikator per SDG | `sdg_indicators` | Object\[\] | Ya (per SDG terpilih) | Setiap SDG yang dipilih harus punya min 1 indikator tercentang |
| Jumlah SDG Terpilih | `sdg_count` | Integer | Ya (auto) | Counter real-time, ditampilkan di UI |

#### **4\. Acceptance Criteria & Gherkin Scenarios**

Scenario: Menampilkan section SDGs di form Pernyataan Proposal  
  Given Dosen/Peneliti berada di langkah 1 "Pernyataan Proposal" pada wizard pengajuan  
  When formulir Pernyataan Proposal ditampilkan  
  Then sistem menampilkan section "Indikator Ketercapaian SDGs" setelah informasi proposal  
  And section menampilkan grid 17 SDGs dengan icon dan nama goal  
  And setiap SDG dapat dicentang/dipilih  
  And counter menampilkan "0 SDG dipilih"

Scenario: Memilih SDG dan mencentang indikator  
  Given Dosen/Peneliti melihat section SDGs  
  When Dosen/Peneliti mencentang "SDG 4 \- Quality Education"  
  Then sistem menampilkan daftar indikator ketercapaian untuk SDG 4  
  And counter update menjadi "1 SDG dipilih"  
  When Dosen/Peneliti mencentang minimal 1 indikator  
  Then indikator tersebut tercatat sebagai target proposal

Scenario: Validasi minimal 1 SDG dipilih  
  Given Dosen/Peneliti belum memilih SDG apapun  
  When Dosen/Peneliti klik "Simpan dan Lanjutkan"  
  Then sistem menampilkan error "Minimal 1 SDG harus dipilih"  
  And form tidak dapat dilanjutkan ke langkah berikutnya

#### **5\. Open Questions / Dependencies**

* Apakah daftar SDG dan indikator bersumber dari data referensi (F-023) atau hardcoded?  
* Apakah ada batasan maksimal SDG yang boleh dipilih per proposal?  
* Apakah indikator SDG bisa dikustomisasi per klaster/sumber pendanaan?

---

### **\[LITABMAS\] \- Pengajuan Proposal — Komponen Proposal**

**Status:** Existing

*Wizard pengajuan proposal langkah 2: pengisian komponen proposal (abstrak, latar belakang, metode, dst.) sesuai template skema.*

---

### **\[LITABMAS\] \- Pengajuan Proposal — Data Peneliti**

**Status:** Existing

*Wizard pengajuan proposal langkah 3: data ketua dan anggota tim peneliti.*

---

### **\[LITABMAS\] \- Pengajuan Proposal — Detail Pendanaan**

**Status:** Existing

*Wizard pengajuan proposal langkah 4: rincian biaya dan RAB.*

---

### **\[LITABMAS\] \- Validasi Eligibilitas Pengajuan**

**Status:** Existing

*Validasi otomatis sebelum pengisian proposal: Kuota Ketua, Kuota Anggota, Tanggungan Luaran. Ditampilkan sebagai card status di atas form (lihat screenshot).*

---

### **\[LITABMAS\] \- Overview Proposal (Status dan Navigasi)**

**Status:** Existing

*Halaman overview proposal peneliti: info proposal, sidebar navigasi ke sub-halaman (logbook, laporan, luaran, dll), dan timeline tahapan kegiatan.*

---

### **\[LITABMAS\] \- Logbook Kegiatan \[IMPROVEMENT\]**

**Status:** Improvement

#### **1\. Narasi Bisnis**

**Latar Belakang:** Logbook adalah catatan harian aktivitas pelaksanaan penelitian/pengabdian yang diisi oleh anggota tim peneliti. Fitur ini sudah ada (Existing), namun ada dua improvement yang diminta:

1. **Informasi Pengunggah** — Setiap entry logbook perlu menampilkan siapa yang mengunggah catatan tersebut ("Diunggah oleh: \[nama\]"), karena dalam satu tim bisa ada beberapa anggota yang mengisi logbook.  
2. **Halaman Admin Logbook (Read-Only)** — Admin LPPM perlu bisa melihat logbook proposal dari perspektif monitoring, tanpa kemampuan edit/delete (read-only).

**Hipotesis / Expected Outcome:**

* Peneliti dapat mengidentifikasi siapa yang mengunggah setiap entry logbook  
* Admin LPPM dapat memonitor progress kegiatan tanpa harus menghubungi peneliti langsung  
* Transparansi dan akuntabilitas tim penelitian meningkat

**Dampak jika tidak dibuat:**

* Tidak jelas siapa yang menulis entry logbook tertentu  
* Admin LPPM harus minta laporan manual dari peneliti untuk monitoring

#### **2\. User Stories**

Sebagai **Dosen/Peneliti**, saya ingin **melihat siapa yang mengunggah setiap entry logbook**, agar **saya tahu anggota tim mana yang mencatat aktivitas tersebut**.

Sebagai **Admin LPPM**, saya ingin **melihat logbook proposal dari halaman admin (read-only)**, agar **saya dapat memonitor progress kegiatan tanpa mengganggu peneliti**.

#### **3\. Key Data Dictionary**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Info Pengunggah | `uploaded_by_name` | String | Ya | Ditampilkan sebagai "Diunggah oleh: \[nama\]" di bawah deskripsi entry |
| Halaman Admin Logbook | `admin_logbook_view` | Page | \- | Read-only, tanpa tombol Tambah/Edit/Delete |
| Summary Stats (Admin) | `total_entries`, `date_range` | Integer, String | Ya | Total entries dan rentang tanggal aktivitas |

#### **4\. Acceptance Criteria & Gherkin Scenarios**

Scenario: Menampilkan informasi pengunggah pada setiap entry logbook  
  Given Dosen/Peneliti berada di halaman Logbook Kegiatan  
  When halaman menampilkan daftar entry logbook  
  Then setiap entry menampilkan "Diunggah oleh: \[nama\]" di bawah deskripsi aktivitas  
  And minimal 2 nama berbeda ditampilkan jika entry diunggah oleh anggota tim yang berbeda

Scenario: Admin LPPM melihat logbook proposal (read-only)  
  Given Admin LPPM berada di halaman detail proposal (admin view)  
  When Admin klik menu "Logbook" di sidebar navigasi  
  Then sistem menampilkan halaman Admin Logbook dengan layout three-column  
  And halaman menampilkan proposal info card di atas  
  And halaman menampilkan summary stats (total entries dan date range)  
  And halaman menampilkan daftar entry logbook dengan info pengunggah  
  And halaman TIDAK menampilkan tombol Tambah, Edit, atau Delete

#### **5\. Open Questions / Dependencies**

* Apakah Admin LPPM bisa filter logbook per anggota tim?  
* Apakah perlu notifikasi ke Admin ketika logbook tidak diisi selama X hari?

---

### **\[LITABMAS\] \- Laporan Kemajuan / Antara \[IMPROVEMENT\]**

**Status:** Improvement

#### **1\. Narasi Bisnis**

**Latar Belakang:** Laporan Kemajuan/Antara adalah formulir yang diisi peneliti untuk melaporkan progress pelaksanaan kegiatan pada titik waktu tertentu (biasanya di pertengahan pelaksanaan). Fitur ini sudah ada (Existing), namun formatnya perlu disesuaikan dengan kebutuhan terbaru berdasarkan Panduan Litabmas 2026 dan feedback dari pengguna.

**Improvement yang diminta:**

* Penyesuaian format laporan sesuai template terbaru (Panduan Litabmas 2026, Bab V bagian 5.4 Tahap Pelaporan Kemajuan/Antara)  
* Penambahan section capaian luaran sementara  
* Integrasi dengan data logbook (summary otomatis dari logbook)

**Hipotesis / Expected Outcome:**

* Format laporan kemajuan sesuai standar Panduan Litabmas 2026  
* Peneliti tidak perlu input ulang data yang sudah ada di logbook  
* Admin LPPM mendapat gambaran progress yang lebih terstruktur

**Dampak jika tidak dibuat:**

* Format laporan tidak sesuai standar terbaru  
* Duplikasi input data antara logbook dan laporan kemajuan  
* Kesulitan reviewer dalam menilai progress kegiatan

#### **2\. User Stories**

Sebagai **Dosen/Peneliti**, saya ingin **mengisi laporan kemajuan sesuai format terbaru**, agar **laporan saya memenuhi standar Panduan Litabmas 2026**.

Sebagai **Dosen/Peneliti**, saya ingin **melihat summary logbook otomatis di form laporan kemajuan**, agar **saya tidak perlu menuliskan ulang aktivitas yang sudah dicatat**.

Sebagai **Admin LPPM**, saya ingin **memonitor siapa saja yang sudah dan belum mengumpulkan laporan kemajuan**, agar **saya dapat mengingatkan peneliti yang belum submit**.

#### **3\. Key Data Dictionary**

| UI Component / Field | Variable Name | Data Type | Mandatory? | Validation Rules & Business Logic |
| ----- | ----- | ----- | ----- | ----- |
| Ringkasan Pelaksanaan | `ringkasan_pelaksanaan` | Text | Ya | Max 5000 karakter |
| Capaian Luaran Sementara | `capaian_luaran[]` | Object\[\] | Ya | List luaran \+ status (belum/sedang/selesai) |
| Summary Logbook (auto) | `logbook_summary` | Object | Tidak | Auto-generated dari data logbook: jumlah entry, rentang tanggal, highlight aktivitas |
| Kendala dan Solusi | `kendala_solusi` | Text | Tidak | Max 3000 karakter |
| Rencana Tahap Berikutnya | `rencana_selanjutnya` | Text | Ya | Max 3000 karakter |
| Lampiran | `lampiran_file` | File | Tidak | PDF/DOC/DOCX, max 10MB |

#### **4\. Acceptance Criteria & Gherkin Scenarios**

Scenario: Mengisi laporan kemajuan dengan format terbaru  
  Given Dosen/Peneliti berada di halaman Laporan Kemajuan  
  When formulir ditampilkan  
  Then form menampilkan section: Ringkasan Pelaksanaan, Capaian Luaran Sementara, Summary Logbook (read-only), Kendala dan Solusi, Rencana Tahap Berikutnya, Lampiran  
  And section Summary Logbook terisi otomatis dari data logbook proposal

Scenario: Summary logbook otomatis terisi  
  Given proposal memiliki 10 entry logbook dari tanggal 1 Jul \- 15 Agt 2026  
  When Dosen/Peneliti membuka form Laporan Kemajuan  
  Then section Summary Logbook menampilkan: "10 catatan aktivitas (1 Jul \- 15 Agt 2026)"  
  And menampilkan 3 aktivitas terbaru sebagai highlight

Scenario: Admin memonitor status pengumpulan laporan kemajuan  
  Given Admin LPPM berada di halaman monitoring  
  When Admin melihat daftar proposal yang sedang berjalan  
  Then setiap proposal menampilkan status laporan kemajuan (Belum Dikumpulkan / Sudah Dikumpulkan)  
  And Admin dapat memfilter berdasarkan status pengumpulan

#### **5\. Open Questions / Dependencies**

* Apakah laporan kemajuan bisa di-revisi setelah submit?  
* Apakah perlu approval dari Admin sebelum laporan dianggap final?  
* Format template laporan kemajuan mengacu ke lampiran mana di Panduan Litabmas 2026?

---

### **\[LITABMAS\] \- Laporan Akhir**

**Status:** Existing

*Formulir laporan akhir pelaksanaan kegiatan.*

---

### **\[LITABMAS\] \- Luaran dan Publikasi**

**Status:** Existing

*Pencatatan luaran penelitian (artikel, prototipe, HKI, dll) dan publikasi.*

---

### **\[LITABMAS\] \- Profil Riset Dosen**

**Status:** Existing

*Halaman profil riset dosen: riwayat penelitian, pengabdian, publikasi, dan progress karir akademik.*

---

### **\[LITABMAS\] \- Mitra PKM**

**Status:** Existing

*Pencatatan mitra pengabdian kepada masyarakat untuk kegiatan PkM.*

---

## **Open Questions (v1.1)**

| No | Pertanyaan | Konteks | Status |
| ----- | ----- | ----- | ----- |
| OQ-1 | Dari mana sumber data Angka Kredit Penelitian? Apakah dihitung otomatis dari luaran di LITABMAS, atau di-sync dari sistem BKD/Kepegawaian? | Progress jabatan akademik di Profil Riset Dosen | Open |
| OQ-2 | Bagaimana mekanisme integrasi SINTA Score? API SINTA bersifat restricted — apakah PT sudah punya akses, atau perlu MoU dengan Kemdikbud? | Validasi eligibilitas proposal | Open — ditunda dari development |
| OQ-3 | Bagaimana penentuan Klaster Perguruan Tinggi (Mandiri, Utama, Madya, Binaan)? Siapa yang menentukan dan dari data apa? | Menentukan skema yang boleh diajukan per PT | Open |
| OQ-4 | Apakah Logbook bisa diedit oleh anggota tim setelah Ketua upload (dan sebaliknya)? Atau hanya yang upload yang bisa edit? | Kolaborasi tim penelitian pada logbook | Open |
| OQ-5 | Apakah perlu approval Admin LPPM untuk perubahan SDGs target klaster setelah ada proposal masuk? | Governance perubahan konfigurasi klaster | Open |

