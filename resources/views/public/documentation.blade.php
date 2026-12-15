@extends('layouts.public')

@section('title', 'Documentation — Daxivo')
@section('meta_description', 'Getting started with Daxivo: roles, APIs, endpoints, and versions.')

@section('content')
<section class="border-b border-border bg-bg py-20">
    <div class="mx-auto w-full max-w-shell px-margin">
        <div class="max-w-3xl space-y-4">
            <p class="text-xs tracking-label text-text-faint case-label">Documentation</p>
            <h1 class="font-display text-4xl font-heading tracking-heading">Getting started with Daxivo</h1>
            <p class="text-base text-text-muted">How to organize workspaces, assign roles, register APIs, document endpoints, and manage versions.</p>
        </div>
    </div>
</section>

<section class="bg-bg-subtle py-16">
    <div class="mx-auto w-full max-w-shell px-margin">
        <div class="max-w-4xl space-y-6">
        <div id="getting-started" class="border border-border bg-surface p-6 space-y-2">
            <h2 class="font-display text-xl font-heading">1. Getting started</h2>
            <p class="text-sm text-text-muted">Sign in to your organization workspace. Use the workspace switcher in the top bar to move between environments or projects. Every API, endpoint, test case, and report is scoped to the active workspace.</p>
        </div>
        <div id="roles" class="border border-border bg-surface p-6 space-y-2">
            <h2 class="font-display text-xl font-heading">2. Roles</h2>
            <p class="text-sm text-text-muted">Administrators manage users, settings, and audit logs. API Managers create or archive APIs and approve releases. Developers document endpoints, versions, tasks, and test results. Reviewers approve or reject releases. Read-only users inspect workspace records.</p>
        </div>
        <div id="apis" class="border border-border bg-surface p-6 space-y-2">
            <h2 class="font-display text-xl font-heading">3. Adding an API</h2>
            <p class="text-sm text-text-muted">Open the APIs screen and select Register API. Provide the API name, category, optional base URL reference, and initial lifecycle status (draft, active, or deprecated).</p>
        </div>
        <div id="endpoints" class="border border-border bg-surface p-6 space-y-2">
            <h2 class="font-display text-xl font-heading">4. Adding endpoints</h2>
            <p class="text-sm text-text-muted">Open Endpoints, choose the parent API, and record the HTTP method, path, summary, authentication requirement, parameters, and example payloads. Attach JSON, YAML, PDF, or Markdown specifications under Specifications.</p>
        </div>
        <div id="versions" class="border border-border bg-surface p-6 space-y-2">
            <h2 class="font-display text-xl font-heading">5. Creating a version &amp; planning deprecation</h2>
            <p class="text-sm text-text-muted">Create a version record with release notes and compatibility notes. When retiring an older version, update its status to deprecated and submit a release readiness checklist for reviewer sign-off.</p>
        </div>
        </div>
    </div>
</section>
@endsection
