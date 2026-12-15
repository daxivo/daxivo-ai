<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Api;
use App\Models\AuditLog;
use App\Models\Endpoint;
use App\Models\EndpointParameter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EndpointController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Endpoint::class);
        $workspace = $request->user()->activeWorkspace();

        $query = Endpoint::forWorkspace($workspace)->with(['api', 'parameters']);

        if ($apiId = $request->query('api_id')) {
            $query->where('api_id', $apiId);
        }
        if ($method = $request->query('method')) {
            $query->where('method', strtoupper($method));
        }
        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(fn ($q) => $q->where('path', 'like', "%{$search}%")->orWhere('summary', 'like', "%{$search}%"));
        }

        $endpoints = $query->orderBy('api_id')->orderBy('path')->paginate(20)->withQueryString();
        $apis = Api::forWorkspace($workspace)->orderBy('name')->get();

        return view('app.endpoints.index', compact('endpoints', 'apis'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Endpoint::class);
        $workspace = $request->user()->activeWorkspace();

        $data = $request->validate([
            'api_id' => ['required', 'integer', 'exists:apis,id'],
            'method' => ['required', 'in:GET,POST,PUT,PATCH,DELETE,HEAD,OPTIONS'],
            'path' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'auth_type' => ['required', 'in:none,api_key,bearer,oauth2,basic'],
            'request_example' => ['nullable', 'string', 'max:10000'],
            'response_example' => ['nullable', 'string', 'max:10000'],
            'param_name' => ['nullable', 'string', 'max:100'],
            'param_in' => ['nullable', 'in:query,path,header,body'],
            'param_type' => ['nullable', 'string', 'max:40'],
            'param_required' => ['nullable', 'boolean'],
        ]);

        $api = Api::forWorkspace($workspace)->findOrFail($data['api_id']);

        $endpoint = Endpoint::create([
            'workspace_id' => $workspace->id,
            'api_id' => $api->id,
            'method' => $data['method'],
            'path' => $data['path'],
            'summary' => $data['summary'],
            'description' => $data['description'] ?? null,
            'auth_type' => $data['auth_type'],
            'request_example' => $data['request_example'] ?? null,
            'response_example' => $data['response_example'] ?? null,
        ]);

        if (! empty($data['param_name'])) {
            EndpointParameter::create([
                'endpoint_id' => $endpoint->id,
                'name' => $data['param_name'],
                'in' => $data['param_in'] ?? 'query',
                'type' => $data['param_type'] ?? 'string',
                'required' => (bool) ($data['param_required'] ?? false),
            ]);
        }

        AuditLog::record('endpoint.created', $endpoint, null, ['method' => $endpoint->method, 'path' => $endpoint->path]);

        return back()->with('status', 'Endpoint added.');
    }

    public function update(Request $request, Endpoint $endpoint): RedirectResponse
    {
        $this->authorize('update', $endpoint);

        $data = $request->validate([
            'method' => ['required', 'in:GET,POST,PUT,PATCH,DELETE,HEAD,OPTIONS'],
            'path' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'auth_type' => ['required', 'in:none,api_key,bearer,oauth2,basic'],
            'request_example' => ['nullable', 'string', 'max:10000'],
            'response_example' => ['nullable', 'string', 'max:10000'],
            'is_deprecated' => ['nullable', 'boolean'],
        ]);

        $data['is_deprecated'] = $request->boolean('is_deprecated');
        $endpoint->update($data);
        AuditLog::record('endpoint.updated', $endpoint, null, ['path' => $endpoint->path]);

        return back()->with('status', 'Endpoint updated.');
    }

    public function destroy(Endpoint $endpoint): RedirectResponse
    {
        $this->authorize('delete', $endpoint);
        $endpoint->delete();
        AuditLog::record('endpoint.deleted', $endpoint);

        return back()->with('status', 'Endpoint removed.');
    }
}
