# Portofolio Web Laravel (PPW2)

Website portofolio pribadi dan panel administrasi berbasis Laravel yang dikembangkan oleh **Haydar Istma Ulhaq** (D4 Teknologi Rekayasa Perangkat Lunak, Universitas Gadjah Mada) sepanjang Praktikum Pemrograman Web 2.

## Ringkasan Fitur

### Halaman Publik
- **Beranda (`/`)**: Ringkasan profil akademik, fokus pengembangan, proyek terbaru dari database, dan tautan kontak.
- **Tentang (`/about`)**: Latar belakang studi, daftar teknologi, serta riwayat pengalaman yang di-cache menggunakan `Cache::remember()`.
- **Pendidikan (`/education`)**: Timeline riwayat pendidikan formal dari database yang juga memanfaatkan caching.
- **Katalog Proyek (`/projects`)**: Pencarian judul/deskripsi, filter teknologi, pengurutan berdasarkan tanggal (`newest` / `oldest`), pilihan jumlah per halaman (`5`, `10`, `25`), pagination dengan `withQueryString()`, dan halaman detail beserta galeri gambar.
- **Kontak (`/contact`)**: Formulir pengiriman pesan dengan validasi input, rate limiting (`3` permintaan per menit per IP), serta pengiriman notifikasi asynchronous melalui Laravel Queue.

### Panel Admin (`/post/*`)
Dilindungi middleware `auth` dan `admin` (`EnsureAdmin` berdasarkan kolom `users.role`):
- **Dashboard Admin (`/post/dashboard`)**: Statistik proyek (total, published, draft), kategori, pesan masuk dan belum dibaca, widget **Monitoring Cache** (`Cache::has()` + tombol bersihkan cache), widget **Monitoring Queue** (`jobs` dan `failed_jobs`), serta ringkasan pesan terbaru.
- **Kelola Proyek (`/post/projects`)**: Pencarian, filter status dan teknologi, tambah/edit proyek lengkap dengan kategori, unggah dan penggantian thumbnail, pengelolaan galeri multi-gambar, serta soft delete, restore, dan hapus permanen di `/projects/trash`.
- **Pesan Masuk (`/post/contacts`)**: Daftar pesan terpaginasi dengan penandaan otomatis `is_read = true` saat pesan dibuka.
- **Kelola Pengalaman & Pendidikan (`/post/experiences`, `/post/educations`)**: Tambah, edit langsung, dan hapus data yang otomatis melakukan cache invalidation (`Cache::forget()`).

### REST API & Rate Limiting
- `GET /api/projects`: Daftar proyek `published` terpaginasi (`ProjectResource`) dengan dukungan query `?search=` dan `?category=<slug>`.
- `GET /api/projects/{project:slug}`: Detail satu proyek dalam format JSON (mengembalikan 404 JSON jika tidak ditemukan atau masih `draft`).
- `GET /api/categories`: Daftar kategori beserta `projects_count` melalui `withCount('projects')` (`CategoryResource`).
- Rate limiter `portfolio-api`: maksimal `60` request per menit per IP (mengembalikan HTTP `429 Too Many Requests` saat terlampaui).

## Teknologi

- PHP `^8.3` & Laravel `13`
- Blade Templates & Tailwind CSS `v4` (Vite)
- MySQL (database utama, cache, dan queue)
- PHPUnit untuk automated feature testing

## Menjalankan Proyek Secara Lokal

1. Salin konfigurasi environment dan siapkan key aplikasi:
   ```bash
   cp .env.example .env
   composer install
   npm install
   php artisan key:generate
   ```
2. Atur koneksi database pada `.env`, jalankan migrasi, seeder, dan storage symlink:
   ```bash
   php artisan migrate
   php artisan db:seed
   php artisan storage:link
   ```
3. Kompilasi aset frontend dan jalankan server lokal:
   ```bash
   npm run build
   php artisan serve
   ```
4. Untuk memproses antrean notifikasi kontak secara asynchronous:
   ```bash
   php artisan queue:work
   ```

## Pengujian Otomatis

Jalankan seluruh rangkaian pengujian PHPUnit:

```bash
php artisan test
```
