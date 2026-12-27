@extends('layouts.admin')

@section('title', 'Tambah Pengumuman')

@section('content')
    <div class="admin-page-head">
        <div>
            <span class="eyebrow-plain">Pengumuman</span>
            <h1>Tambah Pengumuman</h1>
            <p class="body-md">Sampaikan informasi resmi baru untuk sivitas akademika dan publik.</p>
        </div>
        <div class="admin-quick-actions">
            <a class="btn btn-outline btn-sm" href="{{ route('admin.announcements.index') }}">
                <x-icon name="arrow-left" class="icon icon-16" />
                <span>Kembali</span>
            </a>
        </div>
    </div>

    @include('admin.announcements._form', ['announcement' => $announcement])
@endsection
