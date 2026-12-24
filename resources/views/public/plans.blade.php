@extends('layouts.public')

@section('title', 'Plans — Daxivo & Daxivo Console')
@section('meta_description', 'Compare Starter, Team, and Enterprise plans for Daxivo and Daxivo Console.')

@section('content')
<section class="border-b border-border bg-bg py-20">
    <div class="mx-auto w-full max-w-shell px-margin">
        <div class="max-w-3xl space-y-4">
            <p class="text-xs tracking-label text-link case-label">Plans · Daxivo Console</p>
            <h1 class="font-display text-4xl sm:text-5xl font-heading tracking-heading">Structured for small squads and multi-team organizations.</h1>
            <p class="text-lg text-text-muted">All plans include AI-assisted documentation workflows and role-based governance in Daxivo Console. Pricing on request.</p>
        </div>
    </div>
</section>

<section class="border-b border-border bg-bg-subtle py-16">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-6 md:grid-cols-3">
        @foreach([
            ['name' => 'Starter', 'apis' => 'Up to 15 APIs', 'users' => 'Up to 10 users', 'projects' => 'Up to 5 integration projects', 'gov' => 'Standard role access & audit log in Daxivo Console'],
            ['name' => 'Team', 'apis' => 'Up to 100 APIs', 'users' => 'Up to 50 users', 'projects' => 'Unlimited integration projects', 'gov' => 'Full 5-role governance, CSV reports & release approvals'],
            ['name' => 'Enterprise', 'apis' => 'Unlimited APIs', 'users' => 'Unlimited users', 'projects' => 'Multiple workspaces & environments', 'gov' => 'Dedicated onboarding & custom governance review'],
        ] as $plan)
            <div class="border border-border bg-surface p-8 flex flex-col justify-between space-y-6">
                <div class="space-y-4">
                    <h2 class="font-display text-2xl font-heading">{{ $plan['name'] }}</h2>
                    <p class="text-sm font-strong text-link">Pricing on request</p>
                    <ul class="space-y-2 text-sm text-text-muted border-t border-border pt-4">
                        <li>{{ $plan['apis'] }}</li>
                        <li>{{ $plan['users'] }}</li>
                        <li>{{ $plan['projects'] }}</li>
                        <li>{{ $plan['gov'] }}</li>
                    </ul>
                </div>
                <a href="{{ route('contact') }}" class="inline-flex justify-center bg-accent px-5 py-3 text-sm font-medium text-on-accent hover:bg-accent-hover transition-quiet">Request a demo</a>
            </div>
        @endforeach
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
