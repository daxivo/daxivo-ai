<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Api;
use App\Models\AuditLog;
use App\Models\AuthConfig;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ApiController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Api::class);
        $workspace = $request->user()->activeWorkspace();

        $query = Api::forWorkspace($workspace)->with(['owner', 'project'])->withCount(['endpoints', 'versions']);

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('base_url', 'like', "%{$search}%"));
        }
        if ($status = $request->query('status')) {
            $query->where('lifecycle_status', $status);
        }
        if ($category = $request->query('category')) {
            $query->where('category', $category);
        }

        $apis = $query->orderBy('name')->paginate(15)->withQueryString();
        $projects = Project::forWorkspace($workspace)->orderBy('name')->get();

        return view('app.apis.index', compact('apis', 'projects', 'workspace'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Api::class);
        $workspace = $request->user()->activeWorkspace();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:50'],
            'base_url' => ['nullable', 'url', 'max:255'],
            'lifecycle_status' => ['required', 'in:draft,active,deprecated,archived'],
            'project_id' => ['nullable', 'integer', 'exists:projects,id'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $slugBase = Str::slug($data['name']);
        $slug = $slugBase;
        $i = 1;
        while (Api::forWorkspace($workspace)->where('slug', $slug)->exists()) {
            $slug = "{$slugBase}-{$i}";
            $i++;
        }

        $api = Api::create([
            'workspace_id' => $workspace->id,
            'project_id' => $data['project_id'] ?? null,
            'owner_id' => $request->user()->id,
            'name' => $data['name'],
            'slug' => $slug,
            'category' => $data['category'],
            'base_url' => $data['base_url'] ?? null,
            'lifecycle_status' => $data['lifecycle_status'],
            'description' => $data['description'] ?? null,
        ]);

        AuditLog::record('api.created', $api, null, ['name' => $api->name]);

        return redirect()->route('app.apis.show', $api)->with('status', 'API created.');
    }

    public function show(Request $request, Api $api): View
    {
        $this->authorize('view', $api);

        $api->load([
            'owner',
            'project',
            'endpoints.parameters',
            'versions' => fn ($q) => $q->latest(),
            'specFiles' => fn ($q) => $q->latest(),
            'authConfigs',
            'releases' => fn ($q) => $q->latest(),
        ]);

        return view('app.apis.show', compact('api'));
    }

    public function update(Request $request, Api $api): RedirectResponse
    {
        $this->authorize('update', $api);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:50'],
            'base_url' => ['nullable', 'url', 'max:255'],
            'lifecycle_status' => ['required', 'in:draft,active,deprecated,archived'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $old = $api->only(['name', 'category', 'base_url', 'lifecycle_status']);
        $api->update($data);
        AuditLog::record('api.updated', $api, $old, $data);

        return back()->with('status', 'API updated.');
    }

    public function destroy(Api $api): RedirectResponse
    {
        $this->authorize('delete', $api);
        $api->update(['lifecycle_status' => 'archived']);
        $api->delete();
        AuditLog::record('api.archived', $api, null, ['name' => $api->name]);

        return redirect()->route('app.apis.index')->with('status', 'API archived.');
    }

    public function storeAuthConfig(Request $request, Api $api): RedirectResponse
    {
        $this->authorize('create', AuthConfig::class);
        $this->authorize('view', $api);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'auth_type' => ['required', 'in:none,api_key,bearer,oauth2,basic'],
            'secret_reference' => ['nullable', 'string', 'max:255'],
            'secret_value' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $config = AuthConfig::create([
            'workspace_id' => $api->workspace_id,
            'api_id' => $api->id,
            'name' => $data['name'],
            'auth_type' => $data['auth_type'],
            'secret_reference' => $data['secret_reference'] ?? null,
            'encrypted_value' => $data['secret_value'] ?: null,
            'notes' => $data['notes'] ?? null,
        ]);

        AuditLog::record('auth_config.created', $config, null, ['name' => $config->name, 'api_id' => $api->id]);

        return back()->with('status', 'Authentication configuration saved.');
    }

    public function destroyAuthConfig(AuthConfig $authConfig): RedirectResponse
    {
        $this->authorize('delete', $authConfig);
        $authConfig->delete();
        AuditLog::record('auth_config.deleted', $authConfig);

        return back()->with('status', 'Authentication configuration removed.');
    }
}
