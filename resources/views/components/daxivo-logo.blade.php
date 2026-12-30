@props(['size' => 'md', 'subtitle' => null])

@php
    $height = match($size) {
        'sm' => 'h-6',
        'lg' => 'h-9',
        default => 'h-8',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2']) }}>
    <img src="{{ asset('images/daxivo-wordmark.png') }}" alt="Daxivo" class="{{ $height }} w-auto shrink-0 object-contain">
    @if($subtitle)
        <span class="text-xs font-medium text-blue-500">{{ $subtitle }}</span>
    @endif
</span>
