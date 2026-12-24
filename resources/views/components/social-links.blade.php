@props(['size' => 'sm', 'showLabels' => false])

@php
    $iconClass = $size === 'md' ? 'h-5 w-5' : 'h-4 w-4';
    $links = [
        [
            'name' => 'LinkedIn',
            'url' => 'https://www.linkedin.com/company/daxivo-analytics-solutions/',
            'svg' => '<path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77Z"/>',
        ],
        [
            'name' => 'YouTube',
            'url' => 'https://www.youtube.com/@DaxivoAnalyticsSolutions',
            'svg' => '<path d="M21.58 7.19a2.75 2.75 0 0 0-1.94-1.94C17.93 4.8 12 4.8 12 4.8s-5.93 0-7.64.45a2.75 2.75 0 0 0-1.94 1.94A28.7 28.7 0 0 0 2 12a28.7 28.7 0 0 0 .42 4.81 2.75 2.75 0 0 0 1.94 1.94c1.71.45 7.64.45 7.64.45s5.93 0 7.64-.45a2.75 2.75 0 0 0 1.94-1.94A28.7 28.7 0 0 0 22 12a28.7 28.7 0 0 0-.42-4.81ZM10 15.1V8.9l5.2 3.1-5.2 3.1Z"/>',
        ],
        [
            'name' => 'Facebook',
            'url' => 'https://www.facebook.com/daxivo.net/',
            'svg' => '<path d="M22 12a10 10 0 1 0-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.78-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0 0 22 12Z"/>',
        ],
        [
            'name' => 'Medium',
            'url' => 'https://medium.com/@daxivo/',
            'svg' => '<path d="M13.54 12a6.8 6.8 0 0 1-6.77 6.82A6.8 6.8 0 0 1 0 12a6.8 6.8 0 0 1 6.77-6.82A6.8 6.8 0 0 1 13.54 12Zm7.42 0c0 3.54-1.51 6.42-3.38 6.42-1.87 0-3.39-2.88-3.39-6.42s1.52-6.42 3.39-6.42 3.38 2.88 3.38 6.42ZM24 12c0 3.17-.53 5.75-1.19 5.75-.66 0-1.19-2.58-1.19-5.75s.53-5.75 1.19-5.75C23.47 6.25 24 8.83 24 12Z"/>',
        ],
        [
            'name' => 'Crunchbase',
            'url' => 'https://www.crunchbase.com/organization/daxivo-analytics-solutions',
            'svg' => '<path d="M21 3H3a1 1 0 0 0-1 1v16a1 1 0 0 0 1 1h18a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1ZM9.5 15.2a3.2 3.2 0 1 1 0-6.4c1.25 0 2.34.72 2.86 1.77h-1.88a1.5 1.5 0 1 0 0 2.86h1.88A3.2 3.2 0 0 1 9.5 15.2Zm6.4 0a3.1 3.1 0 0 1-2.1-.82v.62h-1.6V6.8h1.6v2.98a3.1 3.1 0 0 1 2.1-.78 3.1 3.1 0 0 1 0 6.2Zm-.15-4.7a1.6 1.6 0 1 0 0 3.2 1.6 1.6 0 0 0 0-3.2Z"/>',
        ],
        [
            'name' => 'F6S',
            'url' => 'https://www.f6s.com/daxivo-analytics-solutions',
            'svg' => '<path d="M4 4h16a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1Zm2.2 4.5V16h1.8v-2.8h2.6v-1.5H8V10h3V8.5H6.2Zm6.2 0V16h1.7v-3.1h1.7v3.1h1.8V8.5h-5.2Zm1.7 1.4h1.7v1.6h-1.7V9.9Z"/>',
        ],
    ];
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-3']) }}>
    @foreach($links as $item)
        <a href="{{ $item['url'] }}"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Daxivo on {{ $item['name'] }}"
           title="Daxivo on {{ $item['name'] }}"
           class="inline-flex items-center gap-1.5 transition-quiet hover:text-link {{ $showLabels ? 'border border-border bg-surface px-3 py-1.5 text-xs hover:border-link' : '' }}">
            <svg class="{{ $iconClass }} shrink-0 fill-current" viewBox="0 0 24 24" aria-hidden="true">{!! $item['svg'] !!}</svg>
            @if($showLabels)
                <span>{{ $item['name'] }}</span>
            @endif
        </a>
    @endforeach
</div>
