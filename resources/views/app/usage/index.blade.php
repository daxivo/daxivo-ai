@extends('layouts.app')

@section('title', 'Usage & Reports')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-semibold">Usage & Reports</h1>
        <p class="text-sm text-slate-500">Summaries from manually entered or CSV-imported usage records.</p>
    </div>
    <a href="{{ route('app.usage.export') }}" class="rounded-md border border-slate-300 dark:border-slate-700 px-4 py-2 text-sm font-medium hover:bg-slate-100 dark:hover:bg-slate-800">
        Export CSV
    </a>
</div>

<!-- Bar Chart Summary (pure CSS/SVG, no external library) -->
<div class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5">
    <h2 class="text-base font-semibold mb-4">Recorded Requests by API</h2>
    @php $maxReq = max(1, $summaryByApi->max('total_requests') ?? 1); @endphp
    <div class="space-y-3">
        @forelse($summaryByApi as $row)
            <div>
                <div class="flex flex-wrap items-center justify-between gap-1 text-xs mb-1">
                    <span class="font-medium">{{ $row->api_name }}</span>
                    <span class="text-slate-500">{{ number_format($row->total_requests) }} req · {{ number_format($row->total_errors) }} errors · {{ $row->mean_ms }} ms avg</span>
                </div>
                <div class="h-2.5 w-full rounded bg-slate-100 dark:bg-slate-800 overflow-hidden">
                    <div class="h-full bg-indigo-600 rounded" style="width: {{ min(100, round(($row->total_requests / $maxReq) * 100)) }}%"></div>
                </div>
            </div>
        @empty
            <p class="text-sm text-slate-500">No usage records entered yet.</p>
        @endforelse
    </div>
</div>

@can('create', App\Models\UsageRecord::class)
<div class="grid gap-6 lg:grid-cols-2 min-w-0">
    <form method="POST" action="{{ route('app.usage.store') }}" class="min-w-0 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 sm:p-5 space-y-3">
        @csrf
        <h2 class="text-base font-semibold">Manual Usage Entry</h2>
        <div class="grid gap-3 sm:grid-cols-2 min-w-0">
            <select name="api_id" required class="w-full min-w-0 rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                @foreach($apis as $api)
                    <option value="{{ $api->id }}">{{ $api->name }}</option>
                @endforeach
            </select>
            <input type="date" name="recorded_date" value="{{ now()->toDateString() }}" required class="w-full min-w-0 rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
            <input type="number" name="request_count" placeholder="Request count" min="0" required class="w-full min-w-0 rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
            <input type="number" name="error_count" placeholder="Error count" min="0" required class="w-full min-w-0 rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
            <input type="number" name="avg_response_ms" placeholder="Avg response (ms)" min="0" required class="w-full min-w-0 rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
            <select name="environment_id" class="w-full min-w-0 rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                <option value="">All environments</option>
                @foreach($environments as $env)
                    <option value="{{ $env->id }}">{{ $env->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="w-full sm:w-auto rounded bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">Save Record</button>
    </form>

    <form method="POST" action="{{ route('app.usage.import') }}" enctype="multipart/form-data" class="min-w-0 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 sm:p-5 space-y-3">
        @csrf
        <h2 class="text-base font-semibold">CSV Import</h2>
        <p class="text-xs text-slate-500">Columns: <code class="font-mono break-all">api_slug,recorded_date,request_count,error_count,avg_response_ms</code></p>
        <input type="file" name="csv_file" required accept=".csv,.txt" class="w-full min-w-0 text-sm">
        <button type="submit" class="w-full sm:w-auto rounded bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">Import CSV</button>
    </form>
</div>
@endcan

<div class="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
        <thead class="bg-slate-50 dark:bg-slate-800/50 text-left text-xs font-semibold uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Date</th>
                <th class="px-4 py-3">API</th>
                <th class="px-4 py-3">Requests</th>
                <th class="px-4 py-3">Errors</th>
                <th class="px-4 py-3">Avg (ms)</th>
                <th class="px-4 py-3">Source</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
            @forelse($records as $rec)
                <tr>
                    <td class="px-4 py-3">{{ $rec->recorded_date->toDateString() }}</td>
                    <td class="px-4 py-3 font-medium">{{ $rec->api?->name }}</td>
                    <td class="px-4 py-3">{{ number_format($rec->request_count) }}</td>
                    <td class="px-4 py-3">{{ number_format($rec->error_count) }}</td>
                    <td class="px-4 py-3">{{ $rec->avg_response_ms }}</td>
                    <td class="px-4 py-3 text-xs text-slate-500">{{ $rec->source }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No usage records found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $records->links() }}
@endsection
