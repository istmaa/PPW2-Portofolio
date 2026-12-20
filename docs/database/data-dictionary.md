# Data Dictionary - HQ Portfolio

Kamus data lengkap untuk seluruh **14 tabel** yang dibentuk oleh 16 migration pada `database/migrations/` dan diverifikasi terhadap struktur MySQL 8.0 aktual (`InnoDB`, `utf8mb4_unicode_ci`).

Lihat diagram visual pada [erd.png](erd.png) dan ringkasan arsitektur pada [README.md](README.md).

---

## 1. Portfolio Catalog Domain

### `categories`

- **Tujuan**: Menyimpan kategori pengelompokan proyek untuk filter katalog publik dan endpoint `GET /api/categories`.
- **Model Eloquent**: `App\Models\Category` (`hasMany` -> `Project`)
- **Migration**: `2026_11_23_112631_create_categories_table.php`

| Column | Data Type | Key / Index | Nullable / Default | Keterangan |
|---|---|---|---|---|
| `id` | `bigint unsigned` | `PK` (`AUTO_INCREMENT`) | `NOT NULL` | Identifier unik kategori. |
| `name` | `varchar(100)` | - | `NOT NULL` | Nama tampilan kategori (mis. `Web Development`). |
| `slug` | `varchar(120)` | `UK` (`categories_slug_unique`) | `NOT NULL` | Slug URL unik untuk query `?category=<slug>`. |
| `created_at` | `timestamp` | - | `NULL` | Waktu pembuatan record. |
| `updated_at` | `timestamp` | - | `NULL` | Waktu pembaruan terakhir. |

### `projects`

- **Tujuan**: Menyimpan seluruh data proyek portofolio, metadata domain, status publikasi, dan soft delete.
- **Model Eloquent**: `App\Models\Project` (`belongsTo` -> `Category`, `hasMany` -> `ProjectImage`, `SoftDeletes`)
- **Migration**:
  - `2026_09_19_105847_create_projects_table.php`
  - `2026_10_05_112509_add_status_to_projects_table.php`
  - `2026_10_05_112512_add_soft_deletes_to_projects_table.php`
  - `2026_11_09_111658_add_thumbnail_to_projects_table.php`
  - `2026_11_16_100000_add_technology_and_project_date_to_projects_table.php`
  - `2026_11_23_112632_add_slug_and_category_id_to_projects_table.php`
  - `2026_12_20_000001_add_portfolio_metadata_to_projects_table.php`

| Column | Data Type | Key / Index | Nullable / Default | Keterangan |
|---|---|---|---|---|
| `id` | `bigint unsigned` | `PK` (`AUTO_INCREMENT`) | `NOT NULL` | Identifier unik proyek. |
| `title` | `varchar(200)` | - | `NOT NULL` | Judul proyek. |
| `slug` | `varchar(160)` | `UK` (`projects_slug_unique`) | `NULL` | Slug unik untuk route binding API `/api/projects/{project:slug}`. |
| `category_id` | `bigint unsigned` | `FK` -> `categories.id` (`ON DELETE SET NULL`), `IDX` | `NULL` | Relasi ke kategori proyek. |
| `description` | `mediumtext` | - | `NOT NULL` | Ringkasan dan penjelasan detail proyek. |
| `status` | `enum('draft','published')` | - | `NOT NULL`, default `'draft'` | Status visibilitas publik (`draft` disembunyikan dari guest). |
| `project_type` | `varchar(30)` | - | `NOT NULL`, default `'sample'` | Klasifikasi proyek: `actual` (Selected Work), `planned` (In Planning), atau `sample` (Practice & Demo). |
| `is_featured` | `tinyint(1)` | - | `NOT NULL`, default `0` | Penanda prioritas tampil pada bagian Selected Projects di beranda. |
| `technology` | `varchar(255)` | - | `NULL` | Stack utama proyek untuk filter katalog (`Laravel`, `PHP`, `Java`, `Kotlin`, dll.). |
| `project_date` | `date` | - | `NULL` | Tanggal pengerjaan atau rilis proyek untuk sorting `newest`/`oldest`. |
| `thumbnail` | `varchar(255)` | - | `NULL` | Path relatif gambar sampul (`images/projects/...` atau `projects/thumbnails/...` di disk `public`). |
| `repository_url` | `varchar(255)` | - | `NULL` | Tautan repositori kode sumber (GitHub). |
| `live_url` | `varchar(255)` | - | `NULL` | Tautan aplikasi live demo jika tersedia. |
| `created_at` | `timestamp` | - | `NULL` | Waktu pembuatan record. |
| `updated_at` | `timestamp` | - | `NULL` | Waktu pembaruan terakhir. |
| `deleted_at` | `timestamp` | - | `NULL` | Penanda soft delete (Trash) oleh trait `SoftDeletes`. |

### `project_images`

- **Tujuan**: Menyimpan gambar galeri tambahan milik masing-masing proyek.
- **Model Eloquent**: `App\Models\ProjectImage` (`belongsTo` -> `Project`)
- **Migration**: `2026_11_09_111708_create_project_images_table.php`

| Column | Data Type | Key / Index | Nullable / Default | Keterangan |
|---|---|---|---|---|
| `id` | `bigint unsigned` | `PK` (`AUTO_INCREMENT`) | `NOT NULL` | Identifier unik gambar galeri. |
| `project_id` | `bigint unsigned` | `FK` -> `projects.id` (`ON DELETE CASCADE`), `IDX` | `NOT NULL` | Referensi ke proyek pemilik gambar. |
| `image` | `varchar(255)` | - | `NOT NULL` | Path file gambar di disk `public` (`projects/gallery/...`). |
| `caption` | `varchar(255)` | - | `NULL` | Keterangan opsional untuk gambar galeri. |
| `sort_order` | `int` | - | `NOT NULL`, default `0` | Urutan tampilan gambar pada halaman detail proyek. |
| `created_at` | `timestamp` | - | `NULL` | Waktu unggah gambar. |
| `updated_at` | `timestamp` | - | `NULL` | Waktu pembaruan terakhir. |

---

## 2. Profile & Inbox Domain

### `contacts`

- **Tujuan**: Menyimpan pesan masuk dari pengunjung melalui form `/contact` untuk dikelola di `/post/contacts`.
- **Model Eloquent**: `App\Models\Contact`
- **Migration**: `2026_11_23_112633_create_contacts_table.php`

| Column | Data Type | Key / Index | Nullable / Default | Keterangan |
|---|---|---|---|---|
| `id` | `bigint unsigned` | `PK` (`AUTO_INCREMENT`) | `NOT NULL` | Identifier unik pesan (dicatat sebagai `contact_id` di log queue). |
| `name` | `varchar(100)` | - | `NOT NULL` | Nama pengirim pesan. |
| `email` | `varchar(100)` | - | `NOT NULL` | Alamat email pengirim. |
| `subject` | `varchar(200)` | - | `NULL` | Subjek pesan (opsional). |
| `message` | `text` | - | `NOT NULL` | Isi pesan lengkap. |
| `is_read` | `tinyint(1)` | - | `NOT NULL`, default `0` | Status baca (`0` = Belum dibaca, `1` = Sudah dibaca saat detail dibuka admin). |
| `created_at` | `timestamp` | - | `NULL` | Waktu pesan diterima. |
| `updated_at` | `timestamp` | - | `NULL` | Waktu pembaruan status pesan. |

### `experiences`

- **Tujuan**: Menyimpan riwayat organisasi dan aktivitas untuk halaman `/about`, di-cache dengan kunci `portfolio.experiences`.
- **Model Eloquent**: `App\Models\Experience`
- **Migration**: `2026_11_29_091425_create_experiences_table.php`

| Column | Data Type | Key / Index | Nullable / Default | Keterangan |
|---|---|---|---|---|
| `id` | `bigint unsigned` | `PK` (`AUTO_INCREMENT`) | `NOT NULL` | Identifier unik pengalaman. |
| `role` | `varchar(120)` | - | `NOT NULL` | Peran atau jabatan dalam organisasi/kegiatan. |
| `organization` | `varchar(150)` | - | `NOT NULL` | Nama organisasi, komunitas, atau institusi. |
| `period` | `varchar(60)` | - | `NOT NULL` | Rentang waktu (mis. `2026 - Sekarang`). |
| `description` | `text` | - | `NOT NULL` | Ringkasan tanggung jawab dan aktivitas. |
| `sort_order` | `int unsigned` | - | `NOT NULL`, default `0` | Urutan tampilan dari kecil ke besar. |
| `created_at` | `timestamp` | - | `NULL` | Waktu pembuatan record. |
| `updated_at` | `timestamp` | - | `NULL` | Waktu pembaruan terakhir. |

### `educations`

- **Tujuan**: Menyimpan riwayat pendidikan untuk halaman `/about` dan `/education`, di-cache dengan kunci `portfolio.educations`.
- **Model Eloquent**: `App\Models\Education` (`$table = 'educations'`)
- **Migration**: `2026_11_29_091426_create_education_table.php`

| Column | Data Type | Key / Index | Nullable / Default | Keterangan |
|---|---|---|---|---|
| `id` | `bigint unsigned` | `PK` (`AUTO_INCREMENT`) | `NOT NULL` | Identifier unik riwayat pendidikan. |
| `institution` | `varchar(150)` | - | `NOT NULL` | Nama universitas atau sekolah. |
| `program` | `varchar(150)` | - | `NOT NULL` | Program studi atau kurikulum (mis. `D-IV Teknologi Rekayasa Perangkat Lunak`). |
| `period` | `varchar(60)` | - | `NOT NULL` | Tahun menempuh pendidikan. |
| `description` | `text` | - | `NOT NULL` | Ringkasan mata kuliah relevan atau fokus studi. |
| `sort_order` | `int unsigned` | - | `NOT NULL`, default `0` | Urutan tampilan dari kecil ke besar. |
| `created_at` | `timestamp` | - | `NULL` | Waktu pembuatan record. |
| `updated_at` | `timestamp` | - | `NULL` | Waktu pembaruan terakhir. |

---

## 3. Authentication & Sessions (Laravel)

### `users`

- **Tujuan**: Menyimpan akun autentikasi aplikasi dan hak akses peran (`user` atau `admin`).
- **Model Eloquent**: `App\Models\User` (`isAdmin()`)
- **Migration**:
  - `0001_01_01_000000_create_users_table.php`
  - `2026_10_29_063211_add_role_to_users_table.php`

| Column | Data Type | Key / Index | Nullable / Default | Keterangan |
|---|---|---|---|---|
| `id` | `bigint unsigned` | `PK` (`AUTO_INCREMENT`) | `NOT NULL` | Identifier unik pengguna. |
| `name` | `varchar(255)` | - | `NOT NULL` | Nama lengkap pengguna. |
| `email` | `varchar(255)` | `UK` (`users_email_unique`) | `NOT NULL` | Alamat email untuk login. |
| `email_verified_at` | `timestamp` | - | `NULL` | Waktu verifikasi email jika digunakan. |
| `password` | `varchar(255)` | - | `NOT NULL` | Hash password (di-cast `hashed` pada model). |
| `role` | `varchar(255)` | - | `NOT NULL`, default `'user'` | Peran otorisasi (`admin` / `user`); dikecualikan dari `$fillable`. |
| `remember_token` | `varchar(100)` | - | `NULL` | Token fitur Remember Me. |
| `created_at` | `timestamp` | - | `NULL` | Waktu pendaftaran akun. |
| `updated_at` | `timestamp` | - | `NULL` | Waktu pembaruan terakhir. |

### `sessions`

- **Tujuan**: Menyimpan sesi HTTP aktif saat `SESSION_DRIVER=database`.
- **Migration**: `0001_01_01_000000_create_users_table.php`

| Column | Data Type | Key / Index | Nullable / Default | Keterangan |
|---|---|---|---|---|
| `id` | `varchar(255)` | `PK` | `NOT NULL` | Session ID acak dari Laravel. |
| `user_id` | `bigint unsigned` | `IDX` (`sessions_user_id_index`) | `NULL` | Referensi logis ke `users.id` (tanpa constraint FK fisik; `NULL` untuk guest). |
| `ip_address` | `varchar(45)` | - | `NULL` | Alamat IPv4/IPv6 klien. |
| `user_agent` | `text` | - | `NULL` | String User-Agent browser. |
| `payload` | `longtext` | - | `NOT NULL` | Data sesi ter-serialize (termasuk token CSRF dan flash message). |
| `last_activity` | `int` | `IDX` (`sessions_last_activity_index`) | `NOT NULL` | Unix timestamp aktivitas terakhir untuk garbage collection sesi. |

### `password_reset_tokens`

- **Tujuan**: Menyimpan token reset password sementara untuk alur lupa password bawaan Laravel.
- **Migration**: `0001_01_01_000000_create_users_table.php`

| Column | Data Type | Key / Index | Nullable / Default | Keterangan |
|---|---|---|---|---|
| `email` | `varchar(255)` | `PK` | `NOT NULL` | Email akun yang meminta reset password. |
| `token` | `varchar(255)` | - | `NOT NULL` | Hash token reset password. |
| `created_at` | `timestamp` | - | `NULL` | Waktu pembuatan token untuk memeriksa masa kedaluwarsa. |

---

## 4. Cache & Queue Infrastructure (Laravel)

### `cache`

- **Tujuan**: Menyimpan pasangan key-value cache (`portfolio.experiences`, `portfolio.educations`, serta counter rate limiter) saat `CACHE_STORE=database`.
- **Migration**: `0001_01_01_000001_create_cache_table.php`

| Column | Data Type | Key / Index | Nullable / Default | Keterangan |
|---|---|---|---|---|
| `key` | `varchar(255)` | `PK` | `NOT NULL` | Kunci cache (sudah termasuk prefix konfigurasi Laravel). |
| `value` | `mediumtext` | - | `NOT NULL` | Nilai cache ter-serialize. |
| `expiration` | `bigint` | `IDX` (`cache_expiration_index`) | `NOT NULL` | Unix timestamp kedaluwarsa entri cache. |

### `cache_locks`

- **Tujuan**: Menyimpan atomic locks untuk mencegah race condition pada operasi cache.
- **Migration**: `0001_01_01_000001_create_cache_table.php`

| Column | Data Type | Key / Index | Nullable / Default | Keterangan |
|---|---|---|---|---|
| `key` | `varchar(255)` | `PK` | `NOT NULL` | Nama kunci lock. |
| `owner` | `varchar(255)` | - | `NOT NULL` | Identifier pemilik lock aktif. |
| `expiration` | `bigint` | `IDX` (`cache_locks_expiration_index`) | `NOT NULL` | Unix timestamp batas waktu lock. |

### `jobs`

- **Tujuan**: Antrean job tertunda (`Pending Jobs`) yang diproses oleh `php artisan queue:work` saat `QUEUE_CONNECTION=database`.
- **Migration**: `0001_01_01_000002_create_jobs_table.php`

| Column | Data Type | Key / Index | Nullable / Default | Keterangan |
|---|---|---|---|---|
| `id` | `bigint unsigned` | `PK` (`AUTO_INCREMENT`) | `NOT NULL` | Identifier unik job. |
| `queue` | `varchar(255)` | `IDX` (`jobs_queue_index`) | `NOT NULL` | Nama antrean (umumnya `default`). |
| `payload` | `longtext` | - | `NOT NULL` | Serialized JSON job (mis. `App\Jobs\SendContactNotification`). |
| `attempts` | `smallint unsigned` | - | `NOT NULL` | Jumlah percobaan eksekusi yang sudah dilakukan. |
| `reserved_at` | `int unsigned` | - | `NULL` | Unix timestamp saat worker mengambil job. |
| `available_at` | `int unsigned` | - | `NOT NULL` | Unix timestamp kapan job boleh dijalankan. |
| `created_at` | `int unsigned` | - | `NOT NULL` | Unix timestamp saat job masuk antrean. |

### `job_batches`

- **Tujuan**: Tabel standar Laravel untuk melacak eksekusi kumpulan job (`Bus::batch()`) apabila digunakan.
- **Migration**: `0001_01_01_000002_create_jobs_table.php`

| Column | Data Type | Key / Index | Nullable / Default | Keterangan |
|---|---|---|---|---|
| `id` | `varchar(255)` | `PK` | `NOT NULL` | UUID batch. |
| `name` | `varchar(255)` | - | `NOT NULL` | Nama batch. |
| `total_jobs` | `int` | - | `NOT NULL` | Jumlah total job dalam batch. |
| `pending_jobs` | `int` | - | `NOT NULL` | Sisa job yang belum selesai. |
| `failed_jobs` | `int` | - | `NOT NULL` | Jumlah job gagal dalam batch. |
| `failed_job_ids` | `longtext` | - | `NOT NULL` | Daftar JSON ID job yang gagal. |
| `options` | `mediumtext` | - | `NULL` | Opsi callback ter-serialize. |
| `cancelled_at` | `int` | - | `NULL` | Unix timestamp jika batch dibatalkan. |
| `created_at` | `int` | - | `NOT NULL` | Unix timestamp pembuatan batch. |
| `finished_at` | `int` | - | `NULL` | Unix timestamp penyelesaian batch. |

### `failed_jobs`

- **Tujuan**: Menyimpan riwayat job yang gagal melewati batas percobaan (`$tries = 2`) agar dapat diperiksa di Dashboard Admin atau diulang lewat `php artisan queue:retry`.
- **Migration**: `0001_01_01_000002_create_jobs_table.php`

| Column | Data Type | Key / Index | Nullable / Default | Keterangan |
|---|---|---|---|---|
| `id` | `bigint unsigned` | `PK` (`AUTO_INCREMENT`) | `NOT NULL` | Identifier unik baris gagal. |
| `uuid` | `varchar(255)` | `UK` (`failed_jobs_uuid_unique`) | `NOT NULL` | UUID job untuk perintah retry spesifik. |
| `connection` | `varchar(255)` | `IDX` (komposit) | `NOT NULL` | Nama koneksi queue (`database`). |
| `queue` | `varchar(255)` | `IDX` (komposit) | `NOT NULL` | Nama antrean asal job. |
| `payload` | `longtext` | - | `NOT NULL` | Payload JSON job saat gagal. |
| `exception` | `longtext` | - | `NOT NULL` | Pesan exception dan stack trace kegagalan. |
| `failed_at` | `timestamp` | `IDX` (komposit `connection, queue, failed_at`) | `NOT NULL`, default `CURRENT_TIMESTAMP` | Waktu kegagalan permanen dicatat. |
