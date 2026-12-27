@props(['exhibition'])

@php
    $isEnded = $exhibition->status === \App\Enums\ExhibitionStatus::Selesai;
    $artworkCount = $exhibition->artworks_count ?? 0;
@endphp

<a class="expo-card" href="{{ route('exhibitions.show', $exhibition) }}" data-status="{{ $exhibition->status->label() }}">
    <div class="expo-poster">
        @if ($exhibition->poster_path)
            <img src="{{ \App\Support\Media::url($exhibition->poster_path) }}"
                 alt="Poster {{ $exhibition->title }}"
                 loading="lazy">
        @endif
    </div>
    <div class="expo-body">
        <div class="expo-top">
            <div class="expo-meta-row">
                <x-status-badge :status="$exhibition->status" :small="true" />
                <span class="expo-date">
                    <x-icon name="calendar" class="icon icon-16" />
                    <span>{{ \App\Support\Formats::dateRange($exhibition->start_date, $exhibition->end_date) }}</span>
                </span>
            </div>
            <h3 class="expo-title">{{ $exhibition->title }}</h3>
            <dl class="expo-details">
                <div>
                    <x-icon name="pin" class="icon icon-16" />
                    <dt class="sr-only">Lokasi</dt>
                    <dd>{{ $exhibition->location }}</dd>
                </div>
                @if ($exhibition->curator)
                    <div>
                        <x-icon name="user" class="icon icon-16" />
                        <dt class="sr-only">Kurator</dt>
                        <dd>Kurator: {{ $exhibition->curator }}</dd>
                    </div>
                @endif
                @if ($exhibition->ticket_info)
                    <div class="{{ $isEnded ? '' : 'is-ticket' }}">
                        <x-icon name="ticket" class="icon icon-16" />
                        <dt class="sr-only">Tiket</dt>
                        <dd>{{ $exhibition->ticket_info }}</dd>
                    </div>
                @endif
            </dl>
        </div>
        <div class="expo-footer">
            <span class="cta">
                <span>{{ $isEnded ? 'Lihat Arsip Pameran' : 'Lihat Detail Pameran' }}</span>
                <x-icon name="arrow-right" class="icon icon-16" />
            </span>
            <span class="expo-count tabular">
                @if ($isEnded)
                    Arsip {{ $exhibition->start_date?->year }}
                @else
                    {{ $artworkCount }} Karya
                @endif
            </span>
        </div>
    </div>
</a>
