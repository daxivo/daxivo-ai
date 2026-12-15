@extends('layouts.app')

@section('title', 'Audit Log')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-semibold">Audit Log</h1>
        <p class="text-sm text-slate-500">Read-only record of workspace actions.</p>
    </div>
    <form method="GET" class="flex gap-2">
        <input type="search" name="action" value="{{ request('action') }}" placeholder="Filter by action..."
               class="rounded border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-1.5 text-sm">
        <button type="submit" class="rounded border border-slate-300 dark:border-slate-700 px-3 py-1.5 text-sm">Filter</button>
    </form>
</div>

<div class="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
        <thead class="bg-slate-50 dark:bg-slate-800/50 text-left text-xs font-semibold uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Timestamp</th>
                <th class="px-4 py-3">User</th>
                <th class="px-4 py-3">Action</th>
                <th class="px-4 py-3">Details</th>
                <th class="px-4 py-3">IP</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
            @forelse($logs as $log)
                <tr>
                    <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                    <td class="px-4 py-3">{{ $log->user?->name ?? 'System' }}</td>
                    <td class="px-4 py-3 font-mono text-xs text-indigo-500">{{ $log->action }}</td>
                    <td class="px-4 py-3 font-mono text-xs text-slate-500 max-w-md truncate">{{ $log->new_values ? json_encode($log->new_values) : '—' }}</td>
                    <td class="px-4 py-3 text-xs text-slate-500">{{ $log->ip_address ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No audit entries found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $logs->links() }}
@endsection
