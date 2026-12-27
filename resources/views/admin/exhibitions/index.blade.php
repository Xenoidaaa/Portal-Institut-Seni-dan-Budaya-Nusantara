@extends('layouts.admin')

@section('title', 'Agenda Pameran')

@section('content')
    @php
        $hasFilters = $search !== '' || $activeStatus !== null;
    @endphp

    <div class="admin-page-head">
        <div>
            <span class="eyebrow-plain">Manajemen Konten</span>
            <h1>Agenda Pameran</h1>
            <p class="body-md">Kelola jadwal pameran, status kegiatan, dan relasi karya yang dipamerkan.</p>
        </div>
        <div class="admin-quick-actions">
            <a class="btn btn-primary btn-sm" href="{{ route('admin.exhibitions.create') }}">
                <x-icon name="plus" class="icon icon-16" />
                <span>Tambah Pameran</span>
            </a>
        </div>
    </div>

    <form class="admin-card admin-filter-card" method="GET" action="{{ route('admin.exhibitions.index') }}" role="search">
        <div class="admin-filter-grid admin-filter-grid--two">
            <div class="admin-field">
                <label class="form-label" for="q">Cari judul atau lokasi</label>
                <input id="q"
                       name="q"
                       type="search"
                       class="input-field"
                       value="{{ $search }}"
                       placeholder="Contoh: Gema Nusantara atau Galeri Utama"
                       maxlength="100"
                       autocomplete="off">
            </div>

            <div class="admin-field">
                <label class="form-label" for="status">Status Pameran</label>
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
                    <a class="btn btn-outline btn-sm" href="{{ route('admin.exhibitions.index') }}">Reset</a>
                @endif
            </div>
        </div>
    </form>

    <p class="filter-summary admin-result-summary" aria-live="polite">
        Menampilkan {{ $exhibitions->total() }} pameran
        @if ($hasFilters)
            <span>sesuai filter aktif</span>
        @endif
    </p>

    @if ($exhibitions->isEmpty())
        <div class="empty-state">
            <x-icon name="calendar" class="icon icon-32" />
            <h2>{{ $hasFilters ? 'Pameran tidak ditemukan' : 'Belum ada pameran' }}</h2>
            <p>
                {{ $hasFilters
                    ? 'Coba ubah kata kunci atau filter status untuk menemukan agenda pameran lainnya.'
                    : 'Mulai susun kalender kuratorial dengan menambahkan agenda pameran pertama.' }}
            </p>
            @if ($hasFilters)
                <a class="btn btn-outline btn-sm" href="{{ route('admin.exhibitions.index') }}">Reset Filter</a>
            @else
                <a class="btn btn-primary btn-sm" href="{{ route('admin.exhibitions.create') }}">Tambah Pameran</a>
            @endif
        </div>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Pameran</th>
                        <th scope="col">Jadwal</th>
                        <th scope="col">Status</th>
                        <th scope="col">Karya</th>
                        <th scope="col">Unggulan</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($exhibitions as $exhibition)
                        <tr>
                            <td>
                                <div class="admin-table-title-cell">
                                    @if ($exhibition->poster_path)
                                        <img class="table-thumb"
                                             src="{{ \App\Support\Media::url($exhibition->poster_path) }}"
                                             alt="Poster {{ $exhibition->title }}"
                                             loading="lazy">
                                    @endif
                                    <span>
                                        <span class="table-title">{{ $exhibition->title }}</span>
                                        <small class="admin-table-subtitle">{{ $exhibition->location }}</small>
                                    </span>
                                </div>
                            </td>
                            <td class="text-muted">{{ \App\Support\Formats::dateRange($exhibition->start_date, $exhibition->end_date) }}</td>
                            <td><x-status-badge :status="$exhibition->status" small /></td>
                            <td>
                                <span class="badge badge-neutral badge-sm">{{ $exhibition->artworks_count }} karya</span>
                            </td>
                            <td>
                                @if ($exhibition->is_featured)
                                    <span class="badge badge-year badge-sm">Unggulan</span>
                                @else
                                    <span class="text-muted">Tidak</span>
                                @endif
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a class="icon-btn" href="{{ route('admin.exhibitions.edit', $exhibition) }}" aria-label="Ubah {{ $exhibition->title }}" title="Ubah">
                                        <x-icon name="edit" class="icon icon-16" />
                                    </a>
                                    <x-admin.delete-button
                                        :action="route('admin.exhibitions.destroy', $exhibition)"
                                        :title="'Hapus pameran '.$exhibition->title.'?'"
                                        :description="'Pameran akan dihapus permanen. Karya yang terkait tidak ikut terhapus dan hanya dilepas dari pameran ini.'"
                                        :trigger-label="'Hapus '.$exhibition->title"
                                        label="Hapus" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $exhibitions->links('components.pagination') }}
    @endif
@endsection
