# HQ - Personal Developer Portfolio

Website portofolio pribadi dan katalog proyek milik **Haydar Istma Ulhaq** (`HQ`), mahasiswa D-IV Teknologi Rekayasa Perangkat Lunak Universitas Gadjah Mada. Aplikasi ini dibangun dengan Laravel 12 untuk menampilkan profil, proyek, halaman kontak, panel admin, serta REST API.

## Preview Aplikasi

![Homepage Hero](docs/screenshots/01-homepage-hero.png)

![Selected Projects](docs/screenshots/02-homepage-selected-projects.png)

![Katalog Projects](docs/screenshots/03-project-catalog.png)

![Detail Proyek dan Galeri](docs/screenshots/04-project-detail-gallery.png)

![About dan Riwayat Pendidikan](docs/screenshots/05-about-education.png)

![Admin Dashboard](docs/screenshots/06-admin-dashboard.png)

## Fitur Utama

- **Halaman Publik**: beranda, tentang (`About`), riwayat pendidikan (`Education`), tautan unduh CV, dan formulir kontak.
- **Katalog & Detail Proyek**: pemisahan `Selected Work` dan `Practice & Demo`, pencarian, filter kategori dan teknologi, sorting tanggal, pagination dengan `withQueryString()`, serta galeri gambar.
- **Panel Admin (`/post/*`)**: autentikasi dan proteksi middleware admin, dashboard ringkasan, CRUD proyek dengan validasi upload thumbnail dan galeri, soft delete / restore / force delete, manajemen pesan masuk (`Belum dibaca` / `Sudah dibaca`), serta pengelolaan pengalaman dan pendidikan.
- **REST API & Rate Limiting**: endpoint JSON proyek dan kategori dengan `API Resources`, rate limiting 60 permintaan/menit untuk API dan 3 permintaan/menit untuk form kontak (`HTTP 429`).
- **Cache & Queue**: database cache untuk data pengalaman dan pendidikan beserta invalidasi otomatis, serta database queue worker untuk notifikasi form kontak dengan pencatatan `failed_jobs`.

## Tech Stack

- Laravel 12.77.0 & PHP 8.3
- MySQL 8.0
- Blade, Vite, & Vanilla JavaScript
- Docker Compose
- PHPUnit

## Instalasi & Menjalankan Aplikasi

### 1. Lokal (Laragon / PHP 8.3)

```bash
git clone https://github.com/istmaa/PPW2-Portofolio.git
cd PPW2-Portofolio
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Atur konfigurasi database pada `.env`, lalu jalankan:

```bash
php artisan migrate
php artisan storage:link
npm run build
php artisan serve
```

Jalankan queue worker di terminal terpisah:

```bash
php artisan queue:work
```

### 2. Docker Compose

Docker menggunakan file konfigurasi terpisah `.env.docker` dengan tiga container: `app` (port `8080`), `db` (MySQL 8.0), dan `queue` (queue worker).

```bash
cp .env.docker.example .env.docker
php artisan key:generate --show
# Masukkan hasil APP_KEY dan kredensial database Docker ke .env.docker

docker compose up -d --build
docker compose exec -u www-data app php artisan migrate --force
```

Aplikasi dapat diakses di `http://localhost:8080`. Jalankan `php artisan db:seed` hanya pada database kosong jika ingin mengisi data sampel.

### Pengujian Otomatis

```bash
php artisan test
```

## Akun Admin untuk Pengujian Lokal

Jika memulai dari database lokal kosong, jalankan `php artisan db:seed` untuk mengisi data contoh beserta akun demo yang didefinisikan pada `database/seeders/DatabaseSeeder.php` (hanya untuk pengembangan lokal).

Untuk membuat akun admin secara mandiri melalui `php artisan tinker`:

```php
$user = new App\Models\User([
    'name' => 'Admin Lokal',
    'email' => 'admin-lokal@example.test',
    'password' => Illuminate\Support\Facades\Hash::make('GantiPasswordKuat'),
]);
$user->role = 'admin';
$user->save();
```

## REST API

Seluruh endpoint berada di bawah rate limiter `60 request/menit` per IP (header `X-RateLimit-Limit` & `X-RateLimit-Remaining`, mengembalikan `429` jika melebihi batas).

| Method | Endpoint | Keterangan |
|---|---|---|
| `GET` | `/api/projects` | Daftar proyek `published` dengan pagination, mendukung `?search=` dan `?category=<slug>`. |
| `GET` | `/api/projects/{project:slug}` | Detail satu proyek `published` berdasarkan `slug` (`404` jika draft atau tidak ditemukan). |
| `GET` | `/api/categories` | Daftar kategori beserta jumlah proyek (`projects_count`). |

## Deployment

Aplikasi sudah dijalankan dan diverifikasi secara lokal menggunakan Docker Compose (`app`, `db`, dan `queue`) di `http://localhost:8080`. Deployment ke server produksi online belum dilakukan.

## Database & Dokumentasi

- [Entity Relationship Diagram (ERD)](docs/database/erd.png)
- [Ringkasan Database](docs/database/README.md)
- [Data Dictionary](docs/database/data-dictionary.md)
- [Kredit Gambar](docs/IMAGE_CREDITS.md)

## Video UAS

Tautan video demonstrasi UAS akan ditambahkan di sini setelah rekaman selesai diunggah.
