@extends('layouts.app')

@section('title', 'Releases')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4" x-data="{ showCreate: false }">
    <div>
        <h1 class="text-2xl font-semibold">Releases & Approvals</h1>
        <p class="text-sm text-slate-500">Readiness checklists and reviewer approval records.</p>
    </div>
    @can('create', App\Models\Release::class)
        <button type="button" @click="showCreate = !showCreate" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">Submit Release</button>
    @endcan

    @can('create', App\Models\Release::class)
    <div x-show="showCreate" x-cloak class="w-full rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5">
        <form method="POST" action="{{ route('app.releases.store') }}" class="grid gap-4 sm:grid-cols-2">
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
                <label class="block text-xs text-slate-500 mb-1">Version</label>
                <select name="api_version_id" required class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                    @foreach($versions as $ver)
                        <option value="{{ $ver->id }}">{{ $ver->api?->name }} — v{{ $ver->version_number }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs text-slate-500 mb-1">Release Title</label>
                <input type="text" name="title" required class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
            </div>
            <div class="sm:col-span-2 space-y-2 text-sm">
                <label class="flex items-center gap-2"><input type="checkbox" name="checklist_docs" value="1"> All endpoints documented</label>
                <label class="flex items-center gap-2"><input type="checkbox" name="checklist_tests" value="1"> Test results recorded</label>
                <label class="flex items-center gap-2"><input type="checkbox" name="checklist_compat" value="1"> Compatibility notes reviewed</label>
            </div>
            <div class="sm:col-span-2 flex justify-end">
                <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-sm font-medium text-white">Submit for Review</button>
            </div>
        </form>
    </div>
    @endcan
</div>

<div class="space-y-4">
    @forelse($releases as $rel)
        <div class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 space-y-3">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold">{{ $rel->title }}</h2>
                    <p class="text-xs text-slate-500">{{ $rel->api?->name }} · v{{ $rel->apiVersion?->version_number }} · Requested by {{ $rel->requester?->name ?? '—' }}</p>
                </div>
                <span class="rounded bg-slate-100 dark:bg-slate-800 px-2.5 py-1 text-xs font-medium">{{ str_replace('_', ' ', ucfirst($rel->status)) }}</span>
            </div>

            @if(is_array($rel->readiness_checklist))
                <ul class="text-xs space-y-1 text-slate-600 dark:text-slate-300">
                    @foreach($rel->readiness_checklist as $item)
                        <li>[{{ !empty($item['checked']) ? 'x' : ' ' }}] {{ $item['item'] ?? '' }}</li>
                    @endforeach
                </ul>
            @endif

            @if($rel->review_comment)
                <p class="text-xs text-slate-500">Review note ({{ $rel->reviewer?->name }}): {{ $rel->review_comment }}</p>
            @endif

            @if($rel->status === 'pending_review')
                @can('approve', $rel)
                <div class="pt-3 border-t border-slate-200 dark:border-slate-800 flex flex-wrap gap-3">
                    <form method="POST" action="{{ route('app.releases.approve', $rel) }}" class="flex gap-2">
                        @csrf
                        <input type="text" name="review_comment" placeholder="Approval note (optional)" class="rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-2 py-1 text-xs">
                        <button type="submit" class="rounded bg-emerald-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-emerald-500">Approve Release</button>
                    </form>
                    <form method="POST" action="{{ route('app.releases.reject', $rel) }}" class="flex gap-2">
                        @csrf
                        <input type="text" name="review_comment" placeholder="Rejection reason" required class="rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-2 py-1 text-xs">
                        <button type="submit" class="rounded bg-rose-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-rose-500">Reject</button>
                    </form>
                </div>
                @endcan
            @endif
        </div>
    @empty
        <div class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-8 text-center text-sm text-slate-500">
            No release records yet.
        </div>
    @endforelse
</div>
{{ $releases->links() }}
@endsection
