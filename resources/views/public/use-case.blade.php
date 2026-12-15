@extends('layouts.public')

@section('title', $useCase['title'] . ' — Daxivo')
@section('meta_description', $useCase['headline'])

@section('content')
<section class="border-b border-border bg-bg py-20">
    <div class="mx-auto w-full max-w-shell px-margin">
        <div class="max-w-4xl space-y-6">
            <p class="text-xs tracking-label text-text-faint case-label">Use Case · {{ $useCase['title'] }}</p>
            <h1 class="font-display text-4xl sm:text-5xl font-heading tracking-heading">{{ $useCase['headline'] }}</h1>
        </div>
    </div>
</section>

<section class="border-b border-border bg-bg-subtle py-16">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-8 md:grid-cols-2">
        <div class="border border-border bg-surface p-6 space-y-2">
            <h2 class="font-display text-xl font-heading">The problem</h2>
            <p class="text-sm text-text-muted">{{ $useCase['problem'] }}</p>
        </div>
        <div class="border border-border bg-surface p-6 space-y-2">
            <h2 class="font-display text-xl font-heading">How Daxivo records it</h2>
            <p class="text-sm text-text-muted">{{ $useCase['solution'] }}</p>
        </div>
    </div>
</section>

<section class="bg-bg py-16">
    <div class="mx-auto w-full max-w-shell px-margin space-y-6">
        <h2 class="font-display text-2xl font-heading">Relevant modules</h2>
        <div class="flex flex-wrap gap-3">
            @foreach($useCase['modules'] as $mod)
                <span class="border border-border bg-surface px-4 py-2 text-sm">{{ $mod }}</span>
            @endforeach
        </div>
        <div class="pt-4">
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-accent px-6 py-3 text-base text-on-accent hover:bg-accent-hover">Request a demo</a>
        </div>
    </div>
</section>
@endsection
