<!doctype html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Daxivo Deploy Console</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased p-6 lg:p-10">
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-800 pb-5">
            <div>
                <p class="text-xs uppercase tracking-wider text-indigo-400 font-semibold">Restricted Maintenance Router</p>
                <h1 class="text-2xl font-semibold text-white mt-1">Daxivo Deploy &amp; Artisan Console</h1>
            </div>
            <a href="{{ url('/') }}" class="rounded border border-slate-700 px-3 py-1.5 text-xs text-slate-300 hover:bg-slate-800">Open Site</a>
        </div>

        <!-- Environment Summary -->
        <div class="grid gap-4 sm:grid-cols-4 text-sm">
            <div class="rounded-lg border border-slate-800 bg-slate-900 p-4">
                <div class="text-xs text-slate-400">Environment</div>
                <div class="mt-1 font-medium">{{ $appEnv }}</div>
            </div>
            <div class="rounded-lg border border-slate-800 bg-slate-900 p-4">
                <div class="text-xs text-slate-400">PHP Version</div>
                <div class="mt-1 font-medium">{{ $phpVersion }}</div>
            </div>
            <div class="rounded-lg border border-slate-800 bg-slate-900 p-4">
                <div class="text-xs text-slate-400">Laravel</div>
                <div class="mt-1 font-medium">{{ $laravelVersion }}</div>
            </div>
            <div class="rounded-lg border border-slate-800 bg-slate-900 p-4">
                <div class="text-xs text-slate-400">Database</div>
                <div class="mt-1 font-medium truncate" title="{{ $dbStatus }}">{{ $dbStatus }}</div>
            </div>
        </div>

        @if(session('deploy_status'))
            <div class="rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                {{ session('deploy_status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="rounded-lg border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Action Buttons -->
        <div class="rounded-lg border border-slate-800 bg-slate-900 p-6 space-y-4">
            <h2 class="text-base font-semibold text-white">Artisan Operations</h2>
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($commands as $key => $cmd)
                    <form method="POST" action="{{ route('deploy.run') }}">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">
                        <input type="hidden" name="command" value="{{ $key }}">
                        <button type="submit"
                                class="w-full text-left rounded-md border border-slate-700 bg-slate-800 hover:bg-indigo-600 hover:border-indigo-500 px-4 py-3 transition">
                            <div class="text-sm font-medium text-white">{{ $cmd['label'] }}</div>
                            <div class="mt-1 font-mono text-xs text-slate-400">{{ $cmd['artisan'] }}</div>
                        </button>
                    </form>
                @endforeach
            </div>
        </div>

        @if(session('deploy_output'))
            <div class="rounded-lg border border-slate-800 bg-slate-900 p-6 space-y-2">
                <h2 class="text-xs uppercase tracking-wider text-slate-400 font-semibold">Command Output</h2>
                <pre class="overflow-x-auto rounded bg-slate-950 border border-slate-800 p-4 text-xs text-slate-200 font-mono whitespace-pre-wrap">{{ session('deploy_output') }}</pre>
            </div>
        @endif
    </div>
</body>
</html>
