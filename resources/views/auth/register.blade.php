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
            <a href="{{ route('home') }}" class="flex items-center text-white">
                <x-daxivo-logo subtitle="Console" />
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

        <div class="my-5 flex items-center gap-3 text-xs text-slate-500">
            <span class="h-px flex-1 bg-slate-800"></span>
            <span>OR</span>
            <span class="h-px flex-1 bg-slate-800"></span>
        </div>

        <a href="{{ route('auth.google') }}"
           class="w-full inline-flex items-center justify-center gap-2.5 rounded-sm border border-slate-700 bg-[#0b0f17] px-4 py-2.5 text-sm font-medium text-slate-100 hover:border-slate-500 transition">
            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
                <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
            </svg>
            <span>Continue with Google</span>
        </a>

        <div class="mt-6 border-t border-slate-800 pt-5 text-center text-sm text-slate-400">
            Already have an account? <a href="{{ route('login') }}" class="text-blue-400 hover:underline font-medium">Sign in</a>
        </div>
    </div>
</body>
</html>
