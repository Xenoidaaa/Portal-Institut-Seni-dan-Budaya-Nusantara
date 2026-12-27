@extends('layouts.app')

@section('title', 'Beranda — ' . ($siteSettings['institution_name'] ?? 'Institut Seni dan Budaya Nusantara') . ' (' . ($siteSettings['institution_short_name'] ?? 'ISBN') . ')')

@php
    $missionTitles = [
        1 => 'Pendidikan Penciptaan & Pengkajian',
        2 => 'Pelestarian & Revitalisasi Warisan Budaya',
        3 => 'Ekosistem Pameran & Kolaborasi Global',
    ];

    $missionItems = [];
    for ($i = 1; $i <= 6; $i++) {
        $key = 'mission_' . $i;
        if (! empty($siteSettings[$key])) {
            $missionItems[] = [
                'title' => $missionTitles[$i] ?? 'Misi ' . $i,
                'text' => $siteSettings[$key],
            ];
        }
    }

    $spotlightClasses = ['span-7', 'span-5', 'span-4', 'span-4', 'span-4', 'span-12 artwork-card--wide'];
@endphp

@section('content')
    <section class="hero" id="beranda" aria-labelledby="hero-title">
        <div class="container hero-grid">
            <div class="hero-copy">
                <p class="eyebrow">{{ $siteSettings['institution_name'] ?? 'Institut Seni dan Budaya Nusantara' }}</p>
                <h1 class="display-title" id="hero-title">{{ $siteSettings['hero_title'] ?? '' }}</h1>
                <p class="lead">{{ $siteSettings['hero_description'] ?? '' }}</p>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="{{ route('artworks.index') }}">
                        <span>Jelajahi Galeri</span>
                        <x-icon name="arrow-right" class="icon icon-18" />
                    </a>
                    <a class="btn btn-secondary" href="{{ route('exhibitions.index') }}">Agenda Pameran</a>
                </div>
            </div>
            <figure class="hero-figure">
                <img src="{{ \App\Support\Media::url($siteSettings['hero_image'] ?? 'images/hero-exhibition.jpg') }}"
                     alt="Pameran seni kontemporer di {{ $siteSettings['institution_short_name'] ?? 'ISBN' }}"
                     fetchpriority="high">
                <figcaption>
                    <div>
                        <span class="caption-label">Sorotan Pameran · Ruang Utama</span>
                        @if ($heroExhibition)
                            <a class="caption-title" href="{{ route('exhibitions.show', $heroExhibition) }}">{{ $heroExhibition->title }}</a>
                        @else
                            <span class="caption-title">{{ $siteSettings['institution_name'] ?? 'Institut Seni dan Budaya Nusantara' }}</span>
                        @endif
                    </div>
                    @if ($heroExhibition)
                        <x-status-badge :status="$heroExhibition->status" :small="true" />
                    @endif
                </figcaption>
            </figure>
        </div>
    </section>

    <section class="section" id="profil" aria-label="Sambutan Rektor dan Visi Misi">
        <div class="container profile-stack">
            <x-rector-card :settings="$siteSettings" />

            <div class="vision-grid">
                <div class="vision-left">
                    <span class="eyebrow-plain">Visi &amp; Misi Institusi</span>
                    <h2 class="section-title">Arah Pendidikan Seni Berbasis Riset Budaya</h2>
                    <div class="vision-card">
                        <span class="vision-label">Visi Institusi</span>
                        <p>{{ $siteSettings['vision'] ?? '' }}</p>
                    </div>
                </div>
                <div class="mission-list">
                    @foreach ($missionItems as $mission)
                        <article class="mission-item">
                            <span class="mission-num" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <div>
                                <h3>{{ $mission['title'] }}</h3>
                                <p>{{ $mission['text'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="program-studi" aria-labelledby="program-title">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow-plain">Fakultas &amp; Jurusan</span>
                    <h2 class="section-title" id="program-title">Program Studi</h2>
                </div>
                <p class="section-lead">Program studi sarjana terakreditasi yang memadukan praktik studio intensif dengan kajian teori seni.</p>
            </div>
            <div class="grid-3">
                @forelse ($studyPrograms as $program)
                    <article class="program-card">
                        <header class="program-card-header">
                            <span class="program-label">{{ $program->degree }} · {{ $program->accreditation }}</span>
                            <h3 class="program-title">{{ $program->name }}</h3>
                        </header>
                        <p class="program-desc">{{ $program->description }}</p>
                        <footer class="program-footer">
                            <span>Terakreditasi {{ $program->accreditation }}</span>
                            <a class="btn-link" href="{{ route('study-programs.index') }}#{{ \Illuminate\Support\Str::slug($program->name) }}" aria-label="Lihat detail program studi {{ $program->name }}">
                                <x-icon name="arrow-right" class="icon icon-18" />
                            </a>
                        </footer>
                    </article>
                @empty
                    <div class="empty-state">
                        <x-icon name="image" class="icon icon-32" />
                        <h2>Belum ada program studi</h2>
                        <p>Daftar program studi akan segera ditampilkan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section section--deep" aria-labelledby="galeri-sorotan-title">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow-plain">Koleksi Pilihan</span>
                    <h2 class="section-title" id="galeri-sorotan-title">Sorotan Galeri Karya</h2>
                </div>
                <a class="btn-link" href="{{ route('artworks.index') }}">
                    <span>Lihat Semua Karya</span>
                    <x-icon name="arrow-right" class="icon icon-18" />
                </a>
            </div>
            <div class="featured-grid">
                @forelse ($featuredArtworks as $artwork)
                    <x-artwork-card
                        :artwork="$artwork"
                        :class="$spotlightClasses[$loop->index] ?? 'span-4'"
                        :subtitle="$loop->index === 5 ? $artwork->medium : null"
                    />
                @empty
                    <div class="empty-state">
                        <x-icon name="image" class="icon icon-32" />
                        <h2>Belum ada karya unggulan</h2>
                        <p>Koleksi karya pilihan galeri akan segera ditampilkan di sini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="pameran-terdekat-title">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow-plain">Kalender Kuratorial</span>
                    <h2 class="section-title" id="pameran-terdekat-title">Agenda Pameran Terdekat</h2>
                </div>
                <a class="btn-link" href="{{ route('exhibitions.index') }}">
                    <span>Lihat Semua Pameran</span>
                    <x-icon name="arrow-right" class="icon icon-18" />
                </a>
            </div>
            <div class="expo-grid expo-grid--home">
                @forelse ($homeExhibitions as $exhibition)
                    <x-exhibition-card :exhibition="$exhibition" />
                @empty
                    <div class="empty-state">
                        <x-icon name="calendar" class="icon icon-32" />
                        <h2>Belum ada agenda pameran</h2>
                        <p>Jadwal pameran terdekat akan segera diumumkan melalui halaman ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section section--deep" id="fasilitas" aria-labelledby="fasilitas-title">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow-plain">Infrastruktur Penciptaan</span>
                    <h2 class="section-title" id="fasilitas-title">Fasilitas Kampus</h2>
                </div>
                <a class="btn-link" href="{{ route('facilities.index') }}">
                    <span>Lihat Semua Fasilitas</span>
                    <x-icon name="arrow-right" class="icon icon-18" />
                </a>
            </div>
            <div class="grid-3">
                @forelse ($facilities as $facility)
                    <x-facility-card :facility="$facility" />
                @empty
                    <div class="empty-state">
                        <x-icon name="pin" class="icon icon-32" />
                        <h2>Belum ada data fasilitas</h2>
                        <p>Informasi fasilitas kampus akan segera tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section section--plain" id="berita" aria-label="Berita dan Pengumuman">
        <div class="container news-layout">
            <div class="news-column">
                <div>
                    <span class="eyebrow-plain">Kabar Kampus</span>
                    <h2 class="section-title">Berita Terbaru</h2>
                </div>
                <div class="news-stack">
                    @forelse ($latestNews as $news)
                        <a class="news-card {{ $loop->iteration === 2 ? 'news-card--reverse' : '' }}" href="{{ route('news.show', $news) }}">
                            <div class="news-card-media">
                                @if ($news->thumbnail_path)
                                    <img src="{{ \App\Support\Media::url($news->thumbnail_path) }}"
                                         alt="{{ $news->title }}"
                                         loading="lazy">
                                @endif
                            </div>
                            <div class="news-card-body">
                                <span class="news-date tabular">{{ \App\Support\Formats::date($news->published_at) }}</span>
                                <h3 class="news-title">{{ $news->title }}</h3>
                                @if ($news->excerpt)
                                    <p class="news-excerpt">{{ $news->excerpt }}</p>
                                @endif
                            </div>
                        </a>
                    @empty
                        <div class="empty-state">
                            <x-icon name="image" class="icon icon-32" />
                            <h2>Belum ada berita</h2>
                            <p>Kabar terbaru dari kampus akan segera dipublikasikan.</p>
                        </div>
                    @endforelse
                </div>
                <a class="btn-link" href="{{ route('news.index') }}">
                    <span>Lihat Semua Berita</span>
                    <x-icon name="arrow-right" class="icon icon-18" />
                </a>
            </div>

            <div class="news-column">
                <div>
                    <span class="eyebrow-plain">Informasi Akademik</span>
                    <h2 class="section-title">Pengumuman</h2>
                </div>
                <div class="announcement-panel">
                    @forelse ($announcements as $announcement)
                        <a class="announcement-item" href="{{ route('announcements.show', $announcement) }}">
                            <div class="announcement-top">
                                <span class="badge {{ \App\Support\Formats::announcementBadge($announcement->category) }} badge-sm">{{ $announcement->category }}</span>
                                <span class="news-date tabular">{{ \App\Support\Formats::date($announcement->published_at, true) }}</span>
                            </div>
                            <h3 class="announcement-title">{{ $announcement->title }}</h3>
                        </a>
                    @empty
                        <div class="empty-state">
                            <x-icon name="calendar" class="icon icon-32" />
                            <h2>Belum ada pengumuman</h2>
                            <p>Pengumuman resmi kampus akan segera ditampilkan.</p>
                        </div>
                    @endforelse
                </div>
                <a class="btn-link" href="{{ route('announcements.index') }}">
                    <span>Lihat Semua Pengumuman</span>
                    <x-icon name="arrow-right" class="icon icon-18" />
                </a>
            </div>
        </div>
    </section>
@endsection
