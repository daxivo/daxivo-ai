<!doctype html>
<html lang="en-US" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Daxivo — Every API, documented and accounted for')</title>
    <meta name="description" content="@yield('meta_description', 'Register APIs, document endpoints, track versions and coordinate integrations in one workspace.')">
    <link rel="preload" href="{{ asset('theme/halden/assets/fonts/archivo-latin-wght-normal-E0tuGl4L.woff2') }}" as="font" type="font/woff2" crossorigin="anonymous">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 7 7'%3E%3Crect x='0' y='0' width='3' height='3' fill='%232563eb'/%3E%3Crect x='4' y='0' width='3' height='3' fill='%2394a3b8'/%3E%3Crect x='0' y='4' width='3' height='3' fill='%2394a3b8'/%3E%3Crect x='4' y='4' width='3' height='3' fill='%23ffffff'/%3E%3C/svg%3E">
    <script>
        try {
            var t = localStorage.getItem('daxivo-theme') || 'dark';
            var isDark = t === 'dark' || (t === 'auto' && matchMedia('(prefers-color-scheme: dark)').matches);
            document.documentElement.classList.toggle('dark', isDark);
        } catch (e) {}
    </script>
    @vite(['resources/css/public.css', 'resources/js/public.js'])
    @stack('head')
</head>
<body class="min-h-screen flex flex-col bg-bg text-text font-sans antialiased">
<a href="#main" class="sr-only rounded-md bg-accent text-sm text-on-accent focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-5 focus:py-3">Skip to content</a>

@if(empty($minimalHeader))
<div id="daxivo-header-app">
    <!-- Announcement & Utility Bar -->
    <div class="hidden border-b border-border bg-bg-subtle text-sm text-text-muted lg:block">
        <div class="mx-auto w-full max-w-shell px-margin flex h-10 items-center justify-between gap-6">
            <a href="{{ route('nim-demo') }}" class="inline-flex items-center gap-3 truncate transition-quiet hover:text-link">
                <span class="border border-link px-2 py-0.5 tabular-nums text-xs tracking-label text-link case-label">Demo</span>
                <span>Try the NVIDIA NIM concept demo</span>
            </a>
            <nav aria-label="Utility" class="flex h-full items-center gap-6">
                <a href="{{ route('documentation') }}" class="transition-quiet hover:text-link">Documentation</a>
                <a href="{{ route('contact') }}" class="transition-quiet hover:text-link">Support</a>
                <a href="{{ route('login') }}" class="transition-quiet hover:text-link">Sign in</a>
                <div role="group" aria-label="Colour theme" class="inline-flex overflow-hidden rounded-control border border-border-strong">
                    <button type="button" @click="setTheme('light')" :aria-pressed="themeMode === 'light'" aria-label="Light" title="Light"
                            :class="themeMode === 'light' ? 'bg-text text-bg' : 'text-text-muted hover:text-link'"
                            class="inline-flex h-7 w-8 items-center justify-center transition-quiet">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 8a4 4 0 1 0 0 8 4 4 0 1 0 0-8Z M12 2v3 M12 19v3 M2 12h3 M19 12h3 M4.9 4.9l2.1 2.1 M17 17l2.1 2.1 M4.9 19.1 7 17 M17 7l2.1-2.1"/></svg>
                    </button>
                    <button type="button" @click="setTheme('dark')" :aria-pressed="themeMode === 'dark'" aria-label="Dark" title="Dark"
                            :class="themeMode === 'dark' ? 'bg-text text-bg' : 'text-text-muted hover:text-link'"
                            class="inline-flex h-7 w-8 items-center justify-center border-l border-border-strong transition-quiet">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M20 14.5A8 8 0 1 1 9.5 4a6.5 6.5 0 0 0 10.5 10.5Z"/></svg>
                    </button>
                    <button type="button" @click="setTheme('auto')" :aria-pressed="themeMode === 'auto'" aria-label="Auto" title="Auto — follow the system"
                            :class="themeMode === 'auto' ? 'bg-text text-bg' : 'text-text-muted hover:text-link'"
                            class="inline-flex h-7 w-8 items-center justify-center border-l border-border-strong transition-quiet">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M3 4h18v12H3z M8 20h8 M12 16v4"/></svg>
                    </button>
                </div>
            </nav>
        </div>
    </div>

    <!-- Main Header -->
    <header class="z-30 w-full sticky top-0 border-b border-border bg-surface text-text">
        <div class="mx-auto w-full max-w-shell px-margin flex h-16 items-stretch justify-between lg:h-18">
            <div class="flex items-stretch">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 mr-8 self-center xl:mr-12" aria-label="Daxivo — home">
                    <svg width="24" height="24" viewBox="0 0 7 7" class="shrink-0" aria-hidden="true">
                        <rect x="0" y="0" width="3" height="3" class="fill-accent"></rect>
                        <rect x="4" y="0" width="3" height="3" class="fill-text opacity-35"></rect>
                        <rect x="0" y="4" width="3" height="3" class="fill-text opacity-35"></rect>
                        <rect x="4" y="4" width="3" height="3" class="fill-text"></rect>
                    </svg>
                    <span class="font-display font-wordmark tracking-wordmark text-xl text-text">Daxivo</span>
                </a>

                <nav aria-label="Main" class="hidden items-stretch xl:flex">
                    @foreach(['platform' => 'Platform', 'products' => 'Products', 'use-cases' => 'Use Cases', 'resources' => 'Resources', 'company' => 'Company'] as $key => $label)
                        <button type="button"
                                @click.stop="toggleMega('{{ $key }}')"
                                :aria-expanded="openMega === '{{ $key }}'"
                                :class="openMega === '{{ $key }}' ? 'border-link text-link' : 'border-transparent hover:text-link'"
                                class="inline-flex items-center gap-1.5 border-b-2 px-4 text-base transition-quiet">
                            <span>{{ $label }}</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                 :class="openMega === '{{ $key }}' ? 'rotate-180' : ''"
                                 class="shrink-0 transition-transform duration-150" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                    @endforeach
                </nav>
            </div>

            <div class="flex items-stretch">
                <a href="{{ route('contact') }}" class="group hidden items-center gap-5 px-6 text-base font-medium transition-quiet sm:inline-flex bg-accent text-on-accent hover:bg-accent-hover">
                    <span>Request a demo</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="shrink-0 transition-settle group-hover:translate-x-1" aria-hidden="true"><path d="M4 12h15 M13 6l6 6-6 6"/></svg>
                </a>
                <button type="button" @click="mobileOpen = !mobileOpen" aria-label="Open menu" :aria-expanded="mobileOpen" class="inline-flex w-12 items-center justify-center xl:hidden">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M3 7h18 M3 12h18 M3 17h18"/></svg>
                </button>
            </div>
        </div>

        <!-- Mega Menu: Platform -->
        <div v-show="openMega === 'platform'" v-cloak class="absolute inset-x-0 top-full border-y border-border bg-surface text-text shadow-xl">
            <div class="mx-auto w-full max-w-shell px-margin py-10 grid grid-cols-1 gap-8 md:grid-cols-12">
                <div class="md:col-span-8 grid gap-8 sm:grid-cols-2">
                    <div>
                        <p class="border-b border-text pb-2 text-xs tracking-label text-text-faint case-label mb-3">Platform</p>
                        <ul class="divide-y divide-border">
                            <li><a href="{{ route('platform') }}" class="block py-3 hover:text-link"><span class="font-strong block">Overview</span><span class="text-sm text-text-muted">One workspace for API records and integrations</span></a></li>
                            <li><a href="{{ route('security') }}" class="block py-3 hover:text-link"><span class="font-strong block">Security &amp; Governance</span><span class="text-sm text-text-muted">Role-based access, encrypted config values, audit trail</span></a></li>
                        </ul>
                    </div>
                    <div>
                        <p class="border-b border-text pb-2 text-xs tracking-label text-text-faint case-label mb-3">Controls</p>
                        <ul class="divide-y divide-border">
                            <li><a href="{{ route('security') }}#roles" class="block py-3 hover:text-link"><span class="font-strong block">Roles &amp; Access</span><span class="text-sm text-text-muted">Five workspace roles enforced by policy</span></a></li>
                            <li><a href="{{ route('security') }}#audit" class="block py-3 hover:text-link"><span class="font-strong block">Audit History</span><span class="text-sm text-text-muted">Filterable, read-only record of workspace actions</span></a></li>
                        </ul>
                    </div>
                </div>
                    <div class="md:col-span-4 bg-plate border border-border p-6 flex flex-col justify-between">
                        <div>
                            <p class="text-xs tracking-label text-text-faint case-label">Daxivo Console</p>
                            <p class="mt-2 font-display text-lg font-heading">AI-Powered API Governance</p>
                            <p class="mt-1 text-sm text-text-muted">Sign in to Daxivo Console to manage APIs, documentation, and release approvals.</p>
                        </div>
                        <a href="{{ route('login') }}" class="mt-4 inline-flex items-center gap-2 text-sm text-link hover:underline">Open Daxivo Console &rarr;</a>
                    </div>
            </div>
        </div>

        <!-- Mega Menu: Products -->
        <div v-show="openMega === 'products'" v-cloak class="absolute inset-x-0 top-full border-y border-border bg-surface text-text shadow-xl">
            <div class="mx-auto w-full max-w-shell px-margin py-10 grid grid-cols-1 gap-8 md:grid-cols-12">
                <div class="md:col-span-8 grid gap-8 sm:grid-cols-2">
                    <div>
                        <p class="border-b border-text pb-2 text-xs tracking-label text-text-faint case-label mb-3">API Records</p>
                        <ul class="divide-y divide-border">
                            <li><a href="{{ route('products.show', 'api-portfolio') }}" class="block py-3 hover:text-link"><span class="font-strong block">API Portfolio</span><span class="text-sm text-text-muted">Inventory, ownership, category, lifecycle status</span></a></li>
                            <li><a href="{{ route('products.show', 'endpoint-documentation') }}" class="block py-3 hover:text-link"><span class="font-strong block">Endpoint Documentation</span><span class="text-sm text-text-muted">Methods, paths, parameters, examples, specs</span></a></li>
                            <li><a href="{{ route('products.show', 'versions') }}" class="block py-3 hover:text-link"><span class="font-strong block">Versions</span><span class="text-sm text-text-muted">Version history, release notes, deprecation</span></a></li>
                        </ul>
                    </div>
                    <div>
                        <p class="border-b border-text pb-2 text-xs tracking-label text-text-faint case-label mb-3">Delivery &amp; Reporting</p>
                        <ul class="divide-y divide-border">
                            <li><a href="{{ route('products.show', 'integrations') }}" class="block py-3 hover:text-link"><span class="font-strong block">Integrations</span><span class="text-sm text-text-muted">Projects, participating APIs, tasks, target dates</span></a></li>
                            <li><a href="{{ route('products.show', 'testing-releases') }}" class="block py-3 hover:text-link"><span class="font-strong block">Testing &amp; Releases</span><span class="text-sm text-text-muted">Test cases, user-entered results, approvals</span></a></li>
                            <li><a href="{{ route('products.show', 'reports') }}" class="block py-3 hover:text-link"><span class="font-strong block">Reports</span><span class="text-sm text-text-muted">Portfolio counts and CSV usage summaries</span></a></li>
                        </ul>
                    </div>
                </div>
                <div class="md:col-span-4 bg-plate border border-border p-6 flex flex-col justify-between">
                    <div>
                        <p class="text-xs tracking-label text-text-faint case-label">Concept Demo</p>
                        <p class="mt-2 font-display text-lg font-heading">NVIDIA NIM Endpoint Explorer</p>
                        <p class="mt-1 text-sm text-text-muted">See how an inference endpoint is documented before calling it.</p>
                    </div>
                    <a href="{{ route('nim-demo') }}" class="mt-4 inline-flex items-center gap-2 text-sm text-link hover:underline">Open NIM demo &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Mega Menu: Use Cases -->
        <div v-show="openMega === 'use-cases'" v-cloak class="absolute inset-x-0 top-full border-y border-border bg-surface text-text shadow-xl">
            <div class="mx-auto w-full max-w-shell px-margin py-10 grid grid-cols-1 gap-8 md:grid-cols-12">
                <div class="md:col-span-8 grid gap-8 sm:grid-cols-2">
                    <div>
                        <p class="border-b border-text pb-2 text-xs tracking-label text-text-faint case-label mb-3">Engineering</p>
                        <ul class="divide-y divide-border">
                            <li><a href="{{ route('use-cases.show', 'api-developers') }}" class="block py-3 hover:text-link"><span class="font-strong block">API Developers</span><span class="text-sm text-text-muted">Keep endpoint contracts and versions aligned</span></a></li>
                            <li><a href="{{ route('use-cases.show', 'integration-engineers') }}" class="block py-3 hover:text-link"><span class="font-strong block">Integration Engineers</span><span class="text-sm text-text-muted">Track cross-system projects and issues</span></a></li>
                        </ul>
                    </div>
                    <div>
                        <p class="border-b border-text pb-2 text-xs tracking-label text-text-faint case-label mb-3">Organizations</p>
                        <ul class="divide-y divide-border">
                            <li><a href="{{ route('use-cases.show', 'platform-teams') }}" class="block py-3 hover:text-link"><span class="font-strong block">Platform Teams</span><span class="text-sm text-text-muted">Maintain visibility across workspaces</span></a></li>
                            <li><a href="{{ route('use-cases.show', 'saas-companies') }}" class="block py-3 hover:text-link"><span class="font-strong block">SaaS Companies</span><span class="text-sm text-text-muted">Review releases with a clear audit record</span></a></li>
                        </ul>
                    </div>
                </div>
                <div class="md:col-span-4 bg-plate border border-border p-6 flex flex-col justify-between">
                    <div>
                        <p class="text-xs tracking-label text-text-faint case-label">Platform</p>
                        <p class="mt-2 font-display text-lg font-heading">Explore the platform</p>
                        <p class="mt-1 text-sm text-text-muted">See how Daxivo organizes APIs, integrations, and release reviews.</p>
                    </div>
                    <a href="{{ route('platform') }}" class="mt-4 inline-flex items-center gap-2 text-sm text-link hover:underline">View platform &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Mega Menu: Resources -->
        <div v-show="openMega === 'resources'" v-cloak class="absolute inset-x-0 top-full border-y border-border bg-surface text-text shadow-xl">
            <div class="mx-auto w-full max-w-shell px-margin py-10 grid grid-cols-1 gap-8 md:grid-cols-12">
                <div class="md:col-span-8 grid gap-8 sm:grid-cols-2">
                    <div>
                        <p class="border-b border-text pb-2 text-xs tracking-label text-text-faint case-label mb-3">Guides</p>
                        <ul class="divide-y divide-border">
                            <li><a href="{{ route('documentation') }}" class="block py-3 hover:text-link"><span class="font-strong block">Documentation</span><span class="text-sm text-text-muted">Getting started, roles, APIs, endpoints, versions</span></a></li>
                            <li><a href="{{ route('blog') }}" class="block py-3 hover:text-link"><span class="font-strong block">Blog</span><span class="text-sm text-text-muted">Insights on AI-powered API governance and delivery</span></a></li>
                            <li><a href="{{ route('technology-showcase') }}" class="block py-3 hover:text-link"><span class="font-strong block">Technology Showcase</span><span class="text-sm text-text-muted">Ecosystem context around inference microservices</span></a></li>
                        </ul>
                    </div>
                    <div>
                        <p class="border-b border-text pb-2 text-xs tracking-label text-text-faint case-label mb-3">Reference</p>
                        <ul class="divide-y divide-border">
                            <li><a href="{{ route('faqs') }}" class="block py-3 hover:text-link"><span class="font-strong block">FAQs</span><span class="text-sm text-text-muted">Scope, credentials, roles, specification files</span></a></li>
                            <li><a href="{{ route('nim-demo') }}" class="block py-3 hover:text-link"><span class="font-strong block">NIM Demo</span><span class="text-sm text-text-muted">Simulated endpoint explorer</span></a></li>
                        </ul>
                    </div>
                </div>
                <div class="md:col-span-4 bg-plate border border-border p-6 flex flex-col justify-between">
                    <div>
                        <p class="text-xs tracking-label text-text-faint case-label">Getting started</p>
                        <p class="mt-2 font-display text-lg font-heading">Documentation</p>
                        <p class="mt-1 text-sm text-text-muted">Learn how to register an API, document endpoints, and create a version.</p>
                    </div>
                    <a href="{{ route('documentation') }}" class="mt-4 inline-flex items-center gap-2 text-sm text-link hover:underline">Read docs &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Mega Menu: Company -->
        <div v-show="openMega === 'company'" v-cloak class="absolute inset-x-0 top-full border-y border-border bg-surface text-text shadow-xl">
            <div class="mx-auto w-full max-w-shell px-margin py-10 grid grid-cols-1 gap-8 md:grid-cols-12">
                <div class="md:col-span-8 grid gap-8 sm:grid-cols-2">
                    <div>
                        <p class="border-b border-text pb-2 text-xs tracking-label text-text-faint case-label mb-3">Organization</p>
                        <ul class="divide-y divide-border">
                            <li><a href="{{ route('about') }}" class="block py-3 hover:text-link"><span class="font-strong block">About</span><span class="text-sm text-text-muted">Daxivo Analytics Solutions, founded 29 May 2023</span></a></li>
                            <li><a href="{{ route('careers') }}" class="block py-3 hover:text-link"><span class="font-strong block">Careers</span><span class="text-sm text-text-muted">Current openings and contact</span></a></li>
                        </ul>
                    </div>
                    <div>
                        <p class="border-b border-text pb-2 text-xs tracking-label text-text-faint case-label mb-3">Connect</p>
                        <ul class="divide-y divide-border">
                            <li><a href="{{ route('contact') }}" class="block py-3 hover:text-link"><span class="font-strong block">Contact</span><span class="text-sm text-text-muted">Request a demo or reach our team</span></a></li>
                            <li><a href="{{ route('legal.show', 'privacy') }}" class="block py-3 hover:text-link"><span class="font-strong block">Legal</span><span class="text-sm text-text-muted">Privacy, Terms, Cookies, Accessibility</span></a></li>
                        </ul>
                    </div>
                </div>
                <div class="md:col-span-4 bg-plate border border-border p-6 flex flex-col justify-between">
                    <div>
                        <p class="text-xs tracking-label text-text-faint case-label">Plans</p>
                        <p class="mt-2 font-display text-lg font-heading">Starter, Team, Enterprise</p>
                        <p class="mt-1 text-sm text-text-muted">Compare workspace capacity and governance options.</p>
                    </div>
                    <a href="{{ route('plans') }}" class="mt-4 inline-flex items-center gap-2 text-sm text-link hover:underline">View plans &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div v-show="mobileOpen" v-cloak class="xl:hidden border-t border-border bg-surface px-margin py-6">
            <div class="grid gap-1 text-base">
                <a href="{{ route('platform') }}" class="py-2.5 border-b border-border">Platform</a>
                <a href="{{ route('products.show', 'api-portfolio') }}" class="py-2.5 border-b border-border">Products</a>
                <a href="{{ route('use-cases.show', 'api-developers') }}" class="py-2.5 border-b border-border">Use Cases</a>
                <a href="{{ route('documentation') }}" class="py-2.5 border-b border-border">Documentation</a>
                <a href="{{ route('blog') }}" class="py-2.5 border-b border-border">Blog</a>
                <a href="{{ route('nim-demo') }}" class="py-2.5 border-b border-border">NIM Demo</a>
                <a href="{{ route('plans') }}" class="py-2.5 border-b border-border">Plans</a>
                <a href="{{ route('about') }}" class="py-2.5 border-b border-border">About</a>
                <a href="{{ route('login') }}" class="py-2.5 border-b border-border">Sign in</a>
                <a href="{{ route('contact') }}" class="mt-4 inline-flex justify-center bg-accent px-5 py-3 text-on-accent">Request a demo</a>
            </div>
        </div>
    </header>
</div>
@else
<!-- Minimal Header for NIM Demo -->
<header class="z-30 w-full sticky top-0 border-b border-border bg-surface text-text">
    <div class="mx-auto w-full max-w-shell px-margin flex h-16 items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5" aria-label="Daxivo — home">
            <svg width="24" height="24" viewBox="0 0 7 7" class="shrink-0" aria-hidden="true">
                <rect x="0" y="0" width="3" height="3" class="fill-accent"></rect>
                <rect x="4" y="0" width="3" height="3" class="fill-text opacity-35"></rect>
                <rect x="0" y="4" width="3" height="3" class="fill-text opacity-35"></rect>
                <rect x="4" y="4" width="3" height="3" class="fill-text"></rect>
            </svg>
            <span class="font-display font-wordmark tracking-wordmark text-xl text-text">Daxivo</span>
        </a>
        <nav aria-label="Demo navigation" class="hidden md:flex items-center gap-6 text-sm text-text-muted">
            <a href="#explorer" class="hover:text-link">Explorer</a>
            <a href="#what-is-nim" class="hover:text-link">What NIM is</a>
            <a href="#in-daxivo" class="hover:text-link">In Daxivo</a>
            <a href="#faq" class="hover:text-link">FAQ</a>
        </nav>
        <a href="{{ route('contact') }}" class="bg-accent px-5 py-2.5 text-sm text-on-accent hover:bg-accent-hover">Request a demo</a>
    </div>
</header>
@endif

<main id="main" class="flex-1">
    @yield('content')
</main>

<!-- Footer -->
<footer class="bg-ink text-on-ink border-t border-ink-line">
    <!-- Pre-Footer Conversion & Trust Strip -->
    <div class="border-b border-ink-line">
        <div class="mx-auto w-full max-w-shell px-margin py-8 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="space-y-1">
                <p class="font-display text-lg font-heading text-on-ink">Manage Your APIs with Confidence</p>
                <p class="text-sm text-on-ink-muted">Bring your API information, documentation, and updates together in Daxivo API Nexus. Keep everything organized and make daily management easier.</p>
            </div>
            <div class="flex flex-wrap gap-3 shrink-0">
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-accent px-5 py-2.5 text-sm font-medium text-on-accent hover:bg-accent-hover transition-quiet">
                    <span>Request a demo</span>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </a>
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 border border-ink-line px-5 py-2.5 text-sm font-medium text-on-ink hover:border-link transition-quiet">
                    <span>Open Daxivo Console</span>
                </a>
            </div>
        </div>
    </div>

    <div class="mx-auto w-full max-w-shell px-margin py-16">
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
            <div class="lg:col-span-4 space-y-5">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    <svg width="22" height="22" viewBox="0 0 7 7" class="shrink-0" aria-hidden="true">
                        <rect x="0" y="0" width="3" height="3" class="fill-accent"></rect>
                        <rect x="4" y="0" width="3" height="3" class="fill-on-ink opacity-35"></rect>
                        <rect x="0" y="4" width="3" height="3" class="fill-on-ink opacity-35"></rect>
                        <rect x="4" y="4" width="3" height="3" class="fill-on-ink"></rect>
                    </svg>
                    <span class="font-display font-wordmark text-lg">Daxivo</span>
                </a>
                <p class="text-sm text-on-ink-muted leading-relaxed max-w-sm">
                    The AI-powered API governance platform for engineering and product teams that treat APIs as core business infrastructure.
                </p>
                <div class="flex flex-wrap gap-2 text-xs text-on-ink-muted">
                    <span class="border border-ink-line px-2.5 py-1">Encrypted Configs</span>
                    <span class="border border-ink-line px-2.5 py-1">5-Role Policy Gate</span>
                    <span class="border border-ink-line px-2.5 py-1">Audit Trail</span>
                </div>
                <p class="text-xs text-on-ink-muted leading-relaxed pt-1">
                    Daxivo Analytics Solutions (Pvt) Ltd<br>
                    No. 33, Station Road, Matara, 81000, Sri Lanka
                </p>
            </div>

            <nav aria-label="Footer" class="lg:col-span-8 grid grid-cols-2 gap-8 sm:grid-cols-3 lg:grid-cols-5">
                <div class="flex flex-col gap-3">
                    <a href="{{ route('platform') }}" class="text-sm font-wordmark text-on-ink hover:text-link">Platform</a>
                    <ul class="flex flex-col gap-2.5 text-sm text-on-ink-muted">
                        <li><a href="{{ route('platform') }}" class="hover:text-on-ink transition-quiet">Daxivo Console</a></li>
                        <li><a href="{{ route('security') }}" class="hover:text-on-ink transition-quiet">Security &amp; Governance</a></li>
                        <li><a href="{{ route('plans') }}" class="hover:text-on-ink transition-quiet">Plans &amp; Pricing</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-on-ink transition-quiet">Sign in</a></li>
                    </ul>
                </div>
                <div class="flex flex-col gap-3">
                    <a href="{{ route('products.show', 'api-portfolio') }}" class="text-sm font-wordmark text-on-ink hover:text-link">Products</a>
                    <ul class="flex flex-col gap-2.5 text-sm text-on-ink-muted">
                        <li><a href="{{ route('products.show', 'api-portfolio') }}" class="hover:text-on-ink transition-quiet">API Portfolio</a></li>
                        <li><a href="{{ route('products.show', 'endpoint-documentation') }}" class="hover:text-on-ink transition-quiet">Endpoint Docs</a></li>
                        <li><a href="{{ route('products.show', 'versions') }}" class="hover:text-on-ink transition-quiet">Version History</a></li>
                        <li><a href="{{ route('products.show', 'integrations') }}" class="hover:text-on-ink transition-quiet">Integrations</a></li>
                        <li><a href="{{ route('products.show', 'testing-releases') }}" class="hover:text-on-ink transition-quiet">Testing &amp; Releases</a></li>
                        <li><a href="{{ route('products.show', 'reports') }}" class="hover:text-on-ink transition-quiet">Usage &amp; Reports</a></li>
                    </ul>
                </div>
                <div class="flex flex-col gap-3">
                    <a href="{{ route('use-cases.show', 'api-developers') }}" class="text-sm font-wordmark text-on-ink hover:text-link">Solutions</a>
                    <ul class="flex flex-col gap-2.5 text-sm text-on-ink-muted">
                        <li><a href="{{ route('use-cases.show', 'api-developers') }}" class="hover:text-on-ink transition-quiet">API Developers</a></li>
                        <li><a href="{{ route('use-cases.show', 'integration-engineers') }}" class="hover:text-on-ink transition-quiet">Integration Teams</a></li>
                        <li><a href="{{ route('use-cases.show', 'platform-teams') }}" class="hover:text-on-ink transition-quiet">Platform Teams</a></li>
                        <li><a href="{{ route('use-cases.show', 'saas-companies') }}" class="hover:text-on-ink transition-quiet">SaaS Companies</a></li>
                    </ul>
                </div>
                <div class="flex flex-col gap-3">
                    <a href="{{ route('documentation') }}" class="text-sm font-wordmark text-on-ink hover:text-link">Resources</a>
                    <ul class="flex flex-col gap-2.5 text-sm text-on-ink-muted">
                        <li><a href="{{ route('documentation') }}" class="hover:text-on-ink transition-quiet">Documentation</a></li>
                        <li><a href="{{ route('blog') }}" class="hover:text-on-ink transition-quiet">Insights &amp; Blog</a></li>
                        <li><a href="{{ route('technology-showcase') }}" class="hover:text-on-ink transition-quiet">Tech Showcase</a></li>
                        <li><a href="{{ route('faqs') }}" class="hover:text-on-ink transition-quiet">FAQs</a></li>
                        <li><a href="{{ route('nim-demo') }}" class="hover:text-on-ink transition-quiet">NIM Explorer</a></li>
                    </ul>
                </div>
                <div class="flex flex-col gap-3">
                    <a href="{{ route('about') }}" class="text-sm font-wordmark text-on-ink hover:text-link">Company</a>
                    <ul class="flex flex-col gap-2.5 text-sm text-on-ink-muted">
                        <li><a href="{{ route('about') }}" class="hover:text-on-ink transition-quiet">About Daxivo</a></li>
                        <li><a href="{{ route('careers') }}" class="hover:text-on-ink transition-quiet">Careers</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-on-ink transition-quiet">Request a demo</a></li>
                        <li><a href="{{ route('legal.show', 'privacy') }}" class="hover:text-on-ink transition-quiet">Privacy &amp; Legal</a></li>
                    </ul>
                </div>
            </nav>
        </div>
    </div>
    <div class="border-t border-ink-line">
        <div class="mx-auto w-full max-w-shell px-margin flex flex-col gap-4 py-6 text-xs text-on-ink-muted lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-wrap items-center gap-4">
                <span>&copy; {{ date('Y') }} Daxivo Analytics Solutions (Pvt) Ltd</span>
                <span class="inline-flex items-center gap-1.5 text-emerald-400">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    <span>Daxivo Console · Policy-Enforced Governance</span>
                </span>
            </div>
            <nav aria-label="Legal links" class="flex flex-wrap gap-x-6 gap-y-2">
                <a href="{{ route('legal.show', 'privacy') }}" class="hover:text-on-ink transition-quiet">Privacy</a>
                <a href="{{ route('legal.show', 'terms') }}" class="hover:text-on-ink transition-quiet">Terms</a>
                <a href="{{ route('legal.show', 'cookies') }}" class="hover:text-on-ink transition-quiet">Cookies</a>
                <a href="{{ route('legal.show', 'accessibility') }}" class="hover:text-on-ink transition-quiet">Accessibility</a>
            </nav>
        </div>
    </div>
</footer>
@stack('scripts')
</body>
</html>
