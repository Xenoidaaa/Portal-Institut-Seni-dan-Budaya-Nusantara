@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => 'home'],
        ['label' => 'Profil', 'route' => 'profile', 'active' => 'profile'],
        ['label' => 'Program Studi', 'route' => 'study-programs.index', 'active' => 'study-programs.*'],
        ['label' => 'Fasilitas', 'route' => 'facilities.index', 'active' => 'facilities.*'],
        ['label' => 'Galeri Karya', 'route' => 'artworks.index', 'active' => 'artworks.*'],
        ['label' => 'Agenda Pameran', 'route' => 'exhibitions.index', 'active' => 'exhibitions.*'],
        ['label' => 'Berita', 'route' => 'news.index', 'active' => ['news.*', 'announcements.*']],
    ];

    $isActive = static function (string|array $patterns): bool {
        return request()->routeIs(...(array) $patterns);
    };
@endphp

<header class="site-header" x-data="{ menuOpen: false }" @keydown.escape.window="menuOpen = false">
    <div class="container header-inner">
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

        <nav class="main-nav" aria-label="Navigasi Utama">
            @foreach ($navItems as $item)
                @php $active = $isActive($item['active']); @endphp
                <a class="nav-link {{ $active ? 'is-active' : '' }}"
                   href="{{ route($item['route']) }}"
                   @if ($active) aria-current="page" @endif>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="header-actions">
            <a class="btn btn-outline btn-sm btn-admin" href="{{ route('admin.login') }}">
                <x-icon name="sun" class="icon icon-16 text-secondary" />
                <span>Login Admin</span>
            </a>
            <button class="menu-toggle"
                    type="button"
                    @click="menuOpen = !menuOpen"
                    aria-controls="mobile-drawer"
                    :aria-expanded="menuOpen.toString()"
                    :aria-label="menuOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
                    aria-label="Buka menu navigasi">
                <x-icon name="menu" class="icon icon-22" x-show="!menuOpen" />
                <x-icon name="close" class="icon icon-22" x-show="menuOpen" x-cloak />
            </button>
        </div>
    </div>

    <div class="mobile-drawer"
         id="mobile-drawer"
         x-show="menuOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-250"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2">
        <nav class="container mobile-nav" aria-label="Navigasi Seluler">
            <span class="mobile-nav-label" aria-hidden="true">Menu Utama</span>
            @foreach ($navItems as $item)
                @php $active = $isActive($item['active']); @endphp
                <a class="{{ $active ? 'is-active' : '' }}"
                   href="{{ route($item['route']) }}"
                   @if ($active) aria-current="page" @endif
                   @click="menuOpen = false">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a class="btn btn-outline btn-sm" href="{{ route('admin.login') }}">
                <x-icon name="sun" class="icon icon-16" />
                Login Admin
            </a>
        </nav>
    </div>
</header>
