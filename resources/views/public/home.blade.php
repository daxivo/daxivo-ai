@extends('layouts.public')

@section('title', 'Daxivo — AI-Powered API Governance & Daxivo Console')
@section('meta_description', 'Daxivo and Daxivo Console unify API inventory, AI-powered documentation, version governance, and release approvals in one business workspace.')

@section('content')
<!-- Hero -->
<section class="border-b border-border bg-bg py-20 lg:py-28">
    <div class="mx-auto w-full max-w-shell px-margin grid grid-cols-1 gap-12 lg:grid-cols-12 items-center">
        <div class="lg:col-span-7 space-y-6">
            <p class="text-xs tracking-label text-link case-label">AI-Powered API Governance · Daxivo Console</p>
            <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-heading tracking-heading text-text leading-tight">
                Every API, documented and accounted for.
            </h1>
            <p class="text-lg text-text-muted max-w-2xl leading-relaxed">
                Daxivo is an AI-powered API governance platform. Use <strong>Daxivo Console</strong> to register APIs, accelerate endpoint documentation, govern version changes, and deliver partner integrations faster.
            </p>
            <div class="flex flex-wrap gap-4 pt-2">
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-3 bg-accent px-6 py-3.5 text-base font-medium text-on-accent hover:bg-accent-hover transition-quiet">
                    <span>Request a demo</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M4 12h15 M13 6l6 6-6 6"/></svg>
                </a>
                <a href="{{ route('platform') }}" class="inline-flex items-center gap-3 border border-border-strong bg-surface px-6 py-3.5 text-base font-medium text-text hover:border-link transition-quiet">
                    <span>Explore Daxivo Console</span>
                </a>
            </div>
        </div>
        <div class="lg:col-span-5">
            <div class="border border-border bg-surface p-6 space-y-5">
                <div class="flex items-center justify-between border-b border-border pb-3">
                    <span class="text-xs tracking-label text-text-faint case-label">Daxivo Console · AI Workspace</span>
                    <span class="text-xs text-link">5 Roles · Policy Enforced</span>
                </div>
                <!-- Lottie Animation -->
                <div class="border border-border bg-bg p-4 flex items-center justify-between gap-4">
                    <div data-lottie class="w-36 h-24 shrink-0" aria-hidden="true"></div>
                    <div class="space-y-1 text-xs">
                        <div class="font-strong text-text">AI-Powered Governance</div>
                        <p class="text-text-muted">Structured specs, release checklists, and audit accountability.</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div class="border border-border bg-bg p-4">
                        <div class="text-xs text-text-muted">API Portfolio</div>
                        <div class="mt-1.5 font-strong">Owner, Category, Status</div>
                    </div>
                    <div class="border border-border bg-bg p-4">
                        <div class="text-xs text-text-muted">Endpoints</div>
                        <div class="mt-1.5 font-strong">Method, Path, Specs</div>
                    </div>
                    <div class="border border-border bg-bg p-4">
                        <div class="text-xs text-text-muted">Versions</div>
                        <div class="mt-1.5 font-strong">History &amp; Deprecation</div>
                    </div>
                    <div class="border border-border bg-bg p-4">
                        <div class="text-xs text-text-muted">Releases</div>
                        <div class="mt-1.5 font-strong">Checklist &amp; Approval</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Label Strip -->
<section class="border-b border-border bg-bg-subtle py-5">
    <div class="mx-auto w-full max-w-shell px-margin flex flex-wrap items-center justify-between gap-4 text-xs tracking-label text-text-muted case-label">
        <span>AI-powered documentation</span>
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

<!-- Platform Block & Six Product Tabs (Vue.js) -->
<section class="border-b border-border bg-bg-subtle py-20" id="products">
    <div id="daxivo-home-tabs" class="mx-auto w-full max-w-shell px-margin space-y-10">
        <div class="max-w-2xl space-y-3">
            <p class="text-xs tracking-label text-text-faint case-label">Daxivo Console</p>
            <h2 class="font-display text-3xl sm:text-4xl font-heading tracking-heading">One AI-powered workspace. Six areas of your API business.</h2>
        </div>

        @php
            $tabs = [
                'api-portfolio' => ['label' => 'API Portfolio', 'headline' => 'Eliminate shadow APIs across teams', 'desc' => 'Give product and engineering leaders a central inventory with business owner, category, base URL reference, and lifecycle status.', 'route' => route('products.show', 'api-portfolio')],
                'endpoint-documentation' => ['label' => 'Endpoint Documentation', 'headline' => 'Faster partner & developer onboarding', 'desc' => 'Document method, path, parameters, responses, authentication requirements, and specification files in Daxivo Console.', 'route' => route('products.show', 'endpoint-documentation')],
                'versions' => ['label' => 'Versions', 'headline' => 'Zero-surprise version transitions', 'desc' => 'Track version history, AI-assisted release notes, compatibility guidance, and deprecation timelines.', 'route' => route('products.show', 'versions')],
                'integrations' => ['label' => 'Integrations', 'headline' => 'Deliver partner integrations on schedule', 'desc' => 'Manage integration objectives, participating APIs, assigned owners, priority, target dates, and tasks.', 'route' => route('products.show', 'integrations')],
                'testing-releases' => ['label' => 'Testing & Releases', 'headline' => 'Audit-ready release accountability', 'desc' => 'Record test cases, user-entered results, issues, readiness checklists, and reviewer sign-offs.', 'route' => route('products.show', 'testing-releases')],
                'reports' => ['label' => 'Reports', 'headline' => 'Executive visibility from your records', 'desc' => 'Review portfolio counts, status splits, and uploaded or manually entered usage, response times, and error trends.', 'route' => route('products.show', 'reports')],
            ];
        @endphp

        <div class="flex flex-wrap gap-2.5 border-b border-border pb-5" role="tablist" aria-label="Product areas">
            @foreach($tabs as $key => $tab)
                <button type="button" role="tab"
                        @click="activeProductTab = '{{ $key }}'"
                        :aria-selected="activeProductTab === '{{ $key }}'"
                        :class="activeProductTab === '{{ $key }}' ? 'bg-accent text-on-accent border-accent' : 'bg-surface text-text border-border hover:border-link'"
                        class="px-4 py-2 text-sm font-medium border transition-quiet">
                    {{ $tab['label'] }}
                </button>
            @endforeach
        </div>

        @foreach($tabs as $key => $tab)
            <div v-show="activeProductTab === '{{ $key }}'" v-cloak class="border border-border bg-surface p-8 grid gap-8 lg:grid-cols-2 items-center">
                <div class="space-y-4">
                    <h3 class="font-display text-2xl font-heading">{{ $tab['headline'] }}</h3>
                    <p class="text-base text-text-muted leading-relaxed">{{ $tab['desc'] }}</p>
                    <a href="{{ $tab['route'] }}" class="inline-flex items-center gap-2 text-sm font-medium text-link hover:underline">
                        <span>Explore {{ $tab['label'] }}</span> &rarr;
                    </a>
                </div>
                <div class="border border-border bg-bg overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=900&q=80" alt="Daxivo Console {{ $tab['label'] }} analytics view" loading="lazy" class="w-full h-44 object-cover bg-plate">
                    <div class="p-4 text-xs text-text-muted flex items-center justify-between">
                        <span class="case-label text-text-faint">{{ $tab['label'] }}</span>
                        <span>Daxivo Console · Workspace Scoped</span>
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
            <div class="border border-border bg-surface p-6 space-y-2">
                <div class="text-xs text-text-faint case-label">1. Record</div>
                <p class="font-strong">Document endpoints, specs, and AI-assisted version notes.</p>
            </div>
            <div class="border border-border bg-surface p-6 space-y-2">
                <div class="text-xs text-text-faint case-label">2. Review</div>
                <p class="font-strong">A Reviewer checks test results and readiness checklists.</p>
            </div>
            <div class="border border-border bg-surface p-6 space-y-2">
                <div class="text-xs text-text-faint case-label">3. Release</div>
                <p class="font-strong">The approval decision is recorded in the audit log.</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials & Verified Reviews -->
<section class="border-b border-border bg-bg-subtle py-20">
    <div class="mx-auto w-full max-w-shell px-margin space-y-10">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div class="space-y-2">
                <p class="text-xs tracking-label text-link case-label">Testimonials &amp; Reviews</p>
                <h2 class="font-display text-3xl font-heading tracking-heading">Why product and engineering teams choose Daxivo.</h2>
            </div>
            <div class="border border-border bg-surface px-4 py-2.5 text-sm">
                <span class="font-strong text-text">4.9 / 5</span>
                <span class="text-text-muted ml-2">Average team governance rating</span>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            @foreach([
                ['quote' => 'Moving our API inventory and release checklists into Daxivo Console cut partner integration onboarding from three weeks to four days.', 'author' => 'Nadia Perera', 'role' => 'VP of Engineering, FinPay Lanka', 'rating' => '5.0 / 5 · Governance'],
                ['quote' => 'Our reviewers finally have one place to verify endpoint specs, test results, and deprecation notes before signing off on a release.', 'author' => 'Daniel Brooks', 'role' => 'Platform Architect, Northstar Logistics', 'rating' => '5.0 / 5 · Release Workflow'],
                ['quote' => 'Daxivo gives our business stakeholders clear visibility into which APIs are active, deprecated, or awaiting integration without digging through Git.', 'author' => 'Priya Nair', 'role' => 'Director of Product, CloudLedger SaaS', 'rating' => '4.8 / 5 · Portfolio Visibility'],
            ] as $item)
                <div class="border border-border bg-surface p-6 flex flex-col justify-between space-y-6">
                    <div class="space-y-3">
                        <div class="text-xs font-medium text-link case-label">{{ $item['rating'] }}</div>
                        <p class="text-sm text-text leading-relaxed">"{{ $item['quote'] }}"</p>
                    </div>
                    <div class="border-t border-border pt-4 text-xs">
                        <div class="font-strong text-text">{{ $item['author'] }}</div>
                        <div class="text-text-muted">{{ $item['role'] }}</div>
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
                <p class="text-xs tracking-label text-text-faint case-label">From the Daxivo Blog</p>
                <h2 class="font-display text-3xl font-heading tracking-heading">Business &amp; API governance perspectives</h2>
            </div>
            <a href="{{ route('blog') }}" class="text-sm font-medium text-link hover:underline">View all articles &rarr;</a>
        </div>
        <div class="grid gap-6 md:grid-cols-3">
            <a href="{{ route('blog.show', 'ai-powered-api-governance') }}" class="border border-border bg-surface overflow-hidden hover:border-link transition-quiet block">
                <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80" alt="API governance analytics" loading="lazy" class="w-full h-40 object-cover bg-plate">
                <div class="p-6 space-y-2">
                    <div class="text-xs text-text-faint case-label">Governance</div>
                    <h3 class="font-display text-lg font-heading">Why AI-Powered API Governance Beats Scattered Spreadsheets</h3>
                    <p class="text-sm text-text-muted">Replace fragmented wikis with Daxivo Console.</p>
                </div>
            </a>
            <a href="{{ route('blog.show', 'faster-partner-onboarding-daxivo-console') }}" class="border border-border bg-surface overflow-hidden hover:border-link transition-quiet block">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80" alt="Engineering collaboration" loading="lazy" class="w-full h-40 object-cover bg-plate">
                <div class="p-6 space-y-2">
                    <div class="text-xs text-text-faint case-label">Business Value</div>
                    <h3 class="font-display text-lg font-heading">Reducing Partner Onboarding Time with Daxivo Console</h3>
                    <p class="text-sm text-text-muted">Cut integration delays for SaaS and fintech teams.</p>
                </div>
            </a>
            <a href="{{ route('blog.show', 'zero-surprise-api-deprecations') }}" class="border border-border bg-surface overflow-hidden hover:border-link transition-quiet block">
                <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=800&q=80" alt="Server infrastructure" loading="lazy" class="w-full h-40 object-cover bg-plate">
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

<!-- Closing CTA -->
<section class="bg-bg py-20">
    <div class="mx-auto w-full max-w-shell px-margin flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">
        <div class="space-y-2">
            <h2 class="font-display text-3xl sm:text-4xl font-heading tracking-heading">Bring your API records together in Daxivo Console.</h2>
            <p class="text-text-muted">Schedule a walkthrough of our AI-powered governance workspace, roles, and release workflow.</p>
        </div>
        <a href="{{ route('contact') }}" class="inline-flex items-center gap-3 self-start bg-accent px-6 py-3.5 text-base font-medium text-on-accent hover:bg-accent-hover transition-quiet">
            <span>Request a demo</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M4 12h15 M13 6l6 6-6 6"/></svg>
        </a>
    </div>
</section>
@endsection
