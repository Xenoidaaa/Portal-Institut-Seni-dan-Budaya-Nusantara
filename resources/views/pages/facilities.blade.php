@extends('layouts.app')

@section('title', 'Fasilitas Kampus — ' . ($siteSettings['institution_name'] ?? 'Institut Seni dan Budaya Nusantara') . ' (ISBN)')
@section('meta_description', 'Fasilitas kampus Institut Seni dan Budaya Nusantara: galeri, studio lukis, teater pertunjukan, studio rekaman, bengkel kriya, dan perpustakaan seni.')

@section('content')
    <section class="page-header">
        <div class="container page-header-inner">
            <span class="eyebrow">Infrastruktur Penciptaan</span>
            <h1 class="page-title">Fasilitas Kampus</h1>
            <p class="lead">Ruang pamer, studio, bengkel kriya, teater, dan perpustakaan seni yang menopang proses belajar dan penciptaan sivitas akademika ISBN.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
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

    <section class="section section--plain">
        <div class="container">
            <div class="cta-panel">
                <div>
                    <h2>Kunjungi Galeri dan Ruang Publik ISBN</h2>
                    <p>Galeri Kampus buka {{ $siteSettings['gallery_hours'] ?? 'Selasa–Minggu pukul 09.00–17.00 WIB' }}. Temukan jadwal pameran dan program publik terbaru.</p>
                </div>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="{{ route('exhibitions.index') }}">
                        Agenda Pameran
                        <x-icon name="arrow-right" class="icon icon-18" />
                    </a>
                    <a class="btn btn-outline" href="mailto:{{ $siteSettings['email'] ?? 'halo@isbn.ac.id' }}">Hubungi Kami</a>
                </div>
            </div>
        </div>
    </section>
@endsection
