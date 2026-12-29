@extends('layouts.public')

@section('title', $useCase['title'] . ' — Daxivo')
@section('meta_description', $useCase['summary'])

@php
    $ucImages = [
        'api-developers' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=1000&q=80',
        'integration-engineers' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1000&q=80',
        'platform-teams' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=1000&q=80',
        'saas-companies' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1000&q=80',
    ];
    $ucImg = $ucImages[$slug] ?? $ucImages['api-developers'];
@endphp

@section('content')
<section class="border-b border-border bg-bg py-20">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-10 lg:grid-cols-12 items-center">
        <div class="lg:col-span-7 space-y-6">
            <p class="text-xs tracking-label text-link case-label">Use Case · {{ $useCase['title'] }}</p>
            <h1 class="font-display text-4xl sm:text-5xl font-heading tracking-heading">{{ $useCase['headline'] }}</h1>
            <p class="text-lg text-text-muted leading-relaxed">{{ $useCase['summary'] }}</p>
            <div class="flex flex-wrap gap-4 pt-2">
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-accent px-6 py-3 text-base font-medium text-on-accent hover:bg-accent-hover transition-quiet">
                    <span>Request a demo</span>
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </a>
                <a href="{{ route('platform') }}" class="inline-flex items-center gap-2 border border-border-strong bg-surface px-6 py-3 text-base font-medium text-text hover:border-link transition-quiet">Explore Daxivo Console</a>
            </div>
        </div>
        <div class="lg:col-span-5">
            <img src="{{ $ucImg }}" alt="{{ $useCase['title'] }}" loading="lazy" class="w-full max-h-72 object-contain border border-border bg-plate p-2">
        </div>
    </div>
</section>

<section class="border-b border-border bg-bg-subtle py-16">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-8 md:grid-cols-2">
        <div class="border border-border bg-surface p-6 space-y-3">
            <svg class="h-6 w-6 text-amber-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>
            <h2 class="font-display text-xl font-heading">The challenge</h2>
            <p class="text-sm text-text-muted leading-relaxed">{{ $useCase['problem'] }}</p>
        </div>
        <div class="border border-border bg-surface p-6 space-y-3">
            <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
            <h2 class="font-display text-xl font-heading">How Daxivo Console solves it</h2>
            <p class="text-sm text-text-muted leading-relaxed">{{ $useCase['solution'] }}</p>
        </div>
    </div>
</section>

<section class="border-b border-border bg-bg py-16">
    <div class="mx-auto w-full max-w-shell px-margin space-y-8">
        <h2 class="font-display text-2xl font-heading">Key business outcomes</h2>
        <div class="grid gap-6 md:grid-cols-3">
            @foreach($useCase['outcomes'] as $outcome)
                <div class="border border-border bg-surface p-6 space-y-2">
                    <svg class="h-5 w-5 text-link" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/></svg>
                    <h3 class="font-display text-lg font-heading">{{ $outcome['title'] }}</h3>
                    <p class="text-sm text-text-muted leading-relaxed">{{ $outcome['body'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-bg-subtle py-16">
    <div class="mx-auto w-full max-w-shell px-margin flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
        <div class="space-y-3">
            <h2 class="font-display text-2xl font-heading">Relevant Daxivo Console modules</h2>
            <div class="flex flex-wrap gap-3">
                @foreach($useCase['modules'] as $mod)
                    <span class="border border-border bg-surface px-4 py-2 text-sm">{{ $mod }}</span>
                @endforeach
            </div>
        </div>
        <a href="{{ route('contact') }}" class="self-start bg-accent px-6 py-3 text-base font-medium text-on-accent hover:bg-accent-hover transition-quiet shrink-0">Request a demo</a>
    </div>
</section>
@endsection
