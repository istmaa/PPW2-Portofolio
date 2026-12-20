# HQ - Personal Developer Portfolio

Website portofolio pribadi dan katalog proyek milik **Haydar Istma Ulhaq** (`HQ`, panggilan: Haqi), mahasiswa D-IV Teknologi Rekayasa Perangkat Lunak Universitas Gadjah Mada, Yogyakarta.

Aplikasi ini dibangun menggunakan Laravel 12, Blade, MySQL, Vite, dan Vanilla JavaScript. Selain menyajikan profil pribadi dan karya terpilih, aplikasi ini menyediakan panel admin untuk mengelola proyek, galeri gambar, pengalaman, pendidikan, pesan masuk, REST API dengan rate limiting, database cache, dan queue worker.

## Project Preview

Seluruh tangkapan layar di bawah diambil langsung dari aplikasi yang berjalan di lingkungan Docker (`http://localhost:8080`) pada resolusi desktop.

### Homepage (Hero & Tampilan Awal)

![Homepage Hero HQ Portfolio](docs/screenshots/01-homepage-hero.png)

### Selected Projects

![Homepage Selected Projects](docs/screenshots/02-homepage-selected-projects.png)

### Katalog Projects & Filter

![Halaman Katalog Projects dan Filter](docs/screenshots/03-project-catalog.png)

### Detail Proyek & Galeri

![Detail Proyek Fakultas Sihir UGM beserta Galeri](docs/screenshots/04-project-detail-gallery.png)

### About & Riwayat Pendidikan

![Halaman About, Stack, Pengalaman, dan Pendidikan](docs/screenshots/05-about-education.png)

### Admin Dashboard

![Admin Dashboard Statistik, Cache, dan Queue Monitoring](docs/screenshots/06-admin-dashboard.png)

## Fitur Utama

### Halaman Publik
- Profil dan beranda (`/`): pengenalan singkat, daftar Selected Projects yang memisahkan karya utama dari data demo, kelompok Technical Skills, serta tautan unduh CV.
- Tentang dan pendidikan (`/about`, `/education`): biografi singkat, daftar stack, riwayat organisasi (`experiences`), dan riwayat pendidikan (`educations`) yang diambil lewat database cache.
- Katalog proyek (`/projects`): tab kategori proyek (`All Projects`, `Selected Work`, `Practice & Demo`), pencarian teks, filter kategori dan teknologi, pengurutan berdasarkan tanggal proyek, serta pagination yang mempertahankan query string (`withQueryString()`).
- Detail proyek dan galeri (`/projects/{project}`): metadata proyek, sampul gambar, ringkasan, tautan repositori atau demo, serta galeri gambar tambahan.
- Formulir kontak (`/contact`): validasi input, rate limiting 3 permintaan per menit per IP (`throttle:contact`), penyimpanan ke tabel `contacts`, dan pengiriman job notifikasi secara asinkron ke database queue.

### Workspace Admin (`/post/*`)
- Autentikasi dan proteksi akses: rute admin dilindungi middleware `auth` dan `EnsureAdmin` (`role = admin`), sedangkan proyek berstatus `draft` dibatasi agar tidak dapat diakses publik.
- Dashboard (`/post/dashboard`): 6 kartu ringkasan (`Total Projects`, `Published`, `Draft`, `Categories`, `Messages`, `Unread Messages`), widget monitoring status cache beserta tombol bersihkan, widget jumlah pending jobs dan failed jobs, serta daftar pesan terbaru.
- Manajemen proyek (`/post/projects`, `/projects/create`, `/projects/{project}/edit`, `/projects/trash`): operasi CRUD lengkap, validasi file gambar, penghapusan otomatis file thumbnail lama saat diganti, unggah dan hapus multi-gambar galeri, serta soft delete, restore, dan force delete.
- Manajemen pesan (`/post/contacts`): daftar pesan masuk terurut terbaru dengan pagination dan perubahan status otomatis dari `Belum dibaca` menjadi `Sudah dibaca` saat detail pesan dibuka.
- Manajemen pengalaman dan pendidikan (`/post/experiences`, `/post/educations`): tambah, ubah, dan hapus data yang langsung menghapus cache terkait (`Cache::forget()`).

### REST API, Rate Limiting, Cache, dan Queue
- REST API publik (`/api/projects`, `/api/projects/{project:slug}`, `/api/categories`) menggunakan Laravel API Resources (`ProjectResource`, `CategoryResource`) dengan filter `?search=` dan `?category=<slug>` serta `withCount('projects')`.
- Rate limiting terpisah untuk API (`portfolio-api`: 60 request/menit per IP) dan form kontak (`contact`: 3 request/menit per IP) yang mengembalikan HTTP `429 Too Many Requests` saat batas terlewati.
- Database caching (`CACHE_STORE=database`) untuk data `experiences` dan `educations` melalui `Cache::remember()` dengan invalidasi otomatis ketika data berubah.
- Database queue (`QUEUE_CONNECTION=database`) menjalankan job `App\Jobs\SendContactNotification` (`$tries = 2`), dilengkapi method `failed()` yang mencatat error beserta `contact_id` ke `storage/logs/laravel.log` dan menyimpannya ke tabel `failed_jobs`.

## Tech Stack

| Komponen | Teknologi |
|---|---|
| Backend Framework | Laravel 12.77.0 |
| Bahasa Server | PHP 8.3 |
| Database | MySQL 8.0 |
| Templating & Frontend | Blade, Vite, Vanilla JavaScript |
| Containerization | Docker & Docker Compose |
| Automated Testing | PHPUnit 11.5 |

## Project Structure

```text
.
├── app/
│   ├── Http/
│   │   ├── Controllers/        # Controller publik, admin, dan Api/
│   │   ├── Middleware/         # EnsureAdmin
│   │   └── Resources/          # ProjectResource, CategoryResource
│   ├── Jobs/                   # SendContactNotification
│   ├── Models/                 # Project, Category, ProjectImage, Contact, Experience, Education, User
│   └── Providers/              # AppServiceProvider (rate limiters)
├── database/
│   ├── migrations/             # 16 file migration
│   └── seeders/                # DatabaseSeeder, ProjectSampleSeeder
├── docs/
│   ├── screenshots/            # Screenshot dokumentasi README
│   ├── ERD.md                  # Skema lengkap ERD dan tabel sistem
│   ├── HOSTINGER_DEPLOYMENT.md # Panduan persiapan deployment Hostinger
│   └── IMAGE_CREDITS.md        # Sumber dan lisensi gambar proyek
├── public/images/projects/     # Aset lokal gambar Selected Work & Practice/Demo
├── resources/
│   ├── css/                    # Design system CSS
│   ├── js/                     # Animasi ketik, reveal scroll, navigasi responsif
│   └── views/                  # Blade layouts, partials, halaman publik & admin
├── routes/
│   ├── web.php                 # Rute publik dan admin (/post/*)
│   └── api.php                 # Rute REST API (/api/*)
├── tests/Feature/              # Suite pengujian PHPUnit
├── Dockerfile                  # Multi-stage build (assets, app, testing)
└── docker-compose.yml          # Service app, db, dan queue
```

## Instalasi Lokal (Laragon)

Prasyarat: PHP 8.3+, Composer, Node.js + npm, dan MySQL 8.0 (misalnya melalui Laragon).

```bash
# 1. Clone repository dan masuk ke folder proyek
git clone https://github.com/istmaa/PPW2-Portofolio.git
cd PPW2-Portofolio

# 2. Pasang dependensi PHP dan JavaScript
composer install
npm install

# 3. Salin file environment dan buat application key
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) pada `.env`, lalu jalankan migrasi, storage link, dan build aset:

```bash
php artisan migrate
php artisan storage:link
npm run build
```

Jalankan server aplikasi dan queue worker pada dua terminal terpisah:

```bash
php artisan serve
php artisan queue:work
```

### Akun Admin Lokal

Untuk lingkungan pengembangan lokal yang masih kosong, tersedia dua opsi:

1. Mengisi data sampel beserta akun demo bawaan seeder dengan `php artisan db:seed` (detail akun demo lokal tercantum di `database/seeders/DatabaseSeeder.php`, khusus pengembangan lokal dan tidak untuk production).
2. Membuat akun admin sendiri secara aman melalui `php artisan tinker` tanpa memakai password bawaan:

```php
$user = new App\Models\User([
    'name' => 'Admin Lokal',
    'email' => 'admin-lokal@example.test',
    'password' => Illuminate\Support\Facades\Hash::make('GantiPasswordKuatDiSini'),
]);
$user->role = 'admin';
$user->save();
```

## Menjalankan Menggunakan Docker Compose

Konfigurasi Docker dipisahkan ke file `.env.docker` (terdaftar di `.gitignore`), sehingga tidak menimpa file `.env` maupun database lokal Laragon.

Arsitektur layanan pada `docker-compose.yml`:
- `app`: PHP 8.3 + Apache (`target: app` dari multi-stage `Dockerfile`), menyajikan Laravel pada `http://localhost:8080` dengan volume `storage-data` dan aset Vite hasil build.
- `db`: MySQL 8.0 dengan volume persisten `db-data` dan healthcheck otomatis.
- `queue`: worker Laravel (`php artisan queue:work --sleep=3 --tries=2 --max-time=3600`) yang berbagi `.env.docker` dan volume `storage-data` dengan container `app`.

Langkah menjalankan di lingkungan baru:

```bash
# 1. Salin template environment Docker dan isi APP_KEY serta kredensial MySQL Docker
cp .env.docker.example .env.docker
php artisan key:generate --show

# 2. Bangun image dan jalankan seluruh container di background
docker compose up -d --build

# 3. Periksa status container (app dan queue Up, db healthy)
docker compose ps

# 4. Jalankan migrasi, optimasi cache konfigurasi, dan restart worker
docker compose exec -u www-data app php artisan migrate --force
docker compose exec -u www-data app php artisan optimize
docker compose restart queue
```

Buka aplikasi melalui `http://localhost:8080`.

Catatan terkait seeding di Docker:
- Jalankan `docker compose exec -u www-data app php artisan db:seed --force` hanya saat memulai dari database Docker yang masih kosong dan ingin mengisi data contoh.
- Jika database Docker sudah diisi dari salinan database asli atau hasil restore SQL, jangan menjalankan `db:seed` karena akan menambahkan akun demo dan data proyek sampel ke dalam data yang sudah ada.
- Untuk menghentikan container tanpa menghapus data database dan file unggahan, gunakan `docker compose down` (jangan menambahkan flag `-v`).

## REST API Documentation

Seluruh endpoint API berada di `routes/api.php` dan dibatasi middleware `throttle:portfolio-api` (60 permintaan per menit per IP). Response menyertakan header `X-RateLimit-Limit` dan `X-RateLimit-Remaining`, serta mengembalikan status HTTP `429` apabila batas terlampaui.

| Method | Endpoint | Deskripsi |
|---|---|---|
| `GET` | `/api/projects` | Daftar proyek berstatus `published` dengan pagination (9 item/halaman). Mendukung query `?search=` dan `?category=<slug>`. |
| `GET` | `/api/projects/{project:slug}` | Detail satu proyek `published` berdasarkan `slug`. Mengembalikan JSON `404` jika proyek berstatus `draft` atau tidak ditemukan. |
| `GET` | `/api/categories` | Daftar kategori beserta jumlah proyek pada masing-masing kategori (`projects_count` melalui `withCount('projects')`). |

### Contoh Request & Response

Pencarian proyek:

```bash
curl -s "http://localhost:8080/api/projects?search=SteamRent"
```

```json
{
  "data": [
    {
      "id": 2,
      "title": "SteamRent",
      "slug": "steam-rent",
      "description": "Aplikasi web penyewaan game digital yang dikerjakan bersama tim pada proyek akademik 2026 menggunakan PHP Native, MySQL, HTML, CSS, dan JavaScript. Kontribusiku mencakup pengembangan antarmuka frontend, alur backend transaksi sewa, serta pengelolaan struktur database.",
      "technology": "PHP",
      "project_date": "2026-06-15",
      "thumbnail": "http://localhost:8080/images/projects/selected/steam-rent.jpg",
      "category": "Web Development",
      "category_slug": "web-development"
    }
  ],
  "links": {
    "first": "http://localhost:8080/api/projects?search=SteamRent&page=1",
    "last": "http://localhost:8080/api/projects?search=SteamRent&page=1",
    "prev": null,
    "next": null
  },
  "meta": {
    "current_page": 1,
    "per_page": 9,
    "total": 1
  }
}
```

Daftar kategori beserta jumlah proyek:

```bash
curl -s "http://localhost:8080/api/categories"
```

```json
{
  "data": [
    {
      "id": 1,
      "name": "Web Development",
      "slug": "web-development",
      "projects_count": 19
    },
    {
      "id": 2,
      "name": "Mobile App",
      "slug": "mobile-app",
      "projects_count": 7
    }
  ]
}
```

## Database & ERD

Skema database dibangun dari 16 file migration pada `database/migrations/`. Selain tabel domain di bawah ini, aplikasi menggunakan tabel bawaan Laravel untuk `sessions`, `password_reset_tokens`, `cache`, `cache_locks`, `jobs`, `job_batches`, dan `failed_jobs`.

```mermaid
erDiagram
    CATEGORIES ||--o{ PROJECTS : "has many"
    PROJECTS ||--o{ PROJECT_IMAGES : "has many"

    CATEGORIES {
        bigint id PK
        varchar name
        varchar slug UK
    }

    PROJECTS {
        bigint id PK
        varchar title
        varchar slug UK
        bigint category_id FK
        mediumtext description
        enum status
        varchar project_type
        boolean is_featured
        varchar thumbnail
        varchar repository_url
        varchar live_url
        varchar technology
        date project_date
        timestamp deleted_at
    }

    PROJECT_IMAGES {
        bigint id PK
        bigint project_id FK
        varchar image
        varchar caption
        int sort_order
    }

    USERS {
        bigint id PK
        varchar name
        varchar email UK
        varchar password
        varchar role
    }

    CONTACTS {
        bigint id PK
        varchar name
        varchar email
        varchar subject
        text message
        boolean is_read
    }

    EXPERIENCES {
        bigint id PK
        varchar role
        varchar organization
        varchar period
        text description
        int sort_order
    }

    EDUCATIONS {
        bigint id PK
        varchar institution
        varchar program
        varchar period
        text description
        int sort_order
    }
```

Rincian tipe kolom, constraint foreign key (`ON DELETE SET NULL` dan `ON DELETE CASCADE`), serta tabel sistem tersedia pada [docs/ERD.md](docs/ERD.md).

## Testing

Hasil pengujian otomatis terakhir pada branch `main`: **93 passed (580 assertions)** pada lingkungan lokal maupun di dalam container Linux PHP 8.3.

Suite pengujian mencakup halaman publik, pagination, pencarian, filter, sorting, autentikasi dan middleware admin, CRUD proyek, validasi unggahan, penggantian file thumbnail, galeri gambar, soft delete dan restore, REST API, rate limiting HTTP 429, cache database beserta invalidation, dan queue job.

Menjalankan pengujian di host lokal:

```bash
npm run build
php artisan test
```

Menjalankan pengujian di dalam Docker (multi-stage target `testing`):

```bash
docker build --target testing -t portfolio-564956-test .
docker run --rm -v "${PWD}/.env.docker:/var/www/html/.env:ro" portfolio-564956-test php artisan test
```

## Deployment

- **Docker Compose (Lokal)**: image `app`, `db`, dan `queue` sudah dibangun dan diverifikasi berjalan lokal di `http://localhost:8080` dengan persistensi database serta storage volume.
- **Hostinger Business Web Hosting**: deployment ke server Hostinger **belum dilakukan**, sehingga website belum dipublikasikan ke domain production. Persiapan strategi isolasi subdomain, database terpisah, PHP 8.3, dan Cron Job queue terdokumentasi di [docs/HOSTINGER_DEPLOYMENT.md](docs/HOSTINGER_DEPLOYMENT.md).

## Dokumentasi Pendukung & Kredit Gambar

- [docs/ERD.md](docs/ERD.md): diagram dan penjelasan rinci 16 migration serta relasi model.
- [docs/HOSTINGER_DEPLOYMENT.md](docs/HOSTINGER_DEPLOYMENT.md): panduan persiapan deployment ke Hostinger Business Web Hosting.
- [docs/IMAGE_CREDITS.md](docs/IMAGE_CREDITS.md): sumber tangkapan layar proyek asli dan atribusi lisensi terbuka untuk foto katalog Practice & Demo.

## Video UAS

Repository ini merupakan proyek individu Praktikum Pemrograman Web Lanjut. Tautan video demonstrasi UAS akan ditambahkan di bagian ini setelah rekaman final diunggah untuk pengumpulan melalui eLok.
