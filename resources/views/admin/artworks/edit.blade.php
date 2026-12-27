@extends('layouts.admin')

@section('title', 'Ubah Karya')

@section('content')
    <div class="admin-page-head">
        <div>
            <span class="eyebrow-plain">Galeri Karya</span>
            <h1>Ubah Karya</h1>
            <p class="body-md">Perbarui metadata kuratorial untuk karya &ldquo;{{ $artwork->title }}&rdquo;.</p>
        </div>
        <div class="admin-quick-actions">
            <a class="btn btn-outline btn-sm" href="{{ route('admin.artworks.index') }}">
                <x-icon name="arrow-left" class="icon icon-16" />
                <span>Kembali</span>
            </a>
            @if ($artwork->status === 'published')
                <a class="btn btn-outline btn-sm" href="{{ route('artworks.show', $artwork->slug) }}" target="_blank" rel="noopener">
                    <x-icon name="external-link" class="icon icon-16" />
                    <span>Lihat di Situs</span>
                </a>
            @endif
        </div>
    </div>

    @include('admin.artworks._form', ['artwork' => $artwork])
@endsection
