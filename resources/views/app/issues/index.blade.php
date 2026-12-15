@extends('layouts.app')

@section('title', 'Issues')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4" x-data="{ showCreate: false }">
    <div>
        <h1 class="text-2xl font-semibold">Issues</h1>
        <p class="text-sm text-slate-500">Log defects and documentation gaps linked to APIs.</p>
    </div>
    @can('create', App\Models\Issue::class)
        <button type="button" @click="showCreate = !showCreate" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">Log Issue</button>
    @endcan

    @can('create', App\Models\Issue::class)
    <div x-show="showCreate" x-cloak class="w-full rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5">
        <form method="POST" action="{{ route('app.issues.store') }}" class="grid gap-4 sm:grid-cols-3">
            @csrf
            <div>
                <label class="block text-xs text-slate-500 mb-1">API (optional)</label>
                <select name="api_id" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                    <option value="">General</option>
                    @foreach($apis as $api)
                        <option value="{{ $api->id }}">{{ $api->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Title</label>
                <input type="text" name="title" required class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Severity</label>
                <select name="severity" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                    <option value="low">Low</option>
                    <option value="medium" selected>Medium</option>
                    <option value="high">High</option>
                    <option value="critical">Critical</option>
                </select>
            </div>
            <div class="sm:col-span-3">
                <label class="block text-xs text-slate-500 mb-1">Description</label>
                <textarea name="description" rows="2" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm"></textarea>
            </div>
            <div class="sm:col-span-3 flex justify-end">
                <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-sm font-medium text-white">Save Issue</button>
            </div>
        </form>
    </div>
    @endcan
</div>

<div class="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
        <thead class="bg-slate-50 dark:bg-slate-800/50 text-left text-xs font-semibold uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Issue</th>
                <th class="px-4 py-3">API</th>
                <th class="px-4 py-3">Severity</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
            @forelse($issues as $issue)
                <tr>
                    <td class="px-4 py-3">
                        <div class="font-medium">{{ $issue->title }}</div>
                        <div class="text-xs text-slate-500">{{ $issue->description }}</div>
                    </td>
                    <td class="px-4 py-3 text-slate-500">{{ $issue->api?->name ?? 'General' }}</td>
                    <td class="px-4 py-3 uppercase text-xs">{{ $issue->severity }}</td>
                    <td class="px-4 py-3">
                        @can('update', $issue)
                            <form method="POST" action="{{ route('app.issues.update', $issue) }}" class="inline">
                                @csrf @method('PUT')
                                <select name="status" onchange="this.form.submit()" class="rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-2 py-1 text-xs">
                                    @foreach(['open', 'in_progress', 'resolved', 'closed'] as $st)
                                        <option value="{{ $st }}" @selected($issue->status === $st)>{{ str_replace('_', ' ', ucfirst($st)) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        @else
                            <span class="text-xs">{{ str_replace('_', ' ', $issue->status) }}</span>
                        @endcan
                    </td>
                    <td class="px-4 py-3 text-right">
                        @can('delete', $issue)
                            <form method="POST" action="{{ route('app.issues.destroy', $issue) }}" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-rose-500 hover:underline">Delete</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No issues logged.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $issues->links() }}
@endsection
