@extends('layouts.public')

@section('title', $product['title'] . ' — Daxivo')
@section('meta_description', $product['summary'])

@section('content')
<section class="border-b border-border bg-bg py-20">
    <div class="mx-auto w-full max-w-shell px-margin">
        <div class="max-w-4xl space-y-6">
            <p class="text-xs tracking-label text-text-faint case-label">{{ $product['title'] }}</p>
            <h1 class="font-display text-4xl sm:text-5xl font-heading tracking-heading">{{ $product['headline'] }}</h1>
            <p class="text-lg text-text-muted">{{ $product['summary'] }}</p>
            <div class="pt-2">
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-accent px-6 py-3 text-base text-on-accent hover:bg-accent-hover">Request a demo</a>
            </div>
        </div>
    </div>
</section>

<section class="border-b border-border bg-bg-subtle py-16">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-6 md:grid-cols-3">
        @foreach($product['capabilities'] as $cap)
            <div class="border border-border bg-surface p-6 space-y-2">
                <h2 class="font-display text-lg font-heading">{{ $cap['title'] }}</h2>
                <p class="text-sm text-text-muted">{{ $cap['body'] }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="border-b border-border bg-bg py-16">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-8 lg:grid-cols-2 items-center">
        <div class="space-y-3">
            <p class="text-xs tracking-label text-text-faint case-label">Application Screen</p>
            <h2 class="font-display text-2xl font-heading">{{ $product['screen'] }}</h2>
            <p class="text-sm text-text-muted">Part of the Daxivo workspace. Sign in with a demo account or request a walkthrough to inspect live records.</p>
        </div>
        <div class="border border-border bg-surface p-6 space-y-3 text-sm">
            <div class="flex justify-between border-b border-border pb-2">
                <span class="font-strong">{{ $product['screen'] }}</span>
                <span class="text-xs text-text-faint">Workspace Scoped</span>
            </div>
            <p class="text-text-muted">{{ $product['summary'] }}</p>
            <a href="{{ route('login') }}" class="inline-block text-link hover:underline text-xs">Open in app &rarr;</a>
        </div>
    </div>
</section>

<section class="bg-bg-subtle py-16">
    <div class="mx-auto w-full max-w-shell px-margin space-y-6">
        <h2 class="font-display text-2xl font-heading">Related products</h2>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 text-sm">
            @foreach($allProducts as $pSlug => $p)
                @if($pSlug !== $slug)
                    <a href="{{ route('products.show', $pSlug) }}" class="border border-border bg-surface p-5 hover:border-link block">
                        <div class="font-strong">{{ $p['title'] }}</div>
                        <div class="mt-1 text-text-muted">{{ $p['headline'] }}</div>
                    </a>
                @endif
            @endforeach
        </div>
    </div>
</section>
@endsection
