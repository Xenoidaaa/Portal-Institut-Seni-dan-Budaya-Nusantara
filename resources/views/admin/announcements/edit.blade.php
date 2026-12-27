@extends('layouts.admin')

@section('title', 'Ubah Pengumuman')

@section('content')
    <div class="admin-page-head">
        <div>
            <span class="eyebrow-plain">Pengumuman</span>
            <h1>Ubah Pengumuman</h1>
            <p class="body-md">Perbarui informasi pengumuman &ldquo;{{ $announcement->title }}&rdquo;.</p>
        </div>
        <div class="admin-quick-actions">
            <a class="btn btn-outline btn-sm" href="{{ route('admin.announcements.index') }}">
                <x-icon name="arrow-left" class="icon icon-16" />
                <span>Kembali</span>
            </a>
            @if ($announcement->status === 'published')
                <a class="btn btn-outline btn-sm" href="{{ route('announcements.show', $announcement->slug) }}" target="_blank" rel="noopener">
                    <x-icon name="external-link" class="icon icon-16" />
                    <span>Lihat di Situs</span>
                </a>
            @endif
        </div>
    </div>

    @include('admin.announcements._form', ['announcement' => $announcement])
@endsection
