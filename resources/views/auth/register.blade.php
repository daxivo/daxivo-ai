<!doctype html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Account — Daxivo Console</title>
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

        <h1 class="font-display text-xl font-semibold text-white">Create your Daxivo Console account</h1>
        <p class="mt-1 text-sm text-slate-400">Provision an isolated workspace for your APIs and team.</p>

        @if($errors->any())
            <div class="mt-4 rounded-sm border border-rose-500/30 bg-rose-500/10 px-3 py-2 text-sm text-rose-200">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.submit') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium text-slate-300">Full name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                       class="mt-1 w-full rounded-sm border border-slate-700 bg-[#0b0f17] px-3 py-2.5 text-sm text-white focus:border-blue-500 focus:outline-none">
            </div>

            <div>
                <label for="organization_name" class="block text-sm font-medium text-slate-300">Organization / Company</label>
                <input id="organization_name" type="text" name="organization_name" value="{{ old('organization_name') }}" required
                       class="mt-1 w-full rounded-sm border border-slate-700 bg-[#0b0f17] px-3 py-2.5 text-sm text-white focus:border-blue-500 focus:outline-none">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-300">Work email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="mt-1 w-full rounded-sm border border-slate-700 bg-[#0b0f17] px-3 py-2.5 text-sm text-white focus:border-blue-500 focus:outline-none">
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-300">Password</label>
                    <input id="password" type="password" name="password" required minlength="8"
                           class="mt-1 w-full rounded-sm border border-slate-700 bg-[#0b0f17] px-3 py-2.5 text-sm text-white focus:border-blue-500 focus:outline-none">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-300">Confirm</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8"
                           class="mt-1 w-full rounded-sm border border-slate-700 bg-[#0b0f17] px-3 py-2.5 text-sm text-white focus:border-blue-500 focus:outline-none">
                </div>
            </div>

            <label class="flex items-start gap-2 text-xs text-slate-400">
                <input type="checkbox" name="terms" value="1" required class="mt-0.5 rounded-sm border-slate-700 bg-[#0b0f17] text-blue-600">
                <span>I agree to the <a href="{{ route('legal.show', 'terms') }}" class="text-blue-400 hover:underline">Terms</a> and <a href="{{ route('legal.show', 'privacy') }}" class="text-blue-400 hover:underline">Privacy Policy</a>.</span>
            </label>

            <button type="submit" class="w-full rounded-sm bg-[#2563eb] px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-500 transition">
                Create workspace account
            </button>
        </form>

        <div class="mt-6 border-t border-slate-800 pt-5 text-center text-sm text-slate-400">
            Already have an account? <a href="{{ route('login') }}" class="text-blue-400 hover:underline font-medium">Sign in</a>
        </div>
    </div>
</body>
</html>
