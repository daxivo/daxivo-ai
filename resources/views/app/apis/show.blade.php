@extends('layouts.app')

@section('title', $api->name)

@section('content')
<div class="flex flex-wrap items-start justify-between gap-4">
    <div>
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
            <a href="{{ route('app.apis.index') }}" class="hover:underline">APIs</a> / <span>{{ $api->slug }}</span>
        </div>
        <h1 class="text-2xl font-semibold text-slate-900 dark:text-white">{{ $api->name }}</h1>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $api->description }}</p>
        <div class="mt-2 flex flex-wrap gap-3 text-xs">
            <span class="rounded bg-slate-200 dark:bg-slate-800 px-2 py-0.5">{{ $api->category }}</span>
            <span class="rounded bg-slate-200 dark:bg-slate-800 px-2 py-0.5">{{ ucfirst($api->lifecycle_status) }}</span>
            @if($api->base_url)<span class="font-mono text-slate-400">{{ $api->base_url }}</span>@endif
        </div>
    </div>
</div>

@can('update', $api)
<div class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5" x-data="{ open: false }">
    <button type="button" @click="open = !open" class="text-sm font-medium text-indigo-500 hover:underline">Edit API Details</button>
    <form x-show="open" x-cloak method="POST" action="{{ route('app.apis.update', $api) }}" class="mt-4 grid gap-4 sm:grid-cols-2">
        @csrf @method('PUT')
        <div>
            <label class="block text-xs text-slate-500 mb-1">Name</label>
            <input type="text" name="name" value="{{ $api->name }}" required class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Category</label>
            <input type="text" name="category" value="{{ $api->category }}" required class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Base URL</label>
            <input type="url" name="base_url" value="{{ $api->base_url }}" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Lifecycle Status</label>
            <select name="lifecycle_status" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                @foreach(['draft', 'active', 'deprecated', 'archived'] as $st)
                    <option value="{{ $st }}" @selected($api->lifecycle_status === $st)>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs text-slate-500 mb-1">Description</label>
            <textarea name="description" rows="2" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">{{ $api->description }}</textarea>
        </div>
        <div class="sm:col-span-2">
            <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">Save changes</button>
        </div>
    </form>
</div>
@endcan

<!-- Endpoints -->
<div class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-base font-semibold">Endpoints ({{ $api->endpoints->count() }})</h2>
        <a href="{{ route('app.endpoints.index', ['api_id' => $api->id]) }}" class="text-xs text-indigo-500 hover:underline">Manage endpoints</a>
    </div>
    @forelse($api->endpoints as $ep)
        <div class="rounded border border-slate-200 dark:border-slate-800 p-3 text-sm">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <span class="font-mono text-xs font-semibold px-2 py-0.5 rounded bg-indigo-500/10 text-indigo-500">{{ $ep->method }}</span>
                    <span class="font-mono ml-2">{{ $ep->path }}</span>
                </div>
                <span class="text-xs text-slate-500">Auth: {{ $ep->auth_type }}</span>
            </div>
            <p class="mt-1 text-slate-600 dark:text-slate-300">{{ $ep->summary }}</p>
        </div>
    @empty
        <p class="text-sm text-slate-500">No endpoints documented yet.</p>
    @endforelse
</div>

<!-- Auth Configs (Encrypted, masked) -->
<div class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 space-y-4">
    <h2 class="text-base font-semibold">Authentication Configurations</h2>
    @forelse($api->authConfigs as $cfg)
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-2 text-sm">
            <div>
                <div class="font-medium">{{ $cfg->name }} <span class="text-xs text-slate-500">({{ $cfg->auth_type }})</span></div>
                <div class="text-xs font-mono text-slate-400">{{ $cfg->maskedSecret() }}</div>
            </div>
            @can('delete', $cfg)
                <form method="POST" action="{{ route('app.auth-configs.destroy', $cfg) }}">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs text-rose-500 hover:underline">Remove</button>
                </form>
            @endcan
        </div>
    @empty
        <p class="text-sm text-slate-500">No authentication configurations recorded.</p>
    @endforelse

    @can('create', App\Models\AuthConfig::class)
    <form method="POST" action="{{ route('app.apis.auth-configs.store', $api) }}" class="pt-3 border-t border-slate-200 dark:border-slate-800 grid gap-3 sm:grid-cols-4">
        @csrf
        <input type="text" name="name" placeholder="Config name" required class="rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-1.5 text-sm">
        <select name="auth_type" class="rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-1.5 text-sm">
            <option value="bearer">Bearer</option>
            <option value="api_key">API Key</option>
            <option value="oauth2">OAuth2</option>
            <option value="basic">Basic</option>
        </select>
        <input type="text" name="secret_reference" placeholder="Secret reference (e.g. vault://...)" class="rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-1.5 text-sm">
        <input type="password" name="secret_value" placeholder="Or encrypted value" class="rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-1.5 text-sm">
        <div class="sm:col-span-4">
            <button type="submit" class="rounded bg-indigo-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-indigo-500">Save Auth Config</button>
        </div>
    </form>
    @endcan
</div>
@endsection
