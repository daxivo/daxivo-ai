@extends('layouts.public')

@php
    $titles = [
        'privacy' => 'Privacy Policy',
        'terms' => 'Terms of Use',
        'cookies' => 'Cookie Notice',
        'accessibility' => 'Accessibility Statement',
    ];
    $heading = $titles[$page] ?? 'Legal';
@endphp

@section('title', $heading . ' — Daxivo')
@section('meta_description', $heading . ' for Daxivo Analytics Solutions (Pvt) Ltd and Daxivo Console.')

@section('content')
<section class="border-b border-border bg-bg py-16 lg:py-20">
    <div class="mx-auto w-full max-w-shell px-margin">
        <div class="max-w-3xl space-y-4">
            <div class="inline-flex items-center gap-2 text-xs tracking-label text-link case-label">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/></svg>
                <span>Legal · Daxivo Analytics Solutions (Pvt) Ltd</span>
            </div>
            <h1 class="font-display text-4xl font-heading tracking-heading">{{ $heading }}</h1>
            <p class="text-sm text-text-muted">Data Controllers: Daxivo Analytics Solutions (Pvt) Ltd (No. 33, Station Road, Matara, 81000, Sri Lanka) &amp; Daxivo Analytics Solutions LLC (8 The Green, Suite A, Dover, DE 19901, United States) · Effective Date: December 2026</p>
        </div>
    </div>
</section>

<section class="bg-bg-subtle py-16">
    <div class="mx-auto w-full max-w-shell px-margin">
        <div class="max-w-3xl space-y-6">
            @if($page === 'privacy')
                <div class="border border-border bg-surface p-6 space-y-2">
                    <h2 class="font-display text-lg font-heading">1. Scope &amp; Data Controllers</h2>
                    <p class="text-sm text-text-muted leading-relaxed">This Privacy Policy explains how Daxivo Analytics Solutions (Pvt) Ltd (Sri Lanka) and Daxivo Analytics Solutions LLC (United States) ("Daxivo", "we", "us") collect, process, store, and protect personal data across the Daxivo public website and the Daxivo Console web application.</p>
                </div>

                <div class="border border-border bg-surface p-6 space-y-3">
                    <h2 class="font-display text-lg font-heading">2. Categories of Data We Collect</h2>
                    <ul class="list-disc pl-5 space-y-2 text-sm text-text-muted leading-relaxed">
                        <li><strong>Demo &amp; Contact Inquiries:</strong> Name, work email, company name, team size, message content, consent confirmation, and submission IP address collected via our contact and demo request forms.</li>
                        <li><strong>Daxivo Console Account &amp; OAuth Data:</strong> Full name, work email, hashed password (or Google OAuth identity token when using Sign in with Google), assigned workspace role, and account activation status.</li>
                        <li><strong>Workspace &amp; Governance Records:</strong> API inventories, endpoint specifications, uploaded specification files (JSON, YAML, PDF, Markdown) stored in private non-public storage, version notes, integration tasks, test results, and usage summaries.</li>
                        <li><strong>Billing &amp; Subscription Metadata:</strong> Subscription plan selections and checkout session references processed through Stripe; Daxivo never stores raw payment card numbers on its servers.</li>
                        <li><strong>Security &amp; Audit Logs:</strong> Immutable audit records capturing user sign-ins, sign-outs, workspace switches, record modifications, IP addresses, and browser user-agent strings.</li>
                    </ul>
                </div>

                <div class="border border-border bg-surface p-6 space-y-2">
                    <h2 class="font-display text-lg font-heading">3. Purpose &amp; Legal Basis for Processing</h2>
                    <p class="text-sm text-text-muted leading-relaxed">We process inquiry data based on your explicit consent to respond to demo requests. Inside Daxivo Console, we process account, workspace, and audit data as necessary to perform our contract with your organization, enforce role-based access policies, prevent fraud, and maintain security and accountability.</p>
                </div>

                <div class="border border-border bg-surface p-6 space-y-2">
                    <h2 class="font-display text-lg font-heading">4. Encryption, Storage &amp; Access Controls</h2>
                    <p class="text-sm text-text-muted leading-relaxed">Sensitive authentication configuration values are encrypted at rest using application-level AES-256 encryption and are never displayed in plain text after saving. Uploaded specification files are stored outside the public web root and served only after server-side workspace and role authorization checks. Login endpoints are rate-limited and protected against CSRF.</p>
                </div>

                <div class="border border-border bg-surface p-6 space-y-2">
                    <h2 class="font-display text-lg font-heading">5. Subprocessors &amp; Third-Party Services</h2>
                    <p class="text-sm text-text-muted leading-relaxed">We use authenticated SMTP email transport to deliver demo inquiry notifications, Cloudflare Turnstile on public forms to prevent automated abuse, Google OAuth when you choose "Continue with Google", and Stripe for subscription checkout. We do not sell personal data or share workspace records with third-party advertisers.</p>
                </div>

                <div class="border border-border bg-surface p-6 space-y-2">
                    <h2 class="font-display text-lg font-heading">6. International Transfers, Retention &amp; Your Rights</h2>
                    <p class="text-sm text-text-muted leading-relaxed">Data may be processed in Sri Lanka and the United States with appropriate contractual safeguards. Depending on your jurisdiction (including GDPR/UK GDPR and CCPA), you may request access to, correction of, export of, or deletion of your personal inquiry or account data by contacting us through the <a href="{{ route('contact') }}" class="text-link hover:underline">Contact page</a>. Audit logs and soft-deleted workspace records are retained only as required for security governance and legal compliance.</p>
                </div>
            @elseif($page === 'terms')
                <div class="border border-border bg-surface p-6 space-y-3 text-sm text-text-muted leading-relaxed">
                    <h2 class="font-display text-lg font-heading text-text">1. Acceptance &amp; Contracting Entities</h2>
                    <p>By accessing the Daxivo website or Daxivo Console, you agree to these Terms of Use with Daxivo Analytics Solutions (Pvt) Ltd (Sri Lanka) or Daxivo Analytics Solutions LLC (United States), as applicable to your billing region.</p>
                </div>
                <div class="border border-border bg-surface p-6 space-y-3 text-sm text-text-muted leading-relaxed">
                    <h2 class="font-display text-lg font-heading text-text">2. Workspace Access &amp; Acceptable Use</h2>
                    <p>Access to Daxivo Console is governed by organization and workspace permissions. You are responsible for maintaining the confidentiality of your credentials and Google OAuth access. Users must not attempt to access records outside their assigned workspaces, bypass role policies, or upload malicious files.</p>
                    <p>Daxivo Console serves as an AI-assisted system of record for API governance and documentation; it does not act as a live production API gateway or automated execution proxy.</p>
                </div>
                <div class="border border-border bg-surface p-6 space-y-3 text-sm text-text-muted leading-relaxed">
                    <h2 class="font-display text-lg font-heading text-text">3. Subscriptions, Intellectual Property &amp; Liability</h2>
                    <p>Paid workspace plans are billed through Stripe according to the selected tier. You retain full ownership of all API specifications, documentation, and workspace records you upload. To the maximum extent permitted by law, Daxivo provides the service on an "as is" basis and limits aggregate liability to fees paid in the preceding twelve months.</p>
                </div>
            @elseif($page === 'cookies')
                <div class="border border-border bg-surface p-6 space-y-3 text-sm text-text-muted leading-relaxed">
                    <h2 class="font-display text-lg font-heading text-text">Essential Cookies &amp; Local Preferences</h2>
                    <p>Daxivo uses essential session and CSRF cookies required for authentication and form protection. Browser local storage is used solely to remember your Light, Dark, or Auto theme preference.</p>
                </div>
            @else
                <div class="border border-border bg-surface p-6 space-y-3 text-sm text-text-muted leading-relaxed">
                    <h2 class="font-display text-lg font-heading text-text">Accessibility Commitment</h2>
                    <p>Daxivo is designed to support keyboard navigation, visible focus states, semantic headings, ARIA labels, and accessible text contrast across both light and dark themes.</p>
                </div>
            @endif

            <div class="border border-border bg-surface p-6 flex flex-wrap items-center justify-between gap-4">
                <p class="text-sm text-text-muted">Questions about privacy, governance, or security?</p>
                <a href="{{ route('contact') }}" class="bg-accent px-5 py-2.5 text-sm font-medium text-on-accent hover:bg-accent-hover transition-quiet">Contact our team</a>
            </div>
        </div>
    </div>
</section>
@endsection
