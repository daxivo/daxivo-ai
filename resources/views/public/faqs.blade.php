@extends('layouts.public')

@section('title', 'FAQs — Daxivo')
@section('meta_description', 'Frequently asked questions about Daxivo.')

@section('content')
<section class="border-b border-border bg-bg py-20">
    <div class="mx-auto w-full max-w-shell px-margin">
        <div class="max-w-3xl space-y-4">
            <p class="text-xs tracking-label text-text-faint case-label">FAQs</p>
            <h1 class="font-display text-4xl font-heading tracking-heading">Frequently asked questions</h1>
        </div>
    </div>
</section>

<section class="bg-bg-subtle py-16">
    <div class="mx-auto w-full max-w-shell px-margin">
        <div class="max-w-3xl space-y-6">
        @foreach([
            ['Does Daxivo replace an API gateway?', 'No. Daxivo is a system of record for API inventory, endpoint documentation, versions, integration projects, test records, and release approvals. It does not proxy or route live API traffic.'],
            ['Does it monitor live traffic?', 'No. Usage and response-time reports are generated from records you enter manually or import via validated CSV files.'],
            ['Where are credentials kept?', 'Authentication configurations store either a secret reference (such as a vault path) or an encrypted value in the database. Full secret values are never displayed again after saving.'],
            ['Which roles exist?', 'Daxivo includes five workspace roles enforced by server-side policies: Administrator, API Manager, Developer, Reviewer, and Read-only.'],
            ['Can we upload specification files?', 'Yes. Authorized users can upload JSON, YAML, PDF, and Markdown specification files up to 5 MB. Files are stored in private storage and served through authorized downloads.'],
        ] as [$q, $a])
            <div class="border border-border bg-surface p-6 space-y-2">
                <h2 class="font-display text-lg font-heading">{{ $q }}</h2>
                <p class="text-sm text-text-muted">{{ $a }}</p>
            </div>
        @endforeach
        </div>
    </div>
</section>
@endsection
