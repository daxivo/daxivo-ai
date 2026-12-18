@extends('layouts.public')

@section('title', 'Security & Governance — Daxivo Console')
@section('meta_description', 'Role-based access, encrypted configuration values, and audit history in Daxivo Console.')

@section('content')
<section class="border-b border-border bg-bg py-20">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-10 lg:grid-cols-12 items-center">
        <div class="lg:col-span-7 space-y-6">
            <p class="text-xs tracking-label text-link case-label">Security &amp; Governance</p>
            <h1 class="font-display text-4xl sm:text-5xl font-heading tracking-heading">Access controls and audit records built into Daxivo Console.</h1>
            <p class="text-lg text-text-muted leading-relaxed">Every action in Daxivo Console is scoped to the active workspace and checked against server-side authorization policies.</p>
        </div>
        <div class="lg:col-span-5 border border-border bg-surface p-6">
            <svg viewBox="0 0 360 140" class="w-full h-auto" role="img" aria-label="Animated security policy gate diagram">
                <line x1="70" y1="70" x2="155" y2="70" stroke="#3b82f6" stroke-width="2" class="svg-flow-line" />
                <line x1="205" y1="70" x2="290" y2="70" stroke="#10b981" stroke-width="2" class="svg-flow-line" />
                <rect x="20" y="42" width="60" height="56" rx="4" fill="var(--dax-bg)" stroke="var(--dax-border-strong)" stroke-width="1.5" />
                <text x="50" y="74" text-anchor="middle" fill="var(--dax-text)" font-size="11" font-weight="600">Role</text>
                <circle cx="180" cy="70" r="28" fill="var(--dax-bg)" stroke="#3b82f6" stroke-width="1.5" class="svg-pulse-ring" />
                <text x="180" y="74" text-anchor="middle" fill="var(--dax-link)" font-size="11" font-weight="600">Policy</text>
                <rect x="280" y="42" width="60" height="56" rx="4" fill="var(--dax-bg)" stroke="#10b981" stroke-width="1.5" />
                <text x="310" y="74" text-anchor="middle" fill="#10b981" font-size="11" font-weight="600">Audit</text>
            </svg>
        </div>
    </div>
</section>

<section id="roles" class="border-b border-border bg-bg-subtle py-16">
    <div class="mx-auto w-full max-w-shell px-margin space-y-6">
        <h2 class="font-display text-2xl font-heading">Roles &amp; Access</h2>
        <div class="overflow-x-auto border border-border bg-surface">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b border-border bg-bg">
                    <tr>
                        <th class="px-4 py-3">Action</th>
                        <th class="px-4 py-3">Administrator</th>
                        <th class="px-4 py-3">API Manager</th>
                        <th class="px-4 py-3">Developer</th>
                        <th class="px-4 py-3">Reviewer</th>
                        <th class="px-4 py-3">Read-only</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    <tr><td class="px-4 py-3">Users, settings, audit log</td><td class="px-4 py-3">Yes</td><td class="px-4 py-3">No</td><td class="px-4 py-3">No</td><td class="px-4 py-3">No</td><td class="px-4 py-3">No</td></tr>
                    <tr><td class="px-4 py-3">Create or archive APIs</td><td class="px-4 py-3">Yes</td><td class="px-4 py-3">Yes</td><td class="px-4 py-3">No</td><td class="px-4 py-3">No</td><td class="px-4 py-3">No</td></tr>
                    <tr><td class="px-4 py-3">Endpoints, versions, tasks, tests</td><td class="px-4 py-3">Yes</td><td class="px-4 py-3">Yes</td><td class="px-4 py-3">Yes</td><td class="px-4 py-3">No</td><td class="px-4 py-3">No</td></tr>
                    <tr><td class="px-4 py-3">Approve releases</td><td class="px-4 py-3">Yes</td><td class="px-4 py-3">Yes</td><td class="px-4 py-3">No</td><td class="px-4 py-3">Yes</td><td class="px-4 py-3">No</td></tr>
                    <tr><td class="px-4 py-3">View workspace records</td><td class="px-4 py-3">Yes</td><td class="px-4 py-3">Yes</td><td class="px-4 py-3">Yes</td><td class="px-4 py-3">Yes</td><td class="px-4 py-3">Yes</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section id="audit" class="bg-bg py-16">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-6 md:grid-cols-2">
        <div class="border border-border bg-surface p-6 space-y-3">
            <svg class="h-6 w-6 text-link" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z"/></svg>
            <h2 class="font-display text-xl font-heading">Encrypted Configuration Values</h2>
            <p class="text-sm text-text-muted leading-relaxed">Authentication configurations store either a secret reference or an encrypted value. Once saved, full secret values are never displayed again in the interface.</p>
        </div>
        <div class="border border-border bg-surface p-6 space-y-3">
            <svg class="h-6 w-6 text-link" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
            <h2 class="font-display text-xl font-heading">Audit History</h2>
            <p class="text-sm text-text-muted leading-relaxed">Sign-ins, workspace switches, API updates, specification uploads, and release approvals are written to a filterable, read-only audit log.</p>
        </div>
    </div>
</section>
@endsection
