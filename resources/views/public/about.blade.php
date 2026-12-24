@extends('layouts.public')

@section('title', 'About — Daxivo')
@section('meta_description', 'About Daxivo Analytics Solutions, creator of the AI-powered Daxivo Console platform.')

@section('content')
<section class="border-b border-border bg-bg py-20">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-10 lg:grid-cols-12 items-center">
        <div class="lg:col-span-7 space-y-6">
            <p class="text-xs tracking-label text-link case-label">About Daxivo</p>
            <h1 class="font-display text-4xl sm:text-5xl font-heading tracking-heading">A structured record for every API your business builds or integrates.</h1>
            <p class="text-lg text-text-muted leading-relaxed">Daxivo (Daxivo Analytics Solutions) was founded on 29 May 2023 by Aaradhya Senthilnathan to help engineering and product organizations govern APIs with clarity.</p>
            <div class="flex flex-wrap gap-4 pt-2">
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-accent px-6 py-3 text-base font-medium text-on-accent hover:bg-accent-hover transition-quiet">Request a demo</a>
                <a href="{{ route('platform') }}" class="inline-flex items-center gap-2 border border-border-strong bg-surface px-6 py-3 text-base font-medium text-text hover:border-link transition-quiet">Explore Daxivo Console</a>
            </div>
        </div>
        <div class="lg:col-span-5">
            <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=900&q=80" alt="Modern engineering workspace" loading="lazy" class="w-full h-64 object-cover border border-border bg-plate">
        </div>
    </div>
</section>

<section class="bg-bg-subtle py-16">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-8 md:grid-cols-2">
        <div class="border border-border bg-surface p-6 space-y-3">
            <h2 class="font-display text-xl font-heading">What Daxivo builds</h2>
            <p class="text-sm text-text-muted leading-relaxed">Daxivo builds <strong>Daxivo Console</strong>, an AI-powered API portfolio and integration governance platform. Teams use it to register APIs, document endpoints and versions, coordinate integration tasks, record test results, approve releases, and summarize usage data.</p>
        </div>
        <div class="border border-border bg-surface p-6 space-y-3">
            <h2 class="font-display text-xl font-heading">Registered office &amp; official profiles</h2>
            <p class="text-sm text-text-muted leading-relaxed">Daxivo Analytics Solutions (Pvt) Ltd<br>No. 33, Station Road<br>Matara, 81000<br>Sri Lanka</p>
            <div class="pt-2">
                <x-social-links size="sm" :show-labels="true" class="text-text-muted" />
            </div>
        </div>
    </div>
</section>
@endsection
