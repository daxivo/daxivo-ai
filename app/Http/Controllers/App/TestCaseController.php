<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Api;
use App\Models\AuditLog;
use App\Models\Environment;
use App\Models\TestCase;
use App\Models\TestResult;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestCaseController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', TestCase::class);
        $workspace = $request->user()->activeWorkspace();

        $testCases = TestCase::forWorkspace($workspace)
            ->with(['api', 'endpoint', 'results' => fn ($q) => $q->with(['environment', 'executor'])->latest('executed_at')->limit(5)])
            ->latest()
            ->paginate(15);

        $apis = Api::forWorkspace($workspace)->orderBy('name')->get();
        $environments = Environment::forWorkspace($workspace)->orderBy('name')->get();

        return view('app.tests.index', compact('testCases', 'apis', 'environments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', TestCase::class);
        $workspace = $request->user()->activeWorkspace();

        $data = $request->validate([
            'api_id' => ['required', 'integer', 'exists:apis,id'],
            'title' => ['required', 'string', 'max:200'],
            'preconditions' => ['nullable', 'string', 'max:1000'],
            'steps' => ['nullable', 'string', 'max:2000'],
            'expected_result' => ['nullable', 'string', 'max:1000'],
        ]);

        $api = Api::forWorkspace($workspace)->findOrFail($data['api_id']);

        $tc = TestCase::create([
            'workspace_id' => $workspace->id,
            'api_id' => $api->id,
            'title' => $data['title'],
            'preconditions' => $data['preconditions'] ?? null,
            'steps' => $data['steps'] ?? null,
            'expected_result' => $data['expected_result'] ?? null,
            'created_by' => $request->user()->id,
        ]);

        AuditLog::record('test_case.created', $tc, null, ['title' => $tc->title]);

        return back()->with('status', 'Test case created.');
    }

    public function storeResult(Request $request, TestCase $testCase): RedirectResponse
    {
        $this->authorize('create', TestResult::class);
        $this->authorize('view', $testCase);

        $data = $request->validate([
            'environment_id' => ['nullable', 'integer', 'exists:environments,id'],
            'status' => ['required', 'in:pass,fail,blocked,skipped'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $result = TestResult::create([
            'workspace_id' => $testCase->workspace_id,
            'test_case_id' => $testCase->id,
            'environment_id' => $data['environment_id'] ?? null,
            'status' => $data['status'],
            'notes' => $data['notes'] ?? null,
            'executed_by' => $request->user()->id,
            'executed_at' => now(),
        ]);

        AuditLog::record('test_result.recorded', $result, null, ['status' => $result->status]);

        return back()->with('status', 'Test result recorded.');
    }

    public function destroy(TestCase $testCase): RedirectResponse
    {
        $this->authorize('delete', $testCase);
        $testCase->delete();
        AuditLog::record('test_case.deleted', $testCase);

        return back()->with('status', 'Test case removed.');
    }
}
