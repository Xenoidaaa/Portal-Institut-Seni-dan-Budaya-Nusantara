@extends('layouts.admin')

@section('title', 'Tambah Pameran')

@section('content')
    <div class="admin-page-head">
        <div>
            <span class="eyebrow-plain">Agenda Pameran</span>
            <h1>Tambah Pameran</h1>
            <p class="body-md">Lengkapi informasi agenda pameran baru untuk kalender kuratorial portal.</p>
        </div>
        <div class="admin-quick-actions">
            <a class="btn btn-outline btn-sm" href="{{ route('admin.exhibitions.index') }}">
                <x-icon name="arrow-left" class="icon icon-16" />
                <span>Kembali</span>
            </a>
        </div>
    </div>

    @include('admin.exhibitions._form', ['exhibition' => $exhibition])
@endsection
