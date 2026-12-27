@extends('layouts.app')

@section('title', 'Berita — ' . ($siteSettings['institution_name'] ?? 'Institut Seni dan Budaya Nusantara') . ' (ISBN)')
@section('meta_description', 'Catatan kegiatan akademik, prestasi sivitas akademika, agenda kuratorial, dan kabar terbaru dari Institut Seni dan Budaya Nusantara.')

@section('content')
    <section class="page-header">
        <div class="container page-header-inner">
            <span class="eyebrow">Kabar Kampus</span>
            <h1 class="page-title">Berita</h1>
            <p class="lead">Catatan kegiatan akademik, prestasi sivitas akademika, agenda kuratorial, dan kabar terbaru dari Institut Seni dan Budaya Nusantara.</p>
        </div>
    </section>

    <section class="section section--plain">
        <div class="container">
            <div class="news-grid">
                @forelse ($newsItems as $news)
                    <article class="news-tile">
                        <a class="news-tile-media" href="{{ route('news.show', $news) }}" tabindex="-1" aria-hidden="true">
                            @if ($news->thumbnail_path)
                                <img src="{{ \App\Support\Media::url($news->thumbnail_path) }}"
                                     alt="{{ $news->title }}"
                                     loading="lazy">
                            @endif
                        </a>
                        <div class="news-tile-body">
                            <div class="card-meta">
                                @if ($news->category)
                                    <span class="badge badge-neutral badge-sm">{{ $news->category }}</span>
                                @endif
                                <span class="news-date tabular">{{ \App\Support\Formats::date($news->published_at) }}</span>
                            </div>
                            <h2 class="news-title">
                                <a href="{{ route('news.show', $news) }}">{{ $news->title }}</a>
                            </h2>
                            @if ($news->excerpt)
                                <p class="news-excerpt">{{ $news->excerpt }}</p>
                            @endif
                            <a class="btn-link" href="{{ route('news.show', $news) }}">
                                <span>Baca Selengkapnya</span>
                                <x-icon name="arrow-right" class="icon icon-16" />
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="empty-state">
                        <x-icon name="image" class="icon icon-32" />
                        <h2>Belum ada berita</h2>
                        <p>Kabar terbaru dari kampus akan segera dipublikasikan.</p>
                    </div>
                @endforelse
            </div>

            {{ $newsItems->links('components.pagination') }}
        </div>
    </section>
@endsection
