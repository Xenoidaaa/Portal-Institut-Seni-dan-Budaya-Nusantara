@extends('layouts.admin')

@section('title', 'Berita')

@section('content')
    @php
        $hasFilters = $search !== '' || $activeStatus !== null;
    @endphp

    <div class="admin-page-head">
        <div>
            <span class="eyebrow-plain">Manajemen Konten</span>
            <h1>Berita</h1>
            <p class="body-md">Kelola kabar kampus, prestasi, dan agenda editorial portal ISBN.</p>
        </div>
        <div class="admin-quick-actions">
            <a class="btn btn-primary btn-sm" href="{{ route('admin.news.create') }}">
                <x-icon name="plus" class="icon icon-16" />
                <span>Tambah Berita</span>
            </a>
        </div>
    </div>

    <form class="admin-card admin-filter-card" method="GET" action="{{ route('admin.news.index') }}" role="search">
        <div class="admin-filter-grid admin-filter-grid--two">
            <div class="admin-field">
                <label class="form-label" for="q">Cari judul atau kategori</label>
                <input id="q"
                       name="q"
                       type="search"
                       class="input-field"
                       value="{{ $search }}"
                       placeholder="Contoh: Simposium atau Prestasi"
                       maxlength="100"
                       autocomplete="off">
            </div>

            <div class="admin-field">
                <label class="form-label" for="status">Status Publikasi</label>
                <select id="status" name="status" class="select-field">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected($activeStatus === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="admin-filter-actions">
                <button type="submit" class="btn btn-primary btn-sm">
                    <x-icon name="filter" class="icon icon-16" />
                    <span>Terapkan Filter</span>
                </button>
                @if ($hasFilters)
                    <a class="btn btn-outline btn-sm" href="{{ route('admin.news.index') }}">Reset</a>
                @endif
            </div>
        </div>
    </form>

    <p class="filter-summary admin-result-summary" aria-live="polite">
        Menampilkan {{ $newsItems->total() }} berita
        @if ($hasFilters)
            <span>sesuai filter aktif</span>
        @endif
    </p>

    @if ($newsItems->isEmpty())
        <div class="empty-state">
            <x-icon name="news" class="icon icon-32" />
            <h2>{{ $hasFilters ? 'Berita tidak ditemukan' : 'Belum ada berita' }}</h2>
            <p>
                {{ $hasFilters
                    ? 'Coba ubah kata kunci atau filter status untuk menemukan berita lainnya.'
                    : 'Mulai publikasikan kabar terbaru kampus dengan menambahkan berita pertama.' }}
            </p>
            @if ($hasFilters)
                <a class="btn btn-outline btn-sm" href="{{ route('admin.news.index') }}">Reset Filter</a>
            @else
                <a class="btn btn-primary btn-sm" href="{{ route('admin.news.create') }}">Tambah Berita</a>
            @endif
        </div>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Berita</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Tanggal Terbit</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($newsItems as $news)
                        <tr>
                            <td>
                                <div class="admin-table-title-cell">
                                    @if ($news->thumbnail_path)
                                        <img class="table-thumb"
                                             src="{{ \App\Support\Media::url($news->thumbnail_path) }}"
                                             alt="Miniatur {{ $news->title }}"
                                             loading="lazy">
                                    @endif
                                    <span class="table-title">{{ $news->title }}</span>
                                </div>
                            </td>
                            <td class="text-muted">{{ $news->category ?? '-' }}</td>
                            <td class="text-muted">{{ \App\Support\Formats::date($news->published_at) }}</td>
                            <td>
                                <span class="badge badge-sm {{ $news->status === 'published' ? 'badge-active' : 'badge-neutral' }}">
                                    {{ $news->status === 'published' ? 'Terbit' : 'Draf' }}
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a class="icon-btn" href="{{ route('admin.news.edit', $news) }}" aria-label="Ubah {{ $news->title }}" title="Ubah">
                                        <x-icon name="edit" class="icon icon-16" />
                                    </a>
                                    <x-admin.delete-button
                                        :action="route('admin.news.destroy', $news)"
                                        :title="'Hapus berita '.$news->title.'?'"
                                        description="Berita akan dihapus permanen dari portal dan tidak dapat dikembalikan."
                                        :trigger-label="'Hapus '.$news->title"
                                        label="Hapus" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $newsItems->links('components.pagination') }}
    @endif
@endsection
