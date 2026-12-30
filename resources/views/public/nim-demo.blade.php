@extends('layouts.public', ['minimalHeader' => true])

@section('title', 'Daxivo Endpoint Explorer — AI Inference & NVIDIA NIM Governance')
@section('meta_description', 'Explore how engineering teams govern NVIDIA NIM inference APIs, validate contracts, mask credentials, and approve releases inside Daxivo Console.')

@section('content')
<!-- Hero -->
<section class="relative overflow-hidden border-b border-border bg-bg py-16 lg:py-20">
    <div class="mx-auto w-full max-w-shell px-margin">
        <div class="grid gap-10 lg:grid-cols-12 lg:items-center">
            <div class="lg:col-span-8 space-y-5">
                <div class="inline-flex items-center gap-2 text-xs tracking-label text-link case-label">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    <span>Daxivo Endpoint Explorer · AI Inference Governance</span>
                </div>
                <h1 class="font-display text-4xl sm:text-5xl font-heading tracking-heading">
                    Enterprise Governance for NVIDIA NIM &amp; AI Inference APIs.
                </h1>
                <p class="text-base sm:text-lg text-text-muted max-w-3xl leading-relaxed">
                    Standardize model endpoint contracts, isolate environment credentials with AES-256 secret references, validate latency SLAs, and enforce reviewer sign-off before inference services reach production.
                </p>
                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="{{ auth()->check() ? route('app.dashboard') : route('login') }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 bg-accent px-5 py-3 text-sm font-medium text-on-accent hover:bg-accent-hover transition-quiet">
                        <span>{{ auth()->check() ? 'Go to Dashboard' : 'Open Daxivo Console' }}</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                    </a>
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 border border-border-strong bg-surface px-5 py-3 text-sm font-medium text-text hover:border-link transition-quiet">
                        Request Architecture Walkthrough
                    </a>
                </div>
            </div>
            <div class="lg:col-span-4 border border-border bg-surface p-6 space-y-4 text-sm">
                <div class="text-xs font-semibold uppercase tracking-widest text-link">Runtime Standards</div>
                <div class="space-y-3">
                    <div class="flex items-center justify-between border-b border-border pb-2.5">
                        <span class="text-text-muted">Spec Standard</span>
                        <span class="font-mono text-xs font-semibold text-text">OpenAPI 3.1 / YAML</span>
                    </div>
                    <div class="flex items-center justify-between border-b border-border pb-2.5">
                        <span class="text-text-muted">Auth Isolation</span>
                        <span class="font-mono text-xs font-semibold text-emerald-400">AES-256 Secret Ref</span>
                    </div>
                    <div class="flex items-center justify-between border-b border-border pb-2.5">
                        <span class="text-text-muted">Release Gate</span>
                        <span class="font-mono text-xs font-semibold text-text">5-Role RBAC Sign-Off</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-text-muted">Audit Trail</span>
                        <span class="font-mono text-xs font-semibold text-text">Immutable Event Log</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Interactive Endpoint & Governance Workbench (Vue.js) -->
<section id="explorer" class="border-b border-border bg-bg-subtle py-16">
    <div id="daxivo-nim-app" class="mx-auto w-full max-w-shell px-margin space-y-6">
        <div class="border border-border bg-surface p-6 sm:p-8 space-y-6">
            <!-- Top Controls: Endpoints + Environment -->
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border pb-5">
                <div class="flex flex-wrap gap-2">
                    <button v-for="(ep, key) in endpoints" :key="key" type="button"
                            @click="selectEndpoint(key)"
                            :class="currentEndpoint === key ? 'bg-accent text-on-accent border-accent' : 'bg-bg text-text border-border hover:border-link'"
                            class="px-4 py-2 text-sm font-medium border transition-quiet">
                        @{{ ep.label }}
                    </button>
                </div>

                <div class="inline-flex items-center gap-2 text-xs">
                    <span class="text-text-muted">Environment:</span>
                    <button type="button" @click="environment = 'production'"
                            :class="environment === 'production' ? 'bg-emerald-500/15 text-emerald-400 border-emerald-500/40' : 'bg-bg text-text-muted border-border'"
                            class="px-3 py-1.5 border font-medium transition-quiet">Production</button>
                    <button type="button" @click="environment = 'staging'"
                            :class="environment === 'staging' ? 'bg-amber-500/15 text-amber-400 border-amber-500/40' : 'bg-bg text-text-muted border-border'"
                            class="px-3 py-1.5 border font-medium transition-quiet">Staging</button>
                </div>
            </div>

            <!-- Endpoint Header & Governance Badges -->
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div class="space-y-2">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="font-mono text-xs font-semibold px-2.5 py-1 bg-accent text-on-accent">@{{ activeEndpoint.method }}</span>
                        <code class="font-mono text-base sm:text-lg font-strong text-text">@{{ activeEndpoint.path }}</code>
                    </div>
                    <p class="text-sm text-text-muted max-w-3xl">@{{ activeEndpoint.summary }}</p>
                </div>
                <div class="flex flex-wrap gap-2 text-xs shrink-0">
                    <span class="border border-border bg-bg px-3 py-1.5 text-emerald-400 font-medium">@{{ activeEndpoint.version }}</span>
                    <span class="border border-border bg-bg px-3 py-1.5 text-text-muted">@{{ activeEndpoint.sla }}</span>
                    <span class="border border-border bg-bg px-3 py-1.5 text-link">@{{ activeEndpoint.authPolicy }}</span>
                </div>
            </div>

            <!-- Contract Parameters -->
            <div>
                <h2 class="text-xs tracking-label text-text-faint case-label mb-3">Request Contract Parameters</h2>
                <div class="overflow-x-auto border border-border">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-bg text-xs text-text-muted">
                            <tr>
                                <th class="px-4 py-2.5">Parameter</th>
                                <th class="px-4 py-2.5">Location</th>
                                <th class="px-4 py-2.5">Type</th>
                                <th class="px-4 py-2.5">Required</th>
                                <th class="px-4 py-2.5">Specification</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="activeEndpoint.parameters.length === 0">
                                <td colspan="5" class="px-4 py-3 text-text-muted">No request body or query parameters required.</td>
                            </tr>
                            <tr v-for="p in activeEndpoint.parameters" :key="p.name" class="border-t border-border">
                                <td class="px-4 py-2.5 font-mono text-xs text-text">@{{ p.name }}</td>
                                <td class="px-4 py-2.5 text-xs">@{{ p.location }}</td>
                                <td class="px-4 py-2.5 font-mono text-xs text-link">@{{ p.type }}</td>
                                <td class="px-4 py-2.5 text-xs">@{{ p.required }}</td>
                                <td class="px-4 py-2.5 text-xs text-text-muted">@{{ p.desc }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Integration Snippets + Response Contract -->
            <div class="grid gap-6 lg:grid-cols-2">
                <div class="space-y-3 min-w-0">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs tracking-label text-text-faint case-label">Client Integration</span>
                        <div class="flex items-center gap-2">
                            @foreach(['curl' => 'cURL', 'php' => 'PHP', 'python' => 'Python'] as $langKey => $langLabel)
                                <button type="button" @click="currentLang = '{{ $langKey }}'"
                                        :class="currentLang === '{{ $langKey }}' ? 'bg-text text-bg border-text' : 'bg-bg text-text border-border'"
                                        class="px-3 py-1 text-xs border transition-quiet">
                                    {{ $langLabel }}
                                </button>
                            @endforeach
                            <button type="button" @click="copyRequest()" class="px-3 py-1 text-xs border border-border bg-bg text-link hover:border-link transition-quiet">
                                @{{ copied ? 'Copied' : 'Copy' }}
                            </button>
                        </div>
                    </div>
                    <pre class="border border-border bg-bg p-4 text-xs overflow-x-auto leading-relaxed"><code>@{{ formattedRequest }}</code></pre>
                </div>

                <div class="space-y-3 min-w-0">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs tracking-label text-text-faint case-label">Response Contract &amp; Telemetry</span>
                        <span class="text-xs text-emerald-400 font-medium">Schema Verified</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <div v-for="m in activeEndpoint.metrics" :key="m.label" class="border border-border bg-bg p-3">
                            <div class="text-text-faint">@{{ m.label }}</div>
                            <div class="font-mono font-semibold text-text mt-0.5 truncate">@{{ m.value }}</div>
                        </div>
                    </div>
                    <pre v-if="showResponse" class="border border-border bg-bg p-4 text-xs overflow-x-auto leading-relaxed"><code>@{{ formattedResponse }}</code></pre>
                </div>
            </div>

            <!-- Governance Readiness Checklist & Release Action -->
            <div class="border-t border-border pt-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <ul class="flex flex-wrap gap-x-6 gap-y-2 text-xs text-text-muted">
                    <li v-for="item in activeEndpoint.checklist" :key="item" class="inline-flex items-center gap-1.5">
                        <span class="text-emerald-400">✓</span>
                        <span>@{{ item }}</span>
                    </li>
                </ul>
                <button type="button" @click="saveVersion()" class="shrink-0 bg-accent px-5 py-2.5 text-sm font-medium text-on-accent hover:bg-accent-hover transition-quiet">
                    Stage Release Candidate
                </button>
            </div>

            <div v-if="versionNote" v-cloak class="border border-emerald-500/40 bg-emerald-500/10 p-3.5 text-sm text-text">
                @{{ versionNote }}
            </div>
        </div>
    </div>
</section>

<!-- Enterprise AI Governance Pipeline -->
<section id="in-daxivo" class="border-b border-border bg-bg py-16">
    <div class="mx-auto w-full max-w-shell px-margin space-y-8">
        <div class="max-w-2xl space-y-2">
            <p class="text-xs tracking-label text-link case-label">Governance Architecture</p>
            <h2 class="font-display text-2xl sm:text-3xl font-heading">How Inference Microservices Are Governed in Daxivo</h2>
        </div>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4 text-sm">
            <div class="border border-border bg-surface p-6 space-y-2">
                <div class="text-xs font-semibold text-link">01 · Register</div>
                <div class="font-strong text-text">Model &amp; Endpoint Registry</div>
                <p class="text-text-muted leading-relaxed">Catalog every NIM container endpoint with owning squad, model identifier, and environment base URLs.</p>
            </div>
            <div class="border border-border bg-surface p-6 space-y-2">
                <div class="text-xs font-semibold text-link">02 · Isolate</div>
                <div class="font-strong text-text">Encrypted Secret References</div>
                <p class="text-text-muted leading-relaxed">Bind bearer tokens and API keys using AES-256 encrypted references so credentials never appear in documentation.</p>
            </div>
            <div class="border border-border bg-surface p-6 space-y-2">
                <div class="text-xs font-semibold text-link">03 · Version</div>
                <div class="font-strong text-text">Contract &amp; SLA Tracking</div>
                <p class="text-text-muted leading-relaxed">Document parameter updates, token limits, compatibility notes, and deprecation windows across model upgrades.</p>
            </div>
            <div class="border border-border bg-surface p-6 space-y-2">
                <div class="text-xs font-semibold text-link">04 · Approve</div>
                <div class="font-strong text-text">Reviewer Sign-Off &amp; Audit</div>
                <p class="text-text-muted leading-relaxed">Verify staging test outcomes and readiness checklists with formal role-based approvals in the audit trail.</p>
            </div>
        </div>
    </div>
</section>

<!-- NIM Ecosystem Context & CTA -->
<section class="bg-bg-subtle py-16">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-8 lg:grid-cols-12 items-center">
        <div class="lg:col-span-7 space-y-4">
            <h2 class="font-display text-2xl font-heading">Built for Teams Operating NVIDIA NIM at Scale</h2>
            <p class="text-sm text-text-muted leading-relaxed">
                NVIDIA NIM packages optimized inference microservices with standardized REST endpoints for language, embedding, and retrieval models. Daxivo Console complements your inference runtime by giving platform, security, and product teams one governed system of record for contracts, specs, and release approvals.
            </p>
            <div class="flex flex-wrap gap-4 pt-1 text-sm">
                <a href="https://docs.nvidia.com/nim/" target="_blank" rel="noopener noreferrer" class="text-link hover:underline">NVIDIA NIM Documentation &rarr;</a>
                <a href="{{ route('products.index') }}" class="text-link hover:underline">Explore Daxivo Console Modules &rarr;</a>
            </div>
        </div>
        <div class="lg:col-span-5 border border-border bg-surface p-8 space-y-5">
            <h3 class="font-display text-xl font-heading">Ready to Govern Your AI APIs?</h3>
            <p class="text-sm text-text-muted leading-relaxed">Launch Daxivo Console to register endpoints, upload OpenAPI specifications, and track release readiness across your engineering squads.</p>
            <div class="flex flex-wrap gap-3">
                <a href="{{ auth()->check() ? route('app.dashboard') : route('login') }}" target="_blank" rel="noopener noreferrer" class="bg-accent px-5 py-2.5 text-sm font-medium text-on-accent hover:bg-accent-hover transition-quiet">
                    {{ auth()->check() ? 'Go to Dashboard' : 'Open Daxivo Console' }}
                </a>
                <a href="{{ route('contact') }}" class="border border-border-strong bg-bg px-5 py-2.5 text-sm font-medium text-text hover:border-link transition-quiet">
                    Request a walkthrough
                </a>
            </div>
            <p class="text-[11px] text-text-faint pt-2 border-t border-border">NVIDIA and NIM are trademarks of NVIDIA Corporation. No partnership or endorsement is implied.</p>
        </div>
    </div>
</section>
@endsection
