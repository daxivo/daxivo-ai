@extends('layouts.app')

@section('title', 'Users & Roles')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4" x-data="{ showCreate: false }">
    <div>
        <h1 class="text-2xl font-semibold">Users & Roles</h1>
        <p class="text-sm text-slate-500">Invite organization members, assign roles, or deactivate accounts.</p>
    </div>
    <button type="button" @click="showCreate = !showCreate" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">Add User</button>

    <div x-show="showCreate" x-cloak class="w-full rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5">
        <form method="POST" action="{{ route('app.users.store') }}" class="grid gap-4 sm:grid-cols-2">
            @csrf
            <input type="text" name="name" placeholder="Full name" required class="rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
            <input type="email" name="email" placeholder="Work email" required class="rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
            <select name="role_id" required class="rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                @foreach($roles as $role)
                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                @endforeach
            </select>
            <select name="workspace_id" required class="rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                @foreach($workspaces as $ws)
                    <option value="{{ $ws->id }}">{{ $ws->name }}</option>
                @endforeach
            </select>
            <input type="password" name="password" placeholder="Temporary password (min 8 chars)" class="rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
            <div class="flex justify-end">
                <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-sm font-medium text-white">Create User</button>
            </div>
        </form>
    </div>
</div>

<div class="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
        <thead class="bg-slate-50 dark:bg-slate-800/50 text-left text-xs font-semibold uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Role</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
            @foreach($users as $u)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $u->name }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $u->email }}</td>
                    <td class="px-4 py-3">
                        <form method="POST" action="{{ route('app.users.role', $u) }}">
                            @csrf @method('PUT')
                            <select name="role_id" onchange="this.form.submit()" class="rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-2 py-1 text-xs">
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" @selected($u->role_id === $role->id)>{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td class="px-4 py-3">
                        <span class="rounded px-2 py-0.5 text-xs {{ $u->is_active ? 'bg-emerald-500/10 text-emerald-500' : 'bg-rose-500/10 text-rose-500' }}">
                            {{ $u->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        @if(auth()->id() !== $u->id)
                            <form method="POST" action="{{ route('app.users.toggle-active', $u) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-xs text-indigo-500 hover:underline">
                                    {{ $u->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $users->links() }}
@endsection
