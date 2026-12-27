@extends('layouts.app')

@section('title', 'Galeri Karya — ' . ($siteSettings['institution_name'] ?? 'Institut Seni dan Budaya Nusantara') . ' (ISBN)')
@section('meta_description', 'Galeri Karya Institut Seni dan Budaya Nusantara: jelajahi koleksi karya mahasiswa dan dosen dengan filter kategori dan tahun.')

@php
    $filterUrl = function (?string $category = null) use ($search, $activeYear) {
        return route('artworks.index', array_filter([
            'q' => $search !== '' ? $search : null,
            'category' => $category,
            'year' => $activeYear,
        ], fn ($value) => $value !== null && $value !== ''));
    };

    $hasFilters = $search !== '' || $activeCategory !== null || $activeYear !== null;
@endphp

@section('content')
    <section class="page-header">
        <div class="container page-header-inner">
            <span class="eyebrow">Arsip Kuratorial</span>
            <h1 class="page-title">Galeri Karya</h1>
            <p class="lead">Jelajahi koleksi karya terkurasi mahasiswa dan dosen lintas disiplin seni rupa, patung, kriya, fotografi, instalasi, hingga multimedia.</p>
        </div>
    </section>

    <section class="filter-bar" aria-label="Pencarian dan filter karya">
        <div class="container filter-stack">
            <form class="filter-form" method="GET" action="{{ route('artworks.index') }}" role="search">
                @if ($activeCategory)
                    <input type="hidden" name="category" value="{{ $activeCategory }}">
                @endif

                <div class="filter-row">
                    <div class="search-box">
                        <label for="artwork-search" class="sr-only">Cari judul karya atau nama seniman</label>
                        <x-icon name="search" class="icon icon-20" />
                        <input id="artwork-search"
                               name="q"
                               class="input-field"
                               type="search"
                               value="{{ $search }}"
                               placeholder="Cari judul karya atau nama seniman..."
                               autocomplete="off">
                    </div>
                    <div>
                        <label for="year-filter" class="sr-only">Filter Tahun</label>
                        <select id="year-filter" name="year" class="select-field">
                            <option value="">Semua Tahun</option>
                            @foreach ($years as $year)
                                <option value="{{ $year }}" @selected((string) $activeYear === (string) $year)>{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary btn-sm">Terapkan Filter</button>
                    @if ($hasFilters)
                        <a class="btn btn-outline btn-sm" href="{{ route('artworks.index') }}">Reset Filter</a>
                    @endif
                </div>
            </form>

            <div class="filter-summary">
                <div class="filter-pills" role="group" aria-label="Filter Kategori Karya">
                    <a class="pill {{ $activeCategory === null ? 'is-active' : '' }}"
                       href="{{ $filterUrl(null) }}"
                       @if ($activeCategory === null) aria-current="true" @endif>Semua</a>
                    @foreach ($categories as $value => $label)
                        <a class="pill {{ $activeCategory === $value ? 'is-active' : '' }}"
                           href="{{ $filterUrl($value) }}"
                           @if ($activeCategory === $value) aria-current="true" @endif>{{ $label }}</a>
                    @endforeach
                </div>
                <span aria-live="polite">Menampilkan {{ $artworks->total() }} karya</span>
            </div>
        </div>
    </section>

    <section class="section section--plain" aria-label="Daftar karya seni">
        <div class="container">
            <div class="artwork-grid">
                @forelse ($artworks as $artwork)
                    <x-artwork-card :artwork="$artwork" />
                @empty
                    <div class="empty-state">
                        <x-icon name="image" class="icon icon-32" />
                        <h2>Karya tidak ditemukan</h2>
                        <p>Coba ubah kata kunci, kategori, atau tahun untuk menemukan karya lain di koleksi galeri.</p>
                        <a class="btn btn-outline btn-sm" href="{{ route('artworks.index') }}">Reset Filter</a>
                    </div>
                @endforelse
            </div>

            {{ $artworks->links('components.pagination') }}
        </div>
    </section>
@endsection
