@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan — ' . ($siteSettings['institution_name'] ?? 'Institut Seni dan Budaya Nusantara') . ' (ISBN)')

@section('content')
    <section class="page-header">
        <div class="container page-header-inner">
            <span class="eyebrow">Halaman Tidak Ditemukan</span>
            <h1 class="page-title">404 — Karya atau Halaman Tidak Ditemukan</h1>
            <p class="lead">Halaman yang Anda cari mungkin telah dipindahkan atau tidak tersedia. Telusuri kembali koleksi dan agenda pameran kami.</p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="{{ route('home') }}">
                    Kembali ke Beranda
                    <x-icon name="arrow-right" class="icon icon-18" />
                </a>
                <a class="btn btn-secondary" href="{{ route('artworks.index') }}">Jelajahi Galeri Karya</a>
            </div>
        </div>
    </section>
@endsection
