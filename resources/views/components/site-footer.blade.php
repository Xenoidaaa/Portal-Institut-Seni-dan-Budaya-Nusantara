<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <span class="footer-title">{{ $siteSettings['institution_name'] ?? 'Institut Seni dan Budaya Nusantara' }}</span>
            <p class="footer-text">{{ $siteSettings['address'] ?? '' }}</p>
            <p class="footer-text tabular">
                Telepon: {{ $siteSettings['phone'] ?? '-' }} · Surel: {{ $siteSettings['email'] ?? '-' }}
            </p>
        </div>
        <div>
            <h2 class="footer-heading">Jam Kunjungan Galeri</h2>
            <p class="footer-text">{{ $siteSettings['gallery_hours'] ?? '' }}</p>
            <p class="footer-text">{{ $siteSettings['gallery_closed'] ?? '' }}</p>
        </div>
        <div>
            <h2 class="footer-heading">Tautan Cepat</h2>
            <nav class="footer-links" aria-label="Tautan Cepat Footer">
                <a href="{{ route('artworks.index') }}">Galeri Karya</a>
                <a href="{{ route('exhibitions.index') }}">Agenda Pameran</a>
                <a href="{{ route('study-programs.index') }}">Program Studi</a>
                <a href="{{ route('facilities.index') }}">Fasilitas</a>
                <a href="{{ route('profile') }}">Profil Kampus</a>
                <a href="{{ route('news.index') }}">Berita</a>
                <a href="{{ route('announcements.index') }}">Pengumuman</a>
                <a href="{{ route('admin.login') }}">Panel Admin</a>
            </nav>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <p class="copyright">© {{ date('Y') }} {{ $siteSettings['institution_name'] ?? 'Institut Seni dan Budaya Nusantara' }}</p>
            <div class="social-links">
                @if (!empty($siteSettings['instagram_url']))
                    <a href="{{ $siteSettings['instagram_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram ISBN (membuka tab baru)">
                        <x-icon name="instagram" class="icon icon-18" />
                    </a>
                @endif
                @if (!empty($siteSettings['youtube_url']))
                    <a href="{{ $siteSettings['youtube_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube ISBN (membuka tab baru)">
                        <x-icon name="youtube" class="icon icon-18" />
                    </a>
                @endif
                @if (!empty($siteSettings['email']))
                    <a href="mailto:{{ $siteSettings['email'] }}" aria-label="Surel Resmi ISBN">
                        <x-icon name="mail" class="icon icon-18" />
                    </a>
                @endif
            </div>
        </div>
    </div>
</footer>
