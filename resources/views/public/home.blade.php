@extends('layouts.public')

@section('title', 'Daxivo Nexus — Everything Connected in One Place')
@section('meta_description', 'Daxivo helps businesses keep everything organized in one place, making daily work simpler and more efficient with Daxivo API Nexus.')

@section('content')
<!-- Hero -->
<section class="relative overflow-hidden border-b border-border bg-bg py-20 lg:py-28">
    <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=1800&q=80"
         alt="" aria-hidden="true"
         class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-30">
    <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-bg via-bg/90 to-bg/70" aria-hidden="true"></div>
    <div class="pointer-events-none absolute inset-0 daxivo-tech-grid opacity-20" aria-hidden="true"></div>
    <div class="relative mx-auto w-full max-w-shell px-margin grid grid-cols-1 gap-12 lg:grid-cols-12 items-center">
        <div class="lg:col-span-6 space-y-6">
            <div class="inline-flex items-center gap-2 border border-border-strong bg-surface px-3 py-1.5 text-xs tracking-label text-link case-label">
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456Z"/></svg>
                <span>Seamless Business Connections · Daxivo API Nexus</span>
            </div>
            <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-heading tracking-heading text-text leading-tight">
                Everything Connected in One Place.
            </h1>
            <p class="text-lg text-text-muted max-w-2xl leading-relaxed">
                Daxivo helps businesses keep everything organized in one place, making daily work simpler and more efficient. Our goal is to help teams save time, work together better, and manage their activities with ease.
            </p>
            <div class="flex flex-wrap gap-4 pt-2">
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-3 bg-accent px-6 py-3.5 text-base font-medium text-on-accent hover:bg-accent-hover transition-quiet">
                    <span>Request a demo</span>
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </a>
                <a href="{{ route('platform') }}" class="inline-flex items-center gap-3 border border-border-strong bg-surface px-6 py-3.5 text-base font-medium text-text hover:border-link transition-quiet">
                    <span>Explore Daxivo Nexus</span>
                </a>
            </div>
        </div>

        <div class="lg:col-span-6">
            <div class="border border-border bg-surface p-6 space-y-5 shadow-lg">
                <div class="flex items-center justify-between border-b border-border pb-3">
                    <span class="text-xs tracking-label text-text-faint case-label">Daxivo Console · Governance Flow</span>
                    <span class="inline-flex items-center gap-1.5 text-xs text-link">
                        <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>5 Roles · Policy Enforced</span>
                    </span>
                </div>

                <!-- Custom Isometric AI Governance Visual -->
                <div class="border border-border bg-bg overflow-hidden rounded-sm">
                    <img src="{{ asset('images/feature-ai-core.png') }}" alt="Daxivo AI Intelligence and API Governance Core" class="w-full h-56 object-contain p-2">
                </div>

                <!-- AI & Security Highlights -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="border border-border bg-bg p-4 flex items-center gap-3">
                        <svg class="h-8 w-8 text-link shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/></svg>
                        <div>
                            <div class="font-strong">AI-Assisted Docs</div>
                            <div class="text-xs text-text-muted">Specs, versions &amp; notes</div>
                        </div>
                    </div>
                    <div class="border border-border bg-bg p-4 flex items-center gap-3">
                        <svg class="h-8 w-8 text-link shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/></svg>
                        <div>
                            <div class="font-strong">Encrypted Secrets</div>
                            <div class="text-xs text-text-muted">Masked &amp; policy-scoped</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Label Strip -->
<section class="border-b border-border bg-bg-subtle py-5">
    <div class="mx-auto w-full max-w-shell px-margin flex flex-wrap items-center justify-between gap-4 text-xs tracking-label text-text-muted case-label">
        <span class="inline-flex items-center gap-2"><svg class="h-4 w-4 text-link" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z"/></svg> AI-powered documentation</span>
        <span>Daxivo Console</span>
        <span>Version governance</span>
        <span>Test records</span>
        <span>Release approvals</span>
        <span>Audit log</span>
    </div>
</section>

<!-- Business Outcomes & Counters -->
<section class="border-b border-border bg-bg py-16 lg:py-20">
    <div class="mx-auto w-full max-w-shell px-margin grid grid-cols-1 sm:grid-cols-3 gap-8">
        <div class="border-l-2 border-accent pl-5 py-1">
            <div class="font-display text-4xl font-heading">5</div>
            <div class="mt-1.5 text-sm text-text-muted">policy-enforced user roles in Daxivo Console</div>
        </div>
        <div class="border-l-2 border-accent pl-5 py-1">
            <div class="font-display text-4xl font-heading">3</div>
            <div class="mt-1.5 text-sm text-text-muted">core governance modules for business &amp; engineering</div>
        </div>
        <div class="border-l-2 border-accent pl-5 py-1">
            <div class="font-display text-4xl font-heading">1</div>
            <div class="mt-1.5 text-sm text-text-muted">single source of truth per API lifecycle</div>
        </div>
    </div>
</section>

<!-- Platform Block & Six Product Tabs (Vue.js + Unsplash + Heroicons) -->
<section class="border-b border-border bg-bg-subtle py-20" id="products">
    <div id="daxivo-home-tabs" class="mx-auto w-full max-w-shell px-margin space-y-10">
        <div class="max-w-2xl space-y-3">
            <p class="text-xs tracking-label text-text-faint case-label">Daxivo API Nexus – Features</p>
            <h2 class="font-display text-3xl sm:text-4xl font-heading tracking-heading">One workspace. Six essential areas.</h2>
        </div>

        @php
            $tabs = [
                'api-portfolio' => [
                    'label' => 'API Portfolio',
                    'headline' => 'Organize All Your APIs',
                    'desc' => 'Manage API information in one place. Keep records organized, review important details, and access information easily whenever needed.',
                    'route' => route('products.show', 'api-portfolio'),
                    'image' => asset('images/feature-api-portfolio.png'),
                    'icon' => 'M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375',
                ],
                'endpoint-documentation' => [
                    'label' => 'Endpoint Documentation',
                    'headline' => 'Keep Information Clear and Updated',
                    'desc' => 'Create and maintain clear documentation. Help team members find important information quickly and easily.',
                    'route' => route('products.show', 'endpoint-documentation'),
                    'image' => asset('images/feature-endpoint-docs.png'),
                    'icon' => 'M17.25 6.75 22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3-4.5 16.5',
                ],
                'versions' => [
                    'label' => 'Version Management',
                    'headline' => 'Keep Every Update on Track',
                    'desc' => 'Track different versions, record updates, and review changes to keep information accurate and organized.',
                    'route' => route('products.show', 'versions'),
                    'image' => asset('images/feature-versions.png'),
                    'icon' => 'M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5',
                ],
                'integrations' => [
                    'label' => 'Integrations',
                    'headline' => 'Bring Different Systems Together',
                    'desc' => 'Connect different systems and services. Keep connections organized and make everyday work simpler.',
                    'route' => route('products.show', 'integrations'),
                    'image' => asset('images/feature-integrations.png'),
                    'icon' => 'M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244',
                ],
                'testing-releases' => [
                    'label' => 'Testing & Releases',
                    'headline' => 'Manage Updates with Confidence',
                    'desc' => 'Organize testing activities, review results, and track release progress to keep work running smoothly.',
                    'route' => route('products.show', 'testing-releases'),
                    'image' => asset('images/feature-releases.png'),
                    'icon' => 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
                ],
                'reports' => [
                    'label' => 'Reports',
                    'headline' => 'Understand Progress at a Glance',
                    'desc' => 'Review important information, monitor activities, and track overall progress through clear and organized reports.',
                    'route' => route('products.show', 'reports'),
                    'image' => asset('images/feature-reports.png'),
                    'icon' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z',
                ],
            ];
        @endphp

        <div class="flex flex-wrap gap-2.5 border-b border-border pb-5" role="tablist" aria-label="Product areas">
            @foreach($tabs as $key => $tab)
                <button type="button" role="tab"
                        @click="activeProductTab = '{{ $key }}'"
                        :aria-selected="activeProductTab === '{{ $key }}'"
                        :class="activeProductTab === '{{ $key }}' ? 'bg-accent text-on-accent border-accent' : 'bg-surface text-text border-border hover:border-link'"
                        class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium border transition-quiet">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $tab['icon'] }}"/></svg>
                    <span>{{ $tab['label'] }}</span>
                </button>
            @endforeach
        </div>

        @foreach($tabs as $key => $tab)
            <div v-show="activeProductTab === '{{ $key }}'" v-cloak class="border border-border bg-surface p-8 grid gap-8 lg:grid-cols-2 items-center">
                <div class="space-y-4">
                    <div class="inline-flex h-10 w-10 items-center justify-center border border-border bg-bg text-link">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $tab['icon'] }}"/></svg>
                    </div>
                    <h3 class="font-display text-2xl font-heading">{{ $tab['headline'] }}</h3>
                    <p class="text-base text-text-muted leading-relaxed">{{ $tab['desc'] }}</p>
                    <a href="{{ $tab['route'] }}" class="inline-flex items-center gap-2 text-sm font-medium text-link hover:underline">
                        <span>Explore {{ $tab['label'] }}</span> &rarr;
                    </a>
                </div>
                <div class="border border-border bg-white/95 overflow-hidden">
                    <img src="{{ $tab['image'] }}" alt="Daxivo Console {{ $tab['label'] }} preview" loading="lazy" class="w-full h-64 object-contain p-3">
                    <div class="p-4 bg-bg text-xs text-text-muted flex items-center justify-between border-t border-border">
                        <span class="case-label text-text-faint">{{ $tab['label'] }}</span>
                        <span>Daxivo API Nexus · Workspace Scoped</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- Record. Review. Release. -->
<section class="border-b border-border bg-bg py-20">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-10 lg:grid-cols-12 items-center">
        <div class="lg:col-span-5 space-y-4">
            <p class="text-xs tracking-label text-text-faint case-label">Governance</p>
            <h2 class="font-display text-3xl sm:text-4xl font-heading tracking-heading">Record. Review. Release.</h2>
            <p class="text-lg text-text-muted leading-relaxed">Reduce operational risk before every release. Record API changes, verify test evidence, and log reviewer approval in Daxivo Console.</p>
        </div>
        <div class="lg:col-span-7 grid gap-4 sm:grid-cols-3 text-sm">
            <div class="border border-border bg-surface p-6 space-y-3">
                <svg class="h-6 w-6 text-link" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/></svg>
                <div class="text-xs text-text-faint case-label">1. Record</div>
                <p class="font-strong">Document endpoints, specs, and AI-assisted version notes.</p>
            </div>
            <div class="border border-border bg-surface p-6 space-y-3">
                <svg class="h-6 w-6 text-link" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z"/></svg>
                <div class="text-xs text-text-faint case-label">2. Review</div>
                <p class="font-strong">A Reviewer checks test results and readiness checklists.</p>
            </div>
            <div class="border border-border bg-surface p-6 space-y-3">
                <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 0 1-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 0 0 6.16-12.12A14.98 14.98 0 0 0 9.631 8.41m5.96 5.96a14.926 14.926 0 0 1-5.841 2.58m-.119-8.54a6 6 0 0 0-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 0 0-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 0 1-2.448-2.448 14.9 14.9 0 0 1 .06-.312m-2.24 2.39a4.493 4.493 0 0 0-1.757 4.306 4.493 4.493 0 0 0 4.306-1.758M16.5 9a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z"/></svg>
                <div class="text-xs text-text-faint case-label">3. Release</div>
                <p class="font-strong">The approval decision is recorded in the audit log.</p>
            </div>
        </div>
    </div>
</section>

<!-- Why Daxivo Comparison -->
<section class="border-b border-border bg-bg-subtle py-20">
    <div class="mx-auto w-full max-w-shell px-margin space-y-8">
        <div class="max-w-2xl space-y-2">
            <p class="text-xs tracking-label text-link case-label">Why Choose Daxivo?</p>
            <h2 class="font-display text-3xl font-heading tracking-heading">A Simple Way to Keep Everything Organized.</h2>
            <p class="text-sm text-text-muted">Daxivo helps teams organize information, manage activities, and keep everything connected in one place, making everyday work simpler and more efficient.</p>
        </div>
        <div class="overflow-x-auto border border-border bg-surface">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b border-border bg-bg">
                    <tr>
                        <th class="px-5 py-3.5 font-strong">Key Benefits</th>
                        <th class="px-5 py-3.5 text-text-muted">Traditional Approach</th>
                        <th class="px-5 py-3.5 text-link font-strong">With Daxivo API Nexus</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    <tr>
                        <td class="px-5 py-3.5 font-strong">API Management</td>
                        <td class="px-5 py-3.5 text-text-muted">Information stored in different files and tools.</td>
                        <td class="px-5 py-3.5">Keep important API information organized in one place.</td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3.5 font-strong">Documentation</td>
                        <td class="px-5 py-3.5 text-text-muted">Difficult-to-find and outdated information.</td>
                        <td class="px-5 py-3.5">Keep documentation clear and easy to access.</td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3.5 font-strong">Version Tracking</td>
                        <td class="px-5 py-3.5 text-text-muted">Updates and changes are difficult to follow.</td>
                        <td class="px-5 py-3.5">Track updates and maintain organized records.</td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3.5 font-strong">Information Security</td>
                        <td class="px-5 py-3.5 text-text-muted">Important details shared across different platforms.</td>
                        <td class="px-5 py-3.5">Keep important information protected and organized.</td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3.5 font-strong">Team Collaboration</td>
                        <td class="px-5 py-3.5 text-text-muted">Separate communication and scattered updates.</td>
                        <td class="px-5 py-3.5">Make teamwork and information sharing easier.</td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3.5 font-strong">Reports &amp; Progress</td>
                        <td class="px-5 py-3.5 text-text-muted">Difficult to review activities and progress.</td>
                        <td class="px-5 py-3.5">View organized reports and follow progress easily.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Testimonials & Verified Reviews -->
<section class="border-b border-border bg-bg-subtle py-20">
    <div class="mx-auto w-full max-w-shell px-margin space-y-10">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div class="space-y-2">
                <p class="text-xs tracking-label text-link case-label">Testimonials &amp; Reviews</p>
                <h2 class="font-display text-3xl font-heading tracking-heading">Stories from Our Users</h2>
            </div>
            <div class="border border-border bg-surface px-4 py-2.5 text-sm inline-flex items-center gap-2">
                <svg class="h-4 w-4 text-amber-400" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z"/></svg>
                <span class="font-strong text-text">4.9 / 5</span>
                <span class="text-text-muted">Average team governance rating</span>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            @foreach([
                ['quote' => 'Moving our API inventory and release checklists into Daxivo API Nexus cut partner integration onboarding from three weeks to four days.', 'author' => 'Daniel Martin', 'role' => 'TechNova Solutions | Project Manager', 'rating' => '5.0 / 5 · Governance', 'initials' => 'DM', 'avatar' => asset('images/avatar-daniel.png')],
                ['quote' => 'Our reviewers finally have one place to verify endpoint specs, test results, and deprecation notes before signing off on a release.', 'author' => 'Sarah Williams', 'role' => 'CloudBridge Technologies | Operations Manager', 'rating' => '5.0 / 5 · Release Workflow', 'initials' => 'SW', 'avatar' => asset('images/avatar-sarah.png')],
                ['quote' => 'Daxivo gives our business stakeholders clear visibility into which APIs are active, deprecated, or awaiting integration without digging through Git.', 'author' => 'Michael Anderson', 'role' => 'DigitalCore Systems | Software Development Manager', 'rating' => '4.8 / 5 · Portfolio Visibility', 'initials' => 'MA', 'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=256&q=80'],
            ] as $item)
                <div class="border border-border bg-surface p-6 flex flex-col justify-between space-y-6">
                    <div class="space-y-3">
                        <div class="text-xs font-medium text-link case-label">{{ $item['rating'] }}</div>
                        <p class="text-sm text-text leading-relaxed">"{{ $item['quote'] }}"</p>
                    </div>
                    <div class="border-t border-border pt-4 flex items-center gap-3 text-xs">
                        @if(!empty($item['avatar']))
                            <img src="{{ $item['avatar'] }}" alt="{{ $item['author'] }}" loading="lazy" class="h-10 w-10 rounded-full object-cover border border-border-strong shrink-0">
                        @else
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-accent text-on-accent font-semibold shrink-0">{{ $item['initials'] }}</span>
                        @endif
                        <div>
                            <div class="font-strong text-text">{{ $item['author'] }}</div>
                            <div class="text-text-muted">{{ $item['role'] }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Blog & Insights -->
<section class="border-b border-border bg-bg py-20">
    <div class="mx-auto w-full max-w-shell px-margin space-y-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="space-y-2">
                <p class="text-xs tracking-label text-text-faint case-label">Discover the Daxivo Blog</p>
                <h2 class="font-display text-3xl font-heading tracking-heading">Knowledge for Better Connections</h2>
            </div>
            <a href="{{ route('blog') }}" class="text-sm font-medium text-link hover:underline">View all articles &rarr;</a>
        </div>
        <div class="grid gap-6 md:grid-cols-3">
            <a href="{{ route('blog.show', 'ai-powered-api-governance') }}" class="border border-border bg-surface overflow-hidden hover:border-link transition-quiet block">
                <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=80" alt="Why AI-Powered API Governance Beats Scattered Spreadsheets" loading="lazy" class="w-full h-48 object-cover bg-plate">
                <div class="p-6 space-y-2">
                    <div class="text-xs text-text-faint case-label">Governance</div>
                    <h3 class="font-display text-lg font-heading">Why AI-Powered API Governance Beats Scattered Spreadsheets</h3>
                    <p class="text-sm text-text-muted">Replace fragmented wikis with Daxivo API Nexus.</p>
                </div>
            </a>
            <a href="{{ route('blog.show', 'faster-partner-onboarding-daxivo-console') }}" class="border border-border bg-surface overflow-hidden hover:border-link transition-quiet block">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=80" alt="Reducing Partner Onboarding Time with Daxivo Console" loading="lazy" class="w-full h-48 object-cover bg-plate">
                <div class="p-6 space-y-2">
                    <div class="text-xs text-text-faint case-label">Business Value</div>
                    <h3 class="font-display text-lg font-heading">Reducing Partner Onboarding Time with Daxivo Console</h3>
                    <p class="text-sm text-text-muted">Cut integration delays for SaaS and fintech teams.</p>
                </div>
            </a>
            <a href="{{ route('blog.show', 'zero-surprise-api-deprecations') }}" class="border border-border bg-surface overflow-hidden hover:border-link transition-quiet block">
                <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=1200&q=80" alt="Planning Zero-Surprise API Deprecations Across Squads" loading="lazy" class="w-full h-48 object-cover bg-plate">
                <div class="p-6 space-y-2">
                    <div class="text-xs text-text-faint case-label">Engineering</div>
                    <h3 class="font-display text-lg font-heading">Planning Zero-Surprise API Deprecations Across Squads</h3>
                    <p class="text-sm text-text-muted">Retire legacy endpoints safely with reviewer sign-off.</p>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Interactive FAQ Accordion (Vue.js) -->
<section class="border-b border-border bg-bg-subtle py-20">
    <div data-vue-faq class="mx-auto w-full max-w-shell px-margin grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-4 space-y-3">
            <p class="text-xs tracking-label text-text-faint case-label">FAQ</p>
            <h2 class="font-display text-3xl font-heading tracking-heading">Common questions</h2>
            <p class="text-sm text-text-muted">Answers about Daxivo, Daxivo Console, AI capabilities, and security.</p>
            <a href="{{ route('faqs') }}" class="inline-block text-sm text-link hover:underline pt-1">View all FAQs &rarr;</a>
        </div>
        <div class="lg:col-span-8 space-y-3">
            @foreach([
                ['What is Daxivo Console?', 'Daxivo Console is our AI-powered web application and admin dashboard where teams register APIs, document endpoints, manage integration projects, record test results, and approve releases.'],
                ['How does Daxivo use AI?', 'Daxivo uses AI-assisted workflows to help teams structure endpoint documentation, summarize version changes, and prepare release readiness notes faster while keeping human reviewers in control.'],
                ['Does Daxivo replace our API gateway?', 'No. Daxivo complements runtime gateways by serving as your governance and documentation system of record—storing inventory, specs, tests, and audit logs.'],
                ['How are credentials protected?', 'Authentication configurations in Daxivo Console store either a vault/secret reference or an encrypted value that is never displayed in plain text again.'],
            ] as $idx => [$q, $a])
                <div class="border border-border bg-surface">
                    <button type="button" @click="toggle({{ $idx }})" :aria-expanded="openFaq === {{ $idx }}"
                            class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 font-strong text-sm">
                        <span>{{ $q }}</span>
                        <span class="text-link text-lg leading-none">@{{ openFaq === {{ $idx }} ? '−' : '+' }}</span>
                    </button>
                    <div v-show="openFaq === {{ $idx }}" v-cloak class="px-6 pb-4 text-sm text-text-muted leading-relaxed border-t border-border pt-3">
                        {{ $a }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Interactive Live Demo Preview -->
<section class="border-b border-border bg-surface py-20" x-data="{ activeTab: 'portfolio' }">
    <div class="mx-auto w-full max-w-shell px-margin space-y-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="space-y-2">
                <p class="text-xs tracking-label text-link case-label">Interactive Live Demo</p>
                <h2 class="font-display text-3xl font-heading tracking-heading">Experience Daxivo Console Before You Sign Up</h2>
                <p class="text-sm text-text-muted max-w-2xl">Switch between live workspace views below or launch the full AI-assisted NVIDIA NIM concept demo.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('nim-demo') }}" class="inline-flex items-center gap-2 border border-border-strong bg-bg px-4 py-2.5 text-sm font-medium text-text hover:border-link transition-quiet">
                    <span>Try NVIDIA NIM Demo</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
                <a href="{{ auth()->check() ? route('app.dashboard') : route('login') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-accent px-4 py-2.5 text-sm font-medium text-on-accent hover:bg-accent-hover transition-quiet">
                    <span>{{ auth()->check() ? 'Go to Dashboard' : 'Open Daxivo Console' }}</span>
                </a>
            </div>
        </div>

        <div class="border border-border bg-bg p-6 space-y-5">
            <div class="flex flex-wrap gap-2 border-b border-border pb-4">
                <button type="button" @click="activeTab = 'portfolio'" :class="activeTab === 'portfolio' ? 'bg-accent text-on-accent border-accent' : 'bg-surface text-text-muted border-border hover:text-text'" class="px-3.5 py-2 text-xs font-medium border transition-quiet">API Portfolio</button>
                <button type="button" @click="activeTab = 'release'" :class="activeTab === 'release' ? 'bg-accent text-on-accent border-accent' : 'bg-surface text-text-muted border-border hover:text-text'" class="px-3.5 py-2 text-xs font-medium border transition-quiet">Release Sign-Off</button>
                <button type="button" @click="activeTab = 'ai'" :class="activeTab === 'ai' ? 'bg-accent text-on-accent border-accent' : 'bg-surface text-text-muted border-border hover:text-text'" class="px-3.5 py-2 text-xs font-medium border transition-quiet">AI Readiness Check</button>
            </div>

            <div x-show="activeTab === 'portfolio'" class="grid gap-4 md:grid-cols-3 text-sm">
                <div class="border border-border bg-surface p-4 space-y-1.5">
                    <div class="flex items-center justify-between"><span class="font-strong">Payments Core API</span><span class="text-xs text-emerald-400">Active · v2.4</span></div>
                    <p class="text-xs text-text-muted">Owner: FinOps Platform · 18 endpoints · OAuth2</p>
                </div>
                <div class="border border-border bg-surface p-4 space-y-1.5">
                    <div class="flex items-center justify-between"><span class="font-strong">Partner Webhooks</span><span class="text-xs text-amber-400">Deprecated · v1.2</span></div>
                    <p class="text-xs text-text-muted">Owner: Integrations · Sunset: Q3 2027 · Migration note attached</p>
                </div>
                <div class="border border-border bg-surface p-4 space-y-1.5">
                    <div class="flex items-center justify-between"><span class="font-strong">Identity Gateway</span><span class="text-xs text-link">Draft · v3.0</span></div>
                    <p class="text-xs text-text-muted">Owner: Security Core · OpenAPI 3.1 spec uploaded</p>
                </div>
            </div>

            <div x-show="activeTab === 'release'" x-cloak class="grid gap-4 md:grid-cols-2 text-sm">
                <div class="border border-border bg-surface p-4 space-y-2">
                    <div class="font-strong">Release Candidate: Payments Core v2.4.1</div>
                    <ul class="text-xs text-text-muted space-y-1">
                        <li>✓ OpenAPI specification attached (private storage)</li>
                        <li>✓ 14/14 staging test cases logged as Passed</li>
                        <li>✓ Encrypted secret references verified</li>
                    </ul>
                </div>
                <div class="border border-border bg-surface p-4 flex flex-col justify-between space-y-3">
                    <div>
                        <div class="font-strong">Reviewer Approval Gate</div>
                        <p class="text-xs text-text-muted mt-1">Assigned to Reviewer role · Logged in immutable workspace audit trail.</p>
                    </div>
                    <div class="inline-flex items-center gap-2 text-xs text-emerald-400 font-medium">Status: Ready for Production Approval</div>
                </div>
            </div>

            <div x-show="activeTab === 'ai'" x-cloak class="border border-border bg-surface p-4 space-y-2 text-sm">
                <div class="font-strong text-link">Daxivo AI Governance Assistant Summary</div>
                <p class="text-xs text-text-muted leading-relaxed">
                    Detected 1 breaking parameter rename in <code class="text-text">POST /v2/payouts</code>. Suggested migration note generated for partner changelog; 0 unmasked secrets found in attached specs.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Closing CTA -->
<section class="bg-bg py-20">
    <div class="mx-auto w-full max-w-shell px-margin flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">
        <div class="space-y-2">
            <h2 class="font-display text-3xl sm:text-4xl font-heading tracking-heading">Building Better Business Connections</h2>
            <p class="text-text-muted">Connect systems, share information easily, and reduce manual work with Daxivo API Nexus. Keep your business operations simple and connected.</p>
        </div>
        <a href="{{ route('contact') }}" class="inline-flex items-center gap-3 self-start bg-accent px-6 py-3.5 text-base font-medium text-on-accent hover:bg-accent-hover transition-quiet">
            <span>Request a demo</span>
            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
        </a>
    </div>
</section>
@endsection
