@props(['size' => 'md', 'subtitle' => null])

@php
    $dim = match($size) {
        'sm' => 'h-6 w-6',
        'lg' => 'h-9 w-9',
        default => 'h-8 w-8',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    <img src="{{ asset('images/daxivo-icon.png') }}" alt="" class="{{ $dim }} shrink-0 object-contain rounded" aria-hidden="true">
    <span class="font-display font-semibold tracking-tight text-xl leading-none">
        Daxivo
        @if($subtitle)
            <span class="ml-1.5 text-xs font-normal text-blue-500">{{ $subtitle }}</span>
        @endif
    </span>
</span>
