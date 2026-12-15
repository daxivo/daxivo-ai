@extends('layouts.public')

@section('title', 'Careers — Daxivo')
@section('meta_description', 'Careers at Daxivo Analytics Solutions.')

@section('content')
<section class="bg-bg py-20">
    <div class="mx-auto w-full max-w-shell px-margin">
        <div class="max-w-3xl space-y-6">
            <p class="text-xs tracking-label text-text-faint case-label">Careers</p>
            <h1 class="font-display text-4xl font-heading tracking-heading">No open roles at present.</h1>
            <p class="text-base text-text-muted">We do not have active openings right now. If you would like to reach our team, use the contact page.</p>
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-accent px-6 py-3 text-base text-on-accent hover:bg-accent-hover">Contact us</a>
        </div>
    </div>
</section>
@endsection
