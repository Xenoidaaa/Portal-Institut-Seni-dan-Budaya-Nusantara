@extends('layouts.app')

@section('title', $exhibition->title . ' — Agenda Pameran ' . ($siteSettings['institution_short_name'] ?? 'ISBN'))
@section('meta_description', \Illuminate\Support\Str::limit($exhibition->description, 150))

@php
    $paragraphs = \App\Support\Formats::paragraphs($exhibition->description);
@endphp

@section('content')
    <section class="expo-hero">
        <div class="container">
            <nav aria-label="Breadcrumb" class="breadcrumbs">
                <a href="{{ route('home') }}">Beranda</a>
                <span class="sep" aria-hidden="true"><x-icon name="chevron-right" class="icon icon-14" /></span>
                <a href="{{ route('exhibitions.index') }}">Agenda Pameran</a>
                <span class="sep" aria-hidden="true"><x-icon name="chevron-right" class="icon icon-14" /></span>
                <span aria-current="page">{{ $exhibition->title }}</span>
            </nav>

            <div class="expo-hero-grid">
                <div class="expo-poster-large">
                    @if ($exhibition->poster_path)
                        <img src="{{ \App\Support\Media::url($exhibition->poster_path) }}"
                             alt="Poster {{ $exhibition->title }}">
                    @endif
                </div>
                <div class="expo-hero-body">
                    <div class="expo-badges">
                        <x-status-badge :status="$exhibition->status" />
                        <span class="expo-date">
                            <x-icon name="calendar" class="icon icon-16" />
                            <span>{{ \App\Support\Formats::dateRange($exhibition->start_date, $exhibition->end_date) }}</span>
                        </span>
                    </div>
                    <h1 class="page-title" style="font-size: clamp(2rem, 4vw, 3.25rem);">{{ $exhibition->title }}</h1>

                    <dl class="info-dl">
                        <div>
                            <dt>Jadwal</dt>
                            <dd class="tabular">{{ \App\Support\Formats::dateRange($exhibition->start_date, $exhibition->end_date) }}</dd>
                        </div>
                        <div>
                            <dt>Jam Kunjungan</dt>
                            <dd class="tabular">{{ $exhibition->opening_hours ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt>Lokasi</dt>
                            <dd>{{ $exhibition->location }}</dd>
                        </div>
                        <div>
                            <dt>Kurator</dt>
                            <dd>{{ $exhibition->curator ?: '—' }}</dd>
                        </div>
                    </dl>

                    @if ($exhibition->ticket_info)
                        <p class="ticket-line">
                            <x-icon name="ticket" class="icon icon-18" />
                            <span>Tiket Masuk: {{ $exhibition->ticket_info }}</span>
                        </p>
                    @endif

                    @if (! empty($paragraphs[0]))
                        <p class="lead">{{ $paragraphs[0] }}</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="karya-pameran-title">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow-plain">Koleksi Terpilih · {{ $artworks->count() }} Karya</span>
                    <h2 class="section-title" id="karya-pameran-title">Karya yang Dipamerkan</h2>
                </div>
                <a class="btn-link" href="{{ route('artworks.index') }}">
                    <span>Lihat Semua di Galeri</span>
                    <x-icon name="arrow-right" class="icon icon-16" />
                </a>
            </div>
            <div class="artwork-grid">
                @forelse ($artworks as $artwork)
                    <x-artwork-card :artwork="$artwork" />
                @empty
                    <div class="empty-state">
                        <x-icon name="image" class="icon icon-32" />
                        <h2>Belum ada karya dipamerkan</h2>
                        <p>Daftar karya untuk pameran ini akan segera dilengkapi oleh kurator.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section section--deep section--plain" aria-labelledby="tentang-pameran-title">
        <div class="container">
            <span class="eyebrow-plain">Catatan Kuratorial</span>
            <h2 class="section-title" id="tentang-pameran-title">Tentang Pameran</h2>
            <div class="prose mt-24">
                @foreach ($paragraphs as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
            <div class="mt-24">
                <a class="btn btn-outline" href="{{ route('exhibitions.index') }}">
                    <x-icon name="arrow-left" class="icon icon-18" />
                    <span>Kembali ke Agenda Pameran</span>
                </a>
            </div>
        </div>
    </section>
@endsection
