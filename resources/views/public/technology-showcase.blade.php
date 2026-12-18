@extends('layouts.public')

@section('title', 'Technology Showcase — Daxivo')
@section('meta_description', 'Ecosystem technologies around the Daxivo API documentation concept.')

@section('content')
<section class="border-b border-border bg-bg py-16">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-10 lg:grid-cols-12 items-center">
        <div class="lg:col-span-7 space-y-6">
            <div class="border border-link bg-surface p-4 text-sm font-strong text-text" role="note">
                These technologies illustrate the ecosystem around the product concept. They are not integrated into the Daxivo application.
            </div>
            <p class="text-xs tracking-label text-text-faint case-label">Technology Showcase</p>
            <h1 class="font-display text-4xl sm:text-5xl font-heading tracking-heading">Inference and GPU computing ecosystem</h1>
            <p class="text-base text-text-muted leading-relaxed">Teams documenting model inference endpoints often work alongside the technologies below. Daxivo Console stores API records, documentation, versions, and test logs without connecting to these runtimes.</p>
        </div>
        <div class="lg:col-span-5 border border-border bg-surface p-6">
            <svg viewBox="0 0 360 150" class="w-full h-auto" role="img" aria-label="Ecosystem diagram connecting Inference APIs to Daxivo Documentation">
                <line x1="95" y1="75" x2="210" y2="75" stroke="#3b82f6" stroke-width="2" class="svg-flow-line" />
                <rect x="20" y="38" width="90" height="74" rx="4" fill="var(--dax-bg)" stroke="var(--dax-border-strong)" stroke-width="1.5" />
                <text x="65" y="72" text-anchor="middle" fill="var(--dax-text)" font-size="11" font-weight="600">Inference</text>
                <text x="65" y="88" text-anchor="middle" fill="var(--dax-text-faint)" font-size="10">NIM / Triton</text>
                <rect x="210" y="38" width="130" height="74" rx="4" fill="var(--dax-bg)" stroke="#3b82f6" stroke-width="1.5" />
                <text x="275" y="72" text-anchor="middle" fill="var(--dax-link)" font-size="11" font-weight="600">Daxivo Console</text>
                <text x="275" y="88" text-anchor="middle" fill="var(--dax-text-faint)" font-size="10">Specs &amp; Versions</text>
            </svg>
        </div>
    </div>
</section>

<section class="border-b border-border bg-bg-subtle py-16">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-6 md:grid-cols-2">
        <div class="border border-border bg-surface p-6 space-y-2">
            <h2 class="font-display text-xl font-heading">NVIDIA NIM</h2>
            <p class="text-sm text-text-muted">Packaged inference microservices with APIs for supported models.</p>
        </div>
        <div class="border border-border bg-surface p-6 space-y-2">
            <h2 class="font-display text-xl font-heading">NVIDIA Dynamo-Triton</h2>
            <p class="text-sm text-text-muted">Formerly Triton Inference Server; serves models from different frameworks.</p>
        </div>
        <div class="border border-border bg-surface p-6 space-y-2">
            <h2 class="font-display text-xl font-heading">NVIDIA RAPIDS</h2>
            <p class="text-sm text-text-muted">GPU-accelerated data science libraries.</p>
        </div>
        <div class="border border-border bg-surface p-6 space-y-2">
            <h2 class="font-display text-xl font-heading">NVIDIA CUDA</h2>
            <p class="text-sm text-text-muted">Parallel computing platform and programming model for NVIDIA GPUs.</p>
        </div>
    </div>
</section>

<section class="bg-bg py-12">
    <div class="mx-auto w-full max-w-shell px-margin flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <p class="text-xs text-text-muted">NVIDIA and related marks are trademarks of NVIDIA Corporation. No partnership or endorsement is implied.</p>
        <div class="flex flex-wrap gap-3 shrink-0">
            <a href="{{ route('nim-demo') }}" class="border border-border-strong bg-surface px-4 py-2 text-sm hover:border-link transition-quiet">Open NIM concept demo</a>
            <a href="{{ route('contact') }}" class="bg-accent px-4 py-2 text-sm text-on-accent hover:bg-accent-hover transition-quiet">Request a demo</a>
        </div>
    </div>
</section>
@endsection
