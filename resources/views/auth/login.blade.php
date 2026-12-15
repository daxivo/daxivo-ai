<!doctype html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in — Daxivo Console</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 flex items-center justify-center px-4">
    <div class="w-full max-w-md rounded-xl border border-slate-800 bg-slate-900 p-8 shadow-xl">
        <div class="mb-6 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-lg font-semibold text-white">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded bg-indigo-600 text-xs font-bold text-white">DX</span>
                <span>Daxivo</span>
            </a>
            <a href="{{ route('home') }}" class="text-xs text-slate-400 hover:text-white">Back to website</a>
        </div>

        <h1 class="text-xl font-semibold text-white">Sign in to Daxivo Console</h1>
        <p class="mt-1 text-sm text-slate-400">Access your AI-powered API governance workspace.</p>

        @if(session('status'))
            <div class="mt-4 rounded border border-emerald-500/30 bg-emerald-500/10 px-3 py-2 text-sm text-emerald-200">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="mt-4 rounded border border-rose-500/30 bg-rose-500/10 px-3 py-2 text-sm text-rose-200">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-slate-300">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="mt-1 w-full rounded-md border border-slate-700 bg-slate-800 px-3 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-300">Password</label>
                <input id="password" type="password" name="password" required
                       class="mt-1 w-full rounded-md border border-slate-700 bg-slate-800 px-3 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-slate-300">
                    <input type="checkbox" name="remember" class="rounded border-slate-700 bg-slate-800 text-indigo-600">
                    <span>Keep me signed in</span>
                </label>
            </div>

            <button type="submit" class="w-full rounded-md bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-indigo-500">
                Sign in
            </button>
        </form>
    </div>
</body>
</html>
