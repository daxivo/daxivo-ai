@extends('layouts.public')

@section('title', 'Technology Showcase — Daxivo')
@section('meta_description', 'Ecosystem technologies around the Daxivo API documentation concept.')

@section('content')
<section class="border-b border-border bg-bg py-16">
    <div class="mx-auto w-full max-w-shell px-margin">
        <div class="max-w-4xl space-y-6">
            <div class="border border-link bg-surface p-4 text-sm font-strong text-text" role="note">
                These technologies illustrate the ecosystem around the product concept. They are not integrated into the Daxivo application.
            </div>
            <p class="text-xs tracking-label text-text-faint case-label">Technology Showcase</p>
            <h1 class="font-display text-4xl sm:text-5xl font-heading tracking-heading">Inference and GPU computing ecosystem</h1>
            <p class="text-base text-text-muted">Teams documenting model inference endpoints often work alongside the technologies below. Daxivo itself stores API records, documentation, versions, and test logs without connecting to these runtimes.</p>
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
        <a href="{{ route('nim-demo') }}" class="text-sm text-link hover:underline shrink-0">Open NIM concept demo &rarr;</a>
    </div>
</section>
@endsection
