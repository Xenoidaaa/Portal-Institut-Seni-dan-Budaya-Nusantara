@extends('layouts.app')

@section('title', $announcement->title . ' — Pengumuman ' . ($siteSettings['institution_short_name'] ?? 'ISBN'))
@section('meta_description', \Illuminate\Support\Str::limit($announcement->content, 150))

@php
    $paragraphs = \App\Support\Formats::paragraphs($announcement->content);
@endphp

@section('content')
    <div class="container article-page">
        <article class="article-wrap">
            <nav aria-label="Breadcrumb" class="breadcrumbs">
                <a href="{{ route('home') }}">Beranda</a>
                <span class="sep" aria-hidden="true"><x-icon name="chevron-right" class="icon icon-14" /></span>
                <a href="{{ route('announcements.index') }}">Pengumuman</a>
                <span class="sep" aria-hidden="true"><x-icon name="chevron-right" class="icon icon-14" /></span>
                <span aria-current="page">{{ $announcement->title }}</span>
            </nav>

            <header class="article-header">
                <div class="article-meta">
                    <span class="badge {{ \App\Support\Formats::announcementBadge($announcement->category) }} badge-sm">{{ $announcement->category }}</span>
                    <span class="tabular">{{ \App\Support\Formats::date($announcement->published_at) }}</span>
                </div>
                <h1 class="article-title">{{ $announcement->title }}</h1>
            </header>

            <div class="article-body">
                @foreach ($paragraphs as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            <div class="article-back">
                <a class="btn btn-outline" href="{{ route('announcements.index') }}">
                    <x-icon name="arrow-left" class="icon icon-18" />
                    <span>Kembali ke Daftar Pengumuman</span>
                </a>
            </div>
        </article>
    </div>
@endsection
