@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-semibold text-slate-900 dark:text-white">Daxivo Console</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">AI-powered API governance overview for {{ $workspace->name }}</p>
    </div>
    @can('create', App\Models\Api::class)
        <a href="{{ route('app.apis.index') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">Register API</a>
    @endcan
</div>

@if($searchResults !== null)
    <div class="rounded-lg border border-indigo-500/30 bg-white dark:bg-slate-900 p-5 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Search results for "{{ $search }}"</h2>
            <a href="{{ route('app.dashboard') }}" class="text-xs text-indigo-500 hover:underline">Clear search</a>
        </div>
        <div class="grid gap-4 md:grid-cols-3 text-sm">
            <div>
                <h3 class="font-medium text-slate-500 dark:text-slate-400 mb-2">APIs</h3>
                @forelse($searchResults['apis'] as $api)
                    <a href="{{ route('app.apis.show', $api) }}" class="block py-1 text-indigo-600 dark:text-indigo-400 hover:underline">{{ $api->name }}</a>
                @empty
                    <p class="text-slate-400">No matching APIs.</p>
                @endforelse
            </div>
            <div>
                <h3 class="font-medium text-slate-500 dark:text-slate-400 mb-2">Endpoints</h3>
                @forelse($searchResults['endpoints'] as $ep)
                    <a href="{{ route('app.apis.show', $ep->api_id) }}" class="block py-1 text-slate-700 dark:text-slate-200 hover:underline">
                        <span class="font-mono text-xs">{{ $ep->method }}</span> {{ $ep->path }}
                    </a>
                @empty
                    <p class="text-slate-400">No matching endpoints.</p>
                @endforelse
            </div>
            <div>
                <h3 class="font-medium text-slate-500 dark:text-slate-400 mb-2">Integrations</h3>
                @forelse($searchResults['integrations'] as $proj)
                    <a href="{{ route('app.integrations.index') }}" class="block py-1 text-slate-700 dark:text-slate-200 hover:underline">{{ $proj->name }}</a>
                @empty
                    <p class="text-slate-400">No matching integrations.</p>
                @endforelse
            </div>
        </div>
    </div>
@endif

<!-- Summary Cards -->
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5">
        <div class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Registered APIs</div>
        <div class="mt-2 text-3xl font-semibold text-slate-900 dark:text-white">{{ $totalApis }}</div>
    </div>
    <div class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5">
        <div class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Documented Endpoints</div>
        <div class="mt-2 text-3xl font-semibold text-slate-900 dark:text-white">{{ $endpointCount }}</div>
    </div>
    <div class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5">
        <div class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Open Integration Tasks</div>
        <div class="mt-2 text-3xl font-semibold text-slate-900 dark:text-white">{{ $openTasks->count() }}</div>
    </div>
    <div class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5">
        <div class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Open Issues</div>
        <div class="mt-2 text-3xl font-semibold text-slate-900 dark:text-white">{{ $openIssuesCount }}</div>
    </div>
</div>

<!-- Status Split & Version Spread -->
<div class="grid gap-6 lg:grid-cols-2">
    <div class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5">
        <h2 class="text-base font-semibold text-slate-900 dark:text-white">API Lifecycle Status Split</h2>
        <div class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-3 text-sm">
            @foreach(['active' => 'Active', 'draft' => 'Draft', 'deprecated' => 'Deprecated', 'archived' => 'Archived'] as $key => $label)
                <div class="rounded border border-slate-200 dark:border-slate-800 p-3">
                    <div class="text-xs text-slate-500 dark:text-slate-400">{{ $label }}</div>
                    <div class="mt-1 text-xl font-semibold">{{ $statusSplit[$key] ?? 0 }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5">
        <h2 class="text-base font-semibold text-slate-900 dark:text-white">Version Spread</h2>
        <div class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-3 text-sm">
            @foreach(['active' => 'Active', 'draft' => 'Draft', 'deprecated' => 'Deprecated', 'retired' => 'Retired'] as $key => $label)
                <div class="rounded border border-slate-200 dark:border-slate-800 p-3">
                    <div class="text-xs text-slate-500 dark:text-slate-400">{{ $label }}</div>
                    <div class="mt-1 text-xl font-semibold">{{ $versionSpread[$key] ?? 0 }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Open Tasks & Pending Releases -->
<div class="grid gap-6 lg:grid-cols-2">
    <div class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-semibold text-slate-900 dark:text-white">Open Integration Tasks</h2>
            <a href="{{ route('app.tasks.index') }}" class="text-xs text-indigo-500 hover:underline">View all</a>
        </div>
        @forelse($openTasks as $task)
            <div class="py-2.5 border-b border-slate-100 dark:border-slate-800 last:border-0 flex items-center justify-between gap-3 text-sm">
                <div>
                    <div class="font-medium text-slate-900 dark:text-slate-100">{{ $task->title }}</div>
                    <div class="text-xs text-slate-500">{{ $task->project?->name }} · {{ $task->assignee?->name ?? 'Unassigned' }}</div>
                </div>
                <span class="rounded bg-slate-100 dark:bg-slate-800 px-2 py-0.5 text-xs">{{ str_replace('_', ' ', $task->status) }}</span>
            </div>
        @empty
            <p class="text-sm text-slate-500">No open tasks in this workspace.</p>
        @endforelse
    </div>

    <div class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-semibold text-slate-900 dark:text-white">Recent Activity</h2>
            @can('viewAny', App\Models\AuditLog::class)
                <a href="{{ route('app.audit-logs.index') }}" class="text-xs text-indigo-500 hover:underline">Audit log</a>
            @endcan
        </div>
        @forelse($recentActivity as $log)
            <div class="py-2.5 border-b border-slate-100 dark:border-slate-800 last:border-0 flex items-center justify-between gap-3 text-sm">
                <div>
                    <span class="font-mono text-xs text-indigo-600 dark:text-indigo-400">{{ $log->action }}</span>
                    <span class="text-slate-600 dark:text-slate-300">by {{ $log->user?->name ?? 'System' }}</span>
                </div>
                <span class="text-xs text-slate-400">{{ $log->created_at?->diffForHumans() }}</span>
            </div>
        @empty
            <p class="text-sm text-slate-500">No recorded activity yet.</p>
        @endforelse
    </div>
</div>
@endsection
