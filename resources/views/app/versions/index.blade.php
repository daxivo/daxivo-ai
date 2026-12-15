@extends('layouts.app')

@section('title', 'Versions')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4" x-data="{ showCreate: false }">
    <div>
        <h1 class="text-2xl font-semibold">API Versions</h1>
        <p class="text-sm text-slate-500">Track version history, release notes, and deprecation status.</p>
    </div>
    @can('create', App\Models\ApiVersion::class)
        <button type="button" @click="showCreate = !showCreate" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">Add Version</button>
    @endcan

    @can('create', App\Models\ApiVersion::class)
    <div x-show="showCreate" x-cloak class="w-full rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5">
        <form method="POST" action="{{ route('app.versions.store') }}" class="grid gap-4 sm:grid-cols-3">
            @csrf
            <div>
                <label class="block text-xs text-slate-500 mb-1">API</label>
                <select name="api_id" required class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                    @foreach($apis as $api)
                        <option value="{{ $api->id }}">{{ $api->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Version Number</label>
                <input type="text" name="version_number" placeholder="1.1.0" required class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Status</label>
                <select name="status" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                    <option value="draft">Draft</option>
                    <option value="active">Active</option>
                    <option value="deprecated">Deprecated</option>
                    <option value="retired">Retired</option>
                </select>
            </div>
            <div class="sm:col-span-3">
                <label class="block text-xs text-slate-500 mb-1">Release Notes</label>
                <textarea name="release_notes" rows="2" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm"></textarea>
            </div>
            <div class="sm:col-span-3 flex justify-end gap-2">
                <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-sm font-medium text-white">Save Version</button>
            </div>
        </form>
    </div>
    @endcan
</div>

<div class="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
        <thead class="bg-slate-50 dark:bg-slate-800/50 text-left text-xs font-semibold uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">API</th>
                <th class="px-4 py-3">Version</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Release Notes</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
            @forelse($versions as $ver)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $ver->api?->name }}</td>
                    <td class="px-4 py-3 font-mono">v{{ $ver->version_number }}</td>
                    <td class="px-4 py-3">
                        @can('update', $ver)
                            <form method="POST" action="{{ route('app.versions.update', $ver) }}" class="inline">
                                @csrf @method('PUT')
                                <select name="status" onchange="this.form.submit()" class="rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-2 py-1 text-xs">
                                    @foreach(['draft', 'active', 'deprecated', 'retired'] as $st)
                                        <option value="{{ $st }}" @selected($ver->status === $st)>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        @else
                            <span class="rounded bg-slate-100 dark:bg-slate-800 px-2 py-0.5 text-xs">{{ ucfirst($ver->status) }}</span>
                        @endcan
                    </td>
                    <td class="px-4 py-3 text-slate-500 max-w-md truncate">{{ $ver->release_notes ?? '—' }}</td>
                    <td class="px-4 py-3 text-right">
                        @can('delete', $ver)
                            <form method="POST" action="{{ route('app.versions.destroy', $ver) }}" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-rose-500 hover:underline">Delete</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No versions recorded yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $versions->links() }}
@endsection
