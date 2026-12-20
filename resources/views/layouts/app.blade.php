<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') - HQ.</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=DM+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    @include('partials.navbar')

    @auth
        @if (Auth::user()->role === 'admin' && request()->routeIs('post.*', 'projects.create', 'projects.edit', 'projects.trash'))
            @include('partials.admin-nav')
        @endif
    @endauth

    <main id="main-content">
        @hasSection('fullbleed')
            @yield('fullbleed')
        @else
            <div class="page-shell">
                @yield('content')
            </div>
        @endif
    </main>

    @include('partials.footer')
</body>
</html>
