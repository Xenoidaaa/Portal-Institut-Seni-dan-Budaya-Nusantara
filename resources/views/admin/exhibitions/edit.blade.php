@extends('layouts.admin')

@section('title', 'Ubah Pameran')

@section('content')
    <div class="admin-page-head">
        <div>
            <span class="eyebrow-plain">Agenda Pameran</span>
            <h1>Ubah Pameran</h1>
            <p class="body-md">Perbarui informasi agenda pameran &ldquo;{{ $exhibition->title }}&rdquo;.</p>
        </div>
        <div class="admin-quick-actions">
            <a class="btn btn-outline btn-sm" href="{{ route('admin.exhibitions.index') }}">
                <x-icon name="arrow-left" class="icon icon-16" />
                <span>Kembali</span>
            </a>
            @if ($exhibition->slug)
                <a class="btn btn-outline btn-sm" href="{{ route('exhibitions.show', $exhibition->slug) }}" target="_blank" rel="noopener">
                    <x-icon name="external-link" class="icon icon-16" />
                    <span>Lihat di Situs</span>
                </a>
            @endif
        </div>
    </div>

    @include('admin.exhibitions._form', ['exhibition' => $exhibition])
@endsection
