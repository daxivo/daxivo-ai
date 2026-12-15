@extends('layouts.app')

@section('title', 'Workspaces & Environments')

@section('content')
<div>
    <h1 class="text-2xl font-semibold">Workspaces & Environments</h1>
    <p class="text-sm text-slate-500">Manage organization workspaces and environments for {{ $activeWorkspace->name }}.</p>
</div>

<div class="grid gap-6 lg:grid-cols-2">
    <div class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 space-y-4">
        <h2 class="text-base font-semibold">Workspaces</h2>
        @foreach($workspaces as $ws)
            <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-2 text-sm">
                <div>
                    <div class="font-medium">{{ $ws->name }} @if($ws->id === $activeWorkspace->id)<span class="text-xs text-indigo-500">(Active)</span>@endif</div>
                    <div class="text-xs text-slate-500">{{ $ws->apis_count }} APIs</div>
                </div>
            </div>
        @endforeach

        @can('create', App\Models\Workspace::class)
        <form method="POST" action="{{ route('app.workspaces.store') }}" class="pt-3 space-y-3">
            @csrf
            <input type="text" name="name" placeholder="New workspace name" required class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
            <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-xs font-medium text-white">Create Workspace</button>
        </form>
        @endcan
    </div>

    <div class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 space-y-4">
        <h2 class="text-base font-semibold">Environments ({{ $activeWorkspace->name }})</h2>
        @forelse($environments as $env)
            <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-2 text-sm">
                <div>
                    <div class="font-medium">{{ $env->name }} @if($env->is_production)<span class="text-xs text-amber-500">(Production)</span>@endif</div>
                    <div class="text-xs font-mono text-slate-500">{{ $env->base_url_template ?? 'No base URL template' }}</div>
                </div>
                @can('delete', $env)
                    <form method="POST" action="{{ route('app.environments.destroy', $env) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs text-rose-500 hover:underline">Remove</button>
                    </form>
                @endcan
            </div>
        @empty
            <p class="text-sm text-slate-500">No environments defined.</p>
        @endforelse

        @can('create', App\Models\Environment::class)
        <form method="POST" action="{{ route('app.environments.store') }}" class="pt-3 space-y-3">
            @csrf
            <input type="text" name="name" placeholder="Environment name (e.g. QA)" required class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
            <input type="url" name="base_url_template" placeholder="Base URL template (optional)" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
            <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="is_production" value="1"> Mark as production</label>
            <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-xs font-medium text-white">Add Environment</button>
        </form>
        @endcan
    </div>
</div>
@endsection
