@extends('layouts.app')

@section('title', 'APIs')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4" x-data="{ showCreate: false }">
    <div>
        <h1 class="text-2xl font-semibold text-slate-900 dark:text-white">API Portfolio</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">Registered APIs in {{ $workspace->name }}</p>
    </div>
    @can('create', App\Models\Api::class)
        <button type="button" @click="showCreate = !showCreate" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
            Register API
        </button>
    @endcan

    @can('create', App\Models\Api::class)
    <div x-show="showCreate" x-cloak class="w-full rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5">
        <h2 class="text-base font-semibold mb-4">New API Record</h2>
        <form method="POST" action="{{ route('app.apis.store') }}" class="grid gap-4 sm:grid-cols-2">
            @csrf
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">API Name</label>
                <input type="text" name="name" required class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">Category</label>
                <select name="category" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                    <option value="REST">REST</option>
                    <option value="GraphQL">GraphQL</option>
                    <option value="gRPC">gRPC</option>
                    <option value="Inference">Inference</option>
                    <option value="Webhook">Webhook</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">Base URL Reference</label>
                <input type="url" name="base_url" placeholder="https://api.example.com/v1" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">Lifecycle Status</label>
                <select name="lifecycle_status" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                    <option value="active">Active</option>
                    <option value="draft">Draft</option>
                    <option value="deprecated">Deprecated</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-slate-500 mb-1">Description</label>
                <textarea name="description" rows="2" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm"></textarea>
            </div>
            <div class="sm:col-span-2 flex justify-end gap-2">
                <button type="button" @click="showCreate = false" class="rounded border border-slate-300 dark:border-slate-700 px-4 py-2 text-sm">Cancel</button>
                <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">Save API</button>
            </div>
        </form>
    </div>
    @endcan
</div>

<!-- Filters -->
<form method="GET" class="flex flex-wrap gap-3">
    <input type="search" name="search" value="{{ request('search') }}" placeholder="Filter by name or base URL..."
           class="rounded-md border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-1.5 text-sm">
    <select name="status" class="rounded-md border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-1.5 text-sm">
        <option value="">All statuses</option>
        @foreach(['active', 'draft', 'deprecated', 'archived'] as $st)
            <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
        @endforeach
    </select>
    <button type="submit" class="rounded-md border border-slate-300 dark:border-slate-700 px-3 py-1.5 text-sm hover:bg-slate-100 dark:hover:bg-slate-800">Filter</button>
</form>

<!-- Table -->
<div class="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
        <thead class="bg-slate-50 dark:bg-slate-800/50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Category</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Endpoints</th>
                <th class="px-4 py-3">Versions</th>
                <th class="px-4 py-3">Owner</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
            @forelse($apis as $api)
                <tr>
                    <td class="px-4 py-3">
                        <a href="{{ route('app.apis.show', $api) }}" class="font-medium text-indigo-600 dark:text-indigo-400 hover:underline">{{ $api->name }}</a>
                        <div class="text-xs text-slate-500 font-mono truncate max-w-xs">{{ $api->base_url ?? 'No base URL' }}</div>
                    </td>
                    <td class="px-4 py-3">{{ $api->category }}</td>
                    <td class="px-4 py-3">
                        <span class="rounded px-2 py-0.5 text-xs font-medium bg-slate-100 dark:bg-slate-800">{{ ucfirst($api->lifecycle_status) }}</span>
                    </td>
                    <td class="px-4 py-3">{{ $api->endpoints_count }}</td>
                    <td class="px-4 py-3">{{ $api->versions_count }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $api->owner?->name ?? '—' }}</td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('app.apis.show', $api) }}" class="text-xs text-indigo-500 hover:underline">Open</a>
                        @can('delete', $api)
                            <form method="POST" action="{{ route('app.apis.destroy', $api) }}" class="inline" onsubmit="return confirm('Archive this API?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-rose-500 hover:underline">Archive</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">No APIs registered in this workspace.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $apis->links() }}
@endsection
