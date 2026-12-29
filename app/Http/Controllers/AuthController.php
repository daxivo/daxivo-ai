<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Environment;
use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = Str::lower($credentials['email']) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withInput($request->only('email'))->withErrors([
                'email' => "Too many sign-in attempts. Try again in {$seconds} seconds.",
            ]);
        }

        if (! Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password'], 'is_active' => true], $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            return back()->withInput($request->only('email'))->withErrors([
                'email' => 'The provided credentials do not match an active account.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        $user = Auth::user();
        $workspace = $user->activeWorkspace();
        AuditLog::record('auth.login', $user, null, ['email' => $user->email], $workspace?->id);

        return redirect()->intended(route('app.dashboard'));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'organization_name' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms' => ['accepted'],
        ]);

        $user = DB::transaction(function () use ($data) {
            $orgSlugBase = Str::slug($data['organization_name']) ?: 'organization';
            $orgSlug = $orgSlugBase;
            $i = 1;
            while (Organization::where('slug', $orgSlug)->exists()) {
                $orgSlug = "{$orgSlugBase}-{$i}";
                $i++;
            }

            $org = Organization::create([
                'name' => $data['organization_name'],
                'slug' => $orgSlug,
                'contact_email' => $data['email'],
            ]);

            $wsSlug = $orgSlug . '-primary';
            $workspace = Workspace::create([
                'organization_id' => $org->id,
                'name' => 'Primary Workspace',
                'slug' => $wsSlug,
                'description' => 'Default workspace for ' . $data['organization_name'],
                'is_demo' => false,
            ]);

            foreach ([
                ['name' => 'Production', 'slug' => 'production', 'is_production' => true],
                ['name' => 'Staging', 'slug' => 'staging', 'is_production' => false],
            ] as $env) {
                Environment::create([
                    'workspace_id' => $workspace->id,
                    'name' => $env['name'],
                    'slug' => $env['slug'],
                    'is_production' => $env['is_production'],
                ]);
            }

            $adminRole = Role::firstOrCreate(
                ['slug' => 'administrator'],
                ['name' => 'Administrator', 'description' => 'Full access to users, settings, audit logs, APIs, and releases.']
            );

            $user = User::create([
                'organization_id' => $org->id,
                'role_id' => $adminRole->id,
                'current_workspace_id' => $workspace->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'is_active' => true,
            ]);
            $user->workspaces()->attach($workspace->id);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();
        AuditLog::record('auth.registered', $user, null, ['email' => $user->email], $user->current_workspace_id);

        return redirect()->route('app.dashboard')->with('status', 'Workspace created. Welcome to Daxivo Console.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if ($user) {
            AuditLog::record('auth.logout', $user, null, null, $user->current_workspace_id);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'You have been signed out.');
    }

    public function redirectToGoogle(): RedirectResponse
    {
        if (! config('services.google.client_id') || ! config('services.google.client_secret')) {
            return redirect()->route('login')->withErrors([
                'email' => 'Google Sign-In is not configured yet. Please add GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET in .env.',
            ]);
        }

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        if (! config('services.google.client_id') || ! config('services.google.client_secret')) {
            return redirect()->route('login')->withErrors([
                'email' => 'Google Sign-In is not configured yet.',
            ]);
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')->withErrors([
                'email' => 'Google authentication failed or was cancelled. Please try again.',
            ]);
        }

        $email = $googleUser->getEmail();
        if (! $email) {
            return redirect()->route('login')->withErrors([
                'email' => 'Google did not provide an email address for this account.',
            ]);
        }

        $user = $this->findOrCreateOAuthUser($email, $googleUser->getName() ?: 'Daxivo User');

        if (! $user->is_active) {
            return redirect()->route('login')->withErrors([
                'email' => 'Your account is inactive. Please contact your workspace administrator.',
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();
        AuditLog::record('auth.google_login', $user, null, ['email' => $user->email], $user->current_workspace_id);

        return redirect()->intended(route('app.dashboard'));
    }

    public function handleFirebaseCallback(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id_token' => ['required', 'string'],
        ]);

        $apiKey = (string) config('daxivo.firebase.api_key', '');
        if ($apiKey === '') {
            return response()->json(['message' => 'Firebase authentication is not configured.'], 422);
        }

        try {
            $response = Http::timeout(10)->post(
                "https://identitytoolkit.googleapis.com/v1/accounts:lookup?key={$apiKey}",
                ['idToken' => $data['id_token']]
            );
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Unable to verify Google token right now.'], 502);
        }

        $fbUser = $response->json('users.0');
        $email = is_array($fbUser) ? ($fbUser['email'] ?? null) : null;

        if (! $response->successful() || ! $email) {
            return response()->json(['message' => 'Invalid or expired Google authentication token.'], 422);
        }

        $name = $fbUser['displayName'] ?? 'Daxivo User';
        $user = $this->findOrCreateOAuthUser($email, $name);

        if (! $user->is_active) {
            return response()->json(['message' => 'Your account is inactive. Please contact your workspace administrator.'], 403);
        }

        Auth::login($user, true);
        $request->session()->regenerate();
        AuditLog::record('auth.firebase_google_login', $user, null, ['email' => $user->email], $user->current_workspace_id);

        return response()->json(['redirect' => route('app.dashboard')]);
    }

    private function findOrCreateOAuthUser(string $email, string $name): User
    {
        $existing = User::where('email', $email)->first();
        if ($existing) {
            return $existing;
        }

        $orgName = $name . "'s Organization";

        return DB::transaction(function () use ($name, $email, $orgName) {
            $orgSlugBase = Str::slug($orgName) ?: 'organization';
            $orgSlug = $orgSlugBase;
            $i = 1;
            while (Organization::where('slug', $orgSlug)->exists()) {
                $orgSlug = "{$orgSlugBase}-{$i}";
                $i++;
            }

            $org = Organization::create([
                'name' => $orgName,
                'slug' => $orgSlug,
                'contact_email' => $email,
            ]);

            $wsSlug = $orgSlug . '-primary';
            $workspace = Workspace::create([
                'organization_id' => $org->id,
                'name' => 'Primary Workspace',
                'slug' => $wsSlug,
                'description' => 'Default workspace for ' . $orgName,
                'is_demo' => false,
            ]);

            foreach ([
                ['name' => 'Production', 'slug' => 'production', 'is_production' => true],
                ['name' => 'Staging', 'slug' => 'staging', 'is_production' => false],
            ] as $env) {
                Environment::create([
                    'workspace_id' => $workspace->id,
                    'name' => $env['name'],
                    'slug' => $env['slug'],
                    'is_production' => $env['is_production'],
                ]);
            }

            $adminRole = Role::firstOrCreate(
                ['slug' => 'administrator'],
                ['name' => 'Administrator', 'description' => 'Full access to users, settings, audit logs, APIs, and releases.']
            );

            $created = User::create([
                'organization_id' => $org->id,
                'role_id' => $adminRole->id,
                'current_workspace_id' => $workspace->id,
                'name' => $name,
                'email' => $email,
                'password' => Hash::make(Str::random(32)),
                'is_active' => true,
            ]);
            $created->workspaces()->attach($workspace->id);

            return $created;
        });
    }
}
