@extends('layouts.app')

@section('title', $news->title . ' — Berita ' . ($siteSettings['institution_short_name'] ?? 'ISBN'))
@section('meta_description', \Illuminate\Support\Str::limit($news->excerpt ?: $news->content, 150))

@php
    $paragraphs = \App\Support\Formats::paragraphs($news->content);
@endphp

@section('content')
    <div class="container article-page">
        <article class="article-wrap">
            <nav aria-label="Breadcrumb" class="breadcrumbs">
                <a href="{{ route('home') }}">Beranda</a>
                <span class="sep" aria-hidden="true"><x-icon name="chevron-right" class="icon icon-14" /></span>
                <a href="{{ route('news.index') }}">Berita</a>
                <span class="sep" aria-hidden="true"><x-icon name="chevron-right" class="icon icon-14" /></span>
                <span aria-current="page">{{ $news->title }}</span>
            </nav>

            <header class="article-header">
                <div class="article-meta">
                    @if ($news->category)
                        <span class="badge badge-neutral badge-sm">{{ $news->category }}</span>
                    @endif
                    <span class="tabular">{{ \App\Support\Formats::date($news->published_at) }}</span>
                </div>
                <h1 class="article-title">{{ $news->title }}</h1>
                @if ($news->excerpt)
                    <p class="article-lead">{{ $news->excerpt }}</p>
                @endif
            </header>

            @if ($news->thumbnail_path)
                <img class="article-image"
                     src="{{ \App\Support\Media::url($news->thumbnail_path) }}"
                     alt="{{ $news->title }}">
            @endif

            <div class="article-body">
                @foreach ($paragraphs as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            <div class="article-back">
                <a class="btn btn-outline" href="{{ route('news.index') }}">
                    <x-icon name="arrow-left" class="icon icon-18" />
                    <span>Kembali ke Daftar Berita</span>
                </a>
            </div>
        </article>
    </div>
@endsection
