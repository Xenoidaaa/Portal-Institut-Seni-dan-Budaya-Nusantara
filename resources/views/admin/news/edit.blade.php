@extends('layouts.admin')

@section('title', 'Ubah Berita')

@section('content')
    <div class="admin-page-head">
        <div>
            <span class="eyebrow-plain">Berita</span>
            <h1>Ubah Berita</h1>
            <p class="body-md">Perbarui konten berita &ldquo;{{ $news->title }}&rdquo;.</p>
        </div>
        <div class="admin-quick-actions">
            <a class="btn btn-outline btn-sm" href="{{ route('admin.news.index') }}">
                <x-icon name="arrow-left" class="icon icon-16" />
                <span>Kembali</span>
            </a>
            @if ($news->status === 'published')
                <a class="btn btn-outline btn-sm" href="{{ route('news.show', $news->slug) }}" target="_blank" rel="noopener">
                    <x-icon name="external-link" class="icon icon-16" />
                    <span>Lihat di Situs</span>
                </a>
            @endif
        </div>
    </div>

    @include('admin.news._form', ['news' => $news])
@endsection
