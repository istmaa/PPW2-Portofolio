# DESIGN.md

## Identitas & Arah Desain

- **Pemilik**: Haydar Istma Ulhaq, mahasiswa D4 Teknologi Rekayasa Perangkat Lunak, Universitas Gadjah Mada.
- **Karakter**: Editorial hangat, tenang, terstruktur, dan personal. Mengutamakan keterbacaan tulisan, proyek nyata, dan kegunaan panel admin tanpa dekorasi berlebihan.
- **Dial**: `ENERGY 2 / RHYTHM 2 / MOTION 1`
  - **ENERGY 2 (Balanced)**: Tegas pada tipografi judul dan proyek utama, namun tenang pada warna permukaan.
  - **RHYTHM 2 (Varied with Restraint)**: Komposisi halaman bervariasi sesuai isi (hero editorial asimetris di beranda, daftar proyek berstruktur, timeline pendidikan, ruang kerja admin berbasis tabel), bukan blok kartu identik di setiap seksi.
  - **MOTION 1 (Functional Only)**: Transisi singkat pada hover, fokus keyboard, dan buka/tutup menu mobile; tanpa animasi mengambang atau loop.

## Palet Warna (Terverifikasi WCAG AA)

- **Canvas Utama**: `#FAF9F6` (Warm Ivory)
- **Permukaan Konten**: `#FFFFFF` (Crisp Paper)
- **Permukaan Sekunder / Header Tabel**: `#F2EFE9` (Soft Stone)
- **Teks Utama**: `#18181B` (Charcoal Ink, kontras 16.83:1 di atas ivory)
- **Teks Sekunder**: `#52525B` (Warm Slate, kontras 7.34:1 di atas ivory)
- **Teks Placeholder**: `#6B655D` (kontras 5.76:1 di atas putih)
- **Garis Pemisah Halus**: `#E5E0D8` (Warm Hairline)
- **Border Kontrol Interaktif**: `#78716C` (kontras 4.80:1 di atas putih, memenuhi WCAG 1.4.11 >= 3:1)
- **Aksen Tunggal**: `#1E40AF` (Academic Deep Blue, kontras 8.72:1 dengan putih; hover `#1E3A8A`; tint lembut `#EEF2FF` dengan teks `#1E40AF` 7.80:1)
- **Status Semantik** (selalu disertai teks, tidak pernah warna saja):
  - Sukses / Published / Tersedia / Dibaca: `#166534` di atas `#ECFDF3`
  - Peringatan / Draft / Kosong / Pending: `#92400E` di atas `#FEF7E6`
  - Bahaya / Gagal / Error: `#B91C1C` di atas `#FEF2F2`

## Tipografi

- **Judul & Heading**: `Source Serif 4`, fallback `Georgia, Cambria, serif`. Memberi karakter editorial akademik yang membedakan portofolio ini dari template SaaS standar.
- **Isi & UI**: `Plus Jakarta Sans`, fallback `ui-sans-serif, system-ui, sans-serif`. Jelas di ukuran kecil untuk formulir, tabel admin, dan layar mobile.
- **Kode & Metrik Teknis**: `ui-monospace, SFMono-Regular, Consolas, monospace` hanya untuk cache key, nama perintah artisan, dan slug.

## Keputusan Utama (R-31)

1. **Warna ivory + tinta arang + satu aksen biru tua**: Menjaga kenyamanan baca dalam waktu lama dan memberi identitas akademik yang konsisten di halaman publik maupun admin.
2. **Garis tipis sebagai struktur utama, bukan bayangan tebal**: Permukaan tetap membumi dan hierarki dibentuk lewat tipografi, spasi, dan batas halus.
3. **Navigasi publik terpisah dari sub-navigasi admin**: Mengurangi kepadatan baris atas agar pengunjung hanya melihat tujuan yang relevan, sementara admin mendapat akses cepat ke semua modul (Dashboard, Proyek, Pesan, Pengalaman, Pendidikan, Trash).
4. **Fallback tipografis untuk proyek tanpa thumbnail**: Menghindari dinding kotak abu-abu putus-putus saat sebagian proyek belum memiliki gambar, sambil tetap menampilkan gambar asli ketika tersedia.
5. **Skala responsif 3 tahap (mobile < 640px, tablet 640-1024px, desktop > 1024px)**: Target sentuh minimal 44px pada perangkat sentuh dan menu mobile berlabel yang dapat ditutup dengan tombol Escape.
