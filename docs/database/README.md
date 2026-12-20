# Database Documentation - HQ Portfolio

Dokumentasi skema basis data aktual untuk proyek **HQ - Personal Developer Portfolio** (`Laravel 12.77.0`, `MySQL 8.0`, engine `InnoDB`, charset `utf8mb4_unicode_ci`).

Seluruh skema pada direktori ini disusun langsung dari 16 file migration di `database/migrations/`, lalu dicocokkan dengan 7 Eloquent model di `app/Models/` dan struktur `SHOW CREATE TABLE` pada database MySQL aktual.

- [Entity Relationship Diagram (PNG)](erd.png)
- [Sumber PlantUML (PUML)](erd.puml)
- [Data Dictionary Lengkap](data-dictionary.md)

## Entity Relationship Diagram

![HQ Portfolio Physical Database ERD](erd.png)

## Ringkasan Kelompok Tabel

Total terdapat **14 tabel** yang dibuat oleh 16 migration aktif (di luar tabel sistem `migrations` yang dibuat otomatis oleh Artisan):

1. **Portfolio Catalog Domain (3 tabel)**
   - `categories`: daftar kategori proyek (`Web Development`, `Mobile App`, `Backend & Services`, `IoT & Automation`).
   - `projects`: entitas inti katalog portofolio beserta metadata domain (`technology`, `project_date`, `project_type`, `is_featured`, `repository_url`, `live_url`), `status` (`draft`/`published`), `thumbnail`, dan `deleted_at` (Soft Deletes).
   - `project_images`: galeri gambar tambahan per proyek dengan pengurutan `sort_order`.
2. **Profile & Inbox Domain (3 tabel)**
   - `contacts`: pesan yang masuk dari formulir publik `/contact` beserta penanda baca `is_read`.
   - `experiences`: riwayat organisasi dan aktivitas yang di-cache menggunakan kunci `portfolio.experiences`.
   - `educations`: riwayat pendidikan yang di-cache menggunakan kunci `portfolio.educations`.
3. **Authentication & Sessions (3 tabel bawaan Laravel)**
   - `users`: akun pengguna beserta kolom `role` (`user` atau `admin`) yang diperiksa oleh middleware `EnsureAdmin`.
   - `sessions`: penyimpanan sesi login karena `SESSION_DRIVER=database`.
   - `password_reset_tokens`: token sementara fitur reset password bawaan Laravel.
4. **Cache & Queue Infrastructure (5 tabel bawaan Laravel)**
   - `cache` dan `cache_locks`: penyimpanan database cache (`CACHE_STORE=database`) dan atomic locks.
   - `jobs`, `job_batches`, dan `failed_jobs`: penyimpanan antrean database (`QUEUE_CONNECTION=database`) untuk job `App\Jobs\SendContactNotification` serta pencatatan job gagal.

## Penjelasan Relasi Penting

Terdapat **2 relasi Foreign Key fisik** di level database dan **1 referensi logis terindeks tanpa constraint FK**:

1. **`categories` ke `projects` (One-to-Many, Physical FK)**
   - Kolom `projects.category_id` merujuk ke `categories.id` melalui constraint `projects_category_id_foreign` dengan aturan `ON DELETE SET NULL`.
   - Jika suatu kategori dihapus, data proyek tidak ikut terhapus; nilai `category_id` diubah menjadi `NULL`.
   - Relasi Eloquent: `Category::projects()` (`hasMany`) dan `Project::category()` (`belongsTo`).
2. **`projects` ke `project_images` (One-to-Many, Physical FK)**
   - Kolom `project_images.project_id` merujuk ke `projects.id` melalui constraint `project_images_project_id_foreign` dengan aturan `ON DELETE CASCADE`.
   - Jika proyek dihapus secara permanen (`forceDelete()`), seluruh baris galeri terkait ikut terhapus otomatis di database.
   - Relasi Eloquent: `Project::images()` (`hasMany`, terurut `sort_order`) dan `ProjectImage::project()` (`belongsTo`).
3. **`users` ke `sessions` (One-to-Many, Logical Reference tanpa DB FK)**
   - Kolom `sessions.user_id` didefinisikan dengan `$table->foreignId('user_id')->nullable()->index()` tanpa `->constrained()`.
   - Di MySQL kolom ini bertipe `bigint unsigned NULL` dengan index `sessions_user_id_index`, bukan constraint foreign key fisik. Pada diagram ERD relasi ini digambarkan dengan garis putus-putus agar jujur terhadap skema fisik.
   - Catatan serupa berlaku untuk `password_reset_tokens.email`, yang secara aplikasi dicocokkan dengan `users.email` tanpa constraint foreign key di database.

## Catatan Pivot Table

Skema basis data saat ini **tidak memiliki tabel pivot (many-to-many)**. Setiap proyek hanya terhubung ke satu kategori (`projects.category_id`), dan setiap gambar galeri hanya dimiliki oleh satu proyek (`project_images.project_id`). Karena itu tidak ada tabel pivot yang ditambahkan ke ERD.

## Catatan Tabel Infrastruktur Laravel

Selain 7 tabel domain aplikasi, 7 tabel infrastruktur Laravel dari migration awal (`0001_01_01_000000` sampai `0001_01_01_000002`) tetap disertakan secara utuh dalam ERD karena seluruh driver utama aplikasi (`SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION`) menggunakan `database`. Tabel `migrations` (metadata internal Artisan) tidak digambarkan sebagai entitas domain, tetapi tetap dicatat keberadaannya pada audit.

## Catatan Audit & Temuan Skema

Hasil cross-check antara 16 migration, 7 model Eloquent, dan database MySQL aktual mencatat beberapa hal penting:

- **Tabel legacy `posts` pada database lama**: Database pengembangan lokal (dan salinan database Docker yang disinkronkan darinya) masih menyimpan tabel kosong `posts` (`0` baris) dari migration awal yang sudah dihapus (`2026_09_15_021102_create_posts_table`, batch 2). Tabel ini tidak ada di `database/migrations/` saat ini, tidak memiliki model Eloquent, dan tidak dibuat pada instalasi baru (`php artisan migrate`), sehingga tidak dimasukkan ke ERD.
- **Nama tabel `educations`**: File migration bernama `2026_11_29_091426_create_education_table.php` membuat tabel `educations`. Model `App\Models\Education` secara eksplisit menetapkan `protected $table = 'educations';`.
- **Proteksi mass assignment `users.role`**: Kolom `role` sengaja tidak dimasukkan ke `User::$fillable` untuk mencegah eskalasi hak akses melalui form; penetapan role dilakukan eksplisit di kode (`$user->role = 'admin'`).
- **Tipe kolom `sort_order`**: `experiences.sort_order` dan `educations.sort_order` menggunakan `int unsigned`, sedangkan `project_images.sort_order` menggunakan `int` (signed).

## Cara Mengedit dan Merender Ulang Diagram PlantUML

Sumber diagram berada di [erd.puml](erd.puml). Setelah memperbarui file tersebut, render ulang `erd.png` menggunakan salah satu cara berikut:

### Menggunakan Docker (tanpa instalasi Java/Graphviz lokal)

```bash
docker run --rm -e PLANTUML_LIMIT_SIZE=8192 -v "${PWD}/docs/database:/data" plantuml/plantuml -tpng /data/erd.puml
```

### Menggunakan PlantUML CLI lokal (membutuhkan Java + Graphviz)

```bash
plantuml -tpng docs/database/erd.puml
```

Perintah tersebut akan menulis ulang `docs/database/erd.png` secara otomatis.

## Lingkup & Akurasi

Diagram dan kamus data di folder ini mencerminkan skema basis data **aktual** yang didefinisikan di repository saat ini. Tidak ada tabel rencana, kolom tambahan, atau relasi fiktif yang ditambahkan. Apabila migration baru ditambahkan pada pengembangan berikutnya, perbarui [erd.puml](erd.puml), render ulang [erd.png](erd.png), dan sesuaikan [data-dictionary.md](data-dictionary.md).
