@extends('layouts.app')

@section('title', $artwork->title . ' — Galeri Karya ' . ($siteSettings['institution_short_name'] ?? 'ISBN'))
@section('meta_description', \Illuminate\Support\Str::limit($artwork->description, 150))

@php
    $imageUrl = \App\Support\Media::url($artwork->image_path);
    $paragraphs = \App\Support\Formats::paragraphs($artwork->description);
    $firstParagraph = $paragraphs[0] ?? '';
    $remainingParagraphs = array_slice($paragraphs, 1);
@endphp

@section('content')
    <div class="container detail-page" x-data="{ lightbox: false }" @keydown.escape.window="lightbox = false">
        <div class="detail-stack">
            <div>
                <nav aria-label="Breadcrumb" class="breadcrumbs">
                    <a href="{{ route('home') }}">Beranda</a>
                    <span class="sep" aria-hidden="true"><x-icon name="chevron-right" class="icon icon-14" /></span>
                    <a href="{{ route('artworks.index') }}">Galeri Karya</a>
                    <span class="sep" aria-hidden="true"><x-icon name="chevron-right" class="icon icon-14" /></span>
                    <span aria-current="page">{{ $artwork->title }}</span>
                </nav>

                <div class="detail-layout">
                    <div class="viewer">
                        <img src="{{ $imageUrl }}"
                             alt="{{ $artwork->title }} oleh {{ $artwork->artist_name }}">
                        <div class="viewer-bar">
                            <span>Dokumentasi Resolusi Tinggi · Koleksi Tetap ISBN</span>
                            <button type="button"
                                    class="btn btn-outline btn-sm"
                                    @click="lightbox = true"
                                    aria-label="Perbesar karya {{ $artwork->title }}">
                                <x-icon name="zoom-in" class="icon icon-18 text-primary" />
                                <span>Perbesar Karya</span>
                            </button>
                        </div>
                    </div>

                    <div class="detail-info">
                        <div class="detail-head">
                            <div class="detail-head-top">
                                <x-category-badge :category="$artwork->category" />
                                <span class="detail-code">#ISBN-{{ $artwork->year }}-{{ str_pad((string) $artwork->id, 3, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <h1 class="detail-title">{{ $artwork->title }}</h1>
                            <p class="detail-byline">
                                Karya <strong>{{ $artwork->artist_name }}</strong> ·
                                <span class="text-secondary tabular">{{ $artwork->year }}</span>
                            </p>
                        </div>

                        <dl class="meta-grid">
                            <div class="meta-item">
                                <dt>Seniman</dt>
                                <dd>{{ $artwork->artist_name }}</dd>
                            </div>
                            <div class="meta-item">
                                <dt>Kategori</dt>
                                <dd>{{ $artwork->category?->label() ?? '-' }}</dd>
                            </div>
                            <div class="meta-item">
                                <dt>Media / Bahan</dt>
                                <dd>{{ $artwork->medium ?: '—' }}</dd>
                            </div>
                            <div class="meta-item">
                                <dt>Dimensi</dt>
                                <dd class="tabular">{{ $artwork->dimensions ?: '—' }}</dd>
                            </div>
                            <div class="meta-item">
                                <dt>Tahun Pembuatan</dt>
                                <dd class="tabular">{{ $artwork->year }}</dd>
                            </div>
                            <div class="meta-item">
                                <dt>Pameran Terkait</dt>
                                <dd>
                                    @if ($artwork->exhibition)
                                        <a href="{{ route('exhibitions.show', $artwork->exhibition) }}">
                                            <span>{{ $artwork->exhibition->title }}</span>
                                            <x-icon name="arrow-right" class="icon icon-14" />
                                        </a>
                                    @else
                                        <span class="text-muted">Tidak terkait pameran</span>
                                    @endif
                                </dd>
                            </div>
                        </dl>

                        <div class="curatorial-note">
                            <h2>Catatan Kuratorial</h2>
                            @if ($firstParagraph !== '')
                                <p class="curatorial-quote">{{ $firstParagraph }}</p>
                            @endif
                            @foreach ($remainingParagraphs as $paragraph)
                                <p class="body-md">{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <section class="related-section" aria-labelledby="karya-terkait-title">
                <div class="related-head">
                    <div>
                        <span class="eyebrow-plain">Eksplorasi Koleksi</span>
                        <h2 class="section-title" id="karya-terkait-title" style="font-size: clamp(1.5rem, 2.6vw, 1.75rem);">Karya Terkait Lainnya</h2>
                    </div>
                    <a class="btn-link" href="{{ route('artworks.index') }}">
                        <span>Lihat Semua Karya</span>
                        <x-icon name="arrow-right" class="icon icon-16" />
                    </a>
                </div>
                @if ($relatedArtworks->isNotEmpty())
                    <div class="artwork-grid">
                        @foreach ($relatedArtworks as $related)
                            <x-artwork-card :artwork="$related" />
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <x-icon name="image" class="icon icon-32" />
                        <h2>Belum ada karya lain</h2>
                        <p>Jelajahi seluruh koleksi galeri untuk menemukan karya lainnya.</p>
                    </div>
                @endif
            </section>
        </div>

        <div class="lightbox"
             x-show="lightbox"
             x-cloak
             x-transition.opacity
             role="dialog"
             aria-modal="true"
             aria-label="Tampilan penuh karya {{ $artwork->title }}"
             @click.self="lightbox = false">
            <button type="button"
                    class="btn btn-outline btn-icon lightbox-close"
                    @click="lightbox = false"
                    aria-label="Tutup tampilan penuh">
                <x-icon name="close" class="icon icon-22" />
            </button>
            <div class="lightbox-inner">
                <img src="{{ $imageUrl }}" alt="Tampilan penuh {{ $artwork->title }} oleh {{ $artwork->artist_name }}">
                <p class="lightbox-caption">{{ $artwork->title }} — {{ $artwork->artist_name }}, {{ $artwork->year }}</p>
            </div>
        </div>
    </div>
@endsection
