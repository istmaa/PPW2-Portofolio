@php
    $isDarkHeader = request()->routeIs('home');
@endphp

<header class="site-header {{ $isDarkHeader ? 'site-header-dark surface-dark' : '' }}">
    <div class="nav-container">
        <a href="{{ route('home') }}" class="site-brand" aria-label="HQ. Home">HQ<span class="site-brand-dot">.</span></a>

        <button
            type="button"
            class="nav-mobile-toggle"
            data-nav-toggle
            aria-expanded="false"
            aria-controls="mobile-nav-drawer"
        >
            <span>Menu</span>
            <svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" d="M3 5.5h14M3 10h14M3 14.5h14" />
            </svg>
        </button>

        <nav class="nav-desktop" aria-label="Primary navigation">
            <div class="nav-group">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about', 'education') ? 'active' : '' }}">About</a>
                <a href="{{ route('projects.index') }}" class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">Projects</a>
                <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact*') ? 'active' : '' }}">Contact</a>
            </div>

            <div class="nav-group-auth">
                @auth
                    @if (Auth::user()->role === 'admin')
                        <a href="{{ route('post.dashboard') }}" class="nav-link {{ request()->routeIs('post.*') ? 'active' : '' }}">Dashboard</a>
                    @endif
                    <a href="{{ route('profile.show') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        {{ Auth::user()->name }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="nav-logout-form">
                        @csrf
                        <button type="submit" class="nav-link">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-link nav-link-login {{ request()->routeIs('login') ? 'active' : '' }}">Login</a>
                @endauth
            </div>
        </nav>
    </div>

    <nav id="mobile-nav-drawer" class="nav-mobile-drawer" data-nav-drawer aria-label="Mobile navigation" hidden>
        <div class="nav-mobile-list">
            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about', 'education') ? 'active' : '' }}">About</a>
            <a href="{{ route('projects.index') }}" class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">Projects</a>
            <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact*') ? 'active' : '' }}">Contact</a>

            <div class="nav-mobile-divider" role="separator"></div>

            @auth
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('post.dashboard') }}" class="nav-link {{ request()->routeIs('post.dashboard') ? 'active' : '' }}">Dashboard</a>
                    <a href="{{ route('post.projects') }}" class="nav-link {{ request()->routeIs('post.projects') ? 'active' : '' }}">Manage Projects</a>
                    <a href="{{ route('post.contacts') }}" class="nav-link {{ request()->routeIs('post.contacts*') ? 'active' : '' }}">Messages</a>
                @endif
                <a href="{{ route('profile.show') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    {{ Auth::user()->name }}
                </a>
                <form method="POST" action="{{ route('logout') }}" class="nav-logout-form">
                    @csrf
                    <button type="submit" class="nav-link">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}">Login</a>
            @endauth
        </div>
    </nav>
</header>
