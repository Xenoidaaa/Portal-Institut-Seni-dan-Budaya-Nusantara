@props(['settings'])

<article class="rector-card">
    <div class="rector-portrait">
        <img src="{{ \App\Support\Media::url($settings['rector_portrait'] ?? 'images/rector-portrait.jpg') }}"
             alt="Potret {{ $settings['rector_name'] ?? 'Rektor' }}, {{ $settings['rector_position'] ?? 'Rektor Institut Seni dan Budaya Nusantara' }}"
             loading="lazy">
    </div>
    <div class="rector-body">
        <span class="eyebrow-plain">Sambutan Rektor</span>
        @if (!empty($settings['rector_quote']))
            <blockquote class="rector-quote">“{{ $settings['rector_quote'] }}”</blockquote>
        @endif
        @if (!empty($settings['rector_greeting']))
            <p class="lead">{{ $settings['rector_greeting'] }}</p>
        @endif
        <div class="rector-signature">
            <p class="rector-name">{{ $settings['rector_name'] ?? '' }}</p>
            <p class="rector-role">{{ $settings['rector_position'] ?? '' }}</p>
        </div>
    </div>
</article>
