@extends('layouts.admin')

@section('title', 'Tambah Berita')

@section('content')
    <div class="admin-page-head">
        <div>
            <span class="eyebrow-plain">Berita</span>
            <h1>Tambah Berita</h1>
            <p class="body-md">Tulis kabar terbaru kampus untuk ditampilkan di halaman Berita.</p>
        </div>
        <div class="admin-quick-actions">
            <a class="btn btn-outline btn-sm" href="{{ route('admin.news.index') }}">
                <x-icon name="arrow-left" class="icon icon-16" />
                <span>Kembali</span>
            </a>
        </div>
    </div>

    @include('admin.news._form', ['news' => $news])
@endsection
