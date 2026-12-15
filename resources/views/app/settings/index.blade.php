@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<div>
    <h1 class="text-2xl font-semibold">Settings</h1>
    <p class="text-sm text-slate-500">Manage your account password and organization profile.</p>
</div>

<div class="grid gap-6 lg:grid-cols-2">
    @if($user->isAdmin() && $organization)
    <form method="POST" action="{{ route('app.settings.organization') }}" class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 space-y-4">
        @csrf @method('PUT')
        <h2 class="text-base font-semibold">Organization Profile</h2>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Organization Name</label>
            <input type="text" name="name" value="{{ $organization->name }}" required class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Website</label>
            <input type="url" name="website" value="{{ $organization->website }}" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Contact Email</label>
            <input type="email" name="contact_email" value="{{ $organization->contact_email }}" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
        </div>
        <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">Save Organization</button>
    </form>
    @endif

    <form method="POST" action="{{ route('app.settings.password') }}" class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 space-y-4">
        @csrf @method('PUT')
        <h2 class="text-base font-semibold">Change Password</h2>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Current Password</label>
            <input type="password" name="current_password" required class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">New Password</label>
            <input type="password" name="password" required minlength="8" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Confirm New Password</label>
            <input type="password" name="password_confirmation" required minlength="8" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
        </div>
        <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">Update Password</button>
    </form>
</div>
@endsection
