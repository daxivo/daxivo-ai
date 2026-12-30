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
                    <h2 class="font-display text-lg font-heading">1. Interpretation and Definitions</h2>
                    <p class="text-sm text-text-muted leading-relaxed">This Privacy Policy describes Our policies and procedures on the collection, use, and disclosure of Your information when You use the Service and tells You about Your privacy rights and how the law protects You. For the purposes of this Privacy Policy: <strong>Company</strong> ("Daxivo", "We", "Us", or "Our") refers to Daxivo Analytics Solutions (Pvt) Ltd (No. 33, Station Road, Matara, 81000, Sri Lanka) and Daxivo Analytics Solutions LLC (8 The Green, Suite A, Dover, DE 19901, United States). <strong>Service</strong> refers to the Daxivo website (daxivo.net) and the Daxivo Console web application.</p>
                </div>

                <div class="border border-border bg-surface p-6 space-y-3">
                    <h2 class="font-display text-lg font-heading">2. Collecting and Using Your Personal Data</h2>
                    <p class="text-sm text-text-muted leading-relaxed">While using Our Service, We may ask You to provide Us with certain personally identifiable information that can be used to contact or identify You:</p>
                    <ul class="list-disc pl-5 space-y-2 text-sm text-text-muted leading-relaxed">
                        <li><strong>Contact &amp; Account Data:</strong> Email address, first name and last name, company or organization name, team size, and hashed credentials (or Google OAuth identity via Firebase Authentication).</li>
                        <li><strong>Usage &amp; Log Data:</strong> Automatically collected diagnostic data including Your device's IP address, browser type and version, pages visited, time and date of visit, and immutable workspace audit logs.</li>
                        <li><strong>Workspace Governance Records:</strong> API inventories, endpoint contracts, private OpenAPI/YAML specification files, encrypted auth secret references, version notes, test results, and usage metrics.</li>
                        <li><strong>Payment Data:</strong> Subscription checkout is processed directly by Stripe; Daxivo does not store payment card numbers on its servers.</li>
                    </ul>
                </div>

                <div class="border border-border bg-surface p-6 space-y-2">
                    <h2 class="font-display text-lg font-heading">3. Tracking Technologies and Cookies</h2>
                    <p class="text-sm text-text-muted leading-relaxed">We use essential Session Cookies and Security Cookies (CSRF and Cloudflare Turnstile verification) to operate the Service and authenticate users, plus local storage preferences for your Light/Dark theme and cookie consent selection.</p>
                </div>

                <div class="border border-border bg-surface p-6 space-y-2">
                    <h2 class="font-display text-lg font-heading">4. Use, Retention, and Transfer of Your Personal Data</h2>
                    <p class="text-sm text-text-muted leading-relaxed">The Company uses Personal Data to provide and maintain the Service, manage Your Account, fulfill subscription contracts, contact You regarding demo inquiries, and enforce workspace security. We retain Personal Data only for as long as necessary for these purposes and to comply with legal obligations. Your information may be processed in Sri Lanka and the United States with appropriate data protection safeguards.</p>
                </div>

                <div class="border border-border bg-surface p-6 space-y-2">
                    <h2 class="font-display text-lg font-heading">5. Delete Your Personal Data &amp; Security</h2>
                    <p class="text-sm text-text-muted leading-relaxed">You have the right to delete or request that We assist in deleting Personal Data that We have collected about You. Sensitive auth secret values are encrypted at rest using AES-256, and specification files are stored outside the public web root. You may update or delete account data by signing in or contacting Us.</p>
                </div>

                <div class="border border-border bg-surface p-6 space-y-2">
                    <h2 class="font-display text-lg font-heading">6. Children's Privacy, External Links &amp; Changes</h2>
                    <p class="text-sm text-text-muted leading-relaxed">Our Service does not address anyone under the age of 13. Our Service may contain links to third-party sites (such as Stripe, Google, or Chatwoot) that are not operated by Us. We may update Our Privacy Policy from time to time by posting the new Privacy Policy on this page with an updated Effective Date.</p>
                </div>
            @elseif($page === 'terms')
                <div class="border border-border bg-surface p-6 space-y-3 text-sm text-text-muted leading-relaxed">
                    <h2 class="font-display text-lg font-heading text-text">1. Acknowledgment &amp; Contracting Entities</h2>
                    <p>These are the Terms and Conditions governing the use of the Daxivo website and Daxivo Console ("Service") and the agreement between You and Daxivo Analytics Solutions (Pvt) Ltd (Sri Lanka) / Daxivo Analytics Solutions LLC (United States). By accessing or using the Service, You agree to be bound by these Terms.</p>
                </div>
                <div class="border border-border bg-surface p-6 space-y-3 text-sm text-text-muted leading-relaxed">
                    <h2 class="font-display text-lg font-heading text-text">2. User Accounts &amp; Acceptable Use</h2>
                    <p>When You create an account with Us (directly or via Google Sign-In), You must provide accurate information and safeguard Your credentials. You may not attempt to access workspaces outside Your assigned permissions, bypass role-based access policies, or upload malicious content. Daxivo Console acts as an API governance system of record and does not proxy live production API traffic.</p>
                </div>
                <div class="border border-border bg-surface p-6 space-y-3 text-sm text-text-muted leading-relaxed">
                    <h2 class="font-display text-lg font-heading text-text">3. Subscriptions, Intellectual Property &amp; Limitation of Liability</h2>
                    <p>Paid plans are billed through Stripe according to the selected tier. You retain full ownership of all API specifications and workspace records You submit. To the maximum extent permitted by applicable law, the Service is provided "AS IS" and the Company's aggregate liability shall not exceed the amount actually paid by You through the Service in the preceding twelve months.</p>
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
