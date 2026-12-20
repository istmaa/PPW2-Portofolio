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
                'thumbnail' => 'images/projects/sistem-informasi-akademik-kampus.jpg',
            ],
            [
                'title' => 'E-Commerce UMKM Batik Tradisional',
                'description' => 'Aplikasi katalog dan pemesanan produk batik UMKM dengan pengelolaan stok, keranjang belanja, serta ringkasan pesanan pelanggan.',
                'technology' => 'Laravel',
                'category' => 'web-development',
                'project_date' => '2026-01-15',
                'thumbnail' => 'images/projects/e-commerce-umkm-batik-tradisional.jpg',
            ],
            [
                'title' => 'Aplikasi Manajemen Inventaris Gudang',
                'description' => 'Aplikasi pencatatan barang masuk dan keluar, pemantauan batas stok minimum, serta laporan mutasi inventaris berkala.',
                'technology' => 'Laravel',
                'category' => 'web-development',
                'project_date' => '2026-01-20',
                'thumbnail' => 'images/projects/aplikasi-manajemen-inventaris-gudang.jpg',
            ],
            [
                'title' => 'Portal Berita Mahasiswa Terkini',
                'description' => 'Website publikasi artikel kampus, opini mahasiswa, dan dokumentasi kegiatan organisasi dengan kategori berita dan fitur pencarian.',
                'technology' => 'Laravel',
                'category' => 'web-development',
                'project_date' => '2026-01-25',
                'thumbnail' => 'images/projects/portal-berita-mahasiswa-terkini.svg',
            ],
            [
                'title' => 'Sistem Pemesanan Tiket Bioskop Online',
                'description' => 'Simulasi aplikasi reservasi kursi studio, pemilihan jadwal tayang film, serta ringkasan tiket elektronik untuk studi kasus transaksi web.',
                'technology' => 'Vue.js',
                'category' => 'web-development',
                'project_date' => '2026-01-30',
                'thumbnail' => 'images/projects/sistem-pemesanan-tiket-bioskop-online.jpg',
            ],
            [
                'title' => 'Aplikasi Kasir Point of Sale Restoran',
                'description' => 'Purwarupa aplikasi kasir untuk mencatat pesanan meja, menghitung total transaksi dan diskon, serta mencetak ringkasan struk.',
                'technology' => 'Flutter',
                'category' => 'mobile-app',
                'project_date' => '2026-02-04',
                'thumbnail' => 'images/projects/aplikasi-kasir-point-of-sale-restoran.jpg',
            ],
            [
                'title' => 'Dashboard Monitoring Kualitas Udara IoT',
                'description' => 'Antarmuka pemantauan data sensor kualitas udara dengan pencatatan riwayat pembacaan dan penandaan ambang batas kualitas udara.',
                'technology' => 'Python',
                'category' => 'iot-automation',
                'project_date' => '2026-02-09',
                'thumbnail' => 'images/projects/dashboard-monitoring-kualitas-udara-iot.jpg',
            ],
            [
                'title' => 'Platform Kursus Online Web Development',
                'description' => 'Prototipe sistem pembelajaran daring dengan struktur modul materi, daftar latihan, dan pelacakan progres penyelesaian peserta.',
                'technology' => 'React',
                'category' => 'web-development',
                'project_date' => '2026-02-14',
                'thumbnail' => 'images/projects/platform-kursus-online-web-development.jpg',
            ],
            [
                'title' => 'Sistem Pengarsipan Surat Digital Kantor',
                'description' => 'Aplikasi administrasi surat masuk dan keluar dengan penomoran arsip terstruktur, klasifikasi surat, dan lampiran dokumen PDF.',
                'technology' => 'Laravel',
                'category' => 'web-development',
                'project_date' => '2026-02-19',
                'thumbnail' => 'images/projects/sistem-pengarsipan-surat-digital-kantor.jpg',
            ],
            [
                'title' => 'Aplikasi Pelacakan Pengeluaran Harian',
                'description' => 'Aplikasi pencatatan pemasukan dan pengeluaran harian mahasiswa dengan kategori anggaran serta rekap bulanan sederhana.',
                'technology' => 'Flutter',
                'category' => 'mobile-app',
                'project_date' => '2026-02-24',
                'thumbnail' => 'images/projects/aplikasi-pelacakan-pengeluaran-harian.jpg',
            ],
            [
                'title' => 'Sistem Rekomendasi Tempat Wisata Daerah',
                'description' => 'Layanan katalog destinasi wisata daerah yang mendukung pencarian berdasarkan kategori lokasi, ulasan pengunjung, dan informasi rute.',
                'technology' => 'Node.js',
                'category' => 'backend-services',
                'project_date' => '2026-03-01',
                'thumbnail' => 'images/projects/sistem-rekomendasi-tempat-wisata-daerah.jpg',
            ],
            [
                'title' => 'Aplikasi Booking Servis Kendaraan Bermotor',
                'description' => 'Aplikasi pemesanan antrean servis bengkel dengan pemilihan jenis layanan, jadwal kedatangan, dan riwayat perawatan kendaraan.',
                'technology' => 'Kotlin',
                'category' => 'mobile-app',
                'project_date' => '2026-03-06',
                'thumbnail' => 'images/projects/aplikasi-booking-servis-kendaraan-bermotor.svg',
            ],
            [
                'title' => 'Sistem Informasi Manajemen Rumah Sakit',
                'description' => 'Modul latihan pendaftaran pasien rawat jalan, penjadwalan dokter poli, dan pencatatan riwayat kunjungan medis sederhana.',
                'technology' => 'Laravel',
                'category' => 'web-development',
                'project_date' => '2026-03-11',
                'thumbnail' => 'images/projects/sistem-informasi-manajemen-rumah-sakit.jpg',
            ],
            [
                'title' => 'Portal Lowongan Magang Mahasiswa',
                'description' => 'Website daftar informasi magang mitra kampus lengkap dengan penyaringan bidang kerja dan pelacakan status lamaran mahasiswa.',
                'technology' => 'React',
                'category' => 'web-development',
                'project_date' => '2026-03-16',
                'thumbnail' => 'images/projects/portal-lowongan-magang-mahasiswa.svg',
            ],
            [
                'title' => 'Aplikasi Pengingat Jadwal Kuliah dan Tugas',
                'description' => 'Aplikasi jadwal perkuliahan mingguan dengan daftar tenggat tugas dan pengingat sederhana untuk membantu manajemen waktu kuliah.',
                'technology' => 'Kotlin',
                'category' => 'mobile-app',
                'project_date' => '2026-03-21',
                'thumbnail' => 'images/projects/aplikasi-pengingat-jadwal-kuliah-dan-tugas.svg',
            ],
            [
                'title' => 'Sistem Lelang Barang Antik Daring',
                'description' => 'Layanan backend dan web simulasi lelang barang koleksi dengan pencatatan penawaran tertinggi dan batas waktu penutupan lelang.',
                'technology' => 'Node.js',
                'category' => 'backend-services',
                'project_date' => '2026-03-26',
                'thumbnail' => 'images/projects/sistem-lelang-barang-antik-daring.svg',
            ],
            [
                'title' => 'Aplikasi Absensi Karyawan Berbasis Geolocation',
                'description' => 'Purwarupa presensi kehadiran berbasis koordinat lokasi GPS dengan pencatatan waktu masuk, keluar, dan rekap bulanan.',
                'technology' => 'Flutter',
                'category' => 'mobile-app',
                'project_date' => '2026-03-31',
                'thumbnail' => 'images/projects/aplikasi-absensi-karyawan-berbasis-geolocation.jpg',
            ],
            [
                'title' => 'Platform Forum Diskusi Tanya Jawab Teknis',
                'description' => 'Forum diskusi pemrograman untuk mengajukan pertanyaan, menandai jawaban terpilih, dan mengelompokkan topik berdasarkan bahasa.',
                'technology' => 'React',
                'category' => 'web-development',
                'project_date' => '2026-04-05',
                'thumbnail' => 'images/projects/platform-forum-diskusi-tanya-jawab-teknis.svg',
            ],
            [
                'title' => 'Sistem Manajemen Perpustakaan Digital',
                'description' => 'Aplikasi katalog koleksi buku digital, pencatatan transaksi peminjaman dan pengembalian, serta perhitungan keterlambatan otomatis.',
                'technology' => 'Laravel',
                'category' => 'web-development',
                'project_date' => '2026-04-10',
                'thumbnail' => 'images/projects/sistem-manajemen-perpustakaan-digital.svg',
            ],
            [
                'title' => 'Aplikasi Pemantau Nutrisi dan Pola Makan',
                'description' => 'Aplikasi pencatatan asupan makanan harian dan estimasi kebutuhan kalori sebagai latihan perancangan antarmuka mobile.',
                'technology' => 'Flutter',
                'category' => 'mobile-app',
                'project_date' => '2026-04-15',
                'thumbnail' => 'images/projects/aplikasi-pemantau-nutrisi-dan-pola-makan.svg',
            ],
            [
                'title' => 'Sistem Manajemen Pengaduan Fasilitas Publik',
                'description' => 'Portal pelaporan kerusakan fasilitas umum berbasis nomor tiket dengan pembaruan status penanganan dari petugas.',
                'technology' => 'Laravel',
                'category' => 'web-development',
                'project_date' => '2026-04-20',
                'thumbnail' => 'images/projects/sistem-manajemen-pengaduan-fasilitas-publik.svg',
            ],
            [
                'title' => 'Aplikasi Rental Sewa Mobil dan Motor',
                'description' => 'Aplikasi web pemesanan sewa kendaraan dengan pengecekan ketersediaan unit, durasi pemakaian, dan ringkasan biaya sewa.',
                'technology' => 'Vue.js',
                'category' => 'web-development',
                'project_date' => '2026-04-25',
                'thumbnail' => 'images/projects/aplikasi-rental-sewa-mobil-dan-motor.svg',
            ],
            [
                'title' => 'Sistem Voting Pemilihan Ketua Himpunan',
                'description' => 'Prototipe pemungutan suara daring untuk organisasi mahasiswa dengan validasi satu suara per akun dan rekap hasil transparan.',
                'technology' => 'Laravel',
                'category' => 'web-development',
                'project_date' => '2026-04-30',
                'thumbnail' => 'images/projects/sistem-voting-pemilihan-ketua-himpunan.svg',
            ],
            [
                'title' => 'Bot Notifikasi Tugas Otomatis Telegram',
                'description' => 'Skrip otomasi pengingat jadwal praktikum dan tenggat tugas kuliah yang mengirim notifikasi terjadwal ke grup Telegram kelas.',
                'technology' => 'Python',
                'category' => 'iot-automation',
                'project_date' => '2026-05-05',
                'thumbnail' => 'images/projects/bot-notifikasi-tugas-otomatis-telegram.svg',
            ],
            [
                'title' => 'Aplikasi Manajemen Proyek Tim Mahasiswa',
                'description' => 'Papan tugas kelompok bergaya Kanban untuk membagi pekerjaan anggota tim, menetapkan tenggat, dan memantau progres tugas besar.',
                'technology' => 'React',
                'category' => 'web-development',
                'project_date' => '2026-05-10',
                'thumbnail' => 'images/projects/aplikasi-manajemen-proyek-tim-mahasiswa.svg',
            ],
        ];

        foreach ($samples as $sample) {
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
                    'thumbnail' => $sample['thumbnail'],
                ]
            );
        }
    }
}
