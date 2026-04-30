# Data Dictionary Fitur Rating

Dokumen ini merangkum struktur database fitur Rating berdasarkan DDL di `database/migrations/fitur-rating.sql` dan migration Laravel `database/migrations/2026_04_28_143300_create_rating_feature_tables.php`.

## 1) Tabel `rating_question`

Menyimpan bank pertanyaan rating.

| Kolom | Tipe | Null | Default | Keterangan |
|---|---|---|---|---|
| `id` | `bigint` (PK, auto increment) | Tidak | auto | Primary key |
| `question` | `text` | Tidak | - | Teks pertanyaan |
| `question_description` | `text` | Ya | `NULL` | Deskripsi tambahan pertanyaan |
| `question_type` | `varchar(50)` | Tidak | - | Jenis pertanyaan |
| `question_category` | `varchar(100)` | Ya | `NULL` | Kategori pertanyaan |
| `position_order` | `integer` | Tidak | `0` | Urutan tampil |
| `created_at` | `timestamptz` | Tidak | `now()` | Waktu dibuat |
| `created_by` | `varchar(150)` | Ya | `NULL` | User pembuat |
| `updated_at` | `timestamptz` | Tidak | `now()` | Waktu update terakhir |
| `updated_by` | `varchar(150)` | Ya | `NULL` | User pengubah terakhir |
| `deleted_at` | `timestamptz` | Ya | `NULL` | Soft delete timestamp |
| `deleted_by` | `varchar(150)` | Ya | `NULL` | User penghapus |

**Index:**
- `idx_rating_question_deleted_at` pada kolom `deleted_at`.

---

## 2) Tabel `client_module_rating_settings`

Konfigurasi rating per modul client.

| Kolom | Tipe | Null | Default | Keterangan |
|---|---|---|---|---|
| `id` | `bigint` (PK, auto increment) | Tidak | auto | Primary key |
| `module_code` | `varchar(100)` | Tidak | - | Kode modul (unik) |
| `is_rating_enabled` | `boolean` | Tidak | `true` | Status aktif/nonaktif rating |
| `rating_start_month` | `smallint` | Tidak | - | Bulan mulai rating (1-12) |
| `window_duration` | `integer` | Tidak | - | Durasi periode rating (> 0) |
| `rating_frequency` | `varchar(50)` | Tidak | - | Frekuensi rating |
| `rating_group_role_ids` | `bigint[]` | Ya | `'{}'` | Daftar ID grup role yang dipakai |
| `created_at` | `timestamptz` | Tidak | `now()` | Waktu dibuat |
| `updated_at` | `timestamptz` | Tidak | `now()` | Waktu update terakhir |
| `deleted_at` | `timestamptz` | Ya | `NULL` | Soft delete timestamp |

**Constraint:**
- `module_code` UNIQUE.
- `rating_start_month BETWEEN 1 AND 12`.
- `window_duration > 0`.

**Index:**
- `idx_client_module_rating_settings_deleted_at` pada kolom `deleted_at`.

---

## 3) Tabel `rating_group_role`

Mapping grup role dan daftar pertanyaan default/override.

| Kolom | Tipe | Null | Default | Keterangan |
|---|---|---|---|---|
| `id` | `bigint` (PK, auto increment) | Tidak | auto | Primary key |
| `name_group` | `varchar(150)` | Tidak | - | Nama grup role |
| `roles` | `text[]` | Tidak | `'{}'` | Daftar role keyword dalam grup |
| `question_default_ids` | `bigint[]` | Ya | `'{}'` | Daftar ID pertanyaan default |
| `question_override_ids` | `bigint[]` | Ya | `'{}'` | Daftar ID pertanyaan override |
| `is_override` | `boolean` | Tidak | `false` | Penanda override aktif |
| `created_at` | `timestamptz` | Tidak | `now()` | Waktu dibuat |
| `updated_at` | `timestamptz` | Tidak | `now()` | Waktu update terakhir |
| `deleted_at` | `timestamptz` | Ya | `NULL` | Soft delete timestamp |

**Index:**
- `idx_rating_group_role_deleted_at` pada kolom `deleted_at`.

---

## 4) Tabel `rating_question_config`

Konfigurasi global key-value untuk fitur pertanyaan rating.

| Kolom | Tipe | Null | Default | Keterangan |
|---|---|---|---|---|
| `id` | `bigint` (PK, auto increment) | Tidak | auto | Primary key |
| `name_config` | `varchar(150)` | Tidak | - | Nama konfigurasi (unik) |
| `value_config` | `text` | Ya | `NULL` | Nilai konfigurasi |
| `created_at` | `timestamptz` | Tidak | `now()` | Waktu dibuat |
| `updated_at` | `timestamptz` | Tidak | `now()` | Waktu update terakhir |
| `deleted_at` | `timestamptz` | Ya | `NULL` | Soft delete timestamp |

**Constraint:**
- `name_config` UNIQUE.

**Index:**
- `idx_rating_question_config_deleted_at` pada kolom `deleted_at`.

---

## 5) Tabel `rating_question_answer`

Menyimpan jawaban rating user/client per pertanyaan.

| Kolom | Tipe | Null | Default | Keterangan |
|---|---|---|---|---|
| `id` | `bigint` (PK, auto increment) | Tidak | auto | Primary key |
| `rating_question_id` | `bigint` | Tidak | - | Referensi ke `rating_question.id` |
| `module_code` | `varchar(100)` | Tidak | - | Referensi ke `client_module_rating_settings.module_code` |
| `client_id` | `bigint` | Tidak | - | ID client/tenant |
| `value` | `text` | Ya | `NULL` | Nilai/jawaban |
| `username` | `varchar(150)` | Ya | `NULL` | Username pemberi jawaban |
| `email` | `varchar(255)` | Ya | `NULL` | Email pemberi jawaban |
| `role` | `varchar(100)` | Ya | `NULL` | Role pemberi jawaban |
| `created_at` | `timestamptz` | Tidak | `now()` | Waktu dibuat |
| `updated_at` | `timestamptz` | Tidak | `now()` | Waktu update terakhir |
| `deleted_at` | `timestamptz` | Ya | `NULL` | Soft delete timestamp |

**Foreign key:**
- `fk_rqa_question`: `rating_question_id` -> `rating_question.id` (`ON UPDATE CASCADE`, `ON DELETE RESTRICT`).
- `fk_rqa_module_code`: `module_code` -> `client_module_rating_settings.module_code` (`ON UPDATE CASCADE`, `ON DELETE RESTRICT`).

**Index:**
- `idx_rqa_rating_question_id` pada `rating_question_id`.
- `idx_rqa_module_code` pada `module_code`.
- `idx_rqa_client_id` pada `client_id`.
- `idx_rating_question_answer_deleted_at` pada `deleted_at`.

---

## Relasi Antar Tabel (Ringkas)

- `rating_question` 1..* `rating_question_answer`
- `client_module_rating_settings` 1..* `rating_question_answer` (berdasarkan `module_code`)
- `rating_group_role` berdiri sendiri untuk pengelompokan role dan mapping question IDs (array)
- `rating_question_config` berdiri sendiri untuk konfigurasi key-value

## Catatan Implementasi

- Kolom array PostgreSQL (`bigint[]`, `text[]`) di migration Laravel dibentuk menggunakan `DB::statement` setelah `Schema::create`.
- Semua tabel menggunakan pola soft delete via `deleted_at` (tanpa `softDeletes()` bawaan Laravel).
