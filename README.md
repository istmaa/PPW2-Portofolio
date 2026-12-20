# HQ - Personal Developer Portfolio (Laravel PPW2)

Website portofolio pribadi dan katalog proyek milik **Haydar Istma Ulhaq** (`HQ`, panggilan: **Haqi**), mahasiswa D-IV Teknologi Rekayasa Perangkat Lunak (TRPL) Universitas Gadjah Mada, Yogyakarta.

Aplikasi ini dibangun menggunakan **Laravel 12** (`PHP 8.3`), **Blade**, **MySQL**, **Vite + CSS custom design system**, dan **Vanilla JavaScript** tanpa framework SPA, mencakup seluruh fitur Praktikum Pemrograman Web 2 (PPW2) hingga kesiapan UAS.

## Domain Proyek

- **Domain**: Personal Developer Portfolio & Project Catalog (`Full Stack Developer`).
- **Entitas Utama**: `projects`, `categories`, `project_images`, `contacts`, `experiences`, `educations`, `users`.
- **Field Khusus Domain** (pada tabel `projects`): `technology`, `project_date`, `project_type` (`actual`, `planned`, `sample`), `is_featured`, `repository_url`, dan `live_url`.

## Fitur Utama

### Halaman Publik
- **Home (`/`)**: Hero gelap `HQ` dengan animasi ketik Vanilla JS (`"Halo, aku Haqi."`), `Selected Projects` (proyek nyata & rencana diprioritaskan di atas demo), `Technical Skills` 4 kelompok (`Frontend Development`, `Backend Development`, `Database Management`, `Tools & Technologies`), serta dark header dan dark footer yang seragam di semua halaman.
- **About (`/about`) & Education (`/education`)**: Profil formal `Haydar Istma Ulhaq`, tautan unduh CV (`public/files/Haydar-Istma-Ulhaq-CV.pdf`), riwayat organisasi (`experiences`), dan pendidikan (`educations`) berbasis database cache (`Cache::remember()`).
- **Projects (`/projects` & `/projects/{project}`)**: Memisahkan `Selected Work` / `In Planning` dan `Practice & Demo`, dilengkapi pencarian (`search`), filter kategori (`category`), filter stack (`technology`), sorting tanggal (`newest`/`oldest`), pagination dengan `withQueryString()`, dan halaman detail beserta galeri gambar.
- **Contact (`/contact`)**: Formulir kontak tervalidasi dengan rate limiting (`3 request/menit` per IP) dan pengiriman job asinkron `SendContactNotification` ke queue database.

### Workspace Admin (`/post/*`)
Dilindungi middleware `auth` dan `admin` (`EnsureAdmin`):
- **Dashboard (`/post/dashboard`)**: 6 card statistik (`Total Projects`, `Published`, `Draft`, `Categories`, `Messages`, `Unread Messages`), widget **Monitoring Cache** (`Cache::has()` + tombol bersihkan), widget **Monitoring Queue** (`jobs` & `failed_jobs`), serta tabel pesan terbaru.
- **Projects CRUD (`/post/projects`, `/projects/create`, `/projects/{project}/edit`, `/projects/trash`)**: CRUD lengkap, validasi input & gambar, penghapusan thumbnail lama otomatis saat diganti, unggah/hapus multi-gambar galeri, Soft Delete, Restore, dan Force Delete.
- **Messages (`/post/contacts`)**: Daftar pesan masuk terurut terbaru dengan pagination dan perubahan status otomatis `Belum dibaca` -> `Sudah dibaca` saat dibuka.
- **Experience & Education (`/post/experiences`, `/post/educations`)**: Tambah, edit inline, dan hapus data dengan invalidasi cache otomatis (`Cache::forget()`).

## REST API & Rate Limiting

| Method | Endpoint | Deskripsi | Rate Limit |
|---|---|---|---|
| `GET` | `/api/projects` | Daftar proyek `published` ber-pagination (`ProjectResource`), mendukung `?search=` dan `?category=<slug>` | 60 req/menit per IP (`portfolio-api`) |
| `GET` | `/api/projects/{project:slug}` | Detail satu proyek `published` berdasarkan `slug` (JSON 404 jika draft/tidak ditemukan) | 60 req/menit per IP (`portfolio-api`) |
| `GET` | `/api/categories` | Daftar kategori beserta jumlah proyek `projects_count` via `withCount('projects')` (`CategoryResource`) | 60 req/menit per IP (`portfolio-api`) |
| `POST` | `/contact` | Pengiriman pesan form kontak (mengembalikan HTTP `429` pada pengiriman ke-4 dalam 1 menit) | 3 req/menit per IP (`contact`) |

## Arsitektur Cache & Queue

- **Cache (`CACHE_STORE=database`)**: Data `experiences` dan `educations` disimpan menggunakan `Cache::remember('portfolio.experiences', 3600, ...)` dan `Cache::remember('portfolio.educations', 3600, ...)` dalam format array murni agar aman dan cepat di-serialize di database cache. Cache dibersihkan otomatis lewat `Cache::forget()` setiap kali data diubah dari admin atau tombol **Bersihkan** di Dashboard ditekan.
- **Queue (`QUEUE_CONNECTION=database`)**: Setiap pengiriman form `/contact` mendorong job `App\Jobs\SendContactNotification` (`$tries = 2`) ke tabel `jobs`. Jika job gagal melebihi batas percobaan, method `failed()` mencatat level `ERROR` beserta `contact_id` ke `storage/logs/laravel.log` dan baris tersimpan di tabel `failed_jobs` (dapat diulang dengan `php artisan queue:retry all`).

## Instalasi Lokal (Laragon / PHP 8.3)

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
# Sesuaikan DB_HOST=127.0.0.1, DB_DATABASE, DB_USERNAME, DB_PASSWORD pada .env
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Jalankan queue worker di terminal terpisah:

```bash
php artisan queue:work
```

Akun contoh lokal dibuat melalui `DatabaseSeeder` atau melalui `php artisan tinker` (jangan pernah menyimpan password production di repository).

## Instalasi & Menjalankan dengan Docker Compose

Prasyarat di Windows 11: aktifkan **WSL2** (`wsl --install` di PowerShell Administrator, lalu restart) dan pasang **Docker Desktop** dari [docker.com/products/docker-desktop](https://www.docker.com/products/docker-desktop/).

Konfigurasi Docker menggunakan file **`.env.docker`** yang terpisah dan diabaikan Git (`.gitignore`), sehingga file **`.env` Laragon** dan database lokal Laragon Anda tidak pernah tertimpa.

Arsitektur 3 container pada [docker-compose.yml](docker-compose.yml):
1. **`app`**: Laravel 12 + PHP 8.3 + Apache (`target: app`, `--no-dev`) dengan DocumentRoot mengarah ke `public/` dan aset Vite hasil multi-stage build.
2. **`db`**: MySQL 8.0 dengan volume persisten `db-data` dan healthcheck otomatis.
3. **`queue`**: Worker Laravel (`php artisan queue:work --sleep=3 --tries=2 --max-time=3600`) yang berbagi kode, `.env.docker`, dan volume `storage-data` dengan `app`.

Langkah menjalankan:

```bash
# 1. Salin template khusus Docker dan isi APP_KEY serta password database Docker
cp .env.docker.example .env.docker
php artisan key:generate --show

# 2. Build image dan jalankan ketiga container (app, db, queue) di background
docker compose up -d --build

# 3. Cek status seluruh container (pastikan app, queue Up dan db healthy)
docker compose ps

# 4. Jalankan migrasi, seeder, optimasi, dan restart queue worker di dalam container
docker compose exec -u www-data app php artisan migrate --force
docker compose exec -u www-data app php artisan db:seed --force
docker compose exec -u www-data app php artisan optimize
docker compose restart queue
```

Buka aplikasi Docker di browser: `http://localhost:8080`.

Menjalankan seluruh PHPUnit Feature Tests di dalam container Docker (target `testing`):

```bash
docker build --target testing -t portfolio-564956-test .
docker run --rm -v "${PWD}/.env.docker:/var/www/html/.env:ro" portfolio-564956-test php artisan test
```

Penjelasan perintah utama:
- `docker compose up -d --build`: Membangun ulang image dari `Dockerfile` lalu menyalakan container `app`, `db`, dan `queue` di latar belakang (`-d`).
- `docker compose ps`: Menampilkan daftar container yang aktif, status healthcheck database, dan port lokal (`http://localhost:8080`).
- `docker compose down`: Menghentikan dan menghapus container tanpa menghapus data database/upload (jangan tambahkan `-v` jika ingin data tetap tersimpan).

## Deployment Hostinger Business Web Hosting

Lihat panduan lengkap dan strategi isolasi (agar proyek SteamRent tetap aman) beserta konfigurasi Cron Queue pada [docs/HOSTINGER_DEPLOYMENT.md](docs/HOSTINGER_DEPLOYMENT.md).

## Entity-Relationship Diagram (ERD)

Diagram lengkap dan keterangan seluruh tabel & relasi tersedia di [docs/ERD.md](docs/ERD.md). Dokumentasi sumber dan lisensi seluruh aset foto proyek tersedia di [docs/IMAGE_CREDITS.md](docs/IMAGE_CREDITS.md).

## Pengujian Otomatis (PHPUnit)

```bash
npm run build
php artisan test
```

Suite pengujian mencakup 93 Feature & Unit tests (580 assertions) untuk halaman publik, pagination, search/filter/sort, autentikasi & middleware admin, CRUD, validasi, upload & penghapusan gambar, galeri, REST API, rate limiting, cache invalidation, queue, serta konsistensi header/footer.

## Video UAS

- Panduan 6 segmen & bedah kode: [docs/UAS_VIDEO_GUIDE.md](docs/UAS_VIDEO_GUIDE.md)
- Link Video UAS: *(tambahkan tautan YouTube / Google Drive setelah proses rekaman selesai)*
