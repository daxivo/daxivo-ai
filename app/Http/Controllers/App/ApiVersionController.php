<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Api;
use App\Models\ApiVersion;
use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApiVersionController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', ApiVersion::class);
        $workspace = $request->user()->activeWorkspace();

        $versions = ApiVersion::forWorkspace($workspace)
            ->with(['api', 'creator'])
            ->latest()
            ->paginate(15);

        $apis = Api::forWorkspace($workspace)->orderBy('name')->get();

        return view('app.versions.index', compact('versions', 'apis'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', ApiVersion::class);
        $workspace = $request->user()->activeWorkspace();

        $data = $request->validate([
            'api_id' => ['required', 'integer', 'exists:apis,id'],
            'version_number' => ['required', 'string', 'max:50'],
            'status' => ['required', 'in:draft,active,deprecated,retired'],
            'release_notes' => ['nullable', 'string', 'max:4000'],
            'compatibility_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $api = Api::forWorkspace($workspace)->findOrFail($data['api_id']);

        $version = ApiVersion::create([
            'workspace_id' => $workspace->id,
            'api_id' => $api->id,
            'version_number' => $data['version_number'],
            'status' => $data['status'],
            'release_notes' => $data['release_notes'] ?? null,
            'compatibility_notes' => $data['compatibility_notes'] ?? null,
            'released_at' => $data['status'] === 'active' ? now() : null,
            'deprecated_at' => $data['status'] === 'deprecated' ? now() : null,
            'created_by' => $request->user()->id,
        ]);

        AuditLog::record('version.created', $version, null, ['version' => $version->version_number]);

        return back()->with('status', 'Version record created.');
    }

    public function update(Request $request, ApiVersion $version): RedirectResponse
    {
        $this->authorize('update', $version);

        $data = $request->validate([
            'status' => ['required', 'in:draft,active,deprecated,retired'],
            'release_notes' => ['nullable', 'string', 'max:4000'],
            'compatibility_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($data['status'] === 'deprecated' && ! $version->deprecated_at) {
            $data['deprecated_at'] = now();
        }
        if ($data['status'] === 'active' && ! $version->released_at) {
            $data['released_at'] = now();
        }

        $version->update($data);
        AuditLog::record('version.updated', $version, null, ['status' => $version->status]);

        return back()->with('status', 'Version updated.');
    }

    public function destroy(ApiVersion $version): RedirectResponse
    {
        $this->authorize('delete', $version);
        $version->delete();
        AuditLog::record('version.deleted', $version);

        return back()->with('status', 'Version removed.');
    }
}
