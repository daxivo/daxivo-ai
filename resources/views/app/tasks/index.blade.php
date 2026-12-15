@extends('layouts.app')

@section('title', 'Tasks')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4" x-data="{ showCreate: false }">
    <div>
        <h1 class="text-2xl font-semibold">Integration Tasks</h1>
        <p class="text-sm text-slate-500">Track integration tasks, assignees, and due dates.</p>
    </div>
    @can('create', App\Models\IntegrationTask::class)
        <button type="button" @click="showCreate = !showCreate" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">Add Task</button>
    @endcan

    @can('create', App\Models\IntegrationTask::class)
    <div x-show="showCreate" x-cloak class="w-full rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5">
        <form method="POST" action="{{ route('app.tasks.store') }}" class="grid gap-4 sm:grid-cols-3">
            @csrf
            <div>
                <label class="block text-xs text-slate-500 mb-1">Integration Project</label>
                <select name="integration_project_id" required class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                    @foreach($projects as $proj)
                        <option value="{{ $proj->id }}">{{ $proj->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs text-slate-500 mb-1">Title</label>
                <input type="text" name="title" required class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Status</label>
                <select name="status" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                    <option value="todo">To do</option>
                    <option value="in_progress">In progress</option>
                    <option value="review">Review</option>
                    <option value="done">Done</option>
                </select>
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
                <label class="block text-xs text-slate-500 mb-1">Assignee</label>
                <select name="assignee_id" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                    <option value="">Unassigned</option>
                    @foreach($members as $m)
                        <option value="{{ $m->id }}">{{ $m->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-3 flex justify-end">
                <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-sm font-medium text-white">Save Task</button>
            </div>
        </form>
    </div>
    @endcan
</div>

<div class="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
        <thead class="bg-slate-50 dark:bg-slate-800/50 text-left text-xs font-semibold uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Task</th>
                <th class="px-4 py-3">Project</th>
                <th class="px-4 py-3">Assignee</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Due</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
            @forelse($tasks as $task)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $task->title }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $task->project?->name }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $task->assignee?->name ?? 'Unassigned' }}</td>
                    <td class="px-4 py-3">
                        @can('update', $task)
                            <form method="POST" action="{{ route('app.tasks.update', $task) }}" class="inline">
                                @csrf @method('PUT')
                                <select name="status" onchange="this.form.submit()" class="rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-2 py-1 text-xs">
                                    @foreach(['todo' => 'To do', 'in_progress' => 'In progress', 'review' => 'Review', 'done' => 'Done'] as $k => $v)
                                        <option value="{{ $k }}" @selected($task->status === $k)>{{ $v }}</option>
                                    @endforeach
                                </select>
                            </form>
                        @else
                            <span class="text-xs">{{ str_replace('_', ' ', $task->status) }}</span>
                        @endcan
                    </td>
                    <td class="px-4 py-3 text-xs text-slate-500">{{ $task->due_date?->toDateString() ?? '—' }}</td>
                    <td class="px-4 py-3 text-right">
                        @can('delete', $task)
                            <form method="POST" action="{{ route('app.tasks.destroy', $task) }}" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-rose-500 hover:underline">Delete</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No tasks recorded.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $tasks->links() }}
@endsection
