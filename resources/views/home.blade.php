@extends('layouts.app')

@section('title', 'Home')

@section('fullbleed')
    <section class="hero-band surface-dark" aria-labelledby="hero-heading">
        <div class="shell">
            <div class="hero-grid">
                <div>
                    <p class="hero-eyebrow">HQ / FULL STACK DEVELOPER</p>
                    <h1 id="hero-heading" class="hero-display" aria-label="Halo, aku Haqi.">
                        <span class="typing-wrap" data-typing-text="Halo, aku Haqi.">
                            <span class="typing-placeholder" aria-hidden="true">Halo, aku Haqi.</span>
                            <span class="typing-live" aria-hidden="true">Halo, aku Haqi.</span>
                        </span>
                    </h1>
                    <p class="hero-lead">
                        Mahasiswa Teknologi Rekayasa Perangkat Lunak di Universitas Gadjah Mada yang tertarik pada pengembangan aplikasi secara menyeluruh. Aku senang membangun antarmuka yang nyaman digunakan sekaligus mengembangkan sistem backend, API, dan pengelolaan database.
                    </p>

                    <div class="btn-group">
                        <a href="{{ route('projects.index') }}" class="btn btn-lime">Lihat Projects</a>
                        <a href="{{ asset('files/Haydar-Istma-Ulhaq-CV.pdf') }}" target="_blank" rel="noopener" class="btn btn-dark-outline">Download CV</a>
                        <a href="{{ route('contact') }}" class="btn btn-dark-outline">Contact</a>
                    </div>
                </div>

                <aside class="hero-side" aria-label="Ringkasan identitas">
                    <div class="hero-monogram-plate">
                        <span class="hero-monogram">HQ</span>
                        <span class="micro-label">D-IV TRPL &middot; UGM</span>
                    </div>
                    <p class="hero-side-text">
                        Fokus saat ini mencakup pengembangan antarmuka web responsif, arsitektur backend Laravel &amp; PHP, REST API, manajemen database MySQL, serta kolaborasi proyek web dan Android.
                    </p>
                    <div class="hero-quick-links">
                        <a href="https://github.com/istmaa" target="_blank" rel="noopener" class="hero-quick-link">GitHub</a>
                        <a href="mailto:ulhaqhaydar@gmail.com" class="hero-quick-link">Email</a>
                        <a href="{{ route('about') }}" class="hero-quick-link">About</a>
                    </div>
                </aside>
            </div>

            <div class="hero-meta-strip">
                <div class="hero-meta-cell">
                    <span class="micro-label">Domisili</span>
                    <span class="hero-meta-val">Yogyakarta, Indonesia</span>
                </div>
                <div class="hero-meta-cell">
                    <span class="micro-label">Education</span>
                    <span class="hero-meta-val">Universitas Gadjah Mada</span>
                </div>
                <div class="hero-meta-cell">
                    <span class="micro-label">Fokus Peran</span>
                    <span class="hero-meta-val">Full Stack Developer</span>
                </div>
                <div class="hero-meta-cell">
                    <span class="micro-label">Core Stack</span>
                    <span class="hero-meta-val">PHP, Laravel, JavaScript, MySQL</span>
                </div>
            </div>
        </div>
    </section>

    <section class="home-section" aria-labelledby="selected-projects-heading">
        <div class="shell">
            <div class="section-head" data-reveal>
                <div>
                    <p class="micro-label">01 / Selected Work</p>
                    <h2 id="selected-projects-heading" class="section-title">Selected Projects</h2>
                    <p class="section-subtitle">
                        Proyek nyata dan kolaborasi tim yang kukerjakan di perkuliahan menggunakan PHP, Laravel, Java, dan Kotlin.
                    </p>
                </div>
                <a href="{{ route('projects.index') }}" class="btn btn-secondary">Lihat Semua Projects</a>
            </div>

            @if ($featuredProjects->isEmpty())
                <div class="card empty-state" data-reveal>
                    <h3>Belum ada proyek yang dipublikasikan</h3>
                    <p class="card-text">Proyek berstatus published akan tampil di bagian ini secara otomatis.</p>
                </div>
            @else
                @php
                    $leadProject = $featuredProjects->first();
                    $secondaryProjects = $featuredProjects->slice(1);
                @endphp

                <article class="showcase-lead" data-reveal>
                    <div>
                        <div class="tag-list">
                            <span class="tag {{ $leadProject->project_type === 'planned' ? 'badge-status-draft' : 'tag-dark' }}">
                                {{ $leadProject->typeLabel() }}
                            </span>
                            @if ($leadProject->technology)
                                <span class="tag tag-primary">{{ $leadProject->technology }}</span>
                            @endif
                            @if ($leadProject->project_date)
                                <span class="tag">{{ $leadProject->project_date->format('Y') }}</span>
                            @endif
                        </div>

                        <h3 class="showcase-lead-title">
                            <a href="{{ route('projects.show', $leadProject) }}">{{ $leadProject->title }}</a>
                        </h3>

                        <p class="card-text" style="max-width: 58ch;">
                            {{ $leadProject->description }}
                        </p>

                        <div class="btn-group" style="margin-top: 1.35rem;">
                            <a href="{{ route('projects.show', $leadProject) }}" class="btn btn-primary btn-sm">View Project</a>
                            @if ($leadProject->repository_url)
                                <a href="{{ $leadProject->repository_url }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">GitHub Repository</a>
                            @endif
                            @if ($leadProject->live_url)
                                <a href="{{ $leadProject->live_url }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">Live Demo</a>
                            @endif
                        </div>
                    </div>

                    <div>
                        @if ($leadProject->thumbnailUrl())
                            <a href="{{ route('projects.show', $leadProject) }}" style="display: block; overflow: hidden; border-radius: var(--radius-sm); border: 1px solid var(--line);">
                                <img
                                    src="{{ $leadProject->thumbnailUrl() }}"
                                    alt="{{ $leadProject->coverAltText() }}"
                                    class="project-card-thumb"
                                >
                            </a>
                        @else
                            <div class="project-plate project-plate-dark" style="border-radius: var(--radius-sm); height: 100%; min-height: 220px;">
                                <div class="project-plate-top">
                                    <span class="project-plate-index">01</span>
                                    <span class="project-plate-cat">{{ $leadProject->category?->name ?? 'Selected Work' }}</span>
                                </div>
                                <div class="project-plate-title" style="font-size: 1.55rem;">{{ $leadProject->title }}</div>
                                <div class="project-plate-foot">
                                    <span class="project-plate-stack">{{ $leadProject->technology ?: 'Project' }}</span>
                                    <span class="project-plate-cat">{{ $leadProject->typeLabel() }}</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </article>

                @if ($secondaryProjects->isNotEmpty())
                    <div class="showcase-list">
                        @foreach ($secondaryProjects as $project)
                            <article class="showcase-item" data-reveal>
                                @if ($project->thumbnailUrl())
                                    <a href="{{ route('projects.show', $project) }}" class="showcase-item-media" aria-label="Lihat detail {{ $project->title }}">
                                        <img
                                            src="{{ $project->thumbnailUrl() }}"
                                            alt="{{ $project->coverAltText() }}"
                                            class="showcase-item-thumb"
                                            loading="lazy"
                                        >
                                    </a>
                                @endif

                                <div class="showcase-item-body">
                                    <div class="showcase-item-head">
                                        <span class="micro-label">0{{ $loop->iteration + 1 }} / {{ $project->category?->name ?? 'Project' }}</span>
                                        @if ($project->project_type === 'planned')
                                            <span class="badge-status badge-status-draft">In Planning</span>
                                        @elseif ($project->project_type === 'actual')
                                            <span class="tag tag-primary">{{ $project->technology ?: 'Selected Work' }}</span>
                                        @else
                                            <span class="tag">Practice &amp; Demo</span>
                                        @endif
                                    </div>

                                    <h3 class="showcase-item-title">
                                        <a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a>
                                    </h3>

                                    <p class="showcase-item-desc">
                                        {{ \Illuminate\Support\Str::words($project->description, 26) }}
                                    </p>

                                    <div class="showcase-item-foot">
                                        <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                                            @if ($project->technology && $project->project_type === 'planned')
                                                <span class="tag">{{ $project->technology }}</span>
                                            @endif
                                            @if ($project->project_date)
                                                <span class="project-date">{{ $project->project_date->format('M Y') }}</span>
                                            @endif
                                        </div>
                                        <div style="display: flex; align-items: center; gap: 0.85rem;">
                                            @if ($project->repository_url)
                                                <a href="{{ $project->repository_url }}" target="_blank" rel="noopener" class="text-link">GitHub</a>
                                            @endif
                                            <a href="{{ route('projects.show', $project) }}" class="text-link">View Project</a>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </section>

    <section class="home-section" aria-labelledby="skills-heading">
        <div class="shell">
            <div class="split-layout" data-reveal>
                <div>
                    <p class="micro-label">02 / Technical Skills</p>
                    <h2 id="skills-heading" class="section-title">Technical Skills</h2>
                    <p class="section-subtitle">
                        Teknologi frontend, backend, database, dan perangkat pengembangan yang kupakai dalam proyek kuliah maupun kolaborasi tim.
                    </p>
                    <div class="btn-group">
                        <a href="{{ route('about') }}" class="btn btn-secondary">Selengkapnya di About</a>
                    </div>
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
            </div>
        </div>
    </section>

    <section class="connect-band surface-dark" aria-labelledby="connect-heading">
        <div class="shell">
            <div class="connect-grid" data-reveal>
                <div>
                    <p class="hero-eyebrow">03 / Let's Connect</p>
                    <h2 id="connect-heading" class="connect-title">Tertarik berdiskusi soal proyek atau kolaborasi?</h2>
                    <p class="hero-lead">
                        Silakan kirim pesan lewat halaman Contact atau langsung hubungi lewat email. Pesan yang masuk dari form tersimpan otomatis dan bisa dipantau dari panel Messages.
                    </p>
                    <div class="btn-group">
                        <a href="{{ route('contact') }}" class="btn btn-lime">Buka Form Contact</a>
                    </div>
                </div>

                <div class="connect-links">
                    <a href="mailto:ulhaqhaydar@gmail.com" class="connect-row">
                        <span class="connect-row-key">Email</span>
                        <span class="connect-row-val">ulhaqhaydar@gmail.com</span>
                    </a>
                    <a href="https://github.com/istmaa" target="_blank" rel="noopener" class="connect-row">
                        <span class="connect-row-key">GitHub</span>
                        <span class="connect-row-val">github.com/istmaa</span>
                    </a>
                    <a href="{{ asset('files/Haydar-Istma-Ulhaq-CV.pdf') }}" target="_blank" rel="noopener" class="connect-row">
                        <span class="connect-row-key">Resume</span>
                        <span class="connect-row-val">Download CV (PDF)</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
