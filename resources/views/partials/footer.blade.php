<footer class="site-footer surface-dark">
    <div class="footer-container">
        <div class="footer-brand-wrap">
            <a href="{{ route('home') }}" class="footer-brand">HQ<span>.</span></a>
            <p>&copy; {{ date('Y') }} Haydar Istma Ulhaq &middot; Yogyakarta, Indonesia</p>
        </div>

        <nav class="footer-links" aria-label="Footer navigation">
            <a href="{{ route('projects.index') }}">Projects</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('education') }}">Education</a>
            <a href="{{ route('contact') }}">Contact</a>
            <a href="https://github.com/istmaa" target="_blank" rel="noopener">GitHub</a>
            <a href="{{ asset('files/Haydar-Istma-Ulhaq-CV.pdf') }}" target="_blank" rel="noopener">CV</a>
        </nav>
    </div>
</footer>
