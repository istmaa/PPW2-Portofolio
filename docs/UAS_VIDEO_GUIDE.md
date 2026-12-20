# Panduan Demo Video UAS - Praktikum Pemrograman Web Lanjut

Disusun mengikuti dokumen resmi **Panduan Video UAS - Praktikum Pemrograman Web Lanjut** (6 segmen, total 10 sampai 20 menit, resolusi minimal 1080p, kamera wajah aktif di pojok layar, tanpa potongan di tengah segmen).

## Identitas & Persiapan Awal Sebelum Rekam

- **Nama**: Haydar Istma Ulhaq (panggilan: Haqi, brand: `HQ`)
- **NIM**: `25/564956/SV/26891`
- **Domain Proyek**: Personal Developer Portfolio & Project Catalog
- **Field Khusus Domain** (tabel `projects`): `technology`, `project_date`, `project_type`, `repository_url`, `live_url`
- **Persiapan layar**:
  - Font editor >= 18 px, font terminal >= 16 px, zoom browser 125%.
  - Buka 3 terminal: (1) `php artisan serve`, (2) `php artisan queue:work`, (3) perintah Git/API/Artisan/Docker.
  - Buka File Explorer di `c:\laragon\www\ppw2\storage\app\public\projects\thumbnails`.
  - **JANGAN pernah membuka atau menampilkan isi file `.env` di layar.**
  - Pastikan `git status` bersih sebelum mulai merekam.

---

## Segmen 1: Pembuka (~1 menit)

- **Yang disampaikan**: Perkenalkan nama (`Haydar Istma Ulhaq`), NIM (`25/564956/SV/26891`), domain proyek (`Personal Portfolio & Project Catalog`), dan field khusus domain (`technology`, `project_date`, `project_type`, `repository_url`, `live_url`).
- **Perintah terminal**:
  ```bash
  git log -1 --oneline
  php artisan --version
  ```
- **Hasil diharapkan**: Muncul hash commit terbaru di branch `main` (hash ini yang juga dikumpulkan di eLok) serta **`Laravel Framework 12.77.0`** (memenuhi syarat wajib `Laravel Framework 12.x`).

---

## Segmen 2: Demo Visitor (2 sampai 3 menit)

Buka browser dalam kondisi **belum login** (Incognito / logout dulu).

1. **Beranda**: Buka `http://127.0.0.1:8000/` -> tunjukkan hero `"Halo, aku Haqi."`, `Selected Projects`, `Technical Skills`, dan footer `HQ`.
2. **Pagination Projects**: Buka `http://127.0.0.1:8000/projects` (halaman 1), lalu klik halaman `2` -> tunjukkan data proyek berbeda dan nomor urut berlanjut (`#11` sampai `#20`).
3. **Search, Filter, Sorting & Query String**:
   - Isi pencarian, pilih kategori (misalnya `Web Development`), pilih stack (misalnya `Laravel`), pilih urutan `Tanggal Terbaru`, lalu klik `Cari`.
   - Pindah ke halaman 2 (jika lebih dari 1 halaman) dan arahkan kursor ke address bar untuk memperlihatkan query string tetap terjaga (`?search=...&category=...&technology=...&sort=newest&page=2`) berkat `withQueryString()`.
   - File relevan: [ProjectController.php](file:///c:/laragon/www/ppw2/app/Http/Controllers/ProjectController.php) (`index()`) dan [Project.php](file:///c:/laragon/www/ppw2/app/Models/Project.php) (`scopeFilter()`, `scopeSortBy()`).
4. **Detail Proyek & Galeri**: Buka `http://127.0.0.1:8000/projects/3` (`Fakultas Sihir UGM`) -> tunjukkan metadata, gambar sampul asli, deskripsi, dan 3 gambar galeri.
5. **Kirim Form Kontak**: Buka `http://127.0.0.1:8000/contact` -> isi nama, email, subjek, dan pesan (minimal 10 karakter) lalu klik `Kirim Pesan` -> muncul notifikasi sukses.

---

## Segmen 3: Demo Admin (3 sampai 4 menit)

1. **Proteksi Middleware**: Dalam kondisi belum login, akses `http://127.0.0.1:8000/post/projects` -> tunjukkan otomatis redirect ke `/login`.
2. **Login & Dashboard**: Login di `http://127.0.0.1:8000/login` dengan akun admin -> buka `http://127.0.0.1:8000/post/dashboard` -> tunjukkan 6 card statistik (`Total Projects`, `Published`, `Draft`, `Categories`, `Messages`, `Unread Messages`), `Monitoring Cache`, `Monitoring Queue`, dan `Messages Terbaru`.
3. **Validasi & Tambah Proyek**: Buka `http://127.0.0.1:8000/projects/create` -> coba submit judul terlalu pendek atau file non-gambar untuk menampilkan pesan validasi -> kemudian isi data benar beserta gambar JPG/PNG dan klik `Simpan Project`.
4. **Edit & Penggantian Thumbnail**:
   - Buka File Explorer `storage/app/public/projects/thumbnails` dan tunjukkan file thumbnail lama.
   - Edit proyek yang baru dibuat (`/projects/{id}/edit`), unggah gambar baru, klik `Simpan Perubahan`.
   - Kembali ke File Explorer -> tunjukkan file lama otomatis terhapus dan digantikan file baru (`Storage::disk('public')->delete()` di `ProjectController::update()`).
5. **Galeri Proyek**: Pada halaman detail proyek (`/projects/{id}`), unggah 2 gambar galeri lewat form `Unggah Gambar Galeri`, lalu klik `Hapus` pada 1 gambar.
6. **Soft Delete & Trash**: Klik `Hapus Project` pada proyek uji tersebut -> buka `http://127.0.0.1:8000/projects/trash` -> tunjukkan tombol `Pulihkan` dan `Hapus Permanen`.
7. **Pesan Masuk**: Buka `http://127.0.0.1:8000/post/contacts` -> klik pesan yang dikirim di Segmen 2 -> tunjukkan status berubah dari `Belum dibaca` menjadi `Sudah dibaca` (`ContactAdminController::show()`).

---

## Segmen 4: Di Balik Layar (3 sampai 4 menit)

1. **REST API**: Buka di browser atau terminal:
   - `http://127.0.0.1:8000/api/projects`
   - `http://127.0.0.1:8000/api/projects?search=Batik&category=web-development`
   - `http://127.0.0.1:8000/api/projects/steam-rent`
   - `http://127.0.0.1:8000/api/categories` (menunjukkan `projects_count`)
   - File relevan: [routes/api.php](file:///c:/laragon/www/ppw2/routes/api.php), [Api/ProjectController.php](file:///c:/laragon/www/ppw2/app/Http/Controllers/Api/ProjectController.php), [ProjectResource.php](file:///c:/laragon/www/ppw2/app/Http/Resources/ProjectResource.php), [CategoryResource.php](file:///c:/laragon/www/ppw2/app/Http/Resources/CategoryResource.php).
2. **Rate Limiting (HTTP 429)**:
   - Kirim form di `http://127.0.0.1:8000/contact` sebanyak **4 kali dalam 1 menit** (batas `throttle:contact` = 3 request/menit di [AppServiceProvider.php](file:///c:/laragon/www/ppw2/app/Providers/AppServiceProvider.php)) -> permintaan ke-4 menampilkan **HTTP 429 Too Many Requests**.
   - Tunggu 1 menit sebelum mengirim kontak lagi (gunakan jeda ini untuk demo Cache di bawah).
3. **Cache & Invalidation**:
   - Buka `http://127.0.0.1:8000/about` (membentuk cache `portfolio.experiences` & `portfolio.educations`).
   - Cek di `/post/dashboard` bahwa status cache `Tersedia`.
   - Ubah satu data di `/post/experiences` atau klik `Bersihkan` di dashboard -> cache otomatis di-invalidate (`Cache::forget()`) dan perubahan langsung tampil saat `/about` di-refresh.
4. **Queue, Failed Job & Retry**:
   - Hentikan worker (`Ctrl+C`), kirim 1 pesan dari `/contact` -> tunjukkan angka `Pending Jobs` di dashboard atau tabel `jobs` bertambah 1.
   - Jalankan `php artisan queue:work` -> job diproses, `Pending Jobs` kembali 0, log muncul di `storage/logs/laravel.log`.
   - Simulasi failed job: tambahkan sementara `throw new \RuntimeException('Simulasi gagal UAS');` di awal `handle()` pada [SendContactNotification.php](file:///c:/laragon/www/ppw2/app/Jobs/SendContactNotification.php), restart worker, kirim 1 pesan kontak -> setelah 2 percobaan (`$tries = 2`), jalankan `php artisan queue:failed` dan tunjukkan error + `contact_id` di `storage/logs/laravel.log`.
   - **Kembalikan kode `SendContactNotification.php`**, restart worker, lalu jalankan `php artisan queue:retry all` -> job sukses diproses. Pastikan `git status` bersih.
5. **PHPUnit & Docker Compose**:
   - Jalankan `php artisan test` -> tunjukkan **93 passed (580 assertions)** hijau (juga terverifikasi lulus **93 passed / 580 assertions** di dalam container Linux PHP 8.3 lewat `docker build --target testing`).
   - Jalankan `docker compose ps` -> tunjukkan `portfolio-564956-app-1` (`Up`, port `8080:80`), `portfolio-564956-db-1` (`Up (healthy)`), dan `portfolio-564956-queue-1` (`Up`), lalu buka `http://localhost:8080` (atau URL server praktikum) di browser.

---

## Segmen 5: Bedah Kode (4 sampai 5 menit)

Telusuri alur satu request secara berurutan (contoh: membuka detail proyek `/projects/3`):

1. **URL Browser**: `http://127.0.0.1:8000/projects/3`
2. **Route**: [routes/web.php](file:///c:/laragon/www/ppw2/routes/web.php) -> `Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');`
3. **Controller**: [ProjectController.php](file:///c:/laragon/www/ppw2/app/Http/Controllers/ProjectController.php) -> `show(Project $project)` mengecek status draft (404 untuk non-admin), lalu memanggil `$project->load(['images', 'category'])`.
4. **Model**: [Project.php](file:///c:/laragon/www/ppw2/app/Models/Project.php) -> relasi `category()`, `images()`, `$fillable`, serta helper `thumbnailUrl()`.
5. **View Blade**: [resources/views/projects/show.blade.php](file:///c:/laragon/www/ppw2/resources/views/projects/show.blade.php) -> menampilkan metadata, gambar sampul, deskripsi, dan galeri.
6. **Field Khusus Domain**: Ikuti `technology` dan `project_date` mulai dari migration `2026_11_16_100000_add_technology_and_project_date_to_projects_table.php` -> `$fillable` & `casts()` di `Project.php` -> validasi di `ProjectController::store()` -> form [form-fields.blade.php](file:///c:/laragon/www/ppw2/resources/views/projects/partials/form-fields.blade.php) -> tampilan [project-card.blade.php](file:///c:/laragon/www/ppw2/resources/views/projects/partials/project-card.blade.php).

### Referensi Cepat Bank Soal Personal (14 Topik)

| No | Topik | Lokasi File & Penjelasan Singkat |
|---|---|---|
| 1 | Relasi model | `app/Models/Project.php` (`category()`, `images()`), `Category.php` (`projects()`), `ProjectImage.php` (`project()`). |
| 2 | Eager loading & N+1 | `ProjectController::index()` memakai `->with(['images', 'category'])`. Tanpa eager loading, setiap baris di loop memicu query tambahan (N+1). |
| 3 | Validasi upload thumbnail | `ProjectController::store()` aturan `'thumbnail' => 'nullable\|image\|mimes:jpg,jpeg,png,webp\|max:2048\|dimensions:min_width=400,min_height=300'`. File PDF ditolak validasi. |
| 4 | Hapus file lama saat edit | `ProjectController::update()` memanggil `Storage::disk('public')->delete($project->thumbnail)`. Jika dihapus, file lama menumpuk (orphan files) di storage. |
| 5 | `withQueryString()` | `ProjectController::index()` & `Api\ProjectController::index()`. Menjaga parameter `search`, `category`, `technology`, `sort` saat pindah ke `?page=2`. |
| 6 | Grouping `where()` search + filter | `Project::scopeFilter()` membungkus `title LIKE ... OR description LIKE ...` di dalam closure `$q->where(function ($sub) ...)` agar `OR` tidak merusak `AND category_id`. |
| 7 | API Resource | `app/Http/Resources/ProjectResource.php` sengaja tidak mengekspos `status`, `deleted_at`, atau kolom internal lain agar response publik aman dan ringkas. |
| 8 | Rate limiting | `app/Providers/AppServiceProvider.php` (`portfolio-api` 60/min & `contact` 3/min per `$request->ip()`), dicatat lewat cache store Laravel. |
| 9 | Cache & `Cache::forget()` | `PortfolioController::about()` & `education()` (`Cache::remember`), invalidation di `ExperienceAdminController`, `EducationAdminController`, dan `DashboardController::clearCache()`. |
| 10 | Queue Job & worker mati | `ContactController::store()` memanggil `SendContactNotification::dispatch($contact)` agar response HTTP cepat. Jika worker mati, response tetap 302 sukses dan job menunggu di tabel `jobs`. |
| 11 | `$fillable` vs `$guarded = []` | `Project::$fillable` membatasi kolom mass assignment. `$guarded = []` berisiko attacker menyisipkan kolom sensitif (misalnya `status` atau `role` pada `User`). |
| 12 | Middleware `/post/*` | `routes/web.php` group `Route::prefix('post')->middleware(['auth', 'admin'])` + [EnsureAdmin.php](file:///c:/laragon/www/ppw2/app/Http/Middleware/EnsureAdmin.php). |
| 13 | Feature Test | Contoh: `tests/Feature/PortfolioRegressionTest.php` menggunakan `RefreshDatabase`, membuat data uji, mengirim `$this->get()` / `$this->actingAs()->post()`, dan memeriksa status + konten/DB. |
| 14 | `docker-compose.yml` | `app` menjalankan Apache + PHP Laravel, `db` menjalankan MySQL 8.0, `queue` menjalankan `queue:work`. Jika `queue` mati, web tetap hidup tetapi job menumpuk di tabel `jobs`. |

---

## Segmen 6: Uji Error (1 sampai 2 menit)

Pilih satu skenario yang berbeda dari soal personal Anda, misalnya **menghapus sementara `Cache::forget('portfolio.experiences')`** di `ExperienceAdminController::update()` (atau mengeluarkan satu route `/post/projects` dari middleware `auth`):

1. **Dugaan awal**: Sebutkan apa yang diubah dan dampaknya (misalnya: *"Jika `Cache::forget('portfolio.experiences')` dihapus saat update Experience, halaman `/about` akan tetap menampilkan data lama karena masih membaca cache."*).
2. **Ubah kode & tunjukkan gejala**: Edit experience di `/post/experiences`, refresh `/about` -> data lama masih muncul.
3. **Jelaskan penyebab**: `PortfolioController::about()` membaca kunci `portfolio.experiences` selama TTL 3600 detik dan tidak tahu data database berubah tanpa invalidation.
4. **Kembalikan kode & verifikasi**: Kembalikan `Cache::forget('portfolio.experiences')`, simpan ulang, refresh `/about` -> data terbaru tampil normal, lalu tunjukkan `git status` bersih.
