@extends('layouts.public')

@section('title', 'Security & Governance — Daxivo')
@section('meta_description', 'Role-based access, encrypted configuration values, and audit history in Daxivo.')

@section('content')
<section class="border-b border-border bg-bg py-20">
    <div class="mx-auto w-full max-w-shell px-margin">
        <div class="max-w-4xl space-y-6">
            <p class="text-xs tracking-label text-text-faint case-label">Security &amp; Governance</p>
            <h1 class="font-display text-4xl sm:text-5xl font-heading tracking-heading">Access controls and audit records built into the workspace.</h1>
            <p class="text-lg text-text-muted">Every action in Daxivo is scoped to the active workspace and checked against server-side authorization policies.</p>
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
        <div class="border border-border bg-surface p-6 space-y-2">
            <h2 class="font-display text-xl font-heading">Encrypted Configuration Values</h2>
            <p class="text-sm text-text-muted">Authentication configurations store either a secret reference or an encrypted value. Once saved, full secret values are never displayed again in the interface.</p>
        </div>
        <div class="border border-border bg-surface p-6 space-y-2">
            <h2 class="font-display text-xl font-heading">Audit History</h2>
            <p class="text-sm text-text-muted">Sign-ins, workspace switches, API updates, specification uploads, and release approvals are written to a filterable, read-only audit log.</p>
        </div>
    </div>
</section>
@endsection
