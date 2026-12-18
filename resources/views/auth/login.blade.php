<!doctype html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in — Daxivo Console</title>
    <link rel="preload" href="{{ asset('theme/halden/assets/fonts/archivo-latin-wght-normal-E0tuGl4L.woff2') }}" as="font" type="font/woff2" crossorigin="anonymous">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#0b0f17] text-slate-100 font-sans antialiased flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md rounded-sm border border-slate-800 bg-[#141a29] p-8 shadow-2xl">
        <div class="mb-6 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-lg font-semibold text-white">
                <svg width="24" height="24" viewBox="0 0 7 7" class="shrink-0" aria-hidden="true">
                    <rect x="0" y="0" width="3" height="3" fill="#2563eb"></rect>
                    <rect x="4" y="0" width="3" height="3" class="fill-slate-400 opacity-45"></rect>
                    <rect x="0" y="4" width="3" height="3" class="fill-slate-400 opacity-45"></rect>
                    <rect x="4" y="4" width="3" height="3" fill="#ffffff"></rect>
                </svg>
                <span class="font-display">Daxivo <span class="text-xs font-normal text-blue-400">Console</span></span>
            </a>
            <a href="{{ route('home') }}" class="text-xs text-slate-400 hover:text-white">Back to website</a>
        </div>

        <h1 class="font-display text-xl font-semibold text-white">Sign in to Daxivo Console</h1>
        <p class="mt-1 text-sm text-slate-400">Access your AI-powered API governance workspace.</p>

        @if(session('status'))
            <div class="mt-4 rounded-sm border border-emerald-500/30 bg-emerald-500/10 px-3 py-2 text-sm text-emerald-200">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="mt-4 rounded-sm border border-rose-500/30 bg-rose-500/10 px-3 py-2 text-sm text-rose-200">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-slate-300">Work email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="mt-1 w-full rounded-sm border border-slate-700 bg-[#0b0f17] px-3 py-2.5 text-sm text-white focus:border-blue-500 focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-300">Password</label>
                <input id="password" type="password" name="password" required
                       class="mt-1 w-full rounded-sm border border-slate-700 bg-[#0b0f17] px-3 py-2.5 text-sm text-white focus:border-blue-500 focus:outline-none">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-slate-300">
                    <input type="checkbox" name="remember" class="rounded-sm border-slate-700 bg-[#0b0f17] text-blue-600">
                    <span>Keep me signed in</span>
                </label>
            </div>

            <button type="submit" class="w-full rounded-sm bg-[#2563eb] px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-500 transition">
                Sign in
            </button>
        </form>

        <div class="mt-6 border-t border-slate-800 pt-5 text-center text-sm text-slate-400">
            New to Daxivo? <a href="{{ route('register') }}" class="text-blue-400 hover:underline font-medium">Create a workspace account</a>
        </div>
    </div>
</body>
</html>
