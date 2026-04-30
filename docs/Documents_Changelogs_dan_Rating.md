# Dokumen Handover: Fitur Rating & Changelog

**Tanggal:** 3 Maret 2026  
**Dibuat Oleh:** Mohamad Lutfi

**Jira (tracking):**
- **Epic:** [TRF-410](https://sevima.atlassian.net/browse/TRF-410)
- **Stories:** [TRF-521](https://sevima.atlassian.net/browse/TRF-521) · [TRF-522](https://sevima.atlassian.net/browse/TRF-522) · [TRF-523](https://sevima.atlassian.net/browse/TRF-523) · [TRF-524](https://sevima.atlassian.net/browse/TRF-524) · [TRF-525](https://sevima.atlassian.net/browse/TRF-525) · [TRF-526](https://sevima.atlassian.net/browse/TRF-526)

Dokumen ini menjelaskan fitur **Rating** dan **Changelog** beserta dokumentasi API untuk keperluan handover tim.

---

## Daftar Isi

1. [Fitur Rating](#1-fitur-rating)
2. [Fitur Changelog](#2-fitur-changelog)
3. [Dokumentasi API Rating](#3-dokumentasi-api-rating)
4. [Dokumentasi API Changelog](#4-dokumentasi-api-changelog)
5. [Dokumentasi API Admin (Rating Quality & Changelog Cache)](#5-dokumentasi-api-admin)
6. [Hal yang Perlu Di-handover ke Tim](#6-hal-yang-perlu-di-handover-ke-tim)
7. [Screenshots (Rating & Changelog)](#7-screenshots-rating--changelog)

---

## 1. Fitur Rating

### 1.1 Ringkasan

Fitur rating memungkinkan user (per tenant/client dan per modul) memberi penilaian untuk modul navigasi dengan tiga dimensi: **rating_fitur**, **rating_kemudahan**, **rating_kenyamanan** (skala 1–5) dan **feedback** (opsional). Rating dapat di-enable/disable per tenant per modul. Re-rating diperbolehkan dengan cooldown **1 hari** sejak rating terakhir.

### 1.2 Arsitektur & File Penting

| Layer | File |
|-------|------|
| **API Controller** | `app/Http/Controllers/Api/v1/RatingController.php` |
| **Service** | `app/Services/Api/RatingManagementService.php` |
| **Model** | `app/Models/NavModuleRating.php`, `app/Models/ClientModuleRatingSetting.php` |
| **Setting per client** | `ApplicationClientManagementService::getModuleRatingSetting()`, `setModuleRatingEnabled()`, `setModuleRatingDisabled()` di `app/Services/ApplicationClientManagementService.php` |
| **Web (admin)** | `app/Http/Controllers/Web/RatingController.php`, `app/Http/Controllers/Web/ClientController.php` (enable/disable rating) |
| **Laporan kualitas** | `app/Services/RatingQualityReportService.php`, `app/Http/Controllers/Api/v1/RatingQualityController.php` |

### 1.3 Web Admin (Rating)

| Method | URL | Keterangan |
|--------|-----|------------|
| GET | `/apps/{app}/ratings` | Daftar klien & pengaturan rating |
| GET | `/apps/{app}/ratings/{id}` | Detail rating per client |
| GET | `/apps/{app}/rating-quality` | Laporan kualitas rating |
| GET | `/apps/{app}/rating-quality/chart` | Chart kualitas |
| PUT | `/apps/{app}/clients/{id}/rating/enable` | Enable rating (body: `module_code`) |
| PUT | `/apps/{app}/clients/{id}/rating/disable` | Disable rating (body: `module_code`) |

### 1.4 Aturan Bisnis

- Satu user (client_id + user_email) hanya boleh punya **satu rating per module_code**. Create kedua kali → **409 Conflict**.
- **Re-rate** hanya boleh jika `updated_at` ≥ 1 hari (default) → jika belum → **429 Too Many Requests**. Untuk mengubah cooldown (mis. 3 hari), lihat [§1.8 Mengubah Cooldown Re-rate](#18-mengubah-cooldown-re-rate-mis-dari-1-hari-menjadi-3-hari).
- Jika rating untuk tenant/module **disabled** → **403 Forbidden**.
- `is_rating_enabled` diambil dari tabel `client_module_rating_settings`.

### 1.5 Database

- **nav_module_ratings**: `id`, `client_id`, `user_email`, `user_name`, `module_code`, `rating_fitur`, `rating_kemudahan`, `rating_kenyamanan`, `feedback`, `created_at`, `updated_at`. Unique: satu user (client + email) hanya satu rating per `module_code`.
- **client_module_rating_settings**: `id`, `client_id`, `module_code`, `is_rating_enabled`, `timestamps`. Unique: `(client_id, module_code)`.

**Migrations:**  
`database/migrations/2026_02_17_173546_create_nav_module_ratings_table.php`,  
`2026_02_17_173547_create_client_module_rating_settings_table.php`,  
plus migrasi tambahan: feedback, user_name/user_email, dan penghapusan `application_user_id`.

### 1.6 Tipe Rating: Inline dan Floating

Widget rating (`<nav-rating>`) mendukung dua **placement** (tipe tampilan):

| Aspek | **Floating** (default) | **Inline** |
|-------|------------------------|------------|
| **Atribut** | `placement="floating"` atau tanpa atribut | `placement="inline"` |
| **Posisi** | Ikon fixed di pojok kanan bawah (bottom-right) | Mengikuti alur dokumen; trigger adalah konten yang Anda letakkan di dalam tag |
| **Trigger** | Ikon bintang + tooltip dari widget | Tombol/link/konten custom yang Anda tulis di dalam `<nav-rating>...</nav-rating>` |
| **Visibilitas** | Ikon **disembunyikan** jika user sudah rating dan masih cooldown (tidak boleh re-rate) | Trigger **selalu tampil**; saat diklik, jika masih cooldown akan muncul pesan |
| **Panel rating** | Dibuka di atas ikon floating | Dibuka sebagai panel mengambang (fixed bottom-right) di dalam shadow DOM |
| **Use case** | CTA rating global tanpa mengubah layout halaman | CTA rating di tengah konten (mis. di bawah artikel, di sidebar, di footer) |

**Ringkas:**
- **Floating** — widget menyediakan ikon sendiri; cocok untuk “Beri rating” yang tidak mengganggu layout.
- **Inline** — aplikasi host menyediakan trigger (button/link) sendiri; cocok untuk integrasi di dalam teks atau komponen tertentu.

### 1.7 Integrasi Rating Inline (Cara & Contoh)

Rating widget menggunakan custom element **`<nav-rating>`**. Untuk **rating inline**, aplikasi host harus sudah memuat script navigasi (yang mendefinisikan `nav-rating`) dan user sudah login (token + application-id tersedia).

#### Prasyarat

1. **Script navigasi** sudah di-include di root template (satu kali):
   ```html
   <script type="module" src="{BASE_URL}/build/assets/navigation.js"></script>
   ```
2. **Token** dan **application-id** sudah diset (bisa lewat atribut atau `localStorage`):
   - `localStorage._navigation__token`
   - `localStorage._navigation__application-id`
3. Rating untuk **modul** dan **tenant** sudah diaktifkan di admin (Pengaturan Rating Modul).

#### Atribut `<nav-rating>`

| Atribut | Wajib | Nilai | Keterangan |
|---------|--------|-------|------------|
| `module-code` | Ya | string | Kode modul (harus sama dengan modul yang diaktifkan rating-nya) |
| `placement` | Tidak | `inline` \| `floating` | Default: `floating` |
| `token` | Tidak* | string | JWT token; jika tidak diisi diambil dari localStorage |
| `application-id` | Tidak* | string | ID aplikasi; jika tidak diisi diambil dari localStorage |

\* Salah satu sumber (atribut atau localStorage) harus tersedia.

#### Contoh Sederhana: Rating Inline

**Contoh 1: Tombol teks**

```html
<nav-rating placement="inline" module-code="home">
  <button type="button">Beri Rating</button>
</nav-rating>
```

**Contoh 2: Tombol dengan ikon (mis. Font Awesome)**

```html
<nav-rating placement="inline" module-code="home">
  <button type="button" class="btn btn-primary">
    <i class="fa fa-star"></i> <span>Rating</span>
  </button>
</nav-rating>
```

**Contoh 3: Link seperti teks**

```html
<nav-rating placement="inline" module-code="dashboard">
  <a href="#" onclick="return false;">Beri penilaian untuk modul ini</a>
</nav-rating>
```

**Contoh 4: Dengan token dan application-id di atribut (opsional)**

```html
<nav-rating
  placement="inline"
  module-code="home"
  token="eyJhbGciOiJIUzI1NiIs..."
  application-id="1"
>
  <button type="button">Beri Rating</button>
</nav-rating>
```

**Perilaku:**
- Klik pada konten di dalam `<nav-rating>` akan membuka panel rating (form bintang + feedback).
- Panel tampil sebagai overlay (fixed bottom-right). Setelah submit atau tutup, panel hilang dan trigger inline tetap ada.
- Jika user sudah rating dan masih dalam cooldown 1 hari, klik trigger akan menampilkan pesan bahwa re-rate baru bisa dilakukan setelah 1 hari.

**Catatan:** Ganti `siakad` dengan `module_code` yang sesuai dengan modul di aplikasi Anda dan yang sudah diaktifkan rating-nya untuk tenant tersebut.

### 1.8 Mengubah Cooldown Re-rate (mis. dari 1 hari menjadi 3 hari)

Cooldown re-rate saat ini **1 hari**: user baru boleh mengubah rating lagi jika `updated_at` rating terakhir sudah ≥ 1 hari. Jika ingin memperpanjang menjadi **3 hari** (atau nilai lain), ubah di **3 tempat** berikut.

#### 1. Service: logika status `can_re_rate`

**File:** `app/Services/Api/RatingManagementService.php`

- **Baris ~37–38** (di method `getRatingStatus`):  
  Ganti `>= 1` menjadi `>= 3` (atau jumlah hari yang diinginkan).
  ```php
  // Sebelum (1 hari):
  $canReRate = $rating !== null && $rating->updated_at->diffInDays(now()) >= 1;

  // Sesudah (3 hari):
  $canReRate = $rating !== null && $rating->updated_at->diffInDays(now()) >= 3;
  ```

- **Baris ~135–137** (di method `updateRating`):  
  Ganti `< 1` menjadi `< 3` dan sesuaikan pesan exception jika perlu.
  ```php
  // Sebelum (1 hari):
  if ($rating->updated_at->diffInDays(now()) < 1) {
      throw new \Exception('Re-rating is allowed after 1 day from last rating', 429);
  }

  // Sesudah (3 hari):
  if ($rating->updated_at->diffInDays(now()) < 3) {
      throw new \Exception('Re-rating is allowed after 3 days from last rating', 429);
  }
  ```

#### 2. Controller: pesan response API (user-facing)

**File:** `app/Http/Controllers/Api/v1/RatingController.php`

- **Baris ~124** (di method `update`, catch 429):  
  Sesuaikan pesan yang dikembalikan ke client.
  ```php
  // Sebelum:
  $this->message = 'You can update your rating after 1 day from your last rating.';

  // Sesudah (3 hari):
  $this->message = 'You can update your rating after 3 days from your last rating.';
  ```

#### Ringkasan perubahan (contoh 3 hari)

| File | Lokasi | Perubahan |
|------|--------|-----------|
| `app/Services/Api/RatingManagementService.php` | `getRatingStatus`: kondisi `can_re_rate` | `>= 1` → `>= 3` |
| `app/Services/Api/RatingManagementService.php` | `updateRating`: cek cooldown + exception | `< 1` → `< 3`, dan teks "1 day" → "3 days" |
| `app/Http/Controllers/Api/v1/RatingController.php` | `update`: response 429 | Pesan "1 day" → "3 days" |

**Opsional (agar mudah diubah ke depan):** bisa ekstrak nilai hari ke konstanta di `RatingManagementService` (mis. `private const RE_RATE_COOLDOWN_DAYS = 3`) atau ke `config/services.php`, lalu gunakan konstanta/config tersebut di kedua kondisi dan di pesan. Jika pesan harus dinamis (mis. "after X days"), bisa dibaca dari config/lang.

---

## 2. Fitur Changelog

### 2.1 Ringkasan

Changelog menampilkan daftar dan detail rilis per aplikasi, per modul, per role. Data dilayani dari **file JSON statis** (bukan langsung dari DB) untuk performa. File di-generate dari database (saat publish/save atau via command). Ada halaman **public** dan API untuk aplikasi (list, detail, mark as read).

### 2.2 Arsitektur & File Penting

| Layer | File |
|-------|------|
| **API Controller** | `app/Http/Controllers/Api/v1/ChangelogController.php` |
| **Service (API + generate JSON)** | `app/Services/Api/ChangelogManagementService.php` |
| **Service (Web/Public)** | `app/Services/ChangelogManagementService.php` |
| **Model** | `app/Models/Changelog.php`, `app/Models/ChangelogDetail.php`, `app/Models/ChangelogRead.php` |
| **Enum** | `app/Enums/ChangelogType.php` (new_feature, improvement, bug_fix, security_update, deprecation) |
| **Web (admin)** | `app/Http/Controllers/Web/ChangelogController.php` |
| **Web (public)** | `app/Http/Controllers/Web/ChangelogPublicController.php` |

### 2.3 Struktur File JSON

- **Lokasi:** `storage/app/public/changelogs/{applicationId}/{moduleCode}/{roleCode}/`
- **list.json:** Array daftar changelog (id, slug, release_date, version, description, platform, release_date_format).
- **{slug}.json:** Satu file per rilis; berisi detail + `types` (per ChangelogType) dengan detail item (title, description).

API list/detail membaca dari sini; jika file belum ada, service akan memanggil `generateChangelogJsonForModuleRole()` lalu melayani response dari file.

### 2.4 Web Admin & Public

- **Admin:** Resource `changelogs` (CRUD), `PUT .../changelogs/{id}/publish`, `PUT .../changelogs/{id}/unpublish` (routes di `routes/web.php` dengan prefix apps).
- **Public:** `GET /changelog`, `GET /changelog/{slug}` (ChangelogPublicController).

### 2.5 Tipe Changelog (ChangelogType)

- New Feature, Improvement, Bug Fix, Security Update, Deprecation.  
Urutan tampil di public mengikuti `ChangelogType::displayOrder()`.

### 2.6 Catatan Penting

- Setelah **publish** atau update changelog, backend memanggil `ChangelogManagementService::saveCache($changelogId)` yang menulis cache + file JSON dan trigger generate halaman public.
- **clearCache** menghapus cache dan folder static per (app, module, role). Setelah itu, list/detail akan trigger generate on-demand saat API dipanggil.
- Storage `public` (symlink `storage/app/public`) harus tersedia agar file changelog bisa diakses.

### 2.7 Halaman Public `/changelog`

Halaman ini ditujukan untuk user publik (tidak perlu login) untuk melihat daftar dan detail changelog aplikasi.

**Route & Controller:**

- `GET /changelog` → `ChangelogPublicController@index` (nama route: `changelog.public`)  
- `GET /changelog/{slug}` → `ChangelogPublicController@show` (nama route: `changelog.public.show`)

#### 2.7.1 Daftar Changelog (`GET /changelog`)

- **Query parameter:**
  - `application_id` (opsional, integer): ID aplikasi yang changelog-nya ingin ditampilkan. Jika kosong, akan memakai aplikasi pertama di tabel `applications`.
  - `module` (opsional, string): `module_code` untuk memfilter changelog berdasarkan modul tertentu.
  - `page` (opsional, integer, default 1): nomor halaman; nilai < 1 akan dipaksa menjadi 1.
- **Perilaku:**
  1. Mencoba melayani dari **file HTML statis** lebih dulu (SSG) di `storage/app/public/changelog-public/{application_id}/`:
     - `index.html` (halaman 1 tanpa filter modul),
     - `page-{N}.html` (halaman N tanpa filter modul),
     - `{module}.html` (halaman 1 dengan filter modul),
     - `{module}-page-{N}.html` (halaman N dengan filter modul).
  2. Jika file statis ditemukan, akan di-serve langsung sebagai HTML (`Content-Type: text/html; charset=UTF-8`).
  3. Jika **tidak ada file statis**, fallback ke mode **dinamis**:
     - Data diambil dari model `Knowledgebase\Changelog` (hanya yang `is_published = true`, diurutkan `release_date` desc, lalu `id` desc).
     - Jika `application_id` diisi, query difilter per aplikasi.
     - Jika `module` diisi, query difilter berdasarkan relasi ke `modules.module_code`.
     - View yang digunakan: `resources/views/pages/changelog-public.blade.php`.

#### 2.7.2 Detail Changelog (`GET /changelog/{slug}`)

- **Path parameter:**
  - `slug` (string): slug changelog yang sudah dipublish.
- **Perilaku:**
  1. Mencari changelog dengan `slug` dan `is_published = true`. Jika tidak ditemukan → 404.
  2. Mencoba melayani dari file HTML statis:
     - Path: `storage/app/public/changelog-public/{application_id}/{slug}.html`.
  3. Jika file ada, di-serve langsung sebagai HTML. Jika tidak ada, fallback ke mode dinamis:
     - Data diambil dari model `Knowledgebase\Changelog` beserta relasi `changelogDetails` dan `module`.
     - View yang digunakan: `resources/views/pages/changelog-detail-public.blade.php`.

#### 2.7.3 Integrasi di SIAKAD v1

Untuk SIAKAD v1, integrasi tampilan changelog publik (list & detail) dilakukan di codebase lama dengan file utama berikut:

- `/siacloud/common/views/list_changelog.php` — halaman daftar changelog.
- `/siacloud/common/views/view_changelog.php` — halaman detail changelog.
- `/siacloud/common/views/include/inc_navigation.php` — bagian include navigasi/menu (termasuk link menuju halaman changelog).

Catatan:
- Flow data changelog tetap bersumber dari backend Journey (API/SSG) seperti dijelaskan di atas; SIAKAD v1 hanya bertindak sebagai consumer/frontend.
- Perubahan struktur data/API changelog di Journey perlu dicek kompatibilitasnya dengan implementasi di file-file SIAKAD v1 tersebut.

**Catatan umum:**  
Halaman public ini **membaca dari tabel knowledgebase changelog** dan/atau file HTML statis `changelog-public`. Perubahan konten di admin (publish/unpublish/edit changelog) perlu memastikan proses generate cache/halaman statis tetap berjalan (melalui `ChangelogManagementService::saveCache` dan service `App\Services\ChangelogManagementService` yang mengelola SSG untuk public changelog).

---

## 3. Dokumentasi API Rating

**Base URL:** `{BASE_URL}/api/v1`  
**Autentikasi:** Semua endpoint Rating memakai middleware `api.authorization` (Bearer token / token aplikasi sesuai implementasi AuthorizationService).

**Format response standar:**

```json
{
  "status": 200,
  "message": "Pesan sukses atau error",
  "data": { }
}
```

---

### 3.1 GET Rating Status

Mengecek status rating user untuk suatu modul (sudah rating atau belum, enabled, boleh re-rate atau tidak).

**Endpoint:** `GET /api/v1/ratings/status`

**Query Parameters:**

| Parameter   | Tipe   | Wajib | Keterangan    |
|------------|--------|-------|---------------|
| module_code | string | Ya    | Kode modul    |

**Contoh Request:**

```http
GET /api/v1/ratings/status?module_code=siakad
Authorization: Bearer {token}
```

**Response Sukses (200 OK):**

```json
{
  "status": 200,
  "message": "Rating status retrieved successfully",
  "data": {
    "has_rated": true,
    "is_rating_enabled": true,
    "can_re_rate": false,
    "rating": {
      "id": 1,
      "module_code": "siakad",
      "rating_fitur": 5,
      "rating_kemudahan": 4,
      "rating_kenyamanan": 5,
      "feedback": "Sangat membantu.",
      "created_at": "2026-02-17T10:00:00.000000Z",
      "updated_at": "2026-02-17T10:00:00.000000Z"
    }
  }
}
```

**Response jika belum pernah rating (200 OK):**

```json
{
  "status": 200,
  "message": "Rating status retrieved successfully",
  "data": {
    "has_rated": false,
    "is_rating_enabled": true,
    "can_re_rate": false,
    "rating": null
  }
}
```

**Field:**
- `has_rated` — User sudah pernah rating modul ini.
- `is_rating_enabled` — Rating di-enable untuk tenant + modul ini.
- `can_re_rate` — Boleh update rating (hanya true jika sudah pernah rating dan terakhir update ≥ 1 hari).
- `rating` — Objek rating terakhir atau `null`.

---

### 3.2 POST Create Rating

Menyimpan rating baru. Satu user hanya boleh satu rating per modul per tenant.

**Endpoint:** `POST /api/v1/ratings`

**Headers:**

| Header        | Nilai              |
|---------------|--------------------|
| Content-Type  | application/json   |
| Authorization | Bearer {token}     |

**Body (JSON):**

| Field              | Tipe   | Wajib | Validasi      | Keterangan                    |
|--------------------|--------|-------|---------------|-------------------------------|
| module_code        | string | Ya    | -             | Kode modul                    |
| rating_fitur       | integer| Ya    | min:1, max:5  | Rating fitur (1–5)            |
| rating_kemudahan   | integer| Ya    | min:1, max:5  | Rating kemudahan (1–5)       |
| rating_kenyamanan  | integer| Ya    | min:1, max:5  | Rating kenyamanan (1–5)      |
| feedback           | string | Tidak | nullable, max:2000 | Feedback opsional     |

**Contoh Request:**

```http
POST /api/v1/ratings
Content-Type: application/json
Authorization: Bearer {token}

{
  "module_code": "siakad",
  "rating_fitur": 5,
  "rating_kemudahan": 4,
  "rating_kenyamanan": 5,
  "feedback": "Fitur sangat membantu."
}
```

**Response Sukses (201 Created):**

```json
{
  "status": 201,
  "message": "Rating created successfully",
  "data": {
    "id": 1,
    "module_code": "siakad",
    "rating_fitur": 5,
    "rating_kemudahan": 4,
    "rating_kenyamanan": 5,
    "created_at": "2026-02-17T10:00:00.000000Z"
  }
}
```

**Response Error (403 Forbidden) — Rating disabled:**

```json
{
  "status": 403,
  "message": "Rating is disabled for this tenant.",
  "data": null
}
```

**Response Error (409 Conflict) — Sudah pernah rating:**

```json
{
  "status": 409,
  "message": "You have already rated this module.",
  "data": null
}
```

---

### 3.3 PUT Update Rating (Re-rate)

Update rating yang sudah ada. Hanya boleh jika cooldown ≥ 1 hari sejak rating terakhir.

**Endpoint:** `PUT /api/v1/ratings/{id}`

**Path Parameters:**

| Parameter | Tipe   | Keterangan   |
|-----------|--------|--------------|
| id        | integer| ID rating    |

**Headers:**

| Header        | Nilai              |
|---------------|--------------------|
| Content-Type  | application/json   |
| Authorization | Bearer {token}     |

**Body (JSON):**

| Field              | Tipe   | Wajib | Validasi      | Keterangan                    |
|--------------------|--------|-------|---------------|-------------------------------|
| rating_fitur       | integer| Ya    | min:1, max:5  | Rating fitur (1–5)            |
| rating_kemudahan   | integer| Ya    | min:1, max:5  | Rating kemudahan (1–5)       |
| rating_kenyamanan  | integer| Ya    | min:1, max:5  | Rating kenyamanan (1–5)      |
| feedback           | string | Tidak | nullable, max:2000 | Feedback (kosong = hapus) |

**Contoh Request:**

```http
PUT /api/v1/ratings/1
Content-Type: application/json
Authorization: Bearer {token}

{
  "rating_fitur": 4,
  "rating_kemudahan": 5,
  "rating_kenyamanan": 4,
  "feedback": "Updated feedback."
}
```

**Response Sukses (200 OK):**

```json
{
  "status": 200,
  "message": "Rating updated successfully",
  "data": {
    "id": 1,
    "module_code": "siakad",
    "rating_fitur": 4,
    "rating_kemudahan": 5,
    "rating_kenyamanan": 4,
    "created_at": "2026-02-17T10:00:00.000000Z",
    "updated_at": "2026-02-18T11:00:00.000000Z"
  }
}
```

**Response Error (404 Not Found):**

```json
{
  "status": 404,
  "message": "Rating not found.",
  "data": null
}
```

**Response Error (429 Too Many Requests) — Cooldown 1 hari:**

```json
{
  "status": 429,
  "message": "You can update your rating after 1 day from your last rating.",
  "data": null
}
```

**Response Error (403 Forbidden) — Rating disabled:**

```json
{
  "status": 403,
  "message": "Rating is disabled for this tenant.",
  "data": null
}
```

---

## 4. Dokumentasi API Changelog

**Base URL:** `{BASE_URL}/api/v1`  
**Autentikasi:** Middleware `api.authorization` (Bearer token).

**Format response:** Sama seperti Rating (`status`, `message`, `data`).

---

### 4.1 GET Daftar Changelog

Mendapatkan daftar changelog (paginated) per modul. Data dari file JSON (list.json + {slug}.json).

**Endpoint:** `GET /api/v1/changelogs`

**Query Parameters:**

| Parameter   | Tipe   | Wajib | Default | Keterangan        |
|------------|--------|-------|---------|-------------------|
| module_code| string | Ya    | -       | Kode modul        |
| page       | integer| Tidak | 1       | Halaman           |
| limit      | integer| Tidak | 10      | Item per halaman (max 100) |

**Contoh Request:**

```http
GET /api/v1/changelogs?module_code=siakad&page=1&limit=10
Authorization: Bearer {token}
```

**Response Sukses (200 OK):**

```json
{
  "status": 200,
  "message": "Changelogs retrieved successfully",
  "data": {
    "per_page": 10,
    "current_page": 1,
    "has_more_pages": true,
    "data": [
      {
        "id": 1,
        "slug": "release-februari-2026",
        "release_date": "2026-02-01",
        "release_date_format": "1 Februari 2026",
        "version": "1.2.0",
        "description": "Release notes",
        "platform": "web",
        "types": [
          {
            "label": "New Feature",
            "details": [
              {
                "id": 1,
                "title": "Fitur baru A",
                "description": "Deskripsi singkat"
              }
            ]
          },
          {
            "label": "Bug Fix",
            "details": [
              {
                "id": 2,
                "title": "Perbaikan bug B",
                "description": null
              }
            ]
          }
        ]
      }
    ]
  }
}
```

---

### 4.2 GET Detail Changelog

Mendapatkan detail satu changelog berdasarkan ID.

**Endpoint:** `GET /api/v1/changelogs/{id}`

**Path Parameters:**

| Parameter | Tipe   | Keterangan   |
|-----------|--------|--------------|
| id        | integer| ID changelog |

**Query Parameters:**

| Parameter   | Tipe   | Wajib | Keterangan |
|------------|--------|-------|------------|
| module_code| string | Ya    | Kode modul |

**Contoh Request:**

```http
GET /api/v1/changelogs/1?module_code=siakad
Authorization: Bearer {token}
```

**Response Sukses (200 OK):**

```json
{
  "status": 200,
  "message": "Changelog retrieved successfully",
  "data": {
    "id": 1,
    "slug": "release-februari-2026",
    "release_date": "2026-02-01",
    "release_date_format": "1 Februari 2026",
    "version": "1.2.0",
    "description": "Release notes",
    "image_overview": null,
    "platform": "web",
    "types": [
      {
        "label": "New Feature",
        "details": [
          {
            "id": 1,
            "title": "Fitur baru A",
            "description": "Deskripsi singkat"
          }
        ]
      }
    ]
  }
}
```

**Response Error (404):**  
`message` berisi "Changelog not found!" (dengan status 404).

---

### 4.3 PUT Mark Changelog as Read

Menandai changelog sudah dibaca oleh user (per module + role).

**Endpoint:** `PUT /api/v1/changelogs/{id}/read`

**Path Parameters:**

| Parameter | Tipe   | Keterangan   |
|-----------|--------|--------------|
| id        | integer| ID changelog |

**Query Parameters:**

| Parameter   | Tipe   | Wajib | Keterangan |
|------------|--------|-------|------------|
| module_code| string | Ya    | Kode modul |

**Contoh Request:**

```http
PUT /api/v1/changelogs/1/read?module_code=siakad
Authorization: Bearer {token}
```

**Response Sukses (200 OK):**

```json
{
  "status": 200,
  "message": "Changelog read successfully",
  "data": {
    "changelog_id": 1,
    "module_id": 1,
    "user_id": 1,
    "role_id": 1,
    "last_read_at": "2026-03-03T12:00:00.000000Z",
    "created_at": "2026-03-03T12:00:00.000000Z",
    "updated_at": "2026-03-03T12:00:00.000000Z"
  }
}
```

---

## 5. Dokumentasi API Admin

Endpoint berikut memakai middleware **AdminAuthorization** (untuk admin/super admin).

---

### 5.1 PUT Save Changelog Cache

Generate cache dan file JSON untuk satu changelog (biasanya dipanggil setelah publish/update).

**Endpoint:** `PUT /api/v1/changelogs/{id}/cache`

**Path Parameters:**

| Parameter | Tipe   | Keterangan   |
|-----------|--------|--------------|
| id        | integer| ID changelog |

**Contoh Request:**

```http
PUT /api/v1/changelogs/1/cache
Authorization: Bearer {admin_token}
```

**Response Sukses (200 OK):**

```json
{
  "status": 200,
  "message": "Changelog caches and files saved successfully",
  "data": null
}
```

---

### 5.2 DELETE Clear Changelog Cache

Menghapus cache dan file static changelog.

**Endpoint:** `DELETE /api/v1/changelogs/cache`

**Contoh Request:**

```http
DELETE /api/v1/changelogs/cache
Authorization: Bearer {admin_token}
```

**Response Sukses (200 OK):**

```json
{
  "status": 200,
  "message": "Changelog caches and files deleted successfully",
  "data": null
}
```

---

### 5.3 GET Rating Quality Report

Laporan agregasi rating per modul dan/atau per client (rata-rata per dimensi, jumlah responden). Untuk dashboard admin.

**Endpoint:** `GET /api/v1/rating-quality`

**Autentikasi:** Admin (middleware AdminAuthorization).

**Query Parameters:**

| Parameter      | Tipe   | Wajib | Keterangan                    |
|----------------|--------|-------|-------------------------------|
| application_id | integer| Ya    | ID aplikasi (harus ada di DB) |
| module_code    | string | Tidak| Filter per modul              |
| client_id      | integer| Tidak| Filter per client             |

**Contoh Request:**

```http
GET /api/v1/rating-quality?application_id=1&module_code=siakad&client_id=5
Authorization: Bearer {admin_token}
```

**Response Sukses (200 OK):**

```json
{
  "status": 200,
  "message": "Rating quality report retrieved successfully",
  "data": {
    "data": [
      {
        "module_code": "siakad",
        "module_name": "Siakad",
        "client_id": 5,
        "client_name": "PT Contoh",
        "avg_rating_fitur": 4.5,
        "avg_rating_kemudahan": 4.2,
        "avg_rating_kenyamanan": 4.8,
        "jumlah_responden": 10
      }
    ],
    "meta": {
      "application_id": 1,
      "filter": {
        "module_code": "siakad",
        "client_id": 5
      },
      "total_rows": 1
    }
  }
}
```

---

## 6. Hal yang Perlu Di-handover ke Tim

### Rating
- Endpoint API dan arti response code: **403** (rating disabled), **409** (sudah pernah rating), **429** (cooldown re-rate 1 hari).
- Lokasi enable/disable rating: **ClientController** + **ApplicationClientManagementService** (`setModuleRatingEnabled` / `setModuleRatingDisabled`).
- Aturan cooldown re-rate: **1 hari** sejak `updated_at` rating terakhir.
- Laporan kualitas: **RatingQualityReportService** & endpoint **GET /api/v1/rating-quality** (admin).

### Changelog
- Data API dilayani dari **file JSON**, bukan langsung dari DB.
- File JSON di-generate saat **publish** atau update changelog lewat **saveCache**; jika file belum ada, API akan trigger generate on-demand per (module, role).
- Path file: **`changelogs/{appId}/{moduleCode}/{roleCode}/`** (list.json + {slug}.json).
- Peran **saveCache** (generate cache + file per changelog) dan **clearCache** (hapus cache & file static).

### Environment
- Pastikan **storage/app/public** (symlink `public/storage`) tersedia agar file changelog dapat diakses.

---

## 7. Screenshots (Rating & Changelog)

Letakkan file gambar di folder **`docs/images/`**. Gunakan nama file di bawah (atau sesuaikan path di markdown). Format: PNG, JPG, atau SVG.

Path gambar memakai **`./images/...`** (relatif terhadap folder dokumen ini). Jika gambar tidak muncul di preview Cursor/VS Code: buka **Command Palette** → "Markdown: Open Preview" atau coba buka file `.md` ini di browser (extension Markdown Preview) / GitLab — path relatif akan di-resolve dari lokasi file.

### 7.1 Fitur Rating

| Keterangan | Nama file | Template |
|------------|-----------|----------|
| Widget rating — floating (ikon pojok kanan bawah) | `rating-floating.png` | ![Rating widget floating](./images/rating-floating.png) |
| Widget rating — inline (custom button) | `rating-inline.png` | ![Rating widget inline](./images/rating-inline.png) |
| Panel form rating (bintang + feedback) | `rating-panel.png` | ![Panel rating](./images/rating-panel.png) |
| Web Admin — Daftar pengaturan rating | `rating-admin-list.png` | ![Daftar rating admin](./images/rating-admin-list.png) |
| Web Admin — Detail rating per client | `rating-admin-detail.png` | ![Detail rating client](./images/rating-admin-detail.png) |
| Web Admin — Laporan kualitas rating | `rating-quality.png` | ![Rating quality](./images/rating-quality.png) |

### 7.2 Fitur Changelog

| Keterangan | Nama file | Template |
|------------|-----------|----------|
| Halaman — Daftar changelog | `changelog-public-list.png` | ![Changelog public - list](./images/changelog-public-list.png) |
| Halaman — Detail changelog | `changelog-public-detail.png` | ![Changelog public - detail](./images/changelog-public-detail.png) |
| Web Admin — Daftar changelog (CRUD) | `changelog-admin-list.png` | ![Changelog admin - list](./images/changelog-admin-list.png) |

---

*Dokumen handover ini dapat diperbarui seiring perubahan fitur. Untuk pertanyaan teknis, merujuk ke file sumber di bagian arsitektur.*
