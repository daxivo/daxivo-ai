@extends('layouts.public')

@section('title', $post['title'] . ' — Daxivo Blog')
@section('meta_description', $post['excerpt'])

@section('content')
<article class="bg-bg py-16 lg:py-20 border-b border-border">
    <div class="mx-auto w-full max-w-shell px-margin">
        <div class="max-w-3xl space-y-6">
            <div class="flex items-center gap-3 text-xs text-text-faint case-label">
                <a href="{{ route('blog') }}" class="text-link hover:underline">Blog</a>
                <span>/</span>
                <span>{{ $post['category'] }}</span>
                <span>·</span>
                <span>{{ $post['read_time'] }}</span>
            </div>
            <h1 class="font-display text-3xl sm:text-5xl font-heading tracking-heading leading-tight">{{ $post['title'] }}</h1>
            <p class="text-sm text-text-muted">By {{ $post['author'] }} · {{ $post['date'] }}</p>

            <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}" class="w-full h-72 sm:h-96 object-cover border border-border bg-plate">

            <div class="space-y-5 text-base text-text-muted leading-relaxed pt-4">
                @foreach($post['body'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            <div class="border-t border-border pt-8 mt-8 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="font-strong text-text">Ready to centralize your API records in Daxivo Console?</p>
                    <p class="text-sm text-text-muted">Request a walkthrough with our team.</p>
                </div>
                <a href="{{ route('contact') }}" class="bg-accent px-6 py-3 text-sm font-medium text-on-accent hover:bg-accent-hover transition-quiet">Request a demo</a>
            </div>
        </div>
    </div>
</article>

<section class="bg-bg-subtle py-16">
    <div class="mx-auto w-full max-w-shell px-margin space-y-6">
        <h2 class="font-display text-2xl font-heading">More from Daxivo</h2>
        <div class="grid gap-6 md:grid-cols-2">
            @foreach($related as $rSlug => $rPost)
                <a href="{{ route('blog.show', $rSlug) }}" class="border border-border bg-surface p-6 hover:border-link transition-quiet block space-y-2">
                    <div class="text-xs text-text-faint case-label">{{ $rPost['category'] }}</div>
                    <h3 class="font-display text-lg font-heading">{{ $rPost['title'] }}</h3>
                    <p class="text-sm text-text-muted">{{ $rPost['excerpt'] }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
