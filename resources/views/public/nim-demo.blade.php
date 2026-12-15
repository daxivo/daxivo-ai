@extends('layouts.public', ['minimalHeader' => true])

@section('title', 'Daxivo Endpoint Explorer — NIM Concept Demo')
@section('meta_description', 'Simulated concept demo showing how a team can document an NVIDIA NIM inference endpoint in Daxivo.')

@section('content')
<!-- Hero -->
<section class="border-b border-border bg-bg py-16 lg:py-20">
    <div class="mx-auto w-full max-w-shell px-margin">
        <div class="max-w-4xl space-y-4">
            <p class="text-xs tracking-label text-text-faint case-label">Daxivo Endpoint Explorer · Concept Demo</p>
            <h1 class="font-display text-4xl sm:text-5xl font-heading tracking-heading">Document an inference endpoint before you call it.</h1>
            <p class="text-base text-text-muted">Inspect how an inference endpoint, its parameters, sample requests, and version notes are structured in Daxivo.</p>
        </div>
    </div>
</section>

<!-- Interactive Demo Panel (Vue.js) -->
<section id="explorer" class="border-b border-border bg-bg-subtle py-16">
    <div id="daxivo-nim-app" class="mx-auto w-full max-w-shell px-margin space-y-6">
        <div class="border border-link bg-surface px-4 py-3 text-sm font-strong text-text flex flex-wrap items-center justify-between gap-2">
            <span>Simulated demo. No NVIDIA service is called.</span>
            <span class="text-xs text-text-muted">Local browser state only</span>
        </div>

        <div class="border border-border bg-surface p-6 space-y-6">
            <div class="flex flex-wrap gap-2">
                <button v-for="(ep, key) in endpoints" :key="key" type="button"
                        @click="selectEndpoint(key)"
                        :class="currentEndpoint === key ? 'bg-accent text-on-accent border-accent' : 'bg-bg text-text border-border hover:border-link'"
                        class="px-4 py-2 text-sm font-medium border transition-quiet">
                    @{{ ep.label }}
                </button>
            </div>

            <div class="border-t border-border pt-5 space-y-2">
                <div class="flex items-center gap-3">
                    <span class="font-mono text-xs font-semibold px-2.5 py-1 bg-accent text-on-accent">@{{ activeEndpoint.method }}</span>
                    <code class="font-mono text-base font-strong">@{{ activeEndpoint.path }}</code>
                </div>
                <p class="text-sm text-text-muted">@{{ activeEndpoint.summary }}</p>
            </div>

            <div>
                <h2 class="text-xs tracking-label text-text-faint case-label mb-3">Parameters</h2>
                <div class="overflow-x-auto border border-border">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-bg text-xs text-text-muted">
                            <tr>
                                <th class="px-4 py-2.5">Name</th>
                                <th class="px-4 py-2.5">In</th>
                                <th class="px-4 py-2.5">Type</th>
                                <th class="px-4 py-2.5">Required</th>
                                <th class="px-4 py-2.5">Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="activeEndpoint.parameters.length === 0">
                                <td colspan="5" class="px-4 py-3 text-text-muted">No parameters required.</td>
                            </tr>
                            <tr v-for="p in activeEndpoint.parameters" :key="p.name" class="border-t border-border">
                                <td class="px-4 py-2.5 font-mono text-xs">@{{ p.name }}</td>
                                <td class="px-4 py-2.5 text-xs">@{{ p.location }}</td>
                                <td class="px-4 py-2.5 text-xs">@{{ p.type }}</td>
                                <td class="px-4 py-2.5 text-xs">@{{ p.required }}</td>
                                <td class="px-4 py-2.5 text-xs text-text-muted">@{{ p.desc }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs tracking-label text-text-faint case-label">Sample request</span>
                    <div class="flex gap-2">
                        @foreach(['curl' => 'curl', 'php' => 'PHP', 'python' => 'Python'] as $langKey => $langLabel)
                            <button type="button" @click="currentLang = '{{ $langKey }}'"
                                    :class="currentLang === '{{ $langKey }}' ? 'bg-text text-bg border-text' : 'bg-bg text-text border-border'"
                                    class="px-3 py-1 text-xs border transition-quiet">
                                {{ $langLabel }}
                            </button>
                        @endforeach
                    </div>
                </div>
                <pre class="border border-border bg-bg p-4 text-xs overflow-x-auto"><code>@{{ activeEndpoint.requests[currentLang] }}</code></pre>
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="button" @click="showResponse = true" class="bg-accent px-5 py-2.5 text-sm font-medium text-on-accent hover:bg-accent-hover transition-quiet">
                    Show sample response
                </button>
                <button type="button" @click="saveVersion()" class="border border-border-strong bg-bg px-5 py-2.5 text-sm font-medium text-text hover:border-link transition-quiet">
                    Save as version 1.1
                </button>
            </div>

            <div v-if="versionNote" v-cloak class="border border-link bg-bg p-3 text-sm text-text">
                @{{ versionNote }}
            </div>

            <div v-if="showResponse" v-cloak class="space-y-2">
                <div class="text-xs tracking-label text-text-faint case-label">Fixed local sample response</div>
                <pre class="border border-border bg-bg p-4 text-xs overflow-x-auto"><code>@{{ formattedResponse }}</code></pre>
            </div>
        </div>
    </div>
</section>

<!-- What NIM is -->
<section id="what-is-nim" class="border-b border-border bg-bg py-16">
    <div class="mx-auto w-full max-w-shell px-margin">
        <div class="max-w-3xl space-y-4">
            <h2 class="font-display text-2xl font-heading">What NVIDIA NIM is</h2>
            <p class="text-sm text-text-muted leading-relaxed">NVIDIA NIM provides packaged inference microservices with standard APIs for supported models. Teams running NIM instances still need internal records of which endpoints are exposed, what parameters are expected, and which version is approved for integration.</p>
            <a href="https://docs.nvidia.com/nim/" target="_blank" rel="noopener noreferrer" class="inline-block text-sm text-link hover:underline">Read NVIDIA NIM documentation &rarr;</a>
        </div>
    </div>
</section>

<!-- How it sits in Daxivo -->
<section id="in-daxivo" class="border-b border-border bg-bg-subtle py-16">
    <div class="mx-auto w-full max-w-shell px-margin space-y-6">
        <h2 class="font-display text-2xl font-heading">How this record sits in Daxivo</h2>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4 text-sm">
            <div class="border border-border bg-surface p-6"><div class="font-strong">1. API</div><p class="mt-1.5 text-text-muted">Registered with owner, category, and base URL reference.</p></div>
            <div class="border border-border bg-surface p-6"><div class="font-strong">2. Endpoint</div><p class="mt-1.5 text-text-muted">Method, path, parameters, and authentication requirement.</p></div>
            <div class="border border-border bg-surface p-6"><div class="font-strong">3. Version</div><p class="mt-1.5 text-text-muted">Release notes, compatibility notes, and deprecation status.</p></div>
            <div class="border border-border bg-surface p-6"><div class="font-strong">4. Test case</div><p class="mt-1.5 text-text-muted">Expected response and user-entered verification result.</p></div>
        </div>
    </div>
</section>

<!-- FAQ & CTA -->
<section id="faq" class="bg-bg py-16">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-8 lg:grid-cols-2">
        <div class="space-y-4">
            <h2 class="font-display text-2xl font-heading">Demo FAQs</h2>
            <div class="border border-border bg-surface p-5 space-y-1.5 text-sm">
                <div class="font-strong">Does this page call an NVIDIA API?</div>
                <p class="text-text-muted">No. All responses are fixed local JSON examples. No API keys or outbound requests are used.</p>
            </div>
            <div class="border border-border bg-surface p-5 space-y-1.5 text-sm">
                <div class="font-strong">Is "Save as version 1.1" stored on the server?</div>
                <p class="text-text-muted">No. In this public concept demo, the note is shown in browser memory only.</p>
            </div>
            <div class="border border-border bg-surface p-5 space-y-1.5 text-sm">
                <div class="font-strong">Is Daxivo integrated with NVIDIA NIM?</div>
                <p class="text-text-muted">No. This page illustrates how a team can document NIM-style endpoints inside Daxivo.</p>
            </div>
        </div>
        <div class="border border-border bg-surface p-8 flex flex-col justify-between space-y-6">
            <div class="space-y-3">
                <h2 class="font-display text-2xl font-heading">Explore the full workspace</h2>
                <p class="text-sm text-text-muted leading-relaxed">Request a demo to see API portfolios, specification uploads, integration tasks, and release approvals.</p>
                <p class="text-xs text-text-faint pt-2">NVIDIA and related marks are trademarks of NVIDIA Corporation. No partnership or endorsement is implied.</p>
            </div>
            <a href="{{ route('contact') }}" class="self-start bg-accent px-6 py-3 text-base font-medium text-on-accent hover:bg-accent-hover transition-quiet">Request a demo</a>
        </div>
    </div>
</section>
@endsection
