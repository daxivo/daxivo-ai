@extends('layouts.app')

@section('title', 'Daxivo Console')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="font-display text-2xl font-semibold text-slate-900 dark:text-white">Daxivo Console</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">API governance &amp; analytics overview for {{ $workspace->name }}</p>
    </div>
    <div class="flex flex-wrap gap-2">
        @can('create', App\Models\Api::class)
            <a href="{{ route('app.apis.index') }}" class="rounded-sm bg-[#2563eb] px-3.5 py-2 text-xs font-medium text-white hover:bg-blue-500 transition">+ Register API</a>
        @endcan
        @can('create', App\Models\Endpoint::class)
            <a href="{{ route('app.endpoints.index') }}" class="rounded-sm border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#141a29] px-3.5 py-2 text-xs font-medium hover:border-blue-500 transition">+ Add Endpoint</a>
        @endcan
        @can('create', App\Models\Release::class)
            <a href="{{ route('app.releases.index') }}" class="rounded-sm border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#141a29] px-3.5 py-2 text-xs font-medium hover:border-blue-500 transition">Releases ({{ $pendingReleases->count() }})</a>
        @endcan
    </div>
</div>

@if($searchResults !== null)
    <div class="rounded-sm border border-blue-500/40 bg-white dark:bg-[#141a29] p-5 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Search results for "{{ $search }}"</h2>
            <a href="{{ route('app.dashboard') }}" class="text-xs text-blue-500 hover:underline">Clear search</a>
        </div>
        <div class="grid gap-4 md:grid-cols-3 text-sm">
            <div>
                <h3 class="font-medium text-slate-500 dark:text-slate-400 mb-2">APIs</h3>
                @forelse($searchResults['apis'] as $api)
                    <a href="{{ route('app.apis.show', $api) }}" class="block py-1 text-blue-600 dark:text-blue-400 hover:underline">{{ $api->name }}</a>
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

<!-- Primary KPI Cards -->
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="rounded-sm border border-slate-200 dark:border-slate-800 bg-white dark:bg-[#141a29] p-5 flex items-start justify-between">
        <div>
            <div class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Registered APIs</div>
            <div class="mt-2 text-3xl font-semibold text-slate-900 dark:text-white">{{ $totalApis }}</div>
            <div class="mt-1 text-xs text-slate-400">{{ $endpointCount }} documented endpoints</div>
        </div>
        <span class="rounded-sm bg-blue-500/10 p-2 text-blue-500">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375"/></svg>
        </span>
    </div>

    <div class="rounded-sm border border-slate-200 dark:border-slate-800 bg-white dark:bg-[#141a29] p-5 flex items-start justify-between">
        <div>
            <div class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Recorded Requests</div>
            <div class="mt-2 text-3xl font-semibold text-slate-900 dark:text-white">{{ number_format($totalRequests) }}</div>
            <div class="mt-1 text-xs text-slate-400">{{ $meanLatencyMs }} ms avg · {{ $errorRate }}% errors</div>
        </div>
        <span class="rounded-sm bg-emerald-500/10 p-2 text-emerald-500">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/></svg>
        </span>
    </div>

    <div class="rounded-sm border border-slate-200 dark:border-slate-800 bg-white dark:bg-[#141a29] p-5 flex items-start justify-between">
        <div>
            <div class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Active Integrations</div>
            <div class="mt-2 text-3xl font-semibold text-slate-900 dark:text-white">{{ $activeIntegrationsCount }}</div>
            <div class="mt-1 text-xs text-slate-400">{{ $openTasks->count() }} open tasks</div>
        </div>
        <span class="rounded-sm bg-indigo-500/10 p-2 text-indigo-400">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244"/></svg>
        </span>
    </div>

    <div class="rounded-sm border border-slate-200 dark:border-slate-800 bg-white dark:bg-[#141a29] p-5 flex items-start justify-between">
        <div>
            <div class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Open Issues</div>
            <div class="mt-2 text-3xl font-semibold text-slate-900 dark:text-white">{{ $openIssuesCount }}</div>
            <div class="mt-1 text-xs text-slate-400">{{ $pendingReleases->count() }} releases pending review</div>
        </div>
        <span class="rounded-sm bg-amber-500/10 p-2 text-amber-500">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>
        </span>
    </div>
</div>

<!-- Analytical Charts Row -->
<div class="grid gap-6 lg:grid-cols-12">
    <!-- 14-Day Usage Trend SVG Chart -->
    <div class="lg:col-span-7 rounded-sm border border-slate-200 dark:border-slate-800 bg-white dark:bg-[#141a29] p-5 space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-base font-semibold text-slate-900 dark:text-white">Recorded Usage Trend</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Daily request volume from manual &amp; CSV usage entries</p>
            </div>
            <a href="{{ route('app.usage.index') }}" class="text-xs text-blue-500 hover:underline">Manage usage &rarr;</a>
        </div>

        @if($usageTrend->isNotEmpty())
            @php
                $maxReq = max(1, (int) $usageTrend->max('requests'));
                $count = $usageTrend->count();
                $barWidth = max(14, min(36, intval(460 / max(1, $count)) - 8));
                $step = intval(520 / max(1, $count));
            @endphp
            <svg viewBox="0 0 560 170" class="w-full h-44" role="img" aria-label="Recorded daily usage bar chart">
                <line x1="20" y1="20" x2="540" y2="20" stroke="currentColor" stroke-opacity="0.1" />
                <line x1="20" y1="75" x2="540" y2="75" stroke="currentColor" stroke-opacity="0.1" />
                <line x1="20" y1="130" x2="540" y2="130" stroke="currentColor" stroke-opacity="0.2" />
                @foreach($usageTrend as $i => $row)
                    @php
                        $h = max(4, (int) round(($row->requests / $maxReq) * 105));
                        $x = 24 + ($i * $step);
                        $y = 130 - $h;
                    @endphp
                    <g>
                        <rect x="{{ $x }}" y="{{ $y }}" width="{{ $barWidth }}" height="{{ $h }}" rx="2" fill="#2563eb" opacity="0.88">
                            <title>{{ $row->recorded_date->toDateString() }}: {{ number_format($row->requests) }} requests, {{ $row->errors }} errors</title>
                        </rect>
                        <text x="{{ $x + ($barWidth / 2) }}" y="148" text-anchor="middle" fill="currentColor" opacity="0.55" font-size="9">
                            {{ $row->recorded_date->format('m/d') }}
                        </text>
                    </g>
                @endforeach
            </svg>
        @else
            <div class="h-44 flex items-center justify-center border border-dashed border-slate-300 dark:border-slate-700 text-sm text-slate-500">
                No usage records yet. Enter or import CSV data under Usage &amp; Reports.
            </div>
        @endif
    </div>

    <!-- Lifecycle & Test Execution Breakdown -->
    <div class="lg:col-span-5 rounded-sm border border-slate-200 dark:border-slate-800 bg-white dark:bg-[#141a29] p-5 space-y-5">
        <div>
            <h2 class="text-base font-semibold text-slate-900 dark:text-white">Portfolio &amp; Quality Breakdown</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">API lifecycle distribution and test outcomes</p>
        </div>

        <!-- Lifecycle Segmented Bar -->
        <div class="space-y-2">
            <div class="text-xs font-medium text-slate-500">API Lifecycle ({{ $totalApis }})</div>
            @php $safeTotal = max(1, $totalApis); @endphp
            <div class="h-3 w-full rounded-sm bg-slate-100 dark:bg-slate-800 overflow-hidden flex">
                <div class="bg-emerald-500" style="width: {{ round((($statusSplit['active'] ?? 0) / $safeTotal) * 100) }}%"></div>
                <div class="bg-blue-500" style="width: {{ round((($statusSplit['draft'] ?? 0) / $safeTotal) * 100) }}%"></div>
                <div class="bg-amber-500" style="width: {{ round((($statusSplit['deprecated'] ?? 0) / $safeTotal) * 100) }}%"></div>
                <div class="bg-slate-500" style="width: {{ round((($statusSplit['archived'] ?? 0) / $safeTotal) * 100) }}%"></div>
            </div>
            <div class="grid grid-cols-4 gap-2 text-xs pt-1">
                <div><span class="inline-block h-2 w-2 rounded-full bg-emerald-500 mr-1"></span>Active: {{ $statusSplit['active'] ?? 0 }}</div>
                <div><span class="inline-block h-2 w-2 rounded-full bg-blue-500 mr-1"></span>Draft: {{ $statusSplit['draft'] ?? 0 }}</div>
                <div><span class="inline-block h-2 w-2 rounded-full bg-amber-500 mr-1"></span>Depr: {{ $statusSplit['deprecated'] ?? 0 }}</div>
                <div><span class="inline-block h-2 w-2 rounded-full bg-slate-500 mr-1"></span>Arch: {{ $statusSplit['archived'] ?? 0 }}</div>
            </div>
        </div>

        <!-- Version Spread & Test Results -->
        <div class="grid grid-cols-2 gap-3 pt-2 border-t border-slate-200 dark:border-slate-800 text-xs">
            <div class="rounded-sm border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-[#0b0f17] p-3 space-y-1">
                <div class="text-slate-400">Versions</div>
                <div>Active: <strong>{{ $versionSpread['active'] ?? 0 }}</strong> · Draft: <strong>{{ $versionSpread['draft'] ?? 0 }}</strong></div>
                <div>Deprecated: <strong>{{ $versionSpread['deprecated'] ?? 0 }}</strong></div>
            </div>
            <div class="rounded-sm border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-[#0b0f17] p-3 space-y-1">
                <div class="text-slate-400">Test Results</div>
                <div class="text-emerald-500">Pass: <strong>{{ $testStats['pass'] ?? 0 }}</strong></div>
                <div class="text-rose-500">Fail: <strong>{{ $testStats['fail'] ?? 0 }}</strong> · Blocked: <strong>{{ $testStats['blocked'] ?? 0 }}</strong></div>
            </div>
        </div>
    </div>
</div>

<!-- Open Tasks & Recent Activity -->
<div class="grid gap-6 lg:grid-cols-2">
    <div class="rounded-sm border border-slate-200 dark:border-slate-800 bg-white dark:bg-[#141a29] p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-semibold text-slate-900 dark:text-white">Open Integration Tasks</h2>
            <a href="{{ route('app.tasks.index') }}" class="text-xs text-blue-500 hover:underline">View all</a>
        </div>
        @forelse($openTasks as $task)
            <div class="py-2.5 border-b border-slate-100 dark:border-slate-800 last:border-0 flex items-center justify-between gap-3 text-sm">
                <div>
                    <div class="font-medium text-slate-900 dark:text-slate-100">{{ $task->title }}</div>
                    <div class="text-xs text-slate-500">{{ $task->project?->name }} · {{ $task->assignee?->name ?? 'Unassigned' }}</div>
                </div>
                <span class="rounded-sm bg-slate-100 dark:bg-slate-800 px-2 py-0.5 text-xs">{{ str_replace('_', ' ', $task->status) }}</span>
            </div>
        @empty
            <p class="text-sm text-slate-500">No open tasks in this workspace.</p>
        @endforelse
    </div>

    <div class="rounded-sm border border-slate-200 dark:border-slate-800 bg-white dark:bg-[#141a29] p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-semibold text-slate-900 dark:text-white">Recent Activity</h2>
            @can('viewAny', App\Models\AuditLog::class)
                <a href="{{ route('app.audit-logs.index') }}" class="text-xs text-blue-500 hover:underline">Audit log</a>
            @endcan
        </div>
        @forelse($recentActivity as $log)
            <div class="py-2.5 border-b border-slate-100 dark:border-slate-800 last:border-0 flex items-center justify-between gap-3 text-sm">
                <div>
                    <span class="font-mono text-xs text-blue-600 dark:text-blue-400">{{ $log->action }}</span>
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
