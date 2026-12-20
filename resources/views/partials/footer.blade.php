<footer class="site-footer surface-dark">
    <div class="footer-shell">
        <div class="footer-main">
            <div class="footer-identity">
                <a href="{{ route('home') }}" class="footer-brand" aria-label="HQ Home">HQ</a>
                <p class="footer-formal-name">Haydar Istma Ulhaq</p>
                <p class="footer-role">Full Stack Developer &middot; Yogyakarta, Indonesia</p>
                <p class="footer-note">
                    Terbuka untuk diskusi proyek web, kolaborasi perkuliahan, dan masukan teknis.
                </p>
            </div>

            <nav class="footer-col" aria-label="Navigasi footer">
                <p class="footer-heading">Navigation</p>
                <ul class="footer-nav-list">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About</a></li>
                    <li><a href="{{ route('projects.index') }}">Projects</a></li>
                    <li><a href="{{ route('education') }}">Education</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </nav>

            <div class="footer-col">
                <p class="footer-heading">Connect</p>
                <div class="footer-connect-links">
                    <a href="mailto:ulhaqhaydar@gmail.com" class="footer-connect-row">
                        <span class="footer-connect-key">Email</span>
                        <span class="footer-connect-val">ulhaqhaydar@gmail.com</span>
                    </a>
                    <a href="https://github.com/istmaa" target="_blank" rel="noopener" class="footer-connect-row">
                        <span class="footer-connect-key">GitHub</span>
                        <span class="footer-connect-val">github.com/istmaa</span>
                    </a>
                    <a href="{{ asset('files/Haydar-Istma-Ulhaq-CV.pdf') }}" target="_blank" rel="noopener" class="footer-connect-row">
                        <span class="footer-connect-key">Resume</span>
                        <span class="footer-connect-val">Download CV (PDF)</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} Haydar Istma Ulhaq. All rights reserved.</p>
            <p>D-IV Teknologi Rekayasa Perangkat Lunak &middot; Universitas Gadjah Mada</p>
        </div>
    </div>
</footer>
