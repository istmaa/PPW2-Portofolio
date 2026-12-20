<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSampleSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'web-development' => Category::firstOrCreate(
                ['slug' => 'web-development'],
                ['name' => 'Web Development']
            )->id,
            'mobile-app' => Category::firstOrCreate(
                ['slug' => 'mobile-app'],
                ['name' => 'Mobile App']
            )->id,
            'backend-services' => Category::firstOrCreate(
                ['slug' => 'backend-services'],
                ['name' => 'Backend & Services']
            )->id,
            'iot-automation' => Category::firstOrCreate(
                ['slug' => 'iot-automation'],
                ['name' => 'IoT & Automation']
            )->id,
        ];

        $samples = [
            [
                'title' => 'Sistem Informasi Akademik Kampus',
                'description' => 'Prototipe sistem akademik untuk mengelola data mahasiswa, mata kuliah, pengisian KRS, dan rekap nilai semester berbasis Laravel dan MySQL.',
                'technology' => 'Laravel',
                'category' => 'web-development',
                'project_date' => '2026-01-10',
            ],
            [
                'title' => 'E-Commerce UMKM Batik Tradisional',
                'description' => 'Aplikasi katalog dan pemesanan produk batik UMKM dengan pengelolaan stok, keranjang belanja, serta ringkasan pesanan pelanggan.',
                'technology' => 'Laravel',
                'category' => 'web-development',
                'project_date' => '2026-01-15',
            ],
            [
                'title' => 'Aplikasi Manajemen Inventaris Gudang',
                'description' => 'Aplikasi pencatatan barang masuk dan keluar, pemantauan batas stok minimum, serta laporan mutasi inventaris berkala.',
                'technology' => 'Laravel',
                'category' => 'web-development',
                'project_date' => '2026-01-20',
            ],
            [
                'title' => 'Portal Berita Mahasiswa Terkini',
                'description' => 'Website publikasi artikel kampus, opini mahasiswa, dan dokumentasi kegiatan organisasi dengan kategori berita dan fitur pencarian.',
                'technology' => 'Laravel',
                'category' => 'web-development',
                'project_date' => '2026-01-25',
            ],
            [
                'title' => 'Sistem Pemesanan Tiket Bioskop Online',
                'description' => 'Simulasi aplikasi reservasi kursi studio, pemilihan jadwal tayang film, serta ringkasan tiket elektronik untuk studi kasus transaksi web.',
                'technology' => 'Vue.js',
                'category' => 'web-development',
                'project_date' => '2026-01-30',
            ],
            [
                'title' => 'Aplikasi Kasir Point of Sale Restoran',
                'description' => 'Purwarupa aplikasi kasir untuk mencatat pesanan meja, menghitung total transaksi dan diskon, serta mencetak ringkasan struk.',
                'technology' => 'Flutter',
                'category' => 'mobile-app',
                'project_date' => '2026-02-04',
            ],
            [
                'title' => 'Dashboard Monitoring Kualitas Udara IoT',
                'description' => 'Antarmuka pemantauan data sensor kualitas udara dengan pencatatan riwayat pembacaan dan penandaan ambang batas kualitas udara.',
                'technology' => 'Python',
                'category' => 'iot-automation',
                'project_date' => '2026-02-09',
            ],
            [
                'title' => 'Platform Kursus Online Web Development',
                'description' => 'Prototipe sistem pembelajaran daring dengan struktur modul materi, daftar latihan, dan pelacakan progres penyelesaian peserta.',
                'technology' => 'React',
                'category' => 'web-development',
                'project_date' => '2026-02-14',
            ],
            [
                'title' => 'Sistem Pengarsipan Surat Digital Kantor',
                'description' => 'Aplikasi administrasi surat masuk dan keluar dengan penomoran arsip terstruktur, klasifikasi surat, dan lampiran dokumen PDF.',
                'technology' => 'Laravel',
                'category' => 'web-development',
                'project_date' => '2026-02-19',
            ],
            [
                'title' => 'Aplikasi Pelacakan Pengeluaran Harian',
                'description' => 'Aplikasi pencatatan pemasukan dan pengeluaran harian mahasiswa dengan kategori anggaran serta rekap bulanan sederhana.',
                'technology' => 'Flutter',
                'category' => 'mobile-app',
                'project_date' => '2026-02-24',
            ],
            [
                'title' => 'Sistem Rekomendasi Tempat Wisata Daerah',
                'description' => 'Layanan katalog destinasi wisata daerah yang mendukung pencarian berdasarkan kategori lokasi, ulasan pengunjung, dan informasi rute.',
                'technology' => 'Node.js',
                'category' => 'backend-services',
                'project_date' => '2026-03-01',
            ],
            [
                'title' => 'Aplikasi Booking Servis Kendaraan Bermotor',
                'description' => 'Aplikasi pemesanan antrean servis bengkel dengan pemilihan jenis layanan, jadwal kedatangan, dan riwayat perawatan kendaraan.',
                'technology' => 'Kotlin',
                'category' => 'mobile-app',
                'project_date' => '2026-03-06',
            ],
            [
                'title' => 'Sistem Informasi Manajemen Rumah Sakit',
                'description' => 'Modul latihan pendaftaran pasien rawat jalan, penjadwalan dokter poli, dan pencatatan riwayat kunjungan medis sederhana.',
                'technology' => 'Laravel',
                'category' => 'web-development',
                'project_date' => '2026-03-11',
            ],
            [
                'title' => 'Portal Lowongan Magang Mahasiswa',
                'description' => 'Website daftar informasi magang mitra kampus lengkap dengan penyaringan bidang kerja dan pelacakan status lamaran mahasiswa.',
                'technology' => 'React',
                'category' => 'web-development',
                'project_date' => '2026-03-16',
            ],
            [
                'title' => 'Aplikasi Pengingat Jadwal Kuliah dan Tugas',
                'description' => 'Aplikasi jadwal perkuliahan mingguan dengan daftar tenggat tugas dan pengingat sederhana untuk membantu manajemen waktu kuliah.',
                'technology' => 'Kotlin',
                'category' => 'mobile-app',
                'project_date' => '2026-03-21',
            ],
            [
                'title' => 'Sistem Lelang Barang Antik Daring',
                'description' => 'Layanan backend dan web simulasi lelang barang koleksi dengan pencatatan penawaran tertinggi dan batas waktu penutupan lelang.',
                'technology' => 'Node.js',
                'category' => 'backend-services',
                'project_date' => '2026-03-26',
            ],
            [
                'title' => 'Aplikasi Absensi Karyawan Berbasis Geolocation',
                'description' => 'Purwarupa presensi kehadiran berbasis koordinat lokasi GPS dengan pencatatan waktu masuk, keluar, dan rekap bulanan.',
                'technology' => 'Flutter',
                'category' => 'mobile-app',
                'project_date' => '2026-03-31',
            ],
            [
                'title' => 'Platform Forum Diskusi Tanya Jawab Teknis',
                'description' => 'Forum diskusi pemrograman untuk mengajukan pertanyaan, menandai jawaban terpilih, dan mengelompokkan topik berdasarkan bahasa.',
                'technology' => 'React',
                'category' => 'web-development',
                'project_date' => '2026-04-05',
            ],
            [
                'title' => 'Sistem Manajemen Perpustakaan Digital',
                'description' => 'Aplikasi katalog koleksi buku digital, pencatatan transaksi peminjaman dan pengembalian, serta perhitungan keterlambatan otomatis.',
                'technology' => 'Laravel',
                'category' => 'web-development',
                'project_date' => '2026-04-10',
            ],
            [
                'title' => 'Aplikasi Pemantau Nutrisi dan Pola Makan',
                'description' => 'Aplikasi pencatatan asupan makanan harian dan estimasi kebutuhan kalori sebagai latihan perancangan antarmuka mobile.',
                'technology' => 'Flutter',
                'category' => 'mobile-app',
                'project_date' => '2026-04-15',
            ],
            [
                'title' => 'Sistem Manajemen Pengaduan Fasilitas Publik',
                'description' => 'Portal pelaporan kerusakan fasilitas umum berbasis nomor tiket dengan pembaruan status penanganan dari petugas.',
                'technology' => 'Laravel',
                'category' => 'web-development',
                'project_date' => '2026-04-20',
            ],
            [
                'title' => 'Aplikasi Rental Sewa Mobil dan Motor',
                'description' => 'Aplikasi web pemesanan sewa kendaraan dengan pengecekan ketersediaan unit, durasi pemakaian, dan ringkasan biaya sewa.',
                'technology' => 'Vue.js',
                'category' => 'web-development',
                'project_date' => '2026-04-25',
            ],
            [
                'title' => 'Sistem Voting Pemilihan Ketua Himpunan',
                'description' => 'Prototipe pemungutan suara daring untuk organisasi mahasiswa dengan validasi satu suara per akun dan rekap hasil transparan.',
                'technology' => 'Laravel',
                'category' => 'web-development',
                'project_date' => '2026-04-30',
            ],
            [
                'title' => 'Bot Notifikasi Tugas Otomatis Telegram',
                'description' => 'Skrip otomasi pengingat jadwal praktikum dan tenggat tugas kuliah yang mengirim notifikasi terjadwal ke grup Telegram kelas.',
                'technology' => 'Python',
                'category' => 'iot-automation',
                'project_date' => '2026-05-05',
            ],
            [
                'title' => 'Aplikasi Manajemen Proyek Tim Mahasiswa',
                'description' => 'Papan tugas kelompok bergaya Kanban untuk membagi pekerjaan anggota tim, menetapkan tenggat, dan memantau progres tugas besar.',
                'technology' => 'React',
                'category' => 'web-development',
                'project_date' => '2026-05-10',
            ],
        ];

        foreach ($samples as $sample) {
            $slug = \Illuminate\Support\Str::slug($sample['title']);

            Project::firstOrCreate(
                ['title' => $sample['title']],
                [
                    'description' => $sample['description'],
                    'status' => 'published',
                    'project_type' => 'sample',
                    'is_featured' => false,
                    'technology' => $sample['technology'],
                    'category_id' => $categories[$sample['category']],
                    'project_date' => $sample['project_date'],
                    'thumbnail' => 'images/projects/demo/' . $slug . '.jpg',
                ]
            );
        }
    }
}
