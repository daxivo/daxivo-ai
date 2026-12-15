@extends('layouts.public')

@php
    $titles = [
        'privacy' => 'Privacy Policy (Draft)',
        'terms' => 'Terms of Use (Draft)',
        'cookies' => 'Cookie Notice (Draft)',
        'accessibility' => 'Accessibility Statement (Draft)',
    ];
    $heading = $titles[$page] ?? 'Legal';
@endphp

@section('title', $heading . ' — Daxivo')

@section('content')
<section class="bg-bg py-20">
    <div class="mx-auto w-full max-w-shell px-margin">
        <div class="max-w-3xl space-y-6">
        <p class="text-xs tracking-label text-text-faint case-label">Legal · Draft for review</p>
        <h1 class="font-display text-4xl font-heading tracking-heading">{{ $heading }}</h1>
        <p class="text-sm text-text-muted">Entity: Daxivo Analytics Solutions (Pvt) Ltd, No. 33, Station Road, Matara, 81000, Sri Lanka.</p>

        @if($page === 'privacy')
            <div class="space-y-4 text-sm text-text-muted">
                <p>Daxivo collects contact details submitted through the demo request form (name, work email, company, team size, and message) solely to respond to inquiries.</p>
                <p>Within the authenticated web application, Daxivo stores workspace records, uploaded specification files, and audit logs (including user actions and IP addresses) to maintain access control and accountability.</p>
            </div>
        @elseif($page === 'terms')
            <div class="space-y-4 text-sm text-text-muted">
                <p>Access to the Daxivo workspace is governed by organization and workspace permissions. Users may not attempt to access records outside their assigned workspaces or bypass role policies.</p>
            </div>
        @elseif($page === 'cookies')
            <div class="space-y-4 text-sm text-text-muted">
                <p>Daxivo uses essential session and CSRF cookies for authentication and form security, plus local browser storage to remember your selected Light/Dark/Auto theme preference.</p>
            </div>
        @else
            <div class="space-y-4 text-sm text-text-muted">
                <p>Daxivo aims to support keyboard navigation, visible focus states, semantic headings, and sufficient text contrast across both light and dark themes.</p>
            </div>
        @endif
        </div>
    </div>
</section>
@endsection
