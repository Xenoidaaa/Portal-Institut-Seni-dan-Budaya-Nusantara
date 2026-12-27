@extends('layouts.admin')

@section('title', 'Pengumuman')

@section('content')
    @php
        $hasFilters = $search !== '' || $activeStatus !== null;
    @endphp

    <div class="admin-page-head">
        <div>
            <span class="eyebrow-plain">Manajemen Konten</span>
            <h1>Pengumuman</h1>
            <p class="body-md">Kelola informasi resmi akademik, kuratorial, dan layanan kampus.</p>
        </div>
        <div class="admin-quick-actions">
            <a class="btn btn-primary btn-sm" href="{{ route('admin.announcements.create') }}">
                <x-icon name="plus" class="icon icon-16" />
                <span>Tambah Pengumuman</span>
            </a>
        </div>
    </div>

    <form class="admin-card admin-filter-card" method="GET" action="{{ route('admin.announcements.index') }}" role="search">
        <div class="admin-filter-grid admin-filter-grid--two">
            <div class="admin-field">
                <label class="form-label" for="q">Cari judul atau kategori</label>
                <input id="q"
                       name="q"
                       type="search"
                       class="input-field"
                       value="{{ $search }}"
                       placeholder="Contoh: Portofolio atau Akademik"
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
                    <a class="btn btn-outline btn-sm" href="{{ route('admin.announcements.index') }}">Reset</a>
                @endif
            </div>
        </div>
    </form>

    <p class="filter-summary admin-result-summary" aria-live="polite">
        Menampilkan {{ $announcements->total() }} pengumuman
        @if ($hasFilters)
            <span>sesuai filter aktif</span>
        @endif
    </p>

    @if ($announcements->isEmpty())
        <div class="empty-state">
            <x-icon name="megaphone" class="icon icon-32" />
            <h2>{{ $hasFilters ? 'Pengumuman tidak ditemukan' : 'Belum ada pengumuman' }}</h2>
            <p>
                {{ $hasFilters
                    ? 'Coba ubah kata kunci atau filter status untuk menemukan pengumuman lainnya.'
                    : 'Mulai sampaikan informasi resmi kampus dengan menambahkan pengumuman pertama.' }}
            </p>
            @if ($hasFilters)
                <a class="btn btn-outline btn-sm" href="{{ route('admin.announcements.index') }}">Reset Filter</a>
            @else
                <a class="btn btn-primary btn-sm" href="{{ route('admin.announcements.create') }}">Tambah Pengumuman</a>
            @endif
        </div>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Judul Pengumuman</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Tanggal Terbit</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($announcements as $announcement)
                        <tr>
                            <td>
                                <span class="table-title">{{ $announcement->title }}</span>
                            </td>
                            <td>
                                <span class="badge badge-sm {{ \App\Support\Formats::announcementBadge($announcement->category) }}">{{ $announcement->category }}</span>
                            </td>
                            <td class="text-muted">{{ \App\Support\Formats::date($announcement->published_at) }}</td>
                            <td>
                                <span class="badge badge-sm {{ $announcement->status === 'published' ? 'badge-active' : 'badge-neutral' }}">
                                    {{ $announcement->status === 'published' ? 'Terbit' : 'Draf' }}
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a class="icon-btn" href="{{ route('admin.announcements.edit', $announcement) }}" aria-label="Ubah {{ $announcement->title }}" title="Ubah">
                                        <x-icon name="edit" class="icon icon-16" />
                                    </a>
                                    <x-admin.delete-button
                                        :action="route('admin.announcements.destroy', $announcement)"
                                        :title="'Hapus pengumuman '.$announcement->title.'?'"
                                        description="Pengumuman akan dihapus permanen dari portal dan tidak dapat dikembalikan."
                                        :trigger-label="'Hapus '.$announcement->title"
                                        label="Hapus" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $announcements->links('components.pagination') }}
    @endif
@endsection
