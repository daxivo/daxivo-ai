@extends('layouts.public')

@section('title', 'Blog — Daxivo')
@section('meta_description', 'Business and engineering perspectives on AI-powered API governance, partner onboarding, and Daxivo Console.')

@section('content')
<section class="border-b border-border bg-bg py-20">
    <div class="mx-auto w-full max-w-shell px-margin">
        <div class="max-w-3xl space-y-4">
            <p class="text-xs tracking-label text-text-faint case-label">Daxivo Blog</p>
            <h1 class="font-display text-4xl sm:text-5xl font-heading tracking-heading">Insights on AI-powered API governance and delivery.</h1>
            <p class="text-base text-text-muted">Practical guidance for engineering leaders, platform teams, and integration managers using Daxivo Console.</p>
        </div>
    </div>
</section>

<section class="bg-bg-subtle py-16 lg:py-20">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-8 md:grid-cols-3">
        @foreach($posts as $slug => $post)
            <article class="border border-border bg-surface flex flex-col justify-between overflow-hidden">
                <div>
                    <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}" loading="lazy" class="w-full h-48 object-cover bg-plate">
                    <div class="p-6 space-y-3">
                        <div class="flex items-center justify-between text-xs text-text-faint case-label">
                            <span>{{ $post['category'] }}</span>
                            <span>{{ $post['read_time'] }}</span>
                        </div>
                        <h2 class="font-display text-xl font-heading leading-snug">
                            <a href="{{ route('blog.show', $slug) }}" class="hover:text-link transition-quiet">{{ $post['title'] }}</a>
                        </h2>
                        <p class="text-sm text-text-muted leading-relaxed">{{ $post['excerpt'] }}</p>
                    </div>
                </div>
                <div class="px-6 pb-6 pt-2 flex items-center justify-between text-xs text-text-muted border-t border-border">
                    <span>{{ $post['date'] }}</span>
                    <a href="{{ route('blog.show', $slug) }}" class="text-link hover:underline font-medium">Read article &rarr;</a>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endsection
