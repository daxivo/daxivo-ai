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
            <div class="flex flex-wrap gap-4 pt-2">
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-accent px-6 py-3 text-base font-medium text-on-accent hover:bg-accent-hover transition-quiet">Request a demo</a>
                <a href="{{ auth()->check() ? route('app.dashboard') : route('login') }}" class="inline-flex items-center gap-2 border border-border-strong bg-surface px-6 py-3 text-base font-medium text-text hover:border-link transition-quiet">{{ auth()->check() ? 'Go to Dashboard' : 'Open Daxivo Console' }}</a>
            </div>
        </div>
        <div class="lg:col-span-5 border border-border bg-surface p-6 space-y-4">
            <div class="text-xs tracking-label text-text-faint case-label">3-Layer Governance Architecture</div>
            <svg viewBox="0 0 360 130" class="w-full h-auto" role="img" aria-label="3-layer Daxivo Console governance architecture">
                <line x1="90" y1="65" x2="135" y2="65" stroke="#3b82f6" stroke-width="2" class="svg-flow-line" />
                <line x1="225" y1="65" x2="270" y2="65" stroke="#10b981" stroke-width="2" class="svg-flow-line" />
                <rect x="10" y="34" width="80" height="62" rx="4" fill="var(--dax-bg)" stroke="var(--dax-border-strong)" stroke-width="1.5" />
                <text x="50" y="62" text-anchor="middle" fill="var(--dax-text)" font-size="10" font-weight="600">Inventory</text>
                <text x="50" y="77" text-anchor="middle" fill="var(--dax-text-faint)" font-size="9">APIs &amp; Envs</text>
                <rect x="135" y="34" width="90" height="62" rx="4" fill="var(--dax-bg)" stroke="#3b82f6" stroke-width="1.5" />
                <text x="180" y="62" text-anchor="middle" fill="var(--dax-link)" font-size="10" font-weight="600">AI Specs</text>
                <text x="180" y="77" text-anchor="middle" fill="var(--dax-text-faint)" font-size="9">Docs &amp; Versions</text>
                <rect x="270" y="34" width="80" height="62" rx="4" fill="var(--dax-bg)" stroke="#10b981" stroke-width="1.5" />
                <text x="310" y="62" text-anchor="middle" fill="#10b981" font-size="10" font-weight="600">Audit</text>
                <text x="310" y="77" text-anchor="middle" fill="var(--dax-text-faint)" font-size="9">Sign-off</text>
            </svg>
            <div class="bg-white/95 border border-border p-2">
                <img src="{{ asset('images/feature-ai-core.png') }}" alt="Daxivo AI Intelligence and API Governance Core" loading="lazy" class="w-full h-52 object-contain">
            </div>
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
