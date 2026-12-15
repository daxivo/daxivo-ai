<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Environment;
use App\Models\Workspace;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WorkspaceController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Workspace::class);
        $user = $request->user();
        $activeWorkspace = $user->activeWorkspace();

        $workspaces = $user->organization->workspaces()->withCount('apis')->orderBy('name')->get();
        $environments = Environment::forWorkspace($activeWorkspace)->orderBy('name')->get();

        return view('app.workspaces.index', compact('workspaces', 'activeWorkspace', 'environments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Workspace::class);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $slugBase = Str::slug($data['name']);
        $slug = $slugBase;
        $i = 1;
        while (Workspace::where('slug', $slug)->exists()) {
            $slug = "{$slugBase}-{$i}";
            $i++;
        }

        $workspace = Workspace::create([
            'organization_id' => $request->user()->organization_id,
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
        ]);

        $workspace->users()->syncWithoutDetaching([$request->user()->id]);
        AuditLog::record('workspace.created', $workspace, null, ['name' => $workspace->name], $workspace->id);

        return back()->with('status', 'Workspace created.');
    }

    public function storeEnvironment(Request $request): RedirectResponse
    {
        $this->authorize('create', Environment::class);
        $workspace = $request->user()->activeWorkspace();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'base_url_template' => ['nullable', 'url', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_production' => ['nullable', 'boolean'],
        ]);

        $env = Environment::create([
            'workspace_id' => $workspace->id,
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'base_url_template' => $data['base_url_template'] ?? null,
            'description' => $data['description'] ?? null,
            'is_production' => $request->boolean('is_production'),
        ]);

        AuditLog::record('environment.created', $env, null, ['name' => $env->name]);

        return back()->with('status', 'Environment added.');
    }

    public function destroyEnvironment(Environment $environment): RedirectResponse
    {
        $this->authorize('delete', $environment);
        $environment->delete();
        AuditLog::record('environment.deleted', $environment);

        return back()->with('status', 'Environment removed.');
    }
}
