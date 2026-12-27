<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Panel manajemen konten Portal Institut Seni dan Budaya Nusantara (ISBN).">
    <meta name="theme-color" content="#141414">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Panel Admin') &mdash; {{ $siteSettings['institution_short_name'] ?? 'ISBN' }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" :class="sidebarOpen ? 'lightbox-body-lock' : ''">
    <a class="skip-link" href="#konten">Lewati ke konten utama</a>

    <div class="admin-layout">
        <div class="admin-backdrop"
             x-show="sidebarOpen"
             x-cloak
             x-transition.opacity
             @click="sidebarOpen = false"
             aria-hidden="true"></div>

        <aside class="admin-sidebar-panel" :class="{ 'is-open': sidebarOpen }" aria-label="Navigasi Panel Admin">
            <div class="admin-sidebar-head">
                <a class="brand" href="{{ route('admin.dashboard') }}" aria-label="{{ $siteSettings['institution_name'] ?? 'Institut Seni dan Budaya Nusantara' }}">
                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none" aria-hidden="true" class="brand-emblem">
                        <rect x="1.5" y="1.5" width="29" height="29" rx="2" stroke="#c8a97e" stroke-width="1.2"></rect>
                        <path d="M16 6L24 16L16 26L8 16L16 6Z" stroke="#10b981" stroke-width="1.4"></path>
                        <circle cx="16" cy="16" r="2.5" fill="#c8a97e"></circle>
                    </svg>
                    <span class="brand-text">
                        <strong>{{ $siteSettings['institution_short_name'] ?? 'ISBN' }}</strong>
                        <small>Panel Kuratorial</small>
                    </span>
                </a>
                <button type="button"
                        class="icon-btn admin-drawer-close"
                        @click="sidebarOpen = false"
                        aria-label="Tutup menu panel admin"
                        aria-controls="admin-sidebar-nav">
                    <x-icon name="close" class="icon icon-20" />
                </button>
            </div>

            <div>
                <p class="eyebrow-plain admin-side-label">Navigasi Panel</p>
                <nav id="admin-sidebar-nav" class="admin-side-nav" aria-label="Menu Panel Admin">
                    <a class="{{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}"
                       href="{{ route('admin.dashboard') }}"
                       @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif
                       @click="sidebarOpen = false">
                        <x-icon name="dashboard" class="icon icon-18" />
                        <span>Dashboard</span>
                    </a>
                    <a class="{{ request()->routeIs('admin.artworks.*') ? 'is-active' : '' }}"
                       href="{{ route('admin.artworks.index') }}"
                       @if (request()->routeIs('admin.artworks.*')) aria-current="page" @endif
                       @click="sidebarOpen = false">
                        <x-icon name="palette" class="icon icon-18" />
                        <span>Galeri Karya</span>
                    </a>
                    <a class="{{ request()->routeIs('admin.exhibitions.*') ? 'is-active' : '' }}"
                       href="{{ route('admin.exhibitions.index') }}"
                       @if (request()->routeIs('admin.exhibitions.*')) aria-current="page" @endif
                       @click="sidebarOpen = false">
                        <x-icon name="calendar" class="icon icon-18" />
                        <span>Agenda Pameran</span>
                    </a>
                    <a class="{{ request()->routeIs('admin.news.*') ? 'is-active' : '' }}"
                       href="{{ route('admin.news.index') }}"
                       @if (request()->routeIs('admin.news.*')) aria-current="page" @endif
                       @click="sidebarOpen = false">
                        <x-icon name="news" class="icon icon-18" />
                        <span>Berita</span>
                    </a>
                    <a class="{{ request()->routeIs('admin.announcements.*') ? 'is-active' : '' }}"
                       href="{{ route('admin.announcements.index') }}"
                       @if (request()->routeIs('admin.announcements.*')) aria-current="page" @endif
                       @click="sidebarOpen = false">
                        <x-icon name="megaphone" class="icon icon-18" />
                        <span>Pengumuman</span>
                    </a>
                </nav>
            </div>

            <p class="admin-sidebar-note">Kelola konten dinamis portal ISBN. Perubahan yang diterbitkan langsung tampil di situs publik.</p>
        </aside>

        <div class="admin-content-wrap">
            <header class="admin-topbar-header">
                <div class="admin-topbar-left">
                    <button type="button"
                            class="icon-btn admin-drawer-toggle"
                            @click="sidebarOpen = true"
                            aria-controls="admin-sidebar-nav"
                            :aria-expanded="sidebarOpen.toString()"
                            aria-label="Buka menu panel admin">
                        <x-icon name="menu" class="icon icon-20" />
                    </button>
                    <span class="admin-topbar-label">Panel Admin ISBN</span>
                </div>

                <div class="admin-topbar-actions">
                    <a class="btn btn-outline btn-sm" href="{{ route('home') }}" target="_blank" rel="noopener">
                        <x-icon name="external-link" class="icon icon-16" />
                        <span>Lihat Situs Publik</span>
                    </a>

                    <div class="admin-user-info">
                        <span class="admin-user-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                        <span class="admin-user-meta">
                            <strong>{{ auth()->user()->name ?? 'Administrator' }}</strong>
                            <small>{{ auth()->user()->email ?? '' }}</small>
                        </span>
                    </div>

                    <form method="POST" action="{{ route('admin.logout') }}" class="admin-logout-form">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm">
                            <x-icon name="logout" class="icon icon-16" />
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </header>

            <main id="konten" class="admin-main-content">
                <x-admin.flash />
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
