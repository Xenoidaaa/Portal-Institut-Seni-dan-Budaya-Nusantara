@props(['artwork', 'class' => '', 'subtitle' => null])

<a class="artwork-card {{ $class }}" href="{{ route('artworks.show', $artwork) }}">
    <div class="artwork-media">
        <img src="{{ \App\Support\Media::url($artwork->image_path) }}"
             alt="{{ $artwork->title }} oleh {{ $artwork->artist_name }}"
             loading="lazy">
    </div>
    <div class="artwork-body">
        <div class="card-meta">
            <x-category-badge :category="$artwork->category" />
            <span class="badge badge-year tabular">{{ $artwork->year }}</span>
        </div>
        <h3 class="artwork-title">{{ $artwork->title }}</h3>
        <p class="artwork-artist">
            {{ $artwork->artist_name }}@if ($subtitle) · {{ $subtitle }}@endif
        </p>
    </div>
</a>
