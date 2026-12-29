@extends('layouts.public')

@section('title', 'Documentation — Daxivo Console')
@section('meta_description', 'Getting started with Daxivo Console: workspaces, roles, APIs, endpoints, and versions.')

@section('content')
<section class="border-b border-border bg-bg py-20">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-10 lg:grid-cols-12 items-center">
        <div class="lg:col-span-7 space-y-4">
            <p class="text-xs tracking-label text-link case-label">Documentation · Daxivo Console</p>
            <h1 class="font-display text-4xl font-heading tracking-heading">Getting started with Daxivo Console</h1>
            <p class="text-base text-text-muted leading-relaxed">Learn how to organize workspaces, assign role permissions, register APIs, document endpoints, and govern versions.</p>
            <div class="pt-2">
                <a href="{{ auth()->check() ? route('app.dashboard') : route('login') }}" class="inline-flex items-center gap-2 bg-accent px-6 py-3 text-sm font-medium text-on-accent hover:bg-accent-hover transition-quiet">{{ auth()->check() ? 'Go to Dashboard' : 'Open Daxivo Console' }}</a>
            </div>
        </div>
        <div class="lg:col-span-5">
            <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=900&q=80" alt="Developer documentation workspace" loading="lazy" class="w-full h-56 object-cover border border-border bg-plate">
        </div>
    </div>
</section>

<section class="bg-bg-subtle py-16">
    <div class="mx-auto w-full max-w-shell px-margin">
        <div class="max-w-4xl space-y-6">
            <div id="getting-started" class="border border-border bg-surface p-6 space-y-2">
                <h2 class="font-display text-xl font-heading">1. Getting started</h2>
                <p class="text-sm text-text-muted leading-relaxed">Sign in to Daxivo Console. Use the workspace switcher in the top bar to move between environments or projects. Every API, endpoint, test case, and report is scoped to the active workspace.</p>
            </div>
            <div id="roles" class="border border-border bg-surface p-6 space-y-2">
                <h2 class="font-display text-xl font-heading">2. Roles &amp; permissions</h2>
                <p class="text-sm text-text-muted leading-relaxed">Administrators manage users, settings, leads, and audit logs. API Managers create or archive APIs and approve releases. Developers document endpoints, versions, tasks, and test results. Reviewers approve or reject releases. Read-only users inspect workspace records.</p>
            </div>
            <div id="apis" class="border border-border bg-surface p-6 space-y-2">
                <h2 class="font-display text-xl font-heading">3. Adding an API</h2>
                <p class="text-sm text-text-muted leading-relaxed">Open the APIs screen and select Register API. Provide the API name, category, optional base URL reference, and initial lifecycle status (draft, active, or deprecated).</p>
            </div>
            <div id="endpoints" class="border border-border bg-surface p-6 space-y-2">
                <h2 class="font-display text-xl font-heading">4. Adding endpoints &amp; specifications</h2>
                <p class="text-sm text-text-muted leading-relaxed">Open Endpoints, choose the parent API, and record the HTTP method, path, summary, authentication requirement, parameters, and example payloads. Attach JSON, YAML, PDF, or Markdown specifications under Specifications.</p>
            </div>
            <div id="versions" class="border border-border bg-surface p-6 space-y-2">
                <h2 class="font-display text-xl font-heading">5. Creating a version &amp; planning deprecation</h2>
                <p class="text-sm text-text-muted leading-relaxed">Create a version record with release notes and compatibility notes. When retiring an older version, update its status to deprecated and submit a release readiness checklist for reviewer sign-off.</p>
            </div>
            <div class="border border-border bg-surface p-6 flex flex-wrap items-center justify-between gap-4">
                <p class="text-sm text-text-muted">Need a guided walkthrough for your engineering team?</p>
                <a href="{{ route('contact') }}" class="bg-accent px-5 py-2.5 text-sm font-medium text-on-accent hover:bg-accent-hover transition-quiet">Request a demo</a>
            </div>
        </div>
    </div>
</section>
@endsection
