@extends('layouts.app')

@section('title', 'Profil Kampus — ' . ($siteSettings['institution_name'] ?? 'Institut Seni dan Budaya Nusantara') . ' (ISBN)')
@section('meta_description', 'Profil Institut Seni dan Budaya Nusantara (ISBN): sambutan rektor, visi dan misi, serta jati diri kampus seni berbasis riset budaya.')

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
@endphp

@section('content')
    <section class="page-header">
        <div class="container page-header-inner">
            <span class="eyebrow">Tentang Institut</span>
            <h1 class="page-title">Profil Kampus</h1>
            <p class="lead">Institut Seni dan Budaya Nusantara (ISBN) adalah ruang pendidikan tinggi seni yang menautkan penguasaan tradisi, riset budaya, dan ekspresi kontemporer.</p>
        </div>
    </section>

    <section class="section" aria-label="Sambutan Rektor">
        <div class="container">
            <x-rector-card :settings="$siteSettings" />
        </div>
    </section>

    <section class="section section--deep" aria-labelledby="jati-diri-title">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow-plain">Jati Diri &amp; Sejarah Singkat</span>
                    <h2 class="section-title" id="jati-diri-title">Laboratorium Hidup Seni dan Budaya Nusantara</h2>
                </div>
            </div>
            <div class="two-col">
                <div class="prose">
                    <p>Institut Seni dan Budaya Nusantara berdiri sebagai pusat pendidikan tinggi seni yang berakar pada kekayaan budaya kepulauan. Sejak awal, ISBN dirancang bukan hanya sebagai tempat belajar teknik artistik, melainkan sebagai ekosistem tempat tradisi, riset, dan eksperimen kontemporer saling menguji.</p>
                    <p>Pembelajaran di ISBN berlangsung melalui studio intensif, bengkel kriya, panggung pertunjukan, dan laboratorium media yang terbuka bagi kolaborasi lintas disiplin. Mahasiswa diajak membaca konteks sosial-budaya di sekitarnya, mendokumentasikan pengetahuan lokal, lalu menerjemahkannya ke dalam bahasa rupa, gerak, bunyi, dan media yang relevan dengan masa kini.</p>
                    <p>Melalui Galeri Kampus, Teater Pertunjukan, dan program residensi, ISBN menjaga sirkulasi karya dan gagasan antara kampus dan publik. Setiap pameran, pertunjukan, dan simposium menjadi kesempatan bagi sivitas akademika untuk berdialog dengan masyarakat luas.</p>
                </div>
                <div class="stat-grid">
                    <article class="stat-card">
                        <p class="stat-value">{{ $studyProgramCount }}</p>
                        <p class="stat-label">Program Studi Sarjana</p>
                    </article>
                    <article class="stat-card">
                        <p class="stat-value">{{ $artworkCount }}</p>
                        <p class="stat-label">Karya Terkurasi di Galeri</p>
                    </article>
                    <article class="stat-card">
                        <p class="stat-value">28.000</p>
                        <p class="stat-label">Koleksi Perpustakaan Seni</p>
                    </article>
                    <article class="stat-card">
                        <p class="stat-value">450</p>
                        <p class="stat-label">Kursi Teater Pertunjukan</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="section" aria-label="Visi dan Misi">
        <div class="container">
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

    <section class="section section--deep" aria-labelledby="nilai-title">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow-plain">Nilai &amp; Prinsip</span>
                    <h2 class="section-title" id="nilai-title">Etos Kuratorial dan Akademik</h2>
                </div>
                <p class="section-lead">Tiga prinsip yang menuntun proses belajar, penciptaan, dan penyajian karya di ISBN.</p>
            </div>
            <div class="grid-3">
                <article class="content-card">
                    <h3>Riset Berbasis Tradisi</h3>
                    <p>Penciptaan karya berangkat dari riset lapangan, arsip, dan dialog dengan komunitas budaya Nusantara.</p>
                    <ul class="check-list">
                        <li><x-icon name="check" class="icon icon-16" /><span>Dokumentasi pengetahuan lokal dan teknik tradisi.</span></li>
                        <li><x-icon name="check" class="icon icon-16" /><span>Interpretasi ulang yang kontekstual dan kritis.</span></li>
                    </ul>
                </article>
                <article class="content-card">
                    <h3>Kolaborasi Lintas Disiplin</h3>
                    <p>Studio, panggung, dan bengkel dirancang sebagai ruang bertemu antara seni rupa, kriya, desain, tari, musik, dan media.</p>
                    <ul class="check-list">
                        <li><x-icon name="check" class="icon icon-16" /><span>Proyek bersama antarprogram studi.</span></li>
                        <li><x-icon name="check" class="icon icon-16" /><span>Kemitraan dengan perupa, kurator, dan komunitas.</span></li>
                    </ul>
                </article>
                <article class="content-card">
                    <h3>Akses Publik &amp; Inklusi</h3>
                    <p>Galeri, pertunjukan, arsip, dan program publik ISBN terbuka bagi siapa pun yang ingin belajar dan menikmati seni.</p>
                    <ul class="check-list">
                        <li><x-icon name="check" class="icon icon-16" /><span>Pameran dan program publik yang terbuka.</span></li>
                        <li><x-icon name="check" class="icon icon-16" /><span>Arsip seni yang dapat diakses untuk riset.</span></li>
                    </ul>
                </article>
            </div>
        </div>
    </section>

    <section class="section section--plain">
        <div class="container">
            <div class="cta-panel">
                <div>
                    <h2>Mengenal ISBN Lebih Dekat</h2>
                    <p>Jelajahi program studi, fasilitas kampus, dan karya sivitas akademika yang dipamerkan di galeri kami.</p>
                </div>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="{{ route('study-programs.index') }}">
                        Program Studi
                        <x-icon name="arrow-right" class="icon icon-18" />
                    </a>
                    <a class="btn btn-outline" href="{{ route('artworks.index') }}">Galeri Karya</a>
                </div>
            </div>
        </div>
    </section>
@endsection
