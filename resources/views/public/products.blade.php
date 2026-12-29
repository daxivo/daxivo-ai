@extends('layouts.public')

@php($navActive = 'products')
@section('title', 'Products | Daxivo AI-Powered API Governance')
@section('meta_description', 'Explore all six Daxivo Console modules in one unified view: API Portfolio, Endpoint Documentation, Versions, Integrations, Testing & Releases, and Reports.')

@section('content')
<section class="relative overflow-hidden border-b border-border-subtle">
  <div class="absolute inset-0 pointer-events-none">
    <div class="absolute -top-28 -right-24 w-96 h-96 rounded-full bg-brand-primary/10 blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 rounded-full bg-blue-500/10 blur-3xl"></div>
  </div>
  <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
    <div class="max-w-3xl">
      <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-widest text-brand-primary mb-3">
        Daxivo Console Suite
      </span>
      <h1 class="text-3xl sm:text-5xl font-bold tracking-tight text-text-primary">
        One Unified Platform for Every Stage of API Governance
      </h1>
      <p class="mt-4 text-base sm:text-lg text-text-secondary leading-relaxed">
        Instead of juggling disconnected spreadsheets, wikis, and release trackers, Daxivo Console brings API registration, endpoint documentation, version lifecycles, integration projects, testing sign-off, and usage reports into one workspace.
      </p>
      <div class="mt-7 flex flex-wrap items-center gap-3">
        <a href="{{ auth()->check() ? route('app.dashboard') : route('login') }}" target="_blank" rel="noopener noreferrer"
           class="inline-flex items-center gap-2 px-5 py-3 rounded-lg bg-brand-primary text-white text-sm font-semibold hover:bg-brand-primary-hover transition">
          Open Daxivo Console
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
        </a>
        <a href="{{ route('nim-demo') }}"
           class="inline-flex items-center gap-2 px-5 py-3 rounded-lg border border-border-subtle bg-bg-surface text-text-primary text-sm font-semibold hover:border-brand-primary transition">
          Try AI Concept Demo
        </a>
        <a href="{{ route('contact') }}"
           class="inline-flex items-center gap-2 px-5 py-3 rounded-lg border border-border-subtle text-text-secondary hover:text-text-primary text-sm font-medium transition">
          Request a guided walkthrough
        </a>
      </div>
    </div>

    <div class="mt-10 flex flex-wrap gap-2">
      @foreach($products as $slug => $item)
        <a href="#{{ $slug }}"
           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full border border-border-subtle bg-bg-surface/80 text-xs font-medium text-text-secondary hover:text-text-primary hover:border-brand-primary transition">
          <span class="w-1.5 h-1.5 rounded-full bg-brand-primary"></span>
          {{ $item['title'] }}
        </a>
      @endforeach
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-12">
  @foreach($products as $slug => $item)
    <article id="{{ $slug }}" class="scroll-mt-24 rounded-2xl border border-border-subtle bg-bg-surface p-6 sm:p-8 lg:p-10 shadow-sm">
      <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6 border-b border-border-subtle pb-6">
        <div class="max-w-2xl">
          <div class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-widest text-brand-primary mb-2">
            Module 0{{ $loop->iteration }} · {{ $item['screen'] }}
          </div>
          <h2 class="text-2xl sm:text-3xl font-bold text-text-primary">{{ $item['title'] }} — {{ $item['headline'] }}</h2>
          <p class="mt-3 text-sm sm:text-base text-text-secondary leading-relaxed">{{ $item['summary'] }}</p>
        </div>
        <div class="shrink-0">
          <a href="{{ auth()->check() ? route('app.dashboard') : route('login') }}" target="_blank" rel="noopener noreferrer"
             class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-brand-primary/10 border border-brand-primary/30 text-brand-primary hover:bg-brand-primary hover:text-white text-sm font-semibold transition">
            Launch {{ $item['title'] }}
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
          </a>
        </div>
      </div>

      <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-5">
        @foreach($item['capabilities'] as $cap)
          <div class="rounded-xl border border-border-subtle bg-bg-base/60 p-5">
            <h3 class="text-sm font-semibold text-text-primary">{{ $cap['title'] }}</h3>
            <p class="mt-2 text-sm text-text-secondary leading-relaxed">{{ $cap['body'] }}</p>
          </div>
        @endforeach
      </div>
    </article>
  @endforeach
</section>

<section class="border-t border-border-subtle bg-bg-surface/60">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
    <div>
      <h2 class="text-2xl font-bold text-text-primary">Ready to manage your API portfolio in Daxivo Console?</h2>
      <p class="mt-2 text-sm text-text-secondary max-w-2xl">
        Sign in to your workspace or create an account to register APIs, attach OpenAPI specs, and run reviewer-approved releases.
      </p>
    </div>
    <div class="flex flex-wrap gap-3 shrink-0">
      <a href="{{ route('login') }}" target="_blank" rel="noopener noreferrer"
         class="inline-flex items-center gap-2 px-5 py-3 rounded-lg bg-brand-primary text-white text-sm font-semibold hover:bg-brand-primary-hover transition">
        Open Daxivo Console
      </a>
      <a href="{{ route('plans') }}"
         class="inline-flex items-center gap-2 px-5 py-3 rounded-lg border border-border-subtle bg-bg-base text-text-primary text-sm font-semibold hover:border-brand-primary transition">
        Compare Plans
      </a>
    </div>
  </div>
</section>
@endsection
