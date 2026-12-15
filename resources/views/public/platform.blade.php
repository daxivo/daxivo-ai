@extends('layouts.public')

@section('title', 'Platform Overview — Daxivo & Daxivo Console')
@section('meta_description', 'How Daxivo and Daxivo Console bring AI-powered API inventory, endpoint documentation, versions, integrations, testing, and reporting into one workspace.')

@section('content')
<section class="border-b border-border bg-bg py-20">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-10 lg:grid-cols-12 items-center">
        <div class="lg:col-span-7 space-y-6">
            <p class="text-xs tracking-label text-link case-label">Daxivo Console · Platform Overview</p>
            <h1 class="font-display text-4xl sm:text-5xl font-heading tracking-heading">One AI-powered workspace for API governance and integration delivery.</h1>
            <p class="text-lg text-text-muted leading-relaxed">Teams often keep API inventories in spreadsheets, endpoint notes in wikis, and release sign-offs in chat. <strong>Daxivo Console</strong> brings every API record into one governed workspace.</p>
        </div>
        <div class="lg:col-span-5 border border-border bg-surface p-6 space-y-4">
            <div data-lottie class="w-40 h-28 mx-auto" aria-hidden="true"></div>
            <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?auto=format&fit=crop&w=900&q=80" alt="Engineering team reviewing API architecture" loading="lazy" class="w-full h-44 object-cover border border-border bg-plate">
        </div>
    </div>
</section>

<section class="border-b border-border bg-bg-subtle py-16">
    <div class="mx-auto w-full max-w-shell px-margin space-y-8">
        <h2 class="font-display text-2xl font-heading">Three core modules in Daxivo Console</h2>
        <div class="grid gap-6 md:grid-cols-3">
            <div class="border border-border bg-surface p-6 space-y-2">
                <h3 class="font-display text-lg font-heading">1. AI-Powered API Portfolio &amp; Specs</h3>
                <p class="text-sm text-text-muted">Register APIs, assign owners, document endpoints and parameters, attach specification files, and track versions.</p>
            </div>
            <div class="border border-border bg-surface p-6 space-y-2">
                <h3 class="font-display text-lg font-heading">2. Integrations &amp; Releases</h3>
                <p class="text-sm text-text-muted">Organize integration projects, tasks, test cases, user-entered test results, issues, and reviewer release approvals.</p>
            </div>
            <div class="border border-border bg-surface p-6 space-y-2">
                <h3 class="font-display text-lg font-heading">3. Reports &amp; Governance</h3>
                <p class="text-sm text-text-muted">Review portfolio counts, import or enter usage summaries, enforce role permissions, and inspect the audit log.</p>
            </div>
        </div>
    </div>
</section>

<section class="bg-bg py-16">
    <div class="mx-auto w-full max-w-shell px-margin space-y-6">
        <h2 class="font-display text-2xl font-heading">Who it is for</h2>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 text-sm">
            <a href="{{ route('use-cases.show', 'api-developers') }}" class="border border-border bg-surface p-5 hover:border-link">API Developers &rarr;</a>
            <a href="{{ route('use-cases.show', 'integration-engineers') }}" class="border border-border bg-surface p-5 hover:border-link">Integration Engineers &rarr;</a>
            <a href="{{ route('use-cases.show', 'platform-teams') }}" class="border border-border bg-surface p-5 hover:border-link">Platform Teams &rarr;</a>
            <a href="{{ route('use-cases.show', 'saas-companies') }}" class="border border-border bg-surface p-5 hover:border-link">SaaS Companies &rarr;</a>
        </div>
    </div>
</section>
@endsection
