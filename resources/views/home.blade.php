@extends('layouts.app')

@section('title', 'Home')

@section('fullbleed')
    <section class="hero-band surface-dark" aria-labelledby="hero-heading">
        <div class="shell">
            <div class="hero-grid">
                <div>
                    <p class="hero-eyebrow">Haydar Istma Ulhaq / HQ.</p>
                    <h1 id="hero-heading" class="hero-display">
                        Building backend systems and clean web applications.
                    </h1>
                    <p class="hero-lead">
                        Hey, I'm Haydar (Haqi), a Software Engineering Technology student at Universitas Gadjah Mada. I enjoy building things for the web with PHP, Laravel, and MySQL while growing toward full-stack development.
                    </p>

                    <div class="btn-group">
                        <a href="{{ route('projects.index') }}" class="btn btn-lime">Explore Projects</a>
                        <a href="{{ asset('files/Haydar-Istma-Ulhaq-CV.pdf') }}" target="_blank" rel="noopener" class="btn btn-dark-outline">Download CV</a>
                        <a href="{{ route('contact') }}" class="btn btn-dark-outline">Contact</a>
                    </div>
                </div>

                <aside class="hero-side" aria-label="Identity overview">
                    <div class="hero-monogram-plate">
                        <span class="hero-monogram">HQ<span style="color: var(--lime);">.</span></span>
                        <span class="micro-label">D4 TRPL &middot; UGM</span>
                    </div>
                    <p class="hero-side-text">
                        Currently focusing on backend fundamentals, relational databases, REST APIs, caching, queues, and practical team web &amp; Android projects.
                    </p>
                    <div class="hero-quick-links">
                        <a href="https://github.com/istmaa" target="_blank" rel="noopener" class="hero-quick-link">GitHub</a>
                        <a href="mailto:ulhaqhaydar@gmail.com" class="hero-quick-link">Email</a>
                        <a href="{{ route('about') }}" class="hero-quick-link">About Me</a>
                    </div>
                </aside>
            </div>

            <div class="hero-meta-strip">
                <div class="hero-meta-cell">
                    <span class="micro-label">Location</span>
                    <span class="hero-meta-val">Yogyakarta, Indonesia</span>
                </div>
                <div class="hero-meta-cell">
                    <span class="micro-label">Education</span>
                    <span class="hero-meta-val">Universitas Gadjah Mada</span>
                </div>
                <div class="hero-meta-cell">
                    <span class="micro-label">Direction</span>
                    <span class="hero-meta-val">Backend to Full-Stack</span>
                </div>
                <div class="hero-meta-cell">
                    <span class="micro-label">Core Stack</span>
                    <span class="hero-meta-val">PHP, Laravel, MySQL, Kotlin</span>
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
                        Real coursework and team projects built with PHP, Laravel, Java, and Kotlin.
                    </p>
                </div>
                <a href="{{ route('projects.index') }}" class="btn btn-secondary">View All Projects</a>
            </div>

            @if ($featuredProjects->isEmpty())
                <div class="card empty-state" data-reveal>
                    <h3>No published projects yet</h3>
                    <p class="card-text">Published projects will appear here automatically.</p>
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
                            <a href="{{ route('projects.show', $leadProject) }}" class="btn btn-primary btn-sm">View Details</a>
                            @if ($leadProject->repository_url)
                                <a href="{{ $leadProject->repository_url }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">GitHub Repo</a>
                            @endif
                            @if ($leadProject->live_url)
                                <a href="{{ $leadProject->live_url }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">Live Demo</a>
                            @endif
                        </div>
                    </div>

                    <div>
                        @if ($leadProject->thumbnail)
                            <a href="{{ route('projects.show', $leadProject) }}" style="display: block;">
                                <img
                                    src="{{ asset('storage/' . $leadProject->thumbnail) }}"
                                    alt="{{ $leadProject->title }}"
                                    class="project-card-thumb"
                                    style="border-radius: var(--radius-sm); border: 1px solid var(--line);"
                                >
                            </a>
                        @else
                            <div class="project-plate project-plate-dark" style="border-radius: var(--radius-sm); height: 100%; min-height: 220px;">
                                <div class="project-plate-top">
                                    <span class="project-plate-index">01</span>
                                    <span class="project-plate-cat">{{ $leadProject->category?->name ?? 'Featured Project' }}</span>
                                </div>
                                <div class="project-plate-title" style="font-size: 1.55rem;">{{ $leadProject->title }}</div>
                            </div>
                        @endif
                    </div>
                </article>

                @if ($secondaryProjects->isNotEmpty())
                    <div class="showcase-list">
                        @foreach ($secondaryProjects as $project)
                            <article class="showcase-item" data-reveal>
                                <div class="showcase-item-head">
                                    <span class="micro-label">0{{ $loop->iteration + 1 }} / {{ $project->category?->name ?? 'Project' }}</span>
                                    @if ($project->project_type === 'planned')
                                        <span class="badge-status badge-status-draft">In Planning</span>
                                    @elseif ($project->project_type === 'actual')
                                        <span class="tag tag-primary">{{ $project->technology ?: 'Project' }}</span>
                                    @else
                                        <span class="tag">Practice / Demo</span>
                                    @endif
                                </div>

                                <h3 class="showcase-item-title">
                                    <a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a>
                                </h3>

                                <p class="showcase-item-desc">
                                    {{ \Illuminate\Support\Str::limit($project->description, 175) }}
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
                                        <a href="{{ route('projects.show', $project) }}" class="text-link">Details</a>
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
                    <h2 id="skills-heading" class="section-title">Tools I Work With</h2>
                    <p class="section-subtitle">
                        Practical languages, frameworks, and tools used across web, database, and mobile coursework at UGM.
                    </p>
                    <div class="btn-group">
                        <a href="{{ route('about') }}" class="btn btn-secondary">Read About Me</a>
                    </div>
                </div>

                <div class="skills-matrix">
                    <div class="skill-group">
                        <h3 class="skill-group-title">Languages</h3>
                        <p class="skill-group-items">PHP, JavaScript, Java, Kotlin, Python (Basic)</p>
                    </div>
                    <div class="skill-group">
                        <h3 class="skill-group-title">Web Development</h3>
                        <p class="skill-group-items">Laravel, Blade, PHP Native, HTML, CSS, REST API</p>
                    </div>
                    <div class="skill-group">
                        <h3 class="skill-group-title">Database &amp; Mobile</h3>
                        <p class="skill-group-items">MySQL, phpMyAdmin, Kotlin, XML Layouts</p>
                    </div>
                    <div class="skill-group">
                        <h3 class="skill-group-title">Tools &amp; Design</h3>
                        <p class="skill-group-items">VS Code, Android Studio, Laragon, Git, GitHub, Figma</p>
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
                    <h2 id="connect-heading" class="connect-title">Open to discussions, coursework collaborations, and feedback.</h2>
                    <p class="hero-lead">
                        Reach out through the contact form or drop an email directly. Messages sent through the site are stored and tracked in the admin inbox.
                    </p>
                    <div class="btn-group">
                        <a href="{{ route('contact') }}" class="btn btn-lime">Open Contact Form</a>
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
