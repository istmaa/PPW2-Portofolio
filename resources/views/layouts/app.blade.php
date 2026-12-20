<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') - Haydar Istma Ulhaq</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Source+Serif+4:wght@600;700&display=swap" rel="stylesheet">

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
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
