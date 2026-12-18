@extends('layouts.public')

@section('title', $product['title'] . ' — Daxivo Console')
@section('meta_description', $product['summary'])

@php
    $productImages = [
        'api-portfolio' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1000&q=80',
        'endpoint-documentation' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=1000&q=80',
        'versions' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1000&q=80',
        'integrations' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1000&q=80',
        'testing-releases' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=1000&q=80',
        'reports' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1000&q=80',
    ];
    $heroImg = $productImages[$slug] ?? $productImages['api-portfolio'];
@endphp

@section('content')
<section class="border-b border-border bg-bg py-20">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-10 lg:grid-cols-12 items-center">
        <div class="lg:col-span-7 space-y-6">
            <p class="text-xs tracking-label text-link case-label">Daxivo Console · {{ $product['title'] }}</p>
            <h1 class="font-display text-4xl sm:text-5xl font-heading tracking-heading">{{ $product['headline'] }}</h1>
            <p class="text-lg text-text-muted leading-relaxed">{{ $product['summary'] }}</p>
            <div class="pt-2">
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-accent px-6 py-3 text-base font-medium text-on-accent hover:bg-accent-hover transition-quiet">
                    <span>Request a demo</span>
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
        </div>
        <div class="lg:col-span-5">
            <img src="{{ $heroImg }}" alt="{{ $product['title'] }} in Daxivo Console" loading="lazy" class="w-full h-64 object-cover border border-border bg-plate">
        </div>
    </div>
</section>

<section class="border-b border-border bg-bg-subtle py-16">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-6 md:grid-cols-3">
        @foreach($product['capabilities'] as $cap)
            <div class="border border-border bg-surface p-6 space-y-3">
                <svg class="h-6 w-6 text-link" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                <h2 class="font-display text-lg font-heading">{{ $cap['title'] }}</h2>
                <p class="text-sm text-text-muted leading-relaxed">{{ $cap['body'] }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="border-b border-border bg-bg py-16">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-8 lg:grid-cols-2 items-center">
        <div class="space-y-3">
            <p class="text-xs tracking-label text-text-faint case-label">Daxivo Console Screen</p>
            <h2 class="font-display text-2xl font-heading">{{ $product['screen'] }}</h2>
            <p class="text-sm text-text-muted leading-relaxed">Part of the AI-powered Daxivo Console workspace. Sign in with a demo account or request a walkthrough to inspect live records.</p>
        </div>
        <div class="border border-border bg-surface p-6 space-y-3 text-sm">
            <div class="flex justify-between border-b border-border pb-2">
                <span class="font-strong">{{ $product['screen'] }}</span>
                <span class="text-xs text-text-faint">Workspace Scoped</span>
            </div>
            <p class="text-text-muted">{{ $product['summary'] }}</p>
            <a href="{{ route('login') }}" class="inline-block text-link hover:underline text-xs">Open in Daxivo Console &rarr;</a>
        </div>
    </div>
</section>

<section class="bg-bg-subtle py-16">
    <div class="mx-auto w-full max-w-shell px-margin space-y-6">
        <h2 class="font-display text-2xl font-heading">Related products</h2>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 text-sm">
            @foreach($allProducts as $pSlug => $p)
                @if($pSlug !== $slug)
                    <a href="{{ route('products.show', $pSlug) }}" class="border border-border bg-surface p-5 hover:border-link block transition-quiet">
                        <div class="font-strong">{{ $p['title'] }}</div>
                        <div class="mt-1 text-text-muted">{{ $p['headline'] }}</div>
                    </a>
                @endif
            @endforeach
        </div>
    </div>
</section>
@endsection
