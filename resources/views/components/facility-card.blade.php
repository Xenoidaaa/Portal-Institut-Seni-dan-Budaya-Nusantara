@props(['facility'])

<article class="facility-card">
    <div class="facility-media">
        @if ($facility->image_path)
            <img src="{{ \App\Support\Media::url($facility->image_path) }}"
                 alt="{{ $facility->name }} — {{ $facility->location }}"
                 loading="lazy">
        @endif
    </div>
    <div class="facility-body">
        <h3 class="facility-title">{{ $facility->name }}</h3>
        <p class="facility-desc">{{ $facility->description }}</p>
        <span class="facility-loc">
            <x-icon name="pin" class="icon icon-14" />
            <span>{{ $facility->location }}</span>
        </span>
    </div>
</article>
