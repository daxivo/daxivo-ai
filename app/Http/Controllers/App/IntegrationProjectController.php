<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Api;
use App\Models\AuditLog;
use App\Models\IntegrationProject;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IntegrationProjectController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', IntegrationProject::class);
        $workspace = $request->user()->activeWorkspace();

        $projects = IntegrationProject::forWorkspace($workspace)
            ->with(['owner', 'apis', 'members'])
            ->withCount('tasks')
            ->latest()
            ->paginate(12);

        $apis = Api::forWorkspace($workspace)->orderBy('name')->get();
        $members = $workspace->users()->orderBy('name')->get();

        return view('app.integrations.index', compact('projects', 'apis', 'members'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', IntegrationProject::class);
        $workspace = $request->user()->activeWorkspace();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'objective' => ['nullable', 'string', 'max:2000'],
            'priority' => ['required', 'in:low,medium,high,critical'],
            'status' => ['required', 'in:planning,active,completed,on_hold'],
            'target_date' => ['nullable', 'date'],
            'api_ids' => ['nullable', 'array'],
            'api_ids.*' => ['integer', 'exists:apis,id'],
            'member_ids' => ['nullable', 'array'],
            'member_ids.*' => ['integer', 'exists:users,id'],
        ]);

        $project = IntegrationProject::create([
            'workspace_id' => $workspace->id,
            'name' => $data['name'],
            'objective' => $data['objective'] ?? null,
            'priority' => $data['priority'],
            'status' => $data['status'],
            'target_date' => $data['target_date'] ?? null,
            'owner_id' => $request->user()->id,
        ]);

        if (! empty($data['api_ids'])) {
            $validApis = Api::forWorkspace($workspace)->whereIn('id', $data['api_ids'])->pluck('id');
            $project->apis()->sync($validApis);
        }
        if (! empty($data['member_ids'])) {
            $validMembers = $workspace->users()->whereIn('users.id', $data['member_ids'])->pluck('users.id');
            $project->members()->sync($validMembers);
        }

        AuditLog::record('integration_project.created', $project, null, ['name' => $project->name]);

        return back()->with('status', 'Integration project created.');
    }

    public function update(Request $request, IntegrationProject $integration): RedirectResponse
    {
        $this->authorize('update', $integration);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'objective' => ['nullable', 'string', 'max:2000'],
            'priority' => ['required', 'in:low,medium,high,critical'],
            'status' => ['required', 'in:planning,active,completed,on_hold'],
            'target_date' => ['nullable', 'date'],
        ]);

        $integration->update($data);
        AuditLog::record('integration_project.updated', $integration);

        return back()->with('status', 'Integration project updated.');
    }

    public function destroy(IntegrationProject $integration): RedirectResponse
    {
        $this->authorize('delete', $integration);
        $integration->delete();
        AuditLog::record('integration_project.deleted', $integration);

        return back()->with('status', 'Integration project archived.');
    }
}
