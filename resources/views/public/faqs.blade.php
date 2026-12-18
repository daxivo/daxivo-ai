@extends('layouts.public')

@section('title', 'FAQs — Daxivo')
@section('meta_description', 'Frequently asked questions about Daxivo and Daxivo Console.')

@section('content')
<section class="border-b border-border bg-bg py-20">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-10 lg:grid-cols-12 items-center">
        <div class="lg:col-span-7 space-y-4">
            <p class="text-xs tracking-label text-link case-label">FAQs</p>
            <h1 class="font-display text-4xl font-heading tracking-heading">Frequently asked questions</h1>
            <p class="text-base text-text-muted">Everything you need to know about Daxivo, Daxivo Console, role permissions, and security.</p>
        </div>
        <div class="lg:col-span-5">
            <img src="https://images.unsplash.com/photo-1553877522-43269d4ea984?auto=format&fit=crop&w=900&q=80" alt="Team answering customer questions" loading="lazy" class="w-full h-52 object-cover border border-border bg-plate">
        </div>
    </div>
</section>

<section class="bg-bg-subtle py-16">
    <div class="mx-auto w-full max-w-shell px-margin">
        <div class="max-w-3xl space-y-6">
            @foreach([
                ['Does Daxivo replace an API gateway?', 'No. Daxivo Console is a system of record for API inventory, endpoint documentation, versions, integration projects, test records, and release approvals. It complements runtime gateways rather than routing live traffic.'],
                ['Does it monitor live traffic?', 'No. Usage and response-time reports are generated from records you enter manually or import via validated CSV files.'],
                ['Where are credentials kept?', 'Authentication configurations in Daxivo Console store either a secret reference (such as a vault path) or an encrypted value in the database. Full secret values are never displayed again after saving.'],
                ['Which roles exist?', 'Daxivo Console includes five workspace roles enforced by server-side policies: Administrator, API Manager, Developer, Reviewer, and Read-only.'],
                ['Can we upload specification files?', 'Yes. Authorized users can upload JSON, YAML, PDF, and Markdown specification files up to 5 MB. Files are stored in private storage and served through authorized downloads.'],
            ] as [$q, $a])
                <div class="border border-border bg-surface p-6 space-y-2">
                    <div class="flex items-start gap-3">
                        <svg class="h-5 w-5 text-link shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z"/></svg>
                        <div class="space-y-2">
                            <h2 class="font-display text-lg font-heading">{{ $q }}</h2>
                            <p class="text-sm text-text-muted leading-relaxed">{{ $a }}</p>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="border border-border bg-surface p-6 flex flex-wrap items-center justify-between gap-4">
                <p class="text-sm text-text-muted">Still have questions? Talk with our team.</p>
                <a href="{{ route('contact') }}" class="bg-accent px-5 py-2.5 text-sm font-medium text-on-accent hover:bg-accent-hover transition-quiet">Request a demo</a>
            </div>
        </div>
    </div>
</section>
@endsection
