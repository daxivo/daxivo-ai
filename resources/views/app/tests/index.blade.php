@extends('layouts.app')

@section('title', 'Tests')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4" x-data="{ showCreate: false }">
    <div>
        <h1 class="text-2xl font-semibold">Test Cases & Results</h1>
        <p class="text-sm text-slate-500">Define test cases and record user-entered verification results.</p>
    </div>
    @can('create', App\Models\TestCase::class)
        <button type="button" @click="showCreate = !showCreate" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">Add Test Case</button>
    @endcan

    @can('create', App\Models\TestCase::class)
    <div x-show="showCreate" x-cloak class="w-full rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5">
        <form method="POST" action="{{ route('app.tests.store') }}" class="grid gap-4 sm:grid-cols-2">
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
                <label class="block text-xs text-slate-500 mb-1">Test Case Title</label>
                <input type="text" name="title" required class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Steps</label>
                <textarea name="steps" rows="2" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm"></textarea>
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Expected Result</label>
                <textarea name="expected_result" rows="2" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm"></textarea>
            </div>
            <div class="sm:col-span-2 flex justify-end">
                <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-sm font-medium text-white">Save Test Case</button>
            </div>
        </form>
    </div>
    @endcan
</div>

<div class="space-y-4">
    @forelse($testCases as $tc)
        <div class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 space-y-3">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold">{{ $tc->title }}</h2>
                    <p class="text-xs text-slate-500">{{ $tc->api?->name }}</p>
                </div>
                @can('delete', $tc)
                    <form method="POST" action="{{ route('app.tests.destroy', $tc) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs text-rose-500 hover:underline">Delete</button>
                    </form>
                @endcan
            </div>
            @if($tc->expected_result)
                <p class="text-sm text-slate-600 dark:text-slate-300">Expected: {{ $tc->expected_result }}</p>
            @endif
            <div class="text-xs text-slate-500">
                Latest results:
                @forelse($tc->results->take(5) as $res)
                    <span class="inline-block rounded bg-slate-100 dark:bg-slate-800 px-2 py-0.5 mr-1">
                        {{ strtoupper($res->status) }} ({{ $res->environment?->name ?? 'Any' }})
                    </span>
                @empty
                    <span>None recorded</span>
                @endforelse
            </div>

            @can('create', App\Models\TestResult::class)
            <form method="POST" action="{{ route('app.tests.results.store', $tc) }}" class="pt-3 border-t border-slate-200 dark:border-slate-800 flex flex-wrap gap-2 items-center">
                @csrf
                <select name="environment_id" class="rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-2 py-1 text-xs">
                    <option value="">Any environment</option>
                    @foreach($environments as $env)
                        <option value="{{ $env->id }}">{{ $env->name }}</option>
                    @endforeach
                </select>
                <select name="status" class="rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-2 py-1 text-xs">
                    <option value="pass">Pass</option>
                    <option value="fail">Fail</option>
                    <option value="blocked">Blocked</option>
                    <option value="skipped">Skipped</option>
                </select>
                <input type="text" name="notes" placeholder="Notes..." class="flex-1 min-w-40 rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-2 py-1 text-xs">
                <button type="submit" class="rounded bg-indigo-600 px-3 py-1 text-xs font-medium text-white">Record Result</button>
            </form>
            @endcan
        </div>
    @empty
        <div class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-8 text-center text-sm text-slate-500">
            No test cases defined yet.
        </div>
    @endforelse
</div>
{{ $testCases->links() }}
@endsection
