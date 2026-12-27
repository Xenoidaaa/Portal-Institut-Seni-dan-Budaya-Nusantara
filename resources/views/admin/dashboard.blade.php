@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="admin-page-head">
        <div>
            <span class="eyebrow-plain">Ringkasan Portal</span>
            <h1>Dashboard Kuratorial</h1>
            <p class="body-md">Pantau koleksi karya, agenda pameran, berita, dan pengumuman yang dikelola di Portal ISBN.</p>
        </div>
        <div class="admin-quick-actions">
            <a class="btn btn-primary btn-sm" href="{{ route('admin.artworks.create') }}">
                <x-icon name="plus" class="icon icon-16" />
                <span>Tambah Karya</span>
            </a>
            <a class="btn btn-outline btn-sm" href="{{ route('admin.exhibitions.create') }}">
                <x-icon name="plus" class="icon icon-16" />
                <span>Tambah Pameran</span>
            </a>
            <a class="btn btn-outline btn-sm" href="{{ route('admin.news.create') }}">
                <x-icon name="plus" class="icon icon-16" />
                <span>Tambah Berita</span>
            </a>
        </div>
    </div>

    <section class="stat-grid mb-32" aria-label="Statistik konten portal">
        <article class="stat-card">
            <div class="admin-stat-top">
                <span class="stat-label">Total Karya</span>
                <x-icon name="palette" class="icon icon-20 text-secondary" />
            </div>
            <p class="stat-value">{{ $artworksCount }}</p>
            <p class="stat-label">Karya di Galeri Karya</p>
        </article>

        <article class="stat-card">
            <div class="admin-stat-top">
                <span class="stat-label">Total Pameran</span>
                <x-icon name="calendar" class="icon icon-20 text-secondary" />
            </div>
            <p class="stat-value">{{ $exhibitionsCount }}</p>
            <p class="stat-label">{{ $ongoingExhibitionsCount }} sedang berlangsung</p>
        </article>

        <article class="stat-card">
            <div class="admin-stat-top">
                <span class="stat-label">Total Berita</span>
                <x-icon name="news" class="icon icon-20 text-secondary" />
            </div>
            <p class="stat-value">{{ $newsCount }}</p>
            <p class="stat-label">Berita kampus tercatat</p>
        </article>

        <article class="stat-card">
            <div class="admin-stat-top">
                <span class="stat-label">Total Pengumuman</span>
                <x-icon name="megaphone" class="icon icon-20 text-secondary" />
            </div>
            <p class="stat-value">{{ $announcementsCount }}</p>
            <p class="stat-label">Pengumuman resmi kampus</p>
        </article>
    </section>

    <div class="admin-dashboard-grid">
        <section class="admin-card" aria-labelledby="karya-terbaru-title">
            <div class="admin-card-head">
                <div>
                    <span class="eyebrow-plain">Galeri Karya</span>
                    <h2 id="karya-terbaru-title">Karya Terbaru</h2>
                </div>
                <a class="btn-link" href="{{ route('admin.artworks.index') }}">
                    <span>Kelola Karya</span>
                    <x-icon name="arrow-right" class="icon icon-16" />
                </a>
            </div>

            @if ($latestArtworks->isEmpty())
                <div class="empty-state admin-empty">
                    <x-icon name="image" class="icon icon-32" />
                    <h3>Belum ada karya</h3>
                    <p>Tambahkan karya pertama untuk mengisi Galeri Karya portal.</p>
                    <a class="btn btn-primary btn-sm" href="{{ route('admin.artworks.create') }}">Tambah Karya</a>
                </div>
            @else
                <div class="table-wrap">
                    <table class="data-table admin-table-compact">
                        <thead>
                            <tr>
                                <th scope="col">Karya</th>
                                <th scope="col">Seniman</th>
                                <th scope="col">Kategori</th>
                                <th scope="col">Status</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($latestArtworks as $artwork)
                                <tr>
                                    <td>
                                        <div class="admin-table-title-cell">
                                            <img class="table-thumb"
                                                 src="{{ \App\Support\Media::url($artwork->image_path) }}"
                                                 alt="Miniatur {{ $artwork->title }}"
                                                 loading="lazy">
                                            <span class="table-title">{{ $artwork->title }}</span>
                                        </div>
                                    </td>
                                    <td class="text-muted">{{ $artwork->artist_name }}</td>
                                    <td class="text-muted">{{ $artwork->category?->label() ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-sm {{ $artwork->status === 'published' ? 'badge-active' : 'badge-neutral' }}">
                                            {{ $artwork->status === 'published' ? 'Terbit' : 'Draf' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <a class="icon-btn" href="{{ route('admin.artworks.edit', $artwork) }}" aria-label="Ubah {{ $artwork->title }}" title="Ubah">
                                                <x-icon name="edit" class="icon icon-16" />
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section class="admin-card" aria-labelledby="pameran-terbaru-title">
            <div class="admin-card-head">
                <div>
                    <span class="eyebrow-plain">Agenda Pameran</span>
                    <h2 id="pameran-terbaru-title">Pameran Terbaru</h2>
                </div>
                <a class="btn-link" href="{{ route('admin.exhibitions.index') }}">
                    <span>Kelola Pameran</span>
                    <x-icon name="arrow-right" class="icon icon-16" />
                </a>
            </div>

            @if ($latestExhibitions->isEmpty())
                <div class="empty-state admin-empty">
                    <x-icon name="calendar" class="icon icon-32" />
                    <h3>Belum ada pameran</h3>
                    <p>Tambahkan agenda pameran agar tampil di kalender kuratorial.</p>
                    <a class="btn btn-primary btn-sm" href="{{ route('admin.exhibitions.create') }}">Tambah Pameran</a>
                </div>
            @else
                <div class="table-wrap">
                    <table class="data-table admin-table-compact">
                        <thead>
                            <tr>
                                <th scope="col">Pameran</th>
                                <th scope="col">Jadwal</th>
                                <th scope="col">Status</th>
                                <th scope="col">Karya</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($latestExhibitions as $exhibition)
                                <tr>
                                    <td>
                                        <div class="admin-table-title-cell">
                                            @if ($exhibition->poster_path)
                                                <img class="table-thumb"
                                                     src="{{ \App\Support\Media::url($exhibition->poster_path) }}"
                                                     alt="Poster {{ $exhibition->title }}"
                                                     loading="lazy">
                                            @endif
                                            <span class="table-title">{{ $exhibition->title }}</span>
                                        </div>
                                    </td>
                                    <td class="text-muted">{{ \App\Support\Formats::dateRange($exhibition->start_date, $exhibition->end_date) }}</td>
                                    <td><x-status-badge :status="$exhibition->status" small /></td>
                                    <td class="text-muted">{{ $exhibition->artworks_count }}</td>
                                    <td>
                                        <div class="table-actions">
                                            <a class="icon-btn" href="{{ route('admin.exhibitions.edit', $exhibition) }}" aria-label="Ubah {{ $exhibition->title }}" title="Ubah">
                                                <x-icon name="edit" class="icon icon-16" />
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
@endsection
