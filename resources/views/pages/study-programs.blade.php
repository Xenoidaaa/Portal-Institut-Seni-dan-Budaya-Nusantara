@extends('layouts.app')

@section('title', 'Program Studi — ' . ($siteSettings['institution_name'] ?? 'Institut Seni dan Budaya Nusantara') . ' (ISBN)')
@section('meta_description', 'Program studi sarjana Institut Seni dan Budaya Nusantara yang memadukan praktik studio intensif dengan kajian teori seni dan riset budaya.')

@section('content')
    <section class="page-header">
        <div class="container page-header-inner">
            <span class="eyebrow">Fakultas &amp; Jurusan</span>
            <h1 class="page-title">Program Studi</h1>
            <p class="lead">Program studi sarjana terakreditasi yang memadukan praktik studio intensif dengan kajian teori seni dan riset budaya.</p>
        </div>
    </section>

    <section class="section section--plain">
        <div class="container">
            <div class="grid-2">
                @forelse ($studyPrograms as $program)
                    <article class="program-card program-card--detail" id="{{ \Illuminate\Support\Str::slug($program->name) }}">
                        @if ($program->image_path)
                            <div class="facility-media">
                                <img src="{{ \App\Support\Media::url($program->image_path) }}"
                                     alt="{{ $program->name }}"
                                     loading="lazy">
                            </div>
                        @endif
                        <div class="program-summary">
                            <header class="program-card-header">
                                <span class="program-label">{{ $program->degree }} · {{ $program->accreditation }}</span>
                                <h2 class="program-title">{{ $program->name }}</h2>
                            </header>
                            <p class="program-desc">{{ $program->description }}</p>
                        </div>
                        <dl class="program-facts">
                            <div>
                                <dt>Jenjang</dt>
                                <dd>{{ $program->degree }}</dd>
                            </div>
                            <div>
                                <dt>Akreditasi</dt>
                                <dd>{{ $program->accreditation }}</dd>
                            </div>
                        </dl>
                        <footer class="program-footer">
                            <span>Terakreditasi {{ $program->accreditation }}</span>
                            <a class="btn-link" href="{{ route('artworks.index') }}">
                                Lihat Karya
                                <x-icon name="arrow-right" class="icon icon-16" />
                            </a>
                        </footer>
                    </article>
                @empty
                    <div class="empty-state">
                        <x-icon name="image" class="icon icon-32" />
                        <h2>Belum ada program studi</h2>
                        <p>Daftar program studi akan segera ditampilkan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section section--deep" aria-label="Ajakan menjelajahi galeri">
        <div class="container">
            <div class="cta-panel">
                <div>
                    <h2>Lihat Karya Mahasiswa dan Dosen</h2>
                    <p>Koleksi Galeri Karya ISBN memuat karya lintas disiplin dari seluruh program studi.</p>
                </div>
                <a class="btn btn-primary" href="{{ route('artworks.index') }}">
                    Jelajahi Galeri
                    <x-icon name="arrow-right" class="icon icon-18" />
                </a>
            </div>
        </div>
    </section>
@endsection
