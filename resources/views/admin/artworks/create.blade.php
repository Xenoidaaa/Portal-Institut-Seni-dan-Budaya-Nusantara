@extends('layouts.admin')

@section('title', 'Tambah Karya')

@section('content')
    <div class="admin-page-head">
        <div>
            <span class="eyebrow-plain">Galeri Karya</span>
            <h1>Tambah Karya</h1>
            <p class="body-md">Isi metadata kuratorial karya baru untuk ditampilkan di Galeri Karya.</p>
        </div>
        <div class="admin-quick-actions">
            <a class="btn btn-outline btn-sm" href="{{ route('admin.artworks.index') }}">
                <x-icon name="arrow-left" class="icon icon-16" />
                <span>Kembali</span>
            </a>
        </div>
    </div>

    @include('admin.artworks._form', ['artwork' => $artwork])
@endsection
