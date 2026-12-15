@extends('layouts.app')

@section('title', 'Specifications')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-semibold">Specification Files</h1>
        <p class="text-sm text-slate-500">Upload JSON, YAML, PDF, or Markdown files (max 5 MB) to private storage.</p>
    </div>
</div>

@can('create', App\Models\SpecFile::class)
<form method="POST" action="{{ route('app.specifications.store') }}" enctype="multipart/form-data"
      class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 grid gap-4 sm:grid-cols-4 items-end">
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
        <label class="block text-xs text-slate-500 mb-1">Version (optional)</label>
        <select name="api_version_id" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
            <option value="">None</option>
            @foreach($versions as $ver)
                <option value="{{ $ver->id }}">{{ $ver->api?->name }} — v{{ $ver->version_number }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs text-slate-500 mb-1">File (JSON, YAML, PDF, MD)</label>
        <input type="file" name="file" required accept=".json,.yaml,.yml,.pdf,.md" class="w-full text-sm">
    </div>
    <div>
        <button type="submit" class="w-full rounded bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">Upload Specification</button>
    </div>
</form>
@endcan

<div class="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
        <thead class="bg-slate-50 dark:bg-slate-800/50 text-left text-xs font-semibold uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">File</th>
                <th class="px-4 py-3">API</th>
                <th class="px-4 py-3">Format</th>
                <th class="px-4 py-3">Size</th>
                <th class="px-4 py-3">Uploaded By</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
            @forelse($specFiles as $spec)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $spec->original_name }}</td>
                    <td class="px-4 py-3">{{ $spec->api?->name }}</td>
                    <td class="px-4 py-3 uppercase text-xs">{{ $spec->format }}</td>
                    <td class="px-4 py-3 text-xs text-slate-500">{{ number_format($spec->size_bytes / 1024, 1) }} KB</td>
                    <td class="px-4 py-3 text-xs text-slate-500">{{ $spec->uploader?->name ?? '—' }}</td>
                    <td class="px-4 py-3 text-right space-x-3">
                        <a href="{{ route('app.specifications.download', $spec) }}" class="text-xs text-indigo-500 hover:underline">Download</a>
                        @can('delete', $spec)
                            <form method="POST" action="{{ route('app.specifications.destroy', $spec) }}" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-rose-500 hover:underline">Delete</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No specification files uploaded yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $specFiles->links() }}
@endsection
