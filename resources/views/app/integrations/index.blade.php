@extends('layouts.app')

@section('title', 'Integrations')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4" x-data="{ showCreate: false }">
    <div>
        <h1 class="text-2xl font-semibold">Integration Projects</h1>
        <p class="text-sm text-slate-500">Coordinate participating APIs, owners, priority, and target dates.</p>
    </div>
    @can('create', App\Models\IntegrationProject::class)
        <button type="button" @click="showCreate = !showCreate" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">New Project</button>
    @endcan

    @can('create', App\Models\IntegrationProject::class)
    <div x-show="showCreate" x-cloak class="w-full rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5">
        <form method="POST" action="{{ route('app.integrations.store') }}" class="grid gap-4 sm:grid-cols-2">
            @csrf
            <div>
                <label class="block text-xs text-slate-500 mb-1">Project Name</label>
                <input type="text" name="name" required class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Target Date</label>
                <input type="date" name="target_date" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Priority</label>
                <select name="priority" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                    <option value="low">Low</option>
                    <option value="medium" selected>Medium</option>
                    <option value="high">High</option>
                    <option value="critical">Critical</option>
                </select>
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Status</label>
                <select name="status" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                    <option value="planning">Planning</option>
                    <option value="active">Active</option>
                    <option value="completed">Completed</option>
                    <option value="on_hold">On hold</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs text-slate-500 mb-1">Objective</label>
                <textarea name="objective" rows="2" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm"></textarea>
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Participating APIs</label>
                <select name="api_ids[]" multiple class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm h-24">
                    @foreach($apis as $api)
                        <option value="{{ $api->id }}">{{ $api->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Members</label>
                <select name="member_ids[]" multiple class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm h-24">
                    @foreach($members as $m)
                        <option value="{{ $m->id }}">{{ $m->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2 flex justify-end">
                <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-sm font-medium text-white">Save Project</button>
            </div>
        </form>
    </div>
    @endcan
</div>

<div class="grid gap-4 md:grid-cols-2">
    @forelse($projects as $proj)
        <div class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 space-y-3">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <h2 class="text-base font-semibold">{{ $proj->name }}</h2>
                    <p class="text-xs text-slate-500">Target: {{ $proj->target_date?->toDateString() ?? 'Unset' }} · Priority: {{ ucfirst($proj->priority) }}</p>
                </div>
                <span class="rounded bg-slate-100 dark:bg-slate-800 px-2 py-0.5 text-xs">{{ ucfirst(str_replace('_', ' ', $proj->status)) }}</span>
            </div>
            <p class="text-sm text-slate-600 dark:text-slate-300">{{ $proj->objective }}</p>
            <div class="text-xs text-slate-500">
                APIs: {{ $proj->apis->pluck('name')->join(', ') ?: 'None' }}
            </div>
            <div class="text-xs text-slate-500">
                Tasks: {{ $proj->tasks_count }} · Members: {{ $proj->members->pluck('name')->join(', ') ?: 'None' }}
            </div>
            <div class="pt-3 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between gap-2" x-data="{ editing: false }">
                @can('update', $proj)
                    <button type="button" @click="editing = !editing" class="text-xs text-blue-500 hover:underline">Edit project</button>
                @endcan
                @can('delete', $proj)
                    <form method="POST" action="{{ route('app.integrations.destroy', $proj) }}" onsubmit="return confirm('Archive this integration project?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs text-rose-500 hover:underline">Archive</button>
                    </form>
                @endcan
                @can('update', $proj)
                <form x-show="editing" x-cloak method="POST" action="{{ route('app.integrations.update', $proj) }}" class="w-full mt-3 space-y-2 border-t border-slate-200 dark:border-slate-800 pt-3">
                    @csrf @method('PUT')
                    <input type="text" name="name" value="{{ $proj->name }}" required class="w-full rounded-sm border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-[#0b0f17] px-2.5 py-1.5 text-xs">
                    <div class="grid grid-cols-2 gap-2">
                        <select name="priority" class="rounded-sm border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-[#0b0f17] px-2.5 py-1.5 text-xs">
                            @foreach(['low', 'medium', 'high', 'critical'] as $p)
                                <option value="{{ $p }}" @selected($proj->priority === $p)>{{ ucfirst($p) }}</option>
                            @endforeach
                        </select>
                        <select name="status" class="rounded-sm border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-[#0b0f17] px-2.5 py-1.5 text-xs">
                            @foreach(['planning', 'active', 'completed', 'on_hold'] as $s)
                                <option value="{{ $s }}" @selected($proj->status === $s)>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="rounded-sm bg-[#2563eb] px-3 py-1.5 text-xs text-white">Save</button>
                </form>
                @endcan
            </div>
        </div>
    @empty
        <div class="md:col-span-2 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-8 text-center text-sm text-slate-500">
            No integration projects yet.
        </div>
    @endforelse
</div>
{{ $projects->links() }}
@endsection
