@extends('layouts.app')

@section('title', 'Endpoints')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4" x-data="{ showCreate: false }">
    <div>
        <h1 class="text-2xl font-semibold">Endpoints</h1>
        <p class="text-sm text-slate-500">Document methods, paths, parameters, and examples.</p>
    </div>
    @can('create', App\Models\Endpoint::class)
        <button type="button" @click="showCreate = !showCreate" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">Add Endpoint</button>
    @endcan

    @can('create', App\Models\Endpoint::class)
    <div x-show="showCreate" x-cloak class="w-full rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5">
        <form method="POST" action="{{ route('app.endpoints.store') }}" class="grid gap-4 sm:grid-cols-3">
            @csrf
            <div>
                <label class="block text-xs text-slate-500 mb-1">API</label>
                <select name="api_id" required class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                    @foreach($apis as $api)
                        <option value="{{ $api->id }}" @selected(request('api_id') == $api->id)>{{ $api->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Method</label>
                <select name="method" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                    @foreach(['GET','POST','PUT','PATCH','DELETE'] as $m)
                        <option value="{{ $m }}">{{ $m }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Path</label>
                <input type="text" name="path" placeholder="/v1/resource" required class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs text-slate-500 mb-1">Summary</label>
                <input type="text" name="summary" required class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Auth Type</label>
                <select name="auth_type" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                    <option value="bearer">Bearer</option>
                    <option value="api_key">API Key</option>
                    <option value="oauth2">OAuth2</option>
                    <option value="basic">Basic</option>
                    <option value="none">None</option>
                </select>
            </div>
            <div class="sm:col-span-3 flex justify-end gap-2">
                <button type="button" @click="showCreate = false" class="rounded border border-slate-300 dark:border-slate-700 px-4 py-2 text-sm">Cancel</button>
                <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-sm font-medium text-white">Save Endpoint</button>
            </div>
        </form>
    </div>
    @endcan
</div>

<div class="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
        <thead class="bg-slate-50 dark:bg-slate-800/50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-4 py-3">Method</th>
                <th class="px-4 py-3">Path</th>
                <th class="px-4 py-3">API</th>
                <th class="px-4 py-3">Summary</th>
                <th class="px-4 py-3">Auth</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
            @forelse($endpoints as $ep)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs font-semibold">{{ $ep->method }}</td>
                    <td class="px-4 py-3 font-mono text-xs">{{ $ep->path }}</td>
                    <td class="px-4 py-3"><a href="{{ route('app.apis.show', $ep->api_id) }}" class="text-indigo-500 hover:underline">{{ $ep->api?->name }}</a></td>
                    <td class="px-4 py-3">{{ $ep->summary }}</td>
                    <td class="px-4 py-3 text-xs text-slate-500">{{ $ep->auth_type }}</td>
                    <td class="px-4 py-3 text-right">
                        @can('delete', $ep)
                            <form method="POST" action="{{ route('app.endpoints.destroy', $ep) }}" class="inline" onsubmit="return confirm('Remove this endpoint?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-rose-500 hover:underline">Delete</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No endpoints documented.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $endpoints->links() }}
@endsection
