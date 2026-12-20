@extends('layouts.app')

@section('title', 'About')

@section('content')
    <div class="page-header page-header-action">
        <div>
            <p class="micro-label">About / Full Stack Developer</p>
            <h1 class="page-title">Haqi (Haydar Istma Ulhaq)</h1>
            <p class="page-subtitle">
                Mahasiswa D-IV Teknologi Rekayasa Perangkat Lunak di Universitas Gadjah Mada yang mendalami pengembangan web secara menyeluruh (frontend dan backend).
            </p>
        </div>

        <div class="header-actions">
            <a href="{{ asset('files/Haydar-Istma-Ulhaq-CV.pdf') }}" target="_blank" rel="noopener" class="btn btn-primary">Download CV</a>
            <a href="https://github.com/istmaa" target="_blank" rel="noopener" class="btn btn-secondary">GitHub</a>
            <a href="{{ route('contact') }}" class="btn btn-secondary">Contact</a>
        </div>
    </div>

    <section class="split-layout" style="margin-bottom: 3.5rem;" data-reveal aria-labelledby="intro-heading">
        <div>
            <p class="micro-label">Perkenalan</p>
            <h2 id="intro-heading" class="section-title" style="font-size: 1.65rem;">Tentang Aku</h2>
        </div>

        <div class="prose-block">
            <p>
                Halo, aku Haqi (nama lengkap: Haydar Istma Ulhaq). Saat ini aku sedang menempuh pendidikan D-IV Teknologi Rekayasa Perangkat Lunak di Sekolah Vokasi Universitas Gadjah Mada, berdomisili di Yogyakarta.
            </p>
            <p>
                Minat utamaku ada pada Full Stack Development. Aku senang merancang antarmuka yang bersih dan mudah dipahami pengguna di sisi frontend, sekaligus membangun logika aplikasi, REST API, autentikasi, serta pengelolaan database yang terstruktur di sisi backend.
            </p>
            <p>
                Sebagian besar pengalamanku lahir dari proyek perkuliahan dan kolaborasi tim menggunakan PHP, Laravel, Blade, JavaScript, MySQL, Java, dan Kotlin. Aku terbiasa menulis kode yang rapi, mudah dijelaskan ulang, dan teruji pada alur utamanya.
            </p>
        </div>
    </section>

    <section class="split-layout" style="padding-top: 2.75rem; border-top: 1px solid var(--line); margin-bottom: 3.5rem;" data-reveal aria-labelledby="about-skills-heading">
        <div>
            <p class="micro-label">Technical Skills</p>
            <h2 id="about-skills-heading" class="section-title" style="font-size: 1.65rem;">Stack &amp; Tools</h2>
        </div>

        <div class="skills-matrix">
            <div class="skill-group">
                <h3 class="skill-group-title">Frontend Development</h3>
                <p class="skill-group-items">HTML, CSS, JavaScript, Blade, Responsive UI</p>
            </div>
            <div class="skill-group">
                <h3 class="skill-group-title">Backend Development</h3>
                <p class="skill-group-items">PHP, Laravel, PHP Native, REST API, Java, Kotlin</p>
            </div>
            <div class="skill-group">
                <h3 class="skill-group-title">Database Management</h3>
                <p class="skill-group-items">MySQL, phpMyAdmin, Database Design, Eloquent ORM</p>
            </div>
            <div class="skill-group">
                <h3 class="skill-group-title">Tools &amp; Technologies</h3>
                <p class="skill-group-items">VS Code, Android Studio, Laragon, Git, GitHub, Figma, PHPUnit</p>
            </div>
        </div>
    </section>

    <section class="split-layout" style="padding-top: 2.75rem; border-top: 1px solid var(--line); margin-bottom: 3.5rem;" data-reveal aria-labelledby="experience-heading">
        <div>
            <p class="micro-label">Experience</p>
            <h2 id="experience-heading" class="section-title" style="font-size: 1.65rem;">Organisasi &amp; Aktivitas</h2>
            <p class="section-subtitle">Pengalaman organisasi kampus dan sekolah yang melatih kerja tim serta manajemen kegiatan.</p>
        </div>

        <div>
            @if ($experiences->isEmpty())
                <div class="card empty-state">
                    <h3>Belum ada data Experience</h3>
                    <p class="card-text">Data pengalaman yang ditambahkan lewat panel admin akan muncul di bagian ini.</p>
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
        </div>
    </section>

    <section class="split-layout" style="padding-top: 2.75rem; border-top: 1px solid var(--line);" data-reveal aria-labelledby="about-education-heading">
        <div>
            <p class="micro-label">Education</p>
            <h2 id="about-education-heading" class="section-title" style="font-size: 1.65rem;">Riwayat Pendidikan</h2>
            <div style="margin-top: 0.85rem;">
                <a href="{{ route('education') }}" class="text-link">Lihat halaman Education lengkap</a>
            </div>
        </div>

        <div>
            @if ($educations->isEmpty())
                <div class="card empty-state">
                    <h3>Belum ada data Education</h3>
                    <p class="card-text">Riwayat pendidikan yang ditambahkan lewat panel admin akan muncul di sini.</p>
                </div>
            @else
                <ol class="timeline">
                    @foreach ($educations as $education)
                        <li class="timeline-item">
                            <div class="timeline-period">{{ str_replace('—', '-', $education->period) }}</div>
                            <div class="timeline-body">
                                <h3>{{ $education->institution }}</h3>
                                <div class="timeline-org">{{ $education->program }}</div>
                                <p class="timeline-desc">{{ $education->description }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>
    </section>
@endsection
