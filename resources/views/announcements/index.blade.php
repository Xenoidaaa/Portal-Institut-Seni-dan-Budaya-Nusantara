@extends('layouts.app')

@section('title', 'Pengumuman — ' . ($siteSettings['institution_name'] ?? 'Institut Seni dan Budaya Nusantara') . ' (ISBN)')
@section('meta_description', 'Informasi resmi terkait penerimaan, jadwal akademik, program kuratorial, dan layanan kampus Institut Seni dan Budaya Nusantara.')

@section('content')
    <section class="page-header">
        <div class="container page-header-inner">
            <span class="eyebrow">Informasi Akademik</span>
            <h1 class="page-title">Pengumuman</h1>
            <p class="lead">Informasi resmi terkait penerimaan, jadwal akademik, program kuratorial, dan layanan kampus Institut Seni dan Budaya Nusantara.</p>
        </div>
    </section>

    <section class="section section--plain">
        <div class="container">
            <div class="announcement-panel">
                @forelse ($announcements as $announcement)
                    @php
                        $excerpt = \App\Support\Formats::paragraphs($announcement->content)[0] ?? '';
                    @endphp
                    <a class="announcement-item" href="{{ route('announcements.show', $announcement) }}">
                        <div class="announcement-top">
                            <span class="badge {{ \App\Support\Formats::announcementBadge($announcement->category) }} badge-sm">{{ $announcement->category }}</span>
                            <span class="news-date tabular">{{ \App\Support\Formats::date($announcement->published_at) }}</span>
                        </div>
                        <h2 class="announcement-title">{{ $announcement->title }}</h2>
                        <p class="news-excerpt">{{ \Illuminate\Support\Str::limit($excerpt, 150) }}</p>
                    </a>
                @empty
                    <div class="empty-state">
                        <x-icon name="calendar" class="icon icon-32" />
                        <h2>Belum ada pengumuman</h2>
                        <p>Pengumuman resmi kampus akan segera ditampilkan.</p>
                    </div>
                @endforelse
            </div>

            {{ $announcements->links('components.pagination') }}
        </div>
    </section>
@endsection
