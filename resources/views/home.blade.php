@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="hero-editorial" aria-labelledby="hero-heading">
        <div>
            <p class="hero-kicker">D4 Teknologi Rekayasa Perangkat Lunak, Universitas Gadjah Mada</p>
            <h1 id="hero-heading" class="hero-heading">Haydar Istma Ulhaq</h1>
            <p class="hero-lead">
                Saya mahasiswa rekayasa perangkat lunak yang berfokus pada pengembangan aplikasi web dengan PHP, Laravel, dan MySQL.
            </p>
            <p class="hero-lead">
                Halaman ini merangkum proyek perkuliahan, catatan teknis, dan eksperimen web yang saya kerjakan selama menempuh studi di Sekolah Vokasi UGM.
            </p>

            <div class="btn-group">
                <a href="{{ route('projects.index') }}" class="btn btn-primary">Jelajahi Proyek</a>
                <a href="{{ route('contact') }}" class="btn btn-secondary">Kirim Pesan</a>
                <a href="{{ route('about') }}" class="text-link">Tentang saya</a>
            </div>
        </div>

        <aside class="hero-aside" aria-label="Ringkasan profil">
            <h2 class="hero-aside-title">Ringkasan</h2>
            <ul class="info-list">
                <li class="info-item">
                    <span class="info-label">Institusi</span>
                    <span class="info-value">Universitas Gadjah Mada</span>
                </li>
                <li class="info-item">
                    <span class="info-label">Program</span>
                    <span class="info-value">D4 TRPL</span>
                </li>
                <li class="info-item">
                    <span class="info-label">Fokus</span>
                    <span class="info-value">Full-stack Web</span>
                </li>
                <li class="info-item">
                    <span class="info-label">Stack Utama</span>
                    <span class="info-value">PHP, Laravel, MySQL</span>
                </li>
                <li class="info-item">
                    <span class="info-label">Arsip Proyek</span>
                    <span class="info-value">{{ $publishedCount }} proyek</span>
                </li>
            </ul>
        </aside>
    </section>

    <section class="section-block" aria-labelledby="focus-heading">
        <div class="editorial-two-col">
            <div>
                <h2 id="focus-heading" class="section-title">Area yang Sedang Didalami</h2>
                <p class="section-note">
                    Sebagian besar proyek yang saya bangun berangkat dari kebutuhan praktik perkuliahan, lalu dirapikan agar terstruktur dan mudah dirawat.
                </p>
            </div>

            <ul class="focus-list">
                <li class="focus-item">
                    <h3 class="focus-item-title">Pengembangan Web Berbasis Laravel</h3>
                    <p class="focus-item-desc">
                        Merancang aplikasi web dengan pola MVC, autentikasi berbasis peran, validasi form, unggah berkas, serta antarmuka Blade yang ringan.
                    </p>
                </li>
                <li class="focus-item">
                    <h3 class="focus-item-title">Basis Data, REST API, dan Pengelolaan Beban</h3>
                    <p class="focus-item-desc">
                        Menyusun skema relasional MySQL, endpoint JSON yang konsisten dengan API Resource, pembatasan permintaan (rate limiting), caching, dan antrean queue.
                    </p>
                </li>
                <li class="focus-item">
                    <h3 class="focus-item-title">Pengujian Otomatis & Keterbacaan Kode</h3>
                    <p class="focus-item-desc">
                        Menulis feature test dengan PHPUnit agar alur penting seperti autentikasi, CRUD, pencarian, dan API tetap terverifikasi saat kode berubah.
                    </p>
                </li>
            </ul>
        </div>
    </section>

    <section class="section-block" aria-labelledby="selected-projects-heading">
        <div class="section-header">
            <div>
                <h2 id="selected-projects-heading" class="section-title">Proyek Terbaru</h2>
                <p class="section-note">Beberapa proyek terbaru yang telah dipublikasikan dalam katalog.</p>
            </div>
            <a href="{{ route('projects.index') }}" class="text-link">Lihat semua proyek</a>
        </div>

        @if ($featuredProjects->isEmpty())
            <div class="card empty-state">
                <h3>Belum ada proyek yang dipublikasikan</h3>
                <p class="card-text">Proyek yang berstatus published akan tampil otomatis di bagian ini.</p>
            </div>
        @else
            <div class="featured-projects-list">
                @foreach ($featuredProjects as $project)
                    <article class="featured-project-card">
                        <div class="featured-project-meta">
                            <span>{{ $project->category?->name ?? 'Proyek Perkuliahan' }}</span>
                            @if ($project->project_date)
                                <time datetime="{{ $project->project_date->format('Y-m-d') }}">
                                    {{ $project->project_date->format('d M Y') }}
                                </time>
                            @endif
                        </div>

                        <h3 class="featured-project-title">
                            <a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a>
                        </h3>

                        <p class="featured-project-desc">
                            {{ \Illuminate\Support\Str::limit($project->description, 145) }}
                        </p>

                        <div class="featured-project-foot">
                            @if ($project->technology)
                                <span class="tag">{{ $project->technology }}</span>
                            @else
                                <span class="tag">Web</span>
                            @endif
                            <a href="{{ route('projects.show', $project) }}" class="text-link">Lihat detail</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <section class="section-block" aria-labelledby="contact-cta-heading">
        <div class="contact-strip">
            <div>
                <h2 id="contact-cta-heading" class="section-title">Ingin Berdiskusi atau Memberi Masukan?</h2>
                <p class="section-note">
                    Kirimkan pesan terkait proyek, kolaborasi praktikum, atau pertanyaan teknis melalui formulir kontak.
                </p>
            </div>
            <a href="{{ route('contact') }}" class="btn btn-primary">Buka Halaman Kontak</a>
        </div>
    </section>
@endsection
