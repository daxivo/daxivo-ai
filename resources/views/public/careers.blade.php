@extends('layouts.public')

@section('title', 'Careers — Daxivo')
@section('meta_description', 'Careers at Daxivo Analytics Solutions.')

@section('content')
<section class="bg-bg py-20">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-10 lg:grid-cols-12 items-center">
        <div class="lg:col-span-7 space-y-6">
            <p class="text-xs tracking-label text-link case-label">Careers</p>
            <h1 class="font-display text-4xl font-heading tracking-heading">No open roles at present.</h1>
            <p class="text-base text-text-muted leading-relaxed">We do not have active openings right now. If you would like to reach our team or share your profile for future roles, use the contact page.</p>
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-accent px-6 py-3 text-base font-medium text-on-accent hover:bg-accent-hover transition-quiet">Contact us</a>
        </div>
        <div class="lg:col-span-5">
            <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=900&q=80" alt="Collaborative engineering team" loading="lazy" class="w-full h-60 object-cover border border-border bg-plate">
        </div>
    </div>
</section>
@endsection
