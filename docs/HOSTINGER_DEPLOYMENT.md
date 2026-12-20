# Panduan Deployment Aman di Hostinger Business Web Hosting

Dokumen ini disiapkan agar website portofolio **HQ** dapat di-deploy ke akun **Hostinger Business Web Hosting** yang sudah dimiliki secara terpisah dan **sama sekali tidak mengganggu proyek SteamRent** yang sudah berjalan.

## 1. Evaluasi Kemampuan Hostinger Business Web Hosting

| Kebutuhan Laravel Portfolio | Dukungan Business Web Hosting | Catatan Teknis |
|---|---|---|
| PHP `^8.3` + ekstensi (`pdo_mysql`, `gd`, `mbstring`, `zip`, `bcmath`, `fileinfo`, `openssl`) | **Didukung** | Pilih versi PHP `8.3` khusus untuk subdomain portofolio di `hPanel > Advanced > PHP Configuration`. |
| MySQL / MariaDB terpisah | **Didukung** | Buat database & user MySQL baru khusus portofolio (jangan memakai database SteamRent). |
| SSH Access, Git & Composer | **Didukung** | Aktifkan di `hPanel > Advanced > SSH Access`. Jalankan `composer install --no-dev --optimize-autoloader`. |
| Subdomain terpisah & Free SSL (HTTPS) | **Didukung** | Gunakan subdomain baru (misalnya `haqi-portfolio.<domain-anda>`) dengan folder tersendiri. |
| Symlink `public/storage` | **Didukung** | Jalankan `php artisan storage:link` lewat SSH. |
| Docker Compose & root Supervisor | **Tidak didukung** | Shared hosting tidak menyediakan Docker Engine. Docker Compose tetap dipakai di laptop/VPS praktikum UAS. |
| Persistent `queue:work` daemon 24/7 | **Terbatas** | Shared hosting memutus proses background jangka panjang. Gunakan strategi Cron Job di Bagian 3. |

## 2. Prinsip Isolasi (Wajib Agar SteamRent Aman)

1. **Subdomain terpisah**: Buat subdomain baru khusus portofolio di `hPanel > Domains > Subdomains`. Jangan ubah DNS atau folder subdomain SteamRent.
2. **Direktori terpisah**: Simpan source code Laravel di luar `public_html` subdomain (misalnya `~/domains/<subdomain>/laravel`), sedangkan isi `public/` dipetakan atau diarahkan sebagai DocumentRoot subdomain sehingga `.env`, `app/`, `vendor/`, dan `storage/` tidak pernah dapat diakses dari browser.
3. **Database terpisah**: Buat database MySQL baru beserta user dan password kuat khusus portofolio di `hPanel > Databases > Management`.
4. **Backup sebelum aksi apa pun**: Pastikan tidak menyentuh direktori maupun database SteamRent; lakukan backup akun di `hPanel > Files > Backups` sebelum membuat perubahan besar.

## 3. Strategi Queue pada Hostinger Shared Hosting

Karena Hostinger Business Web Hosting tidak mengizinkan daemon `php artisan queue:work` berjalan permanen seperti container `queue` pada Docker Compose:

- Tetap pertahankan `QUEUE_CONNECTION=database` di `.env` production serta logging error di `SendContactNotification::failed()`.
- Tambahkan **Cron Job** setiap 1 menit di `hPanel > Advanced > Cron Jobs` (tipe `Custom`):

```bash
/usr/bin/php /home/USERNAME_HOSTINGER/domains/SUBDOMAIN_ANDA/laravel/artisan queue:work --stop-when-empty --max-time=50 --tries=2 >> /dev/null 2>&1
```

- Penjelasan sederhana: setiap menit, Hostinger menjalankan worker sebentar untuk memproses semua job yang sedang antre di tabel `jobs`, lalu langsung berhenti ketika antrean kosong sehingga tidak melanggar batas proses shared hosting.
- Untuk demo UAS yang membutuhkan container `queue` menyala terus-menerus, gunakan lingkungan **Docker Compose** (`docker-compose.yml`).

## 4. Langkah Deployment (Dilakukan Setelah Persetujuan Pemilik)

1. **Buat subdomain** di hPanel (misalnya `portfolio.<domain-anda>`) dan aktifkan **SSL (HTTPS)**.
2. **Pilih PHP 8.3** pada `hPanel > Advanced > PHP Configuration`.
3. **Buat database MySQL baru** dan catat nama DB, username, dan password (jangan simpan di Git).
4. **Clone repository via SSH** ke folder terpisah:
   ```bash
   cd ~/domains/SUBDOMAIN_ANDA
   git clone https://github.com/istmaa/PPW2-Portofolio.git laravel
   cd laravel
   composer install --no-dev --optimize-autoloader
   ```
5. **Siapkan `.env` production** (`cp .env.example .env`, lalu isi):
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://SUBDOMAIN_ANDA`
   - `DB_HOST=127.0.0.1` (atau host MySQL dari hPanel)
   - `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` milik database baru
   - `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database`
   - Buat key baru: `php artisan key:generate`
6. **Build aset & migrasi database**:
   ```bash
   php artisan migrate --force
   php artisan db:seed --class=ProjectSampleSeeder --force
   php artisan storage:link
   php artisan optimize
   ```
   *(Jika Node.js tidak tersedia di shared hosting, jalankan `npm run build` di laptop lalu unggah folder `public/build/` via SFTP/File Manager ke `laravel/public/build/`.)*
7. **Buat akun admin production** melalui `php artisan tinker` dengan password kuat yang berbeda dari password demo lokal.
8. **Hubungkan DocumentRoot** subdomain ke `laravel/public` (atau gunakan file `index.php` + `.htaccess` standar Laravel di `public_html` yang menunjuk ke `../laravel/vendor/autoload.php` dan `../laravel/bootstrap/app.php`), lalu pastikan `https://SUBDOMAIN_ANDA/.env` mengembalikan `403` / `404`.
9. **Pasang Cron Job queue** seperti pada Bagian 3.
10. **Verifikasi langsung**: cek `/`, `/about`, `/projects`, `/projects/2`, `/contact`, `/api/projects`, `/api/categories`, login `/login`, `/post/dashboard`, dan pastikan SteamRent tetap berjalan normal tanpa gangguan.
