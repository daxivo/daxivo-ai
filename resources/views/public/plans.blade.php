@extends('layouts.public')

@php($navActive = 'plans')
@section('title', 'Plans — Daxivo & Daxivo Console')
@section('meta_description', 'Compare Starter, Team, and Enterprise plans for Daxivo and Daxivo Console.')

@section('content')
<section class="border-b border-border bg-bg py-20">
    <div class="mx-auto w-full max-w-shell px-margin">
        <div class="max-w-3xl space-y-4">
            <p class="text-xs tracking-label text-link case-label">Plans · Daxivo Console</p>
            <h1 class="font-display text-4xl sm:text-5xl font-heading tracking-heading">Structured for small squads and multi-team organizations.</h1>
            <p class="text-lg text-text-muted">All plans include AI-assisted documentation workflows and role-based governance in Daxivo Console.</p>
        </div>

        @if(request('checkout') === 'success')
            <div class="mt-6 border border-emerald-500/40 bg-emerald-500/10 p-4 text-sm text-text">
                Thank you! Your Stripe subscription checkout completed. Our team will finalize your workspace upgrade shortly.
            </div>
        @elseif(request('checkout') === 'cancelled')
            <div class="mt-6 border border-amber-500/40 bg-amber-500/10 p-4 text-sm text-text">
                Stripe checkout was cancelled. You can choose a plan below or request a guided walkthrough.
            </div>
        @endif

        @if($errors->any())
            <div class="mt-6 border border-rose-500/40 bg-rose-500/10 p-4 text-sm text-text">
                {{ $errors->first() }}
            </div>
        @endif
    </div>
</section>

<section class="border-b border-border bg-bg-subtle py-16">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-6 md:grid-cols-3">
        @foreach([
            ['slug' => 'starter', 'name' => 'Starter', 'price' => '$49 / mo', 'apis' => 'Up to 15 APIs', 'users' => 'Up to 10 users', 'projects' => 'Up to 5 integration projects', 'gov' => 'Standard role access & audit log in Daxivo Console', 'stripe' => true],
            ['slug' => 'team', 'name' => 'Team', 'price' => '$199 / mo', 'apis' => 'Up to 100 APIs', 'users' => 'Up to 50 users', 'projects' => 'Unlimited integration projects', 'gov' => 'Full 5-role governance, CSV reports & release approvals', 'stripe' => true],
            ['slug' => 'enterprise', 'name' => 'Enterprise', 'price' => 'Custom pricing', 'apis' => 'Unlimited APIs', 'users' => 'Unlimited users', 'projects' => 'Multiple workspaces & environments', 'gov' => 'Dedicated onboarding & custom governance review', 'stripe' => false],
        ] as $plan)
            <div class="border border-border bg-surface p-8 flex flex-col justify-between space-y-6 {{ $plan['slug'] === 'team' ? 'ring-1 ring-accent' : '' }}">
                <div class="space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="font-display text-2xl font-heading">{{ $plan['name'] }}</h2>
                        @if($plan['slug'] === 'team')
                            <span class="text-xs font-medium px-2.5 py-0.5 border border-border bg-bg text-link">Most Popular</span>
                        @endif
                    </div>
                    <p class="text-xl font-strong text-link">{{ $plan['price'] }}</p>
                    <ul class="space-y-2 text-sm text-text-muted border-t border-border pt-4">
                        <li>✓ {{ $plan['apis'] }}</li>
                        <li>✓ {{ $plan['users'] }}</li>
                        <li>✓ {{ $plan['projects'] }}</li>
                        <li>✓ {{ $plan['gov'] }}</li>
                    </ul>
                </div>

                @if($plan['stripe'])
                    <form method="POST" action="{{ route('plans.checkout') }}" target="_blank">
                        @csrf
                        <input type="hidden" name="plan" value="{{ $plan['slug'] }}">
                        <button type="submit" class="w-full inline-flex justify-center bg-accent px-5 py-3 text-sm font-medium text-on-accent hover:bg-accent-hover transition-quiet">
                            Subscribe with Stripe
                        </button>
                    </form>
                @else
                    <a href="{{ route('contact') }}" target="_blank" rel="noopener noreferrer" class="inline-flex justify-center border border-border-strong bg-bg px-5 py-3 text-sm font-medium text-text hover:border-link transition-quiet">
                        Request a demo
                    </a>
                @endif
            </div>
        @endforeach
    </div>
</section>

<!-- Detailed Feature Comparison Table -->
<section class="border-b border-border bg-bg py-16">
    <div class="mx-auto w-full max-w-shell px-margin space-y-6">
        <div class="space-y-2">
            <p class="text-xs tracking-label text-link case-label">Feature Matrix</p>
            <h2 class="font-display text-2xl sm:text-3xl font-heading">Compare Plan Capabilities</h2>
        </div>

        <div class="overflow-x-auto border border-border bg-surface">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="border-b border-border bg-bg-subtle text-text">
                        <th class="px-5 py-4 font-semibold">Capability</th>
                        <th class="px-5 py-4 font-semibold">Starter</th>
                        <th class="px-5 py-4 font-semibold">Team</th>
                        <th class="px-5 py-4 font-semibold">Enterprise</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border text-text-muted">
                    <tr><td class="px-5 py-3.5 text-text font-medium">Registered APIs</td><td class="px-5 py-3.5">Up to 15</td><td class="px-5 py-3.5">Up to 100</td><td class="px-5 py-3.5">Unlimited</td></tr>
                    <tr><td class="px-5 py-3.5 text-text font-medium">Workspace Members</td><td class="px-5 py-3.5">Up to 10</td><td class="px-5 py-3.5">Up to 50</td><td class="px-5 py-3.5">Unlimited</td></tr>
                    <tr><td class="px-5 py-3.5 text-text font-medium">Workspaces &amp; Environments</td><td class="px-5 py-3.5">1 Workspace (2 Envs)</td><td class="px-5 py-3.5">Up to 5 Workspaces</td><td class="px-5 py-3.5">Unlimited</td></tr>
                    <tr><td class="px-5 py-3.5 text-text font-medium">5-Role RBAC &amp; Audit Logs</td><td class="px-5 py-3.5">Included</td><td class="px-5 py-3.5">Included</td><td class="px-5 py-3.5">Included + Custom Review</td></tr>
                    <tr><td class="px-5 py-3.5 text-text font-medium">Encrypted Auth Secret References</td><td class="px-5 py-3.5">AES-256</td><td class="px-5 py-3.5">AES-256</td><td class="px-5 py-3.5">AES-256</td></tr>
                    <tr><td class="px-5 py-3.5 text-text font-medium">Private OpenAPI / YAML Storage</td><td class="px-5 py-3.5">Included</td><td class="px-5 py-3.5">Included</td><td class="px-5 py-3.5">Included</td></tr>
                    <tr><td class="px-5 py-3.5 text-text font-medium">Release Readiness &amp; Reviewer Sign-off</td><td class="px-5 py-3.5">Basic</td><td class="px-5 py-3.5">Full Workflow</td><td class="px-5 py-3.5">Full Workflow + SLA</td></tr>
                    <tr><td class="px-5 py-3.5 text-text font-medium">CSV Usage Import &amp; Export</td><td class="px-5 py-3.5">—</td><td class="px-5 py-3.5">Included</td><td class="px-5 py-3.5">Included</td></tr>
                    <tr><td class="px-5 py-3.5 text-text font-medium">Google OAuth Sign-In</td><td class="px-5 py-3.5">Included</td><td class="px-5 py-3.5">Included</td><td class="px-5 py-3.5">Included</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Customer Review Highlight -->
<section class="border-b border-border bg-bg py-16">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-6 md:grid-cols-2">
        <div class="border border-border bg-surface p-6 space-y-3">
            <div class="text-xs text-link case-label">5.0 / 5 · Team Plan</div>
            <p class="text-sm text-text leading-relaxed">"Daxivo API Nexus replaced three separate spreadsheets and gave our compliance reviewers a clear audit trail for every API release."</p>
            <p class="text-xs text-text-muted">Daniel Martin · TechNova Solutions | Project Manager</p>
        </div>
        <div class="border border-border bg-surface p-6 space-y-3">
            <div class="text-xs text-link case-label">4.9 / 5 · Enterprise Plan</div>
            <p class="text-sm text-text leading-relaxed">"Workspace isolation and role policies let multiple product squads manage their own APIs while leadership tracks portfolio health."</p>
            <p class="text-xs text-text-muted">Sarah Williams · CloudBridge Technologies | Operations Manager</p>
        </div>
    </div>
</section>

<!-- Plans FAQ (Vue.js) -->
<section class="bg-bg-subtle py-16">
    <div data-vue-faq class="mx-auto w-full max-w-shell px-margin">
        <div class="max-w-3xl space-y-4">
        <h2 class="font-display text-2xl font-heading">Plan &amp; onboarding questions</h2>
        @foreach([
            ['Can we start on Starter and upgrade to Team or Enterprise?', 'Yes. Your workspaces, APIs, endpoints, versions, and audit logs remain intact as you scale.'],
            ['Are all five user roles included on every plan?', 'Yes. Administrator, API Manager, Developer, Reviewer, and Read-only roles are built into Daxivo Console.'],
            ['How do we request pricing?', 'Submit a demo request via our Contact page with your team size and API count, and we will share a tailored quote.'],
        ] as $idx => [$q, $a])
            <div class="border border-border bg-surface">
                <button type="button" @click="toggle({{ $idx }})" :aria-expanded="openFaq === {{ $idx }}"
                        class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 font-strong text-sm">
                    <span>{{ $q }}</span>
                    <span class="text-link text-lg leading-none">@{{ openFaq === {{ $idx }} ? '−' : '+' }}</span>
                </button>
                <div v-show="openFaq === {{ $idx }}" v-cloak class="px-6 pb-4 text-sm text-text-muted border-t border-border pt-3">
                    {{ $a }}
                </div>
            </div>
        @endforeach
        </div>
    </div>
</section>
@endsection
