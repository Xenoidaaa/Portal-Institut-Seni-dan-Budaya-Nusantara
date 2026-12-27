<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ trim($__env->yieldContent('meta_description', 'Portal resmi Institut Seni dan Budaya Nusantara (ISBN): profil, program studi, fasilitas, galeri karya, agenda pameran, berita, dan pengumuman.')) }}">
    <meta name="theme-color" content="#141414">
    <title>{{ trim($__env->yieldContent('title', 'Beranda — Institut Seni dan Budaya Nusantara (ISBN)')) }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#konten">Lewati ke konten utama</a>

    <x-site-header />

    <main id="konten">
        @yield('content')
    </main>

    <x-site-footer />
</body>
</html>
