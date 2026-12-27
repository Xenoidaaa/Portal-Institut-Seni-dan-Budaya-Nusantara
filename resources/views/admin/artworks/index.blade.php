@extends('layouts.admin')

@section('title', 'Galeri Karya')

@section('content')
    @php
        $hasFilters = $search !== '' || $activeCategory !== null || $activeYear !== null;
    @endphp

    <div class="admin-page-head">
        <div>
            <span class="eyebrow-plain">Manajemen Konten</span>
            <h1>Galeri Karya</h1>
            <p class="body-md">Kelola koleksi karya seni yang tampil di halaman Galeri Karya portal publik.</p>
        </div>
        <div class="admin-quick-actions">
            <a class="btn btn-primary btn-sm" href="{{ route('admin.artworks.create') }}">
                <x-icon name="plus" class="icon icon-16" />
                <span>Tambah Karya</span>
            </a>
        </div>
    </div>

    <form class="admin-card admin-filter-card" method="GET" action="{{ route('admin.artworks.index') }}" role="search">
        <div class="admin-filter-grid">
            <div class="admin-field">
                <label class="form-label" for="q">Cari judul atau seniman</label>
                <input id="q"
                       name="q"
                       type="search"
                       class="input-field"
                       value="{{ $search }}"
                       placeholder="Contoh: Jejak Sunyi atau Raka"
                       maxlength="100"
                       autocomplete="off">
            </div>

            <div class="admin-field">
                <label class="form-label" for="category">Kategori</label>
                <select id="category" name="category" class="select-field">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $value => $label)
                        <option value="{{ $value }}" @selected($activeCategory === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="admin-field">
                <label class="form-label" for="year">Tahun</label>
                <select id="year" name="year" class="select-field">
                    <option value="">Semua Tahun</option>
                    @foreach ($years as $yearOption)
                        <option value="{{ $yearOption }}" @selected((string) $activeYear === (string) $yearOption)>{{ $yearOption }}</option>
                    @endforeach
                </select>
            </div>

            <div class="admin-filter-actions">
                <button type="submit" class="btn btn-primary btn-sm">
                    <x-icon name="filter" class="icon icon-16" />
                    <span>Terapkan Filter</span>
                </button>
                @if ($hasFilters)
                    <a class="btn btn-outline btn-sm" href="{{ route('admin.artworks.index') }}">Reset</a>
                @endif
            </div>
        </div>
    </form>

    <p class="filter-summary admin-result-summary" aria-live="polite">
        Menampilkan {{ $artworks->total() }} karya
        @if ($hasFilters)
            <span>sesuai filter aktif</span>
        @endif
    </p>

    @if ($artworks->isEmpty())
        <div class="empty-state">
            <x-icon name="image" class="icon icon-32" />
            <h2>{{ $hasFilters ? 'Karya tidak ditemukan' : 'Belum ada karya' }}</h2>
            <p>
                {{ $hasFilters
                    ? 'Coba ubah kata kunci, kategori, atau tahun untuk menemukan karya lain.'
                    : 'Mulai isi Galeri Karya dengan menambahkan karya pertama.' }}
            </p>
            @if ($hasFilters)
                <a class="btn btn-outline btn-sm" href="{{ route('admin.artworks.index') }}">Reset Filter</a>
            @else
                <a class="btn btn-primary btn-sm" href="{{ route('admin.artworks.create') }}">Tambah Karya</a>
            @endif
        </div>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Karya</th>
                        <th scope="col">Seniman</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Tahun</th>
                        <th scope="col">Pameran</th>
                        <th scope="col">Unggulan</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($artworks as $artwork)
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
                            <td class="text-muted">{{ $artwork->year }}</td>
                            <td class="text-muted">{{ $artwork->exhibition?->title ?? '-' }}</td>
                            <td>
                                @if ($artwork->is_featured)
                                    <span class="badge badge-year badge-sm">Unggulan</span>
                                @else
                                    <span class="text-muted">Tidak</span>
                                @endif
                            </td>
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
                                    <x-admin.delete-button
                                        :action="route('admin.artworks.destroy', $artwork)"
                                        :title="'Hapus karya '.$artwork->title.'?'"
                                        description="Data karya akan dihapus permanen dari galeri dan tidak dapat dikembalikan."
                                        :trigger-label="'Hapus '.$artwork->title"
                                        label="Hapus" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $artworks->links('components.pagination') }}
    @endif
@endsection
