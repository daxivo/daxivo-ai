@extends('layouts.public')

@section('title', 'Page not found — Daxivo')

@section('content')
<section class="bg-bg py-28">
    <div class="mx-auto w-full max-w-shell px-margin">
        <div class="max-w-2xl space-y-6">
            <p class="text-xs tracking-label text-text-faint case-label">404</p>
            <h1 class="font-display text-4xl font-heading tracking-heading">Page not found</h1>
            <p class="text-base text-text-muted">The page you requested does not exist or has moved.</p>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-accent px-6 py-3 text-base text-on-accent hover:bg-accent-hover">Return home</a>
        </div>
    </div>
</section>
@endsection
