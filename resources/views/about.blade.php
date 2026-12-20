@extends('layouts.app')

@section('title', 'Tentang')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Tentang Saya</h1>
        <p class="page-subtitle">Latar belakang akademik, perangkat kerja sehari-hari, serta pengalaman selama kuliah.</p>
    </div>

    <div class="about-grid">
        <div>
            <section class="prose-block" aria-labelledby="bio-heading">
                <h2 id="bio-heading" class="section-title" style="margin-bottom: 0.85rem;">Latar Belakang</h2>
                <p>
                    Saya Haydar Istma Ulhaq, mahasiswa program studi D4 Teknologi Rekayasa Perangkat Lunak di Sekolah Vokasi, Universitas Gadjah Mada.
                </p>
                <p>
                    Dalam perkuliahan, saya membiasakan diri mengerjakan aplikasi web secara menyeluruh: mulai dari menyusun tabel basis data, merancang alur controller dan validasi, hingga menata tampilan antarmuka agar mudah dipahami pengguna.
                </p>
                <p>
                    Situs portofolio ini dikembangkan bertahap sepanjang Praktikum Pemrograman Web 2 menggunakan Laravel dan MySQL sebagai tempat mendokumentasikan proyek kuliah sekaligus mempraktikkan fitur aplikasi web modern.
                </p>
            </section>

            <section class="section-block" aria-labelledby="experience-heading">
                <h2 id="experience-heading" class="section-title" style="margin-bottom: 1.25rem;">Pengalaman</h2>

                @if ($experiences->isEmpty())
                    <div class="card empty-state">
                        <h3>Belum ada catatan pengalaman</h3>
                        <p class="card-text">Daftar pengalaman akan muncul di sini setelah ditambahkan melalui panel admin.</p>
                    </div>
                @else
                    <ol class="timeline">
                        @foreach ($experiences as $experience)
                            <li class="timeline-item">
                                <div class="timeline-period">{{ str_replace('—', '-', $experience->period) }}</div>
                                <div class="timeline-body">
                                    <h3>{{ $experience->role }}</h3>
                                    <div class="timeline-org">{{ $experience->organization }}</div>
                                    <p class="timeline-desc">{{ $experience->description }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </section>
        </div>

        <aside aria-label="Informasi akademik dan teknologi">
            <div class="card">
                <h2 class="card-title">Informasi Akademik</h2>
                <ul class="info-list" style="margin-top: 0.75rem;">
                    <li class="info-item">
                        <span class="info-label">Nama</span>
                        <span class="info-value">Haydar Istma Ulhaq</span>
                    </li>
                    <li class="info-item">
                        <span class="info-label">Perguruan Tinggi</span>
                        <span class="info-value">Universitas Gadjah Mada</span>
                    </li>
                    <li class="info-item">
                        <span class="info-label">Program Studi</span>
                        <span class="info-value">D4 TRPL</span>
                    </li>
                    <li class="info-item">
                        <span class="info-label">Minat</span>
                        <span class="info-value">Full-stack Web</span>
                    </li>
                </ul>
            </div>

            <div class="card">
                <h2 class="card-title">Teknologi & Perangkat</h2>
                <p class="card-text" style="margin-bottom: 0.85rem;">
                    Bahasa, framework, dan alat yang rutin saya pakai pada tugas perkuliahan:
                </p>
                <div class="tag-list">
                    <span class="tag tag-primary">PHP</span>
                    <span class="tag tag-primary">Laravel</span>
                    <span class="tag">MySQL</span>
                    <span class="tag">Java</span>
                    <span class="tag">HTML & CSS</span>
                    <span class="tag">Git & GitHub</span>
                    <span class="tag">VS Code</span>
                </div>
            </div>
        </aside>
    </div>
@endsection
