@extends('layouts.app')

@section('title', 'Agenda Pameran — ' . ($siteSettings['institution_name'] ?? 'Institut Seni dan Budaya Nusantara') . ' (ISBN)')
@section('meta_description', 'Agenda pameran Institut Seni dan Budaya Nusantara: jadwal pameran seni rupa, pertunjukan, dan simposium dengan filter status.')

@php
    $statusUrl = function (?string $status = null) use ($search) {
        return route('exhibitions.index', array_filter([
            'q' => $search !== '' ? $search : null,
            'status' => $status,
        ], fn ($value) => $value !== null && $value !== ''));
    };

    $hasFilters = $search !== '' || $activeStatus !== null;
@endphp

@section('content')
    <section class="page-header">
        <div class="container page-header-inner">
            <span class="eyebrow">Kalender Kuratorial</span>
            <h1 class="page-title">Agenda Pameran</h1>
            <p class="lead">Jadwal pameran seni rupa, pertunjukan, dan simposium terbuka di lingkungan Galeri Utama serta Paviliun Kriya ISBN.</p>
        </div>
    </section>

    <section class="filter-bar" aria-label="Pencarian dan filter pameran">
        <div class="container filter-stack">
            <div class="filter-row--split">
                <div class="filter-pills" role="group" aria-label="Filter Status Pameran">
                    <a class="pill {{ $activeStatus === null ? 'is-active' : '' }}"
                       href="{{ $statusUrl(null) }}"
                       @if ($activeStatus === null) aria-current="true" @endif>Semua</a>
                    @foreach ($statuses as $value => $label)
                        <a class="pill {{ $activeStatus === $value ? 'is-active' : '' }}"
                           href="{{ $statusUrl($value) }}"
                           @if ($activeStatus === $value) aria-current="true" @endif>{{ $label }}</a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('exhibitions.index') }}" role="search" style="width: 100%; max-width: 340px;">
                    @if ($activeStatus)
                        <input type="hidden" name="status" value="{{ $activeStatus }}">
                    @endif
                    <div class="search-box">
                        <label for="expo-search" class="sr-only">Cari judul pameran, lokasi, atau kurator</label>
                        <x-icon name="search" class="icon icon-20" />
                        <input id="expo-search"
                               name="q"
                               class="input-field"
                               type="search"
                               value="{{ $search }}"
                               placeholder="Cari pameran atau kurator..."
                               autocomplete="off">
                    </div>
                    <div class="filter-actions" style="margin-top: 10px;">
                        <button type="submit" class="btn btn-primary btn-sm">Cari Pameran</button>
                        @if ($hasFilters)
                            <a class="btn btn-outline btn-sm" href="{{ route('exhibitions.index') }}">Reset Filter</a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="filter-summary">
                <span aria-live="polite">Menampilkan {{ $exhibitions->total() }} pameran</span>
            </div>
        </div>
    </section>

    <section class="section section--plain" aria-label="Daftar pameran">
        <div class="container">
            <div class="expo-grid">
                @forelse ($exhibitions as $exhibition)
                    <x-exhibition-card :exhibition="$exhibition" />
                @empty
                    <div class="empty-state">
                        <x-icon name="calendar" class="icon icon-32" />
                        <h2>Pameran tidak ditemukan</h2>
                        <p>Coba ubah filter status atau kata kunci pencarian untuk melihat agenda pameran lainnya.</p>
                        <a class="btn btn-outline btn-sm" href="{{ route('exhibitions.index') }}">Reset Filter</a>
                    </div>
                @endforelse
            </div>

            {{ $exhibitions->links('components.pagination') }}
        </div>
    </section>
@endsection
