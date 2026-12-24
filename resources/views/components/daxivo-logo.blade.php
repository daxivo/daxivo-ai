@props(['size' => 'md', 'subtitle' => null])

@php
    $dim = match($size) {
        'sm' => 'h-6 w-6',
        'lg' => 'h-8 w-8',
        default => 'h-7 w-7',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    <svg class="{{ $dim }} shrink-0" viewBox="0 0 36 36" fill="none" aria-hidden="true">
        <defs>
            <linearGradient id="daxivoMarkGrad" x1="2" y1="2" x2="34" y2="34" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#3b82f6"/>
                <stop offset="100%" stop-color="#1d4ed8"/>
            </linearGradient>
        </defs>
        <rect x="2" y="2" width="32" height="32" rx="7" fill="#0b0f17" stroke="url(#daxivoMarkGrad)" stroke-width="2"/>
        <path d="M11 11h6.5c4.142 0 7.5 3.134 7.5 7s-3.358 7-7.5 7H11V11Z" stroke="#60a5fa" stroke-width="2.2" stroke-linejoin="round"/>
        <circle cx="11" cy="11" r="2.2" fill="#3b82f6"/>
        <circle cx="11" cy="25" r="2.2" fill="#3b82f6"/>
        <circle cx="25" cy="18" r="2.4" fill="#38bdf8"/>
        <path d="M14.5 18h6.5" stroke="#38bdf8" stroke-width="2" stroke-linecap="round"/>
    </svg>
    <span class="font-display font-semibold tracking-tight text-xl leading-none">
        Daxivo
        @if($subtitle)
            <span class="ml-1.5 text-xs font-normal text-blue-500">{{ $subtitle }}</span>
        @endif
    </span>
</span>
