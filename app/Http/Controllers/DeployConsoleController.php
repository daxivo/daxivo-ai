<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DeployConsoleController extends Controller
{
    private const COMMANDS = [
        'migrate' => ['artisan' => 'migrate', 'params' => ['--force' => true], 'label' => 'Run Pending Migrations'],
        'migrate-status' => ['artisan' => 'migrate:status', 'params' => [], 'label' => 'Migration Status'],
        'seed-roles' => ['artisan' => 'db:seed', 'params' => ['--class' => 'RoleSeeder', '--force' => true], 'label' => 'Seed Roles & Permissions'],
        'seed-demo' => ['artisan' => 'db:seed', 'params' => ['--class' => 'DemoSeeder', '--force' => true], 'label' => 'Seed Demo Data'],
        'cache-clear' => ['artisan' => 'optimize:clear', 'params' => [], 'label' => 'Clear All Caches'],
        'optimize' => ['artisan' => 'optimize', 'params' => [], 'label' => 'Build Production Caches'],
        'storage-link' => ['artisan' => 'storage:link', 'params' => [], 'label' => 'Create Storage Symlink'],
        'about' => ['artisan' => 'about', 'params' => [], 'label' => 'Environment Diagnostics'],
    ];

    public function index(Request $request): View
    {
        $dbStatus = 'Connected';
        try {
            DB::connection()->getPdo();
        } catch (\Throwable $e) {
            $dbStatus = 'Error: ' . $e->getMessage();
        }

        return view('deploy.console', [
            'token' => (string) ($request->query('token') ?? $request->input('token') ?? ''),
            'commands' => self::COMMANDS,
            'dbStatus' => $dbStatus,
            'phpVersion' => PHP_VERSION,
            'laravelVersion' => app()->version(),
            'appEnv' => config('app.env'),
        ]);
    }

    public function run(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'command' => ['required', 'string', 'in:' . implode(',', array_keys(self::COMMANDS))],
            'token' => ['required', 'string'],
        ]);

        $spec = self::COMMANDS[$data['command']];

        try {
            $exitCode = Artisan::call($spec['artisan'], $spec['params']);
            $output = trim(Artisan::output());
            $status = $exitCode === 0 ? "Executed '{$spec['label']}' (exit {$exitCode})." : "Command '{$spec['label']}' exited with code {$exitCode}.";
        } catch (\Throwable $e) {
            $status = "Failed '{$spec['label']}': " . $e->getMessage();
            $output = $e->getTraceAsString();
        }

        return redirect()
            ->route('deploy.console', ['token' => $data['token']])
            ->with('deploy_status', $status)
            ->with('deploy_output', $output !== '' ? $output : '(No output)');
    }
}
