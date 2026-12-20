@extends('layouts.app')

@section('title', 'About')

@section('content')
    <div class="page-header page-header-action">
        <div>
            <p class="micro-label">About Me</p>
            <h1 class="page-title">Haydar Istma Ulhaq (HQ)</h1>
            <p class="page-subtitle">
                Software Engineering Technology student at Universitas Gadjah Mada, based in Yogyakarta.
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
            <p class="micro-label">Background</p>
            <h2 id="intro-heading" class="section-title" style="font-size: 1.65rem;">Who I Am</h2>
        </div>

        <div class="prose-block">
            <p>
                I'm Haydar, often called Haqi or HQ, currently pursuing an Applied Bachelor's Degree in Software Engineering Technology (D4 TRPL) at Universitas Gadjah Mada.
            </p>
            <p>
                Most of my recent hands-on work comes from coursework and academic team projects across web and mobile development. I am especially interested in backend development using PHP, Laravel, and MySQL, and I'm steadily building the frontend and system-design habits needed to work as a Full-Stack Developer.
            </p>
            <p>
                I care about writing code that is straightforward to read, testing critical flows rather than guessing, and learning from real collaboration with teammates.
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
                <h3 class="skill-group-title">Programming Languages</h3>
                <p class="skill-group-items">PHP, JavaScript, Java, Kotlin, Python (Basic)</p>
            </div>
            <div class="skill-group">
                <h3 class="skill-group-title">Web Development</h3>
                <p class="skill-group-items">HTML, CSS, PHP Native, Laravel, Blade</p>
            </div>
            <div class="skill-group">
                <h3 class="skill-group-title">Database &amp; Mobile</h3>
                <p class="skill-group-items">MySQL, phpMyAdmin, Kotlin, XML Layouts</p>
            </div>
            <div class="skill-group">
                <h3 class="skill-group-title">Tools &amp; Design</h3>
                <p class="skill-group-items">Visual Studio Code, Android Studio, Laragon, Git, GitHub, Figma</p>
            </div>
        </div>
    </section>

    <section class="split-layout" style="padding-top: 2.75rem; border-top: 1px solid var(--line); margin-bottom: 3.5rem;" data-reveal aria-labelledby="experience-heading">
        <div>
            <p class="micro-label">Experience</p>
            <h2 id="experience-heading" class="section-title" style="font-size: 1.65rem;">Organizations &amp; Activities</h2>
            <p class="section-subtitle">Student organizations and collaborative communities I have been part of.</p>
        </div>

        <div>
            @if ($experiences->isEmpty())
                <div class="card empty-state">
                    <h3>No experience entries yet</h3>
                    <p class="card-text">Entries added from the admin panel will appear here.</p>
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
            <h2 id="about-education-heading" class="section-title" style="font-size: 1.65rem;">Academic Path</h2>
            <div style="margin-top: 0.85rem;">
                <a href="{{ route('education') }}" class="text-link">View standalone education page</a>
            </div>
        </div>

        <div>
            @if ($educations->isEmpty())
                <div class="card empty-state">
                    <h3>No education entries yet</h3>
                    <p class="card-text">Education history added in the admin panel will appear here.</p>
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
