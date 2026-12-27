<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Halaman masuk panel admin Portal Institut Seni dan Budaya Nusantara.">
    <meta name="theme-color" content="#141414">
    <meta name="robots" content="noindex, nofollow">
    <title>Login Admin — {{ $siteSettings['institution_name'] ?? 'Institut Seni dan Budaya Nusantara' }} (ISBN)</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-body">
    <a class="skip-link" href="#konten">Lewati ke konten utama</a>
    <main id="konten" class="auth-page">
        <div class="auth-card">
            <a class="brand" href="{{ route('home') }}" aria-label="{{ $siteSettings['institution_name'] ?? 'Institut Seni dan Budaya Nusantara' }}">
                <svg width="32" height="32" viewBox="0 0 32 32" fill="none" aria-hidden="true" class="brand-emblem">
                    <rect x="1.5" y="1.5" width="29" height="29" rx="2" stroke="#c8a97e" stroke-width="1.2"></rect>
                    <path d="M16 6L24 16L16 26L8 16L16 6Z" stroke="#10b981" stroke-width="1.4"></path>
                    <circle cx="16" cy="16" r="2.5" fill="#c8a97e"></circle>
                </svg>
                <span class="brand-text">
                    <strong>{{ $siteSettings['institution_short_name'] ?? 'ISBN' }}</strong>
                    <small>Seni &amp; Budaya Nusantara</small>
                </span>
            </a>
            <h1>Masuk Panel Admin</h1>
            <p class="body-md">Halaman login admin sedang disiapkan untuk tahap autentikasi dan pengelolaan konten berikutnya.</p>
            <div class="alert alert-info mt-16">
                <span>Autentikasi admin belum diaktifkan pada tahap halaman publik ini. Tidak ada formulir atau akses sementara yang dapat digunakan untuk masuk ke panel admin.</span>
            </div>
            <div class="mt-24">
                <a class="btn btn-outline btn-block" href="{{ route('home') }}">
                    <x-icon name="arrow-left" class="icon icon-16" />
                    <span>Kembali ke Portal Publik</span>
                </a>
            </div>
        </div>
    </main>
</body>
</html>
